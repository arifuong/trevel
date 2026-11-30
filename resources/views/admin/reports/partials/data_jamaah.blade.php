{{-- Summary Cards di Atas Tabel Data Jamaah --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-[#CCD8C7] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#1B3B2B] uppercase tracking-wider block font-bold">Total Jamaah</span>
            <span class="text-2xl font-extrabold text-[#1B3B2B] mt-0.5 block leading-tight">{{ $summary['totalMembers'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Jiwa/Pax terdaftar</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-emerald-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-emerald-800 uppercase tracking-wider block font-bold">Daftar Sendiri</span>
            <span class="text-2xl font-extrabold text-emerald-950 mt-0.5 block leading-tight">{{ $summary['totalSelfRegistered'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Online via Website</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-blue-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-blue-800 uppercase tracking-wider block font-bold">Melalui Agen</span>
            <span class="text-2xl font-extrabold text-blue-950 mt-0.5 block leading-tight">{{ $summary['totalAgentRegistered'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Jalur Kemitraan Agen</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-purple-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-purple-800 uppercase tracking-wider block font-bold">Gender Jamaah</span>
            <span class="text-base sm:text-lg font-extrabold text-purple-950 mt-1 block leading-tight">
                {{ $summary['totalMale'] }} L &bull; {{ $summary['totalFemale'] }} P
            </span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Ikhwan & Akhwat</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0">
            <span class="text-[11px] font-bold">L / P</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#526057] uppercase tracking-wider block font-bold">Total Booking</span>
            <span class="text-2xl font-extrabold text-[#12271E] mt-0.5 block leading-tight">{{ $summary['totalBookings'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Nomor registrasi unik</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>
</div>

{{-- Filter Komprehensif & Tabel Data Jamaah --}}
<div class="bg-white rounded-2xl border border-[#E0E7DC] shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-[#E0E7DC] bg-[#F8FAF7]">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2.5">
            {{-- Search Bar --}}
            <div class="relative sm:col-span-2">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama, NIK, paspor, alamat, no. HP..."
                       class="w-full pl-9 pr-8 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] placeholder-[#526057]/50 focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium">
                <svg class="w-4 h-4 text-[#526057] absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button" 
                        x-show="search.length > 0" 
                        @click="search = ''; applyFilters()" 
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-0.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Filter Paket --}}
            <div>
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

            {{-- Filter Sumber Pendaftaran --}}
            <div>
                <select x-model="source" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Sumber</option>
                    <option value="daftar_sendiri" {{ request('source') == 'daftar_sendiri' ? 'selected' : '' }}>Daftar Sendiri</option>
                    <option value="agen" {{ request('source') == 'agen' ? 'selected' : '' }}>Melalui Agen</option>
                    <option value="admin" {{ request('source') == 'admin' ? 'selected' : '' }}>Kantor / Admin</option>
                </select>
            </div>

            {{-- Filter Agen Aktual dari Database --}}
            <div>
                <select x-model="agentId" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Agen</option>
                    @foreach($allAgents as $ag)
                        <option value="{{ $ag->id }}" {{ request('agent_id') == $ag->id ? 'selected' : '' }}>
                            {{ $ag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status Jamaah --}}
            <div>
                <select x-model="status" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-medium cursor-pointer">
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

    {{-- Keterangan Otorisasi Akses Internal --}}
    <div class="px-4 py-2 bg-[#EFF3EB]/50 border-b border-[#E0E7DC] flex flex-wrap items-center justify-between text-xs text-[#526057]">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span class="font-bold text-[#1B3B2B]">Laporan Internal Admin:</span>
            <span>NIK dan Nomor Paspor ditampilkan secara penuh (tanpa masking) untuk keperluan operasional legal & administrasi.</span>
        </div>
        <div class="text-[11px] font-medium text-[#1B3B2B]">
            Menampilkan {{ $members->total() }} data jamaah individual
        </div>
    </div>

    {{-- Tabel Data Jamaah Lengkap --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#EFF3EB] text-[#12271E] uppercase text-[10px] font-bold tracking-wider border-b border-[#E0E7DC]">
                <tr>
                    <th class="py-3 px-3 text-center w-10">No</th>
                    <th class="py-3 px-3">No. Registrasi</th>
                    <th class="py-3 px-3">Nama Jamaah</th>
                    <th class="py-3 px-3">NIK</th>
                    <th class="py-3 px-3 text-center">No. Paspor</th>
                    <th class="py-3 px-3 text-center">Gender</th>
                    <th class="py-3 px-3">Tempat, Tgl Lahir</th>
                    <th class="py-3 px-3">No. HP</th>
                    <th class="py-3 px-3">Alamat</th>
                    <th class="py-3 px-3">Paket Ibadah</th>
                    <th class="py-3 px-3 text-center">Sumber</th>
                    <th class="py-3 px-3">Agen</th>
                    <th class="py-3 px-3 text-center">Status</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E0E7DC]">
                @forelse($members as $idx => $m)
                    <tr class="hover:bg-[#F8FAF7] transition-colors">
                        <td class="py-3 px-3 text-center text-[#526057] font-semibold">
                            {{ $members->firstItem() + $idx }}
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-[#EFF3EB] text-[#1B3B2B] px-2 py-0.5 rounded-md">
                                {{ $m->registration->registration_number ?? '-' }}
                            </span>
                            <div class="text-[10px] text-[#526057] mt-0.5">
                                {{ $m->registration->created_at ? $m->registration->created_at->format('d/m/Y') : '-' }}
                            </div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-[#12271E]">{{ $m->name }}</div>
                            <div class="text-[10px] text-[#526057]">Hubungan: {{ $m->relationship_label }}</div>
                        </td>
                        <td class="py-3 px-3 font-mono font-semibold text-xs text-[#12271E] whitespace-nowrap">
                            {{ $m->nik ?? '-' }}
                        </td>
                        <td class="py-3 px-3 text-center font-mono font-bold text-xs text-[#1B3B2B] whitespace-nowrap">
                            {{ $m->no_passport ?? '-' }}
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $m->gender === 'laki-laki' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                {{ $m->gender === 'laki-laki' ? 'L' : 'P' }}
                            </span>
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            <div class="font-medium text-[#12271E]">{{ $m->birth_place ?? '-' }}</div>
                            <div class="text-[10px] text-[#526057]">{{ $m->birth_date ? $m->birth_date->format('d/m/Y') : '-' }}</div>
                        </td>
                        <td class="py-3 px-3 font-mono text-xs whitespace-nowrap">
                            {{ $m->registration->user->phone ?? '-' }}
                        </td>
                        <td class="py-3 px-3 max-w-[200px]">
                            <div class="truncate text-xs text-[#12271E]" title="{{ $m->address ?: ($m->registration->user->address ?? '-') }}">
                                {{ $m->address ?: ($m->registration->user->address ?? '-') }}
                            </div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-semibold text-[#12271E]">{{ $m->registration->package->name ?? '-' }}</div>
                            <div class="text-[10px] text-[#526057]">
                                {{ $m->registration->packageVariant->name ?? 'Standar' }} &bull; Kamar {{ ucfirst($m->registration->room_type ?? 'Quad') }}
                            </div>
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            @php
                                $source = $m->registration->registration_source;
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $source === 'Melalui Agen' ? 'bg-blue-50 text-blue-700 border border-blue-200' : ($source === 'Admin / Kantor' ? 'bg-[#EFF3EB] text-[#1B3B2B] border border-[#CCD8C7]' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                {{ $source }}
                            </span>
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            @if($m->registration->agent_name !== '-')
                                <div class="font-semibold text-blue-900">{{ $m->registration->agent_name }}</div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <x-status-badge :status="$m->registration->status" size="xs" />
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $m->registration_id) }}" 
                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#CCD8C7] transition-colors">
                                <span>Periksa</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="py-12 text-center text-[#526057]">
                            <div class="w-12 h-12 rounded-2xl bg-[#EFF3EB] text-[#526057] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                            </div>
                            <p class="font-semibold text-sm text-[#12271E]">Tidak Ada Data Jamaah</p>
                            <p class="text-xs mt-1">Tidak ditemukan data jamaah dengan kriteria filter yang dipilih.</p>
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
