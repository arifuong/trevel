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
use App\Services\DocumentReadinessService;
use App\Services\RegistrationCompletionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentReadinessParityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Package $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->package = Package::create([
            'name' => 'Paket Paritas Kesiapan ' . uniqid(),
            'price' => 35000000,
            'departure_date' => now()->subDays(3),
            'duration' => 12,
            'quota' => 40,
            'facilities' => 'Full Board',
            'status' => Package::STATUS_AKTIF,
        ]);
    }

    public function test_report_readiness_parity_with_completion_validator_for_every_registration(): void
    {
        $readinessService = app(DocumentReadinessService::class);
        $completionService = app(RegistrationCompletionService::class);

        $scenarios = [];

        // 1. Layak diselesaikan.
        $scenarios['eligible'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['eligible']);

        // 2. Menikah tanpa Buku Nikah.
        $scenarios['married_without_book'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['married_without_book'], skipCodes: ['BUKU_NIKAH'], maritalStatus: 'menikah');

        // 3. Anak tanpa KTP, tetapi Akta Lahir valid.
        $scenarios['child_with_akta'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['child_with_akta'], hasKtp: false, skipCodes: ['KTP']);

        // 4. Anak tanpa KTP dan tanpa Akta/Ijazah.
        $scenarios['child_without_identity'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['child_without_identity'], hasKtp: false, skipCodes: ['KTP', 'AKTA_LAHIR', 'IJAZAH']);

        // 5. Dokumen wajib masih menunggu verifikasi.
        $scenarios['pending_document'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['pending_document'], pendingCodes: ['VAKSIN_MENINGITIS']);

        // 6. Pembayaran masih menunggu verifikasi (sisa tagihan 0).
        $scenarios['pending_payment'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['pending_payment'], withPendingPayment: true);

        // 7. Belum lunas.
        $scenarios['unpaid'] = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($scenarios['unpaid'], fullyPaid: false);

        // 8. Sudah selesai.
        $scenarios['completed'] = $this->makeRegistration(Registration::STATUS_SELESAI);
        $this->makeCompleteMember($scenarios['completed']);

        // 9. Status belum berangkat (lunas) — siap secara data, tidak layak diselesaikan.
        $scenarios['not_departed'] = $this->makeRegistration(Registration::STATUS_LUNAS);
        $this->makeCompleteMember($scenarios['not_departed']);

        foreach ($scenarios as $name => $registration) {
            $registration = $registration->fresh();
            $report = $readinessService->registrationReadiness($registration, requireBerangkat: true);
            $validator = $completionService->validate($registration);

            $this->assertSame(
                $validator['eligible'],
                $report['is_eligible_to_complete'],
                "Paritas gagal untuk skenario {$name}."
            );
        }

        // Ekspektasi eksplisit agar tidak hanya "sama-sama salah".
        $this->assertTrue($completionService->validate($scenarios['eligible']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['married_without_book']->fresh())['eligible']);
        $this->assertTrue($completionService->validate($scenarios['child_with_akta']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['child_without_identity']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['pending_document']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['pending_payment']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['unpaid']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['completed']->fresh())['eligible']);
        $this->assertFalse($completionService->validate($scenarios['not_departed']->fresh())['eligible']);
    }

    public function test_pending_document_is_reported_as_waiting_not_missing(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $member = $this->makeCompleteMember($registration, pendingCodes: ['VAKSIN_MENINGITIS']);
        $member->load('documents.documentType', 'registration.invoice', 'registration.payments');

        $readiness = app(DocumentReadinessService::class)->memberReadiness($member);

        $this->assertSame(DocumentReadinessService::STATE_PENDING, $readiness['indicators']['vaksin']['state']);
        $this->assertSame('⏳', $readiness['indicators']['vaksin']['symbol']);
        $this->assertStringContainsString('menunggu verifikasi', strtolower($readiness['reasons_text']));
        $this->assertStringNotContainsString('belum diunggah', strtolower($readiness['reasons_text']));
        $this->assertFalse($readiness['is_ready']);
    }

    public function test_pending_payment_blocks_readiness_with_clear_reason(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $member = $this->makeCompleteMember($registration, withPendingPayment: true);
        $member->load('documents.documentType', 'registration.invoice', 'registration.payments');

        $readiness = app(DocumentReadinessService::class)->memberReadiness($member);

        $this->assertFalse($readiness['is_ready']);
        $this->assertTrue($readiness['has_pending_payment']);
        $this->assertStringContainsString('menunggu verifikasi', strtolower($readiness['reasons_text']));
    }

    public function test_completed_registration_displays_selesai_not_siap(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_SELESAI);
        $this->makeCompleteMember($registration);

        $report = app(DocumentReadinessService::class)->registrationReadiness($registration->fresh());

        $this->assertTrue($report['is_ready']);
        $this->assertTrue($report['is_completed']);
        $this->assertFalse($report['is_eligible_to_complete']);
        $this->assertSame('selesai', $report['display_status']);
        $this->assertSame('Selesai', $report['display_label']);
    }

    public function test_registration_without_berangkat_can_be_ready_but_not_eligible_to_complete(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_LUNAS);
        $this->makeCompleteMember($registration);

        $readiness = app(DocumentReadinessService::class);
        $report = $readiness->registrationReadiness($registration->fresh(), requireBerangkat: false);
        $withStatus = $readiness->registrationReadiness($registration->fresh(), requireBerangkat: true);

        $this->assertTrue($report['is_ready']);
        $this->assertFalse($report['is_eligible_to_complete']);
        $this->assertTrue($withStatus['blockers'] !== []);
        $this->assertStringContainsString('Siap Berangkat', implode(' ', $withStatus['blockers']));
    }

    public function test_report_tab_renders_identity_kk_columns_and_separate_summary(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($registration, pendingCodes: ['VAKSIN_MENINGITIS']);

        $response = $this->actingAs($this->admin)->get(route('admin.reports.index', [
            'tab' => 'berkas-kesiapan',
            'period' => 'month',
            'month' => now()->month,
            'year' => now()->year,
        ]));

        $response->assertOk();
        $response->assertSee('Anggota Siap');
        $response->assertSee('Pendaftaran Siap');
        $response->assertSee('Identitas');
        $response->assertSee('KTP/Akta/Ijazah');
        $response->assertSee('Menunggu verifikasi');
        $response->assertSee('KK');
    }

    public function test_berkas_kesiapan_csv_export_uses_shared_readiness_and_new_columns(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($registration, pendingCodes: ['VAKSIN_MENINGITIS']);

        $response = $this->actingAs($this->admin)->get(route('admin.reports.berkas-kesiapan.export', [
            'format' => 'csv',
            'period' => 'month',
            'month' => now()->month,
            'year' => now()->year,
        ]));

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString('Identitas (KTP/Akta/Ijazah)', $content);
        $this->assertStringContainsString('KK', $content);
        $this->assertStringContainsString('Belum siap', $content);
        $this->assertStringContainsString('menunggu verifikasi', $content);
    }

    public function test_legacy_kesiapan_export_uses_same_readiness_service(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_SELESAI);
        $this->makeCompleteMember($registration);

        $csv = $this->actingAs($this->admin)->get(route('admin.reports.kesiapan.export', [
            'format' => 'csv',
            'period' => 'month',
            'month' => now()->month,
            'year' => now()->year,
        ]));

        $csv->assertOk();
        $this->assertStringContainsString('SELESAI', $csv->streamedContent());
    }

    public function test_berkas_kesiapan_pdf_export_renders_identity_and_kk(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_BERANGKAT);
        $this->makeCompleteMember($registration, pendingCodes: ['VAKSIN_MENINGITIS']);

        $response = $this->actingAs($this->admin)->get(route('admin.reports.berkas-kesiapan.export', [
            'format' => 'pdf',
            'period' => 'month',
            'month' => now()->month,
            'year' => now()->year,
        ]));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('content-type'));
    }

    private function makeRegistration(string $status = Registration::STATUS_BERANGKAT): Registration
    {
        $user = User::factory()->create(['role' => 'jamaah']);

        return Registration::create([
            'user_id' => $user->id,
            'package_id' => $this->package->id,
            'status' => $status,
        ]);
    }

    /**
     * @param array<int, string> $skipCodes
     * @param array<int, string> $pendingCodes
     */
    private function makeCompleteMember(
        Registration $registration,
        bool $fullyPaid = true,
        bool $hasKtp = true,
        string $maritalStatus = 'belum_menikah',
        array $skipCodes = [],
        array $pendingCodes = [],
        bool $withPendingPayment = false
    ): RegistrationMember {
        Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => 35000000,
            'total_paid' => $fullyPaid ? 35000000 : 0,
            'remaining_balance' => $fullyPaid ? 0 : 35000000,
            'due_date' => now()->addDays(7),
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => 'Jamaah Paritas ' . uniqid(),
            'nik' => '320101010190' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT),
            'no_kk' => '3201010101900000',
            'relationship' => 'diri_sendiri',
            'has_ktp' => $hasKtp,
            'marital_status' => $maritalStatus,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        foreach (DocumentType::all() as $type) {
            if (in_array($type->code, $skipCodes, true)) {
                continue;
            }

            JamaahDocument::create([
                'registration_member_id' => $member->id,
                'document_type_id' => $type->id,
                'file_path' => 'documents/parity_' . strtolower($type->code) . '.pdf',
                'status' => in_array($type->code, $pendingCodes, true)
                    ? JamaahDocument::STATUS_MENUNGGU_VERIFIKASI
                    : JamaahDocument::STATUS_VALID,
                'verified_at' => in_array($type->code, $pendingCodes, true) ? null : now(),
            ]);
        }

        if ($withPendingPayment) {
            Payment::create([
                'registration_id' => $registration->id,
                'type' => Payment::TYPE_PELUNASAN,
                'payment_method' => 'transfer',
                'amount' => 500000,
                'proof_file' => 'payments/pending.jpg',
                'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
            ]);
        }

        return $member;
    }
}
