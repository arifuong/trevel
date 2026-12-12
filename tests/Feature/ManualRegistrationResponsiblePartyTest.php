<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManualRegistrationResponsiblePartyTest extends TestCase
{
    use RefreshDatabase;

    private function makePackage(int $quota = 20): Package
    {
        return Package::create([
            'name' => 'Umrah Uji Penanggung Jawab',
            'slug' => 'umrah-uji-penanggung-jawab-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 12,
            'price' => 30000000,
            'quota' => $quota,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => "Hotel Makkah ★5\nHotel Madinah ★4",
        ]);
    }

    private function member(string $name, string $nikSuffix, string $relationship = 'diri_sendiri'): array
    {
        return [
            'name' => $name,
            'nik' => '320101010101' . $nikSuffix,
            'no_kk' => '3201010101010000',
            'birth_place' => 'Bandung',
            'birth_date' => '1990-01-01',
            'gender' => 'laki-laki',
            'relationship' => $relationship,
            'marital_status' => 'menikah',
            'address' => 'Jl. Uji No. 1 Bandung',
            'has_ktp' => '1',
        ];
    }

    private function payload(Package $package, array $members, array $account = []): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'registration_source' => 'walk_in',
            'penanggung_jawab' => array_merge([
                'email' => 'akun.jamaah.' . uniqid() . '@zeintour.test',
                'phone' => '081234567890',
            ], $account),
            'members' => $members,
        ];
    }

    public function test_admin_registration_derives_account_name_from_first_member_without_name_input(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        $payload = $this->payload($package, [
            $this->member('Jamaah Pertama Admin', '0001'),
            $this->member('Jamaah Kedua Admin', '0002', 'istri'),
        ], ['email' => 'keluarga.admin@zeintour.test', 'phone' => '081200000001']);

        $this->assertArrayNotHasKey('name', $payload['penanggung_jawab']);

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $registration = Registration::latest('id')->first();
        $this->assertNotNull($registration);
        $response->assertRedirect(route('admin.registrations.show', $registration));

        $account = User::where('email', 'keluarga.admin@zeintour.test')->first();
        $this->assertNotNull($account);
        $this->assertSame('Jamaah Pertama Admin', $account->name);
        $this->assertSame('081200000001', $account->phone);
        $this->assertSame($account->id, $registration->user_id);
        $this->assertSame($admin->id, $registration->created_by);

        // Invoice tetap terbentuk untuk pendaftaran.
        $this->assertInstanceOf(Invoice::class, $registration->invoice);
        $this->assertGreaterThan(0, (float) $registration->invoice->total_price);
    }

    public function test_super_admin_can_register_without_responsible_person_name(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $package = $this->makePackage();

        $payload = $this->payload($package, [
            $this->member('Jamaah Utama Superadmin', '0011'),
        ], ['email' => 'keluarga.superadmin@zeintour.test']);

        $response = $this->actingAs($superAdmin)->post(route('admin.manual-registration.store'), $payload);
        $registration = Registration::latest('id')->first();

        $this->assertNotNull($registration);
        $response->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertSame(
            'Jamaah Utama Superadmin',
            User::where('email', 'keluarga.superadmin@zeintour.test')->value('name')
        );
    }

    public function test_agen_registration_derives_account_name_from_first_member(): void
    {
        $agen = User::factory()->create([
            'role' => 'agen',
            'is_active' => true,
            'agent_status' => 'approved',
        ]);
        $package = $this->makePackage();

        $payload = $this->payload($package, [
            $this->member('Jamaah Binaan Agen', '0021'),
        ], ['email' => 'keluarga.agen@zeintour.test']);

        $response = $this->actingAs($agen)->post(route('agen.manual-registration.store'), $payload);
        $registration = Registration::latest('id')->first();

        $this->assertNotNull($registration);
        $response->assertRedirect(route('agen.bookings.show', $registration));
        $this->assertSame($agen->id, $registration->agent_id);
        $this->assertSame(
            'Jamaah Binaan Agen',
            User::where('email', 'keluarga.agen@zeintour.test')->value('name')
        );
    }

    public function test_existing_jamaah_account_name_is_not_overwritten(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        $existing = User::factory()->create([
            'name' => 'Nama Akun Tersimpan',
            'email' => 'akun.tersimpan@zeintour.test',
            'phone' => '081299999999',
            'role' => 'jamaah',
        ]);

        $payload = $this->payload($package, [
            $this->member('Nama Jamaah Pertama Berbeda', '0031'),
        ], ['email' => $existing->email, 'phone' => '081200000031']);

        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $existing->refresh();
        $registration = Registration::latest('id')->first();

        $this->assertSame('Nama Akun Tersimpan', $existing->name);
        $this->assertSame('081299999999', $existing->phone);
        $this->assertSame($existing->id, $registration->user_id);
        $this->assertSame(1, User::where('email', $existing->email)->count());
    }

    public function test_quota_rule_still_rejects_members_exceeding_remaining_quota(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage(quota: 1);

        $payload = $this->payload($package, [
            $this->member('Jamaah Kuota Satu', '0041'),
            $this->member('Jamaah Kuota Dua', '0042', 'istri'),
        ], ['email' => 'kuota.lebih@zeintour.test']);

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Sisa kuota paket', (string) session('error'));
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());
        $this->assertNull(User::where('email', 'kuota.lebih@zeintour.test')->first());
    }

    public function test_email_and_phone_are_still_required(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        $payload = $this->payload($package, [
            $this->member('Jamaah Tanpa Kontak', '0051'),
        ], ['email' => '', 'phone' => '']);

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertSessionHasErrors(['penanggung_jawab.email', 'penanggung_jawab.phone']);
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());
    }
}
