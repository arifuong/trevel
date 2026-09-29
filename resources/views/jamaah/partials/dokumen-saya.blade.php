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
@endphp

<div class="bg-white rounded-3xl border border-[#E0E7DC] p-6 sm:p-8 shadow-xs space-y-6" id="dokumen-saya-section">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E0E7DC]">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#1B3B2B] text-white">
                    <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Dokumen Saya
                </span>
                @if($groupA['is_all_valid'] && $groupB['is_all_valid'])
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span>Seluruh Dokumen Lengkap & Valid</span>
                    </span>
                @endif
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-[#12271E]">Checklist Dokumen Jamaah</h3>
            <p class="text-xs sm:text-sm text-[#526057]">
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
        <div class="p-5 sm:p-6 rounded-2xl border border-[#E0E7DC] bg-[#F8FAF7] space-y-6" x-data="{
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
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E0E7DC]">
                <div class="flex items-center gap-3.5 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-[#1B3B2B] text-white flex items-center justify-center text-xs font-bold shrink-0 shadow-xs">
                        {{ $mIndex + 1 }}
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-sm sm:text-base font-bold text-[#12271E] truncate">{{ $mem->name }}</h4>
                        <span class="text-xs text-[#526057] block truncate mt-0.5">
                            {{ $mem->relationship_label }} &bull; Status: {{ $mem->marital_status_label }} &bull; NIK: <span class="font-mono font-bold text-[#12271E]">{{ $mem->nik ?? '-' }}</span>
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @if($mem->hasPendingCancellation())
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                            <span>Pengajuan Pembatalan: Menunggu Validasi</span>
                        </span>
                    @elseif($mem->isCancelled())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-300">
                            <span>Jamaah Dibatalkan</span>
                        </span>
                    @endif
                    @if($stageOneComplete)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">✓ Tahap 1 Lengkap</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">○ Tahap 1 Wajib</span>
                    @endif
                    @if($stageSevenComplete)
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">✓ Tahap 7 Lengkap</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-600 border border-gray-200">○ Tahap 7 Keberangkatan</span>
                    @endif
                </div>
            </div>

            {{-- ═══════ SECTION A: Dokumen Wajib Sekarang (Kelompok A) ═══════ --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <button type="button" @click="toggleDocsA()" class="flex items-center justify-between w-full p-3.5 sm:p-4 rounded-2xl bg-white border border-[#E0E7DC] hover:border-[#1B3B2B]/40 hover:bg-white/80 transition-all cursor-pointer group shadow-2xs">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl {{ $stageOneComplete ? 'bg-emerald-600 text-white shadow-xs' : 'bg-amber-500 text-white shadow-xs' }} flex items-center justify-center shrink-0">
                                @if($stageOneComplete)
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                @else
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </span>
                            <div class="text-left">
                                <span class="text-xs sm:text-sm font-bold text-[#12271E] uppercase tracking-wider block">
                                    Dokumen Wajib Sekarang
                                </span>
                                <span class="text-[11px] sm:text-xs text-[#526057] block font-medium">
                                    Wajib untuk Tahap 1 — Pendaftaran & Verifikasi Berkas Awal
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[11px] sm:text-xs font-bold {{ $stageOneComplete ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-amber-800 bg-amber-50 border-amber-200' }} px-3 py-1 rounded-full border">
                                {{ $stageOneComplete ? '✓ Lengkap' : 'Wajib untuk Tahap 1' }}
                            </span>
                            <div class="w-6 h-6 rounded-full bg-[#EFF3EB] flex items-center justify-center text-[#526057] group-hover:bg-[#E0E7DC] transition-colors">
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showDocsA ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </button>
                </div>

                <div x-show="showDocsA" x-collapse class="space-y-4">
                    @if(!$stageOneComplete && $currentStep <= 1)
                        <div class="p-3.5 sm:p-4 rounded-2xl bg-amber-50/90 border border-amber-200 text-xs text-amber-950 space-y-1 leading-relaxed">
                            <div class="font-bold flex items-center gap-2 text-amber-900 text-xs sm:text-sm">
                                <svg class="w-4.5 h-4.5 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                                <span>Harus lengkap & valid untuk melanjutkan ke tahap verifikasi dan pembayaran DP.</span>
                            </div>
                            <p class="pl-6.5 text-[#526057]">
                                Kartu Keluarga dan salah satu berkas identitas (KTP atau Akta/Ijazah) harus terunggah dengan jelas dan terbaca.
                            </p>
                        </div>
                    @endif

                    @php
                        // Filter dokumen reguler Kelompok A (seperti KK)
                        $regularDocs = $docsA->where(fn($d) => empty($d['group']) || $d['group'] !== 'identity');

                        // Ambil tipe dokumen identitas untuk slot terpadu
                        $allIdentityTypes = \App\Models\DocumentType::whereIn('code', [
                            \App\Models\DocumentType::CODE_KTP,
                            \App\Models\DocumentType::CODE_AKTA_LAHIR,
                            \App\Models\DocumentType::CODE_IJAZAH,
                        ])->get()->keyBy('code');

                        $docReqService = app(\App\Services\DocumentRequirementService::class);
                        $memberAllDocs = $mem->documents()->with('documentType')->get();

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
                        }" class="bg-white rounded-2xl border border-blue-200/90 p-4 sm:p-5 flex flex-col justify-between space-y-3.5 md:col-span-1 shadow-2xs">

                            {{-- Header Slot Identitas & Checkbox 'Saya belum memiliki KTP' --}}
                            <div class="space-y-2.5 pb-3 border-b border-[#EFF3EB]">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="space-y-0.5">
                                        <h5 class="text-sm font-bold text-[#12271E] leading-snug flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                                            <span>Dokumen Identitas Diri</span>
                                        </h5>
                                        <p class="text-xs text-[#526057] leading-relaxed">
                                            Wajib valid salah satu: <strong>KTP</strong> (jika punya) ATAU <strong>Akta Kelahiran/Ijazah</strong> (jika belum punya KTP).
                                        </p>
                                    </div>
                                    <span class="text-[10px] font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-md border border-red-200/60 shrink-0">*Wajib</span>
                                </div>

                                {{-- Checkbox Saya Belum Memiliki KTP (Hanya jika belum diajukan) --}}
                                @if(!$hasSubmittedIdentity)
                                    <div class="pt-0.5">
                                        <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs text-[#526057] bg-amber-50 hover:bg-amber-100/80 px-3 py-2 rounded-xl border border-amber-200 transition-colors w-full sm:w-auto">
                                            <input type="checkbox" :checked="!hasKtp" @change="toggleHasKtp($event.target.checked)" class="rounded border-amber-400 text-[#1B3B2B] focus:ring-[#1B3B2B] h-4 w-4 cursor-pointer">
                                            <span class="font-semibold text-amber-950">Saya belum memiliki KTP</span>
                                        </label>
                                    </div>
                                @else
                                    <div class="pt-0.5">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-[#526057] bg-[#EFF3EB] border border-[#CCD8C7]">
                                            <svg class="w-3.5 h-3.5 text-[#1B3B2B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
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
                                    <div id="jamaah-doc-{{ $mem->id }}-ktp" class="p-3.5 sm:p-4 rounded-xl border {{ $ktpStatus === 'valid' ? 'border-emerald-200 bg-emerald-50/30' : ($ktpStatus === 'ditolak' ? 'border-red-200 bg-red-50/20' : ($ktpStatus === 'menunggu_verifikasi' ? 'border-amber-200 bg-amber-50/20' : 'border-gray-200 bg-gray-50/30')) }} space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs sm:text-sm font-bold text-[#12271E]">{{ $ktpType->name }}</span>
                                            @include('jamaah.partials.document-status-badge', ['status' => $ktpStatus])
                                        </div>
                                        <p class="text-xs text-[#526057] leading-relaxed">{{ $ktpType->description }}</p>

                                        @if($ktpStatus === 'ditolak' && $ktpDoc?->rejection_reason)
                                            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-900">
                                                <span class="font-bold">Alasan Penolakan:</span> {{ $ktpDoc->rejection_reason }}
                                            </div>
                                        @endif

                                        @if($ktpDoc && $ktpDoc->file_url)
                                            <div class="flex items-center gap-1.5">
                                                @if($ktpDoc->is_pdf)
                                                    <button type="button" @click="window.openPdfViewer('{{ $ktpDoc->file_url }}', '{{ $ktpType->name }} — {{ $mem->name }}', '{{ $ktpDoc->download_url }}')"
                                                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all cursor-pointer">
                                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat PDF KTP</span>
                                                    </button>
                                                @else
                                                    <a href="{{ $ktpDoc->file_url }}" target="_blank"
                                                       class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all">
                                                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span>Lihat Foto KTP</span>
                                                    </a>
                                                @endif
                                                <a href="{{ $ktpDoc->download_url }}" download title="Unduh KTP"
                                                   class="inline-flex items-center justify-center p-2 rounded-xl text-[#526057] bg-[#EFF3EB] hover:bg-[#E0E7DC] hover:text-[#1B3B2B] border border-[#CCD8C7] transition-all cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                </a>
                                            </div>
                                        @endif

                                        @if((!$ktpDoc || $ktpStatus === 'ditolak') && $registration->status !== \App\Models\Registration::STATUS_SELESAI)
                                            <form method="POST" action="{{ route('members.documents.upload', [$mem, $ktpType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-ktp">
                                                @csrf
                                                <input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp"
                                                       class="block w-full text-xs text-[#526057] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#EFF3EB] file:text-[#1B3B2B] hover:file:bg-[#E0E7DC] cursor-pointer border border-[#CCD8C7] rounded-xl p-1 bg-white">
                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $ktpStatus === 'ditolak' ? 'bg-red-700 hover:bg-red-800' : 'bg-emerald-700 hover:bg-emerald-800' }} transition-all cursor-pointer shadow-2xs">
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
                                        <label class="block text-xs font-bold text-[#12271E] uppercase tracking-wider mb-1.5">
                                            Pilih dokumen pengganti: <span class="text-red-500">*</span>
                                        </label>
                                        <select x-model="selectedReplacement"
                                                class="w-full px-3.5 py-2.5 rounded-xl border border-[#CCD8C7] bg-[#F8FAF7] text-xs font-semibold text-[#12271E] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B]">
                                            <option value="">-- Pilih Dokumen --</option>
                                            <option value="AKTA_LAHIR">Akta Kelahiran (Prioritas Utama)</option>
                                            <option value="IJAZAH">Ijazah (Cadangan Kedua)</option>
                                        </select>
                                    </div>

                                    {{-- Placeholder jika belum memilih opsi --}}
                                    <div x-show="!selectedReplacement" class="p-3.5 rounded-xl bg-amber-50/80 border border-amber-200 text-center text-xs text-amber-900 leading-relaxed font-medium">
                                        Silakan pilih salah satu opsi dokumen pengganti di atas untuk mengunggah berkas.
                                    </div>
                                @endif

                                {{-- Area Upload Akta Kelahiran --}}
                                @if(!$hasSubmittedIdentity || $initialChoice === 'AKTA_LAHIR')
                                    <div x-show="selectedReplacement === 'AKTA_LAHIR'" x-transition>
                                        @if($aktaType)
                                            <div id="jamaah-doc-{{ $mem->id }}-akta" class="p-3.5 sm:p-4 rounded-xl border {{ $aktaStatus === 'valid' ? 'border-emerald-200 bg-emerald-50/30' : ($aktaStatus === 'ditolak' ? 'border-red-200 bg-red-50/20' : ($aktaStatus === 'menunggu_verifikasi' ? 'border-amber-200 bg-amber-50/20' : 'border-gray-200 bg-gray-50/30')) }} space-y-2.5">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="text-xs sm:text-sm font-bold text-[#12271E]">{{ $aktaType->name }}</span>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 ml-1">Prioritas Utama</span>
                                                    </div>
                                                    @include('jamaah.partials.document-status-badge', ['status' => $aktaStatus])
                                                </div>
                                                <p class="text-xs text-[#526057] leading-relaxed">{{ $aktaType->description }}</p>

                                                @if($aktaStatus === 'ditolak' && $aktaDoc?->rejection_reason)
                                                    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-900">
                                                        <span class="font-bold">Alasan Penolakan:</span> {{ $aktaDoc->rejection_reason }}
                                                    </div>
                                                @endif

                                                @if($aktaDoc && $aktaDoc->file_url)
                                                    <div class="flex items-center gap-1.5">
                                                        @if($aktaDoc->is_pdf)
                                                            <button type="button" @click="window.openPdfViewer('{{ $aktaDoc->file_url }}', '{{ $aktaType->name }} — {{ $mem->name }}', '{{ $aktaDoc->download_url }}')"
                                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all cursor-pointer">
                                                                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat PDF Akta Kelahiran</span>
                                                            </button>
                                                        @else
                                                            <a href="{{ $aktaDoc->file_url }}" target="_blank"
                                                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all">
                                                                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat Berkas Akta Kelahiran</span>
                                                            </a>
                                                        @endif
                                                        <a href="{{ $aktaDoc->download_url }}" download title="Unduh Akta Kelahiran"
                                                           class="inline-flex items-center justify-center p-2 rounded-xl text-[#526057] bg-[#EFF3EB] hover:bg-[#E0E7DC] hover:text-[#1B3B2B] border border-[#CCD8C7] transition-all cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @endif

                                                @if((!$aktaDoc || $aktaStatus === 'ditolak') && $registration->status !== \App\Models\Registration::STATUS_SELESAI)
                                                    <form method="POST" action="{{ route('members.documents.upload', [$mem, $aktaType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-akta">
                                                        @csrf
                                                        <input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                               class="block w-full text-xs text-[#526057] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#EFF3EB] file:text-[#1B3B2B] hover:file:bg-[#E0E7DC] cursor-pointer border border-[#CCD8C7] rounded-xl p-1 bg-white">
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $aktaStatus === 'ditolak' ? 'bg-red-700 hover:bg-red-800' : 'bg-emerald-700 hover:bg-emerald-800' }} transition-all cursor-pointer shadow-2xs">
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
                                            <div id="jamaah-doc-{{ $mem->id }}-ijazah" class="p-3.5 sm:p-4 rounded-xl border {{ $ijazahStatus === 'valid' ? 'border-emerald-200 bg-emerald-50/30' : ($ijazahStatus === 'ditolak' ? 'border-red-200 bg-red-50/20' : ($ijazahStatus === 'menunggu_verifikasi' ? 'border-amber-200 bg-amber-50/20' : 'border-gray-200 bg-gray-50/30')) }} space-y-2.5">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="text-xs sm:text-sm font-bold text-[#12271E]">{{ $ijazahType->name }}</span>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-gray-100 text-gray-700 ml-1">Cadangan Kedua</span>
                                                    </div>
                                                    @include('jamaah.partials.document-status-badge', ['status' => $ijazahStatus])
                                                </div>
                                                <p class="text-xs text-[#526057] leading-relaxed">{{ $ijazahType->description }}</p>

                                                @if($ijazahStatus === 'ditolak' && $ijazahDoc?->rejection_reason)
                                                    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-900">
                                                        <span class="font-bold">Alasan Penolakan:</span> {{ $ijazahDoc->rejection_reason }}
                                                    </div>
                                                @endif

                                                @if($ijazahDoc && $ijazahDoc->file_url)
                                                    <div class="flex items-center gap-1.5">
                                                        @if($ijazahDoc->is_pdf)
                                                            <button type="button" @click="window.openPdfViewer('{{ $ijazahDoc->file_url }}', '{{ $ijazahType->name }} — {{ $mem->name }}', '{{ $ijazahDoc->download_url }}')"
                                                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all cursor-pointer">
                                                                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat PDF Ijazah</span>
                                                            </button>
                                                        @else
                                                            <a href="{{ $ijazahDoc->file_url }}" target="_blank"
                                                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all">
                                                                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                                <span>Lihat Berkas Ijazah</span>
                                                            </a>
                                                        @endif
                                                        <a href="{{ $ijazahDoc->download_url }}" download title="Unduh Ijazah"
                                                           class="inline-flex items-center justify-center p-2 rounded-xl text-[#526057] bg-[#EFF3EB] hover:bg-[#E0E7DC] hover:text-[#1B3B2B] border border-[#CCD8C7] transition-all cursor-pointer">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                        </a>
                                                    </div>
                                                @endif

                                                @if((!$ijazahDoc || $ijazahStatus === 'ditolak') && $registration->status !== \App\Models\Registration::STATUS_SELESAI)
                                                    <form method="POST" action="{{ route('members.documents.upload', [$mem, $ijazahType]) }}" enctype="multipart/form-data" class="space-y-2 pt-1" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-ijazah">
                                                        @csrf
                                                        <input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                               class="block w-full text-xs text-[#526057] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#EFF3EB] file:text-[#1B3B2B] hover:file:bg-[#E0E7DC] cursor-pointer border border-[#CCD8C7] rounded-xl p-1 bg-white">
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white {{ $ijazahStatus === 'ditolak' ? 'bg-red-700 hover:bg-red-800' : 'bg-emerald-700 hover:bg-emerald-800' }} transition-all cursor-pointer shadow-2xs">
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
            <div class="space-y-4 pt-4 border-t border-[#E0E7DC]">
                <div class="flex items-center justify-between">
                    <button type="button" @click="toggleDocsB()" class="flex items-center justify-between w-full p-3.5 sm:p-4 rounded-2xl bg-white border border-[#E0E7DC] hover:border-[#1B3B2B]/40 hover:bg-white/80 transition-all cursor-pointer group shadow-2xs">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl {{ $stageSevenComplete ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-400 text-white shadow-xs' }} flex items-center justify-center shrink-0">
                                @if($stageSevenComplete)
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                @else
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                @endif
                            </span>
                            <div class="text-left">
                                <span class="text-xs sm:text-sm font-bold text-[#12271E] uppercase tracking-wider block">
                                    Dokumen Persiapan Keberangkatan
                                </span>
                                <span class="text-[11px] sm:text-xs text-[#526057] block font-medium">
                                    Boleh diunggah kapan saja &bull; Wajib sebelum keberangkatan (Tahap 7)
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[11px] sm:text-xs font-bold {{ $stageSevenComplete ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-gray-600 bg-gray-50 border-gray-200' }} px-3 py-1 rounded-full border">
                                {{ $stageSevenComplete ? '✓ Lengkap' : 'Wajib sebelum keberangkatan' }}
                            </span>
                            <div class="w-6 h-6 rounded-full bg-[#EFF3EB] flex items-center justify-center text-[#526057] group-hover:bg-[#E0E7DC] transition-colors">
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showDocsB ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </button>
                </div>

                <div x-show="showDocsB" x-collapse class="space-y-4">
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-blue-50/70 border border-blue-200 text-xs text-blue-950 space-y-1 leading-relaxed">
                        <div class="font-bold flex items-center gap-2 text-blue-900 text-xs sm:text-sm">
                            <svg class="w-4.5 h-4.5 text-blue-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                            <span>Informasi Dokumen Persiapan Keberangkatan</span>
                        </div>
                        <p class="pl-6.5 text-[#526057]">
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
