{{-- 4 Summary Cards di Atas Manifest --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-[#CCD8C7] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#1B3B2B] uppercase tracking-wider block font-bold">Total Manifest Pax</span>
            <span class="text-2xl font-extrabold text-[#1B3B2B] mt-0.5 block leading-tight">{{ $summary['totalPax'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Jamaah terdaftar aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-sky-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-sky-800 uppercase tracking-wider block font-bold">Jamaah Laki-laki</span>
            <span class="text-2xl font-extrabold text-sky-950 mt-0.5 block leading-tight">{{ $summary['totalMale'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">{{ $summary['totalPax'] > 0 ? round(($summary['totalMale'] / $summary['totalPax']) * 100) : 0 }}% dari total manifest</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
            <span class="text-xs font-black">IKHWAN</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-pink-200 p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-pink-800 uppercase tracking-wider block font-bold">Jamaah Perempuan</span>
            <span class="text-2xl font-extrabold text-pink-950 mt-0.5 block leading-tight">{{ $summary['totalFemale'] }}</span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">{{ $summary['totalPax'] > 0 ? round(($summary['totalFemale'] / $summary['totalPax']) * 100) : 0 }}% dari total manifest</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-pink-50 text-pink-700 flex items-center justify-center shrink-0">
            <span class="text-xs font-black">AKHWAT</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-[#526057] uppercase tracking-wider block font-bold">Jadwal Keberangkatan</span>
            <span class="text-lg sm:text-xl font-extrabold text-[#12271E] mt-0.5 block leading-tight">
                {{ $selectedPackage?->departure_date ? $selectedPackage->departure_date->translatedFormat('d M Y') : 'Belum Ditentukan' }}
            </span>
            <span class="text-[10px] text-[#526057]/70 block mt-0.5">Program {{ $selectedPackage->duration ?? 9 }} Hari</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/></svg>
        </div>
    </div>
</div>

@php
    $airlinesDisplay = $selectedPackage?->variants ? $selectedPackage->variants->flatMap->airlines->pluck('name')->unique()->implode(', ') : '-';
    $hotelMakkah = $selectedPackage?->variants ? $selectedPackage->variants->map(fn($v) => $v->hotelMakkah?->name)->filter()->unique()->implode(', ') : '-';
    $hotelMadinah = $selectedPackage?->variants ? $selectedPackage->variants->map(fn($v) => $v->hotelMadinah?->name)->filter()->unique()->implode(', ') : '-';
@endphp

{{-- Info Rombongan & Maskapai --}}
@if($selectedPackage)
<div class="bg-[#EFF3EB]/60 rounded-2xl border border-[#CCD8C7] p-4 mb-5" style="animation: fadeSlideUp 0.35s ease both">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-[#CCD8C7]/70">
        <div>
            <span class="text-[10px] font-bold tracking-wider text-[#526057] uppercase">Paket Terpilih</span>
            <h2 class="text-base sm:text-lg font-bold text-[#1B3B2B]">{{ $selectedPackage->name }}</h2>
            <p class="text-xs text-[#526057]">
                Keberangkatan: <strong>{{ $selectedPackage->departure_date ? $selectedPackage->departure_date->translatedFormat('l, d F Y') : '-' }}</strong> &bull; Kuota: <strong>{{ $selectedPackage->quota }} Kursi</strong> &bull; Terisi: <strong>{{ $summary['totalPax'] }} Jamaah</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $selectedPackage->package_type === 'haji' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                {{ ucfirst($selectedPackage->package_type) }}
            </span>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-3 text-xs">
        <div>
            <span class="text-[10px] text-[#526057] uppercase font-bold block">Maskapai Penerbangan</span>
            <span class="font-semibold text-[#12271E]">{{ $airlinesDisplay ?: 'Saudia / Qatar Airways / Garuda Indonesia' }}</span>
        </div>
        <div>
            <span class="text-[10px] text-[#526057] uppercase font-bold block">Akomodasi Hotel Makkah</span>
            <span class="font-semibold text-[#12271E]">{{ $hotelMakkah ?: 'Hotel Bintang 5 Makkah' }}</span>
        </div>
        <div>
            <span class="text-[10px] text-[#526057] uppercase font-bold block">Akomodasi Hotel Madinah</span>
            <span class="font-semibold text-[#12271E]">{{ $hotelMadinah ?: 'Hotel Bintang 5 Madinah' }}</span>
        </div>
    </div>
</div>
@endif

{{-- Filter Tambahan & Tabel Manifest --}}
<div class="bg-white rounded-2xl border border-[#E0E7DC] shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-[#E0E7DC] bg-[#F8FAF7]">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama jamaah atau nomor paspor..."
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
            <div class="flex items-center gap-1.5 md:w-72">
                <select x-model="packageId" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all bg-white font-semibold cursor-pointer">
                    @foreach($allPackages as $pkg)
                        <option value="{{ $pkg->id }}" {{ ($selectedPackage?->id == $pkg->id) ? 'selected' : '' }}>
                            {{ $pkg->name }} ({{ $pkg->departure_date ? $pkg->departure_date->format('d/m/Y') : '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Manifest --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-[#EFF3EB] text-[#12271E] uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-[#E0E7DC]">
                <tr>
                    <th class="py-3 px-4 sm:px-6 w-12 text-center">No</th>
                    <th class="py-3 px-4">Nama Jamaah (Sesuai Paspor)</th>
                    <th class="py-3 px-4 text-center">No. Paspor</th>
                    <th class="py-3 px-4 text-center">Gender</th>
                    <th class="py-3 px-4">Paket & Varian</th>
                    <th class="py-3 px-4">Tipe Kamar</th>
                    <th class="py-3 px-4">Hubungan / Mahram</th>
                    <th class="py-3 px-4 text-center">Status Keberangkatan</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E0E7DC]">
                @forelse($members as $idx => $m)
                    <tr class="hover:bg-[#F8FAF7] transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 text-center text-[#526057] font-semibold">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-[#12271E]">{{ strtoupper($m->name) }}</div>
                            <div class="text-[11px] text-[#526057]">NIK: {{ $m->nik ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-[#EFF3EB] text-[#1B3B2B] px-2 py-0.5 rounded-md">
                                {{ $m->no_passport ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $m->gender === 'laki-laki' ? 'bg-sky-50 text-sky-700' : 'bg-pink-50 text-pink-700' }}">
                                {{ $m->gender === 'laki-laki' ? 'L (Ikhwan)' : 'P (Akhwat)' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-[#12271E]">{{ $m->registration->package->name ?? '-' }}</div>
                            <div class="text-[11px] text-[#526057]">{{ $m->registration->packageVariant->name ?? 'Standar' }}</div>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-[#EFF3EB] text-[#12271E]">
                                Kamar {{ ucfirst($m->registration->room_type ?? 'Quad') }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-[#526057]">
                            {{ $m->relationship_label }}
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $m->registration->status === 'berangkat' ? 'bg-emerald-500 text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                {{ $m->registration->status === 'berangkat' ? 'SIAP BERANGKAT' : strtoupper($m->registration->status_label) }}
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
                            <p class="font-semibold text-sm text-[#12271E]">Belum Ada Jamaah di Manifest</p>
                            <p class="text-xs mt-1">Belum ada jamaah aktif terdaftar pada paket/jadwal keberangkatan yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
