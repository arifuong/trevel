<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use Illuminate\Support\Facades\Log;

class BookingStatusService
{
    protected DocumentRequirementService $docRequirementService;

    public function __construct(DocumentRequirementService $docRequirementService)
    {
        $this->docRequirementService = $docRequirementService;
    }

    /**
     * Evaluasi dan sinkronisasi status booking/pendaftaran.
     *
     * Rules:
     * 1. Jika pendaftaran dibatalkan/selesai, jangan ubah status.
     * 1a. Jika pendaftaran sudah 'berangkat', status tidak pernah diturunkan otomatis.
     *     Dokumen yang belum lengkap tetap tampil sebagai belum lengkap.
     * 2. TAHAP 1 (Verifikasi Dokumen Awal):
     *    - Booking baru bisa melewati Tahap 1 (menuju Menunggu Pembayaran DP)
     *      jika isStageOneComplete() TRUE untuk SETIAP jamaah aktif.
     * 3. TAHAP 7 (Kelengkapan Dokumen Keberangkatan):
     *    - Jika seluruh pembayaran lunas (remaining_balance <= 0) dan seluruh payment terverifikasi:
     *      * Cek apakah seluruh dokumen Kelompok B (tahap_7) sudah valid untuk setiap anggota:
     *        - Jika YA -> status berpindah ke 'berangkat' (Siap Berangkat)
     *        - Jika BELUM -> status berpindah ke 'menunggu_kelengkapan_keberangkatan'
     */
    public function evaluateStatus(Registration $registration): string
    {
        if (in_array($registration->status, [Registration::STATUS_DIBATALKAN, Registration::STATUS_SELESAI])) {
            return $registration->status;
        }

        // Status BERANGKAT bersifat final pada alur otomatis.
        // Dokumen keberangkatan yang belum lengkap hanya ditampilkan sebagai belum lengkap
        // (lihat getDepartureDocumentsSummary), tanpa menurunkan status pendaftaran.
        // Pembacaan status terbaru dari database mencegah model yang sudah usang
        // menurunkan status yang baru saja menjadi BERANGKAT (race condition).
        if ($registration->exists) {
            $currentStatus = Registration::whereKey($registration->getKey())->value('status');
            if ($currentStatus === Registration::STATUS_BERANGKAT) {
                $registration->setAttribute('status', Registration::STATUS_BERANGKAT);

                return Registration::STATUS_BERANGKAT;
            }
        }

        if ($registration->status === Registration::STATUS_BERANGKAT) {
            return Registration::STATUS_BERANGKAT;
        }

        // ══════════════════════════════════════════════════════════════════════
        // TAHAP 1: Evaluasi Dokumen Kelompok A (KK + KTP / Akta / Ijazah)
        // ══════════════════════════════════════════════════════════════════════
        if ($registration->status === Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN) {
            if ($this->hasCompletedRequiredInitialDocuments($registration)) {
                $registration->update([
                    'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                ]);
                Log::info("Booking {$registration->registration_number} status updated to MENUNGGU_PEMBAYARAN_DP (Tahap 1 Terlewati).");
                return Registration::STATUS_MENUNGGU_PEMBAYARAN_DP;
            }
            return Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN;
        }

        // ══════════════════════════════════════════════════════════════════════
        // TAHAP 7: Evaluasi Dokumen Kelompok B Setelah Pembayaran Lunas
        // ══════════════════════════════════════════════════════════════════════
        $invoice = $registration->invoice;
        $isFullyPaid = ($invoice && (float) $invoice->remaining_balance <= 0)
            || in_array($registration->status, [
                Registration::STATUS_LUNAS,
                Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                Registration::STATUS_BERANGKAT,
            ]);

        $hasPendingPayments = $registration->payments()
            ->where('status', Payment::STATUS_MENUNGGU_VERIFIKASI)
            ->exists();

        // Hanya jika sudah lunas dan tidak ada pembayaran pending
        if ($isFullyPaid && !$hasPendingPayments) {
            if ($this->hasCompletedRequiredDepartureDocuments($registration)) {
                if ($registration->status !== Registration::STATUS_BERANGKAT) {
                    $registration->update([
                        'status' => Registration::STATUS_BERANGKAT,
                    ]);
                    Log::info("Booking {$registration->registration_number} status updated to BERANGKAT (Siap Berangkat).");
                }
                return Registration::STATUS_BERANGKAT;
            }

            // Jika belum lengkap dokumen keberangkatannya
            if (in_array($registration->status, [
                Registration::STATUS_LUNAS,
                Registration::STATUS_CICILAN_PELUNASAN,
                Registration::STATUS_JAMAAH,
                Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                Registration::STATUS_BERANGKAT,
            ])) {
                if ($registration->status !== Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN) {
                    $registration->update([
                        'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                    ]);
                    Log::info("Booking {$registration->registration_number} status updated to MENUNGGU_KELENGKAPAN_KEBERANGKATAN.");
                }
                return Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN;
            }
        }

        return $registration->status;
    }

    /**
     * Cek apakah SELURUH dokumen Kelompok B (blocking_stage = tahap_7)
     * sudah berstatus VALID untuk SETIAP jamaah/anggota aktif dalam booking tersebut.
     *
     * Menggunakan DocumentRequirementService::isStageSevenComplete() yang
     * memperhitungkan: Paspor, Buku Nikah (jika pasangan), Visa, Vaksin, Foto Visa.
     */
    public function hasCompletedRequiredDepartureDocuments(Registration $registration): bool
    {
        $members = $registration->members;
        if ($members->isEmpty()) {
            return false;
        }

        foreach ($members as $member) {
            if (!$this->docRequirementService->isStageSevenComplete($member)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Cek apakah SELURUH dokumen Kelompok A (blocking_stage = tahap_1)
     * sudah berstatus VALID untuk SETIAP jamaah/anggota aktif dalam booking tersebut.
     *
     * Menggunakan DocumentRequirementService::isStageOneComplete() yang
     * memperhitungkan: KK + (KTP atau Akta/Ijazah berdasarkan has_ktp).
     */
    public function hasCompletedRequiredInitialDocuments(Registration $registration): bool
    {
        $members = $registration->members;
        if ($members->isEmpty()) {
            return false;
        }

        foreach ($members as $member) {
            if (!$this->docRequirementService->isStageOneComplete($member)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Ambil rincian status dokumen keberangkatan untuk suatu pendaftaran.
     * Mengembalikan array statistik dan daftar checklist per member.
     */
    public function getDepartureDocumentsSummary(Registration $registration): array
    {
        return $this->docRequirementService->getDocumentsSummary($registration);
    }
}
