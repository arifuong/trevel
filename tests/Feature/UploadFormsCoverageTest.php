<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * HTTP feature coverage for the remaining upload forms:
 * - Jamaah self-registration with identity documents
 * - Jamaah profile photo
 * - Admin package main photo (create form and standalone upload endpoint)
 * - Admin sub-package (variant) main photo
 * - Manual registration by Agen and Super Admin
 * - Jamaah departure document upload
 *
 * Every test asserts the exact request field names used by the controllers so
 * that a contract drift (renamed field) fails the suite instead of silently
 * skipping the upload.
 *
 * Safety: pinned to the ephemeral sqlite database configured in phpunit.xml.
 */
class UploadFormsCoverageTest extends TestCase
{
    use RefreshDatabase;

    private static int $nikSequence = 0;

    protected function setUp(): void
    {
        $driver = getenv('DB_CONNECTION') ?: ($_SERVER['DB_CONNECTION'] ?? 'sqlite');
        if ($driver === 'mysql') {
            $database = (string) (getenv('DB_DATABASE') ?: ($_SERVER['DB_DATABASE'] ?? ''));
            if (!preg_match('/(test|audit)/i', $database)) {
                $this->markTestSkipped('MySQL runs are restricted to a disposable test/audit database.');
            }
        } elseif ($driver !== 'sqlite') {
            $this->markTestSkipped('Upload form tests run on ephemeral sqlite or a disposable MySQL test database.');
        }

        parent::setUp();

        Storage::fake('public');
    }

