<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\JamaahDocument;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DocumentUploadController extends Controller
{
    /**
     * Unggah berkas dokumen (Kelompok A maupun Kelompok B) untuk Jamaah maupun Agen.
     * Otorisasi divalidasi melalui RegistrationPolicy::uploadDocument().
     */
    public function upload(
        Request $request,
        RegistrationMember $member,
        DocumentType $documentType,
        BookingStatusService $bookingStatusService,
        ImageUploadService $imageUploadService,
        DocumentRequirementService $documentRequirementService
    ) {
        $registration = $member->registration;
        $user = $request->user();

        // 1. Validasi Otorisasi via Policy
        $this->authorize('uploadDocument', $registration);

        // 2. Guard Status Pendaftaran (fast path; dicek ulang di dalam lock)
        if (in_array($registration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
            return back()->with('error', 'Pendaftaran telah berstatus ' . $registration->status_label . ' dan berkas tidak dapat diubah lagi.');
        }

        $isAdmin = $user->isAdmin();

        // 3. Validasi File (sebelum transaksi, tidak menyentuh database)
        $isPhoto = in_array($documentType->code, [DocumentType::CODE_PAS_FOTO, 'FOTO_VISA', 'PAS_FOTO']);
        $allowsPdf = str_contains($documentType->allowed_mimes ?? '', 'pdf');
        $mimesRule = $isPhoto ? 'mimes:jpg,jpeg,png,webp' : ($allowsPdf ? 'mimes:jpg,jpeg,png,webp,pdf' : 'mimes:jpg,jpeg,png,webp');

        $request->validate([
            'file' => ['required', 'file', $mimesRule, 'max:10240'],
        ], [
            'file.required' => "File berkas {$documentType->name} wajib dipilih.",
            'file.mimes' => $isPhoto
                ? "Format file {$documentType->name} harus berformat JPG, JPEG, PNG, atau WEBP."
                : ($allowsPdf ? 'Format file harus JPG, JPEG, PNG, WEBP, atau PDF.' : 'Format file harus JPG, JPEG, PNG, atau WEBP.'),
            'file.max' => 'Ukuran file dokumen maksimal 10 MB.',
        ]);

        $file = $request->file('file');
        $directory = 'documents/' . strtolower($documentType->code);

        $uploadedPath = null;
        $oldPath = null;

        DB::beginTransaction();
        try {
            // Urutan lock konsisten: registrasi -> anggota -> dokumen.
            $lockedRegistration = Registration::whereKey($registration->getKey())->lockForUpdate()->first();
            if (!$lockedRegistration) {
                DB::rollBack();
                abort(404, 'Pendaftaran tidak ditemukan.');
            }

            // Cek ulang status otoritatif setelah lock.
            if (in_array($lockedRegistration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
                DB::rollBack();
                return back()->with('error', 'Pendaftaran telah berstatus ' . $lockedRegistration->status_label . ' dan berkas tidak dapat diubah lagi.');
            }

            $lockedMember = RegistrationMember::whereKey($member->getKey())->lockForUpdate()->first();
            if (!$lockedMember || (int) $lockedMember->registration_id !== (int) $lockedRegistration->id) {
                DB::rollBack();
                abort(403, 'Akses tidak sah.');
            }

            // 4. Cek Dokumen Existing setelah lock
            $existingDoc = JamaahDocument::where('registration_member_id', $lockedMember->id)
                ->where('document_type_id', $documentType->id)
                ->lockForUpdate()
                ->first();

            if (!$isAdmin) {
                if ($existingDoc && $existingDoc->isValid()) {
                    DB::rollBack();
                    return back()->with('warning', "Dokumen {$documentType->name} untuk {$lockedMember->name} sudah diverifikasi dan valid, tidak perlu diunggah ulang.");
                }

                if ($existingDoc && $existingDoc->isPending()) {
                    DB::rollBack();
                    return back()->with('warning', "Dokumen {$documentType->name} untuk {$lockedMember->name} sedang dalam proses verifikasi oleh admin.");
                }
            }

            // 5. Guard Pilihan Dokumen Identitas (untuk non-admin)
            $isIdentityDoc = in_array($documentType->code, [
                DocumentType::CODE_KTP,
                DocumentType::CODE_AKTA_LAHIR,
                DocumentType::CODE_IJAZAH,
            ]);

            if ($isIdentityDoc && !$isAdmin) {
                $hasKtpSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->whereNotNull('file_path')->exists() || !empty($lockedMember->ktp_file);
                $hasAktaSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->whereNotNull('file_path')->exists() || !empty($lockedMember->birth_certificate_file);
                $hasIjazahSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->whereNotNull('file_path')->exists();

                if ($lockedMember->has_ktp && $hasKtpSubmitted && $documentType->code !== DocumentType::CODE_KTP) {
                    if (!($lockedMember->relationship === 'anak' && $documentType->code === DocumentType::CODE_AKTA_LAHIR)) {
                        DB::rollBack();
                        return back()->with('warning', 'Pilihan dokumen identitas jamaah ini sudah terkunci pada KTP.');
                    }
                }

                if (!$lockedMember->has_ktp) {
                    if ($documentType->code === DocumentType::CODE_KTP) {
                        DB::rollBack();
                        return back()->with('warning', 'Pilihan dokumen identitas jamaah ini telah ditetapkan tanpa KTP.');
                    }
                    if ($hasAktaSubmitted && $documentType->code === DocumentType::CODE_IJAZAH) {
                        DB::rollBack();
                        return back()->with('warning', 'Pilihan dokumen pengganti sudah terkunci pada Akta Kelahiran.');
                    }
                    if ($hasIjazahSubmitted && $documentType->code === DocumentType::CODE_AKTA_LAHIR) {
                        DB::rollBack();
                        return back()->with('warning', 'Pilihan dokumen pengganti sudah terkunci pada Ijazah.');
                    }
                }
            }

            // 6. Simpan file baru. File lama baru dihapus setelah commit berhasil.
            $oldPath = $existingDoc?->file_path;
            $extension = strtolower($file->getClientOriginalExtension());

            if ($extension === 'pdf') {
                $fileName = time() . '_' . \Illuminate\Support\Str::random(12) . '.' . $extension;
                $uploadedPath = $file->storeAs($directory, $fileName, 'public');
            } else {
                $uploadedPath = $imageUploadService->uploadDocument($file, $directory);
            }

            if (!$uploadedPath) {
                throw new \RuntimeException('Berkas gagal disimpan ke storage.');
            }

            $docStatus = $isAdmin ? JamaahDocument::STATUS_VALID : JamaahDocument::STATUS_MENUNGGU_VERIFIKASI;
            $verifiedBy = $isAdmin ? $user->id : null;
            $verifiedAt = $isAdmin ? now() : null;

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $lockedMember->id,
                    'document_type_id' => $documentType->id,
                ],
                [
                    'file_path' => $uploadedPath,
                    'status' => $docStatus,
                    'rejection_reason' => null,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAt,
                ]
            );

            // Audit history
            $actorLabel = $user->isAgen() ? "Agen {$user->name}" : ($isAdmin ? "Admin {$user->name}" : "Jamaah");
            DocumentVerificationHistory::create([
                'registration_member_id' => $lockedMember->id,
                'status' => $isAdmin ? RegistrationMember::DOC_STATUS_DISETUJUI : RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                'reason' => $isAdmin
                    ? "Admin {$user->name} mengunggah berkas: {$documentType->name} (terverifikasi otomatis)"
                    : (($existingDoc && $existingDoc->isRejected())
                        ? "{$actorLabel} mengunggah ulang berkas perbaikan: {$documentType->name}"
                        : "{$actorLabel} mengunggah berkas: {$documentType->name}"),
                'action_by' => $user->id,
                'created_at' => now(),
            ]);

            // Sinkronisasi status has_ktp
            if ($documentType->code === DocumentType::CODE_KTP) {
                $lockedMember->update(['has_ktp' => true]);
            } elseif (in_array($documentType->code, [DocumentType::CODE_AKTA_LAHIR, DocumentType::CODE_IJAZAH])) {
                $lockedMember->update(['has_ktp' => false]);
            }

            // Sinkronisasi kolom legacy registration_members
            $legacyField = match ($documentType->code) {
                DocumentType::CODE_KTP => 'ktp_file',
                DocumentType::CODE_KK => 'kk_file',
                DocumentType::CODE_PASPOR => 'passport_file',
                DocumentType::CODE_BUKU_NIKAH => 'marriage_book_file',
                DocumentType::CODE_AKTA_LAHIR => 'birth_certificate_file',
                default => null,
            };
            if ($legacyField) {
                $lockedMember->update([$legacyField => $uploadedPath]);
            }

            // Sinkronisasi dokumen Tahap 1
            if ($documentType->blocking_stage === DocumentType::BLOCKING_STAGE_TAHAP_1 || $documentType->phase === DocumentType::PHASE_AWAL) {
                $documentRequirementService->syncMemberStageOneStatus($lockedMember, $isAdmin ? $user->id : null);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            // Bersihkan file baru yang sudah terlanjur tersimpan.
            if ($uploadedPath) {
                $imageUploadService->deleteFile($uploadedPath);
            }

            return back()->with('error', 'Terjadi kesalahan saat mengunggah dokumen: ' . $e->getMessage());
        }

        // Hapus file lama hanya setelah transaksi sukses.
        if ($oldPath && $oldPath !== $uploadedPath) {
            $imageUploadService->deleteFile($oldPath);
        }

        // Evaluasi status memakai registration hasil lock.
        $bookingStatusService->evaluateStatus($lockedRegistration);

        $actionMessage = $isAdmin
            ? 'berhasil diunggah dan terverifikasi otomatis.'
            : ((($existingDoc && $existingDoc->isRejected()) ? 'berhasil diunggah ulang' : 'berhasil diunggah') . ' dan sedang menunggu verifikasi admin.');
        return back()->with('success', "Dokumen {$documentType->name} untuk {$lockedMember->name} {$actionMessage}");
    }

    /**
     * Update status kepemilikan KTP member secara dinamis (checkbox 'Saya belum memiliki KTP').
     */
    public function updateHasKtp(Request $request, RegistrationMember $member)
    {
        $registration = $member->registration;
        $this->authorize('uploadDocument', $registration);

        $hasKtpDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->whereNotNull('file_path')->exists() || !empty($member->ktp_file);
        $hasAktaDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->whereNotNull('file_path')->exists() || !empty($member->birth_certificate_file);
        $hasIjazahDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->whereNotNull('file_path')->exists();

        if ($hasKtpDoc || $hasAktaDoc || $hasIjazahDoc) {
            return response()->json([
                'success' => false,
                'message' => 'Status kepemilikan KTP tidak dapat diubah karena dokumen identitas sudah diajukan.',
                'has_ktp' => (bool) $member->has_ktp,
            ], 422);
        }

        $hasKtp = $request->boolean('has_ktp', true);
        $member->update(['has_ktp' => $hasKtp]);

        return response()->json([
            'success' => true,
            'message' => $hasKtp ? 'Status diatur: Wajib KTP.' : 'Status diatur: Menggunakan Akta/Ijazah.',
            'has_ktp' => $hasKtp,
        ]);
    }
}
