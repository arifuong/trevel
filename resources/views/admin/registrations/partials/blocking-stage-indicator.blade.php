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

<div class="bg-white rounded-2xl border border-[#E0E7DC] p-5 shadow-xs space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-[#E0E7DC]">
        <div>
            <h3 class="text-sm font-bold text-[#12271E] flex items-center gap-2">
                <svg class="w-4 h-4 text-[#1B3B2B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                </svg>
                <span>Status Kelengkapan Dokumen</span>
            </h3>
            <p class="text-xs text-[#526057] mt-0.5">Ringkasan kelengkapan berkas pendaftaran awal & persiapan keberangkatan jamaah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Kelompok A: Tahap 1 --}}
        <div class="p-4 rounded-xl border flex flex-col justify-between space-y-3 {{ $groupA['is_all_valid'] ? 'border-emerald-200 bg-emerald-50/20' : 'border-amber-200 bg-amber-50/20' }}">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold {{ $groupA['is_all_valid'] ? 'text-emerald-800' : 'text-amber-900' }} uppercase tracking-wider flex items-center gap-1.5">
                        @if($groupA['is_all_valid'])
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        @else
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/></svg>
                        @endif
                        <span>Kelompok A (Tahap 1)</span>
                    </span>
                    <span class="text-[11px] font-bold {{ $groupA['is_all_valid'] ? 'text-emerald-800 bg-emerald-100 border-emerald-300' : 'text-amber-800 bg-amber-100 border-amber-300' }} px-2.5 py-0.5 rounded-full border shrink-0">
                        {{ $groupA['total_valid'] }}/{{ $groupA['total_required'] }} Valid
                    </span>
                </div>
                <p class="text-[11.5px] text-[#526057]">KK + Dokumen Identitas (KTP / Akta Kelahiran / Ijazah)</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px] pt-1">
                @if($groupA['total_pending'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold border border-amber-200">{{ $groupA['total_pending'] }} Pending</span>
                @endif
                @if($groupA['total_missing'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-bold border border-red-200">{{ $groupA['total_missing'] }} Belum</span>
                @endif
                @if($groupA['total_rejected'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-bold border border-red-200">{{ $groupA['total_rejected'] }} Ditolak</span>
                @endif
                @if($groupA['is_all_valid'])
                    <span class="text-[11px] font-semibold text-emerald-700">✓ Seluruh dokumen awal terpenuhi</span>
                @endif
            </div>
        </div>

        {{-- Kelompok B: Tahap 7 --}}
        <div class="p-4 rounded-xl border flex flex-col justify-between space-y-3 {{ $groupB['is_all_valid'] ? 'border-emerald-200 bg-emerald-50/20' : 'border-[#E0E7DC] bg-[#F8FAF7]' }}">
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold {{ $groupB['is_all_valid'] ? 'text-emerald-800' : 'text-[#526057]' }} uppercase tracking-wider flex items-center gap-1.5">
                        @if($groupB['is_all_valid'])
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        @else
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        @endif
                        <span>Kelompok B (Tahap 7)</span>
                    </span>
                    <span class="text-[11px] font-bold {{ $groupB['is_all_valid'] ? 'text-emerald-800 bg-emerald-100 border-emerald-300' : 'text-[#526057] bg-gray-100 border-gray-200' }} px-2.5 py-0.5 rounded-full border shrink-0">
                        {{ $groupB['total_valid'] }}/{{ $groupB['total_required'] }} Valid
                    </span>
                </div>
                <p class="text-[11.5px] text-[#526057]">Paspor, Buku Nikah (jika menikah), Visa, Vaksin, Pas Foto</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px] pt-1">
                @if($groupB['total_pending'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold border border-amber-200">{{ $groupB['total_pending'] }} Pending</span>
                @endif
                @if($groupB['total_missing'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 font-bold border border-gray-200">{{ $groupB['total_missing'] }} Belum</span>
                @endif
                @if($groupB['total_rejected'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-bold border border-red-200">{{ $groupB['total_rejected'] }} Ditolak</span>
                @endif
                @if($groupB['is_all_valid'])
                    <span class="text-[11px] font-semibold text-emerald-700">✓ Berkas keberangkatan lengkap</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail per Anggota (Hanya jika rombongan > 1 orang, tampilkan ringkasan kompak) --}}
    @if($membersCount > 1)
        <div class="pt-2 border-t border-[#E0E7DC]">
            <span class="text-[10px] uppercase font-bold text-[#526057] block mb-2">Ringkasan Status Jamaah Rombongan:</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                @foreach($documentsSummary['members_data'] as $mIdx => $item)
                    @php
                        $mem = $item['member'];
                        $stageOneOk = $item['stage_one_complete'];
                        $stageSevenOk = $item['stage_seven_complete'];
                    @endphp
                    <div class="flex items-center justify-between px-3 py-1.5 rounded-xl bg-[#F8FAF7] border border-[#E0E7DC] text-xs">
                        <div class="flex items-center gap-2 truncate">
                            <span class="w-5 h-5 rounded-full bg-[#1B3B2B] text-white flex items-center justify-center text-[10px] font-bold shrink-0">{{ $mIdx + 1 }}</span>
                            <span class="font-semibold text-[#12271E] truncate">{{ $mem->name }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0 ml-2">
                            @if($stageOneOk)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">✓ T1</span>
                            @elseif($currentStep <= 1)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-red-100 text-red-700 border border-red-200 animate-pulse">✗ T1</span>
                            @else
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-amber-100 text-amber-700 border border-amber-200">○ T1</span>
                            @endif
                            @if($stageSevenOk)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">✓ T7</span>
                            @elseif($currentStep >= 7)
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-red-100 text-red-700 border border-red-200 animate-pulse">✗ T7</span>
                            @else
                                <span class="px-1.5 py-0.2 rounded text-[9.5px] font-bold bg-gray-100 text-gray-500 border border-gray-200">○ T7</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endif
