<?php

namespace Tests\Support;

use App\Exceptions\BetterAuthException;
use App\Models\User;
use App\Services\BetterAuthClient;
use Illuminate\Support\Facades\Hash;

/**
 * In-memory Better Auth client for the test suite.
 *
 * The real service runs as a separate Node process, so feature tests must not
 * depend on it. This fake keeps the same contract and verifies credentials
 * against the local (in-memory) users table.
 */
class InMemoryBetterAuthClient extends BetterAuthClient
{
    public function signIn(string $email, string $password, bool $remember = false): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, (string) $user->password)) {
            throw new BetterAuthException(401, 'Invalid email or password', 'INVALID_EMAIL_OR_PASSWORD');
        }

        return [
            'user' => [
                'id' => (string) $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'token' => 'test-session-token',
        ];
    }

    public function signUp(string $name, string $email, string $password, ?string $phone = null): array
    {
        return [
            'user' => [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
            ],
            'token' => 'test-session-token',
        ];
    }

    /**
     * @return array{url: string, cookies: array<int, string>}
     */
    public function googleAuthorizationUrl(string $callbackUrl, string $errorCallbackUrl): array
    {
        return [
            'url' => 'https://accounts.google.com/o/oauth2/v2/auth?client_id=test',
            'cookies' => [
                'zein.state=test-state; Max-Age=300; Path=/; HttpOnly; SameSite=Lax',
            ],
        ];
    }

    public function getSession(?string $cookieHeader = null, ?string $token = null): ?array
    {
        return null;
    }

    public function signOut(?string $token = null, ?string $cookieHeader = null): ?string
    {
        return null;
    }
}
