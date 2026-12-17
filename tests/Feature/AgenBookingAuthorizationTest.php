<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgenBookingAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function createPackage(): Package
    {
        return Package::create([
            'name' => 'Paket Umrah Barokah',
            'package_type' => 'umrah_reguler',
            'duration' => 9,
            'facilities' => 'Hotel, Makan, Transport',
            'departure_date' => now()->addMonths(2),
            'quota' => 45,
            'price' => 30000000,
            'status' => 'aktif',
        ]);
    }

    public function test_agen_can_view_own_booking()
    {
        $agen = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
        ]);

        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $response = $this->actingAs($agen)->get(route('agen.bookings.show', $registration));

        $response->assertStatus(200);
        $response->assertViewIs('agen.bookings.show');
    }

    public function test_agen_cannot_view_other_agen_booking()
    {
        $agen1 = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $agen2 = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
        ]);

        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen1->id,
            'agent_id' => $agen1->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $response = $this->actingAs($agen2)->get(route('agen.bookings.show', $registration));

        $response->assertStatus(403);
    }

    public function test_admin_can_view_any_booking()
    {
        $admin = User::factory()->agen()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $agen = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
        ]);

        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $this->assertTrue($admin->can('view', $registration));
    }

    public function test_agen_can_access_payment_for_own_booking()
    {
        $agen = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
        ]);

        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        $response = $this->actingAs($agen)->get(route('agen.bookings.payment.create', $registration));

        $response->assertStatus(200);
        $response->assertViewIs('agen.bookings.payment');
    }

    public function test_agen_cannot_access_payment_for_other_agen_booking()
    {
        $agen1 = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $agen2 = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
        ]);

        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen1->id,
            'agent_id' => $agen1->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        $response = $this->actingAs($agen2)->get(route('agen.bookings.payment.create', $registration));

        $response->assertStatus(403);
    }
}
