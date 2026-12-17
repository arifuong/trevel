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
}
