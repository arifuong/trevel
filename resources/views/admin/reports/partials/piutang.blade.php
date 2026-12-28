{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Nilai Paket</span>
            <span class="text-xl sm:text-2xl font-extrabold text-ink mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalContract'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Keberangkatan periode ini</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Sudah Diterima</span>
            <span class="text-xl sm:text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalReceived'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Dana masuk tervalidasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-warning uppercase tracking-wider block font-bold">Sisa Piutang Berjalan</span>
            <span class="text-xl sm:text-2xl font-extrabold text-status-warning mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalOutstanding'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-status-warning/80 block mt-0.5">Wajib dilunasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Booking Belum Lunas</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['unpaidCount'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Memiliki sisa tagihan</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
        </div>
    </div>
</div>

{{-- Filter Tambahan & Tabel --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    {{-- Search Bar (Single Inline with Debounce, Tanpa Tombol Filter) --}}
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="relative w-full">
            <input type="text" 
                   x-model="search"
                   @input.debounce.350ms="applyFilters()"
                   placeholder="Cari nama jamaah, nomor pendaftaran, atau paket umrah..."
                   class="w-full pl-9 pr-8 py-2 rounded-xl border border-border text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium">
            <svg class="w-4 h-4 text-text-body absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <button type="button" 
                    x-show="search.length > 0" 
                    @click="search = ''; applyFilters()" 
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-body p-0.5 cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 w-10 text-center">No</th>
                    <th class="py-3 px-4 sm:px-6">No. Pendaftaran</th>
                    <th class="py-3 px-4">Nama Jamaah</th>
                    <th class="py-3 px-4">Paket & Tgl Berangkat</th>
                    <th class="py-3 px-4 text-center">Jatuh Tempo</th>
                    <th class="py-3 px-4 text-right">Total Tagihan</th>
                    <th class="py-3 px-4 text-right">Sudah Bayar</th>
                    <th class="py-3 px-4 text-right">Sisa Piutang</th>
                    <th class="py-3 px-4 sm:px-6 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($registrations as $reg)
                    @php
                        $inv = $reg->invoice;
                        $rem = $inv ? (float) $inv->remaining_balance : 0;
                        $isLunas = $rem <= 0;
                    @endphp
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 text-center text-text-body font-semibold">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-sage text-primary px-2 py-0.5 rounded-md">
                                {{ $reg->registration_number }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ink">{{ $reg->user->name ?? '-' }}</div>
                            <div class="text-[11px] text-text-body">{{ $reg->user->phone ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ink">{{ $reg->package->name ?? '-' }}</div>
                            <div class="text-[11px] text-status-success font-bold mt-0.5">
                                <svg class="inline-block w-3.5 h-3.5 align-text-bottom" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg> {{ $reg->package?->departure_date ? $reg->package->departure_date->translatedFormat('d M Y') : 'TBA' }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="text-xs {{ $inv?->due_date && $inv->due_date->isPast() && !$isLunas ? 'text-status-danger font-bold bg-status-danger-bg px-2 py-0.5 rounded-md' : 'text-text-body' }}">
                                {{ $inv?->due_date ? $inv->due_date->translatedFormat('d M Y') : '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-ink">
                            Rp {{ number_format($inv->total_price ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap text-status-success font-semibold">
                            Rp {{ number_format($inv->total_paid ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-extrabold {{ $isLunas ? 'text-status-success' : 'text-status-warning' }}">
                            Rp {{ number_format($rem, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">
                            @if($isLunas)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                    Lunas ✓
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                                    Belum Lunas
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Tagihan & Piutang</p>
                            <p class="text-xs mt-1">Tidak ada jadwal keberangkatan atau booking pada periode {{ $periodData['label'] }}.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($registrations->hasPages())
        <div class="p-3.5 border-t border-border bg-sage/30">
            {{ $registrations->links() }}
        </div>
    @endif
</div>