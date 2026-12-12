<?php

namespace App\Services;

use App\Models\DocumentType;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use Illuminate\Support\Collection;

/**
 * Sumber tunggal aturan kesiapan dokumen + pembayaran.
 *
 * Dipakai oleh:
 * - Laporan "Berkas & Kesiapan" (tab, CSV, PDF, termasuk exportKesiapan lama)
 * - Validasi penyelesaian pendaftaran (RegistrationCompletionService)
 *
 * Kesiapan TIDAK mensyaratkan status "berangkat". Syarat status hanya
 * diterapkan saat memeriksa kelayakan penyelesaian (requireBerangkat).
 */
class DocumentReadinessService
{
    public const STATE_VALID = 'valid';
    public const STATE_PENDING = 'pending';
    public const STATE_REJECTED = 'rejected';
    public const STATE_MISSING = 'missing';
    public const STATE_NOT_REQUIRED = 'not_required';

    public const TONE_SUCCESS = 'success';
    public const TONE_WARNING = 'warning';
    public const TONE_DANGER = 'danger';
    public const TONE_MUTED = 'muted';

    public function __construct(
        protected DocumentRequirementService $documentRequirementService
    ) {}

    /**
     * Kesiapan satu anggota (dokumen + pembayaran pendaftarannya).
     *
     * @return array<string, mixed>
     */
    public function memberReadiness(
        RegistrationMember $member,
        ?Registration $registration = null,
        bool $lock = false,
        bool $useLoadedRelations = true
    ): array {
        $registration ??= $member->registration;

        $document = $this->documentEvaluation($member, $lock, $useLoadedRelations, withStageFlags: false);
        $payment = $registration
            ? $this->paymentReadiness($registration, $lock, $useLoadedRelations)
            : [
                'is_paid' => false,
                'has_pending' => false,
                'remaining_balance' => null,
                'pending_count' => 0,
                'pending_total' => 0.0,
                'blockers' => ['Pendaftaran tidak ditemukan sehingga status pembayaran tidak dapat dipastikan.'],
            ];

        $reasons = array_merge($document['blockers'], $payment['blockers']);
        $isReady = $reasons === [];

        return [
            'documents' => $document['documents'],
            'indicators' => $document['indicators'],
            'document_blockers' => $document['blockers'],
            'payment_blockers' => $payment['blockers'],
            'reasons' => $reasons,
            'reasons_text' => implode(' ', $reasons),
            'is_doc_complete' => $document['blockers'] === [],
            'is_paid' => $payment['is_paid'],
            'has_pending_payment' => $payment['has_pending'],
            'remaining_balance' => $payment['remaining_balance'],
            'pending_payment_count' => $payment['pending_count'],
            'is_ready' => $isReady,
        ];
    }

    /**
     * Kesiapan tingkat pendaftaran (agregat seluruh anggota + pembayaran).
     *
     * @return array<string, mixed>
     */
    public function registrationReadiness(
        Registration $registration,
        bool $requireBerangkat = false,
        bool $lock = false,
        bool $useLoadedRelations = true
    ): array {
        $payment = $this->paymentReadiness($registration, $lock, $useLoadedRelations);
        $members = $this->resolveMembers($registration, $lock, $useLoadedRelations);

        $blockers = [];
        $memberBlockers = [];

        if ($requireBerangkat && $registration->status !== Registration::STATUS_BERANGKAT) {
            $blockers[] = 'Status pendaftaran harus "Siap Berangkat" (saat ini: '
                . ($registration->status_label ?? $registration->status) . ').';
        }

        foreach ($payment['blockers'] as $blocker) {
            $blockers[] = $blocker;
        }

        if ($members->isEmpty()) {
            $blockers[] = 'Pendaftaran belum memiliki data jamaah.';
        } else {
            foreach ($members as $member) {
                $document = $this->documentEvaluation($member, $lock, $useLoadedRelations, withStageFlags: false);
                foreach ($document['blockers'] as $blocker) {
                    $memberBlockers[] = $blocker;
                }
                if ($document['blockers'] !== []) {
                    $blockers[] = 'Dokumen ' . $member->name . ' belum lengkap/terverifikasi: '
                        . implode(', ', $document['blockers']) . '.';
                }
            }
        }

        $isReady = $payment['blockers'] === []
            && $members->isNotEmpty()
            && $memberBlockers === [];

        $isCompleted = $registration->status === Registration::STATUS_SELESAI;
        if ($isCompleted) {
            $displayStatus = 'selesai';
            $displayLabel = 'Selesai';
        } elseif ($isReady) {
            $displayStatus = 'siap';
            $displayLabel = 'Siap';
        } else {
            $displayStatus = 'belum_siap';
            $displayLabel = 'Belum siap';
        }

        $isEligibleToComplete = $isReady && $registration->status === Registration::STATUS_BERANGKAT;

        $memberReadyCount = 0;
        foreach ($members as $member) {
            $document = $this->documentEvaluation($member, $lock, $useLoadedRelations, withStageFlags: false);
            if ($document['blockers'] === []) {
                $memberReadyCount++;
            }
        }

        return [
            'status' => $registration->status,
            'status_label' => $registration->status_label ?? $registration->status,
            'is_completed' => $isCompleted,
            'is_ready' => $isReady,
            'is_eligible_to_complete' => $isEligibleToComplete,
            'display_status' => $displayStatus,
            'display_label' => $displayLabel,
            'blockers' => $blockers,
            'reasons' => $blockers,
            'reasons_text' => implode(' ', $blockers),
            'member_total' => $members->count(),
            'member_ready_count' => $memberReadyCount,
            'payment' => $payment,
        ];
    }

