<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\JamaahDocument;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgenBookingController extends Controller
{
    public function index(Request $request)
    {
        $agenId = auth()->id();
        $currentTab = $request->query('tab', 'aktif');

        // Hitung statistik untuk badge & stat cards
        $baseQuery = Registration::where('agent_id', $agenId);
        $totalCount = (clone $baseQuery)->count();
        $activeCount = (clone $baseQuery)->where('status', '!=', Registration::STATUS_SELESAI)->count();
        $historyCount = (clone $baseQuery)->where('status', Registration::STATUS_SELESAI)->count();
        $pendingDocsCount = (clone $baseQuery)->whereIn('status', [
            Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN
        ])->count();
        $pendingPaymentCount = (clone $baseQuery)->whereIn('status', [
            Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            'dokumen_disetujui',
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            Registration::STATUS_CICILAN_PELUNASAN
        ])->count();
        $totalMembersCount = \App\Models\RegistrationMember::whereHas('registration', fn($q) => $q->where('agent_id', $agenId))->count();

        // Query utama sesuai tab
        $query = Registration::where('agent_id', $agenId)
            ->with(['user', 'package', 'packageVariant', 'members', 'invoice', 'payments']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('package', function ($qp) use ($search) {
                      $qp->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($currentTab === 'riwayat') {
            $query->where('status', Registration::STATUS_SELESAI);
        } else {
            $query->where('status', '!=', Registration::STATUS_SELESAI);
        }

        $registrations = $query->latest()->paginate(10)->withQueryString();

        return view('agen.bookings.index', compact(
            'registrations', 'currentTab', 'activeCount', 'historyCount', 'totalCount',
            'pendingDocsCount', 'pendingPaymentCount', 'totalMembersCount'
        ));
    }

    public function show(Registration $registration, BookingStatusService $bookingStatusService, DocumentRequirementService $documentRequirementService)
    {
        $this->authorize('view', $registration);

        $registration->load([
            'user',
            'creator',
            'agent',
            'package',
            'packageVariant',
            'members.documents.documentType',
            'members.cancellations',
            'invoice',
            'payments',
            'cancellations.member',
        ]);

        $bookingStatusService->evaluateStatus($registration);
        $documentsSummary = $documentRequirementService->getDocumentsSummary($registration);
        $totalMembers = $registration->members->count();

        return view('agen.bookings.show', compact('registration', 'documentsSummary', 'totalMembers'));
    }

    /**
     * Agen mengajukan permohonan pembatalan booking (seluruh booking maupun jamaah tertentu).
     * Otorisasi ketat: Agen hanya bisa mengajukan untuk booking miliknya sendiri (created_by == auth()->id()).
     * Status pembatalan awal adalah 'pending' (menunggu validasi Admin).
     */
    public function requestCancellation(Request $request, Registration $registration)
    {
        // 1. Validasi otorisasi kepemilikan booking
        $this->authorize('requestCancellation', $registration);
        if ((int) $registration->agent_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengajukan pembatalan pada booking ini.');
        }

        // 2. Booking yang sudah dibatalkan atau selesai tidak bisa dibatalkan lagi
        if (in_array($registration->status, [Registration::STATUS_DIBATALKAN, Registration::STATUS_SELESAI])) {
            return back()->with('error', 'Booking ini sudah ' . $registration->status_label . ' dan tidak dapat diajukan pembatalan.');
        }

        // 3. Validasi input form
        $request->validate([
            'cancellation_type' => ['required', 'in:full,partial'],
            'registration_member_id' => [
                'required_if:cancellation_type,partial',
                'nullable',
                'integer',
                'exists:registration_members,id',
            ],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'cancellation_type.required' => 'Pilih jenis pembatalan (seluruh booking atau jamaah tertentu).',
            'cancellation_type.in' => 'Jenis pembatalan tidak valid.',
            'registration_member_id.required_if' => 'Pilih anggota jamaah yang ingin dibatalkan.',
            'registration_member_id.exists' => 'Data anggota jamaah tidak ditemukan.',
            'reason.required' => 'Alasan pembatalan wajib diisi.',
            'reason.min' => 'Alasan pembatalan minimal 5 karakter.',
            'reason.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        $isPartial = $request->cancellation_type === 'partial';
        $memberId = $isPartial ? (int) $request->registration_member_id : null;

        // 4. Pastikan jika partial, member tersebut memang benar milik booking ini
        if ($isPartial) {
            $member = $registration->members()->where('id', $memberId)->first();
            if (!$member) {
                return back()->with('error', 'Anggota jamaah yang dipilih tidak terdaftar pada booking ini.');
            }

            // Cegah duplikasi: cek apakah jamaah ini sudah punya pengajuan pending
            if ($member->hasPendingCancellation()) {
                return back()->with('warning', 'Anggota jamaah ini sudah memiliki pengajuan pembatalan yang sedang menunggu verifikasi Admin.');
            }
        }

        // 5. Cegah duplikasi pengajuan seluruh booking
        if ($registration->hasPendingFullCancellation()) {
            return back()->with('warning', 'Booking ini sudah memiliki pengajuan pembatalan seluruhnya yang sedang menunggu verifikasi Admin.');
        }

        DB::beginTransaction();
        try {
            // Buat record pembatalan dengan status pending (nominal dihitung Admin saat approval)
            RegistrationCancellation::create([
                'registration_id' => $registration->id,
                'registration_member_id' => $memberId,
                'user_id' => auth()->id(),
                'reason' => trim($request->reason),
                'fee_amount' => 0,
                'fee_percentage' => 0,
                'refund_amount' => 0,
                'category' => null,
                'status' => RegistrationCancellation::STATUS_PENDING,
                'requested_at' => now(),
            ]);

            // Jika pembatalan seluruh booking, tandai cancellation_status registrasi
            if (!$isPartial) {
                $registration->update([
                    'cancellation_status' => RegistrationCancellation::STATUS_PENDING,
                ]);
            }

            DB::commit();

            $pesan = $isPartial
                ? "Pengajuan pembatalan jamaah telah berhasil dikirim dan sedang menunggu validasi Admin."
                : "Pengajuan pembatalan seluruh booking telah berhasil dikirim dan sedang menunggu validasi Admin.";

            return redirect()->route('agen.bookings.show', $registration)
                ->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat mengajukan pembatalan: ' . $e->getMessage());
        }
    }

    /**
     * Agen: Unggah / Unggah Ulang Dokumen Anggota Jamaah.
     * Guard backend: agen atribusi harus cocok; untuk booking manual, pembuat juga harus agen tersebut.
     * Mengubah status dokumen menjadi MENUNGGU_VERIFIKASI, mengosongkan rejection_reason lama.
     */
    public function uploadDocument(
        Request $request,
        RegistrationMember $member,
        DocumentType $documentType,
        BookingStatusService $bookingStatusService,
        ImageUploadService $imageUploadService,
        DocumentRequirementService $documentRequirementService
    ) {
        $registration = $member->registration;

        // 1. Validasi otorisasi kepemilikan booking
        $this->authorize('uploadDocument', $registration);
        if ((int) $registration->agent_id !== (int) auth()->id()
            || ($registration->created_by !== null && (int) $registration->created_by !== (int) auth()->id())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunggah dokumen pada booking ini.');
        }

        // 2. Guard status booking (fast path; dicek ulang di dalam lock)
        if (in_array($registration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
            return back()->with('error', 'Pendaftaran telah berstatus ' . $registration->status_label . ' dan dokumen tidak dapat diubah lagi.');
        }

        // 3. Aturan validasi file (sebelum transaksi, tidak menyentuh database)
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
        $user = auth()->user();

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

            if ((int) $lockedRegistration->agent_id !== (int) auth()->id()
                || ($lockedRegistration->created_by !== null && (int) $lockedRegistration->created_by !== (int) auth()->id())) {
                DB::rollBack();
                return back()->with('error', 'Anda tidak memiliki hak akses untuk mengunggah dokumen pada booking ini.');
            }

            // Cek ulang status otoritatif setelah lock.
            if (in_array($lockedRegistration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
                DB::rollBack();
                return back()->with('error', 'Pendaftaran telah berstatus ' . $lockedRegistration->status_label . ' dan dokumen tidak dapat diubah lagi.');
            }

            $lockedMember = RegistrationMember::whereKey($member->getKey())->lockForUpdate()->first();
            if (!$lockedMember || (int) $lockedMember->registration_id !== (int) $lockedRegistration->id) {
                DB::rollBack();
                abort(403, 'Akses tidak sah.');
            }

            // 4. Cek dokumen existing setelah lock
            $existingDoc = JamaahDocument::where('registration_member_id', $lockedMember->id)
                ->where('document_type_id', $documentType->id)
                ->lockForUpdate()
                ->first();

            if ($existingDoc && $existingDoc->isValid()) {
                DB::rollBack();
                return back()->with('warning', "Dokumen {$documentType->name} untuk {$lockedMember->name} sudah diverifikasi dan valid, tidak perlu diunggah ulang.");
            }

            if ($existingDoc && $existingDoc->isPending()) {
                DB::rollBack();
                return back()->with('warning', "Dokumen {$documentType->name} untuk {$lockedMember->name} sedang dalam proses verifikasi oleh admin.");
            }

            // 5. Guard penguncian pilihan dokumen identitas
            $isIdentityDoc = in_array($documentType->code, [
                DocumentType::CODE_KTP,
                DocumentType::CODE_AKTA_LAHIR,
                DocumentType::CODE_IJAZAH,
            ]);

            if ($isIdentityDoc) {
                $hasKtpSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->whereNotNull('file_path')->exists() || !empty($lockedMember->ktp_file);
                $hasAktaSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->whereNotNull('file_path')->exists() || !empty($lockedMember->birth_certificate_file);
                $hasIjazahSubmitted = $lockedMember->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->whereNotNull('file_path')->exists();

                if ($lockedMember->has_ktp && $hasKtpSubmitted && $documentType->code !== DocumentType::CODE_KTP) {
                    if (!(($lockedMember->relationship === 'anak' || $lockedMember->requiresAgeBasedBirthCertificate()) && $documentType->code === DocumentType::CODE_AKTA_LAHIR)) {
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

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $lockedMember->id,
                    'document_type_id' => $documentType->id,
                ],
                [
                    'file_path' => $uploadedPath,
                    'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                    'rejection_reason' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ]
            );

            // Audit history
            DocumentVerificationHistory::create([
                'registration_member_id' => $lockedMember->id,
                'status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                'reason' => ($existingDoc && $existingDoc->isRejected())
                    ? "Agen {$user->name} mengunggah ulang berkas perbaikan: {$documentType->name}"
                    : "Agen {$user->name} mengunggah berkas: {$documentType->name}",
                'action_by' => $user->id,
                'created_at' => now(),
            ]);

            // Sinkronisasi status has_ktp jika mengunggah dokumen identitas
            if ($documentType->code === DocumentType::CODE_KTP) {
                $lockedMember->update(['has_ktp' => true]);
            } elseif (in_array($documentType->code, [DocumentType::CODE_AKTA_LAHIR, DocumentType::CODE_IJAZAH])) {
                $lockedMember->update(['has_ktp' => false]);
            }

            // Sinkronisasi kolom legacy pada tabel registration_members untuk kompatibilitas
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

            // Jika mengunggah dokumen Tahap 1, sinkronkan status Tahap 1 anggota
            if ($documentType->blocking_stage === DocumentType::BLOCKING_STAGE_TAHAP_1 || $documentType->phase === DocumentType::PHASE_AWAL) {
                $documentRequirementService->syncMemberStageOneStatus($lockedMember);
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

        return back()->with('success', "Dokumen {$documentType->name} untuk {$lockedMember->name} berhasil diunggah ulang dan sedang menunggu verifikasi admin.");
    }

    /**
     * Update status kepemilikan KTP member oleh Agen.
     */
    public function updateHasKtp(Request $request, RegistrationMember $member)
    {
        $registration = $member->registration;
        $this->authorize('uploadDocument', $registration);
        if ((int) $registration->agent_id !== (int) auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah status dokumen anggota ini.');
        }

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
