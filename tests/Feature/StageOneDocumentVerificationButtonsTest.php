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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StageOneDocumentVerificationButtonsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $jamaah;
    protected Registration $registration;
    protected RegistrationMember $member;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Jamaah Test',
            'email' => 'jamaah@test.com',
            'role' => 'jamaah',
            'password' => Hash::make('password'),
        ]);

        $package = Package::create([
            'name' => 'Paket Umrah 2026',
            'slug' => 'paket-umrah-2026',
            'price' => 35000000,
            'departure_date' => now()->addMonths(3),
            'duration' => 12,
            'facilities' => 'Full fasilitas',
            'quota' => 30,
            'status' => 'aktif',
        ]);

        $this->registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $package->id,
            'registration_number' => 'REG-BTN-001',
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'total_amount' => 35000000,
            'created_at' => now(),
        ]);

        $ktpFile = UploadedFile::fake()->create('ktp.jpg', 300, 'image/jpeg');
        $kkFile = UploadedFile::fake()->create('kk.jpg', 300, 'image/jpeg');

        $ktpPath = $ktpFile->store('documents/ktp', 'public');
        $kkPath = $kkFile->store('documents/kk', 'public');

        $this->member = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Budi Santoso',
            'birth_place' => 'Jakarta',
            'birth_date' => '1990-01-01',
            'gender' => 'laki-laki',
            'nik' => '3201234567890001',
            'no_kk' => '3201234567890002',
            'relationship' => 'diri_sendiri',
            'marital_status' => 'belum_menikah',
            'has_ktp' => true,
            'ktp_file' => $ktpPath,
            'kk_file' => $kkPath,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function test_admin_can_see_setujui_and_tolak_buttons_on_tahap_1_when_document_is_pending()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $this->registration));

        $response->assertStatus(200);

        // Buttons must be present
        $response->assertSee('Setujui');
        $response->assertSee('Tolak');

        // Form action must link to admin.documents.verify
        $ktpDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->first();
        $this->assertNotNull($ktpDoc);
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $ktpDoc->status);

        $response->assertSee(route('admin.documents.verify', $ktpDoc));
    }

    public function test_admin_can_approve_tahap_1_document_individually()
    {
        // First, visit show to sync documents
        $this->actingAs($this->admin)->get(route('admin.registrations.show', $this->registration));

        $ktpDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->firstOrFail();
        $kkDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KK))->firstOrFail();

        // 1. Approve KTP
        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $ktpDoc), [
                'action' => 'approve',
            ]);

        $response->assertRedirect();
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $ktpDoc->status);
        $this->assertNotNull($ktpDoc->verified_at);
        $this->assertEquals($this->admin->id, $ktpDoc->verified_by);

        // KK is still pending, so member document_status should still not be fully approved
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI, $this->member->document_status);

        // 2. Approve KK
        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $kkDoc), [
                'action' => 'approve',
            ]);

        $response->assertRedirect();
        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $kkDoc->status);

        // Now all Stage 1 documents are valid!
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DISETUJUI, $this->member->document_status);

        $this->registration->refresh();
        $this->assertEquals(Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, $this->registration->status);
    }

    public function test_admin_cannot_see_setujui_and_tolak_buttons_when_document_is_valid()
    {
        // Sync documents
        $this->actingAs($this->admin)->get(route('admin.registrations.show', $this->registration));

        $ktpDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->firstOrFail();
        $kkDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KK))->firstOrFail();

        // Mark both valid
        $ktpDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $kkDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $this->member->update(['document_status' => RegistrationMember::DOC_STATUS_DISETUJUI]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $this->registration));

        $response->assertStatus(200);

        // Neither form action for KTP nor KK should be rendered
        $response->assertDontSee(route('admin.documents.verify', $ktpDoc));
        $response->assertDontSee(route('admin.documents.verify', $kkDoc));
    }

    public function test_admin_can_reject_tahap_1_document_with_reason()
    {
        // Sync documents
        $this->actingAs($this->admin)->get(route('admin.registrations.show', $this->registration));

        $ktpDoc = $this->member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->firstOrFail();

        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $ktpDoc), [
                'action' => 'reject',
                'rejection_reason' => 'Foto KTP terpotong dan NIK tidak terbaca jelas.',
            ]);

        $response->assertRedirect();

        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_DITOLAK, $ktpDoc->status);
        $this->assertEquals('Foto KTP terpotong dan NIK tidak terbaca jelas.', $ktpDoc->rejection_reason);

        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DITOLAK, $this->member->document_status);
        $this->assertStringContainsString('Foto KTP terpotong dan NIK tidak terbaca jelas.', $this->member->rejection_reason);
    }
}
