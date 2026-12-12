<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use App\Services\AgentProfileReadiness;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AgentProfileReadinessTest extends TestCase
{
    use DatabaseTransactions;

    protected function connectionsToTransact(): array
    {
        return config('database.default') === 'mysql'
            && config('database.connections.mysql.database') === 'zein_tour_dp_audit'
            ? ['mysql']
            : [];
    }

    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'mysql'
            || config('database.connections.mysql.database') !== 'zein_tour_dp_audit') {
            $this->markTestSkipped('Agent profile integration tests require the zein_tour_dp_audit MySQL copy.');
        }
    }

    private function makeAgent(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Rina Setyaningrum',
            'email' => 'qa.agent.' . uniqid() . '@qa.local',
            'phone' => '6281390000111',
            'role' => 'agen',
            'agent_status' => 'approved',
            'is_active' => true,
        ], $attributes));
    }

    private function makePackage(): Package
    {
        return Package::create([
            'name' => 'QA Paket Profil Agen',
            'slug' => 'qa-agent-profile-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 12,
            'price' => 30000000,
            'quota' => 20,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => 'QA',
        ]);
    }

    private function registrationPayload(Package $package, string $suffix): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'penanggung_jawab' => [
                'email' => "qa.jamaah.{$suffix}@qa.local",
                'phone' => '081200000000',
            ],
            'members' => [[
                'name' => "QA Jamaah {$suffix}",
                'nik' => '320101010101' . str_pad((string) $suffix, 4, '0', STR_PAD_LEFT),
                'no_kk' => '3201010101010000',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-01-01',
                'gender' => 'laki-laki',
                'marital_status' => 'menikah',
                'address' => 'Alamat QA',
                'has_ktp' => '1',
            ]],
        ];
    }

    public function test_phone_normalization_covers_08_62_plus62_duplicate_empty_and_placeholder(): void
    {
        $readiness = app(AgentProfileReadiness::class);
        $agent = $this->makeAgent([
            'name' => 'Siti Aminah',
            'phone' => '0813900005555',
        ]);

        $this->assertSame([], $readiness->issues($agent));
        $this->assertSame([], $readiness->issues($agent, 'Siti Aminah', '6281390005555'));

        $plus62 = $readiness->issues($agent, 'Siti Aminah', '+6281390005555');
        $this->assertArrayHasKey('phone', $plus62);
        $this->assertStringContainsString('format Indonesia', $plus62['phone']);

        $emptyPhone = $readiness->issues($agent, 'Siti Aminah', '');
        $this->assertArrayHasKey('phone', $emptyPhone);

        $emptyName = $readiness->issues($agent, '', '0813900005555');
        $this->assertArrayHasKey('name', $emptyName);

        $placeholderPhone = $readiness->issues($agent, 'Siti Aminah', '081234567890');
        $this->assertArrayHasKey('phone', $placeholderPhone);
        $this->assertStringContainsString('nomor contoh', $placeholderPhone['phone']);

        $placeholderName = $readiness->issues($agent, 'Agen Test', '0813900005555');
        $this->assertArrayHasKey('name', $placeholderName);

        User::factory()->create([
            'name' => 'Pemilik Nomor Lain',
            'email' => 'qa.phone.plus62@qa.local',
            'phone' => '+6281390005777',
            'role' => 'jamaah',
        ]);
        $duplicate = $readiness->issues($agent, 'Siti Aminah', '081390005777');
        $this->assertArrayHasKey('phone', $duplicate);
        $this->assertStringContainsString('sudah digunakan', $duplicate['phone']);

        $duplicate62 = $readiness->issues($agent, 'Siti Aminah', '6281390005777');
        $this->assertArrayHasKey('phone', $duplicate62);
        $this->assertStringContainsString('sudah digunakan', $duplicate62['phone']);
    }

    public function test_manual_forms_hide_operator_and_automatic_account_name_boxes_for_every_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $agent = $this->makeAgent();

        foreach ([
            [$admin, route('admin.manual-registration.create')],
            [$superAdmin, route('admin.manual-registration.create')],
            [$agent, route('agen.manual-registration.create')],
        ] as [$user, $url]) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk()
                ->assertDontSee('Pencatat pendaftaran')
                ->assertDontSee('Dicatat atas nama:')
                ->assertDontSee('Nama Akun (otomatis')
                ->assertDontSee('Nama Akun:</span>');
            $response->assertSee('Email aktif milik jamaah.')
                ->assertSee('Nomor WhatsApp aktif milik jamaah.')
                ->assertSee('Satu pendaftaran untuk satu jamaah')
                ->assertDontSee('Hubungan Keluarga');
        }
    }

    public function test_incomplete_agent_is_redirected_on_page_and_direct_post_until_profile_is_completed(): void
    {
        $agent = $this->makeAgent([
            'name' => 'QA Agen Placeholder',
            'phone' => '081234567890',
        ]);
        $package = $this->makePackage();

        $this->actingAs($agent)->put(route('agen.account-settings.update-profile'), [
            'name' => 'QA Agen Placeholder',
            'phone' => '081234567890',
        ])->assertSessionHasErrors(['name', 'phone']);
        $this->actingAs($this->makeAgent(['name' => '', 'phone' => '6281390000410']))
            ->get(route('agen.manual-registration.create'))
            ->assertRedirect(route('agen.account-settings.index'))
            ->assertSessionHas('error');
        $this->actingAs($agent)->get(route('agen.manual-registration.create'))
            ->assertRedirect(route('agen.account-settings.index'))
            ->assertSessionHas('error');
        $this->actingAs($agent)->post(route('agen.manual-registration.store'), $this->registrationPayload($package, '4101'))
            ->assertRedirect(route('agen.account-settings.index'))
            ->assertSessionHas('error');
        $this->assertFalse(User::where('email', 'qa.jamaah.4101@qa.local')->exists());
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());

        $this->actingAs($agent)->put(route('agen.account-settings.update-profile'), [
            'name' => 'Dewi Kartika',
            'phone' => '081390000411',
        ])->assertRedirect();

        $agent->refresh();
        $this->assertSame('Dewi Kartika', $agent->name);
        $this->assertSame('6281390000411', $agent->phone);

        $response = $this->actingAs($agent)->post(route('agen.manual-registration.store'), $this->registrationPayload($package, '4102'));
        $registration = Registration::where('contact_email', 'qa.jamaah.4102@qa.local')->firstOrFail();
        $response->assertRedirect(route('agen.bookings.show', $registration));
        $this->assertSame($agent->id, $registration->created_by);
        $this->assertSame($agent->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
        $this->assertNull($registration->user_id);
        $this->assertSame('QA Jamaah 4102', $registration->members()->firstOrFail()->name);
    }

    public function test_agent_profile_form_explains_real_name_and_active_phone_requirement(): void
    {
        $agent = $this->makeAgent();

        $this->actingAs($agent)->get(route('agen.account-settings.index'))
            ->assertOk()
            ->assertSee('Gunakan nama sesuai KTP dan nomor telepon/WhatsApp aktif.');
    }

    public function test_profile_rejects_phone_numbers_that_duplicate_after_indonesia_prefix_normalization(): void
    {
        $agent = $this->makeAgent(['phone' => '6281390000223']);
        User::factory()->create([
            'name' => 'QA Jamaah Duplicate Phone',
            'email' => 'qa.jamaah.phone.duplicate@qa.local',
            'phone' => '6281390000222',
            'role' => 'jamaah',
        ]);

        $response = $this->actingAs($agent)->put(route('agen.account-settings.update-profile'), [
            'name' => 'Dewi Kartika',
            'phone' => '081390000222',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertSame('6281390000223', $agent->fresh()->phone);
    }
}
