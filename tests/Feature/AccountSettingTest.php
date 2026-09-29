<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $agen;
    protected User $admin;
    protected User $superAdmin;
    protected User $jamaah;

    protected function setUp(): void
    {
        parent::setUp();

        $this->agen = User::factory()->create([
            'name' => 'Mitra Agen Budi',
            'email' => 'agen.budi@example.com',
            'phone' => '6281234567890',
            'role' => 'agen',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin Kantor',
            'email' => 'admin.kantor@example.com',
            'phone' => '6281299998888',
            'role' => 'admin',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $this->superAdmin = User::factory()->create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@example.com',
            'phone' => '6281277776666',
            'role' => 'super_admin',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Jamaah Test',
            'email' => 'jamaah@example.com',
            'phone' => '6281255554444',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);
    }

    /**
     * 1. Agen dapat membuka halaman Pengaturan Akun dan melihat form profil, email, dan password.
     */
    public function test_agen_can_view_account_settings_page()
    {
        $response = $this->actingAs($this->agen)
            ->get(route('agen.account-settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Akun');
        $response->assertSee('Mitra Agen Budi');
        $response->assertSee('agen.budi@example.com');
        $response->assertSee('Informasi Profil');
        $response->assertSee('Ubah Alamat Email');
        $response->assertSee('Ubah Kata Sandi');
        $response->assertSee('Akun Mitra Agen Resmi');
    }

    /**
     * 2. Admin dan Super Admin juga dapat membuka halaman Pengaturan Akun (Reusable).
     */
    public function test_admin_and_super_admin_can_view_account_settings_page()
    {
        $adminRes = $this->actingAs($this->admin)
            ->get(route('admin.account-settings.index'));
        $adminRes->assertStatus(200);
        $adminRes->assertSee('Admin Kantor');
        $adminRes->assertSee('Administrator');

        $superAdminRes = $this->actingAs($this->superAdmin)
            ->get(route('admin.account-settings.index'));
        $superAdminRes->assertStatus(200);
        $superAdminRes->assertSee('Super Administrator');
        $superAdminRes->assertSee('Super Administrator');
    }

    /**
     * 3. Agen dapat memperbarui nama dan nomor WhatsApp profil, nomor otomatis dinormalisasi ke 62xxx.
     *    Role dan status aktif tidak dapat diubah oleh Agen.
     */
    public function test_agen_can_update_profile_and_cannot_tamper_role_or_active_status()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-profile'), [
                'name' => 'Mitra Agen Budi Santoso',
                'phone' => '081298765432',
                'role' => 'admin',     // Percobaan manipulasi role
                'is_active' => false,  // Percobaan manipulasi status aktif
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->agen->refresh();
        $this->assertEquals('Mitra Agen Budi Santoso', $this->agen->name);
        $this->assertEquals('6281298765432', $this->agen->phone);
        $this->assertEquals('agen', $this->agen->role); // Tetap agen!
        $this->assertTrue($this->agen->is_active);       // Tetap aktif!
    }

    /**
     * 4. Validasi nomor WhatsApp unik: Agen tidak bisa menggunakan nomor WhatsApp milik akun lain.
     */
    public function test_agen_cannot_use_phone_number_already_registered()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-profile'), [
                'name' => 'Mitra Agen Budi',
                'phone' => $this->admin->phone,
            ]);

        $response->assertSessionHasErrors('phone');
        $this->agen->refresh();
        $this->assertEquals('6281234567890', $this->agen->phone);
    }

    /**
     * 5. Agen dapat mengunggah foto profil baru dan menghapusnya.
     */
    public function test_agen_can_upload_and_delete_profile_photo()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('avatar_agen.jpg', 400, 400);

        // 1. Upload foto
        $uploadRes = $this->actingAs($this->agen)
            ->post(route('agen.account-settings.update-photo'), [
                'avatar' => $file,
            ]);

        $uploadRes->assertRedirect();
        $uploadRes->assertSessionHas('success');

        $this->agen->refresh();
        $this->assertNotNull($this->agen->avatar);
        Storage::disk('public')->assertExists($this->agen->avatar);

        // 2. Hapus foto
        $deleteRes = $this->actingAs($this->agen)
            ->delete(route('agen.account-settings.delete-photo'));

        $deleteRes->assertRedirect();
        $deleteRes->assertSessionHas('success');

        $this->agen->refresh();
        $this->assertNull($this->agen->avatar);
    }

    /**
     * 6. Agen dapat mengubah email akun dengan memasukkan kata sandi saat ini yang benar.
     */
    public function test_agen_can_update_email_with_correct_current_password()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-email'), [
                'email' => 'agen.budi.baru@example.com',
                'current_password' => 'password123',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->agen->refresh();
        $this->assertEquals('agen.budi.baru@example.com', $this->agen->email);
    }

    /**
     * 7. Agen DITOLAK saat mengubah email jika kata sandi saat ini salah.
     */
    public function test_agen_cannot_update_email_with_wrong_current_password()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-email'), [
                'email' => 'hacker@example.com',
                'current_password' => 'passwordsalah',
            ]);

        $response->assertSessionHasErrors('current_password');

        $this->agen->refresh();
        $this->assertEquals('agen.budi@example.com', $this->agen->email);
    }

    /**
     * 8. Agen tidak dapat mengubah email menjadi email yang sudah dipakai akun lain.
     */
    public function test_agen_cannot_update_email_to_already_used_email()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-email'), [
                'email' => $this->admin->email,
                'current_password' => 'password123',
            ]);

        $response->assertSessionHasErrors('email');

        $this->agen->refresh();
        $this->assertEquals('agen.budi@example.com', $this->agen->email);
    }

    /**
     * 9. Agen dapat memperbarui kata sandi dengan kata sandi lama yang valid dan konfirmasi sesuai.
     */
    public function test_agen_can_update_password_with_correct_current_password()
    {
        $response = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-password'), [
                'current_password' => 'password123',
                'password' => 'PasswordBaru999!',
                'password_confirmation' => 'PasswordBaru999!',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->agen->refresh();
        $this->assertTrue(Hash::check('PasswordBaru999!', $this->agen->password));
    }

    /**
     * 10. Agen DITOLAK saat memperbarui kata sandi jika kata sandi lama salah atau baru kurang dari 8 karakter.
     */
    public function test_agen_cannot_update_password_with_invalid_credentials()
    {
        // Salah kata sandi lama
        $res1 = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-password'), [
                'current_password' => 'salah123',
                'password' => 'PasswordBaru888!',
                'password_confirmation' => 'PasswordBaru888!',
            ]);
        $res1->assertSessionHasErrors('current_password');

        // Kata sandi baru kurang dari 8 karakter
        $res2 = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-password'), [
                'current_password' => 'password123',
                'password' => 'short',
                'password_confirmation' => 'short',
            ]);
        $res2->assertSessionHasErrors('password');

        // Konfirmasi kata sandi tidak cocok
        $res3 = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-password'), [
                'current_password' => 'password123',
                'password' => 'PasswordBaru888!',
                'password_confirmation' => 'PasswordBeda999!',
            ]);
        $res3->assertSessionHasErrors('password');

        // Kata sandi baru sama dengan yang lama
        $res4 = $this->actingAs($this->agen)
            ->put(route('agen.account-settings.update-password'), [
                'current_password' => 'password123',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);
        $res4->assertSessionHasErrors('password');
    }

    /**
     * 11. Jamaah dan tamu (guest) tidak dapat mengakses endpoint pengaturan akun Agen maupun Admin.
     */
    public function test_unauthorized_users_cannot_access_agen_or_admin_account_settings()
    {
        // Guest
        $guestRes = $this->get(route('agen.account-settings.index'));
        $guestRes->assertRedirect(route('admin.login'));

        // Jamaah
        $jamaahRes = $this->actingAs($this->jamaah)
            ->get(route('agen.account-settings.index'));
        $this->assertContains($jamaahRes->getStatusCode(), [403, 302]);

        $jamaahAdminRes = $this->actingAs($this->jamaah)
            ->get(route('admin.account-settings.index'));
        $this->assertContains($jamaahAdminRes->getStatusCode(), [403, 302]);
    }
}
