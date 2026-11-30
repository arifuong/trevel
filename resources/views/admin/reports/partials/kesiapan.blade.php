{{-- 4 Summary Cards di Atas Tabel --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-[#CCD8C7] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#1B3B2B] uppercase tracking-wider block font-bold">Total Jamaah Terjadwal</span>
            <span class="text-2xl font-extrabold text-[#1B3B2B] mt-0.5 block leading-tight">{{ $summary['totalMembers'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Jamaah dalam periode ini</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-emerald-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-emerald-800 uppercase tracking-wider block font-bold">Siap Berangkat</span>
            <span class="text-2xl font-extrabold text-emerald-950 mt-0.5 block leading-tight">{{ $summary['totalReady'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Lunas & Berkas 100% Valid</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-rose-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-rose-800 uppercase tracking-wider block font-bold">Belum Siap</span>
            <span class="text-2xl font-extrabold text-rose-950 mt-0.5 block leading-tight">{{ $summary['totalNotReady'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Belum lunas / berkas belum lengkap</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#526057] uppercase tracking-wider block font-bold">Keberangkatan Terdekat</span>
            <span class="text-lg sm:text-xl font-extrabold text-[#12271E] mt-0.5 block leading-tight">{{ $summary['earliestDeparture'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Jadwal rombongan berikutnya</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/></svg>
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
                       placeholder="Cari nama jamaah atau nomor registrasi..."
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

            {{-- Filter Status Kesiapan --}}
            <div class="flex items-center gap-1.5 md:w-44">
                <select x-model="readinessStatus" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Status Kesiapan</option>
                    <option value="siap">Siap Berangkat</option>
                    <option value="belum_siap">Belum Siap</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Kesiapan --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#EFF3EB] text-[#12271E] uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-[#E0E7DC]">
                <tr>
                    <th class="py-3 px-4 sm:px-6">No. Registrasi</th>
                    <th class="py-3 px-4">Nama Jamaah</th>
                    <th class="py-3 px-4">Paket Pilihan</th>
                    <th class="py-3 px-4 text-center">Tgl Berangkat</th>
                    <th class="py-3 px-4 text-center">Status Dokumen</th>
                    <th class="py-3 px-4 text-center">Status Pembayaran</th>
                    <th class="py-3 px-4">Status Persiapan</th>
                    <th class="py-3 px-4 text-center">Status Kesiapan</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E0E7DC]">
                @forelse($members as $m)
                    @php
                        $r = $m->readiness;
                    @endphp
                    <tr class="hover:bg-[#F8FAF7] transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-[#EFF3EB] text-[#1B3B2B] px-2 py-0.5 rounded-md">
                                {{ $m->registration->registration_number ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#12271E]">{{ $m->name }}</div>
                            <div class="text-[11px] text-[#526057]">{{ $m->relationship_label }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#12271E]">{{ $m->registration->package->name ?? '-' }}</div>
                            <div class="text-[11px] text-[#526057]">{{ $m->registration->packageVariant->name ?? 'Standar' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap text-xs text-[#526057]">
                            {{ $m->registration->package?->departure_date ? $m->registration->package->departure_date->format('d/m/Y') : '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $r['doc_status_label'] === 'Lengkap' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $r['doc_status_label'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $r['payment_status_label'] === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $r['payment_status_label'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-[#526057]">
                            {{ $r['prep_summary'] }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold {{ $r['is_ready'] ? 'bg-emerald-500 text-white shadow-xs' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $r['readiness_status'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $m->registration_id) }}" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#CCD8C7] transition-colors">
                                <span>Periksa</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-[#526057]">
                            <div class="w-12 h-12 rounded-2xl bg-[#EFF3EB] text-[#526057] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-[#12271E]">Tidak Ada Data Kesiapan</p>
                            <p class="text-xs mt-1">Tidak ditemukan jamaah dengan kriteria filter yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($members->hasPages())
        <div class="p-3.5 border-t border-[#E0E7DC] bg-[#EFF3EB]/30">
            {{ $members->links() }}
        </div>
    @endif
</div>
