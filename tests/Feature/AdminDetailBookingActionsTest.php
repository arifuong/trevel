<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDetailBookingActionsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $superAdmin;
    protected User $agen;
    protected User $jamaah;
    protected Package $package;
    protected DocumentType $docTypeKtp;
    protected DocumentType $docTypeKk;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->create([
            'name' => 'Admin Operasional',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->superAdmin = User::factory()->create([
            'name' => 'Super Admin Utama',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->agen = User::factory()->create([
            'name' => 'Agen Mitra',
            'role' => 'agen',
            'is_active' => true,
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Jamaah Mandiri',
            'role' => 'jamaah',
            'is_active' => true,
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Reguler 2026',
            'package_type' => 'umrah_reguler',
            'duration' => 9,
            'facilities' => 'Hotel, Transport, Visa',
            'departure_date' => now()->addMonths(3),
            'quota' => 40,
            'price' => 30000000,
            'status' => 'aktif',
        ]);

        $this->docTypeKtp = DocumentType::firstOrCreate(
            ['code' => DocumentType::CODE_KTP],
            [
                'name' => 'KTP',
                'description' => 'Foto / Scan KTP Asli',
                'is_required' => true,
                'phase' => DocumentType::PHASE_AWAL,
                'blocking_stage' => DocumentType::BLOCKING_STAGE_TAHAP_1,
                'allowed_mimes' => 'jpg,jpeg,png,webp',
                'sort_order' => 1,
            ]
        );

        $this->docTypeKk = DocumentType::firstOrCreate(
            ['code' => DocumentType::CODE_KK],
            [
                'name' => 'Kartu Keluarga',
                'description' => 'Foto / Scan Kartu Keluarga',
                'is_required' => true,
                'phase' => DocumentType::PHASE_AWAL,
                'blocking_stage' => DocumentType::BLOCKING_STAGE_TAHAP_1,
                'allowed_mimes' => 'jpg,jpeg,png,webp,pdf',
                'sort_order' => 2,
            ]
        );
    }

    protected function createRegistration(User $user, ?int $createdBy = null): Registration
    {
        $reg = Registration::create([
            'user_id' => $user->id,
            'package_id' => $this->package->id,
            'created_by' => $createdBy,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'room_type' => 'quad',
        ]);

        RegistrationMember::create([
            'registration_id' => $reg->id,
            'name' => 'Budi Santoso',
            'nik' => '3201123456780001',
            'no_kk' => '3201123456780002',
            'relationship' => 'diri_sendiri',
            'marital_status' => 'menikah',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        Invoice::create([
            'registration_id' => $reg->id,
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
        ]);

        return $reg;
    }

    /**
     * 1. Halaman detail booking Admin memuat komponen checklist dokumen dan form pencatatan pembayaran.
     */
    public function test_admin_booking_detail_page_embeds_document_checklist_and_payment_section()
    {
        $registration = $this->createRegistration($this->jamaah);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.registrations.show', $registration));

        $response->assertStatus(200);
        $response->assertSee('dokumen-saya-section');
        $response->assertSee('Checklist Dokumen Jamaah');
        $response->assertSee('catat-pembayaran-section');
        $response->assertSee('Form Catat Pembayaran Baru');
        $response->assertSee('Riwayat Transaksi');
    }

    /**
     * 2. Admin dapat mengunggah dokumen baru dari halaman detail booking APAPUN dan status LANGSUNG VALID.
     */
    public function test_admin_can_upload_document_from_detail_page_and_status_is_immediately_valid()
    {
        $registration = $this->createRegistration($this->jamaah);
        $member = $registration->members->first();

        $file = UploadedFile::fake()->image('ktp_budi.jpg', 600, 600);

        $response = $this->actingAs($this->admin)
            ->post(route('members.documents.upload', [$member, $this->docTypeKtp]), [
                'file' => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $doc = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $this->docTypeKtp->id)
            ->first();

        $this->assertNotNull($doc);
        $this->assertEquals(JamaahDocument::STATUS_VALID, $doc->status);
        $this->assertEquals($this->admin->id, $doc->verified_by);
        $this->assertNotNull($doc->verified_at);
        $this->assertNull($doc->rejection_reason);
    }

    /**
     * 3. Admin dapat memperbarui/mengganti dokumen yang sudah ada dan langsung terverifikasi.
     */
    public function test_admin_can_replace_existing_document_from_detail_page()
    {
        $registration = $this->createRegistration($this->jamaah);
        $member = $registration->members->first();

        // Dokumen lama sudah tersimpan
        $oldPath = 'documents/ktp/old_ktp.jpg';
        Storage::disk('public')->put($oldPath, 'dummy old ktp');
        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $this->docTypeKtp->id,
            'file_path' => $oldPath,
            'status' => JamaahDocument::STATUS_VALID,
            'verified_by' => $this->admin->id,
            'verified_at' => now()->subDay(),
        ]);

        $newFile = UploadedFile::fake()->image('ktp_budi_baru.jpg', 600, 600);

        $response = $this->actingAs($this->admin)
            ->post(route('members.documents.upload', [$member, $this->docTypeKtp]), [
                'file' => $newFile,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $doc = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $this->docTypeKtp->id)
            ->first();

        $this->assertNotNull($doc);
        $this->assertEquals(JamaahDocument::STATUS_VALID, $doc->status);
        $this->assertEquals($this->admin->id, $doc->verified_by);
        $this->assertNotNull($doc->verified_at);
    }

    /**
     * 4. Admin dapat mencatat pembayaran DP dari halaman detail booking dan status LANGSUNG DISETUJUI.
     */
    public function test_admin_can_record_dp_payment_from_detail_page_and_status_is_immediately_approved()
    {
        $registration = $this->createRegistration($this->jamaah);
        $proofFile = UploadedFile::fake()->create('bukti_dp_tunai.pdf', 300, 'application/pdf');

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.payments.store', $registration), [
                'payment_method' => 'transfer',
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => $proofFile,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->latest('id')->first();
        $this->assertNotNull($payment);
        $this->assertEquals(Payment::TYPE_DP, $payment->type);
        $this->assertEquals(5000000, $payment->amount);
        $this->assertEquals(Payment::STATUS_DISETUJUI, $payment->status);
        $this->assertEquals($this->admin->id, $payment->uploaded_by);
        $this->assertEquals($this->admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);

        $registration->refresh();
        $this->assertEquals(Registration::STATUS_JAMAAH, $registration->status);
        $this->assertEquals(5000000, $registration->invoice->total_paid);
        $this->assertEquals(25000000, $registration->invoice->remaining_balance);
    }

    /**
     * 5. Admin dapat mencatat pelunasan hingga tuntas dan status booking otomatis berpindah ke LUNAS.
     */
    public function test_admin_can_record_full_payment_and_booking_becomes_lunas()
    {
        $registration = $this->createRegistration($this->jamaah);

        // Catat DP dulu
        Payment::create([
            'registration_id' => $registration->id,
            'type' => Payment::TYPE_DP,
            'amount' => 10000000,
            'proof_file' => 'payments/dp/dummy_proof.jpg',
            'status' => Payment::STATUS_DISETUJUI,
            'uploaded_by' => $this->admin->id,
            'verified_by' => $this->admin->id,
            'verified_at' => now(),
        ]);
        $registration->invoice->update([
            'total_paid' => 10000000,
            'remaining_balance' => 20000000,
        ]);

        $proofFile = UploadedFile::fake()->image('bukti_pelunasan.jpg', 600, 600);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.payments.store', $registration), [
                'payment_method' => 'transfer',
                'type' => Payment::TYPE_PELUNASAN,
                'amount' => 20000000,
                'proof_file' => $proofFile,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->latest('id')->first();
        $this->assertEquals(Payment::TYPE_PELUNASAN, $payment->type);
        $this->assertEquals(20000000, $payment->amount);
        $this->assertEquals(Payment::STATUS_DISETUJUI, $payment->status);

        $registration->refresh();
        $this->assertEquals(0, $registration->invoice->remaining_balance);
        $this->assertContains($registration->status, [
            Registration::STATUS_LUNAS,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
        ]);
    }

    /**
     * 6. Super Admin memiliki hak akses penuh yang setara dengan Admin.
     */
    public function test_super_admin_has_same_full_powers_as_admin()
    {
        $registration = $this->createRegistration($this->jamaah);
        $member = $registration->members->first();

        // 1. Super Admin bisa akses detail booking
        $viewRes = $this->actingAs($this->superAdmin)
            ->get(route('admin.registrations.show', $registration));
        $viewRes->assertStatus(200);

        // 2. Super Admin bisa upload dokumen dan langsung valid
        $file = UploadedFile::fake()->image('ktp_superadmin.jpg', 600, 600);
        $uploadRes = $this->actingAs($this->superAdmin)
            ->post(route('members.documents.upload', [$member, $this->docTypeKtp]), [
                'file' => $file,
            ]);
        $uploadRes->assertRedirect();

        $doc = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $this->docTypeKtp->id)
            ->first();
        $this->assertEquals(JamaahDocument::STATUS_VALID, $doc->status);
        $this->assertEquals($this->superAdmin->id, $doc->verified_by);

        // 3. Super Admin bisa catat pembayaran dan langsung disetujui
        $proofFile = UploadedFile::fake()->create('bukti_superadmin.pdf', 300, 'application/pdf');
        $payRes = $this->actingAs($this->superAdmin)
            ->post(route('admin.registrations.payments.store', $registration), [
                'payment_method' => 'transfer',
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => $proofFile,
            ]);
        $payRes->assertRedirect();

        $payment = Payment::where('registration_id', $registration->id)->latest('id')->first();
        $this->assertEquals(Payment::STATUS_DISETUJUI, $payment->status);
        $this->assertEquals($this->superAdmin->id, $payment->verified_by);
    }

    /**
     * 7. Otorisasi backend: Agen dan Jamaah DITOLAK (403) saat mencoba mengakses endpoint pembayaran admin
     *    atau mengunggah dokumen milik booking orang lain.
     */
    public function test_non_admin_cannot_use_admin_store_payment_or_cross_tenant_document_upload()
    {
        $registration = $this->createRegistration($this->jamaah); // Milik jamaah mandiri
        $member = $registration->members->first();

        // Agen mencoba catat pembayaran lewat endpoint admin -> 403 / redirect auth
        $proofFile = UploadedFile::fake()->image('bukti_hack.jpg', 600, 600);
        $agenPayRes = $this->actingAs($this->agen)
            ->post(route('admin.registrations.payments.store', $registration), [
                'payment_method' => 'transfer',
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => $proofFile,
            ]);
        $this->assertContains($agenPayRes->getStatusCode(), [403, 302]);

        // Agen mencoba upload dokumen untuk booking yang BUKAN miliknya -> 403 Forbidden
        $file = UploadedFile::fake()->image('ktp_cross.jpg', 600, 600);
        $agenUploadRes = $this->actingAs($this->agen)
            ->post(route('members.documents.upload', [$member, $this->docTypeKtp]), [
                'file' => $file,
            ]);
        $agenUploadRes->assertStatus(403);
    }
}
