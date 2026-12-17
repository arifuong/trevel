<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function createPackageAndVariant(): array
    {
        $package = Package::create([
            'name' => 'Umrah Reguler',
            'slug' => 'umrah-reguler-' . uniqid(),
            'category' => 'ekonomi',
            'duration' => '9 Hari',
            'facilities' => 'Hotel, Tiket PP, Visa',
            'price' => 25000000,
            'dp_amount' => 5000000,
            'quota' => 40,
            'status' => 'aktif',
            'departure_date' => now()->addMonths(2),
            'return_date' => now()->addMonths(2)->addDays(9),
        ]);

        $variant = PackageVariant::create([
            'package_id' => $package->id,
            'name' => 'Quad',
            'price' => 25000000,
            'quota' => 40,
        ]);

        return [$package, $variant];
    }

    public function test_jamaah_cannot_access_other_jamaah_invoice_or_documents(): void
    {
        [$package, $variant] = $this->createPackageAndVariant();

        $jamaahA = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);
        $jamaahB = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);

        $regB = Registration::create([
            'user_id' => $jamaahB->id,
            'package_id' => $package->id,
            'package_variant_id' => $variant->id,
            'registration_number' => 'REG-' . uniqid(),
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            'total_price' => 25000000,
        ]);

        $memberB = RegistrationMember::create([
            'registration_id' => $regB->id,
            'name' => 'Jamaah B',
            'nik' => '3201010101010001',
            'no_kk' => '3201010101010002',
            'gender' => 'L',
        ]);

        // Jamaah A mencoba mengakses invoice Jamaah B
        $this->actingAs($jamaahA)
            ->get(route('documents.invoice', $regB))
            ->assertForbidden();

        // Jamaah A mencoba mengakses PDF invoice Jamaah B
        $this->actingAs($jamaahA)
            ->get(route('documents.invoice.pdf', $regB))
            ->assertForbidden();

        // Jamaah A mencoba mengakses dokumen member Jamaah B
        $this->actingAs($jamaahA)
            ->get(route('documents.member-file.show', [$memberB, 'ktp']))
            ->assertForbidden();
    }

    public function test_agen_cannot_access_other_agen_bookings(): void
    {
        [$package, $variant] = $this->createPackageAndVariant();

        $agenA = User::factory()->create(['role' => 'agen', 'agent_status' => 'approved', 'is_active' => true]);
        $agenB = User::factory()->create(['role' => 'agen', 'agent_status' => 'approved', 'is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);

        $regB = Registration::create([
            'user_id' => $jamaah->id,
            'agent_id' => $agenB->id,
            'created_by' => $agenB->id,
            'package_id' => $package->id,
            'package_variant_id' => $variant->id,
            'registration_number' => 'REG-' . uniqid(),
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            'total_price' => 25000000,
        ]);

        // Agen A mencoba melihat detail booking Agen B
        $this->actingAs($agenA)
            ->get(route('agen.bookings.show', $regB))
            ->assertForbidden();

        // Agen A mencoba membuka form pembayaran booking Agen B
        $this->actingAs($agenA)
            ->get(route('agen.bookings.payment.create', $regB))
            ->assertForbidden();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);
        $agen = User::factory()->create(['role' => 'agen', 'agent_status' => 'approved', 'is_active' => true]);

        $this->actingAs($jamaah)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($agen)
            ->getJson(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_deactivated_users_cannot_access_portals(): void
    {
        $inactiveAdmin = User::factory()->create(['role' => 'admin', 'is_active' => false]);
        $inactiveJamaah = User::factory()->create(['role' => 'jamaah', 'is_active' => false]);

        $this->actingAs($inactiveAdmin)
            ->getJson(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($inactiveJamaah)
            ->getJson(route('jamaah.dashboard'))
            ->assertForbidden();
    }

    public function test_image_delivery_blocks_private_folders_and_traversal(): void
    {
        $this->get('/img/documents/ktp/secret.jpg')->assertNotFound();
        $this->get('/img/payments/dp/proof.jpg')->assertNotFound();
        $this->get('/img/packages/../../.env')->assertNotFound();
    }

    public function test_logout_invalidates_session(): void
    {
        $jamaah = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);

        $this->actingAs($jamaah)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();

        $this->get(route('jamaah.dashboard'))
            ->assertRedirect(route('login'));
    }
}
