{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Total Pendaftaran</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalRegistrations'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Booking terdaftar</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Jamaah (Pax)</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Seluruh anggota jamaah</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Nilai Kontrak Paket</span>
            <span class="text-xl sm:text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalInvoiceValue'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Omzet pendaftaran aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Jamaah Resmi / Berangkat</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['activePaxCount'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Tahap jamaah s/d selesai</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>
</div>

{{-- Filter Tambahan & Tabel --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    {{-- Search & Filters --}}
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nomor pendaftaran, nama pemesan, paket, atau no. hp..."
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

            {{-- Filter Status Pendaftaran --}}
            <div class="flex items-center gap-1.5 md:w-52">
                <select x-model="status" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="menunggu_verifikasi_dokumen">Verifikasi Dokumen</option>
                    <option value="menunggu_pembayaran_dp">Menunggu Bayar DP</option>
                    <option value="menunggu_verifikasi_pembayaran_dp">Verifikasi DP</option>
                    <option value="jamaah">Jamaah Resmi</option>
                    <option value="cicilan_pelunasan">Cicilan Pelunasan</option>
                    <option value="lunas">Lunas</option>
                    <option value="menunggu_kelengkapan_keberangkatan">Dokumen Keberangkatan</option>
                    <option value="berangkat">Siap Berangkat</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 w-10 text-center">No</th>
                    <th class="py-3 px-4 sm:px-6">No. Pendaftaran</th>
                    <th class="py-3 px-4">Nama Pemesan</th>
                    <th class="py-3 px-4">Paket Pilihan</th>
                    <th class="py-3 px-4 text-center">Pax</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-right">Total Biaya</th>
                    <th class="py-3 px-4 text-right">Sudah Dibayar</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($registrations as $reg)
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 text-center text-text-body font-semibold">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-sage text-primary px-2 py-0.5 rounded-md">
                                {{ $reg->registration_number }}
                            </span>
                            <span class="text-[10px] text-text-body block mt-0.5">
                                {{ $reg->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ink">{{ $reg->user->name ?? '-' }}</div>
                            <div class="text-[11px] text-text-body">{{ $reg->user->phone ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-ink">{{ $reg->package->name ?? '-' }}</div>
                            <div class="text-[11px] text-text-body">
                                {{ $reg->packageVariant?->name ? 'Varian ' . $reg->packageVariant->name . ' • ' : '' }}
                                Kamar {{ ucfirst($reg->room_type ?? 'Quad') }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-sage text-ink">
                                {{ $reg->members->count() }} Orang
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <x-status-badge :status="$reg->status" size="xs" />
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-ink">
                            Rp {{ number_format($reg->invoice->total_price ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap text-status-success font-semibold">
                            Rp {{ number_format($reg->invoice->total_paid ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $reg) }}" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-primary bg-sage hover:bg-border-strong transition-colors">
                                <span>Detail</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Data Pendaftaran</p>
                            <p class="text-xs mt-1">Tidak ditemukan pendaftaran pada periode {{ $periodData['label'] }}.</p>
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
