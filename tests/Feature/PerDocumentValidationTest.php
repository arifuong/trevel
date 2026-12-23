<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\DocumentRequirementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerDocumentValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $jamaah;
    protected Package $package;
    protected Registration $registration;
    protected RegistrationMember $member;
    protected DocumentType $ktpType;
    protected DocumentType $kkType;
    protected DocumentType $passportType;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'name' => 'Admin Verifikator',
            'email' => 'admin@zeintour.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Ahmad Jamaah',
            'email' => 'ahmad@zeintour.test',
            'phone' => '081234567890',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Syawal 2026',
            'slug' => 'paket-umrah-syawal-2026',
            'price' => 32000000,
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 12,
            'facilities' => 'Hotel Bintang 5 Makkah & Madinah',
            'quota' => 45,
            'status' => Package::STATUS_AKTIF,
        ]);

        $this->registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-VAL-001',
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'total_amount' => 32000000,
        ]);

        $this->member = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Ahmad Jamaah',
            'birth_place' => 'Bandung',
            'birth_date' => '1990-05-15',
            'gender' => 'laki-laki',
            'nik' => '3273010101900001',
            'no_kk' => '3273010101900000',
            'relationship' => 'diri_sendiri',
            'marital_status' => 'belum_menikah',
            'has_ktp' => true,
            'ktp_file' => 'documents/ktp/ktp1.jpg',
            'kk_file' => 'documents/kk/kk1.jpg',
            'passport_file' => 'documents/passport/passport1.jpg',
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();
        $this->kkType = DocumentType::where('code', DocumentType::CODE_KK)->firstOrFail();
        $this->passportType = DocumentType::where('code', DocumentType::CODE_PASPOR)->firstOrFail();
    }

    /**
     * Helper to initialize documents via DocumentRequirementService.
     */
    protected function initDocuments(): void
    {
        $service = app(DocumentRequirementService::class);
        $service->getAllRequiredDocuments($this->member);
    }

    /**
     * TEST 1: Reject KTP -> ONLY KTP becomes 'ditolak' with rejection_reason.
     * KK and other documents remain untouched (e.g. 'valid' or 'menunggu_verifikasi').
     */
    public function test_reject_ktp_only_affects_ktp_leaving_other_documents_intact(): void
    {
        $this->initDocuments();

        $ktpDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->ktpType->id)
            ->firstOrFail();

        $kkDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->kkType->id)
            ->firstOrFail();

        // Mark KK as valid beforehand
        $kkDoc->update([
            'status' => JamaahDocument::STATUS_VALID,
            'verified_by' => $this->admin->id,
            'verified_at' => now(),
        ]);

        // Admin rejects KTP
        $reason = 'Foto KTP buram dan NIK tidak terbaca dengan jelas.';
        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $ktpDoc), [
                'action' => 'reject',
                'rejection_reason' => $reason,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify KTP is ditolak
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_DITOLAK, $ktpDoc->status);
        $this->assertEquals($reason, $ktpDoc->rejection_reason);

        // Verify KK is UNTOUCHED and remains valid
        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $kkDoc->status);
        $this->assertNull($kkDoc->rejection_reason);

        // Member document_status should reflect rejection because one required doc is ditolak
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DITOLAK, $this->member->document_status);
        $this->assertStringContainsString($reason, $this->member->rejection_reason);
    }

    /**
     * TEST 2: Re-uploading KTP -> KTP transitions to 'menunggu_verifikasi'.
     * KK remains 'valid' (NOT reset!).
     * Member document_status transitions from 'ditolak' back to 'menunggu_verifikasi'.
     */
    public function test_reupload_rejected_ktp_updates_only_ktp_and_restores_pending_status(): void
    {
        $this->initDocuments();

        $ktpDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->ktpType->id)
            ->firstOrFail();

        $kkDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->kkType->id)
            ->firstOrFail();

        // Pre-condition: KK is valid, KTP is ditolak, Member is ditolak
        $kkDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $ktpDoc->update([
            'status' => JamaahDocument::STATUS_DITOLAK,
            'rejection_reason' => 'Foto KTP buram',
        ]);
        $this->member->update([
            'document_status' => RegistrationMember::DOC_STATUS_DITOLAK,
            'rejection_reason' => 'Foto KTP buram',
        ]);

        // Jamaah uploads new KTP
        $newKtpFile = UploadedFile::fake()->image('ktp_baru.jpg', 1200, 800);
        $response = $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$this->member, $this->ktpType]), [
                'file' => $newKtpFile,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // KTP should now be menunggu_verifikasi and rejection reason cleared
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $ktpDoc->status);
        $this->assertNull($ktpDoc->rejection_reason);

        // KK MUST REMAIN VALID! Not reset!
        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $kkDoc->status);

        // Member document_status should now be menunggu_verifikasi (no ditolak docs left)
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI, $this->member->document_status);
    }

    /**
     * TEST 3: Approving KTP when all other Stage 1 docs are valid -> Member becomes 'disetujui'.
     * Registration transitions to 'menunggu_pembayaran_dp'.
     */
    public function test_approving_last_pending_stage_one_doc_sets_member_to_approved(): void
    {
        $this->initDocuments();

        $ktpDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->ktpType->id)
            ->firstOrFail();

        $kkDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->kkType->id)
            ->firstOrFail();

        // KK is already valid
        $kkDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $ktpDoc->update(['status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI]);
        $this->member->update(['document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI]);

        // Admin approves KTP
        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $ktpDoc), [
                'action' => 'approve',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // KTP is valid
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $ktpDoc->status);
        $this->assertEquals($this->admin->id, $ktpDoc->verified_by);

        // KK is still valid
        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $kkDoc->status);

        // Member is now disetujui!
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DISETUJUI, $this->member->document_status);

        // Registration transitions to menunggu_pembayaran_dp
        $this->registration->refresh();
        $this->assertEquals(Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, $this->registration->status);
    }

    /**
     * TEST 4: Rejecting Departure Document (Stage 2) -> Only that document is rejected.
     * Stage 1 documents (KTP & KK) remain valid and member Stage 1 status is not ruined.
     */
    public function test_reject_departure_document_does_not_affect_stage_one_documents(): void
    {
        $this->initDocuments();

        $ktpDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->ktpType->id)
            ->firstOrFail();

        $kkDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->kkType->id)
            ->firstOrFail();

        // Both Stage 1 docs are valid
        $ktpDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $kkDoc->update(['status' => JamaahDocument::STATUS_VALID]);
        $this->member->update(['document_status' => RegistrationMember::DOC_STATUS_DISETUJUI]);

        // Stage 2 Paspor document
        $passportDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->passportType->id)
            ->firstOrFail();
        $passportDoc->update(['status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI]);

        // Admin rejects Paspor
        $response = $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $passportDoc), [
                'action' => 'reject',
                'rejection_reason' => 'Masa berlaku paspor kurang dari 6 bulan.',
            ]);

        $response->assertRedirect();

        // Paspor is ditolak
        $passportDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_DITOLAK, $passportDoc->status);
        $this->assertEquals('Masa berlaku paspor kurang dari 6 bulan.', $passportDoc->rejection_reason);

        // Stage 1 KTP and KK are completely untouched and valid!
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $ktpDoc->status);

        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $kkDoc->status);

        // Member Stage 1 remains disetujui
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DISETUJUI, $this->member->document_status);
    }

    /**
     * TEST 5: Reject KK while KTP is valid -> Re-uploading KK updates KK only.
     * KTP remains valid. Member status transitions from ditolak to menunggu_verifikasi.
     */
    public function test_reject_kk_and_reupload_kk_leaves_ktp_valid(): void
    {
        $this->initDocuments();

        $ktpDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->ktpType->id)
            ->firstOrFail();

        $kkDoc = JamaahDocument::where('registration_member_id', $this->member->id)
            ->where('document_type_id', $this->kkType->id)
            ->firstOrFail();

        // KTP is valid
        $ktpDoc->update(['status' => JamaahDocument::STATUS_VALID]);

        // Admin rejects KK
        $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $kkDoc), [
                'action' => 'reject',
                'rejection_reason' => 'Nomor KK tidak sesuai.',
            ]);

        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_DITOLAK, $kkDoc->status);

        // KTP remains valid!
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $ktpDoc->status);

        // Member is ditolak
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_DITOLAK, $this->member->document_status);

        // Jamaah re-uploads KK
        $newKkFile = UploadedFile::fake()->image('kk_baru.jpg', 1200, 800);
        $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$this->member, $this->kkType]), [
                'file' => $newKkFile,
            ]);

        // KK is now menunggu_verifikasi
        $kkDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $kkDoc->status);
        $this->assertNull($kkDoc->rejection_reason);

        // KTP is still valid!
        $ktpDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $ktpDoc->status);

        // Member is now menunggu_verifikasi
        $this->member->refresh();
        $this->assertEquals(RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI, $this->member->document_status);
    }

    /**
     * TEST 6: Jamaah with KTP uploads KTP -> Admin sees KTP in Dokumen Identitas Diri with Menunggu Verifikasi.
     */
    public function test_jamaah_with_ktp_shows_ktp_in_admin_identity_slot(): void
    {
        $this->initDocuments();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $this->registration));

        $response->assertOk();
        $response->assertSee('1. Dokumen Identitas Diri');
        $response->assertSee('Foto / Scan KTP');
        $response->assertSee('Buka &amp; Bandingkan Foto / Scan KTP', false);
    }

    /**
     * TEST 7: Jamaah without KTP selects and uploads Akta Kelahiran ->
     * Appears in Admin as Dokumen Identitas Diri (Akta Kelahiran) with Menunggu Verifikasi.
     */
    public function test_jamaah_without_ktp_uploads_akta_kelahiran_shows_in_admin_as_identity_document(): void
    {
        $aktaType = DocumentType::where('code', DocumentType::CODE_AKTA_LAHIR)->firstOrFail();

        // Create member without KTP
        $childMember = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Fatimah Anak',
            'birth_place' => 'Bandung',
            'birth_date' => '2015-08-20',
            'gender' => 'perempuan',
            'nik' => '3273010101150002',
            'no_kk' => '3273010101900000',
            'relationship' => 'anak',
            'has_ktp' => false,
            'ktp_file' => null,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Upload Akta Kelahiran
        $file = UploadedFile::fake()->image('akta.jpg', 1000, 1000);
        $res = $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$childMember, $aktaType]), [
                'file' => $file,
            ]);
        $res->assertRedirect();

        $this->registration->unsetRelation('members');

        // Check Admin page
        $adminRes = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $this->registration));

        $adminRes->assertOk();
        $adminRes->assertSee('Akta Kelahiran');
        $adminRes->assertSee('Pengganti KTP');
        $adminRes->assertSee('Buka &amp; Bandingkan Akta Kelahiran', false);

        // Check Jamaah status page
        $statusRes = $this->actingAs($this->jamaah)
            ->get(route('jamaah.registration.status'));
        $statusRes->assertOk();
        $statusRes->assertSee('1. Akta Lahir');
    }

    /**
     * TEST 8: Jamaah without KTP uploads Ijazah ->
     * Appears in Admin as Dokumen Identitas Diri (Ijazah) with Menunggu Verifikasi.
     */
    public function test_jamaah_without_ktp_uploads_ijazah_shows_in_admin_as_identity_document(): void
    {
        $ijazahType = DocumentType::where('code', DocumentType::CODE_IJAZAH)->firstOrFail();

        $teenMember = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Ali Remaja',
            'birth_place' => 'Bandung',
            'birth_date' => '2010-03-10',
            'gender' => 'laki-laki',
            'nik' => '3273010101100003',
            'no_kk' => '3273010101900000',
            'relationship' => 'anak',
            'has_ktp' => false,
            'ktp_file' => null,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Upload Ijazah
        $file = UploadedFile::fake()->image('ijazah.jpg', 1000, 1000);
        $res = $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$teenMember, $ijazahType]), [
                'file' => $file,
            ]);
        $res->assertRedirect();

        $this->registration->unsetRelation('members');

        // Check Admin page
        $adminRes = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $this->registration));

        $adminRes->assertOk();
        $adminRes->assertSee('Ijazah');
        $adminRes->assertSee('Pengganti KTP');
        $adminRes->assertSee('Buka &amp; Bandingkan Ijazah', false);
    }

    /**
     * TEST 9: Admin rejects Akta Kelahiran -> Only Akta Kelahiran is rejected.
     * Checkbox "Saya belum memiliki KTP" is NOT displayed.
     * Button says "Unggah Ulang Akta Kelahiran".
     * Switching to another replacement or KTP is blocked.
     */
    public function test_reject_akta_kelahiran_locks_choice_and_requires_reupload_same_doc(): void
    {
        $aktaType = DocumentType::where('code', DocumentType::CODE_AKTA_LAHIR)->firstOrFail();
        $ijazahType = DocumentType::where('code', DocumentType::CODE_IJAZAH)->firstOrFail();

        $member = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Zaid Anak',
            'birth_place' => 'Bandung',
            'birth_date' => '2016-01-01',
            'gender' => 'laki-laki',
            'nik' => '3273010101160004',
            'no_kk' => '3273010101900000',
            'relationship' => 'anak',
            'has_ktp' => false,
            'ktp_file' => null,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Upload Akta
        $file = UploadedFile::fake()->image('akta.jpg', 1000, 1000);
        $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$member, $aktaType]), [
                'file' => $file,
            ]);

        $aktaDoc = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $aktaType->id)
            ->firstOrFail();

        // Admin rejects Akta
        $reason = 'Nama orang tua pada Akta tidak terbaca.';
        $this->actingAs($this->admin)
            ->post(route('admin.documents.verify', $aktaDoc), [
                'action' => 'reject',
                'rejection_reason' => $reason,
            ]);

        $aktaDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_DITOLAK, $aktaDoc->status);
        $this->assertEquals($reason, $aktaDoc->rejection_reason);

        // Check Jamaah view: Checkbox "Saya belum memiliki KTP" is hidden / locked!
        $this->registration->unsetRelation('members');
        $statusRes = $this->actingAs($this->jamaah)
            ->get(route('jamaah.registration.status'));
        $statusRes->assertOk();
        $statusRes->assertDontSee('type="checkbox" :checked="!hasKtp"', false);
        $statusRes->assertSee('Pilihan identitas terkunci');
        $statusRes->assertSee('Unggah Ulang Akta Kelahiran');

        // Attempt to switch has_ktp -> blocked with 422
        $toggleRes = $this->actingAs($this->jamaah)
            ->postJson(route('jamaah.members.update-has-ktp', $member), [
                'has_ktp' => true,
            ]);
        $toggleRes->assertStatus(422);

        // Attempt to upload Ijazah instead -> blocked with warning
        $newIjazahFile = UploadedFile::fake()->image('ijazah.jpg', 1000, 1000);
        $switchUploadRes = $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$member, $ijazahType]), [
                'file' => $newIjazahFile,
            ]);
        $switchUploadRes->assertRedirect();
        $switchUploadRes->assertSessionHas('warning', 'Pilihan dokumen pengganti Anda sudah terkunci pada Akta Kelahiran.');

        // Re-upload Akta Kelahiran -> succeeds and clears rejection!
        $newAktaFile = UploadedFile::fake()->image('akta_jelas.jpg', 1200, 1200);
        $reuploadRes = $this->actingAs($this->jamaah)
            ->post(route('jamaah.members.departure-documents.upload', [$member, $aktaType]), [
                'file' => $newAktaFile,
            ]);
        $reuploadRes->assertRedirect();

        $aktaDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $aktaDoc->status);
        $this->assertNull($aktaDoc->rejection_reason);
    }

    /**
     * TEST 10: Check that rendered HTML output contains NO source code leaks.
     * Specifically verify that changeReplacement and this.previousChoice do not appear as raw text.
     */
    public function test_no_source_code_leaks_in_rendered_html(): void
    {
        $response = $this->actingAs($this->jamaah)
            ->get(route('jamaah.registration.status'));

        $response->assertOk();
        $response->assertDontSee('changeReplacement(');
        $response->assertDontSee('this.previousChoice');
        $response->assertDontSee('hadUploaded');
    }
}
