<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevisedDocumentRequirementsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $jamaah;
    protected Package $package;
    protected DocumentRequirementService $service;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->service = app(DocumentRequirementService::class);

        $this->admin = User::factory()->create([
            'name' => 'Admin Verifikator',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Calon Jamaah',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
        ]);

        $this->package = Package::create([
            'name' => 'Paket Test Umrah ' . uniqid(),
            'price' => 30000000,
            'departure_date' => now()->addDays(45),
            'duration' => 12,
            'quota' => 40,
            'facilities' => 'Bintang 5',
            'status' => Package::STATUS_AKTIF,
        ]);
    }

    public function test_document_types_have_correct_blocking_stage_assignment(): void
    {
        // Kelompok A (Tahap 1)
        $groupACodes = ['KTP', 'KK', 'AKTA_LAHIR', 'IJAZAH'];
        foreach ($groupACodes as $code) {
            $type = DocumentType::where('code', $code)->first();
            $this->assertNotNull($type, "DocumentType {$code} must exist");
            $this->assertEquals(DocumentType::BLOCKING_STAGE_TAHAP_1, $type->blocking_stage, "{$code} must have blocking_stage tahap_1");
        }

        // Kelompok B (Tahap 7)
        $groupBCodes = ['PASPOR', 'BUKU_NIKAH', 'VISA', 'VAKSIN_MENINGITIS', 'PAS_FOTO'];
        foreach ($groupBCodes as $code) {
            $type = DocumentType::where('code', $code)->first();
            $this->assertNotNull($type, "DocumentType {$code} must exist");
            $this->assertEquals(DocumentType::BLOCKING_STAGE_TAHAP_7, $type->blocking_stage, "{$code} must have blocking_stage tahap_7");
        }
    }

    public function test_get_all_required_documents_for_member_with_ktp(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Dewasa',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docs = $this->service->getAllRequiredDocuments($member);

        // KTP must be visible and required
        $ktpItem = $docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_KTP);
        $this->assertNotNull($ktpItem);
        $this->assertTrue($ktpItem['is_required']);
        $this->assertEquals('identity', $ktpItem['group']);

        // Akta and Ijazah must NOT be visible since has_ktp = true
        $this->assertNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_AKTA_LAHIR));
        $this->assertNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_IJAZAH));

        // Buku Nikah must NOT be visible since relationship != pasangan
        $this->assertNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_BUKU_NIKAH));

        // KK and Group B docs must be present
        $this->assertNotNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_KK));
        $this->assertNotNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_PASPOR));
        $this->assertNotNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_VISA));
        $this->assertNotNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_VAKSIN_MENINGITIS));
        $this->assertNotNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_PAS_FOTO));
    }

    public function test_get_all_required_documents_for_member_without_ktp(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Anak Belum Punya KTP',
            'nik' => '3201010101900002',
            'no_kk' => '3201010101900001',
            'relationship' => 'anak',
            'has_ktp' => false,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docs = $this->service->getAllRequiredDocuments($member);

        // KTP must NOT be visible
        $this->assertNull($docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_KTP));

        // Akta Kelahiran must be visible as priority 1
        $aktaItem = $docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_AKTA_LAHIR);
        $this->assertNotNull($aktaItem);
        $this->assertTrue($aktaItem['is_required']);
        $this->assertEquals(1, $aktaItem['priority']);
        $this->assertEquals('identity', $aktaItem['group']);

        // Ijazah must be visible as priority 2 fallback
        $ijazahItem = $docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_IJAZAH);
        $this->assertNotNull($ijazahItem);
        $this->assertFalse($ijazahItem['is_required']);
        $this->assertEquals(2, $ijazahItem['priority']);
        $this->assertEquals('identity', $ijazahItem['group']);
    }

    public function test_get_all_required_documents_includes_buku_nikah_for_spouse(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Istri Tercinta',
            'nik' => '3201010101900003',
            'no_kk' => '3201010101900001',
            'relationship' => 'istri',
            'marital_status' => 'menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docs = $this->service->getAllRequiredDocuments($member);

        $bukuNikahItem = $docs->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_BUKU_NIKAH);
        $this->assertNotNull($bukuNikahItem, 'Buku Nikah must be visible for married member');
        $this->assertTrue($bukuNikahItem['is_required'], 'Buku Nikah must be required for married member');
        $this->assertEquals(DocumentType::BLOCKING_STAGE_TAHAP_7, $bukuNikahItem['blocking_stage']);
    }

    public function test_buku_nikah_required_for_married_member_regardless_of_relationship(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        // 1. Solo traveler (diri_sendiri), berangkat sendiri tapi status menikah -> Buku Nikah WAJIB
        $soloSelesai = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Suami Berangkat Sendiri',
            'nik' => '3201010101900010',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'marital_status' => 'menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docsSolo = $this->service->getAllRequiredDocuments($soloSelesai);
        $bukuNikahSolo = $docsSolo->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_BUKU_NIKAH);
        $this->assertNotNull($bukuNikahSolo, 'Buku Nikah must be visible for married solo traveler');
        $this->assertTrue($bukuNikahSolo['is_required'], 'Buku Nikah must be required for married solo traveler');

        // 2. Member orang_tua dengan status menikah -> Buku Nikah WAJIB
        $parentMarried = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Orang Tua Menikah',
            'nik' => '3201010101900011',
            'no_kk' => '3201010101900001',
            'relationship' => 'orang_tua',
            'marital_status' => 'menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docsParent = $this->service->getAllRequiredDocuments($parentMarried);
        $bukuNikahParent = $docsParent->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_BUKU_NIKAH);
        $this->assertNotNull($bukuNikahParent);
        $this->assertTrue($bukuNikahParent['is_required']);

        // 3. Member belum menikah -> Buku Nikah TIDAK WAJIB & TIDAK MUNCUL
        $singleMember = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Saudara Belum Menikah',
            'nik' => '3201010101900012',
            'no_kk' => '3201010101900001',
            'relationship' => 'saudara',
            'marital_status' => 'belum_menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $docsSingle = $this->service->getAllRequiredDocuments($singleMember);
        $this->assertNull($docsSingle->first(fn($d) => $d['doc_type']->code === DocumentType::CODE_BUKU_NIKAH));
    }

    public function test_stage_one_complete_with_ktp(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Test',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->assertFalse($this->service->isStageOneComplete($member), 'Should not be complete initially');

        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->first();
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->first();

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'file_path' => 'documents/kk.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        $this->assertFalse($this->service->isStageOneComplete($member), 'Still incomplete without KTP');

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'file_path' => 'documents/ktp.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        $this->assertTrue($this->service->isStageOneComplete($member), 'Should be complete with KK and KTP valid');
    }

    public function test_stage_one_complete_without_ktp_using_akta(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Anak Test',
            'nik' => '3201010101900002',
            'no_kk' => '3201010101900001',
            'relationship' => 'anak',
            'has_ktp' => false,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->first();
        $aktaType = DocumentType::where('code', DocumentType::CODE_AKTA_LAHIR)->first();

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'file_path' => 'documents/kk.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $aktaType->id,
            'file_path' => 'documents/akta.pdf',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        $this->assertTrue($this->service->isStageOneComplete($member), 'Should be complete with KK and Akta Kelahiran');
    }

    public function test_stage_one_complete_without_ktp_using_ijazah_fallback(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Anak Test Ijazah',
            'nik' => '3201010101900002',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => false,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->first();
        $ijazahType = DocumentType::where('code', DocumentType::CODE_IJAZAH)->first();

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'file_path' => 'documents/kk.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $ijazahType->id,
            'file_path' => 'documents/ijazah.pdf',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        $this->assertTrue($this->service->isStageOneComplete($member), 'Should be complete with KK and Ijazah when Akta unavailable');
    }

    public function test_stage_one_does_not_require_group_b_documents(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Test',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->first();
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->first();

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'file_path' => 'documents/kk.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'file_path' => 'documents/ktp.jpg',
            'status' => JamaahDocument::STATUS_VALID,
        ]);

        // Zero Group B documents uploaded
        $this->assertTrue($this->service->isStageOneComplete($member), 'Stage 1 must be complete even if zero Group B documents uploaded');
    }

    public function test_stage_seven_requires_passport_and_visa_and_vaccine_and_photo(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Test',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        $paspor = DocumentType::where('code', DocumentType::CODE_PASPOR)->first();
        $visa = DocumentType::where('code', DocumentType::CODE_VISA)->first();
        $vaksin = DocumentType::where('code', DocumentType::CODE_VAKSIN_MENINGITIS)->first();
        $foto = DocumentType::where('code', DocumentType::CODE_PAS_FOTO)->first();

        // 3 departure docs valid, but Paspor missing
        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $visa->id, 'file_path' => 'visa.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $vaksin->id, 'file_path' => 'vaksin.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $foto->id, 'file_path' => 'foto.jpg', 'status' => JamaahDocument::STATUS_VALID]);

        $this->assertFalse($this->service->isStageSevenComplete($member), 'Stage 7 must fail without valid Paspor');

        // Add valid Paspor
        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $paspor->id, 'file_path' => 'paspor.jpg', 'status' => JamaahDocument::STATUS_VALID]);

        $this->assertTrue($this->service->isStageSevenComplete($member), 'Stage 7 must pass when Paspor, Visa, Vaksin, Pas Foto are valid');
    }

    public function test_stage_seven_requires_buku_nikah_for_spouse(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
        ]);

        $paspor = DocumentType::where('code', DocumentType::CODE_PASPOR)->first();
        $visa = DocumentType::where('code', DocumentType::CODE_VISA)->first();
        $vaksin = DocumentType::where('code', DocumentType::CODE_VAKSIN_MENINGITIS)->first();
        $foto = DocumentType::where('code', DocumentType::CODE_PAS_FOTO)->first();
        $bukuNikah = DocumentType::where('code', DocumentType::CODE_BUKU_NIKAH)->first();

        // 1. Jamaah solo / diri_sendiri tapi status menikah -> Buku Nikah WAJIB untuk Tahap 7
        $soloMarried = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Solo Jamaah Menikah',
            'nik' => '3201010101900003',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'marital_status' => 'menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        JamaahDocument::create(['registration_member_id' => $soloMarried->id, 'document_type_id' => $paspor->id, 'file_path' => 'paspor.jpg', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $soloMarried->id, 'document_type_id' => $visa->id, 'file_path' => 'visa.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $soloMarried->id, 'document_type_id' => $vaksin->id, 'file_path' => 'vaksin.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $soloMarried->id, 'document_type_id' => $foto->id, 'file_path' => 'foto.jpg', 'status' => JamaahDocument::STATUS_VALID]);

        $this->assertFalse($this->service->isStageSevenComplete($soloMarried), 'Solo married traveler must not complete Stage 7 without Buku Nikah');

        JamaahDocument::create(['registration_member_id' => $soloMarried->id, 'document_type_id' => $bukuNikah->id, 'file_path' => 'nikah.jpg', 'status' => JamaahDocument::STATUS_VALID]);
        $this->assertTrue($this->service->isStageSevenComplete($soloMarried), 'Solo married traveler completes Stage 7 with Buku Nikah');

        // 2. Jamaah lajang / belum menikah (marital_status != 'menikah') -> TIDAK BUTUH Buku Nikah
        $unmarried = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Belum Menikah',
            'nik' => '3201010101900004',
            'no_kk' => '3201010101900001',
            'relationship' => 'anak',
            'marital_status' => 'belum_menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        JamaahDocument::create(['registration_member_id' => $unmarried->id, 'document_type_id' => $paspor->id, 'file_path' => 'paspor.jpg', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $unmarried->id, 'document_type_id' => $visa->id, 'file_path' => 'visa.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $unmarried->id, 'document_type_id' => $vaksin->id, 'file_path' => 'vaksin.pdf', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $unmarried->id, 'document_type_id' => $foto->id, 'file_path' => 'foto.jpg', 'status' => JamaahDocument::STATUS_VALID]);

        $this->assertTrue($this->service->isStageSevenComplete($unmarried), 'Unmarried member completes Stage 7 without Buku Nikah');
    }

    public function test_booking_status_service_evaluates_stage_one_gating(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Test',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $bookingStatusService = app(BookingStatusService::class);

        // Before documents valid, stays at STATUS_MENUNGGU_VERIFIKASI_DOKUMEN
        $this->assertEquals(Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN, $bookingStatusService->evaluateStatus($registration));

        // Make KK and KTP valid
        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->first();
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->first();

        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $kkType->id, 'file_path' => 'kk.jpg', 'status' => JamaahDocument::STATUS_VALID]);
        JamaahDocument::create(['registration_member_id' => $member->id, 'document_type_id' => $ktpType->id, 'file_path' => 'ktp.jpg', 'status' => JamaahDocument::STATUS_VALID]);

        // Now evaluateStatus should transition to STATUS_MENUNGGU_PEMBAYARAN_DP
        $newStatus = $bookingStatusService->evaluateStatus($registration);
        $this->assertEquals(Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, $newStatus);
        $this->assertEquals(Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, $registration->fresh()->status);
    }

    public function test_jamaah_portal_displays_unified_document_checklist_from_stage_one(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN, // Still in Stage 1!
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Checklist View',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $response = $this->actingAs($this->jamaah)->get(route('jamaah.my-registration'));

        $response->assertStatus(200);
        $response->assertSee('Checklist Dokumen Jamaah');
        $response->assertSee('Dokumen Wajib Sekarang');
        $response->assertSee('Dokumen Persiapan Keberangkatan');
        $response->assertSee('Kartu Keluarga (KK)');
        $response->assertSee('Buku Paspor');
        $response->assertSee('Visa Umrah');
        $response->assertSee('Sertifikat Vaksin Meningitis');
        $response->assertSee('Pas Foto');
        $response->assertSee('Pas foto terbaru dengan ketentuan ukuran dan latar belakang');
    }

    public function test_admin_view_shows_blocking_stage_indicator(): void
    {
        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Admin Test',
            'nik' => '3201010101900001',
            'no_kk' => '3201010101900001',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.registrations.show', $registration));

        $response->assertStatus(200);
        $response->assertSee('Status Kelengkapan Dokumen');
        $response->assertSee('Kelompok A (Tahap 1)');
        $response->assertSee('Kelompok B (Tahap 7)');
        $response->assertDontSee('MENGHALANGI TAHAP 1');
        $response->assertDontSee('Blocking Stage');
    }

    public function test_admin_index_filters_by_blocking_stage(): void
    {
        // Registration blocked at Stage 1
        $reg1 = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        // Registration blocked at Stage 7
        $reg2 = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
        ]);

        Invoice::create(['registration_id' => $reg1->id, 'total_price' => 30000000, 'remaining_balance' => 30000000, 'due_date' => now()->addDays(7)]);
        Invoice::create(['registration_id' => $reg2->id, 'total_price' => 30000000, 'remaining_balance' => 0, 'due_date' => now()->addDays(7)]);

        // Filter blocking_stage = tahap_1
        $responseT1 = $this->actingAs($this->admin)->get(route('admin.registrations.index', ['blocking_stage' => 'tahap_1', 'tab' => 'aktif']));
        $responseT1->assertStatus(200);
        $responseT1->assertSee($reg1->registration_number);
        $responseT1->assertDontSee($reg2->registration_number);

        // Filter blocking_stage = tahap_7
        $responseT7 = $this->actingAs($this->admin)->get(route('admin.registrations.index', ['blocking_stage' => 'tahap_7', 'tab' => 'aktif']));
        $responseT7->assertStatus(200);
        $responseT7->assertSee($reg2->registration_number);
        $responseT7->assertDontSee($reg1->registration_number);
    }

    public function test_registration_stores_member_marital_status_and_defaults_properly(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'jamaah']);

        $response = $this->actingAs($user)->post(route('jamaah.registration.store'), [
            'package_id' => $this->package->id,
            'members' => [
                [
                    'name' => 'Pemesan Utama Menikah',
                    'birth_place' => 'Jakarta',
                    'birth_date' => '1985-05-15',
                    'gender' => 'laki-laki',
                    'marital_status' => 'menikah',
                    'nik' => '3171011505850001',
                    'address' => 'Jl. Tebet Raya No 10',
                    'no_kk' => '3171011505850000',
                    'relationship' => 'diri_sendiri',
                    'has_ktp' => true,
                    'ktp_file' => UploadedFile::fake()->image('ktp.jpg', 600, 400),
                    'kk_file' => UploadedFile::fake()->image('kk.jpg', 600, 400),
                ],
                [
                    'name' => 'Anak Belum Menikah',
                    'birth_place' => 'Jakarta',
                    'birth_date' => '2015-08-20',
                    'gender' => 'laki-laki',
                    'marital_status' => 'belum_menikah',
                    'nik' => '3171012008150002',
                    'address' => 'Jl. Tebet Raya No 10',
                    'no_kk' => '3171011505850000',
                    'relationship' => 'anak',
                    'has_ktp' => false,
                    'kk_file' => UploadedFile::fake()->image('kk2.jpg', 600, 400),
                ],
            ],
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));

        $registration = Registration::where('user_id', $user->id)->first();
        $this->assertNotNull($registration);
        $this->assertCount(2, $registration->members);

        $member1 = $registration->members->firstWhere('nik', '3171011505850001');
        $this->assertEquals('menikah', $member1->marital_status);
        $this->assertTrue($member1->isMarried());
        $this->assertEquals('Menikah', $member1->marital_status_label);

        $member2 = $registration->members->firstWhere('nik', '3171012008150002');
        $this->assertEquals('belum_menikah', $member2->marital_status);
        $this->assertFalse($member2->isMarried());
        $this->assertEquals('Belum Menikah', $member2->marital_status_label);
    }

    public function test_registration_with_identity_replacement_creates_correct_documents(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'jamaah']);

        $response = $this->actingAs($user)->post(route('jamaah.registration.store'), [
            'package_id' => $this->package->id,
            'members' => [
                [
                    'name' => 'Jamaah Dewasa KTP',
                    'birth_place' => 'Bandung',
                    'birth_date' => '1990-01-01',
                    'gender' => 'laki-laki',
                    'marital_status' => 'belum_menikah',
                    'nik' => '3201010101900001',
                    'address' => 'Jl. Asia Afrika',
                    'no_kk' => '3201010101900000',
                    'relationship' => 'diri_sendiri',
                    'has_ktp' => true,
                    'ktp_file' => UploadedFile::fake()->image('ktp.jpg', 600, 400),
                    'kk_file' => UploadedFile::fake()->image('kk.jpg', 600, 400),
                ],
                [
                    'name' => 'Anak Menggunakan Akta',
                    'birth_place' => 'Bandung',
                    'birth_date' => '2016-05-10',
                    'gender' => 'perempuan',
                    'marital_status' => 'belum_menikah',
                    'nik' => '3201015005160002',
                    'address' => 'Jl. Asia Afrika',
                    'no_kk' => '3201010101900000',
                    'relationship' => 'anak',
                    'has_ktp' => false,
                    'selected_replacement' => 'AKTA_LAHIR',
                    'birth_certificate_file' => UploadedFile::fake()->create('akta.pdf', 500, 'application/pdf'),
                    'kk_file' => UploadedFile::fake()->image('kk.jpg', 600, 400),
                ],
                [
                    'name' => 'Anak Menggunakan Ijazah',
                    'birth_place' => 'Bandung',
                    'birth_date' => '2012-07-20',
                    'gender' => 'laki-laki',
                    'marital_status' => 'belum_menikah',
                    'nik' => '3201012007120003',
                    'address' => 'Jl. Asia Afrika',
                    'no_kk' => '3201010101900000',
                    'relationship' => 'anak',
                    'has_ktp' => false,
                    'selected_replacement' => 'IJAZAH',
                    'ijazah_file' => UploadedFile::fake()->image('ijazah.jpg', 600, 400),
                    'kk_file' => UploadedFile::fake()->image('kk.jpg', 600, 400),
                ],
            ],
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));

        $registration = Registration::where('user_id', $user->id)->first();
        $this->assertNotNull($registration);
        $this->assertCount(3, $registration->members);

        // Member 1 (KTP + KK)
        $m1 = $registration->members->firstWhere('nik', '3201010101900001');
        $this->assertTrue($m1->has_ktp);
        $this->assertNotNull($m1->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->first());
        $this->assertNotNull($m1->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KK))->first());

        // Member 2 (AKTA_LAHIR + KK)
        $m2 = $registration->members->firstWhere('nik', '3201015005160002');
        $this->assertFalse($m2->has_ktp);
        $aktaDoc = $m2->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->first();
        $this->assertNotNull($aktaDoc);
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $aktaDoc->status);
        $this->assertNull($m2->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->first());

        // Member 3 (IJAZAH + KK)
        $m3 = $registration->members->firstWhere('nik', '3201012007120003');
        $this->assertFalse($m3->has_ktp);
        $ijazahDoc = $m3->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->first();
        $this->assertNotNull($ijazahDoc);
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $ijazahDoc->status);
    }

    public function test_registration_with_all_optional_kelompok_b_documents_stores_them_properly(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'jamaah']);

        $response = $this->actingAs($user)->post(route('jamaah.registration.store'), [
            'package_id' => $this->package->id,
            'members' => [
                [
                    'name' => 'Jamaah Komplit Dokumen',
                    'birth_place' => 'Surabaya',
                    'birth_date' => '1988-12-12',
                    'gender' => 'laki-laki',
                    'marital_status' => 'menikah',
                    'nik' => '3578011212880001',
                    'address' => 'Jl. Darmo No 1',
                    'no_kk' => '3578011212880000',
                    'no_passport' => 'X9876543',
                    'relationship' => 'diri_sendiri',
                    'has_ktp' => true,
                    // Kelompok A
                    'ktp_file' => UploadedFile::fake()->image('ktp.jpg', 600, 400),
                    'kk_file' => UploadedFile::fake()->image('kk.jpg', 600, 400),
                    // Kelompok B
                    'passport_file' => UploadedFile::fake()->create('paspor.pdf', 800, 'application/pdf'),
                    'pas_foto_file' => UploadedFile::fake()->image('pasfoto.jpg', 400, 600),
                    'marriage_book_file' => UploadedFile::fake()->create('bukunikah.pdf', 600, 'application/pdf'),
                    'visa_file' => UploadedFile::fake()->create('visa.pdf', 700, 'application/pdf'),
                    'vaccine_file' => UploadedFile::fake()->create('vaksin.pdf', 500, 'application/pdf'),
                ],
            ],
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));

        $registration = Registration::where('user_id', $user->id)->first();
        $this->assertNotNull($registration);
        $member = $registration->members->first();
        $this->assertNotNull($member);

        // Verify all 7 documents were stored
        $docs = $member->documents()->with('documentType')->get()->keyBy(fn($d) => $d->documentType->code);
        
        $this->assertArrayHasKey(DocumentType::CODE_KTP, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_KK, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_PASPOR, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_PAS_FOTO, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_BUKU_NIKAH, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_VISA, $docs);
        $this->assertArrayHasKey(DocumentType::CODE_VAKSIN_MENINGITIS, $docs);

        foreach ($docs as $doc) {
            $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $doc->status);
            Storage::disk('public')->assertExists($doc->file_path);
        }
    }
}
