{{--
    Partial: Document Card (Reusable per dokumen)
    
    Variabel:
    - $docItem (array: doc_type, document, status, is_required, group, blocking_stage)
    - $mem (RegistrationMember)
    - $registration (Registration)
--}}
@php
    $docType = $docItem['doc_type'];
    $doc = $docItem['document'];
    $status = $docItem['status'];
    $isRequired = $docItem['is_required'];
@endphp

<div id="jamaah-doc-{{ $mem->id }}-{{ $docType->id }}" class="bg-white rounded-2xl border p-4 sm:p-5 flex flex-col justify-between space-y-3.5 transition-all shadow-2xs {{ $status === 'valid' ? 'border-status-success-border ring-1 ring-status-success/30' : ($status === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/20' : ($status === 'menunggu_verifikasi' ? 'border-status-warning-border bg-status-warning-bg/20' : 'border-border')) }}">
    
    {{-- Header Dokumen --}}
    <div class="space-y-1.5">
        <div class="flex items-start justify-between gap-2">
            <h5 class="text-sm font-bold text-ink leading-snug">
                {{ $docType->name }}
            </h5>
            @if($isRequired)
                <span class="text-[10px] font-bold text-status-danger bg-status-danger-bg px-2 py-0.5 rounded-md border border-status-danger-border/60 shrink-0">*Wajib</span>
            @else
                <span class="text-[10px] font-bold text-text-muted bg-white px-2 py-0.5 rounded-md border border-border/60 shrink-0">Opsional</span>
            @endif
        </div>
        <p class="text-xs text-text-body leading-relaxed line-clamp-2">
            {{ $docType->description }}
        </p>
    </div>

    {{-- Status Badge --}}
    <div>
        @include('jamaah.partials.document-status-badge', ['status' => $status])
    </div>

    {{-- Alasan Penolakan --}}
    @if($status === 'ditolak' && $doc?->rejection_reason)
        <div class="p-3.5 rounded-xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger space-y-1">
            <div class="flex items-center gap-1.5 font-bold text-status-danger">
                <svg class="w-4 h-4 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/></svg>
                <span>Catatan Penolakan dari Admin:</span>
            </div>
            <p class="leading-relaxed pl-5 font-medium">{{ $doc->rejection_reason }}</p>
        </div>
    @endif

    {{-- Tombol Aksi / Form Unggah --}}
    <div class="pt-2 border-t border-border/70 space-y-2.5">
        @if($doc && $doc->file_url)
            <div class="flex items-center gap-1.5">
                @if($doc->is_pdf)
                    <button type="button" @click="window.openPdfViewer('{{ $doc->file_url }}', '{{ $docType->name }} — {{ $mem->name }}', '{{ $doc->download_url }}')"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $status === 'ditolak' ? 'Lihat PDF Sebelumnya' : 'Lihat PDF' }}</span>
                    </button>
                @else
                    <button type="button" @click="if (typeof window.openLightbox === 'function') { window.openLightbox('{{ $doc->file_url }}', '{{ $docType->name }} — {{ $mem->name }}'); } else { window.open('{{ $doc->file_url }}', '_blank'); }"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $status === 'ditolak' ? 'Lihat Foto Sebelumnya' : 'Lihat Foto' }}</span>
                    </button>
                @endif
                <a href="{{ $doc->download_url }}" download title="Unduh Berkas"
                   class="inline-flex items-center justify-center p-2 rounded-xl text-text-body bg-white hover:bg-border hover:text-primary border border-border-strong transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                </a>
            </div>
        @endif

        @php
            $isAdminUser = auth()->check() && auth()->user()->isAdmin();
            $isRegistrationLocked = in_array($registration->status, [\App\Models\Registration::STATUS_SELESAI, \App\Models\Registration::STATUS_DIBATALKAN], true);
            $canDirectUpload = (!$doc || $status === 'ditolak') && !$isRegistrationLocked;
            $canAdminReplace = $isAdminUser && $doc && $status !== 'ditolak' && !$isRegistrationLocked;
            $isDepartureDoc = ($docType->blocking_stage === \App\Models\DocumentType::BLOCKING_STAGE_TAHAP_7 || $docType->phase === \App\Models\DocumentType::PHASE_KEBERANGKATAN);
            $uploadRoute = ($isAdminUser || !$isDepartureDoc)
                ? route('members.documents.upload', [$mem, $docType])
                : route('jamaah.members.departure-documents.upload', [$mem, $docType]);
        @endphp

        @if($canDirectUpload)
            <div class="space-y-2">
                @if($status === 'ditolak')
                    <div class="flex items-center gap-1 text-[11px] font-bold text-status-danger">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                        <span>Formulir Unggah Ulang Dokumen:</span>
                    </div>
                @endif

                <form method="POST" action="{{ $uploadRoute }}" enctype="multipart/form-data" class="space-y-2" data-scroll-anchor="jamaah-doc-{{ $mem->id }}-{{ $docType->id }}">
                    @csrf
                    <div class="space-y-1">
                        @php
                            $allowsPdf = str_contains($docType->allowed_mimes ?? '', 'pdf');
                            $isPhoto = in_array($docType->code, ['PAS_FOTO', 'FOTO_VISA', \App\Models\DocumentType::CODE_PAS_FOTO]);
                        @endphp
                        <input type="file" name="file" required
                               accept="{{ $isPhoto ? '.jpg,.jpeg,.png,.webp' : ($allowsPdf ? '.jpg,.jpeg,.png,.webp,.pdf' : '.jpg,.jpeg,.png,.webp') }}"
                               class="block w-full text-xs text-text-body file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold {{ $status === 'ditolak' ? 'file:bg-status-danger-bg file:text-status-danger hover:file:bg-status-danger border-status-danger-border' : 'file:bg-white file:text-primary hover:file:bg-border border-border-strong' }} cursor-pointer border rounded-xl p-1 bg-white">
                        <span class="text-[10.5px] text-text-body/80 block">
                            {{ $isPhoto ? 'Format JPG/PNG, maks 10MB' : ($allowsPdf ? 'Format PDF/JPG/PNG, maks 10MB' : 'Format JPG/PNG, maks 10MB') }}
                        </span>
                    </div>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-3.5 rounded-xl text-xs font-bold text-white {{ $status === 'ditolak' ? 'bg-status-danger hover:bg-status-danger' : 'bg-status-success hover:bg-status-success' }} transition-all cursor-pointer shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        <span>{{ $status === 'ditolak' ? 'Unggah Ulang Dokumen' : 'Unggah ' . $docType->name }}</span>
                    </button>
                </form>
            </div>
        @elseif($registration->status === \App\Models\Registration::STATUS_SELESAI && (!$doc || $status === 'ditolak'))
            <div class="p-2.5 rounded-xl bg-white border border-border text-xs text-text-body text-center">
                Dokumen diarsipkan.
            </div>
        @elseif($status === 'menunggu_verifikasi')
            <div class="p-3 rounded-xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning flex items-start gap-2">
                <svg class="w-4 h-4 text-status-warning shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="leading-relaxed">Dokumen telah dikirim dan sedang dalam proses peninjauan oleh tim admin.</span>
            </div>
        @elseif($status === 'valid')
            <div class="p-3 rounded-xl bg-status-success-bg border border-status-success-border text-xs text-status-success flex items-center gap-2">
                <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span class="font-medium">Dokumen telah diverifikasi & valid.</span>
            </div>
        @endif

        {{-- Opsi Admin: Ganti / Perbarui Berkas Kapan Saja --}}
        @if($canAdminReplace)
            <div x-data="{ showAdminReplaceForm: false }" class="pt-1.5 border-t border-border/60">
                <button type="button" @click="showAdminReplaceForm = !showAdminReplaceForm"
                        class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-xl text-xs font-semibold text-status-success bg-status-success-bg hover:bg-status-success-bg border border-status-success-border transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    <span x-text="showAdminReplaceForm ? 'Tutup Form Ganti Berkas' : 'Ganti / Unggah Berkas Baru (Admin)'"></span>
                </button>
                <div x-show="showAdminReplaceForm" x-cloak class="mt-2.5 space-y-2">
                    <form method="POST" action="{{ route('members.documents.upload', [$mem, $docType]) }}" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <div class="space-y-1">
                            @php
                                $allowsPdf = str_contains($docType->allowed_mimes ?? '', 'pdf');
                                $isPhoto = in_array($docType->code, ['PAS_FOTO', 'FOTO_VISA', \App\Models\DocumentType::CODE_PAS_FOTO]);
                            @endphp
                            <input type="file" name="file" required
                                   accept="{{ $isPhoto ? '.jpg,.jpeg,.png,.webp' : ($allowsPdf ? '.jpg,.jpeg,.png,.webp,.pdf' : '.jpg,.jpeg,.png,.webp') }}"
                                   class="block w-full text-xs text-text-body file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-white file:text-primary hover:file:bg-border border-border-strong cursor-pointer border rounded-xl p-1 bg-white">
                            <span class="text-[10.5px] text-text-body/80 block">
                                {{ $isPhoto ? 'Format JPG/PNG, maks 10MB' : ($allowsPdf ? 'Format PDF/JPG/PNG, maks 10MB' : 'Format JPG/PNG, maks 10MB') }}
                            </span>
                        </div>
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all cursor-pointer shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            <span>Perbarui & Verifikasi Otomatis</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
