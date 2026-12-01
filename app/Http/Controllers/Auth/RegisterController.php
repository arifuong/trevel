<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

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
     */
    public function register(RegisterRequest $request)
    {
        $phone = $request->phone;
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($digits, '08')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $digits,
            'password' => $request->password,
            'role' => 'jamaah',
            'referred_by_agent_id' => $request->session()->get('registration_referral_agent_id'),
        ]);

        $request->session()->forget('registration_referral_agent_id');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('jamaah.dashboard'))
            ->with('success', 'Pendaftaran akun berhasil! Selamat datang di PT. Zein Internasional, ' . $user->name . '.');
    }
}
