<?php

namespace Tests\Feature;

use App\Http\Controllers\DocumentUploadController;
use App\Models\DocumentType;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Simulasi race condition: status pendaftaran berubah menjadi DIBATALKAN
 * setelah model dimuat tetapi sebelum baris registrasi dikunci.
 *
 * Fast-path di controller melihat status lama (belum dibatalkan), sehingga
 * pengaman yang diuji di sini adalah pengecekan ulang status SETELAH
 * lockForUpdate() di dalam transaksi.
 */
class DocumentUploadCancellationRaceTest extends TestCase
{
    use RefreshDatabase;

    protected function makePackage(): Package
    {
        return Package::create([
            'name' => 'Paket Race Test ' . uniqid(),
            'price' => 30000000,
            'departure_date' => now()->addMonths(2),
            'duration' => 9,
            'quota' => 45,
            'facilities' => 'Hotel, Makan, Transport',
            'status' => Package::STATUS_AKTIF,
        ]);
    }

    protected function makeDocumentType(): DocumentType
    {
        return DocumentType::firstOrCreate(
            ['code' => DocumentType::CODE_KK],
            [
                'name' => 'Kartu Keluarga (KK)',
                'description' => 'Berkas Kartu Keluarga',
                'phase' => DocumentType::PHASE_AWAL,
                'blocking_stage' => DocumentType::BLOCKING_STAGE_TAHAP_1,
                'is_active' => true,
                'allowed_mimes' => 'jpg,jpeg,png,webp,pdf',
                'max_size_kb' => 10240,
            ]
        );
    }

    public function test_upload_is_rejected_when_registration_is_cancelled_after_model_load(): void
    {
        Storage::fake('public');

        $agen = User::factory()->create(['role' => 'agen', 'is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->makePackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Race',
            'nik' => '3201012345678901',
            'no_kk' => '3201012345678999',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Bandung',
            'address' => 'Jl. Merdeka No. 1',
            'has_ktp' => true,
        ]);

        $documentType = $this->makeDocumentType();

        // Muat model beserta relasi registrasi (status masih belum dibatalkan).
        $staleMember = RegistrationMember::with('registration')->findOrFail($member->id);
        $this->assertSame(
            Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            $staleMember->registration->status
        );

        // "Transaksi lain" membatalkan pendaftaran sesudah model dimuat.
        Registration::whereKey($registration->id)->update([
            'status' => Registration::STATUS_DIBATALKAN,
        ]);

        $this->actingAs($agen);

        $file = UploadedFile::fake()->image('kk_race.jpg', 600, 400);
        $request = Request::create(
            route('members.documents.upload', [$staleMember, $documentType]),
            'POST',
            [],
            [],
            ['file' => $file]
        );
        $request->setUserResolver(fn () => $agen);

        $response = app(DocumentUploadController::class)->upload(
            $request,
            $staleMember,
            $documentType,
            app(BookingStatusService::class),
            app(ImageUploadService::class),
            app(DocumentRequirementService::class)
        );

        // Tidak ada dokumen yang tersimpan.
        $this->assertDatabaseMissing('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $documentType->id,
        ]);

        // Status tetap dibatalkan.
        $this->assertSame(
            Registration::STATUS_DIBATALKAN,
            $registration->fresh()->status
        );

        // Tidak ada file yatim di storage.
        $this->assertSame([], Storage::disk('public')->allFiles('documents/' . strtolower($documentType->code)));

        // Flash error dikirim ke pengguna.
        $this->assertTrue(session()->has('error'));
    }

    public function test_upload_is_rejected_when_registration_is_completed_after_model_load(): void
    {
        Storage::fake('public');

        $agen = User::factory()->create(['role' => 'agen', 'is_active' => true]);
        $jamaah = User::factory()->create(['role' => 'jamaah']);
        $package = $this->makePackage();

        $registration = Registration::create([
            'user_id' => $jamaah->id,
            'created_by' => $agen->id,
            'agent_id' => $agen->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Race Selesai',
            'nik' => '3201012345678902',
            'no_kk' => '3201012345678998',
            'gender' => 'laki-laki',
            'relationship' => 'diri_sendiri',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Bandung',
            'address' => 'Jl. Merdeka No. 2',
            'has_ktp' => true,
        ]);

        $documentType = $this->makeDocumentType();

        $staleMember = RegistrationMember::with('registration')->findOrFail($member->id);

        // "Transaksi lain" menyelesaikan pendaftaran sesudah model dimuat.
        Registration::whereKey($registration->id)->update([
            'status' => Registration::STATUS_SELESAI,
        ]);

        $this->actingAs($agen);

        $file = UploadedFile::fake()->image('kk_selesai.jpg', 600, 400);
        $request = Request::create(
            route('members.documents.upload', [$staleMember, $documentType]),
            'POST',
            [],
            [],
            ['file' => $file]
        );
        $request->setUserResolver(fn () => $agen);

        app(DocumentUploadController::class)->upload(
            $request,
            $staleMember,
            $documentType,
            app(BookingStatusService::class),
            app(ImageUploadService::class),
            app(DocumentRequirementService::class)
        );

        $this->assertDatabaseMissing('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $documentType->id,
        ]);

        $this->assertSame(
            Registration::STATUS_SELESAI,
            $registration->fresh()->status
        );

        $this->assertSame([], Storage::disk('public')->allFiles('documents/' . strtolower($documentType->code)));
    }
}
