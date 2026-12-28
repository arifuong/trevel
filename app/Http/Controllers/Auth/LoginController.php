<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\BetterAuthException;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\BetterAuthClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Tampilkan satu portal login untuk jamaah, agen, admin, dan super admin.
     */
    public function showForm(Request $request)
    {
        if ($request->filled('package') && !$request->session()->has('url.intended')) {
            $request->session()->put('url.intended', route('paket.daftar', $request->query('package')));
        }

        return view('auth.login');
    }

    /**
     * Proses login dan arahkan akun ke portal sesuai perannya.
     *
     * Kredensial diverifikasi oleh Better Auth. Setelah valid, Laravel membuka
     * session native-nya sendiri agar seluruh middleware/guard yang sudah ada
     * tetap bekerja tanpa perubahan.
     */
    public function login(LoginRequest $request, BetterAuthClient $betterAuth)
    {
        $identifier = trim($request->input('email'));
        $phone = preg_replace('/[^0-9]/', '', $identifier);
        $phone62 = str_starts_with($phone, '08') ? '62' . substr($phone, 1) : (str_starts_with($phone, '8') ? '62' . $phone : $phone);
        $phoneLocal = str_starts_with($phone62, '62') ? '0' . substr($phone62, 2) : $phone;
        $user = User::where('email', $identifier)
            ->orWhereIn('phone', array_unique([$identifier, $phone, $phone62, $phoneLocal]))
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun dengan email ini belum terdaftar.']);
        }

        $result = [];

        try {
            $result = $betterAuth->signIn($user->email, (string) $request->password, $request->boolean('remember'));
        } catch (BetterAuthException $e) {
            if (in_array($e->errorCode, ['INVALID_EMAIL_OR_PASSWORD', 'INVALID_PASSWORD'], true) || $e->status === 401) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['password' => 'Password yang Anda masukkan tidak sesuai.']);
            }

            // Fallback lokal: bila sidecar Better Auth tidak berjalan (mis. mode
            // demo), verifikasi password langsung terhadap hash Laravel.
            if ($e->errorCode === 'AUTH_SERVICE_UNAVAILABLE'
                && Hash::check((string) $request->password, $user->password)) {
                $result = [];
            } else {
                report($e);

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => $e->getMessage()]);
            }
        }

        if ($user->isAgen() && $user->agent_status !== 'approved') {
            $message = match ($user->agent_status) {
                'pending' => 'Akun agen Anda masih menunggu validasi Admin.',
                'rejected' => 'Akun agen Anda belum dapat digunakan. Hubungi Admin untuk informasi lebih lanjut.',
                default => 'Akun agen belum disetujui untuk mengakses portal.',
            };

            return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
        }

        if (!$user->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini sedang dinonaktifkan. Silakan hubungi administrator.']);
        }

        Auth::login($user, $request->boolean('remember'));

        if (!empty($result['token'])) {
            $request->session()->put('better_auth_token', $result['token']);
        }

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
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    /**
     * Akses cepat demo (hanya APP_ENV=local): login tanpa password ke akun
     * demo berdasarkan peran. Rute ini dinonaktifkan di production.
     */
    public function quickAccess(Request $request)
    {
        abort_unless(app()->environment('local'), 404);

        $accounts = [
            'super_admin' => 'superadmin@zeintour.com',
            'admin' => 'admin@zeintour.com',
            'agen' => 'agen@zeintour.com',
            'jamaah' => 'jamaah@example.com',
        ];

        $email = $accounts[(string) $request->input('role')] ?? null;

        if (!$email) {
            abort(404);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !$user->is_active) {
            return back()->withErrors(['email' => 'Akun demo tidak ditemukan atau sedang nonaktif.']);
        }

        if ($user->isAgen() && $user->agent_status !== 'approved') {
            return back()->withErrors(['email' => 'Akun agen demo belum disetujui.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isAgen()) {
            return redirect()->route('agen.bookings.index')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return redirect()->route('jamaah.dashboard')
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    /**
     * Logout dari Laravel sekaligus mencabut session Better Auth.
     */
    public function logout(Request $request, BetterAuthClient $betterAuth)
    {
        $token = $request->session()->get('better_auth_token');
        $setCookie = $betterAuth->signOut(is_string($token) ? $token : null, $request->header('Cookie'));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $response = redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');

        if ($setCookie) {
            $response->headers->set('Set-Cookie', $setCookie, false);
        }

        return $response;
    }
}
