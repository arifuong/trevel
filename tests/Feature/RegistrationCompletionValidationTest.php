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
use Tests\TestCase;

class RegistrationCompletionValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Package $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->package = Package::create([
            'name' => 'Paket Validasi Selesai ' . uniqid(),
            'price' => 35000000,
            'departure_date' => now()->subDays(5),
            'duration' => 12,
            'quota' => 40,
            'facilities' => 'Full Board',
            'status' => Package::STATUS_AKTIF,
        ]);
    }

    public function test_eligible_registration_can_be_marked_completed(): void
    {
        $registration = $this->makeRegistration();
        $this->makeEligible($registration);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.complete', $registration));

        $response->assertSessionHas('success');
        $this->assertSame(Registration::STATUS_SELESAI, $registration->fresh()->status);
    }

    public function test_unpaid_registration_is_rejected_with_detail(): void
    {
        $registration = $this->makeRegistration();
        $this->makeEligible($registration, fullyPaid: false);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.complete', $registration));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Sisa tagihan belum lunas', (string) session('error'));
        $this->assertSame(Registration::STATUS_BERANGKAT, $registration->fresh()->status);
    }

    public function test_incomplete_documents_are_rejected_with_member_name(): void
    {
        $registration = $this->makeRegistration();
        $member = $this->makeEligible($registration, includeDocuments: false);

        // Hanya dokumen tahap awal yang lengkap, dokumen keberangkatan sengaja kosong.
        foreach (['KK', 'KTP'] as $code) {
            $type = DocumentType::where('code', $code)->first();
            if ($type) {
                $this->makeDocument($member, $type);
            }
        }

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.complete', $registration));

        $response->assertSessionHas('error');
        $error = (string) session('error');
        $this->assertStringContainsString('Dokumen', $error);
        $this->assertStringContainsString($member->name, $error);
        $this->assertStringContainsString('belum diunggah', $error);
        $this->assertSame(Registration::STATUS_BERANGKAT, $registration->fresh()->status);
    }

    public function test_pending_payment_blocks_completion(): void
    {
        $registration = $this->makeRegistration();
        $this->makeEligible($registration);

        Payment::create([
            'registration_id' => $registration->id,
            'type' => Payment::TYPE_PELUNASAN,
            'payment_method' => 'transfer',
            'amount' => 1000000,
            'proof_file' => 'payments/pending.jpg',
            'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.complete', $registration));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('menunggu verifikasi', (string) session('error'));
        $this->assertSame(Registration::STATUS_BERANGKAT, $registration->fresh()->status);
    }

    public function test_bulk_action_completes_only_eligible_and_reports_skipped(): void
    {
        $eligible = $this->makeRegistration();
        $this->makeEligible($eligible);

        $unpaid = $this->makeRegistration();
        $this->makeEligible($unpaid, fullyPaid: false);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.departures.complete', $this->package));

        $response->assertSessionHas('warning');
        $warning = (string) session('warning');
        $this->assertStringContainsString('1 peserta', $warning);
        $this->assertStringContainsString($unpaid->registration_number, $warning);
        $this->assertStringContainsString('Sisa tagihan belum lunas', $warning);

        $this->assertSame(Registration::STATUS_SELESAI, $eligible->fresh()->status);
        $this->assertSame(Registration::STATUS_BERANGKAT, $unpaid->fresh()->status);
    }

    public function test_bulk_action_rejects_all_when_none_eligible(): void
    {
        $first = $this->makeRegistration();
        $this->makeEligible($first, fullyPaid: false);

        $second = $this->makeRegistration();
        $this->makeEligible($second, includeDocuments: false);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.departures.complete', $this->package));

        $response->assertSessionHas('error');
        $this->assertStringContainsString('Tidak ada peserta yang memenuhi syarat', (string) session('error'));

        $this->assertSame(Registration::STATUS_BERANGKAT, $first->fresh()->status);
        $this->assertSame(Registration::STATUS_BERANGKAT, $second->fresh()->status);
    }

    public function test_selesai_status_cannot_be_changed_again(): void
    {
        $registration = $this->makeRegistration(Registration::STATUS_SELESAI);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.registrations.complete', $registration));

        $response->assertSessionHas('warning');
        $this->assertSame(Registration::STATUS_SELESAI, $registration->fresh()->status);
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

    private function makeEligible(
        Registration $registration,
        bool $fullyPaid = true,
        bool $includeDocuments = true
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
            'name' => 'Jamaah Validasi ' . uniqid(),
            'nik' => '320101010190' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT),
            'no_kk' => '3201010101900000',
            'relationship' => 'diri_sendiri',
            'has_ktp' => true,
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        if ($includeDocuments) {
            foreach (DocumentType::all() as $type) {
                $this->makeDocument($member, $type);
            }
        }

        return $member;
    }

    private function makeDocument(RegistrationMember $member, DocumentType $type): void
    {
        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $type->id,
            'file_path' => 'documents/test_' . strtolower($type->code) . '.pdf',
            'status' => JamaahDocument::STATUS_VALID,
            'verified_at' => now(),
        ]);
    }
}
