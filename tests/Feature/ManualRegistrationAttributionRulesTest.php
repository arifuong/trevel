<?php

namespace Tests\Feature;

use App\Models\AgentCommission;
use App\Models\DocumentType;
use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use App\Policies\RegistrationPolicy;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManualRegistrationAttributionRulesTest extends TestCase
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
            $this->markTestSkipped('Manual attribution integration tests require the zein_tour_dp_audit MySQL copy.');
        }
    }

    private function makePackage(): Package
    {
        return Package::create([
            'name' => 'QA Pendaftaran Manual',
            'slug' => 'qa-manual-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 12,
            'price' => 30000000,
            'quota' => 20,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => 'QA',
        ]);
    }

    private function makeApprovedAgent(string $phoneSuffix): User
    {
        return User::factory()->create([
            'name' => 'Sari Pratama',
            'email' => 'qa.agent.' . uniqid() . '@qa.local',
            'phone' => '62813' . str_pad($phoneSuffix, 8, '0', STR_PAD_LEFT),
            'role' => 'agen',
            'agent_status' => 'approved',
            'is_active' => true,
        ]);
    }

    private function payload(Package $package, string $suffix): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'penanggung_jawab' => [
                'email' => "qa.manual.{$suffix}@qa.local",
                'phone' => '08120000' . str_pad((string) $suffix, 4, '0', STR_PAD_LEFT),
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

    public function test_agent_forces_own_creator_agent_and_source_even_if_request_spoofs_them(): void
    {
        $agentA = $this->makeApprovedAgent('1001');
        $agentB = $this->makeApprovedAgent('1002');
        $package = $this->makePackage();
        $payload = $this->payload($package, '1001');
        $payload['agent_id'] = $agentB->id;
        $payload['registration_source'] = 'whatsapp';

        $response = $this->actingAs($agentA)->post(route('agen.manual-registration.store'), $payload);
        $registration = Registration::where('contact_email', 'qa.manual.1001@qa.local')->firstOrFail();

        $response->assertRedirect(route('agen.bookings.show', $registration));
        $this->assertSame($agentA->id, $registration->created_by);
        $this->assertSame($agentA->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
        $this->assertNull($registration->user_id);
        $this->assertNull($registration->members()->firstOrFail()->relationship);
        $this->assertFalse(AgentCommission::where('registration_id', $registration->id)->exists());
    }

    public function test_admin_and_super_admin_cannot_submit_agent_attribution_and_keep_selected_channel(): void
    {
        $agent = $this->makeApprovedAgent('1003');
        $package = $this->makePackage();
        $admin = User::factory()->create(['role' => 'admin']);
        $payload = $this->payload($package, '1002');
        $payload['registration_source'] = 'telepon';
        $payload['agent_id'] = $agent->id;

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertSessionHasErrors('agent_id');
        $this->assertFalse(User::where('email', 'qa.manual.1002@qa.local')->exists());

        foreach ([['admin', '1003', 'whatsapp'], ['super_admin', '1004', 'walk_in']] as [$role, $suffix, $source]) {
            $operator = User::factory()->create(['role' => $role]);
            $cleanPayload = $this->payload($package, $suffix);
            $cleanPayload['registration_source'] = $source;
            $result = $this->actingAs($operator)->post(route('admin.manual-registration.store'), $cleanPayload);
            $registration = Registration::where('contact_email', "qa.manual.{$suffix}@qa.local")->firstOrFail();

            $result->assertRedirect(route('admin.registrations.show', $registration));
            $this->assertSame($operator->id, $registration->created_by);
            $this->assertNull($registration->agent_id);
            $this->assertSame($source, $registration->getRawOriginal('registration_source'));
            $this->assertNull($registration->user_id);
            $this->assertFalse(AgentCommission::where('registration_id', $registration->id)->exists());
        }
    }

    public function test_role_forms_show_operator_and_hide_irrelevant_controls(): void
    {
        $package = $this->makePackage();
        $agent = $this->makeApprovedAgent('1008');
        $agentResponse = $this->actingAs($agent)->get(route('agen.manual-registration.create'));
        $agentResponse->assertOk()
            ->assertDontSee('name="registration_source"', false)
            ->assertDontSee('name="agent_id"', false)
            ->assertDontSee('Pencatat pendaftaran')
            ->assertDontSee('Dicatat atas nama:')
            ->assertDontSee('Nama Akun (otomatis')
            ->assertDontSee('Nama Akun:</span>')
            ->assertSee('Email aktif milik jamaah.')
            ->assertSee('Nomor WhatsApp aktif milik jamaah.')
            ->assertDontSee('Hubungan Keluarga');

        $admin = User::factory()->create(['role' => 'super_admin']);
        $adminResponse = $this->actingAs($admin)->get(route('admin.manual-registration.create'));
        $adminResponse->assertOk()
            ->assertSee('name="registration_source"', false)
            ->assertDontSee('name="agent_id"', false)
            ->assertDontSee('Pencatat pendaftaran')
            ->assertDontSee('Dicatat atas nama:')
            ->assertDontSee('Nama Akun (otomatis')
            ->assertDontSee('Nama Akun:</span>')
            ->assertDontSee('Hubungan Keluarga');
    }

    public function test_agent_can_view_and_upload_manual_registration_only_when_creator_and_agent_match(): void
    {
        Storage::fake('public');
        $agentA = $this->makeApprovedAgent('1005');
        $agentB = $this->makeApprovedAgent('1006');
        $package = $this->makePackage();
        $payload = $this->payload($package, '1005');
        $this->actingAs($agentA)->post(route('agen.manual-registration.store'), $payload);
        $registration = Registration::where('contact_email', 'qa.manual.1005@qa.local')->firstOrFail();
        $member = $registration->members()->firstOrFail();

        $this->actingAs($agentA)->get(route('agen.bookings.show', $registration))
            ->assertOk()
            ->assertSeeText("Dicatat atas nama: {$agentA->name} (Agen)")
            ->assertSeeText("Agen terkait: {$agentA->name}");

        $documentType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();
        $uploadUrl = route('agen.members.documents.upload', [$member, $documentType]);

        $this->actingAs($agentB)->post($uploadUrl, ['file' => UploadedFile::fake()->create('qa.pdf', 100, 'application/pdf')])
            ->assertForbidden();
        $this->actingAs($agentA)->post($uploadUrl, ['file' => UploadedFile::fake()->create('qa.pdf', 100, 'application/pdf')])
            ->assertRedirect();

        $registration->refresh();
        $registration->created_by = $agentB->id;
        $registration->save();
        $this->actingAs($agentA)->get(route('agen.bookings.show', $registration))->assertForbidden();
        $this->actingAs($agentA)->post($uploadUrl, ['file' => UploadedFile::fake()->create('qa-retry.pdf', 100, 'application/pdf')])
            ->assertForbidden();
    }

    public function test_referral_registration_without_manual_creator_keeps_existing_agent_access(): void
    {
        $agent = $this->makeApprovedAgent('1007');
        $registration = new Registration();
        $registration->agent_id = $agent->id;
        $registration->created_by = null;
        $policy = app(RegistrationPolicy::class);

        $this->assertTrue($policy->view($agent, $registration));
        $this->assertTrue($policy->uploadDocument($agent, $registration));
    }

    public function test_manual_form_rejects_multiple_members_and_keeps_submitted_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $package = null;
        for ($attempt = 0; $attempt < 20; $attempt++) {
            $candidate = Package::create([
                'name' => 'QA Kuota Manual',
                'slug' => 'qa-manual-quota-' . uniqid(),
                'package_type' => 'umrah',
                'duration' => 12,
                'price' => 30000000,
                'quota' => 1,
                'departure_date' => now()->addMonths(2),
                'status' => 'aktif',
                'facilities' => 'QA',
            ]);

            if (!$candidate->variants()->exists()) {
                $package = $candidate;
                break;
            }
        }
        $this->assertNotNull($package, 'Could not find a QA package ID without existing variants.');
        $payload = $this->payload($package, '1006');
        $payload['registration_source'] = 'walk_in';
        $payload['members'][] = array_merge($payload['members'][0], [
            'name' => 'QA Jamaah Kedua 1006',
            'nik' => '3201010101011007',
            'relationship' => 'istri',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertSessionHasErrors('members')
            ->assertSessionHas('_old_input.members.0.name', 'QA Jamaah 1006')
            ->assertSessionHas('_old_input.members.1.name', 'QA Jamaah Kedua 1006');
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());
        $this->assertFalse(User::where('email', 'qa.manual.1006@qa.local')->exists());
    }
}
