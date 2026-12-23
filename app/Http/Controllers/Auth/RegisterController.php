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
            $agent = $this->resolveApprovedAgentByCode($request->query('ref'));
            if ($agent) {
                $request->session()->put('registration_referral_agent_id', $agent->id);
                $request->session()->put('registration_referral_code', $agent->agent_code);
            } else {
                $request->session()->forget(['registration_referral_agent_id', 'registration_referral_code']);
                return redirect()->route('register')->with('error', 'Kode referral agen tidak valid atau sudah tidak aktif.');
            }
        }

        if ($request->filled('package') && !$request->session()->has('url.intended')) {
            $request->session()->put('url.intended', route('paket.daftar', $request->query('package')));
        }

        return view('auth.register', [
            'referralCode' => $request->session()->get('registration_referral_code', ''),
        ]);
    }

    /**
     * Proses registrasi akun jamaah langsung aktif.
     *
     * Akun autentikasi dibuat oleh Better Auth, lalu profil aplikasi disimpan
     * ke tabel `users` yang sudah ada (observer menyinkronkan keduanya).
     */
    public function register(RegisterRequest $request, BetterAuthClient $betterAuth)
    {
        $referredAgentId = $request->session()->get('registration_referral_agent_id');
        if ($request->filled('referral_code')) {
            $agent = $this->resolveApprovedAgentByCode($request->input('referral_code'));
            if (!$agent) {
                return back()
                    ->withInput($request->only('name', 'email', 'phone', 'referral_code'))
                    ->withErrors(['referral_code' => 'Kode referral agen tidak valid atau sudah tidak aktif.']);
            }
            $referredAgentId = $agent->id;
        }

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
                    ->withInput($request->only('name', 'email', 'phone', 'referral_code'))
                    ->withErrors(['email' => 'Email sudah terdaftar.']);
            }

            report($e);

            return back()
                ->withInput($request->only('name', 'email', 'phone', 'referral_code'))
                ->withErrors(['email' => $e->getMessage()]);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $digits,
                'password' => $request->password,
                'role' => 'jamaah',
                'is_active' => true,
                'referred_by_agent_id' => $referredAgentId,
            ]);
        } catch (\Throwable $e) {
            // Roll back the half-created Better Auth identity.
            $betterAuth->deleteIdentityByEmail($request->email);
            report($e);

            return back()
                ->withInput($request->only('name', 'email', 'phone', 'referral_code'))
                ->withErrors(['email' => 'Pendaftaran gagal diproses. Silakan coba lagi.']);
        }

        $request->session()->forget(['registration_referral_agent_id', 'registration_referral_code']);

        Auth::login($user);

        if (!empty($result['token'])) {
            $request->session()->put('better_auth_token', $result['token']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('jamaah.dashboard'))
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di PT. Zein Internasional, ' . $user->name . '.');
    }

    protected function resolveApprovedAgentByCode(?string $code): ?User
    {
        $normalized = strtoupper(trim((string) $code));
        if ($normalized === '') {
            return null;
        }

        return User::where('role', 'agen')
            ->where('agent_code', $normalized)
            ->where('agent_status', 'approved')
            ->where('is_active', true)
            ->first();
    }
}
