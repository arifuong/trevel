<x-layouts.admin :title="'Verifikasi Dokumen ' . $registration->registration_number . ' — Admin'">

    @php
        $membersJson = $registration->members->map(function($m) use ($registration) {
            $isOwner = ($m->relationship === 'diri_sendiri')
                || ($m->relationship === null && $registration->members->count() === 1);
            $ktpDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_KTP);
            $kkDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_KK);
            $passportDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_PASPOR);
            $marriageDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_BUKU_NIKAH);
            $birthDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_AKTA_LAHIR);
            $ijazahDoc = $m->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_IJAZAH);

            $identityDoc = $ktpDoc;
            $identityDocKey = 'ktp';
            $identityTypeName = 'KTP';

            if (!$m->has_ktp) {
                if ($birthDoc && !empty($birthDoc->file_path)) {
                    $identityDoc = $birthDoc;
                    $identityDocKey = 'birth';
                    $identityTypeName = 'Akta Kelahiran';
                } elseif ($ijazahDoc && !empty($ijazahDoc->file_path)) {
                    $identityDoc = $ijazahDoc;
                    $identityDocKey = 'ijazah';
                    $identityTypeName = 'Ijazah';
                } else {
                    $identityDoc = null;
                    $identityDocKey = 'birth';
                    $identityTypeName = 'Akta Kelahiran / Ijazah';
                }
            }

            return [
                'id' => $m->id,
                'name' => $m->name,
                'relationship' => $m->relationship,
                'relationship_label' => $m->relationship_label,
                'marital_status' => $m->marital_status ?? 'belum_menikah',
                'marital_status_label' => $m->marital_status_label ?? 'Belum Menikah',
                'last_education_label' => $m->last_education_label ?? '-',
                'occupation' => $m->occupation ?: '-',
                'medical_conditions_label' => !empty($m->medical_conditions_labels) ? implode(', ', $m->medical_conditions_labels) : 'Tidak ada',
                'covid_vaccine_dose_label' => $m->covid_vaccine_dose_label ?? '-',
                'nik' => $m->nik,
                'no_kk' => $m->no_kk,
                'no_passport' => $m->no_passport ?? '',
                'has_ktp' => (bool) $m->has_ktp,
                'identity_doc_key' => $identityDocKey,
                'identity_type_name' => $identityTypeName,
                'identity_url' => $identityDoc?->file_url ?? '',
                'ktp_url' => $m->ktp_url ?? ($ktpDoc?->file_url ?? ''),
                'kk_url' => $m->kk_url ?? ($kkDoc?->file_url ?? ''),
                'passport_url' => $m->passport_url ?? ($passportDoc?->file_url ?? ''),
                'marriage_book_url' => $m->marriage_book_url ?? ($marriageDoc?->file_url ?? ''),
                'birth_certificate_url' => $m->birth_certificate_url ?? ($birthDoc?->file_url ?? ''),
                'ijazah_url' => $ijazahDoc?->file_url ?? '',
                'document_status' => $m->document_status,
                'document_status_label' => $m->document_status_label,
                'rejection_reason' => $m->rejection_reason ?? '',
                'verified_at' => $m->verified_at ? $m->verified_at->translatedFormat('d M Y, H:i') . ' WIB' : '',
                'verified_by_name' => $m->verifiedByAdmin->name ?? '',
                'verify_url' => route('admin.members.verify', $m),
                'form_download_url' => route('documents.registration-form.pdf', [$registration, $m]),
                'form_preview_url' => route('documents.registration-form', ['registration' => $registration, 'member' => $m]),
                'doc_verify_urls' => [
                    'ktp' => $ktpDoc ? route('admin.documents.verify', $ktpDoc) : null,
                    'kk' => $kkDoc ? route('admin.documents.verify', $kkDoc) : null,
                    'passport' => $passportDoc ? route('admin.documents.verify', $passportDoc) : null,
                    'marriage' => $marriageDoc ? route('admin.documents.verify', $marriageDoc) : null,
                    'birth' => $birthDoc ? route('admin.documents.verify', $birthDoc) : null,
                    'ijazah' => $ijazahDoc ? route('admin.documents.verify', $ijazahDoc) : null,
                    'identity' => $identityDoc ? route('admin.documents.verify', $identityDoc) : null,
                ],
                'doc_download_urls' => [
                    'ktp' => $ktpDoc?->download_url ?? $m->ktp_download_url,
                    'kk' => $kkDoc?->download_url ?? $m->kk_download_url,
                    'passport' => $passportDoc?->download_url ?? $m->passport_download_url,
                    'marriage' => $marriageDoc?->download_url ?? $m->marriage_book_download_url,
                    'birth' => $birthDoc?->download_url ?? $m->birth_certificate_download_url,
                    'ijazah' => $ijazahDoc?->download_url,
                    'identity' => $identityDoc?->download_url ?? ($identityDocKey === 'ktp' ? $m->ktp_download_url : ($identityDocKey === 'birth' ? $m->birth_certificate_download_url : null)),
                ],
                'doc_is_pdf' => [
                    'ktp' => $ktpDoc ? $ktpDoc->is_pdf : $m->isMemberFilePdf('ktp_file'),
                    'kk' => $kkDoc ? $kkDoc->is_pdf : $m->isMemberFilePdf('kk_file'),
                    'passport' => $passportDoc ? $passportDoc->is_pdf : $m->isMemberFilePdf('passport_file'),
                    'marriage' => $marriageDoc ? $marriageDoc->is_pdf : $m->isMemberFilePdf('marriage_book_file'),
                    'birth' => $birthDoc ? $birthDoc->is_pdf : $m->isMemberFilePdf('birth_certificate_file'),
                    'ijazah' => $ijazahDoc ? $ijazahDoc->is_pdf : false,
                    'identity' => $identityDoc ? $identityDoc->is_pdf : ($identityDocKey === 'ktp' ? $m->isMemberFilePdf('ktp_file') : ($identityDocKey === 'birth' ? $m->isMemberFilePdf('birth_certificate_file') : false)),
                ],
                'doc_statuses' => [
                    'ktp' => $ktpDoc?->status ?? 'belum_unggah',
                    'kk' => $kkDoc?->status ?? 'belum_unggah',
                    'passport' => $passportDoc?->status ?? 'belum_unggah',
                    'marriage' => $marriageDoc?->status ?? 'belum_unggah',
                    'birth' => $birthDoc?->status ?? 'belum_unggah',
                    'ijazah' => $ijazahDoc?->status ?? 'belum_unggah',
                    'identity' => $identityDoc?->status ?? 'belum_unggah',
                ],
                'doc_rejection_reasons' => [
                    'ktp' => $ktpDoc?->rejection_reason ?? '',
                    'kk' => $kkDoc?->rejection_reason ?? '',
                    'passport' => $passportDoc?->rejection_reason ?? '',
                    'marriage' => $marriageDoc?->rejection_reason ?? '',
                    'birth' => $birthDoc?->rejection_reason ?? '',
                    'ijazah' => $ijazahDoc?->rejection_reason ?? '',
                    'identity' => $identityDoc?->rejection_reason ?? '',
                ],
                'birth_place' => $m->birth_place ?? ($isOwner ? ($registration->user?->birth_place ?? '-') : '-'),
                'birth_date' => $m->birth_date ? $m->birth_date->translatedFormat('d F Y') : ($isOwner && $registration->user?->birth_date ? $registration->user->birth_date->translatedFormat('d F Y') : '-'),
                'gender' => ($m->gender ? ($m->gender === 'laki-laki' ? 'Laki-laki' : ($m->gender === 'perempuan' ? 'Perempuan' : ucfirst($m->gender))) : ($isOwner ? (match ($registration->user?->gender) { 'laki-laki' => 'Laki-laki', 'perempuan' => 'Perempuan', default => '-' }) : '-')),
                'address' => $m->address ?? ($isOwner ? ($registration->user?->address ?? '-') : '-'),
                'phone' => $isOwner ? ($registration->contact_phone ?? $registration->user?->phone ?? '-') : '-',
            ];
        })->values()->toJson();
    @endphp    <div x-data="{
        currentPhaseTab: (function() {
            try {
                const saved = sessionStorage.getItem('admin_phase_tab_{{ $registration->id }}');
                if (saved === 'awal' || saved === 'keberangkatan' || saved === 'checklist' || saved === 'pembayaran' || saved === 'semua') return saved;
            } catch(e) {}
            return '{{ in_array($registration->status, [\App\Models\Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN, \App\Models\Registration::STATUS_BERANGKAT, \App\Models\Registration::STATUS_SELESAI]) ? 'keberangkatan' : 'awal' }}';
        })(),
        completeModal: false,
        paymentModal: false,
        departureRejectModal: false,
        departureRejectAction: '',
        departureRejectDocName: '',
        departureRejectReason: '',
        departureRejectCardId: '',
        savedScrollY: null,
        openDepartureReject(actionUrl, docName, cardId = '') {
            this.savedScrollY = window.scrollY;
            this.departureRejectAction = actionUrl;
            this.departureRejectDocName = docName;
            this.departureRejectReason = '';
            this.departureRejectCardId = cardId || '';
            this.departureRejectModal = true;
        },
        closeDepartureReject() {
            this.departureRejectModal = false;
            this.departureRejectReason = '';
            if (typeof this.savedScrollY === 'number') {
                window.scrollTo({ top: this.savedScrollY, behavior: 'instant' });
            }
        },
        splitViewer: false,
        members: {{ $membersJson }},
        activeMemberId: {{ $registration->members->first()?->id ?? 'null' }},
        activeDoc: 'ktp', // 'ktp', 'kk', 'passport', 'marriage', 'birth', 'ijazah', 'identity'
        zoomLevel: 100,
        rotation: 0,
        rejectMode: false,
        rejectionReason: '',

        get activeMember() {
            return this.members.find(m => m.id === this.activeMemberId) || this.members[0] || {};
        },

        get currentDocUrl() {
            const m = this.activeMember;
            if (!m) return '';
            if (this.activeDoc === 'identity') return m.identity_url || '';
            if (this.activeDoc === 'ktp') return m.ktp_url || '';
            if (this.activeDoc === 'kk') return m.kk_url || '';
            if (this.activeDoc === 'passport') return m.passport_url || '';
            if (this.activeDoc === 'marriage') return m.marriage_book_url || '';
            if (this.activeDoc === 'birth') return m.birth_certificate_url || '';
            if (this.activeDoc === 'ijazah') return m.ijazah_url || '';
            return '';
        },

        get currentDocVerifyUrl() {
            const m = this.activeMember;
            if (!m || !m.doc_verify_urls) return null;
            return m.doc_verify_urls[this.activeDoc] || null;
        },

        get currentDocStatus() {
            const m = this.activeMember;
            if (!m || !m.doc_statuses) return 'belum_unggah';
            return m.doc_statuses[this.activeDoc] || 'belum_unggah';
        },

        get currentDocRejectionReason() {
            const m = this.activeMember;
            if (!m || !m.doc_rejection_reasons) return '';
            return m.doc_rejection_reasons[this.activeDoc] || '';
        },

        get currentDocTitle() {
            const m = this.activeMember;
            if (!m) return '';
            if (this.activeDoc === 'identity') return (m.identity_type_name || 'Dokumen Identitas') + ' — ' + m.name;
            if (this.activeDoc === 'ktp') return 'Foto KTP — ' + m.name;
            if (this.activeDoc === 'kk') return 'Kartu Keluarga (KK) — ' + m.name;
            if (this.activeDoc === 'passport') return 'Paspor — ' + m.name;
            if (this.activeDoc === 'marriage') return 'Buku Nikah — ' + m.name;
            if (this.activeDoc === 'birth') return 'Akta Kelahiran — ' + m.name;
            if (this.activeDoc === 'ijazah') return 'Ijazah — ' + m.name;
            return 'Dokumen — ' + m.name;
        },

        get isPdf() {
            const m = this.activeMember;
            if (m && m.doc_is_pdf && m.doc_is_pdf[this.activeDoc] !== undefined) {
                return !!m.doc_is_pdf[this.activeDoc];
            }
            return this.currentDocUrl.toLowerCase().includes('.pdf');
        },

        get currentDocDownloadUrl() {
            const m = this.activeMember;
            if (m && m.doc_download_urls && m.doc_download_urls[this.activeDoc]) {
                return m.doc_download_urls[this.activeDoc];
            }
            if (!this.currentDocUrl) return '';
            return this.currentDocUrl + (this.currentDocUrl.includes('?') ? '&download=1' : '?download=1');
        },

        openSplitViewer(memberId, docType = 'ktp') {
            this.savedScrollY = window.scrollY;
            this.activeMemberId = memberId;
            this.activeDoc = docType;
            this.zoomLevel = 100;
            this.rotation = 0;
            this.rejectMode = false;
            this.rejectionReason = '';
            this.splitViewer = true;
            document.body.classList.add('overflow-hidden');
        },

        closeSplitViewer() {
            this.splitViewer = false;
            this.zoomLevel = 100;
            this.rotation = 0;
            this.rejectMode = false;
            document.body.classList.remove('overflow-hidden');
            if (typeof this.savedScrollY === 'number') {
                window.scrollTo({ top: this.savedScrollY, behavior: 'instant' });
            }
        },

        setDoc(type) {
            this.activeDoc = type;
            this.zoomLevel = 100;
            this.rotation = 0;
        },

        zoomIn() {
            if (this.zoomLevel < 300) this.zoomLevel += 25;
        },

        zoomOut() {
            if (this.zoomLevel > 50) this.zoomLevel -= 25;
        },

        resetZoom() {
            this.zoomLevel = 100;
            this.rotation = 0;
        },

        rotate() {
            this.rotation = (this.rotation + 90) % 360;
        },

        // ── Accordion section state ──
        sectionStates: {},
        toggleSection(sectionId) {
            this.sectionStates[sectionId] = !this.sectionStates[sectionId];
        },
        isSectionOpen(sectionId) {
            return !!this.sectionStates[sectionId];
        }
    }" 
    x-init="$watch('currentPhaseTab', val => { try { sessionStorage.setItem('admin_phase_tab_{{ $registration->id }}', val); } catch(e) {} })"
    class="max-w-[1600px] mx-auto w-full space-y-6 pb-12">

        {{-- Breadcrumb & Back --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.registrations.index') }}" 
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-all shadow-2xs">
                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    <span>Kembali ke Daftar Registrasi</span>
                </a>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="text-xs text-text-body font-medium">Status Pendaftaran:</span>
                <span class="px-3.5 py-1 text-xs font-bold rounded-full 
                    {{ $registration->status === 'selesai' ? 'bg-primary-light text-primary border border-border' : ($registration->status === 'berangkat' ? 'bg-status-success-bg text-status-success border border-status-success-border' : ($registration->status === 'menunggu_pembayaran_dp' ? 'bg-primary-light text-primary border border-border' : ($registration->status === 'menunggu_verifikasi_dokumen' ? 'bg-status-warning-bg text-status-warning border border-status-warning-border' : 'bg-status-success-bg text-status-success border border-status-success-border'))) }}">
                    {{ $registration->status_label }}
                </span>
            </div>
        </div>

        {{-- Header Summary Card --}}
        <div class="bg-white rounded-2xl border border-border p-6 sm:p-7 shadow-xs">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-3 mb-1.5">
                            <h1 class="text-xl sm:text-2xl font-bold text-ink">
                                Pendaftaran {{ $registration->registration_number }}
                            </h1>
                            <span class="text-xs font-mono bg-sage text-primary px-2.5 py-1 rounded-lg border border-border">
                                {{ $registration->created_at->translatedFormat('d F Y, H:i') }} WIB
                            </span>
                            @if(!$registration->created_by)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-sage text-text-body border border-border" title="Pendaftaran Mandiri oleh Jamaah via Website">
                                    <svg class="w-3.5 h-3.5 text-text-body" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                                    Sumber: Online
                                </span>
                            @elseif($registration->creator && $registration->creator->role === 'agen')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-sage text-primary border border-border" title="Didaftarkan oleh Agen Resmi: {{ $registration->creator->name }}">
                                    <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    Sumber: Agen {{ $registration->creator->name }}
                                </span>
                            @elseif($registration->creator)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-status-success-bg text-status-success border border-status-success-border" title="Didaftarkan oleh Admin Kantor: {{ $registration->creator->name }}">
                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Sumber: Admin {{ $registration->creator->name }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-text-body">
                            Jamaah: <strong class="text-ink">{{ $registration->members->first()?->name ?? $registration->user?->name ?? 'Jamaah' }}</strong> &bull; Email: {{ $registration->contact_email ?? $registration->user?->email ?? '-' }} &bull; WhatsApp: {{ $registration->contact_phone ?? $registration->user?->phone ?? '-' }}
                        </p>
                        @if($registration->agent)
                            <p class="mt-1 text-xs text-text-body">Agen terkait: <strong class="text-ink">{{ $registration->agent->name }}</strong></p>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 text-xs">
                        <div class="bg-paper p-3 rounded-xl border border-border">
                            <span class="text-text-body block text-[10px] uppercase font-bold">Paket Dipilih</span>
                            <strong class="text-ink text-xs sm:text-sm truncate block mt-0.5" title="{{ $registration->package->name }}">{{ $registration->package->name }}</strong>
                        </div>
                        @if($registration->packageVariant)
                        <div class="bg-paper p-3 rounded-xl border border-border">
                            <span class="text-text-body block text-[10px] uppercase font-bold">Sub-Paket / Varian</span>
                            <strong class="text-ink text-xs sm:text-sm truncate block mt-0.5" title="{{ $registration->packageVariant->name }}">{{ $registration->packageVariant->name }}</strong>
                        </div>
                        @endif
                        @if($registration->room_type)
                        <div class="bg-paper p-3 rounded-xl border border-border">
                            <span class="text-text-body block text-[10px] uppercase font-bold">Tipe Kamar</span>
                            <strong class="text-ink text-xs sm:text-sm truncate block mt-0.5">{{ ucfirst($registration->room_type) }}</strong>
                        </div>
                        @endif
                        <div class="bg-paper p-3 rounded-xl border border-border">
                            <span class="text-text-body block text-[10px] uppercase font-bold">Keberangkatan</span>
                            <strong class="text-ink text-xs sm:text-sm block mt-0.5">{{ $registration->package->departure_date ? $registration->package->departure_date->translatedFormat('d M Y') : '-' }}</strong>
                        </div>
                        <div class="bg-paper p-3 rounded-xl border border-border">
                            <span class="text-text-body block text-[10px] uppercase font-bold">Total ({{ $totalMembers }} Jamaah)</span>
                            <strong class="text-primary font-bold text-xs sm:text-sm block mt-0.5">Rp {{ number_format($registration->invoice->total_price ?? 0, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-border flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('documents.invoice', $registration) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-border border border-border-strong transition-all shadow-2xs">
                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <span>Lihat & Cetak Invoice</span>
                        </a>
                        <a href="{{ route('documents.invoice.download', $registration) }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-status-success bg-status-success-bg hover:bg-status-success-bg border border-status-success-border transition-all shadow-2xs">
                            <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>Unduh Excel</span>
                        </a>
                        <a href="{{ route('documents.invoice.pdf', $registration) }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all shadow-2xs">
                            <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <span>Unduh PDF</span>
                        </a>

                        @php
                            $adminInvoice = $registration->invoice;
                            $adminRemaining = $adminInvoice ? (float) $adminInvoice->remaining_balance : (float) $registration->calculateOfficialTotalPrice();
                        @endphp

                        @if($registration->status !== \App\Models\Registration::STATUS_SELESAI)
                        <button type="button" @click="currentPhaseTab = 'checklist'"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-border border border-border-strong transition-all shadow-2xs cursor-pointer">
                            <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <span>Unggah Dokumen</span>
                        </button>
                        @endif

                        @if($adminRemaining > 0 && !in_array($registration->status, [\App\Models\Registration::STATUS_DIBATALKAN, \App\Models\Registration::STATUS_SELESAI]))
                        <button type="button" @click="currentPhaseTab = 'pembayaran'; paymentModal = true;"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all shadow-2xs cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                            <span>Catat Pembayaran</span>
                        </button>
                        @endif

                        @if($registration->status === \App\Models\Registration::STATUS_BERANGKAT)
                            @php $canComplete = $completionCheck['eligible'] ?? false; @endphp
                            <button type="button"
                                    @if($canComplete) @click="completeModal = true" @else disabled title="{{ implode(' ', $completionCheck['blockers'] ?? []) }}" @endif
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border transition-all shadow-2xs {{ $canComplete ? 'text-white bg-primary hover:bg-primary-hover border-primary cursor-pointer' : 'text-text-muted bg-border/40 border-border cursor-not-allowed opacity-60' }}">
                                <svg class="w-4 h-4 {{ $canComplete ? 'text-white' : 'text-text-muted' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Tandai Perjalanan Selesai</span>
                            </button>
                        @elseif($registration->status === \App\Models\Registration::STATUS_SELESAI)
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-primary bg-sage border border-border">
                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Perjalanan Selesai (Arsip)</span>
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Status Progress Box --}}
                <div class="lg:col-span-4 bg-paper rounded-2xl p-5 border border-border text-center space-y-2.5">
                    <span class="text-[10.5px] uppercase font-bold tracking-wider text-text-body block">Progres Verifikasi Dokumen</span>
                    <div class="flex items-center justify-center gap-2">
                        <span class="text-3xl font-extrabold {{ $approvedMembers === $totalMembers ? 'text-status-success' : 'text-ink' }}">
                            {{ $approvedMembers }} / {{ $totalMembers }}
                        </span>
                        <span class="text-xs font-medium text-text-body">Jamaah Disetujui</span>
                    </div>
                    @if($registration->status === \App\Models\Registration::STATUS_SELESAI)
                        <div class="p-2.5 rounded-xl bg-sage text-primary text-[11px] font-semibold border border-border leading-snug">
                            ✓ Seluruh tahapan ibadah & kepulangan selesai (Arsip)
                        </div>
                    @elseif($registration->status === \App\Models\Registration::STATUS_BERANGKAT)
                        <div class="p-2.5 rounded-xl bg-status-success-bg text-status-success text-[11px] font-semibold border border-status-success-border leading-snug">
                            ✓ Siap berangkat / Dalam pelaksanaan ibadah
                        </div>
                        @if(!($completionCheck['eligible'] ?? false))
                            <div class="p-2.5 rounded-xl bg-status-danger-bg text-status-danger text-[11px] font-semibold border border-status-danger-border leading-snug text-left">
                                Belum dapat ditandai Selesai:
                                <ul class="list-disc ml-4 mt-1 space-y-0.5 font-medium">
                                    @foreach($completionCheck['blockers'] ?? [] as $blocker)
                                        <li>{{ $blocker }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @elseif($approvedMembers === $totalMembers)
                        <div class="p-2.5 rounded-xl bg-status-success-bg text-status-success text-[11px] font-semibold border border-status-success-border leading-snug">
                            ✓ Seluruh dokumen disetujui (Menunggu Pembayaran DP)
                        </div>
                    @elseif($rejectedMembers > 0)
                        <div class="p-2.5 rounded-xl bg-status-danger-bg text-status-danger text-[11px] font-semibold border border-status-danger-border leading-snug">
                            {{ $rejectedMembers }} Dokumen perlu diperbaiki oleh jamaah
                        </div>
                    @else
                        <div class="p-2.5 rounded-xl bg-status-warning-bg text-status-warning text-[11px] font-semibold border border-status-warning-border leading-snug">
                            {{ $pendingMembers }} Dokumen menunggu pemeriksaan admin
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- INDIKATOR STATUS KELENGKAPAN DOKUMEN (TAHAP 1 VS TAHAP 7)             --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        @include('admin.registrations.partials.blocking-stage-indicator', ['registration' => $registration, 'documentsSummary' => $documentsSummary])

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- TAB SWITCHER: TAHAP AWAL, KEBERANGKATAN, CHECKLIST, & PEMBAYARAN      --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        <div class="flex items-center gap-2.5 border-b border-border pb-3 overflow-x-auto">
            <button type="button" @click="currentPhaseTab = 'awal'"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shrink-0 shadow-2xs"
                    :class="currentPhaseTab === 'awal' ? 'bg-primary text-white' : 'bg-white text-text-body hover:bg-sage border border-border'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Tahap 1: Verifikasi Berkas Awal</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" :class="currentPhaseTab === 'awal' ? 'bg-white/20 text-white' : 'bg-sage text-ink'">
                    {{ $totalMembers }} Jamaah
                </span>
            </button>

            <button type="button" @click="currentPhaseTab = 'keberangkatan'"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shrink-0 shadow-2xs"
                    :class="currentPhaseTab === 'keberangkatan' ? 'bg-primary text-white' : 'bg-white text-text-body hover:bg-sage border border-border'">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                <span>Tahap 7: Verifikasi Keberangkatan</span>
                @if(isset($departureSummary) && $departureSummary['total_pending'] > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-status-warning text-status-warning font-bold animate-pulse">
                        {{ $departureSummary['total_pending'] }} Pending
                    </span>
                @elseif(isset($departureSummary) && $departureSummary['is_all_valid'])
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-accent text-status-success font-bold">
                        ✓ Lengkap
                    </span>
                @endif
            </button>

            <button type="button" @click="currentPhaseTab = 'checklist'"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shrink-0 shadow-2xs"
                    :class="currentPhaseTab === 'checklist' ? 'bg-primary text-white' : 'bg-white text-text-body hover:bg-sage border border-border'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>Checklist & Unggah Dokumen</span>
            </button>

            <button type="button" @click="currentPhaseTab = 'pembayaran'"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shrink-0 shadow-2xs"
                    :class="currentPhaseTab === 'pembayaran' ? 'bg-primary text-white' : 'bg-white text-text-body hover:bg-sage border border-border'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                <span>Catat & Riwayat Pembayaran</span>
                @if($adminRemaining > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" :class="currentPhaseTab === 'pembayaran' ? 'bg-status-warning text-status-warning' : 'bg-status-warning-bg text-status-warning'">
                        Sisa: Rp {{ number_format($adminRemaining, 0, ',', '.') }}
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" :class="currentPhaseTab === 'pembayaran' ? 'bg-status-success text-status-success' : 'bg-status-success-bg text-status-success'">
                        Lunas
                    </span>
                @endif
            </button>

            <button type="button" @click="currentPhaseTab = 'semua'"
                    class="px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 cursor-pointer shrink-0 ml-auto"
                    :class="currentPhaseTab === 'semua' ? 'bg-ink text-white shadow-2xs font-bold' : 'bg-sage text-text-body hover:bg-sage-dark border border-border'">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <span>Tampilkan Semua</span>
            </button>
        </div>

        {{-- Daftar Anggota Keluarga & Dokumen Tahap Awal --}}
        <div x-show="currentPhaseTab === 'awal' || currentPhaseTab === 'semua'" x-cloak class="space-y-6">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-ink">Daftar Dokumen Calon Jamaah (Tahap Awal)</h2>
                    <p class="text-xs text-text-body mt-0.5">Gunakan Verification Split View untuk memeriksa foto dokumen asli dan data sistem secara berdampingan.</p>
                </div>
                
                @if($registration->members->isNotEmpty())
                    <button type="button" @click="openSplitViewer({{ $registration->members->first()->id }}, 'ktp')"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                        <span>Buka Verification Split View</span>
                    </button>
                @endif
            </div>

            @foreach($registration->members as $idx => $member)
                @php
                    $ktpDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_KTP);
                    $kkDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_KK);
                    $passportDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_PASPOR);
                    $marriageDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_BUKU_NIKAH);
                    $birthDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_AKTA_LAHIR);
                    $ijazahDoc = $member->documents->first(fn($d) => $d->documentType?->code === \App\Models\DocumentType::CODE_IJAZAH);

                    $ktpStatus = $ktpDoc?->status ?? 'belum_unggah';
                    $kkStatus = $kkDoc?->status ?? 'belum_unggah';
                    $passportStatus = $passportDoc?->status ?? 'belum_unggah';
                    $marriageStatus = $marriageDoc?->status ?? 'belum_unggah';
                    $birthStatus = $birthDoc?->status ?? 'belum_unggah';
                    $ijazahStatus = $ijazahDoc?->status ?? 'belum_unggah';

                    // Dynamic Primary Identity Document Resolution
                    if ($member->has_ktp) {
                        $identityDoc = $ktpDoc;
                        $identityStatus = $ktpStatus;
                        $identityDocName = 'Foto / Scan KTP';
                        $identityDocTypeKey = 'ktp';
                        $identityDocNumber = $member->nik;
                        $identityHasFile = (bool) ($member->ktp_url || ($ktpDoc && $ktpDoc->file_url));
                    } else {
                        if ($birthDoc && !empty($birthDoc->file_path)) {
                            $identityDoc = $birthDoc;
                            $identityStatus = $birthStatus;
                            $identityDocName = 'Akta Kelahiran';
                            $identityDocTypeKey = 'birth';
                            $identityDocNumber = 'Pengganti KTP (Prioritas)';
                        } elseif ($ijazahDoc && !empty($ijazahDoc->file_path)) {
                            $identityDoc = $ijazahDoc;
                            $identityStatus = $ijazahStatus;
                            $identityDocName = 'Ijazah';
                            $identityDocTypeKey = 'ijazah';
                            $identityDocNumber = 'Pengganti KTP (Cadangan)';
                            $identityHasFile = (bool) ($ijazahDoc && $ijazahDoc->file_url);
                        } else {
                            $identityDoc = null;
                            $identityStatus = 'belum_unggah';
                            $identityDocName = 'Akta Kelahiran / Ijazah';
                            $identityDocTypeKey = 'birth';
                            $identityDocNumber = 'Pengganti KTP (Belum Diunggah)';
                            $identityHasFile = false;
                        }
                    }

                    $identityDownloadUrl = $identityDoc?->download_url
                        ?? ($identityDocTypeKey === 'ktp'
                            ? $member->ktp_download_url
                            : ($identityDocTypeKey === 'birth' ? $member->birth_certificate_download_url : null));
                    $identityIsPdf = $identityDoc
                        ? (bool) $identityDoc->is_pdf
                        : ($identityDocTypeKey === 'ktp'
                            ? $member->isMemberFilePdf('ktp_file')
                            : ($identityDocTypeKey === 'birth' ? $member->isMemberFilePdf('birth_certificate_file') : false));

                    $kkDownloadUrl = $kkDoc?->download_url ?? $member->kk_download_url;
                    $kkIsPdf = $kkDoc ? (bool) $kkDoc->is_pdf : $member->isMemberFilePdf('kk_file');

                    $passportDownloadUrl = $passportDoc?->download_url ?? $member->passport_download_url;
                    $passportIsPdf = $passportDoc ? (bool) $passportDoc->is_pdf : $member->isMemberFilePdf('passport_file');

                    // Compute Tahap 1 (Stage 1) completion: identity + KK + required supplements
                    $tahap1Complete = ($identityStatus === 'valid') && ($kkStatus === 'valid');
                    if ($tahap1Complete && $member->isMarried() && $marriageStatus !== 'valid') $tahap1Complete = false;
                    if ($tahap1Complete && $member->has_ktp && ($member->relationship === 'anak' || $member->requiresAgeBasedBirthCertificate()) && $birthStatus !== 'valid') $tahap1Complete = false;

                    // Compute Tahap 7 (Stage 7) completion from departure summary
                    $tahap7Complete = false;
                    if (isset($departureSummary['members_data'])) {
                        foreach ($departureSummary['members_data'] as $dItem) {
                            if ($dItem['member']->id === $member->id) {
                                $tahap7Complete = collect($dItem['docs'])->every(fn($d) => !$d['doc_type']->is_required || $d['status'] === 'valid');
                                break;
                            }
                        }
                    }

                    // Count Tahap 1 docs stats for section badge
                    $tahap1Statuses = [$identityStatus, $kkStatus];
                    if ($member->isMarried()) $tahap1Statuses[] = $marriageStatus;
                    if ($member->has_ktp && ($member->relationship === 'anak' || $member->requiresAgeBasedBirthCertificate())) $tahap1Statuses[] = $birthStatus;
                    $tahap1ValidCount = count(array_filter($tahap1Statuses, fn($s) => $s === 'valid'));
                    $tahap1TotalCount = count($tahap1Statuses);
                @endphp

                <div id="member-card-{{ $member->id }}" class="bg-paper rounded-2xl border border-border shadow-xs overflow-hidden">
                    
                    {{-- Compact Header Member (Sesuai Referensi) --}}
                    <div class="px-5 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-border bg-white">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                                {{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-ink uppercase tracking-wide">{{ $member->name }}</h3>
                                <p class="text-xs text-text-body mt-0.5 truncate">
                                    {{ $member->relationship_label }} &bull; Status: {{ $member->marital_status_label ?? 'Belum Menikah' }} &bull; NIK: <strong class="font-mono text-ink">{{ $member->nik }}</strong>
                                    @if($member->last_education || $member->occupation)
                                        &bull; {{ $member->last_education_label }}{{ $member->occupation ? ' / ' . $member->occupation : '' }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 flex-wrap">
                            @if($tahap1Complete)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    Tahap 1 Lengkap
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">○ Tahap 1</span>
                            @endif
                            @if($tahap7Complete)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    Tahap 7 Keberangkatan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-medium text-text-body border border-border">○ Tahap 7 Keberangkatan</span>
                            @endif

                            <a href="{{ route('documents.registration-form', ['registration' => $registration, 'member' => $member]) }}"
                               target="_blank" rel="noopener"
                               title="Lihat preview Formulir Pendaftaran Umrah yang sudah terisi data peserta"
                               class="inline-flex items-center gap-1.5 rounded-full border border-primary/30 bg-sage px-3 py-1.5 text-[11px] font-bold text-primary hover:bg-border transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Lihat Formulir</span>
                            </a>

                            <form method="POST" action="{{ route('admin.members.seat.update', $member) }}"
                                  class="flex items-center gap-1.5 rounded-full border border-border bg-paper px-2 py-1">
                                @csrf
                                <label for="seat-{{ $member->id }}" class="text-[10px] font-bold uppercase tracking-wide text-text-body">Seat</label>
                                <input type="text"
                                       id="seat-{{ $member->id }}"
                                       name="seat_number"
                                       value="{{ $member->seat_number }}"
                                       maxlength="30"
                                       placeholder="-"
                                       class="w-20 rounded-md border border-border bg-white px-1.5 py-1 text-[11px] font-mono font-bold text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                <button type="submit"
                                        class="rounded-md bg-primary px-2 py-1 text-[10px] font-bold text-white hover:bg-primary-hover transition-colors cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-4 space-y-4">

                    {{-- Rejection Reason Alert if any --}}
                    @if($member->document_status === 'ditolak' && $member->rejection_reason)
                        <div class="p-3.5 rounded-xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-status-danger shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div>
                                <strong class="font-bold text-status-danger">Catatan Perbaikan Dokumen Anggota:</strong>
                                <p class="mt-0.5 leading-relaxed">{{ $member->rejection_reason }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Verified Info --}}
                    @if($member->document_status === 'disetujui' && $member->verified_at)
                        <div class="p-3 rounded-xl bg-status-success-bg border border-status-success-border text-xs text-status-success flex items-center gap-2">
                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span><strong>Status Final:</strong> Diverifikasi pada {{ $member->verified_at->translatedFormat('d M Y, H:i') }} WIB @if($member->verifiedByAdmin) oleh <strong>{{ $member->verifiedByAdmin->name }}</strong> @endif</span>
                        </div>
                    @endif

                    {{-- ═══════════════════════════════════════════════════════════ --}}
                    {{-- COLLAPSIBLE SECTION 1: DOKUMEN WAJIB SEKARANG (TAHAP 1)   --}}
                    {{-- ═══════════════════════════════════════════════════════════ --}}
                    <div x-data="{ openStage1: true }" x-cloak
                         class="border border-border rounded-2xl overflow-hidden bg-white shadow-2xs">
                        <button type="button" @click="openStage1 = !openStage1"
                                class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between gap-3 bg-white hover:bg-paper transition-colors cursor-pointer text-left">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-status-success text-white flex items-center justify-center shrink-0 shadow-2xs">
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">DOKUMEN WAJIB SEKARANG</h4>
                                    <p class="text-[11px] text-text-body">Wajib untuk Tahap 1 — Pendaftaran &amp; Verifikasi Berkas Awal</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                @if($tahap1Complete)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-status-success-bg text-status-success border border-status-success-border">✓ Lengkap</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-status-warning-bg text-status-warning border border-status-warning-border">{{ $tahap1ValidCount }}/{{ $tahap1TotalCount }} Valid</span>
                                @endif
                                <span class="w-7 h-7 rounded-full bg-sage flex items-center justify-center text-text-body shrink-0">
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="openStage1 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </span>
                            </div>
                        </button>

                        <div x-show="openStage1" x-cloak
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                             class="border-t border-border">
                            <div class="px-4 pb-4 pt-3">
                    {{-- Document Files Grid: 3 Kolom --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        {{-- 1. Dokumen Identitas Diri (KTP / Akta Kelahiran / Ijazah) --}}
                        <div id="doc-card-{{ $member->id }}-identity" class="p-4 rounded-xl border flex flex-col justify-between space-y-3 min-h-[220px] {{ $identityStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/20 shadow-2xs' : ($identityStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20 shadow-2xs' : ($identityStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30 shadow-2xs' : 'border-border bg-paper')) }}">
                            <div class="space-y-1.5">
                                <span class="text-[10px] uppercase font-bold text-text-body tracking-wider block">1. Dokumen Identitas Diri</span>
                                <div class="flex items-center gap-1.5">
                                    <h4 class="text-xs font-bold text-ink">{{ $identityDocName }}</h4>
                                    @if(!$member->has_ktp)
                                        <span class="text-[9px] font-semibold text-primary bg-sage px-1.5 py-0.2 rounded border border-border shrink-0">Pengganti KTP</span>
                                    @endif
                                </div>
                                <span class="text-xs font-mono text-ink block truncate">{{ $identityDocNumber }}</span>

                                {{-- Status Badge --}}
                                <div class="pt-1">
                                    @if($identityStatus === 'valid')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>✓ Terverifikasi Valid</span>
                                        </span>
                                        @if($identityDoc?->verified_at)
                                            <span class="text-[10px] text-text-body block mt-0.5">Diverifikasi: {{ $identityDoc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                        @endif
                                    @elseif($identityStatus === 'ditolak')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                            <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Ditolak / Perlu Revisi</span>
                                        </span>
                                    @elseif($identityStatus === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                            <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span>Menunggu Verifikasi</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-medium bg-sage text-text-body">
                                            <span>Belum Diunggah</span>
                                        </span>
                                    @endif
                                </div>

                                @if($identityStatus === 'ditolak' && $identityDoc?->rejection_reason)
                                    <div class="p-2 rounded-xl bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger mt-2 space-y-0.5">
                                        <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                        <p class="leading-snug">{{ $identityDoc->rejection_reason }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-border space-y-2">
                                @if($identityHasFile)
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="openSplitViewer({{ $member->id }}, '{{ $identityDocTypeKey }}')"
                                                class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Buka &amp; Bandingkan {{ $identityDocName }}</span>
                                        </button>
                                        @if($identityDownloadUrl)
                                            <a href="{{ $identityDownloadUrl }}" download="{{ $identityDocTypeKey === 'ktp' ? 'KTP' : ($identityDocTypeKey === 'birth' ? 'Akta_Kelahiran' : ($identityDocTypeKey === 'ijazah' ? 'Ijazah' : 'Dokumen_Identitas')) }}.{{ $identityIsPdf ? 'pdf' : 'jpg' }}" title="Unduh {{ $identityDocName }}"
                                               class="inline-flex items-center justify-center p-1.5 rounded-xl text-text-body bg-white border border-border hover:bg-sage hover:text-primary transition-colors cursor-pointer shadow-2xs shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                    @if($identityDoc && $identityDoc->status === \App\Models\JamaahDocument::STATUS_MENUNGGU_VERIFIKASI)
                                        <div class="flex items-center gap-2 pt-0.5">
                                            <form method="POST" action="{{ route('admin.documents.verify', $identityDoc) }}" class="flex-1" data-scroll-anchor="doc-card-{{ $member->id }}-identity">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $identityDoc) }}', '{{ $identityDocName }} — {{ $member->name }}', 'doc-card-{{ $member->id }}-identity')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-status-danger font-semibold block text-center py-1">Belum Diunggah</span>
                                @endif
                            </div>
                        </div>

                        {{-- 2. Kartu Keluarga (KK) --}}
                        <div id="doc-card-{{ $member->id }}-kk" class="p-4 rounded-xl border flex flex-col justify-between space-y-3 min-h-[220px] {{ $kkStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/20 shadow-2xs' : ($kkStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20 shadow-2xs' : ($kkStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30 shadow-2xs' : 'border-border bg-paper')) }}">
                            <div class="space-y-1.5">
                                <span class="text-[10px] uppercase font-bold text-text-body tracking-wider block">2. Kartu Keluarga</span>
                                <h4 class="text-xs font-bold text-ink">Kartu Keluarga (KK)</h4>
                                <span class="text-xs font-mono text-ink block truncate">{{ $member->no_kk }}</span>

                                {{-- Status Badge --}}
                                <div class="pt-1">
                                    @if($kkStatus === 'valid')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>✓ Terverifikasi Valid</span>
                                        </span>
                                        @if($kkDoc?->verified_at)
                                            <span class="text-[10px] text-text-body block mt-0.5">Diverifikasi: {{ $kkDoc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                        @endif
                                    @elseif($kkStatus === 'ditolak')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                            <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Ditolak / Perlu Revisi</span>
                                        </span>
                                    @elseif($kkStatus === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                            <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span>Menunggu Verifikasi</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-medium bg-sage text-text-body">
                                            <span>Belum Diunggah</span>
                                        </span>
                                    @endif
                                </div>

                                @if($kkStatus === 'ditolak' && $kkDoc?->rejection_reason)
                                    <div class="p-2 rounded-xl bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger mt-2 space-y-0.5">
                                        <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                        <p class="leading-snug">{{ $kkDoc->rejection_reason }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-border space-y-2">
                                @if($member->kk_url || ($kkDoc && $kkDoc->file_url))
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="openSplitViewer({{ $member->id }}, 'kk')"
                                                class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Buka &amp; Bandingkan KK</span>
                                        </button>
                                        @if($kkDownloadUrl)
                                            <a href="{{ $kkDownloadUrl }}" download="Kartu_Keluarga.{{ $kkIsPdf ? 'pdf' : 'jpg' }}" title="Unduh Kartu Keluarga (KK)"
                                               class="inline-flex items-center justify-center p-1.5 rounded-xl text-text-body bg-white border border-border hover:bg-sage hover:text-primary transition-colors cursor-pointer shadow-2xs shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                    @if($kkDoc && $kkDoc->status === \App\Models\JamaahDocument::STATUS_MENUNGGU_VERIFIKASI)
                                        <div class="flex items-center gap-2 pt-0.5">
                                            <form method="POST" action="{{ route('admin.documents.verify', $kkDoc) }}" class="flex-1" data-scroll-anchor="doc-card-{{ $member->id }}-kk">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $kkDoc) }}', 'Kartu Keluarga (KK) — {{ $member->name }}', 'doc-card-{{ $member->id }}-kk')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-status-danger font-semibold block text-center py-1">Belum Diunggah</span>
                                @endif
                            </div>
                        </div>

                        {{-- 3. Paspor --}}
                        <div id="doc-card-{{ $member->id }}-passport" class="p-4 rounded-xl border flex flex-col justify-between space-y-3 min-h-[220px] {{ $passportStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/20 shadow-2xs' : ($passportStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20 shadow-2xs' : ($passportStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30 shadow-2xs' : 'border-border bg-paper')) }}">
                            <div class="space-y-1.5">
                                <span class="text-[10px] uppercase font-bold text-text-body tracking-wider block">3. Paspor</span>
                                <h4 class="text-xs font-bold text-ink">Paspor Jamaah</h4>
                                <span class="text-xs font-mono text-ink block truncate">{{ $member->no_passport ?: 'Tidak ada nomor' }}</span>

                                {{-- Status Badge --}}
                                <div class="pt-1">
                                    @if($passportStatus === 'valid')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>✓ Terverifikasi Valid</span>
                                        </span>
                                        @if($passportDoc?->verified_at)
                                            <span class="text-[10px] text-text-body block mt-0.5">Diverifikasi: {{ $passportDoc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                        @endif
                                    @elseif($passportStatus === 'ditolak')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                            <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Ditolak / Perlu Revisi</span>
                                        </span>
                                    @elseif($passportStatus === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                            <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span>Menunggu Verifikasi</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-medium bg-sage text-text-body">
                                            <span>Tidak Diunggah</span>
                                        </span>
                                    @endif
                                </div>

                                @if($passportStatus === 'ditolak' && $passportDoc?->rejection_reason)
                                    <div class="p-2 rounded-xl bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger mt-2 space-y-0.5">
                                        <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                        <p class="leading-snug">{{ $passportDoc->rejection_reason }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-border space-y-2">
                                @if($member->passport_url || ($passportDoc && $passportDoc->file_url))
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="openSplitViewer({{ $member->id }}, 'passport')"
                                                class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Buka &amp; Bandingkan Paspor</span>
                                        </button>
                                        @if($passportDownloadUrl)
                                            <a href="{{ $passportDownloadUrl }}" download="Paspor.{{ $passportIsPdf ? 'pdf' : 'jpg' }}" title="Unduh Paspor"
                                               class="inline-flex items-center justify-center p-1.5 rounded-xl text-text-body bg-white border border-border hover:bg-sage hover:text-primary transition-colors cursor-pointer shadow-2xs shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                    @if($passportDoc && $passportDoc->status === \App\Models\JamaahDocument::STATUS_MENUNGGU_VERIFIKASI)
                                        <div class="flex items-center gap-2 pt-0.5">
                                            <form method="POST" action="{{ route('admin.documents.verify', $passportDoc) }}" class="flex-1" data-scroll-anchor="doc-card-{{ $member->id }}-passport">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $passportDoc) }}', 'Paspor — {{ $member->name }}', 'doc-card-{{ $member->id }}-passport')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-text-body block text-center py-1">Tidak Diunggah</span>
                                @endif
                            </div>
                        </div>

                        {{-- 4. Dokumen Tambahan --}}
                        @php
                            $hasActiveAdditional = false;
                            $activeAddTitle = '4. Dokumen Pelengkap';
                            $activeAddSubtitle = 'Opsional / Tambahan';
                            $activeAddDoc = null;
                            $activeAddStatus = 'belum_unggah';
                            $activeAddType = 'none';

                            if ($member->isMarried()) {
                                $activeAddTitle = '4. Buku Nikah';
                                $activeAddSubtitle = 'Persyaratan Jamaah Menikah';
                                $activeAddDoc = $marriageDoc;
                                $activeAddStatus = $marriageStatus;
                                $activeAddType = 'marriage';
                                $hasActiveAdditional = true;
                            } elseif ($member->has_ktp && ($member->relationship === 'anak' || $member->requiresAgeBasedBirthCertificate())) {
                                $activeAddTitle = '4. Akta Kelahiran';
                                $activeAddSubtitle = 'Persyaratan Anak';
                                $activeAddDoc = $birthDoc;
                                $activeAddStatus = $birthStatus;
                                $activeAddType = 'birth';
                                $hasActiveAdditional = true;
                            }
                        @endphp
                        <div id="doc-card-{{ $member->id }}-additional" class="p-4 rounded-xl border flex flex-col justify-between space-y-3 min-h-[220px] {{ $activeAddStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/20 shadow-2xs' : ($activeAddStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20 shadow-2xs' : ($activeAddStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30 shadow-2xs' : 'border-border bg-paper')) }}">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-[10px] uppercase font-bold text-text-body tracking-wider">{{ $activeAddTitle }}</span>
                                    @if($hasActiveAdditional)
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-medium bg-sage text-primary border border-border">Pelengkap</span>
                                    @endif
                                </div>
                                <h4 class="text-xs font-bold text-ink">{{ $hasActiveAdditional ? ($activeAddType === 'marriage' ? 'Buku Nikah' : 'Akta Kelahiran') : 'Dokumen Pelengkap' }}</h4>
                                <span class="text-xs text-text-body block truncate">{{ $activeAddSubtitle }}</span>

                                {{-- Status Badge --}}
                                @if($hasActiveAdditional)
                                    <div class="pt-1">
                                        @if($activeAddStatus === 'valid')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>✓ Terverifikasi Valid</span>
                                            </span>
                                            @if($activeAddDoc?->verified_at)
                                                <span class="text-[10px] text-text-body block mt-0.5">Diverifikasi: {{ $activeAddDoc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                            @endif
                                        @elseif($activeAddStatus === 'ditolak')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                                <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Ditolak / Perlu Revisi</span>
                                            </span>
                                        @elseif($activeAddStatus === 'menunggu_verifikasi')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                                <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span>Menunggu Verifikasi</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[11px] font-medium bg-sage text-text-body">
                                                <span>Belum Diunggah</span>
                                            </span>
                                        @endif
                                    </div>

                                    @if($activeAddStatus === 'ditolak' && $activeAddDoc?->rejection_reason)
                                        <div class="p-2 rounded-xl bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger mt-2 space-y-0.5">
                                            <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                            <p class="leading-snug">{{ $activeAddDoc->rejection_reason }}</p>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-border space-y-2">
                                @if($activeAddDoc && $activeAddDoc->file_url)
                                    <div class="flex items-center gap-1.5">
                                        @if($activeAddType === 'marriage')
                                            <button type="button" @click="openSplitViewer({{ $member->id }}, 'marriage')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                <span>Buka &amp; Bandingkan Buku Nikah</span>
                                            </button>
                                        @elseif($activeAddType === 'birth')
                                            <button type="button" @click="openSplitViewer({{ $member->id }}, 'birth')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                <span>Buka &amp; Bandingkan Akta Lahir</span>
                                            </button>
                                        @else
                                            @if($activeAddDoc->is_pdf)
                                                <button type="button" @click="window.openPdfViewer('{{ $activeAddDoc->file_url }}', '{{ $activeAddTitle }} — {{ $member->name }}', '{{ $activeAddDoc->download_url }}')"
                                                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    <span>Lihat PDF</span>
                                                </button>
                                            @else
                                                <a href="{{ $activeAddDoc->file_url }}" target="_blank"
                                                   class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-xl text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    <span>Lihat {{ $activeAddTitle }}</span>
                                                </a>
                                            @endif
                                        @endif
                                        <a href="{{ $activeAddDoc->download_url }}" :download="'{{ $activeAddTitle }}.' + ('{{ $activeAddDoc->is_pdf }}' ? 'pdf' : 'jpg')" title="Unduh Dokumen"
                                           class="inline-flex items-center justify-center p-1.5 rounded-xl text-text-body bg-white border border-border hover:bg-sage hover:text-primary transition-colors cursor-pointer shadow-2xs shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                        </a>
                                    </div>

                                    @if($activeAddStatus === \App\Models\JamaahDocument::STATUS_MENUNGGU_VERIFIKASI)
                                        <div class="flex items-center gap-2 pt-0.5">
                                            <form method="POST" action="{{ route('admin.documents.verify', $activeAddDoc) }}" class="flex-1" data-scroll-anchor="doc-card-{{ $member->id }}-additional">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $activeAddDoc) }}', '{{ $activeAddTitle }} — {{ $member->name }}', 'doc-card-{{ $member->id }}-additional')"
                                                    class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-xs text-text-body block text-center py-1">{{ $hasActiveAdditional ? 'Belum Diunggah' : '-' }}</span>
                                @endif
                            </div>
                        </div>
                        </div>
                        </div>
                        </div>
                        </div>
                        {{-- End of DOKUMEN WAJIB SEKARANG / Tahap 1 accordion --}}

                        <div x-data="{ openStage7: true }" x-cloak
                        class="border border-border rounded-2xl overflow-hidden bg-white shadow-2xs">
                        <button type="button" @click="openStage7 = !openStage7"
                                class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between gap-3 bg-white hover:bg-paper transition-colors cursor-pointer text-left">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-ink text-white flex items-center justify-center shrink-0 shadow-2xs">
                                    <svg class="w-4 h-4 text-white" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-ink uppercase tracking-wider">DOKUMEN PERSIAPAN KEBERANGKATAN</h4>
                                    <p class="text-[11px] text-text-body">Boleh diunggah kapan saja &bull; Wajib sebelum keberangkatan (Tahap 7)</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                @if($tahap7Complete)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-status-success-bg text-status-success border border-status-success-border">✓ Lengkap</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-medium text-text-body bg-paper border border-border">Wajib sebelum keberangkatan</span>
                                @endif
                                <span class="w-7 h-7 rounded-full bg-sage flex items-center justify-center text-text-body shrink-0">
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="openStage7 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </span>
                            </div>
                        </button>

                        <div x-show="openStage7" x-cloak
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                             class="border-t border-border">
                            <div class="px-4 pb-4 pt-3 space-y-4">
                                <p class="text-xs text-text-body">Dokumen persiapan keberangkatan — wajib disiapkan sebelum keberangkatan (Tahap 7).</p>

                                {{-- Dokumen Keberangkatan Grid --}}
                                @php
                                    $memberDepartureDocs = collect($departureSummary['members_data'])
                                        ->first(fn($item) => $item['member']->id === $member->id)['docs'] ?? collect();
                                @endphp
                                @if($memberDepartureDocs->isNotEmpty())
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($memberDepartureDocs as $docItem)
                                            @php
                                                $docType = $docItem['doc_type'];
                                                $doc = $docItem['document'];
                                                $docStatus = $docItem['status'];
                                            @endphp
                                            <div id="departure-doc-card-{{ $member->id }}-{{ $docType->id }}"
                                                 class="p-4 rounded-xl border flex flex-col justify-between min-h-[220px] transition-all shadow-2xs {{ $docStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/20' : ($docStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/25' : ($docStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30' : 'border-border bg-paper')) }}">
                                                <div class="space-y-2">
                                                    <div class="flex items-start justify-between gap-2">
                                                        <div>
                                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">DOKUMEN KEBERANGKATAN</span>
                                                            <h4 class="text-xs font-bold text-ink mt-0.5">{{ $docType->name }}</h4>
                                                        </div>
                                                        @if($docType->is_required)
                                                            <span class="text-[10px] font-bold text-status-danger bg-status-danger-bg px-1.5 py-0.5 rounded border border-status-danger-border shrink-0">*Wajib</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-[11px] text-text-body leading-relaxed line-clamp-2">{{ $docType->description }}</p>
                                                </div>

                                                <div class="space-y-2 my-2">
                                                    <div>
                                                        @if($docStatus === 'valid')
                                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                                <span>Terverifikasi Valid</span>
                                                            </span>
                                                            @if($doc?->verified_at)
                                                                <span class="text-[10px] text-text-body block mt-1">Diverifikasi: {{ $doc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                                            @endif
                                                        @elseif($docStatus === 'ditolak')
                                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                                                <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                <span>Ditolak / Perlu Perbaikan</span>
                                                            </span>
                                                        @elseif($docStatus === 'menunggu_verifikasi')
                                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                                                <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                                <span>Menunggu Verifikasi</span>
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-medium bg-sage text-text-body border border-border">
                                                                <span>Belum Diunggah Jamaah</span>
                                                            </span>
                                                        @endif
                                                    </div>

                                                    @if($docStatus === 'ditolak' && $doc?->rejection_reason)
                                                        <div class="p-2.5 rounded-lg bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger space-y-0.5">
                                                            <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                                            <p class="leading-snug">{{ $doc->rejection_reason }}</p>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="pt-3 border-t border-border space-y-2">
                                                    @if($doc && $doc->file_url)
                                                        <div class="flex items-center gap-1.5">
                                                            @if($doc->is_pdf)
                                                                <button type="button" @click="window.openPdfViewer('{{ $doc->file_url }}', '{{ $docType->name }} — {{ $member->name }}', '{{ $doc->download_url }}')"
                                                                        title="Buka File PDF"
                                                                        class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs font-semibold text-primary bg-sage hover:bg-border border border-border-strong transition-all cursor-pointer">
                                                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                    <span>Lihat PDF</span>
                                                                </button>
                                                            @else
                                                                <a href="{{ $doc->file_url }}" target="_blank"
                                                                   class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs font-semibold text-primary bg-sage hover:bg-border border border-border-strong transition-all">
                                                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                    <span>Lihat Dokumen</span>
                                                                </a>
                                                            @endif
                                                            <a href="{{ $doc->download_url }}" :download="'{{ $docType->name }}.' + ('{{ $doc->is_pdf }}' ? 'pdf' : 'jpg')" title="Unduh File"
                                                               class="inline-flex items-center justify-center p-1.5 rounded-lg text-text-body bg-sage hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                            </a>
                                                        </div>

                                                        @if($docStatus === 'valid' && $registration->status === \App\Models\Registration::STATUS_BERANGKAT)
                                                            <div class="pt-1">
                                                                <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $doc) }}', '{{ $docType->name }} — {{ $member->name }}', 'departure-doc-card-{{ $member->id }}-{{ $docType->id }}')"
                                                                        class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-lg text-xs font-bold text-status-warning bg-status-warning-bg hover:bg-status-warning-bg border border-status-warning-border transition-all cursor-pointer shadow-2xs"
                                                                        title="Koreksi darurat: Batalkan verifikasi dokumen ini">
                                                                    <svg class="w-3.5 h-3.5 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                                    <span>Batalkan Verifikasi (Koreksi)</span>
                                                                </button>
                                                            </div>
                                                        @elseif($docStatus !== 'valid')
                                                            <div class="flex items-center gap-2 pt-1">
                                                                <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex-1" data-scroll-anchor="departure-doc-card-{{ $member->id }}-{{ $docType->id }}">
                                                                    @csrf
                                                                    <input type="hidden" name="action" value="approve">
                                                                    <button type="submit"
                                                                            class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-lg text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                                        <span>Setujui</span>
                                                                    </button>
                                                                </form>
                                                                <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $doc) }}', '{{ $docType->name }} — {{ $member->name }}', 'departure-doc-card-{{ $member->id }}-{{ $docType->id }}')"
                                                                        class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-lg text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                    <span>Tolak</span>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    @else
                                                        <p class="text-center text-[11px] text-text-body italic py-1">Menunggu unggahan dari jamaah</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-text-body text-center py-2 italic">Tidak ada dokumen keberangkatan yang terdefinisi untuk jamaah ini.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    </div>
                    {{-- End of body padding div --}}

                    {{-- Admin Action Buttons: Compact Member Verification Bar --}}
                    <div class="px-5 sm:px-6 py-3 border-t border-border bg-paper flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-b-2xl">
                        <span class="text-xs font-bold text-ink">Aksi Verifikasi Anggota</span>

                        <div>
                            @if($member->document_status === 'disetujui')
                                <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-status-success bg-status-success-bg border border-status-success-border">
                                    <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>✓ Disetujui — Final</span>
                                </span>
                            @elseif($member->document_status === 'ditolak')
                                <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg border border-status-danger-border">
                                    <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>✕ Ditolak — Menunggu Jamaah Unggah Ulang</span>
                                </span>
                            @else
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <form method="POST" action="{{ route('admin.members.verify', $member) }}" class="inline-block" data-scroll-anchor="member-card-{{ $member->id }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" 
                                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success active:scale-[0.98] transition-all shadow-2xs cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>Verifikasi &amp; Setujui Anggota</span>
                                        </button>
                                    </form>

                                    <button type="button" @click="openSplitViewer({{ $member->id }}, 'ktp'); rejectMode = true;"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border active:scale-[0.98] transition-all cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Minta Perbaikan Anggota</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- DAFTAR DOKUMEN TAHAP KEBERANGKATAN (VISA, VAKSIN, PAS FOTO)           --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        <div x-show="currentPhaseTab === 'keberangkatan' || currentPhaseTab === 'semua'" x-cloak class="space-y-6">
            <div class="bg-white rounded-2xl border border-border p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-ink flex items-center gap-2">
                        <span>Verifikasi Dokumen Keberangkatan (Tahap 7)</span>
                    </h2>
                    <p class="text-xs text-text-body mt-0.5 leading-relaxed max-w-2xl">
                        Periksa keabsahan Visa Umrah, Sertifikat Vaksin Meningitis, dan Pas Foto sesuai ketentuan travel. Status registrasi akan otomatis naik menjadi <strong class="text-ink">'Siap Berangkat'</strong> jika seluruh berkas wajib jamaah telah disetujui.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0 bg-paper p-2 sm:p-2.5 rounded-xl border border-border">
                    <div class="text-center px-3 py-1">
                        <span class="text-[10px] uppercase font-bold text-text-body block">Valid</span>
                        <span class="text-sm font-bold text-status-success">{{ $departureSummary['total_valid'] ?? 0 }} / {{ $departureSummary['total_required'] ?? 0 }}</span>
                    </div>
                    @if(($departureSummary['total_pending'] ?? 0) > 0)
                        <div class="text-center px-3 py-1 border-l border-border">
                            <span class="text-[10px] uppercase font-bold text-status-warning block">Menunggu</span>
                            <span class="text-sm font-bold text-status-warning">{{ $departureSummary['total_pending'] }}</span>
                        </div>
                    @endif
                    @if(($departureSummary['total_missing'] ?? 0) > 0)
                        <div class="text-center px-3 py-1 border-l border-border">
                            <span class="text-[10px] uppercase font-bold text-status-danger block">Belum Diunggah</span>
                            <span class="text-sm font-bold text-status-danger">{{ $departureSummary['total_missing'] }}</span>
                        </div>
                    @endif
                </div>
            </div>

            @if(isset($departureSummary))
                @foreach($departureSummary['members_data'] as $mIdx => $item)
                    @php
                        $mem = $item['member'];
                        $docs = $item['docs'];
                    @endphp
                    <div id="departure-member-card-{{ $mem->id }}" class="bg-white rounded-2xl border border-border shadow-xs overflow-hidden">
                        
                        {{-- Compact Header Member (Consistent with Tahap 1) --}}
                        <div class="px-5 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-border">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                                    {{ $mIdx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-ink uppercase tracking-wide">{{ $mem->name }}</h3>
                                    <p class="text-xs text-text-body mt-0.5 truncate">
                                        {{ $mem->relationship_label }} &bull; NIK: <strong class="font-mono text-ink">{{ $mem->nik }}</strong> &bull; No. Paspor: <strong class="font-mono text-ink">{{ $mem->no_passport ?: '-' }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5">

                        {{-- Grid 3 Dokumen Keberangkatan --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($docs as $docItem)
                                @php
                                    $docType = $docItem['doc_type'];
                                    $doc = $docItem['document'];
                                    $status = $docItem['status'];
                                @endphp
                                <div id="departure-doc-card-{{ $mem->id }}-{{ $docType->id }}" class="p-4 rounded-xl border flex flex-col justify-between min-h-[220px] transition-all shadow-2xs {{ $status === 'valid' ? 'border-status-success-border bg-status-success-bg/20' : ($status === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/25' : ($status === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/30 ring-2 ring-status-warning/30' : 'border-border bg-paper')) }}">
                                    
                                    <div class="space-y-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">DOKUMEN KEBERANGKATAN</span>
                                                <h4 class="text-xs font-bold text-ink mt-0.5">{{ $docType->name }}</h4>
                                            </div>
                                            @if($docType->is_required)
                                                <span class="text-[10px] font-bold text-status-danger bg-status-danger-bg px-1.5 py-0.5 rounded border border-status-danger-border shrink-0">*Wajib</span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-text-body leading-relaxed line-clamp-2">{{ $docType->description }}</p>
                                    </div>

                                    <div class="space-y-2 my-2">
                                        <div>
                                            @if($status === 'valid')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Terverifikasi Valid</span>
                                                </span>
                                                @if($doc?->verified_at)
                                                    <span class="text-[10px] text-text-body block mt-1">Diverifikasi: {{ $doc->verified_at->translatedFormat('d M Y, H:i') }}</span>
                                                @endif
                                            @elseif($status === 'ditolak')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                                    <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    <span>Ditolak / Perlu Perbaikan</span>
                                                </span>
                                            @elseif($status === 'menunggu_verifikasi')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border animate-pulse">
                                                    <svg class="w-3.5 h-3.5 text-status-warning" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    <span>Menunggu Verifikasi</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-medium bg-sage text-text-body border border-border">
                                                    <span>Belum Diunggah Jamaah</span>
                                                </span>
                                            @endif
                                        </div>

                                        @if($status === 'ditolak' && $doc?->rejection_reason)
                                            <div class="p-2.5 rounded-lg bg-status-danger-bg border border-status-danger-border text-[11px] text-status-danger space-y-0.5">
                                                <span class="font-bold text-status-danger block">Alasan Penolakan:</span>
                                                <p class="leading-snug">{{ $doc->rejection_reason }}</p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Action Buttons --}}
                                    <div class="pt-3 border-t border-border space-y-2">
                                        @if($doc && $doc->file_url)
                                            <div class="flex items-center gap-1.5">
                                                @if($doc->is_pdf)
                                                    <button type="button" @click="window.openPdfViewer('{{ $doc->file_url }}', '{{ $docType->name }} — {{ $mem->name }}', '{{ $doc->download_url }}')"
                                                            title="Buka File PDF"
                                                            class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs font-semibold text-primary bg-sage hover:bg-border border border-border-strong transition-all cursor-pointer">
                                                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat PDF</span>
                                                    </button>
                                                @else
                                                    <a href="{{ $doc->file_url }}" target="_blank"
                                                       class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs font-semibold text-primary bg-sage hover:bg-border border border-border-strong transition-all">
                                                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat Dokumen</span>
                                                    </a>
                                                @endif
                                                <a href="{{ $doc->download_url }}" :download="'{{ $docType->name }}.' + ('{{ $doc->is_pdf }}' ? 'pdf' : 'jpg')" title="Unduh File"
                                                   class="inline-flex items-center justify-center p-1.5 rounded-lg text-text-body bg-sage hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                </a>
                                            </div>

                                            @if($status === 'valid' && $registration->status === \App\Models\Registration::STATUS_BERANGKAT)
                                                {{-- Mode Koreksi Darurat: Muncul HANYA jika booking sudah berstatus 'berangkat' --}}
                                                <div class="pt-1">
                                                    <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $doc) }}', '{{ $docType->name }} — {{ $mem->name }}', 'departure-doc-card-{{ $mem->id }}-{{ $docType->id }}')"
                                                            class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-lg text-xs font-bold text-status-warning bg-status-warning-bg hover:bg-status-warning-bg border border-status-warning-border transition-all cursor-pointer shadow-2xs"
                                                            title="Koreksi darurat: Batalkan verifikasi dokumen ini dan kembalikan status pendaftaran ke kelengkapan keberangkatan">
                                                        <svg class="w-3.5 h-3.5 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                        <span>Batalkan Verifikasi (Koreksi)</span>
                                                    </button>
                                                </div>
                                            @elseif($status !== 'valid')
                                                {{-- Alur Verifikasi Normal: Setujui / Tolak --}}
                                                <div class="flex items-center gap-2 pt-1">
                                                    <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="flex-1" data-scroll-anchor="departure-doc-card-{{ $mem->id }}-{{ $docType->id }}">
                                                        @csrf
                                                        <input type="hidden" name="action" value="approve">
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-lg text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                            <span>Setujui</span>
                                                        </button>
                                                    </form>

                                                    <button type="button" @click="openDepartureReject('{{ route('admin.documents.verify', $doc) }}', '{{ $docType->name }} — {{ $mem->name }}', 'departure-doc-card-{{ $mem->id }}-{{ $docType->id }}')"
                                                            class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 px-2 rounded-lg text-xs font-bold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all cursor-pointer">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        <span>Tolak</span>
                                                    </button>
                                                </div>
                                            @endif
                                        @else
                                            <p class="text-center text-[11px] text-text-body italic py-1">Menunggu unggahan dari jamaah</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- TAB 3: CHECKLIST DOKUMEN JAMAAH (REUSABLE DOKUMEN-SAYA)               --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        <div x-show="currentPhaseTab === 'checklist' || currentPhaseTab === 'semua'" x-cloak class="space-y-6">
            @if(isset($documentsSummary))
                @include('jamaah.partials.dokumen-saya', [
                    'registration' => $registration,
                    'documentsSummary' => $documentsSummary
                ])
            @endif
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- TAB 4: CATAT & RIWAYAT PEMBAYARAN LANGSUNG (ADMIN)                    --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        <div x-show="currentPhaseTab === 'pembayaran' || currentPhaseTab === 'semua'" x-cloak class="space-y-6">
            @include('admin.registrations.partials.payment-section', ['registration' => $registration])
        </div>

        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        {{-- VERIFICATION SPLIT VIEW MODAL (FOTO DOKUMEN & DATA BERDAMPINGAN)       --}}
        {{-- ══════════════════════════════════════════════════════════════════════ --}}
        <template x-teleport="body">
            <div x-show="splitViewer" 
                 x-cloak
                 class="fixed inset-0 z-50 overflow-hidden flex items-center justify-center p-2 sm:p-4 bg-black/80 backdrop-blur-xs"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @keydown.escape.window="closeSplitViewer()"
                 style="display: none;"
                 role="dialog"
                 aria-modal="true">
                
                <div class="bg-white rounded-2xl max-w-7xl w-full h-[94vh] max-h-[94vh] flex flex-col shadow-2xl overflow-hidden border border-border">
                
                {{-- 1. TOP HEADER BAR --}}
                <div class="px-5 py-3.5 bg-primary text-white flex items-center justify-between gap-4 shrink-0">
                    
                    {{-- Active Member Info & Selector --}}
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-white/20 text-white flex items-center justify-center font-bold text-xs shrink-0">
                            <span x-text="members.findIndex(m => m.id === activeMember.id) + 1"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm sm:text-base font-bold truncate" x-text="activeMember.name"></h3>
                                <span class="text-[11px] px-2 py-0.2 rounded-md bg-white/15 text-white/90" x-text="activeMember.relationship_label"></span>
                            </div>
                            <span class="text-[11px] text-white/70 block truncate" x-text="'NIK: ' + activeMember.nik + ' • No. KK: ' + activeMember.no_kk"></span>
                        </div>
                    </div>

                    {{-- Document Switcher Tabs --}}
                    <div class="hidden md:flex items-center gap-1.5 bg-black/20 p-1 rounded-xl border border-white/10 shrink-0">
                        <template x-if="activeMember.has_ktp">
                            <button type="button" @click="setDoc('ktp')" 
                                    :class="activeDoc === 'ktp' ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                                <span>KTP</span>
                                <span x-show="activeMember.ktp_url" class="text-status-success font-bold">✓</span>
                            </button>
                        </template>

                        <template x-if="!activeMember.has_ktp">
                            <button type="button" @click="setDoc(activeMember.identity_doc_key || 'birth')" 
                                    :class="(activeDoc === activeMember.identity_doc_key || activeDoc === 'identity') ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                                <span x-text="activeMember.identity_type_name || 'Dokumen Pengganti'"></span>
                                <span x-show="activeMember.identity_url" class="text-status-success font-bold">✓</span>
                            </button>
                        </template>

                        <button type="button" @click="setDoc('kk')" 
                                :class="activeDoc === 'kk' ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                            <span>KK</span>
                            <span x-show="activeMember.kk_url" class="text-status-success font-bold">✓</span>
                        </button>

                        <button type="button" @click="setDoc('passport')" 
                                :class="activeDoc === 'passport' ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                            <span>Paspor</span>
                            <span x-show="activeMember.passport_url" class="text-status-success font-bold">✓</span>
                        </button>

                        <template x-if="activeMember.marital_status === 'menikah'">
                            <button type="button" @click="setDoc('marriage')" 
                                    :class="activeDoc === 'marriage' ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                                <span>Buku Nikah</span>
                                <span x-show="activeMember.marriage_book_url" class="text-status-success font-bold">✓</span>
                            </button>
                        </template>

                        <template x-if="activeMember.has_ktp && (activeMember.relationship === 'anak' || activeMember.birth_certificate_url)">
                            <button type="button" @click="setDoc('birth')" 
                                    :class="activeDoc === 'birth' ? 'bg-white text-primary font-bold shadow-xs' : 'text-white/80 hover:text-white hover:bg-white/10'"
                                    class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1 cursor-pointer">
                                <span>Akta Lahir</span>
                                <span x-show="activeMember.birth_certificate_url" class="text-status-success font-bold">✓</span>
                            </button>
                        </template>
                    </div>

                    {{-- Member Switcher (if > 1) & Close --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <template x-if="members.length > 1">
                            <select x-model="activeMemberId" @change="resetZoom()" 
                                    class="bg-white/10 text-white text-xs border border-white/20 rounded-lg px-2 py-1.5 focus:outline-none focus:bg-ink">
                                <template x-for="(m, i) in members" :key="m.id">
                                    <option :value="m.id" class="text-text-main" x-text="(i+1) + '. ' + m.name"></option>
                                </template>
                            </select>
                        </template>

                        <a :href="activeMember.form_preview_url" target="_blank" rel="noopener" title="Lihat preview Formulir Pendaftaran Umrah peserta aktif"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-accent text-ink hover:bg-white text-xs font-bold transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="hidden sm:inline">Lihat Formulir</span>
                        </a>

                        <button type="button" @click="closeSplitViewer()" 
                                class="p-1.5 rounded-lg bg-white/10 text-white/80 hover:text-white hover:bg-white/20 transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                </div>

                {{-- Mobile Doc Selector --}}
                <div class="flex md:hidden items-center justify-around bg-ink px-2 py-2 text-white text-xs border-b border-white/10">
                    <template x-if="activeMember.has_ktp">
                        <button type="button" @click="setDoc('ktp')" :class="activeDoc === 'ktp' ? 'text-accent font-bold underline' : 'text-white/70'">KTP</button>
                    </template>
                    <template x-if="!activeMember.has_ktp">
                        <button type="button" @click="setDoc(activeMember.identity_doc_key || 'birth')" :class="(activeDoc === activeMember.identity_doc_key || activeDoc === 'identity') ? 'text-accent font-bold underline' : 'text-white/70'" x-text="activeMember.identity_type_name || 'Identitas'"></button>
                    </template>
                    <button type="button" @click="setDoc('kk')" :class="activeDoc === 'kk' ? 'text-accent font-bold underline' : 'text-white/70'">KK</button>
                    <button type="button" @click="setDoc('passport')" :class="activeDoc === 'passport' ? 'text-accent font-bold underline' : 'text-white/70'">Paspor</button>
                    <template x-if="activeMember.marital_status === 'menikah'">
                        <button type="button" @click="setDoc('marriage')" :class="activeDoc === 'marriage' ? 'text-accent font-bold underline' : 'text-white/70'">Buku Nikah</button>
                    </template>
                    <template x-if="activeMember.has_ktp && (activeMember.relationship === 'anak' || activeMember.birth_certificate_url)">
                        <button type="button" @click="setDoc('birth')" :class="activeDoc === 'birth' ? 'text-accent font-bold underline' : 'text-white/70'">Akta Lahir</button>
                    </template>
                </div>

                {{-- 2. SPLIT BODY CONTAINER --}}
                <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-0 overflow-hidden">
                    
                    {{-- ═══════════════════════════════════════════════════════ --}}
                    {{-- LEFT PANEL: DOKUMEN ASLI DENGAN ZOOM & PAN (55% Width)   --}}
                    {{-- ═══════════════════════════════════════════════════════ --}}
                    <div class="lg:col-span-7 flex flex-col h-full bg-ink text-white border-r border-border/20 min-h-0">
                        
                        {{-- Zoom & Tool Bar --}}
                        <div class="px-4 py-2 bg-black/40 border-b border-white/10 flex items-center justify-between flex-wrap gap-2 shrink-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-white flex items-center gap-1.5">
                                    <span x-text="activeDoc === 'ktp' ? 'Foto KTP' : (activeDoc === 'birth' ? 'Akta Kelahiran' : (activeDoc === 'ijazah' ? 'Ijazah' : (activeDoc === 'kk' ? 'Kartu Keluarga' : (activeDoc === 'passport' ? 'Paspor' : (activeDoc === 'marriage' ? 'Buku Nikah' : (activeMember.identity_type_name || 'Dokumen'))))))"></span>
                                    <span class="text-[10px] text-text-muted font-normal">(Dokumen Asli)</span>
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                {{-- Image Controls: Zoom & Rotate (Only for Images) --}}
                                <template x-if="!isPdf">
                                    <div class="flex items-center gap-2">
                                        <div class="inline-flex items-center bg-white/10 rounded-lg p-0.5 border border-white/10 text-xs">
                                            <button type="button" @click="zoomOut()" title="Zoom Out" 
                                                    class="px-2 py-1 hover:bg-white/20 rounded text-white font-bold transition-colors cursor-pointer">−</button>
                                            <button type="button" @click="resetZoom()" title="Reset Zoom" 
                                                    class="px-2.5 py-1 hover:bg-white/20 rounded font-mono text-[11px] text-accent font-semibold transition-colors cursor-pointer"
                                                    x-text="zoomLevel + '%'"></button>
                                            <button type="button" @click="zoomIn()" title="Zoom In" 
                                                    class="px-2 py-1 hover:bg-white/20 rounded text-white font-bold transition-colors cursor-pointer">+</button>
                                        </div>

                                        <button type="button" @click="rotate()" title="Putar 90 Derajat" 
                                                class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white/90 transition-colors flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                            <span class="hidden sm:inline">Putar</span>
                                        </button>
                                    </div>
                                </template>

                                {{-- PDF Controls: Tab Baru & Unduh --}}
                                <template x-if="isPdf && currentDocUrl">
                                    <div class="flex items-center gap-2">
                                        <a :href="currentDocUrl" target="_blank" title="Buka PDF di tab baru"
                                           class="px-2.5 py-1 rounded-lg bg-status-success hover:bg-accent text-xs text-white transition-colors flex items-center gap-1 font-medium shadow-2xs">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                            <span>Tab Baru</span>
                                        </a>
                                        <a :href="currentDocDownloadUrl" :download="currentDocTitle + '.pdf'" title="Unduh file PDF"
                                           class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white/90 transition-colors flex items-center gap-1 font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            <span class="hidden sm:inline">Unduh</span>
                                        </a>
                                    </div>
                                </template>

                                {{-- Open In New Tab & Download for Images --}}
                                <template x-if="!isPdf && currentDocUrl">
                                    <div class="flex items-center gap-2">
                                        <a :href="currentDocUrl" target="_blank" title="Buka gambar di tab baru"
                                           class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs text-white/90 transition-colors flex items-center gap-1 font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                            <span class="hidden sm:inline">Tab Baru</span>
                                        </a>
                                        <a :href="currentDocDownloadUrl" :download="currentDocTitle" title="Unduh file"
                                           class="px-2.5 py-1 rounded-lg bg-status-success hover:bg-accent text-xs text-white transition-colors flex items-center gap-1 font-medium shadow-2xs">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            <span class="hidden sm:inline">Unduh</span>
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Image / PDF Viewport Container --}}
                        <div class="flex-1 overflow-auto p-4 flex items-center justify-center relative min-h-0 bg-ink select-none">
                            
                            <template x-if="currentDocUrl && !isPdf">
                                <div class="flex items-center justify-center min-w-full min-h-full">
                                    <img :src="currentDocUrl" 
                                         :alt="currentDocTitle" 
                                         class="max-w-none rounded-lg shadow-2xl transition-transform duration-150 ease-out pointer-events-auto"
                                         :style="'transform: scale(' + (zoomLevel / 100) + ') rotate(' + rotation + 'deg); transform-origin: center center; max-height: ' + (zoomLevel === 100 ? '70vh' : 'none') + ';'">
                                </div>
                            </template>

                            <template x-if="currentDocUrl && isPdf">
                                <div class="w-full h-full p-2 flex flex-col items-stretch">
                                    <object :data="currentDocUrl + '#toolbar=1&navpanes=1&scrollbar=1'" type="application/pdf" class="w-full h-full rounded-lg bg-white shadow-xl min-h-[500px]">
                                        <iframe :src="currentDocUrl + '#toolbar=1&navpanes=1&scrollbar=1'" class="w-full h-full rounded-lg bg-white border-0">
                                            <div class="p-8 text-center text-text-muted">
                                                <p class="text-sm font-semibold mb-3">Browser Anda tidak dapat menampilkan file PDF secara langsung di frame ini.</p>
                                                <a :href="currentDocUrl" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-status-success hover:bg-status-success text-white rounded-lg text-xs font-semibold">
                                                    Buka PDF di Tab Baru
                                                </a>
                                            </div>
                                        </iframe>
                                    </object>
                                </div>
                            </template>

                            <template x-if="!currentDocUrl">
                                <div class="text-center p-8 space-y-3">
                                    <div class="w-12 h-12 rounded-full bg-white/10 text-white/40 flex items-center justify-center mx-auto">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    </div>
                                    <p class="text-xs text-text-muted font-medium">Dokumen ini belum diunggah oleh calon jamaah.</p>
                                </div>
                            </template>

                        </div>

                        <div class="px-4 py-1.5 bg-black/50 border-t border-white/10 text-[11px] text-text-muted flex items-center justify-between shrink-0">
                            <template x-if="!isPdf">
                                <div class="flex items-center justify-between w-full">
                                    <span>Tip: Gunakan tombol zoom [−] [+] untuk memperbesar bagian NIK / nama pada dokumen.</span>
                                    <span class="font-mono text-text-muted" x-text="'Zoom: ' + zoomLevel + '%'"></span>
                                </div>
                            </template>
                            <template x-if="isPdf">
                                <div class="flex items-center justify-between w-full">
                                    <span>Tip: Gunakan toolbar PDF bawaan browser untuk navigasi halaman, zoom, atau cetak.</span>
                                    <span class="text-accent font-semibold flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                                        Dokumen PDF
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- ═══════════════════════════════════════════════════════ --}}
                    {{-- RIGHT PANEL: DATA JAMAAH DI SISTEM (45% Width)          --}}
                    {{-- ═══════════════════════════════════════════════════════ --}}
                    <div class="lg:col-span-5 flex flex-col h-full bg-paper overflow-hidden min-h-0">
                        
                        {{-- Header Panel Kanan --}}
                        <div class="px-5 py-3 bg-white border-b border-border flex items-center justify-between shrink-0">
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-ink">Data Jamaah di Sistem</h4>
                                <p class="text-[11px] text-text-body">Bandingkan data yang terdaftar dengan foto dokumen asli di sebelah kiri.</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold"
                                  :class="currentDocStatus === 'valid' ? 'bg-status-success-bg text-status-success' : (currentDocStatus === 'ditolak' ? 'bg-status-danger-bg text-status-danger' : (currentDocStatus === 'menunggu_verifikasi' ? 'bg-status-warning-bg text-status-warning' : 'bg-sage text-text-body'))"
                                  x-text="currentDocStatus === 'valid' ? 'Terverifikasi Valid' : (currentDocStatus === 'ditolak' ? 'Ditolak' : (currentDocStatus === 'menunggu_verifikasi' ? 'Menunggu Verifikasi' : 'Belum Diunggah'))"></span>
                        </div>

                        {{-- Scrollable Data Area --}}
                        <div class="flex-1 overflow-y-auto p-5 space-y-4 min-h-0">

                            {{-- ══════════════════════════════════════════════ --}}
                            {{-- TAB KTP: DATA IDENTITAS KTP                    --}}
                            {{-- ══════════════════════════════════════════════ --}}
                            <template x-if="activeDoc === 'ktp'">
                                <div class="space-y-3.5">
                                    
                                    {{-- NIK Card Highlight --}}
                                    <div class="p-4 rounded-2xl bg-white border-2 border-primary/30 shadow-2xs space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nomor Induk Kependudukan (NIK)</span>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-status-success-bg text-status-success border border-status-success-border">✓ 16 Digit Angka</span>
                                        </div>
                                        <div class="flex items-center justify-between pt-1">
                                            <span class="text-xl font-mono font-extrabold text-ink tracking-wider" x-text="activeMember.nik"></span>
                                        </div>
                                    </div>

                                    {{-- Nama Lengkap Card --}}
                                    <div class="p-4 rounded-2xl bg-white border border-border space-y-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nama Lengkap Sesuai KTP</span>
                                        <span class="text-base font-bold text-ink block" x-text="activeMember.name"></span>
                                    </div>

                                    {{-- Tempat & Tanggal Lahir --}}
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Tempat Lahir</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.birth_place || '-'"></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Tanggal Lahir</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.birth_date || '-'"></span>
                                        </div>
                                    </div>

                                    {{-- Jenis Kelamin & Hubungan --}}
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Jenis Kelamin</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.gender || '-'"></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Hubungan Keluarga</span>
                                            <span class="text-xs font-semibold text-primary block mt-0.5" x-text="activeMember.relationship_label"></span>
                                        </div>
                                    </div>

                                    {{-- Pendidikan & Pekerjaan --}}
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Pendidikan Terakhir</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.last_education_label || '-'"></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Pekerjaan</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.occupation || '-'"></span>
                                        </div>
                                    </div>

                                    {{-- Vaksin COVID & Kondisi Kesehatan --}}
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Vaksin COVID-19</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.covid_vaccine_dose_label || '-'"></span>
                                        </div>
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Kondisi Kesehatan</span>
                                            <span class="text-xs font-semibold text-ink block mt-0.5" x-text="activeMember.medical_conditions_label || 'Tidak ada'"></span>
                                        </div>
                                    </div>

                                    {{-- Alamat --}}
                                    <div class="p-3.5 rounded-xl bg-white border border-border">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Alamat Tinggal</span>
                                        <span class="text-xs text-ink block mt-0.5 leading-relaxed" x-text="activeMember.address || '-'"></span>
                                    </div>

                                    {{-- Nomor Telepon / HP --}}
                                    <template x-if="activeMember.phone && activeMember.phone !== '-'">
                                        <div class="p-3.5 rounded-xl bg-white border border-border">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-text-body block">Nomor Telepon / WhatsApp</span>
                                            <span class="text-xs font-mono font-semibold text-ink block mt-0.5" x-text="activeMember.phone"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- ══════════════════════════════════════════════ --}}
                            {{-- TAB KK: DATA KELUARGA                         --}}
                            {{-- ══════════════════════════════════════════════ --}}
                            <template x-if="activeDoc === 'kk'">
                                <div class="space-y-3.5">
                                    <div class="p-4 rounded-2xl bg-white border border-border space-y-2">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nomor Kartu Keluarga (KK)</span>
                                        <span class="text-lg font-mono font-bold text-ink block" x-text="activeMember.kk_number || 'Tidak tercatat'"></span>
                                    </div>

                                    <div class="p-4 rounded-2xl bg-white border border-border space-y-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nama Anggota Jamaah</span>
                                        <span class="text-sm font-bold text-ink block" x-text="activeMember.name"></span>
                                        <span class="text-xs text-text-body block" x-text="'Hubungan dalam Rombongan: ' + activeMember.relationship_label"></span>
                                    </div>

                                    <div class="p-3.5 rounded-xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning leading-relaxed">
                                        <strong>Panduan Verifikasi KK:</strong> Pastikan nama jamaah dan hubungan keluarga pada rombongan sesuai dengan susunan anggota keluarga yang tercantum pada Kartu Keluarga asli.
                                    </div>
                                </div>
                            </template>

                            {{-- ══════════════════════════════════════════════ --}}
                            {{-- TAB PASPOR: DATA PASPOR                        --}}
                            {{-- ══════════════════════════════════════════════ --}}
                            <template x-if="activeDoc === 'passport'">
                                <div class="space-y-3.5">
                                    <div class="p-4 rounded-2xl bg-white border-2 border-primary/30 shadow-2xs space-y-2">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nomor Paspor</span>
                                        <span class="text-xl font-mono font-extrabold text-ink block tracking-wider" x-text="activeMember.passport_number || 'Belum diisi'"></span>
                                    </div>

                                    <div class="p-4 rounded-2xl bg-white border border-border space-y-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body">Nama Lengkap Jamaah</span>
                                        <span class="text-sm font-bold text-ink block" x-text="activeMember.name"></span>
                                    </div>

                                    <div class="p-3.5 rounded-xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning leading-relaxed">
                                        <strong>Panduan Verifikasi Paspor:</strong> Pastikan ejaan nama, tempat & tanggal lahir, serta masa berlaku paspor masih aktif minimal 6 bulan dari jadwal keberangkatan.
                                    </div>
                                </div>
                            </template>

                            {{-- ══════════════════════════════════════════════ --}}
                            {{-- TAB DOKUMEN LAIN (BUKU NIKAH / AKTA)           --}}
                            {{-- ══════════════════════════════════════════════ --}}
                            <template x-if="activeDoc === 'marriage' || activeDoc === 'birth'">
                                <div class="space-y-3.5">
                                    <div class="p-4 rounded-2xl bg-white border border-border space-y-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-text-body" x-text="activeDoc === 'marriage' ? 'Dokumen: Buku Nikah' : 'Dokumen: Akta Kelahiran'"></span>
                                        <span class="text-sm font-bold text-ink block" x-text="activeMember.name"></span>
                                        <div class="pt-2 border-t border-border mt-2 space-y-1">
                                            <span class="text-xs text-text-body block" x-text="'Status Pernikahan: ' + (activeMember.marital_status_label || 'Belum Menikah')"></span>
                                            <span class="text-xs text-text-body block" x-text="'Hubungan: ' + activeMember.relationship_label"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- Rejection Note if exists --}}
                            <template x-if="currentDocStatus === 'ditolak' && currentDocRejectionReason">
                                <div class="p-3.5 rounded-xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger space-y-1">
                                    <strong class="block text-status-danger">Catatan Penolakan Dokumen:</strong>
                                    <p x-text="currentDocRejectionReason"></p>
                                </div>
                            </template>

                        </div>

                        {{-- ══════════════════════════════════════════════════ --}}
                        {{-- 3. BOTTOM ACTION BAR DALAM SPLIT VIEWER            --}}
                        {{-- ══════════════════════════════════════════════════ --}}
                        <div class="p-4 bg-white border-t border-border shrink-0 space-y-3">
                            
                            {{-- STATUS DISPENSAI / FINAL --}}
                            <template x-if="currentDocStatus === 'valid'">
                                <div class="p-3 rounded-xl bg-status-success-bg border border-status-success-border text-xs text-status-success flex items-center justify-between">
                                    <span class="font-bold flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>✓ Dokumen Ini Telah Diverifikasi & Valid</span>
                                    </span>
                                    <span class="text-[11px] text-status-success" x-text="activeMember.verified_at"></span>
                                </div>
                            </template>

                            <template x-if="currentDocStatus === 'ditolak'">
                                <div class="p-3 rounded-xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger flex items-center justify-between">
                                    <span class="font-bold flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>✕ Dokumen Berstatus Ditolak (Menunggu Revisi Jamaah)</span>
                                    </span>
                                    <template x-if="currentDocVerifyUrl">
                                        <form :action="currentDocVerifyUrl" method="POST" class="inline-block"
                                              @submit="window.ZeinScrollPreserve && window.ZeinScrollPreserve.save('doc-card-' + activeMemberId + '-' + (activeDoc === 'ktp' || activeDoc === 'birth' || activeDoc === 'ijazah' ? 'identity' : activeDoc), { scrollY: savedScrollY })">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" 
                                                    class="px-3 py-1 rounded-lg bg-status-success hover:bg-status-success text-white text-[11px] font-bold transition-colors cursor-pointer">
                                                Setujui Dokumen Ini
                                            </button>
                                        </form>
                                    </template>
                                </div>
                            </template>

                            {{-- STATUS BELUM UNGGAH --}}
                            <template x-if="currentDocStatus === 'belum_unggah'">
                                <div class="p-3 rounded-xl bg-paper border border-border text-xs text-text-body text-center">
                                    Dokumen ini belum diunggah oleh jamaah.
                                </div>
                            </template>

                            {{-- STATUS PENDING: APPROVE & REJECT ACTIONS --}}
                            <template x-if="currentDocStatus === 'menunggu_verifikasi'">
                                <div>
                                    {{-- Default Action Buttons --}}
                                    <div x-show="!rejectMode" class="flex items-center justify-end gap-3">
                                        <button type="button" @click="rejectMode = true" 
                                                class="px-4 py-2.5 rounded-xl border border-status-danger-border bg-status-danger-bg text-status-danger hover:bg-status-danger-bg text-xs font-semibold transition-colors cursor-pointer flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            <span>Minta Perbaikan</span>
                                        </button>

                                        <form :action="currentDocVerifyUrl || activeMember.verify_url" method="POST" class="inline-block"
                                              @submit="window.ZeinScrollPreserve && window.ZeinScrollPreserve.save('doc-card-' + activeMemberId + '-' + (activeDoc === 'ktp' || activeDoc === 'birth' || activeDoc === 'ijazah' ? 'identity' : activeDoc), { scrollY: savedScrollY })">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" 
                                                    class="px-5 py-2.5 rounded-xl bg-status-success hover:bg-status-success text-white text-xs font-bold shadow-xs active:scale-[0.98] transition-all cursor-pointer flex items-center gap-1.5">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>Verifikasi & Setujui Dokumen</span>
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Rejection Form Drawer inside viewer --}}
                                    <div x-show="rejectMode" class="space-y-3">
                                        <form :action="currentDocVerifyUrl || activeMember.verify_url" method="POST" class="space-y-3"
                                              @submit="window.ZeinScrollPreserve && window.ZeinScrollPreserve.save('doc-card-' + activeMemberId + '-' + (activeDoc === 'ktp' || activeDoc === 'birth' || activeDoc === 'ijazah' ? 'identity' : activeDoc), { scrollY: savedScrollY })">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">

                                            <div>
                                                <label class="block text-[11px] font-bold text-status-danger uppercase tracking-wider mb-1">
                                                    Alasan / Catatan Penolakan <span class="text-status-danger">*</span>
                                                </label>
                                                <textarea name="rejection_reason" rows="2" required minlength="5" x-model="rejectionReason"
                                                          class="w-full px-3.5 py-2 rounded-xl border border-status-danger-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-status-danger/30/20 focus:border-status-danger"
                                                          placeholder="Contoh: Foto KTP buram, nomor NIK tidak terbaca jelas. Mohon unggah ulang foto yang lebih terang."></textarea>
                                            </div>

                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button" @click="rejectMode = false; rejectionReason = '';" 
                                                        class="px-3.5 py-1.5 rounded-lg border border-border-strong text-xs text-text-body hover:bg-sage cursor-pointer">
                                                    Batal
                                                </button>
                                                <button type="submit" 
                                                        class="px-4 py-1.5 rounded-lg bg-status-danger hover:bg-status-danger text-white text-xs font-bold transition-colors cursor-pointer">
                                                    Konfirmasi Penolakan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </template>

                        </div>

                    </div>

                </div>

            </div>
        </template>

        <!-- Modal Tolak Dokumen Keberangkatan -->
        <template x-teleport="body">
            <div x-show="departureRejectModal" x-cloak 
                 class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/70 backdrop-blur-xs">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 border border-status-danger animate-in fade-in zoom-in-95 duration-150">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-ink">Tolak / Minta Perbaikan Dokumen</h3>
                            <p class="text-xs text-text-body" x-text="'Dokumen: ' + departureRejectDocName"></p>
                        </div>
                    </div>

                    @if($registration->status === \App\Models\Registration::STATUS_BERANGKAT)
                        <div class="p-3 rounded-xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-status-warning shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span class="leading-relaxed"><strong>Perhatian Mode Koreksi:</strong> Membatalkan/menolak dokumen yang sebelumnya valid ini akan secara otomatis mengembalikan status pendaftaran jamaah dari <em>"Siap Berangkat"</em> kembali ke tahap <em>"Kelengkapan Dokumen Keberangkatan"</em>.</span>
                        </div>
                    @endif

                    <form :action="departureRejectAction" method="POST" class="space-y-4"
                          @submit="window.ZeinScrollPreserve && window.ZeinScrollPreserve.save(departureRejectCardId, { scrollY: savedScrollY })">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <div>
                            <label class="block text-xs font-bold text-ink mb-1.5">
                                Alasan Penolakan / Koreksi <span class="text-status-danger">*</span>
                            </label>
                            <textarea name="rejection_reason" rows="3" required minlength="5" x-model="departureRejectReason"
                                      class="w-full px-3 py-2 border border-status-danger-border rounded-xl text-xs text-ink focus:outline-none focus:ring-2 focus:ring-status-danger/30/20 focus:border-status-danger placeholder:text-text-muted"
                                      placeholder="Contoh: File scan dokumen buram atau tidak terbaca jelas. Harap unggah ulang file yang jelas."></textarea>
                            <p class="text-[10px] text-text-body mt-1">Alasan penolakan akan ditampilkan kepada jamaah agar dapat mengunggah ulang dokumen yang benar.</p>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-border">
                            <button type="button" @click="closeDepartureReject()" 
                                    class="px-4 py-2 text-xs font-medium rounded-xl border border-border-strong text-text-body hover:bg-paper transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 text-xs font-bold rounded-xl bg-status-danger hover:bg-status-danger text-white shadow-sm transition-colors cursor-pointer">
                                Konfirmasi Penolakan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Modal Konfirmasi Tandai Perjalanan Selesai -->
        <template x-teleport="body">
            <div x-show="completeModal" x-cloak 
                 class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/70 backdrop-blur-xs">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 border border-border animate-in fade-in zoom-in-95 duration-150">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-ink">Tandai Perjalanan Selesai</h3>
                            <p class="text-xs text-text-body">Booking: {{ $registration->registration_number }}</p>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs text-text-body">
                        <p>
                            Apakah Anda yakin ingin menandai pendaftaran jamaah <span class="font-bold text-ink">{{ $registration->members->first()?->name ?? $registration->user?->name ?? 'Jamaah' }}</span> ({{ $registration->members->count() }} orang) sebagai <strong class="text-primary">"Selesai"</strong> (Tahap 9)?
                        </p>
                        <p class="bg-sage p-3 rounded-xl border border-border text-ink">
                            Status pendaftaran akan diarsipkan sebagai tuntas. Jamaah tidak lagi dihitung sebagai jamaah aktif di dashboard operasional, dan riwayat penyelesaian akan dicatat pada audit log.
                        </p>
                    </div>

                    <form action="{{ route('admin.registrations.complete', $registration) }}" method="POST">
                        @csrf
                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-border">
                            <button type="button" @click="completeModal = false" 
                                    class="px-4 py-2 text-xs font-medium rounded-xl border border-border-strong text-text-body hover:bg-paper transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 text-xs font-bold rounded-xl bg-primary hover:bg-primary-hover text-white shadow-xs transition-colors cursor-pointer">
                                Ya, Tandai Selesai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        {{-- Modal Catat Pembayaran Langsung (Admin) --}}
        @include('admin.registrations.partials.payment-modal')

    </div>

</x-layouts.admin>
