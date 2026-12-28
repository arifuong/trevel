<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgentReferralShareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://127.0.0.1:8000']);
    }

    private function agent(string $code, array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Agen ' . $code,
            'email' => strtolower($code) . '@agency.test',
            'password' => Hash::make('password'),
            'role' => 'agen',
            'agent_code' => $code,
            'agent_status' => 'approved',
            'is_active' => true,
            'phone' => '081234567890',
        ], $overrides));
    }

    private function package(): Package
    {
        return Package::create([
            'name' => 'Paket Uji Referral',
            'slug' => 'paket-uji-referral-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 12,
            'price' => 30000000,
            'quota' => 20,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => 'Hotel dan transportasi',
        ]);
    }

    private function registrationPayload(Package $package): array
    {
        Storage::fake('public');

        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'has_ktp' => '1',
            'members' => [[
                'name' => 'Jamaah Referral Uji',
                'nik' => '3201010101010001',
                'no_kk' => '3201010101010000',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-01-01',
                'gender' => 'laki-laki',
                'relationship' => 'diri_sendiri',
                'marital_status' => 'menikah',
                'address' => 'Alamat Uji',
                'has_ktp' => '1',
                'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
                'kk_file' => UploadedFile::fake()->image('kk.jpg'),
            ]],
        ];
    }

    public function test_booking_page_shares_logged_in_agents_own_registration_link(): void
    {
        foreach (['AGENT-A-123', 'AGENT-B-456'] as $code) {
            $agent = $this->agent($code);
            $response = $this->actingAs($agent)->get(route('agen.bookings.index'));

            $response->assertOk()
                ->assertSee('http://127.0.0.1:8000/daftar?ref=' . $code, false)
                ->assertSee('Salin kode')
                ->assertSee('Salin pesan untuk TikTok / Instagram');
        }
    }

    public function test_public_referral_registers_user_and_registration_to_agent_from_code(): void
    {
        $this->mock(\App\Services\BetterAuthClient::class, function ($mock) {
            $mock->shouldReceive('signUp')->once()->andReturn(['user' => ['id' => 'ba-1'], 'token' => 'tok-1']);
        });

        $agent = $this->agent('AGENT-PUBLIC-789');
        $this->get(route('register', ['ref' => $agent->agent_code]))->assertOk();

        $this->post(route('register'), [
            'name' => 'Jamaah Uji Referral',
            'email' => 'jamaah.referral@example.test',
            'phone' => '081200001111',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect();

        $jamaah = User::where('email', 'jamaah.referral@example.test')->firstOrFail();
        $this->assertSame($agent->id, $jamaah->referred_by_agent_id);

        $this->post(route('jamaah.registration.store'), $this->registrationPayload($this->package()))
            ->assertSessionHasNoErrors();
        $registration = Registration::where('user_id', $jamaah->id)->firstOrFail();
        $this->assertSame($agent->id, $registration->agent_id);
    }

    public function test_invalid_inactive_and_unapproved_referrals_keep_existing_handling(): void
    {
        $this->get(route('register', ['ref' => 'DOES-NOT-EXIST']))
            ->assertRedirect(route('register'))
            ->assertSessionHas('error', 'Kode referral agen tidak valid atau sudah tidak aktif.');

        $inactive = $this->agent('AGENT-INACTIVE', ['is_active' => false]);
        $this->get(route('register', ['ref' => $inactive->agent_code]))
            ->assertRedirect(route('register'))
            ->assertSessionHas('error');

        $unapproved = $this->agent('AGENT-PENDING', ['agent_status' => 'pending']);
        $this->get(route('register', ['ref' => $unapproved->agent_code]))
            ->assertRedirect(route('register'))
            ->assertSessionHas('error');
    }

    public function test_share_message_exposes_only_travel_name_invitation_and_referral_code(): void
    {
        $agent = $this->agent('AGENT-PRIVATE-987', [
            'name' => 'Nama Privat Agen',
            'email' => 'rahasia@example.test',
            'phone' => '081298765432',
        ]);

        $response = $this->actingAs($agent)->get(route('agen.bookings.index'));
        preg_match('/<script>\s*(\(\(\) => \{.*?\}\)\(\));\s*<\/script>/s', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[1] ?? null);
        $shareScript = $matches[1];
        $this->assertStringContainsString('Yuk, daftar paket umrah bersama PT. Zein Internasional (Zeintour)!', $shareScript);
        $this->assertStringContainsString('AGENT-PRIVATE-987', $shareScript);
        $this->assertStringNotContainsString('rahasia@example.test', $shareScript);
        $this->assertStringNotContainsString('081298765432', $shareScript);
        $this->assertStringNotContainsString('Nama Privat Agen', $shareScript);
    }

    public function test_agent_page_does_not_allow_using_another_agents_code_as_share_target(): void
    {
        $agentA = $this->agent('AGENT-OWNER-111');
        $agentB = $this->agent('AGENT-OTHER-222');

        $this->actingAs($agentA)->get(route('agen.bookings.index'))
            ->assertSee('AGENT-OWNER-111')
            ->assertDontSee('AGENT-OTHER-222');

        $this->actingAs($agentB)->get(route('agen.bookings.index'))
            ->assertSee('AGENT-OTHER-222')
            ->assertDontSee('AGENT-OWNER-111');
    }

    private function manualPayload(Package $package, string $suffix): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'penanggung_jawab' => [
                'email' => "jamaah.manual.{$suffix}@example.test",
                'phone' => '08120000' . str_pad($suffix, 4, '0', STR_PAD_LEFT),
            ],
            'members' => [[
                'name' => "Jamaah Manual {$suffix}",
                'nik' => '320101010101' . str_pad($suffix, 4, '0', STR_PAD_LEFT),
                'no_kk' => '3201010101010000',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-01-01',
                'gender' => 'laki-laki',
                'relationship' => 'diri_sendiri',
                'marital_status' => 'menikah',
                'address' => 'Alamat Uji',
                'has_ktp' => '1',
            ]],
        ];
    }

    public function test_jamaah_can_enter_referral_code_on_package_form_or_see_prefilled_code_from_link(): void
    {
        $this->mock(\App\Services\BetterAuthClient::class, function ($mock) {
            $mock->shouldReceive('signUp')->once()->andReturn(['user' => ['id' => 'ba-manual-ref'], 'token' => 'tok-ref']);
        });

        $agent = $this->agent('ZEIN990011');

        // Register form no longer has the referral field; the link still stores attribution.
        $this->get(route('register', ['ref' => $agent->agent_code]))
            ->assertOk()
            ->assertDontSee('name="referral_code"', false);

        $this->post(route('register'), [
            'name' => 'Jamaah Manual Ref',
            'email' => 'jamaah.manual.ref@example.test',
            'phone' => '081200002222',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect();

        $jamaah = User::where('email', 'jamaah.manual.ref@example.test')->firstOrFail();
        $this->assertSame($agent->id, $jamaah->referred_by_agent_id);

        // Package form shows the referral field prefilled from the link attribution.
        $this->get(route('jamaah.registration.create'))
            ->assertOk()
            ->assertSee('name="referral_code"', false)
            ->assertSee('value="ZEIN990011"', false);

        // Invalid manual referral code is rejected on package registration.
        $this->post(route('jamaah.registration.store'), array_merge(
            $this->registrationPayload($this->package()),
            ['referral_code' => 'KODE-SALAH']
        ))->assertSessionHasErrors('referral_code');

        // Valid manual referral code (case-insensitive) attributes the registration to that agent.
        $otherAgent = $this->agent('ZEIN990022');
        $this->post(route('jamaah.registration.store'), array_merge(
            $this->registrationPayload($this->package()),
            ['referral_code' => 'zein990022']
        ))->assertSessionHasNoErrors();

        $registration = Registration::where('user_id', $jamaah->id)->firstOrFail();
        $this->assertSame($otherAgent->id, $registration->agent_id);
    }

    public function test_admin_package_form_has_referral_code_and_can_attribute_registration_to_agent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = $this->agent('ZEIN-ADMIN-01');
        $package = $this->package();

        $this->actingAs($admin)->get(route('admin.manual-registration.create'))
            ->assertOk()
            ->assertSee('name="referral_code"', false)
            ->assertSee('Kode Referral Agen');

        // Invalid code is rejected before creating the registration.
        $invalid = $this->manualPayload($package, '2001');
        $invalid['registration_source'] = 'whatsapp';
        $invalid['referral_code'] = 'KODE-SALAH';
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $invalid)
            ->assertSessionHasErrors('referral_code');

        $payload = $this->manualPayload($package, '2002');
        $payload['registration_source'] = 'whatsapp';
        $payload['referral_code'] = strtolower($agent->agent_code);

        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload)
            ->assertSessionHasNoErrors();

        $registration = Registration::where('contact_email', 'jamaah.manual.2002@example.test')->firstOrFail();
        $this->assertSame($admin->id, $registration->created_by);
        $this->assertSame($agent->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
    }

    public function test_agent_package_form_shows_own_referral_code_and_keeps_attribution_to_self(): void
    {
        $agent = $this->agent('AGEN-OWN-77', [
            'name' => 'Siti Aminah',
            'email' => 'siti.aminah@example.test',
            'phone' => '081298765432',
        ]);
        $otherAgent = $this->agent('AGEN-OTHER-88', [
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@example.test',
            'phone' => '081298765433',
        ]);
        $package = $this->package();

        $this->actingAs($agent)->get(route('agen.manual-registration.create'))
            ->assertOk()
            ->assertSee('name="referral_code"', false)
            ->assertSee('value="' . $agent->agent_code . '"', false);

        $payload = $this->manualPayload($package, '2003');
        $payload['referral_code'] = $otherAgent->agent_code;

        $this->actingAs($agent)->post(route('agen.manual-registration.store'), $payload)
            ->assertSessionHasNoErrors();

        $registration = Registration::where('contact_email', 'jamaah.manual.2003@example.test')->firstOrFail();
        $this->assertSame($agent->id, $registration->created_by);
        $this->assertSame($agent->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
    }
}
