<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgenDocumentReuploadTest extends TestCase
{
    use RefreshDatabase;

    protected function createPackage(): Package
    {
        return Package::create([
            'name' => 'Paket Umrah Barokah',
            'package_type' => 'umrah_reguler',
            'duration' => 9,
            'facilities' => 'Hotel, Makan, Transport',
            'departure_date' => now()->addMonths(2),
            'quota' => 45,
            'price' => 30000000,
            'status' => 'aktif',
        ]);
    }

    protected function getOrCreateDocType(string $code, string $name, string $stage = DocumentType::BLOCKING_STAGE_TAHAP_1, string $phase = DocumentType::PHASE_AWAL): DocumentType
    {
        $type = DocumentType::where('code', $code)->first();
        if (!$type) {
            $type = DocumentType::create([
                'name' => $name,
                'code' => $code,
                'description' => "Berkas $name",
                'phase' => $phase,
                'blocking_stage' => $stage,
                'is_active' => true,
                'allowed_mimes' => 'jpg,jpeg,png,webp,pdf',
                'max_size_kb' => 10240,
            ]);
        }
        return $type;
    }

    /**
     * 1. Agen bisa upload dokumen yang BELUM PERNAH diupload sama sekali (baru)
     */
    public function test_agen_can_upload_brand_new_document_for_own_booking()
    {
        Storage::fake('public');

        $agen = User::factory()->agen()->create(['is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Baru',
            'nik' => '3201012345678901',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Bandung',
            'address' => 'Jl. Merdeka No. 1',
            'has_ktp' => true,
        ]);

        $kkType = $this->getOrCreateDocType(DocumentType::CODE_KK, 'Kartu Keluarga (KK)');

        // Belum ada dokumen KK sama sekali
        $this->assertDatabaseMissing('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
        ]);

        $file = UploadedFile::fake()->image('kk_asli.jpg', 600, 400);

        // Upload via endpoint unified
        $response = $this->actingAs($agen)->post(
            route('members.documents.upload', [$member, $kkType]),
            ['file' => $file]
        );

        $response->assertSessionHas('success');
        $response->assertRedirect();

        // Dokumen tersimpan dengan status menunggu_verifikasi
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    /**
     * 2. Agen bisa upload ulang dokumen yang DITOLAK (rejection_reason dikosongkan)
     */
    public function test_agen_can_reupload_rejected_document_for_own_booking()
    {
        Storage::fake('public');

        $agen = User::factory()->agen()->create(['is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Calon Jamaah 1',
            'nik' => '3201012345678902',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Bandung',
            'address' => 'Jl. Merdeka No. 1',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DITOLAK,
        ]);

        $ktpType = $this->getOrCreateDocType(DocumentType::CODE_KTP, 'Kartu Tanda Penduduk (KTP)');

        $existingDoc = JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'file_path' => 'documents/ktp/old_ktp.jpg',
            'status' => JamaahDocument::STATUS_DITOLAK,
            'rejection_reason' => 'Foto KTP buram, tidak terbaca NIK.',
        ]);

        $file = UploadedFile::fake()->image('ktp_baru.jpg', 600, 400);

        $response = $this->actingAs($agen)->post(
            route('members.documents.upload', [$member, $ktpType]),
            ['file' => $file]
        );

        $response->assertSessionHas('success');
        $response->assertRedirect();

        $existingDoc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $existingDoc->status);
        $this->assertNull($existingDoc->rejection_reason);
        $this->assertNotNull($existingDoc->file_path);
        $this->assertNotEquals('documents/ktp/old_ktp.jpg', $existingDoc->file_path);
    }

    /**
     * 3. Agen bisa upload dokumen Kelompok B (Paspor, dll) kapan saja
     */
    public function test_agen_can_upload_kelompok_b_document_anytime()
    {
        Storage::fake('public');

        $agen = User::factory()->agen()->create(['is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Paspor',
            'nik' => '3201012345678903',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'address' => 'Jl. Thamrin',
            'has_ktp' => true,
        ]);

        $passportType = $this->getOrCreateDocType(
            DocumentType::CODE_PASPOR,
            'Paspor Asli',
            DocumentType::BLOCKING_STAGE_TAHAP_7,
            DocumentType::PHASE_KEBERANGKATAN
        );

        $file = UploadedFile::fake()->image('paspor.jpg', 800, 600);

        $response = $this->actingAs($agen)->post(
            route('members.documents.upload', [$member, $passportType]),
            ['file' => $file]
        );

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $passportType->id,
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    /**
     * 4. Agen TIDAK BISA memverifikasi dokumen (approve/reject diblokir)
     */
    public function test_agen_cannot_verify_documents()
    {
        $agen = User::factory()->agen()->create(['is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Test',
            'nik' => '3201012345678904',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'address' => 'Jl. Thamrin',
            'has_ktp' => true,
        ]);

        $ktpType = $this->getOrCreateDocType(DocumentType::CODE_KTP, 'Kartu Tanda Penduduk (KTP)');
        $doc = JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'file_path' => 'documents/ktp/test.jpg',
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Mencoba mengakses endpoint verifikasi admin
        $response = $this->actingAs($agen)->post(
            route('admin.documents.verify', $doc),
            ['status' => 'valid']
        );

        // Akses ditolak (redirect ke dashboard / 403 karena bukan admin)
        $this->assertNotEquals(200, $response->getStatusCode());
        $doc->refresh();
        $this->assertEquals(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $doc->status);
    }

    /**
     * 5. Agen TIDAK BISA upload untuk booking milik agen lain (403)
     */
    public function test_agen_cannot_upload_document_for_other_agen_booking()
    {
        Storage::fake('public');

        $agen1 = User::factory()->agen()->create(['is_active' => true]);
        $agen2 = User::factory()->agen()->create(['is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen1->id,
            'agent_id' => $agen1->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Agen 1',
            'nik' => '3201012345678905',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'address' => 'Jl. Sudirman',
            'has_ktp' => true,
        ]);

        $ktpType = $this->getOrCreateDocType(DocumentType::CODE_KTP, 'Kartu Tanda Penduduk (KTP)');
        $file = UploadedFile::fake()->image('ktp_ilegal.jpg', 600, 400);

        // Agen 2 mencoba upload ke booking milik Agen 1
        $response = $this->actingAs($agen2)->post(
            route('members.documents.upload', [$member, $ktpType]),
            ['file' => $file]
        );

        $response->assertStatus(403);
    }

    /**
     * 6. Jamaah juga bisa upload untuk booking miliknya sendiri via route yang sama
     */
    public function test_jamaah_can_upload_for_own_booking_via_unified_route()
    {
        Storage::fake('public');

        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->createPackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => null, // Daftar online mandiri
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Mandiri',
            'nik' => '3201012345678906',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Jakarta',
            'address' => 'Jl. Sudirman',
            'has_ktp' => true,
        ]);

        $ktpType = $this->getOrCreateDocType(DocumentType::CODE_KTP, 'Kartu Tanda Penduduk (KTP)');
        $file = UploadedFile::fake()->image('ktp_jamaah.jpg', 600, 400);

        $response = $this->actingAs($jamaah)->post(
            route('members.documents.upload', [$member, $ktpType]),
            ['file' => $file]
        );

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }
}
