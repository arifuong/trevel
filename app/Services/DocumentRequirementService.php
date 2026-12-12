<?php

namespace App\Services;

use App\Models\DocumentType;
use App\Models\JamaahDocument;
use App\Models\Registration;
use App\Models\RegistrationMember;
use Illuminate\Support\Collection;

class DocumentRequirementService
{
    /**
     * Cache tipe dokumen hanya untuk instance/service dalam satu request.
     * Tidak memakai cache global agar perubahan konfigurasi tetap terbaca
     * pada request berikutnya.
     */
    private ?Collection $cachedDocumentTypes = null;

    /**
     * Mengembalikan SELURUH dokumen yang relevan untuk jamaah ini
     * (KELOMPOK A + KELOMPOK B digabung), termasuk info grup "pilih salah satu"
     * untuk KTP/Akta/Ijazah, untuk ditampilkan SEMUA di halaman "Dokumen Saya"
     * milik jamaah SEJAK AWAL pendaftaran.
     *
     * Return format: Collection of arrays, masing-masing:
     * [
     *   'doc_type'       => DocumentType,
     *   'document'       => JamaahDocument|null,
     *   'status'         => string (valid|ditolak|menunggu_verifikasi|belum_unggah),
     *   'is_required'    => bool,
     *   'group'          => string|null ('identity' untuk KTP/Akta/Ijazah, null untuk lainnya),
     *   'blocking_stage' => string ('tahap_1' atau 'tahap_7'),
     *   'priority'       => int,
     * ]
     */
    public function getAllRequiredDocuments(
        RegistrationMember $member,
        ?Collection $documentTypes = null,
        ?Collection $memberDocs = null
    ): Collection {
        $allDocTypes = $documentTypes ?? $this->getDocumentTypes();
        $memberDocs ??= $this->getMemberDocuments($member);
        $hasKtp = (bool) $member->has_ktp;
        $isMarried = $member->isMarried();
        $requiresBirthCertificate = $member->requiresBirthCertificate();

        $result = collect();

        foreach ($allDocTypes as $docType) {
            // Tentukan apakah dokumen ini relevan untuk jamaah ini
            $relevance = $this->getDocumentRelevance($docType, $hasKtp, $isMarried, $requiresBirthCertificate);

            if (!$relevance['visible']) {
                continue;
            }

            // Dapatkan dokumen dari jamaah_documents atau sinkronkan dari legacy columns
            $doc = $this->getOrSyncMemberDocument($member, $docType, $memberDocs);

            $status = 'belum_unggah';
            if ($doc) {
                if ($doc->isValid()) {
                    $status = 'valid';
                } elseif ($doc->isRejected()) {
                    $status = 'ditolak';
                } else {
                    $status = 'menunggu_verifikasi';
                }
            }

            $result->push([
                'doc_type'       => $docType,
                'document'       => $doc,
                'status'         => $status,
                'is_required'    => $relevance['required'],
                'group'          => $relevance['group'],
                'blocking_stage' => $docType->blocking_stage,
                'priority'       => $relevance['priority'] ?? 0,
            ]);
        }

        return $result;
    }

    /**
     * Tipe dokumen diambil sekali per instance (per request).
     * Public agar view dapat memakai koleksi yang sama tanpa query ulang.
     */
    public function getDocumentTypes(): Collection
    {
        if ($this->cachedDocumentTypes === null) {
            $this->cachedDocumentTypes = DocumentType::orderBy('id')->get();
        }

        return $this->cachedDocumentTypes;
    }

    private function findDocumentType(string $code): ?DocumentType
    {
        return $this->getDocumentTypes()->firstWhere('code', $code);
    }

    /**
     * Gunakan koleksi dokumen yang sudah di-eager-load bila tersedia.
     * Untuk jalur simpan/verifikasi, pemanggil dapat memaksa query baru
     * dengan $useLoadedRelation = false agar tidak memakai relasi lama.
     */
    private function getMemberDocuments(RegistrationMember $member, bool $useLoadedRelation = true): Collection
    {
        if ($useLoadedRelation && $member->relationLoaded('documents')) {
            return $member->documents;
        }

        return $member->documents()->with('documentType')->get();
    }

