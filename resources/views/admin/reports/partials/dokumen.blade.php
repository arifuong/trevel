{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Jamaah Diperiksa</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalMembers'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Seluruh berkas jamaah aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Dokumen Lengkap & Valid</span>
            <span class="text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">{{ $summary['totalComplete'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Tahap awal & keberangkatan lolos</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-warning uppercase tracking-wider block font-bold">Belum Lengkap / Menunggu</span>
            <span class="text-2xl font-extrabold text-status-warning mt-0.5 block leading-tight">{{ $summary['totalPending'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Menunggu upload / verifikasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-danger-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-danger uppercase tracking-wider block font-bold">Perlu Perbaikan (Ditolak)</span>
            <span class="text-2xl font-extrabold text-status-danger mt-0.5 block leading-tight">{{ $summary['totalRejected'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Perlu upload ulang oleh jamaah</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        </div>
    </div>
</div>

{{-- Filter Tambahan & Tabel --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama jamaah atau nomor registrasi..."
                       class="w-full pl-9 pr-8 py-2 rounded-xl border border-border text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium">
                <svg class="w-4 h-4 text-text-body absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button" 
                        x-show="search.length > 0" 
                        @click="search = ''; applyFilters()" 
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-body p-0.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Filter Paket --}}
            <div class="flex items-center gap-1.5 md:w-52">
                <select x-model="packageId" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Paket</option>
                    @foreach($allPackages as $pkg)
                        <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>
                            {{ $pkg->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status Dokumen --}}
            <div class="flex items-center gap-1.5 md:w-44">
                <select x-model="docStatus" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Status Dokumen</option>
                    <option value="lengkap">Lengkap</option>
                    <option value="belum_lengkap">Belum Lengkap</option>
                    <option value="ditolak">Ditolak (Perlu Perbaikan)</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Keterangan Simbol --}}
    <div class="px-4 py-2 bg-sage/50 border-b border-border flex flex-wrap items-center gap-4 text-xs">
        <span class="font-bold text-primary">Petunjuk Indikator:</span>
        <span class="inline-flex items-center gap-1 text-status-success font-bold"><span class="w-4 h-4 rounded-full bg-status-success-bg flex items-center justify-center text-xs">✓</span> Terverifikasi Valid</span>
        <span class="inline-flex items-center gap-1 text-status-warning font-bold"><span class="w-4 h-4 rounded-full bg-status-warning-bg flex items-center justify-center text-xs">—</span> Belum Ada / Menunggu Verifikasi</span>
        <span class="inline-flex items-center gap-1 text-status-danger font-bold"><span class="w-4 h-4 rounded-full bg-status-danger-bg flex items-center justify-center text-xs">✕</span> Ditolak (Perlu Diperbaiki)</span>
        <span class="inline-flex items-center gap-1 text-text-body font-medium">N/A : Tidak Wajib (Misal: Belum Menikah)</span>
    </div>

    {{-- Tabel Checklist Dokumen --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 w-10 text-center">No</th>
                    <th class="py-3 px-4 sm:px-6">No. Registrasi</th>
                    <th class="py-3 px-4">Nama Jamaah</th>
                    <th class="py-3 px-3 text-center">KTP / Akta</th>
                    <th class="py-3 px-3 text-center">KK</th>
                    <th class="py-3 px-3 text-center">Paspor</th>
                    <th class="py-3 px-3 text-center">Foto</th>
                    <th class="py-3 px-3 text-center">Buku Nikah</th>
                    <th class="py-3 px-3 text-center">Visa & Vaksin</th>
                    <th class="py-3 px-4 text-center">Status Dokumen</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($members as $m)
                    @php
                        $eval = $m->doc_eval;
                        $badgeClass = match($eval['overall_status']) {
                            'Lengkap' => 'bg-status-success-bg text-status-success',
                            'Ditolak' => 'bg-status-danger-bg text-status-danger',
                            default => 'bg-status-warning-bg text-status-warning',
                        };
                    @endphp
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 text-center text-text-body font-semibold">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-sage text-primary px-2 py-0.5 rounded-md">
                                {{ $m->registration->registration_number ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ink">{{ $m->name }}</div>
                            <div class="text-[11px] text-text-body">{{ $m->registration->package->name ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['identity']['badge_class'] }}">
                                {{ $eval['identity']['symbol'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['kk']['badge_class'] }}">
                                {{ $eval['kk']['symbol'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['passport']['badge_class'] }}">
                                {{ $eval['passport']['symbol'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['foto']['badge_class'] }}">
                                {{ $eval['foto']['symbol'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['marriage_book']['badge_class'] }}">
                                {{ $eval['marriage_book']['symbol'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center gap-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['visa']['badge_class'] }}" title="Visa">
                                    {{ $eval['visa']['symbol'] }}
                                </span>
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold border {{ $eval['vaksin']['badge_class'] }}" title="Vaksin Meningitis">
                                    {{ $eval['vaksin']['symbol'] }}
                                </span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold {{ $badgeClass }}">
                                {{ strtoupper($eval['overall_status']) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $m->registration_id) }}" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-primary bg-sage hover:bg-border-strong transition-colors">
                                <span>Verifikasi</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Data Dokumen</p>
                            <p class="text-xs mt-1">Tidak ditemukan berkas jamaah pada periode {{ $periodData['label'] }}.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($members->hasPages())
        <div class="p-3.5 border-t border-border bg-sage/30">
            {{ $members->links() }}
        </div>
    @endif
</div>
