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
            'facilities' => '-',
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

    private function payload(Package $package, array $members, array $contact = [], string $source = 'walk_in'): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'registration_source' => $source,
            'penanggung_jawab' => array_merge([
                'email' => 'kontak.jamaah.' . uniqid() . '@zeintour.test',
                'phone' => '081234567890',
            ], $contact),
            'members' => $members,
        ];
    }

    public function test_admin_registration_stores_single_member_and_contact_without_creating_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Pertama Admin', '0001'),
        ], [
            'email' => 'keluarga.admin@zeintour.test',
            'phone' => '081200000001',
        ]));

        $registration = Registration::latest('id')->firstOrFail();
        $response->assertRedirect(route('admin.registrations.show', $registration));

        $this->assertNull($registration->user_id);
        $this->assertSame('keluarga.admin@zeintour.test', $registration->contact_email);
        $this->assertSame('081200000001', $registration->contact_phone);
        $this->assertSame($admin->id, $registration->created_by);
        $this->assertSame(1, $registration->members()->count());
        $this->assertSame('Jamaah Pertama Admin', $registration->members()->firstOrFail()->name);

        // Pendaftaran manual tidak lagi membuat akun login jamaah baru.
        $this->assertNull(User::where('email', 'keluarga.admin@zeintour.test')->first());

        // Invoice tetap terbentuk untuk pendaftaran.
        $this->assertInstanceOf(Invoice::class, $registration->invoice);
        $this->assertGreaterThan(0, (float) $registration->invoice->total_price);
    }

    public function test_super_admin_can_register_without_responsible_person_name(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $package = $this->makePackage();

        $response = $this->actingAs($superAdmin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Utama Superadmin', '0011'),
        ], [
            'email' => 'keluarga.superadmin@zeintour.test',
            'phone' => null,
        ], 'whatsapp'));

        $registration = Registration::latest('id')->firstOrFail();
        $response->assertRedirect(route('admin.registrations.show', $registration));

        $this->assertNull($registration->user_id);
        $this->assertSame('keluarga.superadmin@zeintour.test', $registration->contact_email);
        $this->assertNull($registration->contact_phone);
        $this->assertSame('Jamaah Utama Superadmin', $registration->members()->firstOrFail()->name);
    }

    public function test_agen_registration_records_agent_and_requires_at_least_one_contact(): void
    {
        $agen = User::factory()->create([
            'name' => 'Muhammad Fauzan',
            'phone' => '081299887766',
            'email' => 'agen.manual@zeintour.test',
            'role' => 'agen',
            'is_active' => true,
            'agent_status' => 'approved',
        ]);
        $package = $this->makePackage();

        // Agen wajib mengisi minimal salah satu kontak jamaah.
        $this->actingAs($agen)->post(route('agen.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Binaan Agen', '0021'),
        ], [
            'email' => null,
            'phone' => null,
        ]))->assertSessionHasErrors(['penanggung_jawab.email', 'penanggung_jawab.phone']);
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());

        $response = $this->actingAs($agen)->post(route('agen.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Binaan Agen', '0021'),
        ], [
            'email' => 'keluarga.agen@zeintour.test',
            'phone' => null,
        ]));

        $registration = Registration::latest('id')->firstOrFail();
        $response->assertRedirect(route('agen.bookings.show', $registration));

        $this->assertNull($registration->user_id);
        $this->assertSame($agen->id, $registration->created_by);
        $this->assertSame($agen->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
        $this->assertSame('Jamaah Binaan Agen', $registration->members()->firstOrFail()->name);
        $this->assertNull(User::where('email', 'keluarga.agen@zeintour.test')->first());
    }

    public function test_existing_jamaah_account_is_linked_only_when_both_contacts_match_and_is_not_overwritten(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        $existing = User::factory()->create([
            'name' => 'Nama Akun Tersimpan',
            'email' => 'akun.tersimpan@zeintour.test',
            'phone' => '6281299999999',
            'role' => 'jamaah',
        ]);

        // Email cocok tetapi nomor berbeda -> tidak ditautkan.
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Nama Jamaah Pertama Berbeda', '0031'),
        ], [
            'email' => $existing->email,
            'phone' => '081200000031',
        ]));
        $notLinked = Registration::where('contact_email', $existing->email)->latest('id')->firstOrFail();
        $this->assertNull($notLinked->user_id);

        // Email dan nomor cocok (setelah normalisasi 08/628) -> ditautkan.
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Nama Jamaah Kedua Berbeda', '0032'),
        ], [
            'email' => strtoupper($existing->email),
            'phone' => '081299999999',
        ]));
        $linked = Registration::where('contact_phone', '081299999999')->latest('id')->firstOrFail();
        $this->assertSame($existing->id, $linked->user_id);

        $existing->refresh();
        $this->assertSame('Nama Akun Tersimpan', $existing->name);
        $this->assertSame('6281299999999', $existing->phone);
        $this->assertSame(1, User::where('email', $existing->email)->count());
    }

    public function test_quota_rule_rejects_member_when_package_quota_exhausted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage(quota: 0);

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Kuota Habis', '0041'),
        ], ['email' => 'kuota.lebih@zeintour.test']));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('kuota', (string) session('error'));
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());
        $this->assertNull(User::where('email', 'kuota.lebih@zeintour.test')->first());
    }

    public function test_email_validation_and_single_member_limit_are_enforced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = $this->makePackage();

        // Email tidak valid tetap ditolak validasi.
        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Tanpa Kontak', '0051'),
        ], ['email' => 'bukan-email', 'phone' => '']));
        $response->assertSessionHasErrors('penanggung_jawab.email');

        // Lebih dari satu jamaah ditolak oleh aturan single-jamaah.
        $multi = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, [
            $this->member('Jamaah Satu', '0052'),
            $this->member('Jamaah Dua', '0053', 'istri'),
        ]));
        $multi->assertSessionHasErrors('members');
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());
    }
}
