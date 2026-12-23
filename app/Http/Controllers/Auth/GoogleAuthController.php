<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\BetterAuthException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BetterAuthClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Google OAuth 2.0 flow.
 *
 * The browser is sent to Better Auth, which builds the Google authorization
 * URL, validates the callback and creates/links the auth identity. Better Auth
 * then redirects back here; we resolve its session, map it to the application
 * user and open the normal Laravel session.
 */
class GoogleAuthController extends Controller
{
    public function redirect(Request $request, BetterAuthClient $betterAuth)
    {
        $appUrl = rtrim((string) config('app.url'), '/');
        $appHost = parse_url($appUrl, PHP_URL_HOST);

        // The OAuth state cookie is host-only. If the app was opened through a
        // different loopback name (127.0.0.1 vs localhost), start from the
        // canonical host first so the cookie is stored where the callback will
        // look for it.
        if (is_string($appHost) && $appHost !== '' && $request->getHost() !== $appHost) {
            return redirect()->away($appUrl . route('auth.google', [], false));
        }

        try {
            // Always use the canonical application URL for the callback. The
            // OAuth session cookie is created on the auth service host, and the
            // browser only sends it back when Laravel is reached through the
            // same host. Using the request host here would break login when the
            // app was opened via 127.0.0.1 instead of localhost (or vice versa).
            $result = $betterAuth->googleAuthorizationUrl(
                $appUrl . route('auth.google.callback', [], false),
                $appUrl . route('login', [], false) . '?auth_error=google',
            );
        } catch (BetterAuthException $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', 'Login dengan Google belum dapat digunakan. ' . $e->getMessage());
        }

        $response = redirect()->away($result['url']);

        // Forward only the signed OAuth state cookie. It must reach the browser
        // or Better Auth will reject the Google callback with state_mismatch.
        foreach ($result['cookies'] as $cookie) {
            $response->headers->setCookie(Cookie::fromString($cookie));
        }

        return $response;
    }

    public function callback(Request $request, BetterAuthClient $betterAuth)
    {
        if ($request->filled('error') || $request->filled('auth_error')) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google dibatalkan atau gagal. Silakan coba lagi.');
        }

        try {
            $session = $betterAuth->getSession($request->header('Cookie'));
        } catch (BetterAuthException $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', $e->getMessage());
        }

        if (!$session || empty($session['user']['email'])) {
            return redirect()->route('login')
                ->with('error', 'Sesi Google tidak valid atau sudah berakhir. Silakan coba lagi.');
        }

        // Only accept identities that are actually linked to Google. Without
        // this check, a regular email/password session (or a direct sign-up on
        // the sidecar) could be replayed here to log in as that email.
        $authUserId = (string) ($session['user']['id'] ?? '');
        $isGoogleIdentity = $authUserId !== '' && DB::table('auth_accounts')
            ->where('userId', $authUserId)
            ->where('providerId', 'google')
            ->exists();

        if (!$isGoogleIdentity) {
            $betterAuth->signOut(null, $request->header('Cookie'));

            return redirect()->route('login')
                ->with('error', 'Sesi Google tidak valid. Silakan masuk kembali dengan Google.');
        }

        $email = strtolower(trim($session['user']['email']));
        $name = trim((string) ($session['user']['name'] ?? '')) ?: Str::before($email, '@');

        $user = User::where('email', $email)->first();

        if (!$user) {
            // Google already verified the email address, so the account is
            // safe to create automatically. A random local password is stored
            // because the legacy schema requires one; the user signs in with
            // Google (or resets the password later).
            $referredAgentId = $request->session()->get('registration_referral_agent_id');
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(48)),
                'role' => 'jamaah',
                'is_active' => true,
                'email_verified_at' => now(),
                'referred_by_agent_id' => $referredAgentId,
            ]);
        } elseif (!$user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        if ($user->isAgen() && $user->agent_status !== 'approved') {
            $message = match ($user->agent_status) {
                'pending' => 'Akun agen Anda masih menunggu validasi Admin.',
                'rejected' => 'Akun agen Anda belum dapat digunakan. Hubungi Admin untuk informasi lebih lanjut.',
                default => 'Akun agen belum disetujui untuk mengakses portal.',
            };

            $betterAuth->signOut(null, $request->header('Cookie'));

            return redirect()->route('login')->with('error', $message);
        }

        if (!$user->is_active) {
            $betterAuth->signOut(null, $request->header('Cookie'));

            return redirect()->route('login')
                ->with('error', 'Akun ini sedang dinonaktifkan. Silakan hubungi administrator.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->isAgen()) {
            return redirect()->route('agen.bookings.index')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return redirect()->intended(route('jamaah.dashboard'))
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }
}
