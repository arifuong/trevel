<?php

namespace App\Http\Controllers;

use App\Contracts\WhatsAppNotificationInterface;
use App\Services\AgentProfileReadiness;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AccountSettingController extends Controller
{
    public function __construct(
        protected ImageUploadService $imageUploadService,
        protected WhatsAppNotificationInterface $whatsapp,
        protected AgentProfileReadiness $agentProfileReadiness
    ) {}

    /**
     * Tampilkan halaman Pengaturan Akun.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $routePrefix = $user->isAgen() ? 'agen.account-settings.' : 'admin.account-settings.';

        return view('account-settings.index', [
            'user' => $user,
            'routePrefix' => $routePrefix,
        ]);
    }

    /**
     * Perbarui data profil (Nama & No. WhatsApp).
     * Role dan status aktif tidak dapat diubah oleh pemilik akun sendiri.
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(08|628)[0-9]{8,12}$/', 'unique:users,phone,' . $user->id],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'phone.unique' => 'Nomor WhatsApp sudah digunakan oleh akun lain.',
        ]);

        // Normalisasi format telepon: 08xxx -> 628xxx
        $phone = $validated['phone'];
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        if ($user->isAgen()) {
            $profileIssues = $this->agentProfileReadiness->issues($user, $validated['name'], $phone);
            if ($profileIssues) {
                return back()->withErrors($profileIssues)->withInput();
            }
        }

        $user->update([
            'name' => $validated['name'],
            'phone' => $phone,
        ]);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Unggah / ganti foto profil akun.
     */
    public function updatePhoto(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'avatar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'avatar.required' => 'Silakan pilih berkas foto profil yang ingin diunggah.',
            'avatar.mimes' => 'Format foto profil harus berupa JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran file foto profil maksimal 10 MB.',
        ]);

        $newPath = $this->imageUploadService->replaceFile(
            oldPath: $user->avatar,
            newFile: $request->file('avatar'),
            directory: 'avatars',
            type: 'photo'
        );

        $user->update([
            'avatar' => $newPath,
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Hapus foto profil akun.
     */
    public function deletePhoto(Request $request)
    {
        $user = $request->user();

        if ($user->avatar) {
            $this->imageUploadService->deleteFile($user->avatar);
            $user->update([
                'avatar' => null,
            ]);
        }

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Perbarui alamat email akun (wajib verifikasi kata sandi saat ini).
     */
    public function updateEmail(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'current_password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email baru wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengonfirmasi perubahan email.',
        ]);

        // Verifikasi kata sandi saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini yang Anda masukkan tidak cocok.',
            ])->withInput();
        }

        $newEmail = strtolower(trim($request->email));
        if ($newEmail === strtolower($user->email)) {
            return back()->withErrors([
                'email' => 'Alamat email baru tidak boleh sama dengan alamat email saat ini.',
            ])->withInput();
        }

        $oldEmail = $user->email;
        $user->update([
            'email' => $newEmail,
        ]);

        // Invalidasi sesi login lain demi keamanan akun
        try {
            Auth::logoutOtherDevices($request->current_password);
        } catch (\Throwable $e) {
            Log::info('logoutOtherDevices info: ' . $e->getMessage());
        }
        $request->session()->regenerate();

        // Notifikasi Keamanan WhatsApp ke nomor pengguna jika ada
        if (!empty($user->phone)) {
            $waMessage = "Assalamu'alaikum Wr. Wb. {$user->name},\n\n" .
                "Pemberitahuan Keamanan: Alamat email akun Anda di PT. Zein Internasional telah berhasil diubah dari *{$oldEmail}* menjadi *{$user->email}* pada " . now()->translatedFormat('d F Y H:i') . " WIB.\n\n" .
                "Seluruh sesi aktif di perangkat lain telah dinonaktifkan demi keamanan. Jika Anda tidak merasa melakukan perubahan ini, segera hubungi Super Admin.\n\n" .
                "PT. Zein Internasional";
            try {
                $this->whatsapp->sendMessage($user->phone, $waMessage);
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim WhatsApp notifikasi ganti email: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Alamat email akun Anda berhasil diperbarui. Seluruh sesi di perangkat lain telah dinonaktifkan.');
    }

    /**
     * Perbarui kata sandi akun (wajib kata sandi lama, kata sandi baru min:8, konfirmasi).
     */
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dengan kata sandi saat ini.',
        ]);

        // Verifikasi kata sandi saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini yang Anda masukkan tidak cocok.',
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Invalidasi sesi login lain demi keamanan akun
        try {
            Auth::logoutOtherDevices($request->password);
        } catch (\Throwable $e) {
            Log::info('logoutOtherDevices info: ' . $e->getMessage());
        }
        $request->session()->regenerate();

        // Notifikasi Keamanan WhatsApp ke nomor pengguna jika ada
        if (!empty($user->phone)) {
            $waMessage = "Assalamu'alaikum Wr. Wb. {$user->name},\n\n" .
                "Pemberitahuan Keamanan: Kata sandi akun PT. Zein Internasional Anda telah berhasil diperbarui pada " . now()->translatedFormat('d F Y H:i') . " WIB.\n\n" .
                "Seluruh sesi aktif di perangkat lain telah dinonaktifkan demi keamanan. Jika Anda tidak merasa melakukan perubahan ini, segera hubungi Super Admin.\n\n" .
                "PT. Zein Internasional";
            try {
                $this->whatsapp->sendMessage($user->phone, $waMessage);
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim WhatsApp notifikasi ganti password: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Kata sandi akun Anda berhasil diperbarui. Seluruh sesi di perangkat lain telah dinonaktifkan.');
    }
}
