{{-- 4 Summary Cards di Atas Manifest --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Manifest Pax</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jamaah terdaftar aktif</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Jamaah Laki-laki</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalMale'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">{{ $summary['totalPax'] > 0 ? round(($summary['totalMale'] / $summary['totalPax']) * 100) : 0 }}% dari total manifest</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <span class="text-xs font-black">IKHWAN</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-danger-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-danger uppercase tracking-wider block font-bold">Jamaah Perempuan</span>
            <span class="text-2xl font-extrabold text-status-danger mt-0.5 block leading-tight">{{ $summary['totalFemale'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">{{ $summary['totalPax'] > 0 ? round(($summary['totalFemale'] / $summary['totalPax']) * 100) : 0 }}% dari total manifest</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
            <span class="text-xs font-black">AKHWAT</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Jadwal Keberangkatan</span>
            <span class="text-lg sm:text-xl font-extrabold text-ink mt-0.5 block leading-tight">
                {{ $selectedPackage?->departure_date ? $selectedPackage->departure_date->translatedFormat('d M Y') : 'Belum Ditentukan' }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Program {{ $selectedPackage->duration ?? 9 }} Hari</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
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
<div class="bg-sage/60 rounded-2xl border border-border-strong p-4 mb-5" style="animation: fadeSlideUp 0.35s ease both">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3 border-b border-border-strong/70">
        <div>
            <span class="text-[10px] font-bold tracking-wider text-text-body uppercase">Paket Terpilih</span>
            <h2 class="text-base sm:text-lg font-bold text-primary">{{ $selectedPackage->name }}</h2>
            <p class="text-xs text-text-body">
                Keberangkatan: <strong>{{ $selectedPackage->departure_date ? $selectedPackage->departure_date->translatedFormat('l, d F Y') : '-' }}</strong> &bull; Kuota: <strong>{{ $selectedPackage->quota }} Kursi</strong> &bull; Terisi: <strong>{{ $summary['totalPax'] }} Jamaah</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $selectedPackage->package_type === 'haji' ? 'bg-status-warning-bg text-status-warning' : 'bg-status-success-bg text-status-success' }}">
                {{ ucfirst($selectedPackage->package_type) }}
            </span>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-3 text-xs">
        <div>
            <span class="text-[10px] text-text-body uppercase font-bold block">Maskapai Penerbangan</span>
            <span class="font-semibold text-ink">{{ $airlinesDisplay ?: 'Saudia / Qatar Airways / Garuda Indonesia' }}</span>
        </div>
        <div>
            <span class="text-[10px] text-text-body uppercase font-bold block">Akomodasi Hotel Makkah</span>
            <span class="font-semibold text-ink">{{ $hotelMakkah ?: 'Hotel Bintang 5 Makkah' }}</span>
        </div>
        <div>
            <span class="text-[10px] text-text-body uppercase font-bold block">Akomodasi Hotel Madinah</span>
            <span class="font-semibold text-ink">{{ $hotelMadinah ?: 'Hotel Bintang 5 Madinah' }}</span>
        </div>
    </div>
</div>
@endif

{{-- Export per kategori manifest --}}
<div class="flex flex-wrap items-center gap-2 mb-4">
    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-text-body mr-1">Export Kategori:</span>
    @foreach(['maskapai' => 'Maskapai (Nama, Paspor, Seat)', 'hotel' => 'Hotel (Nama, Mahram, Kamar)', 'visa' => 'Visa (Nama, Paspor, Data Visa)'] as $cat => $catLabel)
        <div class="inline-flex items-center rounded-xl border border-border bg-white overflow-hidden shadow-2xs">
            <span class="px-2.5 py-1.5 text-[10px] font-semibold text-ink border-r border-border">{{ $catLabel }}</span>
            <a href="{{ $categoryExportUrls[$cat]['csv'] }}"
               class="px-2 py-1.5 text-[10px] font-bold text-primary hover:bg-sage transition-colors border-r border-border"
               title="Export CSV {{ ucfirst($cat) }}">CSV</a>
            <a href="{{ $categoryExportUrls[$cat]['pdf'] }}"
               class="px-2 py-1.5 text-[10px] font-bold text-status-danger hover:bg-status-danger-bg transition-colors"
               title="Export PDF {{ ucfirst($cat) }}">PDF</a>
        </div>
    @endforeach
</div>

{{-- Filter Tambahan & Tabel Manifest --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5">
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <input type="text" 
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama jamaah atau nomor paspor..."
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
            <div class="flex items-center gap-1.5 md:w-72">
                <select x-model="packageId" 
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-semibold cursor-pointer">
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
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-3 sm:px-4 w-12 text-center">No</th>
                    <th class="py-3 px-3 sm:px-4">Nama Jamaah (Sesuai Paspor)</th>
                    <th class="py-3 px-3 text-center">No. Paspor</th>
                    <th class="py-3 px-3">Mahram</th>
                    <th class="py-3 px-3">Kamar Hotel</th>
                    <th class="py-3 px-3 text-center">Seat</th>
                    <th class="py-3 px-3">Agen</th>
                    <th class="py-3 px-3 text-center">Gender</th>
                    <th class="py-3 px-3">Paket & Varian</th>
                    <th class="py-3 px-3 text-center">Status</th>
                    <th class="py-3 px-3 sm:px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($members as $idx => $m)
                    @php
                        $agent = $agentInfoFor($m);
                    @endphp
                    <tr class="hover:bg-paper transition-colors align-top">
                        <td class="py-3.5 px-3 sm:px-4 text-center text-text-body font-semibold">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-3 sm:px-4">
                            <div class="font-bold text-ink">{{ strtoupper($m->name) }}</div>
                            <div class="text-[11px] text-text-body">{{ $m->registration->user->phone ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                            <span class="font-mono font-bold text-xs bg-sage text-primary px-2 py-0.5 rounded-md">
                                {{ $m->no_passport ?: '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-xs text-text-body">
                            {{ $m->relationship_label }}
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-sage text-ink">
                                Kamar {{ ucfirst($m->registration?->room_type ?? 'Quad') }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                            <span class="font-mono font-bold text-xs {{ $m->seat_number ? 'text-ink bg-accent/20 border border-accent/40' : 'text-text-muted' }} px-2 py-0.5 rounded-md">
                                {{ $m->seat_number ?: '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3">
                            @if($agent['name'] === 'Langsung / Tanpa Agen')
                                <span class="text-text-muted text-[11px]">Langsung / Tanpa Agen</span>
                            @else
                                <div class="font-semibold text-ink text-xs">{{ $agent['name'] }}</div>
                                @if($agent['code'])
                                    <div class="text-[10px] text-text-body font-mono">{{ $agent['code'] }}</div>
                                @endif
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $m->gender === 'laki-laki' ? 'bg-sage text-primary' : 'bg-status-danger-bg text-status-danger' }}">
                                {{ $m->gender === 'laki-laki' ? 'L (Ikhwan)' : 'P (Akhwat)' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3">
                            <div class="font-semibold text-ink text-xs">{{ $m->registration?->package?->name ?? '-' }}</div>
                            <div class="text-[11px] text-text-body">{{ $m->registration?->packageVariant?->name ?? 'Standar' }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $m->registration?->status === 'berangkat' ? 'bg-accent text-white shadow-xs' : 'bg-status-success-bg text-status-success border border-status-success-border' }}">
                                {{ $m->registration?->status === 'berangkat' ? 'SIAP BERANGKAT' : strtoupper($m->registration?->status_label) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 sm:px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $m->registration_id) }}" 
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold text-primary bg-sage hover:bg-border-strong transition-colors">
                                <span>Periksa</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Belum Ada Jamaah di Manifest</p>
                            <p class="text-xs mt-1">Belum ada jamaah aktif terdaftar pada paket/jadwal keberangkatan yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
