{{--
    Partial: Admin Document Summary Indicator
    
    Menampilkan ringkasan status kelengkapan berkas di halaman admin verifikasi dokumen.
    Membantu admin memprioritaskan verifikasi dokumen Tahap 1 (awal) dan Tahap 7 (keberangkatan).
    
    Variabel:
    - $registration (App\Models\Registration)
    - $documentsSummary (array dari DocumentRequirementService::getDocumentsSummary())
--}}

@if(isset($documentsSummary))
@php
    $groupA = $documentsSummary['group_a'];
    $groupB = $documentsSummary['group_b'];
    $currentStep = $registration->step_number;
    $membersCount = count($documentsSummary['members_data'] ?? []);
@endphp

<div class="bg-white rounded-2xl border border-border p-5 shadow-xs space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-border">
        <div>
            <h3 class="text-sm font-bold text-ink flex items-center gap-2">
                <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
                <span>Status Kelengkapan Dokumen</span>
            </h3>
            <p class="text-xs text-text-body mt-0.5">Ringkasan kelengkapan berkas pendaftaran awal & persiapan keberangkatan jamaah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Kelompok A: Tahap 1 --}}
        <div class="p-4 rounded-xl border flex flex-col justify-between space-y-3 {{ $groupA['is_all_valid'] ? 'border-status-success-border bg-status-success-bg/20' : 'border-status-warning-border bg-status-warning-bg/20' }}">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold {{ $groupA['is_all_valid'] ? 'text-status-success' : 'text-status-warning' }} uppercase tracking-wider flex items-center gap-1.5">
                        @if($groupA['is_all_valid'])
                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        @else
                            <svg class="w-4 h-4 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/></svg>
                        @endif
                        <span>Kelompok A (Tahap 1)</span>
                    </span>
                    <span class="text-[11px] font-bold {{ $groupA['is_all_valid'] ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border' }} px-2.5 py-0.5 rounded-full border shrink-0">
                        {{ $groupA['total_valid'] }}/{{ $groupA['total_required'] }} Valid
                    </span>
                </div>
                <p class="text-[11.5px] text-text-body">KK + Dokumen Identitas (KTP / Akta Kelahiran / Ijazah)</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px] pt-1">
                @if($groupA['total_pending'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-status-warning-bg text-status-warning font-bold border border-status-warning-border">{{ $groupA['total_pending'] }} Pending</span>
                @endif
                @if($groupA['total_missing'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-status-danger-bg text-status-danger font-bold border border-status-danger-border">{{ $groupA['total_missing'] }} Belum</span>
                @endif
                @if($groupA['total_rejected'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-status-danger-bg text-status-danger font-bold border border-status-danger-border">{{ $groupA['total_rejected'] }} Ditolak</span>
                @endif
                @if($groupA['is_all_valid'])
                    <span class="text-[11px] font-semibold text-status-success">✓ Seluruh dokumen awal terpenuhi</span>
                @endif
            </div>
        </div>

        {{-- Kelompok B: Tahap 7 --}}
        <div class="p-4 rounded-xl border flex flex-col justify-between space-y-3 {{ $groupB['is_all_valid'] ? 'border-status-success-border bg-status-success-bg/20' : 'border-border bg-paper' }}">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold {{ $groupB['is_all_valid'] ? 'text-status-success' : 'text-text-body' }} uppercase tracking-wider flex items-center gap-1.5">
                        @if($groupB['is_all_valid'])
                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        @else
                            <svg class="w-4 h-4 text-text-muted shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                        @endif
                        <span>Kelompok B (Tahap 7)</span>
                    </span>
                    <span class="text-[11px] font-bold {{ $groupB['is_all_valid'] ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-text-body bg-sage border-border' }} px-2.5 py-0.5 rounded-full border shrink-0">
                        {{ $groupB['total_valid'] }}/{{ $groupB['total_required'] }} Valid
                    </span>
                </div>
                <p class="text-[11.5px] text-text-body">Paspor, Buku Nikah (jika menikah), Visa, Vaksin, Pas Foto</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px] pt-1">
                @if($groupB['total_pending'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-status-warning-bg text-status-warning font-bold border border-status-warning-border">{{ $groupB['total_pending'] }} Pending</span>
                @endif
                @if($groupB['total_missing'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-sage text-text-body font-bold border border-border">{{ $groupB['total_missing'] }} Belum</span>
                @endif
                @if($groupB['total_rejected'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-status-danger-bg text-status-danger font-bold border border-status-danger-border">{{ $groupB['total_rejected'] }} Ditolak</span>
                @endif
                @if($groupB['is_all_valid'])
                    <span class="text-[11px] font-semibold text-status-success">✓ Berkas keberangkatan lengkap</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail per Anggota (Hanya jika rombongan > 1 orang, tampilkan ringkasan kompak) --}}
    @if($membersCount > 1)
        <div class="pt-2 border-t border-border">
            <span class="text-[10px] uppercase font-bold text-text-body block mb-2">Ringkasan Status Jamaah Rombongan:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                @foreach($documentsSummary['members_data'] as $mIdx => $item)
                    @php
                        $mem = $item['member'];
                        $stageOneOk = $item['stage_one_complete'];
                        $stageSevenOk = $item['stage_seven_complete'];
                    @endphp
                    <div class="flex items-center justify-between px-3 py-1.5 rounded-xl bg-paper border border-border text-xs">
                        <div class="flex items-center gap-2 truncate">
                            <span class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-bold shrink-0">{{ $mIdx + 1 }}</span>
                            <span class="font-semibold text-ink truncate">{{ $mem->name }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0 ml-2">
                            @if($stageOneOk)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-status-success-bg text-status-success border border-status-success-border">✓ T1</span>
                            @elseif($currentStep <= 1)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border animate-pulse">✗ T1</span>
                            @else
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">○ T1</span>
                            @endif
                            @if($stageSevenOk)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-status-success-bg text-status-success border border-status-success-border">✓ T7</span>
                            @elseif($currentStep >= 7)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border animate-pulse">✗ T7</span>
                            @else
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-sage text-text-body border border-border">○ T7</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endif
