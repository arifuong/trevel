@php
    $whatsapp = $company['whatsapp'] ?? '6281222222562';
    $waNumber = preg_replace('/\D+/', '', (string) $whatsapp);
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waText = urlencode('Assalamualaikum, saya ingin konsultasi mengenai paket umrah/haji Zein Tour.');

    $allPackages = collect($packages);
    $totalPackages = $allPackages->count();
    $categoryCounts = $allPackages->countBy('type');
    $umrahCount = $categoryCounts['umrah'] ?? 0;
    $hajiCount = $categoryCounts['haji'] ?? 0;
    $initialCategory = in_array($type ?? '', ['umrah', 'haji'], true) ? $type : 'all';

    $primaryAirline = function (array $p): string {
        if (!empty($p['airlines'][0]['name'])) {
            return $p['airlines'][0]['name'];
        }
        $raw = trim((string) ($p['airline'] ?? ''));
        $first = trim(explode(',', $raw)[0] ?? '');
        return $first !== '' ? $first : 'Lainnya';
    };

    $airlineCounts = $allPackages
        ->map(fn($p) => $primaryAirline($p))
        ->countBy()
        ->sortKeys();
    $airlineOptions = $airlineCounts->keys()->values();

    $durationMeta = $allPackages
        ->map(fn($p) => ['label' => $p['duration'] ?? '-', 'days' => (int) ($p['duration_days'] ?? 0)])
        ->unique('label')
        ->sortBy('days')
        ->values();
    $durationCounts = collect();
    foreach ($durationMeta as $dm) {
        $durationCounts[$dm['label']] = $allPackages->where('duration', $dm['label'])->count();
    }
    $durationOptions = $durationCounts->keys()->values();

    $priceValues = $allPackages
        ->pluck('price')
        ->map(fn($v) => (float) $v)
        ->filter(fn($v) => $v > 0)
        ->values();
    $lowestPrice = (float) ($priceValues->min() ?? 0);
    $highestPrice = (float) ($priceValues->max() ?? 0);
    $priceCap = $highestPrice > 0 ? (int) (ceil($highestPrice / 1000000) * 1000000) : 100000000;
    $priceStep = 500000;
    $lowestPriceLabel = $lowestPrice > 0 ? 'Mulai Rp ' . number_format($lowestPrice, 0, ',', '.') : 'Rp 0';
    $priceMaxLabel = 'Rp ' . number_format($priceCap, 0, ',', '.');

    $catalogConfig = [
        'category' => $initialCategory,
        'priceMax' => $priceCap,
        'airlines' => $airlineOptions->all(),
        'durations' => $durationOptions->all(),
        'packages' => $allPackages->map(function ($p) use ($primaryAirline) {
            return [
                'id' => (int) $p['id'],
                'type' => $p['type'] ?? 'other',
                'airline' => $primaryAirline($p),
                'duration' => $p['duration'] ?? '-',
                'price' => (float) ($p['price'] ?? 0),
            ];
        })->values()->all(),
    ];
@endphp

