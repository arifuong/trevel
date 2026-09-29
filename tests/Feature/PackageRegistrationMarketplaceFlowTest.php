<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageRegistrationMarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected Package $packageA;
    protected Package $packageB;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan Paket A
        $this->packageA = Package::create([
            'name' => 'Umrah Plus Turki 15 Hari',
            'slug' => 'umrah-plus-turki-15-hari',
            'package_type' => 'umrah',
            'duration' => 15,
            'price' => 35000000,
            'quota' => 45,
            'departure_date' => now()->addMonths(3),
            'status' => 'aktif',
            'facilities' => "Hotel Makkah\nHotel Madinah\nTiket Pesawat",
        ]);

        // Siapkan Paket B
        $this->packageB = Package::create([
            'name' => 'Umrah Reguler Barokah 9 Hari',
            'slug' => 'umrah-reguler-barokah-9-hari',
            'package_type' => 'umrah',
            'duration' => 9,
            'price' => 28000000,
            'quota' => 40,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => "Hotel Makkah\nHotel Madinah\nTiket Pesawat",
        ]);
    }

    /**
     * TEST 1:
     * User belum login
     * → buka detail paket
     * → klik Daftar Sekarang (/paket/{slug}/daftar)
     * → login
     * → harus kembali ke paket yang dipilih
     * → lanjut ke pendaftaran.
     */
    public function test_1_unauthenticated_user_clicks_daftar_is_redirected_to_login_and_then_to_checkout(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
            'password' => bcrypt('password123'),
        ]);

        // 1. User belum login membuka detail paket
        $detailResponse = $this->get('/paket/' . $this->packageA->slug);
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('/paket/' . $this->packageA->slug . '/daftar');

        // 2. User klik Daftar Sekarang (/paket/{slug}/daftar)
        $daftarClickResponse = $this->get('/paket/' . $this->packageA->slug . '/daftar');

        // Harus redirect ke /login dan session('url.intended') tersimpan
        $daftarClickResponse->assertRedirect('/login');
        $this->assertEquals(
            url('/paket/' . $this->packageA->slug . '/daftar'),
            session('url.intended')
        );

        // 3. User login di /login
        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        // Setelah login, harus diarahkan ke intended URL (/paket/{slug}/daftar)
        $loginResponse->assertRedirect(url('/paket/' . $this->packageA->slug . '/daftar'));

        // 4. Mengakses intended URL sekarang sudah terautentikasi -> diarahkan ke checkout/pendaftaran
        $authenticatedDaftarResponse = $this->actingAs($user)->get('/paket/' . $this->packageA->slug . '/daftar');
        $authenticatedDaftarResponse->assertRedirect(
            route('jamaah.registration.create', [
                'package_id' => $this->packageA->id,
                'package' => $this->packageA->slug,
            ])
        );

        // Buka form pendaftaran
        $createResponse = $this->actingAs($user)->get(route('jamaah.registration.create', [
            'package_id' => $this->packageA->id,
            'package' => $this->packageA->slug,
        ]));
        $createResponse->assertStatus(200);
        $createResponse->assertSee($this->packageA->name);
        $createResponse->assertSee($user->name);
    }

    /**
     * TEST 2:
     * User sudah login
     * → buka detail paket
     * → klik Daftar Sekarang
     * → langsung masuk pendaftaran.
     * → tidak masuk login lagi.
     */
    public function test_2_authenticated_user_clicks_daftar_directly_enters_checkout_without_login_prompt(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
        ]);

        // User sudah login langsung mengakses /paket/{slug}/daftar
        $response = $this->actingAs($user)->get('/paket/' . $this->packageA->slug . '/daftar');

        // Langsung redirect ke form pendaftaran tanpa login
        $response->assertRedirect(
            route('jamaah.registration.create', [
                'package_id' => $this->packageA->id,
                'package' => $this->packageA->slug,
            ])
        );

        // Buka halaman pendaftaran
        $formResponse = $this->actingAs($user)->get(route('jamaah.registration.create', [
            'package_id' => $this->packageA->id,
            'package' => $this->packageA->slug,
        ]));
        $formResponse->assertStatus(200);
        $formResponse->assertSee($this->packageA->name);
    }

    /**
     * TEST 3:
     * User login dari halaman biasa
     * → tidak ada intended URL
     * → tetap masuk dashboard sesuai role.
     */
    public function test_3_normal_login_without_intended_url_redirects_to_role_dashboard(): void
    {
        $jamaah = User::factory()->create([
            'role' => 'jamaah',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $jamaah->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('jamaah.dashboard'));
    }

    /**
     * TEST 4:
     * User memilih Paket A
     * → login
     * → harus tetap Paket A.
     */
    public function test_4_user_chooses_package_a_login_retains_package_a(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
            'password' => bcrypt('password123'),
        ]);

        $this->get('/paket/' . $this->packageA->slug . '/daftar');

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(url('/paket/' . $this->packageA->slug . '/daftar'));

        $followResponse = $this->actingAs($user)->get('/paket/' . $this->packageA->slug . '/daftar');
        $followResponse->assertRedirect(route('jamaah.registration.create', [
            'package_id' => $this->packageA->id,
            'package' => $this->packageA->slug,
        ]));

        $formResponse = $this->actingAs($user)->get(route('jamaah.registration.create', [
            'package_id' => $this->packageA->id,
            'package' => $this->packageA->slug,
        ]));
        $formResponse->assertSee($this->packageA->name);
        $this->assertEquals($this->packageA->id, $formResponse->viewData('selectedPackage')->id);
    }

    /**
     * TEST 5:
     * User memilih Paket B
     * → login
     * → harus tetap Paket B.
     */
    public function test_5_user_chooses_package_b_login_retains_package_b(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
            'password' => bcrypt('password123'),
        ]);

        $this->get('/paket/' . $this->packageB->slug . '/daftar');

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(url('/paket/' . $this->packageB->slug . '/daftar'));

        $followResponse = $this->actingAs($user)->get('/paket/' . $this->packageB->slug . '/daftar');
        $followResponse->assertRedirect(route('jamaah.registration.create', [
            'package_id' => $this->packageB->id,
            'package' => $this->packageB->slug,
        ]));

        $formResponse = $this->actingAs($user)->get(route('jamaah.registration.create', [
            'package_id' => $this->packageB->id,
            'package' => $this->packageB->slug,
        ]));
        $formResponse->assertSee($this->packageB->name);
        $this->assertEquals($this->packageB->id, $formResponse->viewData('selectedPackage')->id);
    }

    /**
     * TEST 6:
     * User sudah pernah mendaftar Paket A
     * → klik Daftar Lagi
     * → jangan membuat duplicate registration.
     */
    public function test_6_user_already_registered_for_package_a_cannot_duplicate_registration(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
        ]);

        // Buat registrasi aktif untuk Paket A
        Registration::create([
            'user_id' => $user->id,
            'package_id' => $this->packageA->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'room_type' => 'quad',
        ]);

        // User mencoba mendaftar kembali ke Paket A
        $response = $this->actingAs($user)->get('/paket/' . $this->packageA->slug . '/daftar');

        // Harus diarahkan ke halaman status pendaftaran tanpa membuat registrasi baru
        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('warning');

        // Pastikan jumlah registrasi tetap 1 (tidak duplikat)
        $this->assertEquals(1, Registration::where('user_id', $user->id)->count());
    }

    /**
     * TEST 7:
     * Logout
     * → pilih paket
     * → login kembali
     * → paket yang dipilih tetap benar.
     */
    public function test_7_logout_choose_package_login_again_preserves_package(): void
    {
        $user = User::factory()->create([
            'role' => 'jamaah',
            'password' => bcrypt('password123'),
        ]);

        // Login pertama kali
        $this->actingAs($user);
        $this->assertAuthenticated();

        // Logout
        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/');
        $this->assertGuest();

        // Pilih Paket B
        $this->get('/paket/' . $this->packageB->slug . '/daftar');

        // Login kembali
        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        // Harus kembali ke Paket B
        $loginResponse->assertRedirect(url('/paket/' . $this->packageB->slug . '/daftar'));

        $destinationResponse = $this->actingAs($user)->get('/paket/' . $this->packageB->slug . '/daftar');
        $destinationResponse->assertRedirect(route('jamaah.registration.create', [
            'package_id' => $this->packageB->id,
            'package' => $this->packageB->slug,
        ]));
    }

    /**
     * TEST 8:
     * User baru memilih paket lalu mendaftar akun baru (/daftar)
     * → pendaftaran akun berhasil
     * → langsung diarahkan ke pendaftaran paket yang dipilih.
     */
    public function test_8_new_user_registering_account_after_choosing_package_is_redirected_to_package_checkout(): void
    {
        // User guest memilih Paket A
        $this->get('/paket/' . $this->packageA->slug . '/daftar');

        // User memilih untuk register akun baru
        $registerResponse = $this->post('/daftar', [
            'name' => 'Calon Jamaah Baru',
            'email' => 'jamaahbaru@example.com',
            'phone' => '081299998888',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Setelah registrasi, harus diarahkan ke intended URL Paket A
        $registerResponse->assertRedirect(url('/paket/' . $this->packageA->slug . '/daftar'));
        $this->assertAuthenticated();
    }
}