    /**
     * Evaluasi dokumen satu anggota (indikator tampilan + daftar kekurangan).
     *
     * @return array<string, mixed>
     */
    public function documentEvaluation(
        RegistrationMember $member,
        bool $lock = false,
        bool $useLoadedRelations = true,
        bool $withStageFlags = true
    ): array {
        $memberDocs = $this->resolveMemberDocuments($member, $lock, $useLoadedRelations);
        $allDocs = $this->documentRequirementService
            ->getAllRequiredDocuments($member, null, $memberDocs)
            ->keyBy(fn (array $item) => $item['doc_type']->code);

        $documents = [];
        foreach ($allDocs as $code => $item) {
            $documents[$code] = [
                'code' => $code,
                'name' => $item['doc_type']->name ?? $code,
                'state' => $this->normalizeDocumentState($item['status']),
                'is_required' => (bool) $item['is_required'],
            ];
        }

        $missing = $this->documentRequirementService
            ->missingRequiredDocuments($member, null, $memberDocs);

        $hasRejectedRequired = $allDocs->contains(
            fn (array $item) => $item['is_required'] && $item['status'] === 'ditolak'
        );

        $overallStatus = $hasRejectedRequired
            ? 'Ditolak'
            : ($missing->isEmpty() ? 'Lengkap' : 'Belum Lengkap');

        $indicators = $this->buildDisplayIndicators($member, $documents);

        return [
            ...$indicators,
            'indicators' => $indicators,
            'documents' => $documents,
            'blockers' => $missing->pluck('label')->values()->all(),
            'overall_status' => $overallStatus,
            'is_stage_one_complete' => $withStageFlags
                ? $this->documentRequirementService->isStageOneComplete($member, !$lock && $useLoadedRelations)
                : null,
            'is_stage_seven_complete' => $withStageFlags
                ? $this->documentRequirementService->isStageSevenComplete($member, !$lock && $useLoadedRelations)
                : null,
        ];
    }