    /**
     * Cek HANYA dokumen KELOMPOK A (blocking_stage = tahap_1):
     * KK + KTP-atau-Akta-atau-Ijazah sudah valid.
     */
    public function isStageOneComplete(RegistrationMember $member, bool $useLoadedRelation = true): bool
    {
        $hasKtp = (bool) $member->has_ktp;
        $requiresBirthCertificate = $member->requiresBirthCertificate();
        $memberDocs = $this->getMemberDocuments($member, $useLoadedRelation);

        // 1. Cek KK wajib valid
        $kkDocType = $this->findDocumentType(DocumentType::CODE_KK);
        if ($kkDocType) {
            $kkDoc = $this->getOrSyncMemberDocument($member, $kkDocType, $memberDocs);
            if (!$kkDoc || !$kkDoc->isValid()) {
                return false;
            }
        }

        // 2. Cek dokumen identitas: KTP jika has_ktp=true, ATAU Akta/Ijazah jika has_ktp=false
        if ($hasKtp) {
            // Wajib KTP valid
            $ktpDocType = $this->findDocumentType(DocumentType::CODE_KTP);
            if ($ktpDocType) {
                $ktpDoc = $this->getOrSyncMemberDocument($member, $ktpDocType, $memberDocs);
                if (!$ktpDoc || !$ktpDoc->isValid()) {
                    return false;
                }
            }
        } else {
            // Wajib salah satu: Akta Kelahiran (prioritas) ATAU Ijazah (cadangan)
            $aktaDocType = $this->findDocumentType(DocumentType::CODE_AKTA_LAHIR);
            $ijazahDocType = $this->findDocumentType(DocumentType::CODE_IJAZAH);

            $aktaValid = false;
            $ijazahValid = false;

            if ($aktaDocType) {
                $aktaDoc = $this->getOrSyncMemberDocument($member, $aktaDocType, $memberDocs);
                $aktaValid = $aktaDoc && $aktaDoc->isValid();
            }

            if ($ijazahDocType) {
                $ijazahDoc = $this->getOrSyncMemberDocument($member, $ijazahDocType, $memberDocs);
                $ijazahValid = $ijazahDoc && $ijazahDoc->isValid();
            }

            if (!$aktaValid && !$ijazahValid) {
                return false;
            }
        }

        if ($requiresBirthCertificate) {
            $aktaDocType = $this->findDocumentType(DocumentType::CODE_AKTA_LAHIR);
            if ($aktaDocType) {
                $aktaDoc = $this->getOrSyncMemberDocument($member, $aktaDocType, $memberDocs);
                if (!$aktaDoc || !$aktaDoc->isValid()) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Cek HANYA dokumen KELOMPOK B (blocking_stage = tahap_7):
     * Paspor, Buku Nikah (jika relevan), Visa, Vaksin, Foto Visa sudah valid.
     */
    public function isStageSevenComplete(RegistrationMember $member, bool $useLoadedRelation = true): bool
    {
        $isMarried = $member->isMarried();
        $memberDocs = $this->getMemberDocuments($member, $useLoadedRelation);

        // Daftar kode dokumen Kelompok B yang wajib
        $requiredCodes = [
            DocumentType::CODE_PASPOR,
            DocumentType::CODE_VISA,
            DocumentType::CODE_VAKSIN_MENINGITIS,
            DocumentType::CODE_PAS_FOTO,
        ];

        // Buku Nikah hanya wajib bagi jamaah yang berstatus menikah (marital_status = 'menikah')
        if ($isMarried) {
            $requiredCodes[] = DocumentType::CODE_BUKU_NIKAH;
        }

        $requiredDocTypes = $this->getDocumentTypes()->whereIn('code', $requiredCodes)->values();

        foreach ($requiredDocTypes as $docType) {
            $doc = $this->getOrSyncMemberDocument($member, $docType, $memberDocs);
            if (!$doc || !$doc->isValid()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Daftar dokumen wajib yang belum valid untuk satu anggota.
     *
     * Ini adalah sumber tunggal aturan kelengkapan dokumen (Kelompok A + B),
     * dipakai oleh laporan kesiapan maupun validasi penyelesaian. Aturan
     * "salah satu dari Akta/Ijazah" untuk jamaah tanpa KTP tetap dijaga.
     *
     * @return Collection<int, array{code:string,name:string,state:string,label:string}>
     */
    public function missingRequiredDocuments(
        RegistrationMember $member,
        ?Collection $documentTypes = null,
        ?Collection $memberDocs = null
    ): Collection {
        $allDocs = $this->getAllRequiredDocuments($member, $documentTypes, $memberDocs)
            ->keyBy(fn (array $item) => $item['doc_type']->code);

        $missing = collect();

        // Kelompok A — KK wajib.
        $this->appendMissingDocument($missing, $allDocs, DocumentType::CODE_KK);

        // Kelompok A — KTP, atau salah satu Akta/Ijazah bila belum punya KTP.
        $requiresBirthCertificate = $member->requiresBirthCertificate();
        if ((bool) $member->has_ktp) {
            $this->appendMissingDocument($missing, $allDocs, DocumentType::CODE_KTP);
        } elseif (!$requiresBirthCertificate) {
            $akta = $allDocs->get(DocumentType::CODE_AKTA_LAHIR);
            $ijazah = $allDocs->get(DocumentType::CODE_IJAZAH);
            $aktaValid = $akta && $akta['status'] === 'valid';
            $ijazahValid = $ijazah && $ijazah['status'] === 'valid';

            if (!$aktaValid && !$ijazahValid) {
                $missing->push([
                    'code' => 'IDENTITY',
                    'name' => 'Akta Kelahiran atau Ijazah',
                    'state' => $this->resolveIdentityState($akta, $ijazah),
                    'label' => 'Akta Kelahiran atau Ijazah (salah satu harus terverifikasi)',
                ]);
            }
        }

        if ($requiresBirthCertificate) {
            $this->appendMissingDocument($missing, $allDocs, DocumentType::CODE_AKTA_LAHIR);
        }

        // Kelompok B — dokumen keberangkatan.
        $requiredDepartureCodes = [
            DocumentType::CODE_PASPOR,
            DocumentType::CODE_VISA,
            DocumentType::CODE_VAKSIN_MENINGITIS,
            DocumentType::CODE_PAS_FOTO,
        ];
        if ($member->isMarried()) {
            $requiredDepartureCodes[] = DocumentType::CODE_BUKU_NIKAH;
        }

        foreach ($requiredDepartureCodes as $code) {
            $this->appendMissingDocument($missing, $allDocs, $code);
        }

        return $missing->values();
    }

    /**
     * Apakah seluruh dokumen wajib anggota sudah valid/terverifikasi.
     */
    public function isMemberReady(
        RegistrationMember $member,
        ?Collection $documentTypes = null,
        ?Collection $memberDocs = null
    ): bool {
        return $this->missingRequiredDocuments($member, $documentTypes, $memberDocs)->isEmpty();
    }

    private function appendMissingDocument(Collection $missing, Collection $allDocs, string $code): void
    {
        $item = $allDocs->get($code);

        // Tipe dokumen tidak dikonfigurasi pada sistem; jangan memblokir.
        if (!$item) {
            return;
        }

        if ($item['status'] === 'valid') {
            return;
        }

        $name = $item['doc_type']->name ?? $code;
        $state = match ($item['status']) {
            'menunggu_verifikasi' => 'pending',
            'ditolak' => 'rejected',
            default => 'missing',
        };
        $statusLabel = match ($state) {
            'pending' => 'menunggu verifikasi',
            'rejected' => 'ditolak',
            default => 'belum diunggah',
        };

        $missing->push([
            'code' => $code,
            'name' => $name,
            'state' => $state,
            'label' => $name . ' (' . $statusLabel . ')',
        ]);
    }

    private function resolveIdentityState(?array $akta, ?array $ijazah): string
    {
        $states = array_filter([
            $akta['status'] ?? null,
            $ijazah['status'] ?? null,
        ]);

        if (in_array('valid', $states, true)) {
            return 'valid';
        }
        if (in_array('menunggu_verifikasi', $states, true)) {
            return 'pending';
        }
        if (in_array('ditolak', $states, true)) {
            return 'rejected';
        }

        return 'missing';
    }

    /**
     * Mendapatkan ringkasan dokumen untuk satu registration (semua member).
     * Format mengembalikan statistik Kelompok A, Kelompok B, dan root-level
     * untuk kompatibilitas penuh dengan sistem Tahap 7 sebelumnya.
     */
    public function getDocumentsSummary(Registration $registration): array
    {
        $members = $registration->relationLoaded('members')
            ? $registration->members
            : $registration->members()->with(['documents.documentType'])->get();

        // Pastikan relasi dokumen ikut ter-eager-load bila member sudah dimuat
        // tetapi dokumennya belum (menghindari query per anggota).
        if ($members->isNotEmpty() && !$members->first()->relationLoaded('documents')) {
            $members->load('documents.documentType');
        }

        $documentTypes = $this->getDocumentTypes();

        $groupA = ['total_required' => 0, 'total_valid' => 0, 'total_pending' => 0, 'total_missing' => 0, 'total_rejected' => 0];
        $groupB = ['total_required' => 0, 'total_valid' => 0, 'total_pending' => 0, 'total_missing' => 0, 'total_rejected' => 0];

        $membersData = [];

        foreach ($members as $member) {
            $allDocs = $this->getAllRequiredDocuments($member, $documentTypes);

            $docsGroupA = $allDocs->where('blocking_stage', DocumentType::BLOCKING_STAGE_TAHAP_1)->values();
            $docsGroupB = $allDocs->where('blocking_stage', DocumentType::BLOCKING_STAGE_TAHAP_7)->values();

            // Hitung statistik per group
            foreach (['tahap_1' => &$groupA, 'tahap_7' => &$groupB] as $stage => &$stats) {
                $stageDocs = $stage === 'tahap_1' ? $docsGroupA : $docsGroupB;
                foreach ($stageDocs as $docItem) {
                    if ($docItem['is_required']) {
                        $stats['total_required']++;
                        match ($docItem['status']) {
                            'valid' => $stats['total_valid']++,
                            'ditolak' => $stats['total_rejected']++,
                            'menunggu_verifikasi' => $stats['total_pending']++,
                            default => $stats['total_missing']++,
                        };
                    }
                }
            }
            unset($stats);

            $membersData[] = [
                'member'               => $member,
                'docs'                 => $docsGroupB, // Kompatibilitas mundur dengan views lama
                'docs_a'               => $docsGroupA,
                'docs_b'               => $docsGroupB,
                'stage_one_complete'   => $this->isStageOneComplete($member),
                'stage_seven_complete' => $this->isStageSevenComplete($member),
            ];
        }

        $groupAWithValid = array_merge($groupA, [
            'is_all_valid' => $groupA['total_required'] > 0 && $groupA['total_valid'] === $groupA['total_required'],
        ]);

        $groupBWithValid = array_merge($groupB, [
            'is_all_valid' => $groupB['total_required'] > 0 && $groupB['total_valid'] === $groupB['total_required'],
        ]);

        $departureDocTypes = $documentTypes
            ->where('blocking_stage', DocumentType::BLOCKING_STAGE_TAHAP_7)
            ->values();

        return [
            // Backward compatibility root keys (Kelompok B / Keberangkatan)
            'departure_doc_types' => $departureDocTypes,
            'members_data'        => $membersData,
            'total_required'      => $groupB['total_required'],
            'total_valid'         => $groupB['total_valid'],
            'total_pending'       => $groupB['total_pending'],
            'total_missing'       => $groupB['total_missing'],
            'total_rejected'      => $groupB['total_rejected'],
            'is_all_valid'        => $groupBWithValid['is_all_valid'],
            'is_complete'         => $groupBWithValid['is_all_valid'],

            // Full groups
            'group_a'             => $groupAWithValid,
            'group_b'             => $groupBWithValid,
        ];
    }

    /**
     * Dapatkan dokumen jamaah dari relasi, atau sinkronkan dari kolom legacy registration_members
     * jika belum ada record di tabel jamaah_documents.
     */
    public function getOrSyncMemberDocument(RegistrationMember $member, DocumentType $docType, ?Collection $memberDocs = null): ?JamaahDocument
    {
        $doc = $memberDocs
            ? $memberDocs->first(fn($d) => $d->document_type_id === $docType->id)
            : $member->documents()->where('document_type_id', $docType->id)->first();

        if ($doc) {
            return $doc;
        }

        // Cek kolom legacy di registration_members
        $legacyFilePath = match ($docType->code) {
            DocumentType::CODE_KTP => $member->ktp_file,
            DocumentType::CODE_KK => $member->kk_file,
            DocumentType::CODE_PASPOR => $member->passport_file,
            DocumentType::CODE_BUKU_NIKAH => $member->marriage_book_file,
            DocumentType::CODE_AKTA_LAHIR => $member->birth_certificate_file,
            default => null,
        };

        if (!empty($legacyFilePath)) {
            $isThisDocRejected = false;
            $rejectionReason = null;

            if ($member->document_status === RegistrationMember::DOC_STATUS_DITOLAK) {
                $reasonLower = strtolower($member->rejection_reason ?? '');
                $docNameLower = strtolower($docType->name ?? '');
                $docCodeLower = strtolower($docType->code ?? '');

                if (str_contains($reasonLower, $docCodeLower) || str_contains($reasonLower, $docNameLower)) {
                    $isThisDocRejected = true;
                    $rejectionReason = $member->rejection_reason;
                }
            }

            $legacyStatus = match (true) {
                $member->document_status === RegistrationMember::DOC_STATUS_DISETUJUI => JamaahDocument::STATUS_VALID,
                $isThisDocRejected => JamaahDocument::STATUS_DITOLAK,
                default => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
            };

            $doc = JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $member->id,
                    'document_type_id'       => $docType->id,
                ],
                [
                    'file_path'        => $legacyFilePath,
                    'status'           => $legacyStatus,
                    'rejection_reason' => $rejectionReason,
                    'verified_by'      => $legacyStatus === JamaahDocument::STATUS_VALID ? $member->verified_by : null,
                    'verified_at'      => $legacyStatus === JamaahDocument::STATUS_VALID ? $member->verified_at : null,
                ]
            );

            if ($memberDocs) {
                $memberDocs->push($doc);
            }

            return $doc;
        }

        return null;
    }

    /**
     * Sinkronisasikan document_status dan rejection_reason pada RegistrationMember
     * berdasarkan status masing-masing dokumen Tahap 1 (Kelompok A) di tabel jamaah_documents.
     * Mengembalikan status akhir member (disetujui, ditolak, atau menunggu_verifikasi).
     */
    public function syncMemberStageOneStatus(RegistrationMember $member, ?int $adminId = null): string
    {
        $hasKtp = (bool) $member->has_ktp;
        $memberDocs = $member->documents()->with('documentType')->get();

        // 1. Ambil dokumen KK
        $kkType = $this->findDocumentType(DocumentType::CODE_KK);
        $kkDoc = $kkType ? $this->getOrSyncMemberDocument($member, $kkType, $memberDocs) : null;

        // 2. Ambil dokumen identitas (KTP jika has_ktp, atau Akta/Ijazah jika !has_ktp)
        $identityDoc = null;
        if ($hasKtp) {
            $ktpType = $this->findDocumentType(DocumentType::CODE_KTP);
            $identityDoc = $ktpType ? $this->getOrSyncMemberDocument($member, $ktpType, $memberDocs) : null;
        } else {
            $aktaType = $this->findDocumentType(DocumentType::CODE_AKTA_LAHIR);
            $ijazahType = $this->findDocumentType(DocumentType::CODE_IJAZAH);
            $aktaDoc = $aktaType ? $this->getOrSyncMemberDocument($member, $aktaType, $memberDocs) : null;
            $ijazahDoc = $ijazahType ? $this->getOrSyncMemberDocument($member, $ijazahType, $memberDocs) : null;

            if ($aktaDoc && ($aktaDoc->isValid() || $aktaDoc->isPending() || $aktaDoc->isRejected())) {
                $identityDoc = $aktaDoc;
            } elseif ($ijazahDoc && ($ijazahDoc->isValid() || $ijazahDoc->isPending() || $ijazahDoc->isRejected())) {
                $identityDoc = $ijazahDoc;
            }
        }

        // Kumpulkan dokumen Stage 1 yang relevan
        $stageOneDocs = array_filter([$kkDoc, $identityDoc]);

        // Cek apakah ada yang DITOLAK
        $rejectedDocs = array_filter($stageOneDocs, fn($d) => $d->isRejected());

        if (!empty($rejectedDocs)) {
            $reasons = array_map(function($d) {
                return ($d->documentType?->name ?? 'Dokumen') . ': ' . ($d->rejection_reason ?? 'Perlu perbaikan');
            }, $rejectedDocs);

            $member->update([
                'document_status' => RegistrationMember::DOC_STATUS_DITOLAK,
                'rejection_reason' => implode(' | ', $reasons),
                'rejected_at' => now(),
                'rejected_by' => $adminId ?? $member->rejected_by,
            ]);

            return RegistrationMember::DOC_STATUS_DITOLAK;
        }

        // Cek apakah SEMUA dokumen Stage 1 sudah VALID.
        // Paksa baca ulang dari database karena dokumen baru saja ditulis/diverifikasi.
        $isAllValid = $this->isStageOneComplete($member, false);

        if ($isAllValid) {
            $member->update([
                'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                'rejection_reason' => null,
                'verified_at' => now(),
                'verified_by' => $adminId ?? $member->verified_by,
                'rejected_at' => null,
                'rejected_by' => null,
            ]);

            return RegistrationMember::DOC_STATUS_DISETUJUI;
        }

        // Jika tidak ada yang ditolak dan belum semua valid => MENUNGGU_VERIFIKASI
        $member->update([
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
            'rejection_reason' => null,
            'rejected_at' => null,
            'rejected_by' => null,
        ]);

        return RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI;
    }

    /**
     * Tentukan relevansi (visibility & required) suatu document type
     * berdasarkan status has_ktp dan status pernikahan (marital_status) jamaah.
     */
    private function getDocumentRelevance(DocumentType $docType, bool $hasKtp, bool $isMarried, bool $requiresBirthCertificate): array
    {
        return match ($docType->code) {
            // KTP — tampil & wajib HANYA jika has_ktp = true
            DocumentType::CODE_KTP => [
                'visible'  => $hasKtp,
                'required' => $hasKtp,
                'group'    => 'identity',
                'priority' => 1,
            ],

            // Akta Kelahiran — tampil & wajib HANYA jika has_ktp = false (prioritas utama)
            DocumentType::CODE_AKTA_LAHIR => [
                'visible'  => !$hasKtp || $requiresBirthCertificate,
                'required' => (!$hasKtp && !$requiresBirthCertificate) || $requiresBirthCertificate,
                'group'    => 'identity',
                'priority' => 1,
            ],

            // Ijazah — tampil HANYA jika has_ktp = false (cadangan kedua)
            DocumentType::CODE_IJAZAH => [
                'visible'  => !$hasKtp,
                'required' => false, // Cadangan, bukan wajib mutlak (salah satu dari Akta/Ijazah)
                'group'    => 'identity',
                'priority' => 2,
            ],

            // KK — selalu wajib (Kelompok A)
            DocumentType::CODE_KK => [
                'visible'  => true,
                'required' => true,
                'group'    => null,
                'priority' => 0,
            ],

            // Paspor — selalu wajib (Kelompok B)
            DocumentType::CODE_PASPOR => [
                'visible'  => true,
                'required' => true,
                'group'    => null,
                'priority' => 0,
            ],

            // Buku Nikah — tampil & wajib HANYA untuk jamaah yang berstatus menikah (marital_status = 'menikah')
            DocumentType::CODE_BUKU_NIKAH => [
                'visible'  => $isMarried,
                'required' => $isMarried,
                'group'    => null,
                'priority' => 0,
            ],

            // Visa Umrah, Vaksin Meningitis, Pas Foto — selalu wajib (Kelompok B)
            DocumentType::CODE_VISA,
            DocumentType::CODE_VAKSIN_MENINGITIS,
            DocumentType::CODE_PAS_FOTO => [
                'visible'  => true,
                'required' => true,
                'group'    => null,
                'priority' => 0,
            ],

            // Default: tampil, required sesuai DB
            default => [
                'visible'  => true,
                'required' => $docType->is_required,
                'group'    => null,
                'priority' => 0,
            ],
        };
    }
}
