<?php

namespace Tests\Feature;

use App\Contracts\WhatsAppNotificationInterface;
use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\DocumentRequirementService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class ManualRegistrationSingleJamaahTest extends TestCase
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
            $this->markTestSkipped('Manual registration tests require the zein_tour_dp_audit MySQL copy.');
        }
    }

    private function makePackage(int $quota = 20): Package
    {
        return Package::create([
            'name' => 'QA Pendaftaran Jamaah Tunggal',
            'slug' => 'qa-single-' . uniqid(),
            'package_type' => 'umrah',
            'duration' => 12,
            'price' => 30000000,
            'quota' => $quota,
            'departure_date' => now()->addMonths(2),
            'status' => 'aktif',
            'facilities' => 'QA',
        ]);
    }

    private function payload(Package $package, string $suffix, array $contact = []): array
    {
        return [
            'package_id' => $package->id,
            'room_type' => 'quad',
            'registration_source' => 'walk_in',
            'penanggung_jawab' => array_merge([
                'email' => null,
                'phone' => null,
            ], $contact),
            'members' => [[
                'name' => "QA Jamaah {$suffix}",
                'nik' => '320101010101' . str_pad((string) $suffix, 4, '0', STR_PAD_LEFT),
                'no_kk' => '3201010101010000',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-01-01',
                'gender' => 'laki-laki',
                'marital_status' => 'belum_menikah',
                'address' => 'Alamat QA',
                'has_ktp' => '1',
            ]],
        ];
    }

    private function makeAdmin(string $phone = '081299900001'): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'name' => 'QA Admin Pencatat',
            'phone' => $phone,
        ]);
    }

    public function test_admin_can_register_one_jamaah_without_account_and_contact_can_be_empty(): void
    {
        $admin = $this->makeAdmin();
        $package = $this->makePackage();
        $payload = $this->payload($package, '5101');

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);
        $registration = Registration::where('contact_email', null)->latest('id')->firstOrFail();

        $response->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertNull($registration->user_id);
        $this->assertSame(1, $registration->members()->count());
        $this->assertNull($registration->members()->firstOrFail()->relationship);
        $this->assertSame($admin->id, $registration->created_by);
        $this->assertSame('walk_in', $registration->getRawOriginal('registration_source'));
        $this->assertSame(1, Invoice::where('registration_id', $registration->id)->count());

        $this->actingAs($admin)->get(route('documents.invoice', $registration))
            ->assertOk()
            ->assertSeeText('QA Jamaah 5101');
    }

    public function test_agent_must_supply_at_least_one_contact_and_can_register_without_a_jamaah_account(): void
    {
        Storage::fake('public');
        $agent = User::factory()->create([
            'name' => 'Siti Aminah Rahmawati',
            'email' => 'qa.agent.single.' . uniqid() . '@qa.local',
            'phone' => '6281399005102',
            'role' => 'agen',
            'agent_status' => 'approved',
            'is_active' => true,
        ]);
        $package = $this->makePackage();

        $this->actingAs($agent)->post(route('agen.manual-registration.store'), $this->payload($package, '5102'))
            ->assertSessionHasErrors(['penanggung_jawab.email', 'penanggung_jawab.phone']);
        $this->assertSame(0, Registration::where('package_id', $package->id)->count());

        $response = $this->actingAs($agent)->post(
            route('agen.manual-registration.store'),
            $this->payload($package, '5103', ['email' => 'qa.contact.5103@qa.local'])
        );
        $registration = Registration::where('contact_email', 'qa.contact.5103@qa.local')->firstOrFail();

        $response->assertRedirect(route('agen.bookings.show', $registration));
        $this->assertNull($registration->user_id);
        $this->assertNull($registration->contact_phone);
        $this->assertSame($agent->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));

        $this->actingAs($agent)->get(route('agen.bookings.show', $registration))
            ->assertOk()
            ->assertSeeText('QA Jamaah 5103');
        $this->actingAs($agent)->get(route('agen.bookings.payment.create', $registration))
            ->assertOk();

        $member = $registration->members()->firstOrFail();
        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->firstOrFail();
        $this->actingAs($agent)->post(route('agen.members.documents.upload', [$member, $kkType]), [
            'file' => UploadedFile::fake()->image('qa-kk.jpg'),
        ])->assertRedirect();
        $this->assertTrue($member->documents()->where('document_type_id', $kkType->id)->exists());

        $this->actingAs($agent)->post(route('agen.bookings.payment.store', $registration), [
            'type' => Payment::TYPE_DP,
            'amount' => 1000000,
            'proof_file' => UploadedFile::fake()->image('qa-bukti-dp.jpg'),
        ])->assertRedirect(route('agen.bookings.show', $registration));
        $this->assertSame(1, Payment::where('registration_id', $registration->id)->count());
        $this->assertSame($agent->id, Payment::where('registration_id', $registration->id)->value('uploaded_by'));
    }

    public function test_existing_account_is_linked_only_when_both_contacts_match_after_phone_normalization(): void
    {
        $admin = $this->makeAdmin();
        $package = $this->makePackage();
        $jamaah = User::factory()->create([
            'name' => 'QA Jamaah Existing',
            'email' => 'qa.link.5104@qa.local',
            'phone' => '6281399005104',
            'role' => 'jamaah',
        ]);

        $payload = $this->payload($package, '5104', [
            'email' => ' QA.LINK.5104@qa.local ',
            'phone' => '081399005104',
        ]);
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload)->assertRedirect();

        $registration = Registration::where('contact_email', 'LIKE', '%qa.link.5104%')->firstOrFail();
        $this->assertSame($jamaah->id, $registration->user_id);
        $this->assertSame('081399005104', $registration->contact_phone);
        $this->assertSame('QA Jamaah 5104', $registration->members()->firstOrFail()->name);
    }

    public function test_partial_mismatch_or_non_jamaah_contact_does_not_link_or_create_an_account(): void
    {
        $admin = $this->makeAdmin();
        $package = $this->makePackage();
        User::factory()->create([
            'name' => 'QA Existing Jamaah',
            'email' => 'qa.link.5105@qa.local',
            'phone' => '6281399005105',
            'role' => 'jamaah',
        ]);
        User::factory()->create([
            'name' => 'QA Existing Admin',
            'email' => 'qa.non-jamaah.5106@qa.local',
            'phone' => '6281399005106',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, '5105', [
            'email' => 'qa.link.5105@qa.local',
            'phone' => '081399009999',
        ]))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $this->payload($package, '5106', [
            'email' => 'qa.non-jamaah.5106@qa.local',
            'phone' => '081399005106',
        ]))->assertRedirect();

        $this->assertNull(Registration::where('contact_email', 'qa.link.5105@qa.local')->value('user_id'));
        $this->assertNull(Registration::where('contact_email', 'qa.non-jamaah.5106@qa.local')->value('user_id'));
        $this->assertFalse(User::where('email', 'qa.jamaah.5105@qa.local')->exists());
        $this->assertFalse(User::where('email', 'qa.jamaah.5106@qa.local')->exists());
    }

    public function test_manual_registration_rejects_missing_or_future_birth_date_and_requires_akta_under_17(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $package = $this->makePackage();

        $missing = $this->payload($package, '5107');
        unset($missing['members'][0]['birth_date']);
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $missing)
            ->assertSessionHasErrors('members.0.birth_date');

        $future = $this->payload($package, '5108');
        $future['members'][0]['birth_date'] = now()->addDay()->toDateString();
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $future)
            ->assertSessionHasErrors('members.0.birth_date');

        $under17 = $this->payload($package, '5109');
        $under17['members'][0]['birth_date'] = now()->subYears(16)->subDay()->toDateString();
        $this->actingAs($admin)->post(route('admin.manual-registration.store'), $under17)
            ->assertSessionHasErrors('members.0.birth_certificate_file');

        $under17['members'][0]['birth_certificate_file'] = UploadedFile::fake()->create('qa-akta.pdf', 32, 'application/pdf');
        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $under17);
        $registration = Registration::whereHas('members', fn ($q) => $q->where('nik', $under17['members'][0]['nik']))->firstOrFail();
        $response->assertRedirect(route('admin.registrations.show', $registration));
        $member = $registration->members()->firstOrFail();
        $aktaType = DocumentType::where('code', DocumentType::CODE_AKTA_LAHIR)->firstOrFail();
        $this->assertNotNull($member->birth_certificate_file);
        $this->assertTrue($member->documents()->where('document_type_id', $aktaType->id)->where('status', JamaahDocument::STATUS_VALID)->exists());
    }

    public function test_exactly_seventeen_is_not_subject_to_age_based_akta_requirement(): void
    {
        $registration = Registration::create([
            'user_id' => null,
            'contact_email' => null,
            'contact_phone' => null,
            'created_by' => $this->makeAdmin()->id,
            'registration_source' => 'walk_in',
            'package_id' => $this->makePackage()->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'QA Jamaah Tepat Tujuh Belas',
            'nik' => '3201011012090001',
            'no_kk' => '3201011012090002',
            'birth_date' => now()->subYears(17)->toDateString(),
            'relationship' => null,
            'has_ktp' => true,
            'marital_status' => 'belum_menikah',
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->assertFalse($member->requiresAgeBasedBirthCertificate());
        $akta = app(DocumentRequirementService::class)->getAllRequiredDocuments($member)
            ->firstWhere('doc_type.code', DocumentType::CODE_AKTA_LAHIR);
        $this->assertNull($akta);
    }

    public function test_self_registration_and_legacy_child_rules_do_not_use_the_new_manual_age_rule(): void
    {
        $package = $this->makePackage();
        $creator = $this->makeAdmin();
        $selfRegistration = Registration::create([
            'user_id' => User::factory()->create(['role' => 'jamaah'])->id,
            'created_by' => null,
            'registration_source' => 'website',
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);
        $selfMember = RegistrationMember::create([
            'registration_id' => $selfRegistration->id,
            'name' => 'QA Jamaah Mandiri Anak',
            'nik' => '3201011012120001',
            'no_kk' => '3201011012120002',
            'birth_date' => now()->subYears(10)->toDateString(),
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'marital_status' => 'belum_menikah',
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->assertFalse($selfMember->requiresAgeBasedBirthCertificate());
        $this->assertFalse($selfMember->requiresBirthCertificate());

        $legacyRegistration = Registration::create([
            'user_id' => null,
            'created_by' => $creator->id,
            'registration_source' => 'walk_in',
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'created_at' => now()->subYear(),
        ]);
        $legacyMember = RegistrationMember::create([
            'registration_id' => $legacyRegistration->id,
            'name' => 'QA Jamaah Legacy Anak Tanpa Tanggal',
            'nik' => '3201011012130001',
            'no_kk' => '3201011012130002',
            'birth_date' => null,
            'relationship' => 'anak',
            'has_ktp' => true,
            'marital_status' => 'belum_menikah',
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->assertFalse($legacyMember->requiresAgeBasedBirthCertificate());
        $this->assertTrue($legacyMember->requiresBirthCertificate());
    }

    public function test_approved_payment_notifies_jamaah_and_creator_once_when_phone_numbers_are_same(): void
    {
        Storage::fake('public');
        $creator = $this->makeAdmin('081234567890');
        $reviewer = User::factory()->create(['role' => 'super_admin']);
        $jamaah = User::factory()->create([
            'name' => 'QA Jamaah Pembayaran',
            'email' => 'qa.payment.5110@qa.local',
            'phone' => '6281234567890',
            'role' => 'jamaah',
        ]);
        $package = $this->makePackage();
        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $creator->id,
            'registration_source' => 'walk_in',
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
        ]);
        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'QA Jamaah Pembayaran',
            'nik' => '3201011012100001',
            'no_kk' => '3201011012100002',
            'birth_date' => '1990-01-01',
            'relationship' => null,
            'has_ktp' => true,
            'marital_status' => 'belum_menikah',
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);
        Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
        ]);
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'type' => Payment::TYPE_DP,
            'amount' => 9000000,
            'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
            'uploaded_by' => $jamaah->id,
        ]);

        $notification = Mockery::mock(WhatsAppNotificationInterface::class);
        $notification->shouldReceive('sendMessage')
            ->once()
            ->with('6281234567890', Mockery::type('string'))
            ->andReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $notification);

        $this->actingAs($reviewer)->post(route('admin.payments.verify', $payment), ['action' => 'approve'])
            ->assertRedirect();
    }

    public function test_payment_notifies_both_distinct_jamaah_and_creator_numbers(): void
    {
        Storage::fake('public');
        $creator = $this->makeAdmin('6281399005111');
        $reviewer = User::factory()->create(['role' => 'super_admin']);
        $jamaah = User::factory()->create([
            'name' => 'QA Jamaah Penerima',
            'email' => 'qa.payment.5111@qa.local',
            'phone' => '6281399005112',
            'role' => 'jamaah',
        ]);
        $package = $this->makePackage();
        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $creator->id,
            'registration_source' => 'walk_in',
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
        ]);
        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'QA Jamaah Penerima',
            'nik' => '3201011012110001',
            'no_kk' => '3201011012110002',
            'birth_date' => '1990-01-01',
            'relationship' => null,
            'has_ktp' => true,
            'marital_status' => 'belum_menikah',
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);
        Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
        ]);
        $payment = Payment::create([
            'registration_id' => $registration->id,
            'type' => Payment::TYPE_DP,
            'amount' => 9000000,
            'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
            'uploaded_by' => $jamaah->id,
        ]);

        $notification = Mockery::mock(WhatsAppNotificationInterface::class);
        $notification->shouldReceive('sendMessage')->once()->with('6281399005112', Mockery::type('string'))->andReturn(true);
        $notification->shouldReceive('sendMessage')->once()->with('6281399005111', Mockery::type('string'))->andReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $notification);

        $this->actingAs($reviewer)->post(route('admin.payments.verify', $payment), ['action' => 'approve'])
            ->assertRedirect();
    }
}
