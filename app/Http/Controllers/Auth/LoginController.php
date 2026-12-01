<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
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
     */
    public function login(LoginRequest $request)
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

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['password' => 'Password yang Anda masukkan tidak sesuai.']);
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
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }
}
