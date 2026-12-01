<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminLoginController extends Controller
{
    /**
     * Tampilkan form login admin.
     * Login admin terpisah di /admin/login (email + password).
     */
    public function showForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Proses login admin.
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

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email/WhatsApp atau password salah.']);
        }

        if ($user->isAgen() && $user->agent_status !== 'approved') {
            Auth::logout();
            $message = match ($user->agent_status) {
                'pending' => 'Akun agen Anda masih menunggu validasi Admin.',
                'rejected' => 'Pendaftaran agen Anda ditolak. Hubungi Admin untuk informasi lebih lanjut.',
                default => 'Akun agen belum disetujui untuk mengakses portal.',
            };
            return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
        }

        // Cek apakah akun sudah dinonaktifkan
        if (!$user->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.']);
        }

        Auth::login($user, $request->boolean('remember'));

        if (!$user->isAdminOrAgen()) {
            Auth::logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Anda tidak memiliki akses admin atau agen.']);
        }

        $request->session()->regenerate();

        if ($user->isAgen()) {
            return redirect()->intended(route('agen.bookings.index'));
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
