<?php

namespace App\Services;

use App\Exceptions\BetterAuthException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Thin HTTP client for the Better Auth sidecar.
 *
 * All credential verification, password hashing and session creation happen
 * in Better Auth. Laravel only asks for the result and then opens its own
 * (native) session so routes, middleware and guards keep working unchanged.
 */
class BetterAuthClient
{
    /**
     * Verify email + password with Better Auth.
     *
     * @return array{user: array, token: ?string}
     */
    public function signIn(string $email, string $password, bool $remember = false): array
    {
        $response = $this->send('post', '/api/auth/sign-in/email', [
            'json' => [
                'email' => $email,
                'password' => $password,
                'rememberMe' => $remember,
            ],
        ]);

        $body = $this->decode($response);
        $this->throwIfFailed($response, $body);

        return [
            'user' => is_array($body['user'] ?? null) ? $body['user'] : [],
            'token' => $this->header($response, 'set-auth-token') ?: ($body['token'] ?? null),
        ];
    }

    /**
     * Create a credential account in Better Auth.
     *
     * @return array{user: array, token: ?string}
     */
    public function signUp(string $name, string $email, string $password, ?string $phone = null): array
    {
        $payload = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ];

        if ($phone !== null && $phone !== '') {
            $payload['phone'] = $phone;
        }

        $response = $this->send('post', '/api/auth/sign-up/email', ['json' => $payload]);

        $body = $this->decode($response);
        $this->throwIfFailed($response, $body);

        return [
            'user' => is_array($body['user'] ?? null) ? $body['user'] : [],
            'token' => $this->header($response, 'set-auth-token') ?: ($body['token'] ?? null),
        ];
    }

    /**
     * Build the Google authorization URL via Better Auth.
     *
     * Better Auth validates OAuth state against both the database and a signed
     * `*.state` cookie. Because Laravel calls this endpoint server-to-server,
     * that Set-Cookie header must be forwarded to the browser or the callback
     * will fail with `state_mismatch`.
     *
     * @return array{url: string, cookies: array<int, string>}
     */
    public function googleAuthorizationUrl(string $callbackUrl, string $errorCallbackUrl): array
    {
        $response = $this->send('post', '/api/auth/sign-in/social', [
            'json' => [
                'provider' => 'google',
                'callbackURL' => $callbackUrl,
                'errorCallbackURL' => $errorCallbackUrl,
            ],
        ]);

        $body = $this->decode($response);
        $this->throwIfFailed($response, $body);

        $url = $body['url'] ?? null;

        if (!is_string($url) || $url === '') {
            throw new BetterAuthException(502, 'Google OAuth tidak mengembalikan URL otorisasi.', 'OAUTH_URL_MISSING');
        }

        return [
            'url' => $url,
            'cookies' => $this->stateCookies($response),
        ];
    }

    /**
     * Resolve the Better Auth session from a browser cookie / bearer token.
     *
     * @return array{session: array, user: array}|null
     */
    public function getSession(?string $cookieHeader = null, ?string $token = null): ?array
    {
        $headers = [];

        if ($cookieHeader) {
            $headers['Cookie'] = $cookieHeader;
        }

        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        $response = $this->send('get', '/api/auth/get-session', ['headers' => $headers]);

        if ($response->status() === 401) {
            return null;
        }

        $body = $this->decode($response);
        $this->throwIfFailed($response, $body);

        if (!is_array($body) || empty($body['user']['email'])) {
            return null;
        }

        return [
            'session' => is_array($body['session'] ?? null) ? $body['session'] : [],
            'user' => $body['user'],
        ];
    }

    /**
     * Destroy the Better Auth session and return the Set-Cookie header so the
     * browser drops the auth cookie too.
     */
    public function signOut(?string $token = null, ?string $cookieHeader = null): ?string
    {
        $origin = rtrim((string) config('app.url'), '/');
        $clearCookie = null;

        // Revoke each identity separately. Passing the cookie and the bearer
        // token in the same request makes Better Auth sign out only the bearer
        // session, which would leave an active Google (cookie) session behind.
        if ($cookieHeader) {
            try {
                $response = $this->http()
                    ->withHeaders([
                        'Cookie' => $cookieHeader,
                        // Better Auth rejects cookie-authenticated POSTs
                        // without a trusted Origin (CSRF protection).
                        'Origin' => $origin,
                    ])
                    // No body: Better Auth rejects the default empty array
                    // with 400 ("expected object, received array"), which
                    // would silently skip revocation.
                    ->send('POST', '/api/auth/sign-out');

                $clearCookie = $this->header($response, 'set-cookie') ?? $clearCookie;
            } catch (ConnectionException) {
                // Laravel's own session is still invalidated by the caller.
            }
        }

        if ($token) {
            try {
                $this->http()
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $token,
                        'Origin' => $origin,
                    ])
                    ->send('POST', '/api/auth/sign-out');
            } catch (ConnectionException) {
                // Laravel's own session is still invalidated by the caller.
            }
        }

        return $clearCookie;
    }

    /**
     * Remove the Better Auth identity for an email address. Used only to roll
     * back a half-finished registration.
     */
    public function deleteIdentityByEmail(string $email): void
    {
        \Illuminate\Support\Facades\DB::table('auth_users')
            ->where('email', $email)
            ->delete();
    }

    private function send(string $method, string $path, array $options = []): Response
    {
        $request = $this->http();

        if (!empty($options['headers'])) {
            $request = $request->withHeaders($options['headers']);
        }

        try {
            return match ($method) {
                'get' => $request->get($path, $options['query'] ?? []),
                'post' => $request->post($path, $options['json'] ?? []),
                default => throw new \InvalidArgumentException("Unsupported HTTP method: {$method}"),
            };
        } catch (ConnectionException $e) {
            throw BetterAuthException::unreachable($e);
        }
    }

    private function http(): \Illuminate\Http\Client\PendingRequest
    {
        $request = Http::baseUrl(config('better_auth.url'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('better_auth.timeout', 10));

        $secret = (string) config('better_auth.internal_secret', '');

        if ($secret !== '') {
            $request = $request->withHeaders(['X-Internal-Auth' => $secret]);
        }

        return $request;
    }

    private function decode(Response $response): array
    {
        $json = $response->json();

        return is_array($json) ? $json : [];
    }

    private function throwIfFailed(Response $response, array $body): void
    {
        if ($response->successful()) {
            return;
        }

        $message = $body['message']
            ?? $body['error']['message']
            ?? 'Autentikasi gagal. Silakan coba lagi.';

        $code = (string) ($body['code'] ?? $body['error']['code'] ?? '');

        throw new BetterAuthException($response->status(), $message, $code);
    }

    /**
     * Keep only the OAuth state cookie(s) issued by Better Auth.
     *
     * @return array<int, string>
     */
    private function stateCookies(Response $response): array
    {
        $cookies = [];

        foreach ($this->headers($response, 'set-cookie') as $cookie) {
            if (!is_string($cookie) || $cookie === '') {
                continue;
            }

            $name = Str::lower(trim(Str::before($cookie, '=')));

            if (Str::endsWith($name, '.state')) {
                $cookies[] = $cookie;
            }
        }

        return $cookies;
    }

    /**
     * All values for a response header.
     *
     * @return array<int, string>
     */
    private function headers(Response $response, string $name): array
    {
        foreach ($response->headers() as $key => $values) {
            if (Str::lower($key) === Str::lower($name)) {
                return is_array($values) ? array_values($values) : [$values];
            }
        }

        return [];
    }

    private function header(Response $response, string $name): ?string
    {
        $values = $this->headers($response, $name);
        $value = $values[0] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
