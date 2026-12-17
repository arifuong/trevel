<?php

namespace Tests\Feature;

use App\Contracts\WhatsAppNotificationInterface;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\PackageVariantPrice;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DpCalculationSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $agen;
    protected User $jamaah;
    protected Package $package;
    protected PackageVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        $mockWhatsapp = $this->createMock(WhatsAppNotificationInterface::class);
        $mockWhatsapp->method('sendMessage')->willReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $mockWhatsapp);

        $this->admin = User::factory()->agen()->create([
            'name' => 'Super Admin Operasional',
            'email' => 'admin@zeintour.com',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->agen = User::factory()->agen()->create([
            'name' => 'Agen Mitra Zein',
            'email' => 'agen@zeintour.com',
            'role' => 'agen',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->jamaah = User::factory()->agen()->create([
            'name' => 'Jamaah Zein',
            'email' => 'jamaah@zeintour.com',
            'role' => 'jamaah',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Mabrur 12 Hari',
            'package_type' => 'umrah',
            'duration' => 12,
            'facilities' => 'Hotel, Transport, Visa',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'quota' => 45,
            'price' => 30000000,
            'status' => 'aktif',
        ]);

        $this->variant = PackageVariant::create([
            'package_id' => $this->package->id,
            'name' => 'Varian Gold Quad',
            'description' => 'Kamar Sekamar Berempat',
        ]);

        PackageVariantPrice::create([
            'package_variant_id' => $this->variant->id,
            'room_type' => 'quad',
            'normal_price' => 30000000,
        ]);
    }

    public function test_system_setting_dp_percentage_defaults_to_30(): void
    {
        $dpPercent = SystemSetting::get('dp_percentage', 30);
        $this->assertSame(30, (int) $dpPercent);
    }

    public function test_admin_can_access_system_settings_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem');
        $response->assertSee('Persentase DP Minimum (%)');
        $response->assertSee('name="dp_percentage"', false);
    }

    public function test_admin_can_update_dp_percentage(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'dp_percentage' => 25,
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertSame(25, (int) SystemSetting::get('dp_percentage'));
    }

    public function test_system_settings_validation_rules(): void
    {
        // Nilai lebih dari 100
        $resMax = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'dp_percentage' => 101,
        ]);
        $resMax->assertSessionHasErrors('dp_percentage');

        // Nilai kurang dari 1
        $resMin = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'dp_percentage' => 0,
        ]);
        $resMin->assertSessionHasErrors('dp_percentage');

        // Nilai kosong
        $resEmpty = $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'dp_percentage' => '',
        ]);
        $resEmpty->assertSessionHasErrors('dp_percentage');
    }

    public function test_non_admin_cannot_access_or_update_system_settings(): void
    {
        // Agen dialihkan ke admin.login jika bukan admin
        $resAgenGet = $this->actingAs($this->agen)->get(route('admin.settings.index'));
        $resAgenGet->assertRedirect(route('login'));

        $resAgenPost = $this->actingAs($this->agen)->post(route('admin.settings.update'), [
            'dp_percentage' => 20,
        ]);
        $resAgenPost->assertRedirect(route('login'));

        // Agen via JSON request mendapat 403 Unauthorized
        $resAgenJson = $this->actingAs($this->agen)->getJson(route('admin.settings.index'));
        $resAgenJson->assertStatus(403);

        // Jamaah dialihkan ke admin.login
        $resJamaahGet = $this->actingAs($this->jamaah)->get(route('admin.settings.index'));
        $resJamaahGet->assertRedirect(route('login'));

        // Guest
        $this->post(route('logout'));
        $resGuest = $this->get(route('admin.settings.index'));
        $resGuest->assertRedirect(route('admin.login'));
    }

    public function test_registration_calculates_dp_amount_correctly_and_dynamically(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variant->id,
            'room_type' => 'quad',
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Pertama',
            'relationship' => 'diri_sendiri',
            'gender' => 'laki-laki',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'has_ktp' => true,
        ]);

        // Default setting: 30% dari Rp 30.000.000 = Rp 9.000.000
        $this->assertEquals(30, $registration->getDpPercentage());
        $this->assertEquals(9000000, $registration->calculateDpAmount());

        // Ubah persentase ke 25% via setting
        SystemSetting::set('dp_percentage', 25, 'integer');
        $this->assertEquals(25, $registration->getDpPercentage());
        $this->assertEquals(7500000, $registration->calculateDpAmount());

        // Tambah jamaah kedua (total tagihan menjadi Rp 60.000.000)
        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Kedua',
            'relationship' => 'istri',
            'gender' => 'perempuan',
            'birth_date' => '1992-02-02',
            'birth_place' => 'Bandung',
            'nik' => '3201010101920002',
            'no_kk' => '3201010101900001',
            'has_ktp' => true,
        ]);

        $registration->load('members');

        // 25% dari Rp 60.000.000 = Rp 15.000.000
        $this->assertEquals(15000000, $registration->calculateDpAmount());

        // Kembalikan ke 30% -> 30% dari Rp 60.000.000 = Rp 18.000.000
        SystemSetting::set('dp_percentage', 30, 'integer');
        $this->assertEquals(18000000, $registration->calculateDpAmount());
    }

    public function test_admin_payment_modal_contains_calculated_dp_and_helper_text(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variant->id,
            'room_type' => 'quad',
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Utama',
            'relationship' => 'diri_sendiri',
            'gender' => 'laki-laki',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'has_ktp' => true,
        ]);

        Invoice::create([
            'registration_id' => $registration->id,
            'invoice_number' => 'INV-2026-0001',
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.registrations.show', $registration));

        $response->assertStatus(200);
        $response->assertSee('Catat Pembayaran Langsung');
        $response->assertSee('Estimasi DP 30% dari total Rp 30.000.000');
        $response->assertSee('9.000.000'); // default amount value formatted
    }

    public function test_agen_payment_form_contains_calculated_dp_and_helper_text(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'created_by' => $this->agen->id,
            'agent_id' => $this->agen->id,
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variant->id,
            'room_type' => 'quad',
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Agen',
            'relationship' => 'diri_sendiri',
            'gender' => 'laki-laki',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'has_ktp' => true,
        ]);

        Invoice::create([
            'registration_id' => $registration->id,
            'invoice_number' => 'INV-2026-0002',
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
        ]);

        $response = $this->actingAs($this->agen)->get(route('agen.bookings.payment.create', $registration));

        $response->assertStatus(200);
        $response->assertSee('Catat Pembayaran Jamaah');
        $response->assertSee('Estimasi DP 30% dari total Rp 30.000.000');
        $response->assertSee('9.000.000');
    }

    public function test_jamaah_dp_form_contains_calculated_dp_and_helper_text(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variant->id,
            'room_type' => 'quad',
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Mandiri',
            'relationship' => 'diri_sendiri',
            'gender' => 'laki-laki',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'has_ktp' => true,
        ]);

        Invoice::create([
            'registration_id' => $registration->id,
            'invoice_number' => 'INV-2026-0003',
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
        ]);

        $response = $this->actingAs($this->jamaah)->get(route('jamaah.payment.dp'));

        $response->assertStatus(200);
        $response->assertSee('Pembayaran Uang Muka (DP)');
        $response->assertSee('Estimasi DP 30% dari total Rp 30.000.000');
        $response->assertSee('9.000.000');
    }
}
