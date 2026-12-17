{{--
    Partial: Dokumen Saya (Checklist Lengkap Kelompok A + Kelompok B)
    
    Variabel yang diharapkan:
    - $registration (App\Models\Registration)
    - $documentsSummary (array dari DocumentRequirementService::getDocumentsSummary())
    
    Ditampilkan SEJAK TAHAP 1 pendaftaran, bukan menunggu Tahap 7.
--}}

@php
    $registration = $registration ?? null;
    if ($registration && !isset($documentsSummary)) {
        $documentsSummary = app(\App\Services\DocumentRequirementService::class)->getDocumentsSummary($registration);
    }
@endphp

@if(isset($documentsSummary) && $registration)
@php
    $currentStep = $registration->step_number;
    $groupA = $documentsSummary['group_a'];
    $groupB = $documentsSummary['group_b'];
    $membersData = $documentsSummary['members_data'];
    // Pendaftaran yang sudah dibatalkan/selesai tidak boleh menampilkan tombol upload dokumen.
    $isRegistrationLocked = in_array($registration->status, [\App\Models\Registration::STATUS_SELESAI, \App\Models\Registration::STATUS_DIBATALKAN], true);
@endphp

<div class="bg-white rounded-2xl border border-border p-6 sm:p-8 shadow-xs space-y-6" id="dokumen-saya-section">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-border">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-primary text-white">
                    <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Dokumen Saya
                </span>
                @if($groupA['is_all_valid'] && $groupB['is_all_valid'])
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-status-success-bg text-status-success border border-status-success-border flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span>Seluruh Dokumen Lengkap & Valid</span>
                    </span>
                @endif
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-ink">Checklist Dokumen Jamaah</h3>
            <p class="text-xs sm:text-sm text-text-body">
                Unggah semua berkas persyaratan untuk setiap calon jamaah. Dokumen dapat dilengkapi kapan saja sejak pendaftaran.
            </p>
        </div>
    </div>

    {{-- ═══════ LOOP PER ANGGOTA JAMAAH ═══════ --}}
    @foreach($membersData as $mIndex => $item)
        @php
            $mem = $item['member'];
            $docsA = $item['docs_a'];
            $docsB = $item['docs_b'];
            $stageOneComplete = $item['stage_one_complete'];
            $stageSevenComplete = $item['stage_seven_complete'];
        @endphp
        <div class="p-5 sm:p-6 rounded-2xl border border-border bg-white space-y-6" x-data="{
            showDocsA: sessionStorage.getItem('jamaah_docs_a_{{ $mem->id }}') !== null ? sessionStorage.getItem('jamaah_docs_a_{{ $mem->id }}') === 'true' : true,
            showDocsB: sessionStorage.getItem('jamaah_docs_b_{{ $mem->id }}') !== null ? sessionStorage.getItem('jamaah_docs_b_{{ $mem->id }}') === 'true' : true,
            toggleDocsA() {
                this.showDocsA = !this.showDocsA;
                sessionStorage.setItem('jamaah_docs_a_{{ $mem->id }}', this.showDocsA);
            },
            toggleDocsB() {
                this.showDocsB = !this.showDocsB;
                sessionStorage.setItem('jamaah_docs_b_{{ $mem->id }}', this.showDocsB);
            }
        }">
            
            {{-- Header Anggota --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-border">
                <div class="flex items-center gap-3.5 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold shrink-0 shadow-xs">
                        {{ $mIndex + 1 }}
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-sm sm:text-base font-bold text-ink truncate">{{ $mem->name }}</h4>
                        <span class="text-xs text-text-body block truncate mt-0.5">
                            {{ $mem->relationship_label }} &bull; Status: {{ $mem->marital_status_label }} &bull; NIK: <span class="font-mono font-bold text-ink">{{ $mem->nik ?? '-' }}</span>
                        </span>
                        @if($mem->last_education || $mem->occupation || $mem->covid_vaccine_dose || !empty($mem->medical_conditions_labels))
                            <span class="text-[11px] text-text-body block mt-0.5">
                                @if($mem->last_education) Pendidikan: <strong class="text-ink">{{ $mem->last_education_label }}</strong> &bull; @endif
                                @if($mem->occupation) Pekerjaan: <strong class="text-ink">{{ $mem->occupation }}</strong> &bull; @endif
                                @if($mem->covid_vaccine_dose) Vaksin COVID: <strong class="text-ink">{{ $mem->covid_vaccine_dose_label }}</strong> &bull; @endif
                                @if(!empty($mem->medical_conditions_labels)) Kondisi: <strong class="text-ink">{{ implode(', ', $mem->medical_conditions_labels) }}</strong> @else Kondisi: <strong class="text-ink">Tidak ada</strong> @endif
                            </span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('documents.registration-form', ['registration' => $registration, 'member' => $mem]) }}"
                       target="_blank" rel="noopener"
                       title="Lihat preview Formulir Pendaftaran Umrah yang sudah terisi data peserta"
                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold text-primary bg-sage border border-primary/30 hover:bg-border transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Lihat Formulir</span>
                    </a>
                    @if($mem->hasPendingCancellation())
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-warning animate-pulse"></span>
                            <span>Pengajuan Pembatalan: Menunggu Validasi</span>
                        </span>
                    @elseif($mem->isCancelled())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                            <span>Jamaah Dibatalkan</span>
                        </span>
                    @endif
                    @if($stageOneComplete)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-status-success-bg text-status-success border border-status-success-border">✓ Tahap 1 Lengkap</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">○ Tahap 1 Wajib</span>
                    @endif
                    @if($stageSevenComplete)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-status-success-bg text-status-success border border-status-success-border">✓ Tahap 7 Lengkap</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-white text-text-body border border-border">○ Tahap 7 Keberangkatan</span>
                    @endif
                </div>
            </div>

            {{-- ═══════ SECTION A: Dokumen Wajib Sekarang (Kelompok A) ═══════ --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <button type="button" @click="toggleDocsA()" class="flex items-center justify-between w-full p-3.5 sm:p-4 rounded-2xl bg-white border border-border hover:border-primary/40 hover:bg-white/80 transition-all cursor-pointer group shadow-2xs">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl {{ $stageOneComplete ? 'bg-status-success text-white shadow-xs' : 'bg-status-warning text-white shadow-xs' }} flex items-center justify-center shrink-0">
                                @if($stageOneComplete)
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                @else
                                    <svg class="w-4.5 h-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </span>
                            <div class="text-left">
                                <span class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider block">
                                    Dokumen Wajib Sekarang
                                </span>
                                <span class="text-[11px] sm:text-xs text-text-body block font-medium">
                                    Wajib untuk Tahap 1 — Pendaftaran & Verifikasi Berkas Awal
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[11px] sm:text-xs font-bold {{ $stageOneComplete ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border' }} px-3 py-1 rounded-full border">
                                {{ $stageOneComplete ? '✓ Lengkap' : 'Wajib untuk Tahap 1' }}
                            </span>
                            <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center text-text-body group-hover:bg-border transition-colors">
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showDocsA ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </button>
                </div>

                <div x-show="showDocsA" x-collapse class="space-y-4">
                    @if(!$stageOneComplete && $currentStep <= 1)
                        <div class="p-3.5 sm:p-4 rounded-2xl bg-status-warning-bg/90 border border-status-warning-border text-xs text-status-warning space-y-1 leading-relaxed">
                            <div class="font-bold flex items-center gap-2 text-status-warning text-xs sm:text-sm">
                                <svg class="w-4.5 h-4.5 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                                <span>Harus lengkap & valid untuk melanjutkan ke tahap verifikasi dan pembayaran DP.</span>
                            </div>
                            <p class="pl-6.5 text-text-body">
                                Kartu Keluarga dan salah satu berkas identitas (KTP atau Akta/Ijazah) harus terunggah dengan jelas dan terbaca.
                            </p>
                        </div>
                    @endif

                    @php
                        // Filter dokumen reguler Kelompok A (seperti KK)
                        $regularDocs = $docsA->where(fn($d) => empty($d['group']) || $d['group'] !== 'identity');

                        $docReqService = app(\App\Services\DocumentRequirementService::class);

                        // Ambil tipe dokumen identitas untuk slot terpadu dari cache per-request
                        $allIdentityTypes = $docReqService->getDocumentTypes()
                            ->whereIn('code', [
                                \App\Models\DocumentType::CODE_KTP,
                                \App\Models\DocumentType::CODE_AKTA_LAHIR,
                                \App\Models\DocumentType::CODE_IJAZAH,
                            ])
                            ->keyBy('code');

                        $memberAllDocs = $mem->relationLoaded('documents')
                            ? $mem->documents
                            : $mem->documents()->with('documentType')->get();

                        $ktpType = $allIdentityTypes[\App\Models\DocumentType::CODE_KTP] ?? null;
                        $aktaType = $allIdentityTypes[\App\Models\DocumentType::CODE_AKTA_LAHIR] ?? null;
                        $ijazahType = $allIdentityTypes[\App\Models\DocumentType::CODE_IJAZAH] ?? null;

                        $ktpDoc = $ktpType ? $docReqService->getOrSyncMemberDocument($mem, $ktpType, $memberAllDocs) : null;
                        $aktaDoc = $aktaType ? $docReqService->getOrSyncMemberDocument($mem, $aktaType, $memberAllDocs) : null;
                        $ijazahDoc = $ijazahType ? $docReqService->getOrSyncMemberDocument($mem, $ijazahType, $memberAllDocs) : null;

                        $hasUploadedKtp = (bool) ($ktpDoc && !empty($ktpDoc->file_path));
                        $hasUploadedAkta = (bool) ($aktaDoc && !empty($aktaDoc->file_path));
                        $hasUploadedIjazah = (bool) ($ijazahDoc && !empty($ijazahDoc->file_path));

                        $ktpStatus = $hasUploadedKtp ? ($ktpDoc->isValid() ? 'valid' : ($ktpDoc->isRejected() ? 'ditolak' : 'menunggu_verifikasi')) : 'belum_unggah';
                        $aktaStatus = $hasUploadedAkta ? ($aktaDoc->isValid() ? 'valid' : ($aktaDoc->isRejected() ? 'ditolak' : 'menunggu_verifikasi')) : 'belum_unggah';
                        $ijazahStatus = $hasUploadedIjazah ? ($ijazahDoc->isValid() ? 'valid' : ($ijazahDoc->isRejected() ? 'ditolak' : 'menunggu_verifikasi')) : 'belum_unggah';

                        $initialChoice = '';
                        if (!$mem->has_ktp) {
                            if ($hasUploadedAkta) {
                                $initialChoice = 'AKTA_LAHIR';
                            } elseif ($hasUploadedIjazah) {
                                $initialChoice = 'IJAZAH';
                            }
                        }

                        $hasSubmittedIdentity = ($mem->has_ktp && $hasUploadedKtp) || (!$mem->has_ktp && ($hasUploadedAkta || $hasUploadedIjazah));
                        $isIdentityValid = ($mem->has_ktp && $ktpStatus === 'valid') || (!$mem->has_ktp && ($aktaStatus === 'valid' || $ijazahStatus === 'valid'));
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                        {{-- Dokumen Reguler (KK) --}}
                        @foreach($regularDocs as $docItem)
                            @include('jamaah.partials.document-card', ['docItem' => $docItem, 'mem' => $mem, 'registration' => $registration])
                        @endforeach

                        {{-- ═══════════════════════════════════════════════════════════════ --}}
                        {{-- DETAIL UI SLOT: KTP / Akta Kelahiran / Ijazah (Pilih Salah Satu)  --}}
                        {{-- ═══════════════════════════════════════════════════════════════ --}}
                        <div x-data="{
                            hasKtp: {{ $mem->has_ktp ? 'true' : 'false' }},
                            selectedReplacement: '{{ $initialChoice }}',
                            toggleHasKtp(checked) {
                                this.hasKtp = !checked;
                                // Sinkronisasi status has_ktp ke server secara async
                                fetch('{{ route('members.update-has-ktp', $mem) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({ has_ktp: this.hasKtp })
                                }).catch(() => {});
                            }
                        }" class="bg-white rounded-2xl border border-border/90 p-4 sm:p-5 flex flex-col justify-between space-y-3.5 md:col-span-1 shadow-2xs">

                            {{-- Header Slot Identitas & Checkbox 'Saya belum memiliki KTP' --}}
                            <div class="space-y-2.5 pb-3 border-b border-sage">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="space-y-0.5">
                                        <h5 class="text-sm font-bold text-ink leading-snug flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                                            <span>Dokumen Identitas Diri</span>
                                        </h5>
                                        <p class="text-xs text-text-body leading-relaxed">
                                            Wajib valid salah satu: <strong>KTP</strong> (jika punya) ATAU <strong>Akta Kelahiran/Ijazah</strong> (jika belum punya KTP).
                                        </p>
                                    </div>
                                    <span class="text-[10px] font-bold text-status-danger bg-status-danger-bg px-2 py-0.5 rounded-md border border-status-danger-border/60 shrink-0">*Wajib</span>
                                </div>

                                {{-- Checkbox Saya Belum Memiliki KTP (Hanya jika belum diajukan) --}}
                                @if(!$hasSubmittedIdentity)
                                    <div class="pt-0.5">
                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs text-text-body bg-status-warning-bg hover:bg-status-warning-bg/80 px-3 py-2 rounded-xl border border-status-warning-border transition-colors w-full sm:w-auto">
                                            <input type="checkbox" :checked="!hasKtp" @change="toggleHasKtp($event.target.checked)" class="rounded border-status-warning-border text-primary focus:ring-primary h-4 w-4 cursor-pointer">
                                            <span class="font-semibold text-status-warning">Saya belum memiliki KTP</span>
                                        </label>
                                    </div>
                                @else
                                    <div class="pt-0.5">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-text-body bg-white border border-border-strong">
                                            <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Pilihan identitas terkunci: <strong>{{ $mem->has_ktp ? 'KTP' : ($initialChoice === 'IJAZAH' ? 'Ijazah' : 'Akta Kelahiran') }}</strong></span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- ───────────────────────────────────────────────────────── --}}
                            {{-- DEFAULT: AREA UPLOAD KTP (Saat Checkbox TIDAK Dicentang)   --}}
                            {{-- ───────────────────────────────────────────────────────── --}}
                            <div x-show="hasKtp" x-transition class="space-y-3">
                                @if($ktpType)
                                    <div id="jamaah-doc-{{ $mem->id }}-ktp" class="p-3.5 sm:p-4 rounded-xl border {{ $ktpStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/30' : ($ktpStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20' : ($ktpStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/20' : 'border-border bg-white')) }} space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs sm:text-sm font-bold text-ink">{{ $ktpType->name }}</span>
                                            @include('jamaah.partials.document-status-badge', ['status' => $ktpStatus])
                                        </div>
                                        <p class="text-xs text-text-body leading-relaxed">{{ $ktpType->description }}</p>

                                        @if($ktpStatus === 'ditolak' && $ktpDoc?->rejection_reason)
                                            <div class="p-3 rounded-lg bg-status-danger-bg border border-status-danger-border text-xs text-status-danger">
                                                <span class="font-bold">Alasan Penolakan:</span> {{ $ktpDoc->rejection_reason }}
                                            </div>
                                        @endif

                                        @if($ktpDoc && $ktpDoc->file_url)
                                            <div class="flex items-center gap-1.5">
                                                @if($ktpDoc->is_pdf)
                                                    <button type="button" @click="window.openPdfViewer('{{ $ktpDoc->file_url }}', '{{ $ktpType->name }} — {{ $mem->name }}', '{{ $ktpDoc->download_url }}')"
                                                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all cursor-pointer">
                                                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat PDF KTP</span>
                                                    </button>
                                                @else
                                                    <a href="{{ $ktpDoc->file_url }}" target="_blank"
                                                       class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all">
                                                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat Foto KTP</span>
                                                    </a>
                                                @endif
                                                <a href="{{ $ktpDoc->download_url }}" download title="Unduh KTP"
                                                   class="inline-flex items-center justify-center p-2 rounded-xl text-text-body bg-white hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                </a>
                                            </div>
                                        @endif

                                        @if((!$ktpDoc || $ktpStatus === 'ditolak') && !$isRegistrationLocked)
                                            <form method="POST" action="{{ route('members.documents.upload', [$mem, $ktpType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-ktp">
                                                @csrf
                                                <x-file-input max-size-kb="10240" label="Pilih Dokumen" input-label="Dokumen" error-key="file" name="file" required accept=".jpg,.jpeg,.png,.webp" />
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $ktpStatus === 'ditolak' ? 'bg-status-danger hover:bg-status-danger' : 'bg-status-success hover:bg-status-success' }} transition-all cursor-pointer shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                                    <span>{{ $ktpStatus === 'ditolak' ? 'Unggah Ulang KTP' : 'Unggah Foto KTP' }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            {{-- ───────────────────────────────────────────────────────── --}}
                            {{-- SAAT CHECKBOX DICENTANG: AREA DOKUMEN PENGGANTI           --}}
                            {{-- ───────────────────────────────────────────────────────── --}}
                            <div x-show="!hasKtp" x-transition class="space-y-3.5">
                                
                                @if(!$hasSubmittedIdentity)
                                    {{-- Dropdown Pilih Dokumen Pengganti (hanya sebelum diajukan) --}}
                                    <div>
                                        <label class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                                            Pilih dokumen pengganti: <span class="text-status-danger">*</span>
                                        </label>
                                        <select x-model="selectedReplacement"
                                                class="w-full px-3.5 py-2.5 rounded-xl border border-border-strong bg-white text-xs font-semibold text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                            <option value="">-- Pilih Dokumen --</option>
                                            <option value="AKTA_LAHIR">Akta Kelahiran (Prioritas Utama)</option>
                                            <option value="IJAZAH">Ijazah (Cadangan Kedua)</option>
                                        </select>
                                    </div>

                                    {{-- Placeholder jika belum memilih opsi --}}
                                    <div x-show="!selectedReplacement" class="p-3.5 rounded-xl bg-status-warning-bg/80 border border-status-warning-border text-center text-xs text-status-warning leading-relaxed font-medium">
                                        Silakan pilih salah satu opsi dokumen pengganti di atas untuk mengunggah berkas.
                                    </div>
                                @endif

                                {{-- Area Upload Akta Kelahiran --}}
                                @if(!$hasSubmittedIdentity || $initialChoice === 'AKTA_LAHIR')
                                    <div x-show="selectedReplacement === 'AKTA_LAHIR'" x-transition>
                                        @if($aktaType)
                                            <div id="jamaah-doc-{{ $mem->id }}-akta" class="p-3.5 sm:p-4 rounded-xl border {{ $aktaStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/30' : ($aktaStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20' : ($aktaStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/20' : 'border-border bg-white')) }} space-y-2.5">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="text-xs sm:text-sm font-bold text-ink">{{ $aktaType->name }}</span>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-primary-light text-primary ml-1">Prioritas Utama</span>
                                                    </div>
                                                    @include('jamaah.partials.document-status-badge', ['status' => $aktaStatus])
                                                </div>
                                                <p class="text-xs text-text-body leading-relaxed">{{ $aktaType->description }}</p>

                                                @if($aktaStatus === 'ditolak' && $aktaDoc?->rejection_reason)
                                                    <div class="p-3 rounded-lg bg-status-danger-bg border border-status-danger-border text-xs text-status-danger">
                                                        <span class="font-bold">Alasan Penolakan:</span> {{ $aktaDoc->rejection_reason }}
                                                    </div>
                                                @endif

                                                @if($aktaDoc && $aktaDoc->file_url)
                                                    <div class="flex items-center gap-1.5">
                                                        @if($aktaDoc->is_pdf)
                                                            <button type="button" @click="window.openPdfViewer('{{ $aktaDoc->file_url }}', '{{ $aktaType->name }} — {{ $mem->name }}', '{{ $aktaDoc->download_url }}')"
                                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all cursor-pointer">
                                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat PDF Akta Kelahiran</span>
                                                            </button>
                                                        @else
                                                            <a href="{{ $aktaDoc->file_url }}" target="_blank"
                                                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all">
                                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat Berkas Akta Kelahiran</span>
                                                            </a>
                                                        @endif
                                                        <a href="{{ $aktaDoc->download_url }}" download title="Unduh Akta Kelahiran"
                                                           class="inline-flex items-center justify-center p-2 rounded-xl text-text-body bg-white hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @endif

                                                @if((!$aktaDoc || $aktaStatus === 'ditolak') && !$isRegistrationLocked)
                                                    <form method="POST" action="{{ route('members.documents.upload', [$mem, $aktaType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-akta">
                                                        @csrf
                                                        <x-file-input max-size-kb="10240" label="Pilih Dokumen" input-label="Dokumen" error-key="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $aktaStatus === 'ditolak' ? 'bg-status-danger hover:bg-status-danger' : 'bg-status-success hover:bg-status-success' }} transition-all cursor-pointer shadow-2xs">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                                            <span>{{ $aktaStatus === 'ditolak' ? 'Unggah Ulang Akta Kelahiran' : 'Unggah Akta Kelahiran' }}</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                {{-- Area Upload Ijazah --}}
                                @if(!$hasSubmittedIdentity || $initialChoice === 'IJAZAH')
                                    <div x-show="selectedReplacement === 'IJAZAH'" x-transition>
                                        @if($ijazahType)
                                            <div id="jamaah-doc-{{ $mem->id }}-ijazah" class="p-3.5 sm:p-4 rounded-xl border {{ $ijazahStatus === 'valid' ? 'border-status-success-border bg-status-success-bg/30' : ($ijazahStatus === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20' : ($ijazahStatus === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/20' : 'border-border bg-white')) }} space-y-2.5">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="text-xs sm:text-sm font-bold text-ink">{{ $ijazahType->name }}</span>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-white text-text-body ml-1">Cadangan Kedua</span>
                                                    </div>
                                                    @include('jamaah.partials.document-status-badge', ['status' => $ijazahStatus])
                                                </div>
                                                <p class="text-xs text-text-body leading-relaxed">{{ $ijazahType->description }}</p>

                                                @if($ijazahStatus === 'ditolak' && $ijazahDoc?->rejection_reason)
                                                    <div class="p-3 rounded-lg bg-status-danger-bg border border-status-danger-border text-xs text-status-danger">
                                                        <span class="font-bold">Alasan Penolakan:</span> {{ $ijazahDoc->rejection_reason }}
                                                    </div>
                                                @endif

                                                @if($ijazahDoc && $ijazahDoc->file_url)
                                                    <div class="flex items-center gap-1.5">
                                                        @if($ijazahDoc->is_pdf)
                                                            <button type="button" @click="window.openPdfViewer('{{ $ijazahDoc->file_url }}', '{{ $ijazahType->name }} — {{ $mem->name }}', '{{ $ijazahDoc->download_url }}')"
                                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all cursor-pointer">
                                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat PDF Ijazah</span>
                                                            </button>
                                                        @else
                                                            <a href="{{ $ijazahDoc->file_url }}" target="_blank"
                                                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all">
                                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat Berkas Ijazah</span>
                                                            </a>
                                                        @endif
                                                        <a href="{{ $ijazahDoc->download_url }}" download title="Unduh Ijazah"
                                                           class="inline-flex items-center justify-center p-2 rounded-xl text-text-body bg-white hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @endif

                                                @if((!$ijazahDoc || $ijazahStatus === 'ditolak') && !$isRegistrationLocked)
                                                    <form method="POST" action="{{ route('members.documents.upload', [$mem, $ijazahType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-ijazah">
                                                        @csrf
                                                        <x-file-input max-size-kb="10240" label="Pilih Dokumen" input-label="Dokumen" error-key="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $ijazahStatus === 'ditolak' ? 'bg-status-danger hover:bg-status-danger' : 'bg-status-success hover:bg-status-success' }} transition-all cursor-pointer shadow-2xs">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                                            <span>{{ $ijazahStatus === 'ditolak' ? 'Unggah Ulang Ijazah' : 'Unggah Ijazah' }}</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════ SECTION B: Dokumen Persiapan Keberangkatan (Kelompok B) ═══════ --}}
            <div class="space-y-4 pt-4 border-t border-border">
                <div class="flex items-center justify-between">
                    <button type="button" @click="toggleDocsB()" class="flex items-center justify-between w-full p-3.5 sm:p-4 rounded-2xl bg-white border border-border hover:border-primary/40 hover:bg-white/80 transition-all cursor-pointer group shadow-2xs">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl {{ $stageSevenComplete ? 'bg-status-success text-white shadow-xs' : 'bg-ink text-white shadow-xs' }} flex items-center justify-center shrink-0">
                                @if($stageSevenComplete)
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                @else
                                    <svg class="w-4.5 h-4.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                @endif
                            </span>
                            <div class="text-left">
                                <span class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider block">
                                    Dokumen Persiapan Keberangkatan
                                </span>
                                <span class="text-[11px] sm:text-xs text-text-body block font-medium">
                                    Boleh diunggah kapan saja &bull; Wajib sebelum keberangkatan (Tahap 7)
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[11px] sm:text-xs font-bold {{ $stageSevenComplete ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-text-body bg-white border-border' }} px-3 py-1 rounded-full border">
                                {{ $stageSevenComplete ? '✓ Lengkap' : 'Wajib sebelum keberangkatan' }}
                            </span>
                            <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center text-text-body group-hover:bg-border transition-colors">
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showDocsB ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </button>
                </div>

                <div x-show="showDocsB" x-collapse class="space-y-4">
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-white border border-border text-xs text-ink space-y-1 leading-relaxed">
                        <div class="font-bold flex items-center gap-2 text-ink text-xs sm:text-sm">
                            <svg class="w-4.5 h-4.5 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                            <span>Informasi Dokumen Persiapan Keberangkatan</span>
                        </div>
                        <p class="pl-6.5 text-text-body">
                            Boleh diunggah kapan saja (opsional sekarang, wajib sebelum keberangkatan). Jika sudah memiliki dokumen ini, sangat dianjurkan untuk langsung diunggah agar proses persiapan lebih cepat.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        @foreach($docsB as $docItem)
                            @include('jamaah.partials.document-card', ['docItem' => $docItem, 'mem' => $mem, 'registration' => $registration])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endif