    /**
     * Indikator simbol untuk satu state dokumen.
     *
     * @return array{state:string,symbol:string,label:string,tone:string}
     */
    public function indicator(string $state): array
    {
        return match ($state) {
            self::STATE_VALID => [
                'state' => self::STATE_VALID,
                'symbol' => '✓',
                'label' => 'Valid',
                'tone' => self::TONE_SUCCESS,
                'class' => 'text-emerald-700 font-bold',
                'badge_class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            ],
            self::STATE_PENDING => [
                'state' => self::STATE_PENDING,
                'symbol' => '⏳',
                'label' => 'Menunggu verifikasi',
                'tone' => self::TONE_WARNING,
                'class' => 'text-amber-600 font-bold',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
            ],
            self::STATE_REJECTED => [
                'state' => self::STATE_REJECTED,
                'symbol' => '✕',
                'label' => 'Ditolak',
                'tone' => self::TONE_DANGER,
                'class' => 'text-rose-600 font-bold',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
            ],
            self::STATE_NOT_REQUIRED => [
                'state' => self::STATE_NOT_REQUIRED,
                'symbol' => 'N/A',
                'label' => 'Tidak wajib',
                'tone' => self::TONE_MUTED,
                'class' => 'text-gray-400',
                'badge_class' => 'bg-gray-100 text-gray-500',
            ],
            default => [
                'state' => self::STATE_MISSING,
                'symbol' => '—',
                'label' => 'Belum diunggah',
                'tone' => self::TONE_MUTED,
                'class' => 'text-slate-500 font-bold',
                'badge_class' => 'bg-slate-50 text-slate-600 border-slate-200',
            ],
        };
    }

    private function normalizeDocumentState(string $status): string
    {
        return match ($status) {
            'valid' => self::STATE_VALID,
            'menunggu_verifikasi' => self::STATE_PENDING,
            'ditolak' => self::STATE_REJECTED,
            default => self::STATE_MISSING,
        };
    }

    /**
     * @param array<string, array{state:string}> $documents
     * @return array<string, array{state:string,symbol:string,label:string,tone:string}>
     */
    private function buildDisplayIndicators(RegistrationMember $member, array $documents): array
    {
        $stateOf = fn (string $code) => $documents[$code]['state'] ?? self::STATE_NOT_REQUIRED;

        return [
            'identity' => $this->indicator($this->identityState($member, $documents)),
            'kk' => $this->indicator($stateOf(DocumentType::CODE_KK)),
            'passport' => $this->indicator($stateOf(DocumentType::CODE_PASPOR)),
            'foto' => $this->indicator($stateOf(DocumentType::CODE_PAS_FOTO)),
            'marriage_book' => $this->indicator(
                $member->isMarried() ? $stateOf(DocumentType::CODE_BUKU_NIKAH) : self::STATE_NOT_REQUIRED
            ),
            'visa' => $this->indicator($stateOf(DocumentType::CODE_VISA)),
            'vaksin' => $this->indicator($stateOf(DocumentType::CODE_VAKSIN_MENINGITIS)),
        ];
    }

    /**
     * @param array<string, array{state:string}> $documents
     */
    private function identityState(RegistrationMember $member, array $documents): string
    {
        if ((bool) $member->has_ktp) {
            return $documents[DocumentType::CODE_KTP]['state'] ?? self::STATE_MISSING;
        }

        $states = [
            $documents[DocumentType::CODE_AKTA_LAHIR]['state'] ?? self::STATE_MISSING,
            $documents[DocumentType::CODE_IJAZAH]['state'] ?? self::STATE_MISSING,
        ];

        if (in_array(self::STATE_VALID, $states, true)) {
            return self::STATE_VALID;
        }
        if (in_array(self::STATE_PENDING, $states, true)) {
            return self::STATE_PENDING;
        }
        if (in_array(self::STATE_REJECTED, $states, true)) {
            return self::STATE_REJECTED;
        }

        return self::STATE_MISSING;
    }

    /**
     * @return array{is_paid:bool,has_pending:bool,remaining_balance:?float,pending_count:int,pending_total:float,blockers:array<int,string>}
     */
    private function paymentReadiness(
        Registration $registration,
        bool $lock,
        bool $useLoadedRelations
    ): array {
        $invoice = $this->resolveInvoice($registration, $lock, $useLoadedRelations);
        $pending = $this->resolvePendingPayments($registration, $lock, $useLoadedRelations);

        $remaining = $invoice ? (float) $invoice->remaining_balance : null;
        $pendingTotal = (float) $pending->sum('amount');
        $blockers = [];

        if (!$invoice) {
            $blockers[] = 'Invoice belum tersedia sehingga sisa tagihan tidak dapat dipastikan.';
        } elseif ($remaining > 0) {
            $blockers[] = 'Sisa tagihan belum lunas: Rp '
                . number_format($remaining, 0, ',', '.') . '.';
        }

        if ($pending->isNotEmpty()) {
            $blockers[] = 'Masih ada ' . $pending->count()
                . ' pembayaran menunggu verifikasi (total Rp '
                . number_format($pendingTotal, 0, ',', '.') . ').';
        }

        return [
            'is_paid' => $invoice !== null && $remaining <= 0,
            'has_pending' => $pending->isNotEmpty(),
            'remaining_balance' => $remaining,
            'pending_count' => $pending->count(),
            'pending_total' => $pendingTotal,
            'blockers' => $blockers,
        ];
    }

    private function resolveInvoice(Registration $registration, bool $lock, bool $useLoadedRelations)
    {
        if ($lock) {
            return $registration->invoice()->lockForUpdate()->first();
        }

        if ($useLoadedRelations && $registration->relationLoaded('invoice')) {
            return $registration->invoice;
        }

        return $registration->invoice()->first();
    }

    private function resolvePendingPayments(
        Registration $registration,
        bool $lock,
        bool $useLoadedRelations
    ): Collection {
        if (!$lock && $useLoadedRelations && $registration->relationLoaded('payments')) {
            return $registration->payments
                ->where('status', Payment::STATUS_MENUNGGU_VERIFIKASI)
                ->values();
        }

        $query = $registration->payments()
            ->where('status', Payment::STATUS_MENUNGGU_VERIFIKASI);

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get();
    }

    private function resolveMembers(
        Registration $registration,
        bool $lock,
        bool $useLoadedRelations
    ): Collection {
        if (!$lock && $useLoadedRelations && $registration->relationLoaded('members')) {
            return $registration->members;
        }

        $query = $registration->members();
        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get();
    }

    private function resolveMemberDocuments(
        RegistrationMember $member,
        bool $lock,
        bool $useLoadedRelations
    ): Collection {
        if (!$lock && $useLoadedRelations && $member->relationLoaded('documents')) {
            return $member->documents;
        }

        $query = $member->documents()->with('documentType');
        if ($lock) {
            $query->lockForUpdate();
        }

        $documents = $query->get();

        // documentType dibutuhkan oleh getAllRequiredDocuments/missingRequiredDocuments.
        if ($documents->isNotEmpty() && !$documents->first()->relationLoaded('documentType')) {
            $documents->load('documentType');
        }

        return $documents;
    }
}
