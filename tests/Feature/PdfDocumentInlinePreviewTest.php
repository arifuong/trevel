<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PdfDocumentInlinePreviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $jamaah;
    protected User $otherJamaah;
    protected Package $package;
    protected Registration $registration;
    protected RegistrationMember $member;
    protected DocumentType $docType;
    protected JamaahDocument $pdfDoc;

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

        $this->otherJamaah = User::factory()->create([
            'name' => 'Budi Jamaah Lain',
            'email' => 'budi@zeintour.test',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Reguler 2026',
            'slug' => 'paket-umrah-reguler-2026',
            'price' => 30000000,
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 12,
            'facilities' => 'Hotel Makkah',
            'quota' => 40,
            'status' => Package::STATUS_AKTIF,
        ]);

        $this->registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-PDF-TEST-001',
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'total_amount' => 30000000,
        ]);

        $this->member = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Ahmad Jamaah',
            'nik' => '3201234567890001',
            'no_kk' => '3201234567890002',
            'relationship' => 'diri_sendiri',
            'gender' => 'laki-laki',
            'birth_place' => 'Bandung',
            'birth_date' => '1990-01-01',
            'marital_status' => 'belum_menikah',
            'address' => 'Jl. Test No. 1',
            'ktp_file' => 'documents/ktp_sample.pdf',
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->docType = DocumentType::create([
            'name' => 'Visa Umrah',
            'code' => 'VISA_UMRAH',
            'category' => 'keberangkatan',
            'allowed_mimes' => 'pdf,jpg,png',
            'is_required' => true,
        ]);

        Storage::disk('public')->put('documents/visa_sample.pdf', '%PDF-1.4 sample PDF content');
        Storage::disk('public')->put('documents/ktp_sample.pdf', '%PDF-1.4 sample KTP PDF content');

        $this->pdfDoc = JamaahDocument::create([
            'registration_member_id' => $this->member->id,
            'document_type_id' => $this->docType->id,
            'file_path' => 'documents/visa_sample.pdf',
            'original_filename' => 'Visa_Umrah_Ahmad.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function test_jamaah_document_accessors(): void
    {
        $this->assertTrue($this->pdfDoc->is_pdf);
        $this->assertFalse($this->pdfDoc->is_image);
        $this->assertStringContainsString('/documents/file/' . $this->pdfDoc->id, $this->pdfDoc->file_url);
        $this->assertStringContainsString('download=1', $this->pdfDoc->download_url);
    }

    public function test_registration_member_accessors(): void
    {
        $this->assertTrue($this->member->isMemberFilePdf('ktp_file'));
        $this->assertFalse($this->member->isMemberFileImage('ktp_file'));
        $this->assertStringContainsString('/documents/member-file/' . $this->member->id . '/ktp_file', $this->member->ktp_url);
        $this->assertStringContainsString('download=1', $this->member->ktp_download_url);
    }

    public function test_admin_can_view_pdf_inline_without_download(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('documents.file.show', $this->pdfDoc));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $disposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('inline', $disposition);
        $this->assertStringNotContainsString('attachment', $disposition);
    }

    public function test_owner_jamaah_can_view_pdf_inline(): void
    {
        $response = $this->actingAs($this->jamaah)
            ->get(route('documents.file.show', $this->pdfDoc));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $disposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('inline', $disposition);
    }

    public function test_download_query_param_forces_attachment_disposition(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('documents.file.show', [$this->pdfDoc, 'download' => 1]));

        $response->assertOk();
        $disposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $disposition);
    }

    public function test_unauthorized_jamaah_cannot_view_or_download_document(): void
    {
        $response = $this->actingAs($this->otherJamaah)
            ->get(route('documents.file.show', $this->pdfDoc));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('documents.file.show', $this->pdfDoc));
        $response->assertRedirect(route('login'));
    }

    public function test_member_file_inline_preview_and_download(): void
    {
        // Inline preview
        $inlineRes = $this->actingAs($this->jamaah)
            ->get(route('documents.member-file.show', ['member' => $this->member, 'type' => 'ktp_file']));

        $inlineRes->assertOk();
        $this->assertStringContainsString('inline', $inlineRes->headers->get('Content-Disposition'));

        // Download
        $downloadRes = $this->actingAs($this->jamaah)
            ->get(route('documents.member-file.show', ['member' => $this->member, 'type' => 'ktp_file', 'download' => 1]));

        $downloadRes->assertOk();
        $this->assertStringContainsString('attachment', $downloadRes->headers->get('Content-Disposition'));
    }
}
