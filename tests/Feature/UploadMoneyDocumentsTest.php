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
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Feature tests (HTTP only) for Group 1 uploads involving money and documents:
 * - Jamaah DP / pelunasan transfer proof
 * - Agen payment proof
 * - Admin payment recording (transfer with proof, cash without proof)
 * - Jamaah / Agen member document uploads
 * - Admin departure document upload and document replacement
 * - Admin manual registration with uploaded documents
 *
 * Safety: this suite refuses to run on any non-sqlite connection. The project's
 * phpunit.xml points at sqlite :memory:, so RefreshDatabase only ever builds an
 * ephemeral in-memory database and never touches zein_tour or a MySQL copy.
 */
class UploadMoneyDocumentsTest extends TestCase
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
            $this->markTestSkipped('Upload/money tests run on ephemeral sqlite or a disposable MySQL test database.');
        }

        parent::setUp();

        Storage::fake('public');
    }

    private function makeUser(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
            'is_active' => true,
            'phone' => '0812' . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
            'agent_status' => $role === 'agen' ? 'approved' : null,
        ], $attributes));
    }

    private function makePackage(): Package
    {
        return Package::create([
            'name' => 'Paket Uji Upload ' . Str::random(6),
            'slug' => 'paket-uji-upload-' . Str::random(10),
            'price' => 30000000,
            'duration' => 10,
            'departure_date' => now()->addMonths(3)->format('Y-m-d'),
            'quota' => 20,
            'status' => 'aktif',
            'facilities' => 'Hotel Bintang 4, Tiket Pesawat PP, Visa',
        ]);
    }

    private function nextNik(): string
    {
        self::$nikSequence++;
        return '327301010101' . str_pad((string) self::$nikSequence, 4, '0', STR_PAD_LEFT);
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

    private function makeMember(Registration $registration, array $attributes = []): RegistrationMember
    {
        return RegistrationMember::create(array_merge([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Uji ' . Str::random(4),
            'relationship' => 'diri_sendiri',
            'nik' => $this->nextNik(),
            'no_kk' => $this->nextNik(),
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ], $attributes));
    }

    private function makeInvoice(Registration $registration, float $total, float $paid = 0): Invoice
    {
        return Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => $total,
            'total_paid' => $paid,
            'remaining_balance' => max(0, $total - $paid),
            'due_date' => now()->addDays(7),
        ]);
    }

    private function image(string $name = 'berkas.jpg'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 900, 650)->size(220);
    }

    // ---------------------------------------------------------------------
    // Jamaah DP / pelunasan
    // ---------------------------------------------------------------------

    public function test_jamaah_dp_transfer_with_proof_is_stored_and_creates_pending_payment(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
            'proof_file' => $this->image('bukti-dp.jpg'),
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame(Payment::TYPE_DP, $payment->type);
        $this->assertSame(Payment::STATUS_MENUNGGU_VERIFIKASI, $payment->status);
        $this->assertSame($jamaah->id, $payment->uploaded_by);
        $this->assertEquals(9000000, (float) $payment->amount);
        $this->assertNotNull($payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);

        $this->assertSame(
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            $registration->fresh()->status
        );
    }

    public function test_jamaah_dp_without_proof_is_rejected_by_validation(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    public function test_jamaah_dp_rejects_unsupported_file_type(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
            'proof_file' => UploadedFile::fake()->create('bukti.txt', 4, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    public function test_jamaah_pelunasan_transfer_with_proof_is_stored_and_creates_pending_payment(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_JAMAAH);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 10000000);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.pelunasan.store'), [
            'amount' => 5000000,
            'proof_file' => $this->image('bukti-pelunasan.jpg'),
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame(Payment::TYPE_PELUNASAN, $payment->type);
        $this->assertSame(Payment::STATUS_MENUNGGU_VERIFIKASI, $payment->status);
        $this->assertEquals(5000000, (float) $payment->amount);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    // ---------------------------------------------------------------------
    // Jamaah DP / pelunasan: PDF parity with Admin/Agen
    // ---------------------------------------------------------------------

    public function test_jamaah_dp_accepts_pdf_proof_and_stores_it_on_the_payment_disk(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
            'proof_file' => UploadedFile::fake()->create('bukti-dp.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame(Payment::STATUS_MENUNGGU_VERIFIKASI, $payment->status);
        $this->assertStringStartsWith('payments/dp/', $payment->proof_file);
        $this->assertStringEndsWith('.pdf', $payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    public function test_jamaah_dp_rejects_non_pdf_non_image_proof(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
            'proof_file' => UploadedFile::fake()->create(
                'bukti-dp.docx',
                20,
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ),
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    public function test_jamaah_pelunasan_accepts_pdf_proof_and_stores_it_on_the_payment_disk(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_JAMAAH);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 10000000);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.pelunasan.store'), [
            'amount' => 5000000,
            'proof_file' => UploadedFile::fake()->create('bukti-pelunasan.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame(Payment::TYPE_PELUNASAN, $payment->type);
        $this->assertStringStartsWith('payments/pelunasan/', $payment->proof_file);
        $this->assertStringEndsWith('.pdf', $payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    public function test_jamaah_pelunasan_rejects_non_pdf_non_image_proof(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_JAMAAH);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 10000000);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.pelunasan.store'), [
            'amount' => 5000000,
            'proof_file' => UploadedFile::fake()->create(
                'bukti-pelunasan.docx',
                20,
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ),
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    public function test_jamaah_dp_rejects_pdf_over_ten_megabytes(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.dp.store'), [
            'amount' => 9000000,
            'proof_file' => UploadedFile::fake()
                ->create('bukti-dp-besar.pdf', 11265, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    public function test_jamaah_pelunasan_rejects_pdf_over_ten_megabytes(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_JAMAAH);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 10000000);

        $response = $this->actingAs($jamaah)->post(route('jamaah.payment.pelunasan.store'), [
            'amount' => 5000000,
            'proof_file' => UploadedFile::fake()
                ->create('bukti-pelunasan-besar.pdf', 11265, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    // ---------------------------------------------------------------------
    // Agen payment
    // ---------------------------------------------------------------------

    public function test_agen_dp_transfer_with_proof_is_stored_and_creates_pending_payment(): void
    {
        $agen = $this->makeUser('agen');
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, [
            'agent_id' => $agen->id,
            'created_by' => $agen->id,
            'registration_source' => 'agen',
        ]);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($agen)->post(route('agen.bookings.payment.store', $registration), [
            'type' => Payment::TYPE_DP,
            'amount' => 9000000,
            'proof_file' => $this->image('bukti-agen.jpg'),
        ]);

        $response->assertRedirect(route('agen.bookings.show', $registration));
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame(Payment::STATUS_MENUNGGU_VERIFIKASI, $payment->status);
        $this->assertSame($agen->id, $payment->uploaded_by);
        $this->assertNull($payment->verified_by);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    public function test_agen_pdf_proof_is_stored_for_dp_and_pelunasan_without_image_processing(): void
    {
        $agen = $this->makeUser('agen');

        $dpJamaah = $this->makeUser('jamaah');
        $dpRegistration = $this->makeRegistration($dpJamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, [
            'agent_id' => $agen->id,
            'created_by' => $agen->id,
            'registration_source' => 'agen',
        ]);
        $this->makeMember($dpRegistration);
        $this->makeInvoice($dpRegistration, 30000000, 0);

        $dpResponse = $this->actingAs($agen)->post(route('agen.bookings.payment.store', $dpRegistration), [
            'type' => Payment::TYPE_DP,
            'amount' => 9000000,
            'proof_file' => UploadedFile::fake()->create('bukti-agen-dp.pdf', 200, 'application/pdf'),
        ]);

        $dpResponse->assertRedirect(route('agen.bookings.show', $dpRegistration));
        $dpResponse->assertSessionHasNoErrors();
        $dpResponse->assertSessionHas('success');

        $dpPayment = Payment::where('registration_id', $dpRegistration->id)->firstOrFail();
        $this->assertStringStartsWith('payments/dp/', $dpPayment->proof_file);
        $this->assertStringEndsWith('.pdf', $dpPayment->proof_file);
        Storage::disk('public')->assertExists($dpPayment->proof_file);

        $pelunasanJamaah = $this->makeUser('jamaah');
        $pelunasanRegistration = $this->makeRegistration($pelunasanJamaah, Registration::STATUS_JAMAAH, [
            'agent_id' => $agen->id,
            'created_by' => $agen->id,
            'registration_source' => 'agen',
        ]);
        $this->makeMember($pelunasanRegistration);
        $this->makeInvoice($pelunasanRegistration, 30000000, 10000000);

        $pelunasanResponse = $this->actingAs($agen)->post(route('agen.bookings.payment.store', $pelunasanRegistration), [
            'type' => Payment::TYPE_PELUNASAN,
            'amount' => 5000000,
            'proof_file' => UploadedFile::fake()->create('bukti-agen-pelunasan.pdf', 200, 'application/pdf'),
        ]);

        $pelunasanResponse->assertRedirect(route('agen.bookings.show', $pelunasanRegistration));
        $pelunasanResponse->assertSessionHasNoErrors();
        $pelunasanResponse->assertSessionHas('success');

        $pelunasanPayment = Payment::where('registration_id', $pelunasanRegistration->id)->firstOrFail();
        $this->assertSame(Payment::TYPE_PELUNASAN, $pelunasanPayment->type);
        $this->assertStringStartsWith('payments/pelunasan/', $pelunasanPayment->proof_file);
        $this->assertStringEndsWith('.pdf', $pelunasanPayment->proof_file);
        Storage::disk('public')->assertExists($pelunasanPayment->proof_file);
    }

    // ---------------------------------------------------------------------
    // Admin payment recording: transfer with proof, cash without proof
    // ---------------------------------------------------------------------

    public function test_admin_can_record_cash_payment_without_proof(): void
    {
        $admin = $this->makeUser('admin');
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $invoice = $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($admin)->post(route('admin.registrations.payments.store', $registration), [
            'type' => Payment::TYPE_DP,
            'payment_method' => 'cash',
            'amount' => 9000000,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame('cash', $payment->payment_method);
        $this->assertNull($payment->proof_file);
        $this->assertSame(Payment::STATUS_DISETUJUI, $payment->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertEquals(9000000, (float) $invoice->fresh()->total_paid);
    }

    public function test_admin_can_record_transfer_payment_with_proof(): void
    {
        $admin = $this->makeUser('admin');
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $invoice = $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($admin)->post(route('admin.registrations.payments.store', $registration), [
            'type' => Payment::TYPE_DP,
            'payment_method' => 'transfer',
            'amount' => 9000000,
            'proof_file' => $this->image('bukti-admin.jpg'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();
        $this->assertSame('transfer', $payment->payment_method);
        $this->assertSame(Payment::STATUS_DISETUJUI, $payment->status);
        $this->assertNotNull($payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);
        $this->assertEquals(9000000, (float) $invoice->fresh()->total_paid);
    }

    public function test_admin_transfer_payment_without_proof_is_rejected(): void
    {
        $admin = $this->makeUser('admin');
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP);
        $this->makeMember($registration);
        $this->makeInvoice($registration, 30000000, 0);

        $response = $this->actingAs($admin)->post(route('admin.registrations.payments.store', $registration), [
            'type' => Payment::TYPE_DP,
            'payment_method' => 'transfer',
            'amount' => 9000000,
        ]);

        $response->assertSessionHasErrors('proof_file');
        $this->assertSame(0, Payment::count());
    }

    // ---------------------------------------------------------------------
    // Jamaah / Agen document uploads
    // ---------------------------------------------------------------------

    public function test_jamaah_uploads_ktp_document_as_pending_verification(): void
    {
        $jamaah = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($jamaah, Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN);
        $member = $this->makeMember($registration, ['has_ktp' => true]);
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();

        $response = $this->actingAs($jamaah)->post(
            route('members.documents.upload', [$member, $ktpType]),
            ['file' => $this->image('ktp-jamaah.jpg')]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $document = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $ktpType->id)
            ->firstOrFail();
        $this->assertSame(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $document->status);
        $this->assertNull($document->verified_by);
        Storage::disk('public')->assertExists($document->file_path);

        $this->assertSame($document->file_path, $member->fresh()->ktp_file);
        $this->assertDatabaseHas('document_verification_histories', [
            'registration_member_id' => $member->id,
            'action_by' => $jamaah->id,
        ]);
    }

    public function test_agen_uploads_document_as_pending_verification(): void
    {
        $agen = $this->makeUser('agen');
        $registration = $this->makeRegistration($this->makeUser('jamaah'), Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN, [
            'agent_id' => $agen->id,
            'created_by' => $agen->id,
            'registration_source' => 'agen',
        ]);
        $member = $this->makeMember($registration);
        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->firstOrFail();

        $response = $this->actingAs($agen)->post(
            route('members.documents.upload', [$member, $kkType]),
            ['file' => $this->image('kk-agen.jpg')]
        );

        $response->assertRedirect();
        $document = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $kkType->id)
            ->firstOrFail();
        $this->assertSame(JamaahDocument::STATUS_MENUNGGU_VERIFIKASI, $document->status);
        Storage::disk('public')->assertExists($document->file_path);
        $this->assertSame($document->file_path, $member->fresh()->kk_file);
    }

    public function test_jamaah_cannot_upload_document_for_another_member(): void
    {
        $owner = $this->makeUser('jamaah');
        $intruder = $this->makeUser('jamaah');
        $registration = $this->makeRegistration($owner, Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN);
        $member = $this->makeMember($registration);
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();

        $response = $this->actingAs($intruder)->post(
            route('members.documents.upload', [$member, $ktpType]),
            ['file' => $this->image('ktp-palsu.jpg')]
        );

        $response->assertForbidden();
        $this->assertSame(0, JamaahDocument::count());
    }

    // ---------------------------------------------------------------------
    // Admin departure document upload and replacement
    // ---------------------------------------------------------------------

    public function test_admin_departure_document_upload_is_auto_verified(): void
    {
        $admin = $this->makeUser('admin');
        $registration = $this->makeRegistration($this->makeUser('jamaah'), Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN);
        $member = $this->makeMember($registration);
        $visaType = DocumentType::where('code', DocumentType::CODE_VISA)->firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('members.documents.upload', [$member, $visaType]),
            ['file' => UploadedFile::fake()->create('visa.pdf', 120, 'application/pdf')]
        );

        $response->assertRedirect();
        $document = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $visaType->id)
            ->firstOrFail();
        $this->assertSame(JamaahDocument::STATUS_VALID, $document->status);
        $this->assertSame($admin->id, $document->verified_by);
        $this->assertNotNull($document->verified_at);
        Storage::disk('public')->assertExists($document->file_path);
        $this->assertStringEndsWith('.pdf', $document->file_path);
    }

    public function test_admin_replaces_member_document_and_marks_it_verified(): void
    {
        $admin = $this->makeUser('admin');
        $registration = $this->makeRegistration($this->makeUser('jamaah'), Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN);
        $member = $this->makeMember($registration, ['ktp_file' => 'documents/ktp/lama.jpg']);
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();

        $response = $this->actingAs($admin)->post(
            route('admin.members.documents.update', $member),
            [
                'document_type' => 'ktp_file',
                'file' => $this->image('ktp-baru.jpg'),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $member->refresh();
        $this->assertNotSame('documents/ktp/lama.jpg', $member->ktp_file);
        $this->assertSame(RegistrationMember::DOC_STATUS_DISETUJUI, $member->document_status);
        $this->assertSame($admin->id, $member->verified_by);
        Storage::disk('public')->assertExists($member->ktp_file);

        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'status' => JamaahDocument::STATUS_VALID,
            'verified_by' => $admin->id,
        ]);
    }

    // ---------------------------------------------------------------------
    // Admin manual registration with documents
    // ---------------------------------------------------------------------

    public function test_admin_manual_registration_with_documents_stores_files_and_valid_documents(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage();
        $ktpType = DocumentType::where('code', DocumentType::CODE_KTP)->firstOrFail();
        $kkType = DocumentType::where('code', DocumentType::CODE_KK)->firstOrFail();

        $payload = [
            'package_id' => $package->id,
            'registration_source' => 'walk_in',
            'penanggung_jawab' => [
                'email' => 'jamaah.manual.upload@example.test',
                'phone' => '081234567890',
            ],
            'members' => [[
                'name' => 'Jamaah Manual Unggah',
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
            ]],
        ];

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $registration = Registration::where('created_by', $admin->id)->latest('id')->firstOrFail();
        $member = RegistrationMember::where('registration_id', $registration->id)->firstOrFail();

        $this->assertSame('walk_in', $registration->getRawOriginal('registration_source'));
        $this->assertSame(RegistrationMember::DOC_STATUS_DISETUJUI, $member->document_status);
        $this->assertSame($admin->id, $member->verified_by);
        $this->assertNotNull($member->ktp_file);
        $this->assertNotNull($member->kk_file);
        Storage::disk('public')->assertExists($member->ktp_file);
        Storage::disk('public')->assertExists($member->kk_file);

        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $ktpType->id,
            'status' => JamaahDocument::STATUS_VALID,
            'verified_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('jamaah_documents', [
            'registration_member_id' => $member->id,
            'document_type_id' => $kkType->id,
            'status' => JamaahDocument::STATUS_VALID,
        ]);
        $this->assertNotNull($registration->invoice);
    }

    public function test_admin_manual_registration_rejects_invalid_document_type(): void
    {
        $admin = $this->makeUser('admin');
        $package = $this->makePackage();

        $payload = [
            'package_id' => $package->id,
            'registration_source' => 'walk_in',
            'members' => [[
                'name' => 'Jamaah Manual Gagal',
                'nik' => $this->nextNik(),
                'no_kk' => $this->nextNik(),
                'birth_date' => '1990-05-05',
                'relationship' => 'diri_sendiri',
                'has_ktp' => '1',
                'ktp_file' => UploadedFile::fake()->create('ktp.txt', 4, 'text/plain'),
                'kk_file' => $this->image('manual-kk.jpg'),
            ]],
        ];

        $response = $this->actingAs($admin)->post(route('admin.manual-registration.store'), $payload);

        $response->assertSessionHasErrors('members.0.ktp_file');
        $this->assertSame(0, Registration::count());
    }
}