<x-layouts.main
    :title="'Katalog Paket Umrah & Haji Khusus — PT. Zein Internasional'"
    :company="$company">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/paket-index.css') }}?v={{ @filemtime(public_path('css/paket-index.css')) ?: '1' }}">
    @endpush

    <div class="pkg-list-page"
         x-data="packageCatalog({{ Illuminate\Support\Js::from($catalogConfig) }})">

        {{-- ═══ HERO KATALOG ═══ --}}
        <section class="pl-hero">
            <img class="pl-hero-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
            <div class="pl-container pl-hero-inner">
                <nav aria-label="Breadcrumb">
                    <ol class="pl-bc">
                        <li>
                            <a href="{{ route('home') }}">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.95a1.13 1.13 0 0 1 1.6 0L21.75 12M4.5 9.75v10.13c0 .62.5 1.12 1.13 1.12H9.75v-4.88c0-.62.5-1.12 1.13-1.12h2.25c.62 0 1.12.5 1.12 1.12V21h4.13c.62 0 1.12-.5 1.12-1.12V9.75"/></svg>
                                Beranda
                            </a>
                        </li>
                        <li aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                        </li>
                        <li class="pl-bc-current" aria-current="page">Semua Paket</li>
                    </ol>
                </nav>

                <h1>
                    Semua Paket Umroh &amp; Haji Khusus<br>
                    <span>PT. Zein Internasional</span>
                </h1>
                <p class="pl-hero-desc">
                    Temukan paket umrah dan haji khusus terbaik sesuai anggaran, jadwal, dan kebutuhan ibadah Anda. Berangkat bersama pembimbing berpengalaman PT. Zein Internasional.
                </p>

                <div class="pl-hero-stats">
                    <div class="pl-hero-stat">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6V4.5A1.5 1.5 0 0 1 10.5 3h3A1.5 1.5 0 0 1 15 4.5V6m-6 0h6m-9 0h12a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm5 6h4"/></svg>
                        <strong>{{ $totalPackages }}</strong> Paket Tersedia
                    </div>
                    <div class="pl-hero-stat">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                        <strong>{{ $airlineCounts->count() }}</strong> Maskapai Penerbangan
                    </div>
                    @if($lowestPrice > 0)
                        <div class="pl-hero-stat">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm0 5.25v7.5m2.25-5.25a2.25 2.25 0 0 0-4.5 0c0 1.24 1.01 1.88 2.25 2.25s2.25 1.01 2.25 2.25a2.25 2.25 0 0 1-4.5 0"/></svg>
                            <strong>{{ $lowestPriceLabel }}</strong>
                        </div>
                    @endif
                    <div class="pl-hero-stat">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5.25c0 4.2-2.9 7.9-7 9.75-4.1-1.85-7-5.55-7-9.75V6l7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2.1 2.1L15.25 10"/></svg>
                        Izin Resmi Kemenag RI
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══ LAYOUT: SIDEBAR FILTER + KONTEN ═══ --}}
        <section class="pl-main">
            <div class="pl-container">
                <div class="pl-layout">

                    {{-- Sidebar desktop --}}
                    <aside class="pl-sidebar" aria-label="Filter paket">
                        @include('pages.paket.partials.filter-panel')

                        <div class="pl-side-cta">
                            <h5>Bingung Pilih Paket?</h5>
                            <p>Tim kami siap membantu Anda menemukan paket terbaik secara gratis.</p>
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" class="pl-side-cta-btn">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 14.98L2 22l5.16-1.5A9.9 9.9 0 1 0 12.04 2Zm0 18.02a8.1 8.1 0 0 1-4.13-1.13l-.3-.18-3.06.89.9-2.98-.2-.31a8.12 8.12 0 1 1 6.79 3.71Zm4.45-6.08c-.24-.12-1.44-.71-1.66-.79-.22-.08-.39-.12-.55.12-.16.24-.63.79-.77.95-.14.16-.28.18-.52.06a6.66 6.66 0 0 1-3.3-2.88c-.25-.43.25-.4.71-1.34.08-.16.04-.3-.02-.42-.06-.12-.55-1.32-.75-1.81-.2-.47-.4-.41-.55-.42h-.47c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2 0 1.18.86 2.32.98 2.48.12.16 1.7 2.6 4.12 3.64.58.25 1.02.4 1.37.51.58.18 1.1.16 1.52.1.46-.07 1.44-.59 1.64-1.16.2-.57.2-1.06.14-1.16-.06-.1-.22-.16-.46-.28Z"/></svg>
                                Konsultasi Gratis
                            </a>
                        </div>
                    </aside>

                    {{-- Konten utama --}}
                    <div class="pl-content">
                        <button type="button" class="pl-mobile-filter-btn" @click="filterOpen = true">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/></svg>
                            Filter Paket
                        </button>

                        <div class="pl-toolbar">
                            <span class="pl-count">
                                Menampilkan <strong x-text="count">{{ $totalPackages }}</strong> dari <strong>{{ $totalPackages }}</strong> paket
                            </span>

                            <div class="pl-sort-wrap">
                                <select class="pl-sort" x-model="sort" @change="applySort()" aria-label="Urutkan paket">
                                    <option value="default">Urutkan</option>
                                    <option value="price_asc">Harga Termurah</option>
                                    <option value="price_desc">Harga Tertinggi</option>
                                    <option value="date_asc">Keberangkatan Terdekat</option>
                                    <option value="duration_asc">Durasi Tersingkat</option>
                                </select>
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </div>

                            <div class="pl-view-toggle" role="group" aria-label="Tampilan daftar paket">
                                <button type="button" class="pl-view-btn" :class="{ 'is-active': view === 'view-grid2' }" @click="view = 'view-grid2'" title="Grid 2 kolom" aria-label="Grid 2 kolom">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.75" y="3.75" width="7" height="7" rx="1.5"/><rect x="13.25" y="3.75" width="7" height="7" rx="1.5"/><rect x="3.75" y="13.25" width="7" height="7" rx="1.5"/><rect x="13.25" y="13.25" width="7" height="7" rx="1.5"/></svg>
                                </button>
                                <button type="button" class="pl-view-btn" :class="{ 'is-active': view === 'view-grid3' }" @click="view = 'view-grid3'" title="Grid 3 kolom" aria-label="Grid 3 kolom">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="4.6" height="4.6" rx="1"/><rect x="9.7" y="3.5" width="4.6" height="4.6" rx="1"/><rect x="15.9" y="3.5" width="4.6" height="4.6" rx="1"/><rect x="3.5" y="9.7" width="4.6" height="4.6" rx="1"/><rect x="9.7" y="9.7" width="4.6" height="4.6" rx="1"/><rect x="15.9" y="9.7" width="4.6" height="4.6" rx="1"/><rect x="3.5" y="15.9" width="4.6" height="4.6" rx="1"/><rect x="9.7" y="15.9" width="4.6" height="4.6" rx="1"/><rect x="15.9" y="15.9" width="4.6" height="4.6" rx="1"/></svg>
                                </button>
                                <button type="button" class="pl-view-btn" :class="{ 'is-active': view === 'view-list' }" @click="view = 'view-list'" title="Tampilan daftar" aria-label="Tampilan daftar">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" d="M8.25 6.75h12M8.25 12h12M8.25 17.25h12M4 6.75h.01M4 12h.01M4 17.25h.01"/></svg>
                                </button>
                            </div>
                        </div>

                        @if($totalPackages > 0)
                            <div class="pl-grid" :class="view" id="plGrid">
                                @foreach($packages as $package)
                                    @php
                                        $cardAirline = $primaryAirline($package);
                                        $cardAirlineLogo = $package['airlines'][0]['logo'] ?? $package['airline_departure_logo'] ?? null;
                                        $depShort = !empty($package['departure_date_raw'])
                                            ? \Illuminate\Support\Carbon::parse($package['departure_date_raw'])->translatedFormat('d M')
                                            : '-';
                                        $detailUrl = route('paket.detail', $package['slug']);
                                        $isSoldOut = !empty($package['is_sold_out']);
                                        $seatsLeft = (int) ($package['seats_available'] ?? 0);
                                    @endphp
                                    <article class="pl-card"
                                             data-package-id="{{ (int) $package['id'] }}"
                                             data-order="{{ $loop->index }}"
                                             data-price="{{ (float) ($package['price'] ?? 0) }}"
                                             data-departure="{{ $package['departure_date_raw'] ?? '9999-12-31' }}"
                                             data-duration="{{ (int) ($package['duration_days'] ?? 0) }}"
                                             x-show="isVisible({{ (int) $package['id'] }})">
                                        <a href="{{ $detailUrl }}" class="pl-card-link" aria-label="{{ $package['name'] }}">
                                            <div class="pl-card-img">
                                                <img src="{{ $package['thumbnail'] }}"
                                                     alt="{{ $package['name'] }}"
                                                     width="480" height="480"
                                                     loading="lazy" decoding="async">

                                                @if($isSoldOut)
                                                    <span class="pl-badge is-red">Sold Out</span>
                                                @endif

                                                <div class="pl-info-bar">
                                                    <span class="pl-pill">
                                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                                        {{ $depShort }}
                                                    </span>
                                                    <span class="pl-pill">
                                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        {{ $package['duration'] ?? '-' }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="pl-card-body">
                                                <h3 class="pl-title">{{ $package['name'] }}</h3>

                                                <div class="pl-chips">
                                                    @if($cardAirline !== '')
                                                        <span class="pl-chip is-airline">
                                                            @if(!empty($cardAirlineLogo))
                                                                <span class="pl-chip-logo">
                                                                    <img src="{{ $cardAirlineLogo }}" alt="" loading="lazy">
                                                                </span>
                                                            @endif
                                                            <span class="pl-chip-text">{{ $cardAirline }}</span>
                                                        </span>
                                                    @endif
                                                    @if(!$isSoldOut && $seatsLeft > 0 && $seatsLeft <= 5)
                                                        <span class="pl-chip is-plain is-warn">Sisa {{ $seatsLeft }} seat</span>
                                                    @endif
                                                </div>

                                                <div class="pl-hotels">
                                                    <div class="pl-hotel-row">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                                                        <span title="{{ $package['hotel_makkah'] ?? '-' }}">{{ $package['hotel_makkah'] ?? '-' }}</span>
                                                    </div>
                                                    <div class="pl-hotel-row">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                                                        <span title="{{ $package['hotel_madinah'] ?? '-' }}">{{ $package['hotel_madinah'] ?? '-' }}</span>
                                                    </div>
                                                </div>

                                                <div class="pl-footer">
                                                    <div class="pl-price-box">
                                                        <span class="pl-price-lbl">Mulai dari</span>
                                                        <span class="pl-price">{{ $package['price_formatted'] }} <small>/ orang</small></span>
                                                    </div>
                                                    <span class="pl-detail-btn">
                                                        Detail
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        @endif

                        <div class="pl-empty" x-show="count === 0" @if($totalPackages > 0) style="display: none;" @endif>
                            <span class="pl-empty-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z"/></svg>
                            </span>
                            <h4>Paket tidak ditemukan</h4>
                            <p>Belum ada paket yang sesuai dengan filter pilihan Anda. Coba ubah atau reset filter.</p>
                            <button type="button" @click="resetFilters()">Reset Filter</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══ DRAWER FILTER MOBILE ═══ --}}
        <div class="pl-drawer-overlay" :class="{ 'is-open': filterOpen }" @click="filterOpen = false" aria-hidden="true"></div>
        <div class="pl-drawer" :class="{ 'is-open': filterOpen }" role="dialog" aria-modal="true" aria-label="Filter paket">
            <div class="pl-drawer-head">
                <h5>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10M10 18h4"/></svg>
                    Filter Paket
                </h5>
                <div class="pl-drawer-head-actions">
                    <button type="button" class="pl-filter-reset" @click="resetFilters()">Reset</button>
                    <button type="button" class="pl-drawer-close" @click="filterOpen = false" aria-label="Tutup filter">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
            <p class="pl-drawer-intro">Pilih filter paket yang ingin ditampilkan.</p>
            @include('pages.paket.partials.filter-panel', ['showHead' => false, 'isDrawer' => true])
            <div class="pl-drawer-apply">
                <button type="button" @click="filterOpen = false">
                    Tampilkan <span x-text="count">{{ $totalPackages }}</span> Paket
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            window.packageCatalog = function (config) {
                return {
                    packages: config.packages,
                    airlineOptions: config.airlines || [],
                    durationOptions: config.durations || [],
                    category: config.category || 'all',
                    airline: 'all',
                    duration: 'all',
                    maxPrice: config.priceMax,
                    priceCap: config.priceMax,
                    sort: 'default',
                    view: 'view-grid3',
                    filterOpen: false,
                    open: { kategori: false, maskapai: false, durasi: false, harga: false },

                    get filtered() {
                        var category = this.category;
                        var airline = this.airline;
                        var duration = this.duration;
                        var maxPrice = this.maxPrice;

                        return this.packages.filter(function (p) {
                            if (category !== 'all' && p.type !== category) return false;
                            if (airline !== 'all' && p.airline !== airline) return false;
                            if (duration !== 'all' && p.duration !== duration) return false;
                            if (p.price > 0 && p.price > maxPrice) return false;
                            return true;
                        });
                    },

                    get count() {
                        return this.filtered.length;
                    },

                    isVisible: function (id) {
                        return this.filtered.some(function (p) {
                            return p.id === id;
                        });
                    },

                    formatRp: function (value) {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value || 0));
                    },

                    resetFilters: function () {
                        this.category = 'all';
                        this.airline = 'all';
                        this.duration = 'all';
                        this.maxPrice = this.priceCap;
                        this.sort = 'default';
                        this.applySort();
                    },

                    applySort: function () {
                        var grid = document.getElementById('plGrid');
                        if (!grid) return;

                        var value = this.sort;
                        var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-package-id]'));
                        var num = function (el, attr) {
                            return parseFloat(el.getAttribute(attr) || '0') || 0;
                        };

                        cards.sort(function (a, b) {
                            if (value === 'price_asc') return num(a, 'data-price') - num(b, 'data-price');
                            if (value === 'price_desc') return num(b, 'data-price') - num(a, 'data-price');
                            if (value === 'date_asc') return (a.getAttribute('data-departure') || '').localeCompare(b.getAttribute('data-departure') || '');
                            if (value === 'duration_asc') return num(a, 'data-duration') - num(b, 'data-duration');
                            return num(a, 'data-order') - num(b, 'data-order');
                        });

                        cards.forEach(function (card) {
                            grid.appendChild(card);
                        });
                    },
                };
            };
        </script>
    @endpush

</x-layouts.main>
