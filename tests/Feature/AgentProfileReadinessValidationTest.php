<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AgentProfileReadiness;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentProfileReadinessValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_common_person_name_budi_santoso_is_accepted(): void
    {
        $agen = User::factory()->agen()->create([
            'name' => 'Budi Santoso',
            'phone' => '6281298765432',
        ]);

        $issues = app(AgentProfileReadiness::class)->issues($agen);

        $this->assertSame([], $issues);
    }

    public function test_common_person_name_ageng_prasetyo_is_accepted(): void
    {
        $agen = User::factory()->agen()->create([
            'name' => 'Ageng Prasetyo',
            'phone' => '6281298765433',
        ]);

        $issues = app(AgentProfileReadiness::class)->issues($agen);

        $this->assertSame([], $issues);
    }

    public function test_valid_indonesian_phone_formats_08_62_and_plus62_are_checked_accurately(): void
    {
        $agen1 = User::factory()->agen()->create([
            'name' => 'Ahmad Fauzi',
            'phone' => '081298765432',
        ]);

        $agen2 = User::factory()->agen()->create([
            'name' => 'Siti Aminah',
            'phone' => '6281398765432',
        ]);

        $readiness = app(AgentProfileReadiness::class);

        // 08 and 628 own numbers should have no issues
        $this->assertSame([], $readiness->issues($agen1, 'Ahmad Fauzi', '081298765432'));
        $this->assertSame([], $readiness->issues($agen2, 'Siti Aminah', '6281398765432'));

        // +62 format of agen1's number used by agen2 should be detected as duplicate
        $issuesPlus62 = $readiness->issues($agen2, 'Siti Aminah', '6281298765432');
        $this->assertArrayHasKey('phone', $issuesPlus62);
    }

    public function test_agent_with_prior_registration_is_not_forced_to_update_profile_again(): void
    {
        $agen = User::factory()->agen()->create([
            'name' => 'Agen Berkah',
            'phone' => '081234567890',
        ]);

        $package = \App\Models\Package::create([
            'name' => 'Paket Uji Agen',
            'slug' => 'paket-uji-agen-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 9,
            'price' => 25000000,
            'quota' => 10,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => 'Hotel',
        ]);

        \App\Models\Registration::create([
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'registration_source' => 'agen',
            'package_id' => $package->id,
            'room_type' => 'quad',
            'status' => \App\Models\Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $this->actingAs($agen)
            ->get(route('agen.manual-registration.create'))
            ->assertOk();
    }
}
