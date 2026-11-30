{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#526057] uppercase tracking-wider block font-bold">Total Transaksi Booking</span>
            <span class="text-2xl font-extrabold text-[#12271E] mt-0.5 block leading-tight">{{ $summary['totalTransactions'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Booking berstatus aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-emerald-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-emerald-800 uppercase tracking-wider block font-bold">Total Nilai Kontrak</span>
            <span class="text-xl sm:text-2xl font-extrabold text-emerald-950 mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalContract'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Kewajiban total jamaah</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#CCD8C7] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#1B3B2B] uppercase tracking-wider block font-bold">Pembayaran Masuk</span>
            <span class="text-xl sm:text-2xl font-extrabold text-[#1B3B2B] mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalPaid'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Kas terverifikasi diterima</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-amber-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-amber-800 uppercase tracking-wider block font-bold">Sisa Piutang Berjalan</span>
            <span class="text-xl sm:text-2xl font-extrabold text-amber-950 mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalOutstanding'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Sisa tagihan belum lunas</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
    </div>
</div>

{{-- Filter Tambahan & Tabel --}}
<div class="bg-white rounded-2xl border border-[#E0E7DC] shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-[#E0E7DC] bg-[#F8FAF7]">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nomor pendaftaran, nama pemesan, no. hp, atau paket..."
                       class="w-full pl-9 pr-8 py-2 rounded-xl border border-[#E0E7DC] text-xs sm:text-sm text-[#12271E] placeholder-[#526057]/50 focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium">
                <svg class="w-4 h-4 text-[#526057] absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button" 
                        x-show="search.length > 0" 
                        @click="search = ''; applyFilters()" 
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-0.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Filter Paket --}}
            <div class="flex items-center gap-1.5 md:w-52">
                <select x-model="packageId" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Paket</option>
                    @foreach($allPackages as $pkg)
                        <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>
                            {{ $pkg->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status Pembayaran --}}
            <div class="flex items-center gap-1.5 md:w-44">
                <select x-model="paymentStatus" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Status Bayar</option>
                    <option value="lunas">Lunas</option>
                    <option value="belum_lunas">Belum Lunas</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#EFF3EB] text-[#12271E] uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-[#E0E7DC]">
                <tr>
                    <th class="py-3 px-4 sm:px-6">No. Registrasi</th>
                    <th class="py-3 px-4">Nama Pemesan</th>
                    <th class="py-3 px-4">Paket Ibadah</th>
                    <th class="py-3 px-4 text-right">Total Biaya</th>
                    <th class="py-3 px-4 text-right">Total Dibayar</th>
                    <th class="py-3 px-4 text-right">Sisa Tagihan</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4">Rincian Pembayaran</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E0E7DC]">
                @forelse($registrations as $r)
                    @php
                        $inv = $r->invoice;
                        $totalPrice = (float)($inv->total_price ?? 0);
                        $totalPaid = (float)($inv->total_paid ?? 0);
                        $rem = max(0, $totalPrice - $totalPaid);
                        $isLunas = ($rem <= 0 && $totalPrice > 0);
                        $approvedPayments = $r->payments ? $r->payments->where('status', 'disetujui') : collect();
                    @endphp
                    <tr class="hover:bg-[#F8FAF7] transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-[#EFF3EB] text-[#1B3B2B] px-2 py-0.5 rounded-md">
                                {{ $r->registration_number }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#12271E]">{{ $r->user->name ?? '-' }}</div>
                            <div class="text-[11px] text-[#526057]">{{ $r->user->phone ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#12271E]">{{ $r->package->name ?? '-' }}</div>
                            <div class="text-[11px] text-[#526057]">{{ $r->members->count() }} Pax • Kamar {{ ucfirst($r->room_type ?? 'Quad') }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-[#12271E]">
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold text-emerald-700">
                            Rp {{ number_format($totalPaid, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap font-bold {{ $rem > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                            Rp {{ number_format($rem, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold {{ $isLunas ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $isLunas ? 'LUNAS' : 'BELUM LUNAS' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            @if($approvedPayments->isNotEmpty())
                                <div class="space-y-0.5">
                                    @foreach($approvedPayments as $ap)
                                        <div class="text-[11px] text-[#526057]">
                                            <span class="font-bold text-[#12271E]">{{ strtoupper($ap->type) }}:</span>
                                            Rp {{ number_format($ap->amount, 0, ',', '.') }}
                                            <span class="text-[10px] text-gray-400">({{ $ap->verified_at ? $ap->verified_at->format('d/m/y') : '-' }})</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">Belum ada pembayaran</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $r) }}" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#CCD8C7] transition-colors">
                                <span>Detail</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-[#526057]">
                            <div class="w-12 h-12 rounded-2xl bg-[#EFF3EB] text-[#526057] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-[#12271E]">Tidak Ada Data Pembayaran</p>
                            <p class="text-xs mt-1">Tidak ditemukan transaksi pembayaran pada periode {{ $periodData['label'] }}.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($registrations->hasPages())
        <div class="p-3.5 border-t border-[#E0E7DC] bg-[#EFF3EB]/30">
            {{ $registrations->links() }}
        </div>
    @endif
</div>