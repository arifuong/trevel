{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Keberangkatan</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalDepartures'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Kloter terjadwal</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Total Kuota Kursi</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalCapacity'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Kapasitas seluruh paket</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Kursi Terisi (Pax)</span>
            <span class="text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">{{ $summary['totalRegisteredPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jamaah terdaftar aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Sisa Kursi Tersedia</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalRemainingSeats'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Dapat dipesan jamaah</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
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
                   placeholder="Cari nama paket umrah atau haji khusus..."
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
                    <th class="py-3 px-4 sm:px-6">Nama Paket</th>
                    <th class="py-3 px-4">Tgl Keberangkatan</th>
                    <th class="py-3 px-4">Maskapai & Durasi</th>
                    <th class="py-3 px-4">Hotel Makkah / Madinah</th>
                    <th class="py-3 px-4 text-center">Kuota Kursi</th>
                    <th class="py-3 px-4 text-center">Terisi</th>
                    <th class="py-3 px-4 text-center">Sisa</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Keterisian</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($packages as $pkg)
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 text-center text-text-body font-semibold">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-4 sm:px-6">
                            <div class="font-bold text-ink">{{ $pkg->name }}</div>
                            <div class="text-[11px] text-text-body mt-0.5">
                                Mulai Rp {{ number_format($pkg->price, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-bold text-status-success">
                                {{ $pkg->departure_date ? $pkg->departure_date->translatedFormat('d M Y') : 'TBA' }}
                            </div>
                            <span class="text-[10px] text-text-body block mt-0.5">
                                {{ $pkg->departure_date ? $pkg->departure_date->diffForHumans() : '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-semibold text-ink">{{ $pkg->variants->first()?->airlines->first()?->name ?? 'Maskapai Reguler' }}</div>
                            <div class="text-[11px] text-text-body">{{ $pkg->duration ?? 9 }} Hari Program</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs text-ink font-medium truncate max-w-xs">
                                🕋 {{ $pkg->variants->first()?->hotelMakkah?->name ?? 'Hotel Makkah' }}
                            </div>
                            <div class="text-[11px] text-text-body truncate max-w-xs mt-0.5">
                                🕌 {{ $pkg->variants->first()?->hotelMadinah?->name ?? 'Hotel Madinah' }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap font-bold text-ink">
                            {{ $pkg->quota }} Kursi
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-status-success-bg text-status-success">
                                {{ $pkg->filled_pax }} Pax
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $pkg->remaining_quota <= 5 && $pkg->remaining_quota > 0 ? 'bg-status-warning-bg text-status-warning' : ($pkg->remaining_quota === 0 ? 'bg-status-danger-bg text-status-danger' : 'bg-primary-light text-primary') }}">
                                {{ $pkg->remaining_quota }} Kursi
                            </span>
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                            <div class="inline-flex flex-col items-end">
                                <span class="text-xs font-extrabold {{ $pkg->fill_percentage >= 100 ? 'text-status-success' : 'text-ink' }}">
                                    {{ $pkg->fill_percentage }}%
                                </span>
                                <div class="w-16 bg-sage rounded-full h-1.5 mt-1 overflow-hidden">
                                    <div class="bg-primary h-full rounded-full" style="width: {{ $pkg->fill_percentage }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Jadwal Keberangkatan</p>
                            <p class="text-xs mt-1">Tidak ada paket yang berangkat pada periode {{ $periodData['label'] }}.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($packages->hasPages())
        <div class="p-3.5 border-t border-border bg-sage/30">
            {{ $packages->links() }}
        </div>
    @endif
</div>