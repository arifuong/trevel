<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\BetterAuthException;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\BetterAuthClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi jamaah.
     */
    public function showForm(Request $request)
    {
        if ($request->filled('ref')) {
            $agent = User::where('role', 'agen')
                ->where('agent_code', strtoupper(trim($request->query('ref'))))
                ->where('agent_status', 'approved')
                ->where('is_active', true)
                ->first();
            if ($agent) {
                $request->session()->put('registration_referral_agent_id', $agent->id);
            } else {
                $request->session()->forget('registration_referral_agent_id');
                return redirect()->route('register')->with('error', 'Kode referral agen tidak valid atau sudah tidak aktif.');
            }
        }

        if ($request->filled('package') && !$request->session()->has('url.intended')) {
            $request->session()->put('url.intended', route('paket.daftar', $request->query('package')));
        }

        return view('auth.register');
    }

    /**
     * Proses registrasi akun jamaah langsung aktif.
     *
     * Akun autentikasi dibuat oleh Better Auth, lalu profil aplikasi disimpan
     * ke tabel `users` yang sudah ada (observer menyinkronkan keduanya).
     */
    public function register(RegisterRequest $request, BetterAuthClient $betterAuth)
    {
        $phone = $request->phone;
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '08')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        try {
            $result = $betterAuth->signUp($request->name, $request->email, $request->password, $digits);
        } catch (BetterAuthException $e) {
            if ($e->status === 422 || $e->errorCode === 'USER_ALREADY_EXISTS') {
                return back()
                    ->withInput($request->only('name', 'email', 'phone'))
                    ->withErrors(['email' => 'Email sudah terdaftar.']);
            }

            report($e);

            return back()
                ->withInput($request->only('name', 'email', 'phone'))
                ->withErrors(['email' => $e->getMessage()]);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $digits,
                'password' => $request->password,
                'role' => 'jamaah',
                'referred_by_agent_id' => $request->session()->get('registration_referral_agent_id'),
            ]);
        } catch (\Throwable $e) {
            // Roll back the half-created Better Auth identity.
            $betterAuth->deleteIdentityByEmail($request->email);
            report($e);

            return back()
                ->withInput($request->only('name', 'email', 'phone'))
                ->withErrors(['email' => 'Pendaftaran gagal diproses. Silakan coba lagi.']);
        }

        $request->session()->forget('registration_referral_agent_id');

        Auth::login($user);

        if (!empty($result['token'])) {
            $request->session()->put('better_auth_token', $result['token']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('jamaah.dashboard'))
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di PT. Zein Internasional, ' . $user->name . '.');
    }
}