    private function makeUser(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
            'is_active' => true,
            'phone' => '0821' . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
            'agent_status' => $role === 'agen' ? 'approved' : null,
        ], $attributes));
    }

    private function makePackage(array $overrides = []): Package
    {
        return Package::create(array_merge([
            'name' => 'Paket Uji Form ' . Str::random(6),
            'slug' => 'paket-uji-form-' . Str::random(10),
            'price' => 30000000,
            'duration' => 10,
            'departure_date' => now()->addMonths(3)->format('Y-m-d'),
            'quota' => 20,
            'status' => 'aktif',
            'facilities' => 'Hotel Bintang 4, Tiket Pesawat PP, Visa',
        ], $overrides));
    }

    private function makeRegistration(User $user, string $status, array $overrides = []): Registration
    {
        $package = $overrides['package'] ?? $this->makePackage();
        unset($overrides['package']);

        return Registration::create(array_merge([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => $status,
            'room_type' => 'quad',
        ], $overrides));
    }

    private function nextNik(): string
    {
        self::$nikSequence++;
        return '327301020202' . str_pad((string) self::$nikSequence, 4, '0', STR_PAD_LEFT);
    }

    private function makeMember(Registration $registration, array $attributes = []): RegistrationMember
    {
        return RegistrationMember::create(array_merge([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Form ' . Str::random(4),
            'relationship' => 'diri_sendiri',
            'nik' => $this->nextNik(),
            'no_kk' => $this->nextNik(),
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ], $attributes));
    }

    private function image(string $name = 'berkas.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 900, 650)->size(200);
    }

    /**
     * AgentProfileReadiness memakai fungsi string MySQL (LEFT/CONCAT/SUBSTRING).
     * Jalur manual registration Agen karena itu hanya diuji di MySQL, bukan
     * dengan mengubah kode aplikasi agar kompatibel dengan SQLite.
     */
    private function requireMySqlForAgentProfileReadiness(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Manual registration Agen membutuhkan MySQL (AgentProfileReadiness memakai fungsi string MySQL).');
        }
    }

    private function pdf(string $name = 'berkas.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 180, 'application/pdf');
    }

    private function manualMemberPayload(string $name): array
    {
        return [
            'name' => $name,
            'nik' => $this->nextNik(),
            'no_kk' => $this->nextNik(),
            'birth_date' => '1990-05-05',
            'birth_place' => 'Bandung',
            'gender' => 'laki-laki',
            'address' => 'Jl. Pengujian No. 1',
            'relationship' => 'diri_sendiri',
            'has_ktp' => '1',
            'ktp_file' => $this->image('manual-ktp.jpg'),
            'kk_file' => $this->image('manual-kk.jpg'),
        ];
    }

    // ---------------------------------------------------------------------
    // Jamaah self-registration with documents
    // ---------------------------------------------------------------------

    public function test_jamaah_self_registration_stores_documents_and_pending_document_records(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $package = $this->makePackage();

        $response = $this->actingAs($jamaah)->post(route('jamaah.registration.store'), [
            'package_id' => $package->id,
            'members' => [[
                'name' => 'Jamaah Mandiri Uji',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-05-05',
                'gender' => 'laki-laki',
                'nik' => $this->nextNik(),
                'no_kk' => $this->nextNik(),
                'address' => 'Jl. Pengujian No. 2',
                'relationship' => 'diri_sendiri',
                'has_ktp' => '1',
                'ktp_file' => $this->image('ktp-mandiri.jpg'),
                'kk_file' => $this->image('kk-mandiri.jpg'),
                'passport_file' => $this->pdf('paspor-mandiri.pdf'),
            ]],
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $registration = Registration::where('user_id', $jamaah->id)->firstOrFail();
        $member = RegistrationMember::where('registration_id', $registration->id)->firstOrFail();

        $this->assertSame(RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI, $member->document_status);
        $this->assertStringStartsWith('documents/ktp/', $member->ktp_file);
        $this->assertStringStartsWith('documents/kk/', $member->kk_file);
        $this->assertStringStartsWith('documents/passport/', $member->passport_file);
        $this->assertStringEndsWith('.pdf', $member->passport_file);
        Storage::disk('public')->assertExists($member->ktp_file);
        Storage::disk('public')->assertExists($member->kk_file);
        Storage::disk('public')->assertExists($member->passport_file);

        foreach (['KTP', 'KK', 'PASPOR'] as $code) {
            $type = DocumentType::where('code', $code)->firstOrFail();
            $this->assertDatabaseHas('jamaah_documents', [
                'registration_member_id' => $member->id,
                'document_type_id' => $type->id,
                'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
            ]);
        }
    }

    public function test_jamaah_self_registration_rejects_invalid_ktp_type(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $package = $this->makePackage();

        $response = $this->actingAs($jamaah)->post(route('jamaah.registration.store'), [
            'package_id' => $package->id,
            'members' => [[
                'name' => 'Jamaah Gagal Uji',
                'birth_place' => 'Bandung',
                'birth_date' => '1990-05-05',
                'gender' => 'laki-laki',
                'nik' => $this->nextNik(),
                'no_kk' => $this->nextNik(),
                'address' => 'Jl. Pengujian No. 3',
                'relationship' => 'diri_sendiri',
                'has_ktp' => '1',
                'ktp_file' => UploadedFile::fake()->create('ktp.txt', 4, 'text/plain'),
                'kk_file' => $this->image('kk-valid.jpg'),
            ]],
        ]);

        $response->assertSessionHasErrors('members.0.ktp_file');
        $this->assertSame(0, Registration::count());
    }

    // ---------------------------------------------------------------------
    // Jamaah profile photo
    // ---------------------------------------------------------------------

    public function test_jamaah_profile_photo_upload_stores_avatar(): void
    {
        $jamaah = $this->makeUser('jamaah');

        $response = $this->actingAs($jamaah)->post(route('jamaah.profile.photo.update'), [
            'avatar' => $this->image('avatar-baru.jpg'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $jamaah->refresh();
        $this->assertStringStartsWith('avatars/', $jamaah->avatar);
        Storage::disk('public')->assertExists($jamaah->avatar);
    }

    public function test_jamaah_profile_photo_rejects_invalid_type(): void
    {
        $jamaah = $this->makeUser('jamaah');

        $response = $this->actingAs($jamaah)->post(route('jamaah.profile.photo.update'), [
            'avatar' => UploadedFile::fake()->create('avatar.txt', 4, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('avatar');
        $this->assertNull($jamaah->fresh()->avatar);
    }

    // ---------------------------------------------------------------------
    // Admin package photos
    // ---------------------------------------------------------------------

    public function test_admin_package_form_stores_main_photo(): void
    {
        $admin = $this->makeUser('admin');

        $response = $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'Paket Dengan Foto ' . Str::random(5),
            'departure_date' => now()->addMonths(4)->format('Y-m-d'),
            'duration' => 9,
            'status' => 'aktif',
            'package_type' => 'umrah',
            'main_photo' => $this->image('foto-paket.jpg'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $package = Package::latest('id')->firstOrFail();
        $this->assertNotNull($package->main_photo);
        $this->assertStringStartsWith('packages/photos/', $package->main_photo);
        Storage::disk('public')->assertExists($package->main_photo);
    }

    public function test_admin_package_upload_photo_endpoint_replaces_main_photo(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage(['main_photo' => 'packages/photos/lama.jpg']);
        Storage::disk('public')->put('packages/photos/lama.jpg', 'old');

        $response = $this->actingAs($admin)->post(route('admin.packages.upload-photo', $package), [
            'main_photo' => $this->image('foto-baru.jpg'),
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $package->refresh();
        $this->assertNotSame('packages/photos/lama.jpg', $package->main_photo);
        $this->assertStringStartsWith('packages/photos/', $package->main_photo);
        Storage::disk('public')->assertExists($package->main_photo);
        Storage::disk('public')->assertMissing('packages/photos/lama.jpg');
    }

    public function test_admin_package_upload_photo_endpoint_rejects_invalid_type(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage();

        $response = $this->actingAs($admin)->post(route('admin.packages.upload-photo', $package), [
            'main_photo' => $this->pdf('foto-paket.pdf'),
        ]);

        $response->assertSessionHasErrors('main_photo');
        $this->assertNull($package->fresh()->main_photo);
    }

    // ---------------------------------------------------------------------
    // Admin sub-package (variant) photo
    // ---------------------------------------------------------------------

    public function test_admin_variant_form_stores_main_photo(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage();

        $response = $this->actingAs($admin)->post(route('admin.packages.variants.store', $package), [
            'name' => 'VIP Uji',
            'quota' => 6,
            'status' => 'aktif',
            'main_photo' => $this->image('foto-varian.jpg'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $variant = $package->variants()->where('name', 'VIP Uji')->firstOrFail();
        $this->assertNotNull($variant->main_photo);
        $this->assertStringStartsWith('packages/variants/photos/', $variant->main_photo);
        Storage::disk('public')->assertExists($variant->main_photo);
    }

    public function test_admin_variant_form_rejects_invalid_photo_type(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage();

        $response = $this->actingAs($admin)->post(route('admin.packages.variants.store', $package), [
            'name' => 'Varian Gagal',
            'quota' => 6,
            'status' => 'aktif',
            'main_photo' => $this->pdf('foto-varian.pdf'),
        ]);

        $response->assertSessionHasErrors('main_photo');
        $this->assertSame(0, $package->variants()->count());
    }

    // ---------------------------------------------------------------------
    // Manual registration by Agen and Super Admin
    // ---------------------------------------------------------------------

    public function test_agen_manual_registration_stores_documents_as_pending(): void
    {
        $this->requireMySqlForAgentProfileReadiness();

        $agen = $this->makeUser('agen', [
            'name' => 'Budi Santoso',
            'phone' => '081298761234',
        ]);
        $package = $this->makePackage();

        $response = $this->actingAs($agen)->post(route('agen.manual-registration.store'), [
            'penanggung_jawab' => [
                'email' => 'jamaah.agen.form@example.test',
                'phone' => '081234567891',
            ],
            'package_id' => $package->id,
            'members' => [$this->manualMemberPayload('Jamaah Agen Form')],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $registration = Registration::where('created_by', $agen->id)->latest('id')->firstOrFail();
        $member = RegistrationMember::where('registration_id', $registration->id)->firstOrFail();

        $this->assertSame($agen->id, $registration->agent_id);
        $this->assertSame('agen', $registration->getRawOriginal('registration_source'));
        $this->assertStringStartsWith('documents/ktp/', $member->ktp_file);
        $this->assertStringStartsWith('documents/kk/', $member->kk_file);
        Storage::disk('public')->assertExists($member->ktp_file);
        Storage::disk('public')->assertExists($member->kk_file);

        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);
        $this->assertNull($member->verified_by);
    }

    public function test_super_admin_manual_registration_stores_documents_as_auto_valid(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $package = $this->makePackage();

        $response = $this->actingAs($superAdmin)->post(route('admin.manual-registration.store'), [
            'registration_source' => 'walk_in',
            'penanggung_jawab' => [
                'email' => 'jamaah.superadmin.form@example.test',
                'phone' => '081234567892',
            ],
            'package_id' => $package->id,
            'members' => [$this->manualMemberPayload('Jamaah Super Admin Form')],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $registration = Registration::where('created_by', $superAdmin->id)->latest('id')->firstOrFail();
        $member = RegistrationMember::where('registration_id', $registration->id)->firstOrFail();

        $this->assertSame($superAdmin->id, $registration->created_by);
        $this->assertSame('walk_in', $registration->getRawOriginal('registration_source'));
        $this->assertStringStartsWith('documents/ktp/', $member->ktp_file);
        Storage::disk('public')->assertExists($member->ktp_file);

        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'status' => JamaahDocument::STATUS_VALID,
            'verified_by' => $superAdmin->id,
        ]);
        $this->assertSame(RegistrationMember::DOC_STATUS_DISETUJUI, $member->document_status);
    }

    public function test_agen_manual_registration_rejects_invalid_document_type(): void
    {
        $this->requireMySqlForAgentProfileReadiness();

        $agen = $this->makeUser('agen', [
            'name' => 'Budi Santoso',
            'phone' => '081298761235',
        ]);
        $package = $this->makePackage();

        $member = $this->manualMemberPayload('Jamaah Agen Gagal');
        $member['ktp_file'] = UploadedFile::fake()->create('ktp.txt', 4, 'text/plain');

        $response = $this->actingAs($agen)->post(route('agen.manual-registration.store'), [
            'penanggung_jawab' => [
                'email' => 'jamaah.agen.gagal@example.test',
                'phone' => '081234567893',
            ],
            'package_id' => $package->id,
            'members' => [$member],
        ]);

        $response->assertSessionHasErrors('members.0.ktp_file');
        $this->assertSame(0, Registration::count());
    }

    // ---------------------------------------------------------------------
    // Jamaah departure documents
    // ---------------------------------------------------------------------

    public function test_jamaah_departure_document_accepts_pdf(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration(
            $jamaah,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN
        );
        $member = $this->makeMember($registration);
        $visaType = DocumentType::where('code', DocumentType::CODE_VISA)->firstOrFail();

        $response = $this->actingAs($jamaah)->post(
            route('jamaah.members.departure-documents.upload', [$member, $visaType]),
            ['file' => $this->pdf('visa-jamaah.pdf')]
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $document = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $visaType->id)
            ->firstOrFail();
        $this->assertSame(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $document->status);
        $this->assertStringStartsWith('documents/visa/', $document->file_path);
        $this->assertStringEndsWith('.pdf', $document->file_path);
        Storage::disk('public')->assertExists($document->file_path);
    }

    public function test_jamaah_departure_document_rejects_invalid_type(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration(
            $jamaah,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN
        );
        $member = $this->makeMember($registration);
        $visaType = DocumentType::where('code', DocumentType::CODE_VISA)->firstOrFail();

        $response = $this->actingAs($jamaah)->post(
            route('jamaah.members.departure-documents.upload', [$member, $visaType]),
            ['file' => UploadedFile::fake()->create('visa.txt', 4, 'text/plain')]
        );

        $response->assertSessionHasErrors('file');
        $this->assertSame(0, JamaahDocument::count());
    }
}
