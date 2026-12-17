@props([
    'packages',
    'selectedExpr' => 'selectedPackageId',
    'onSelect' => 'selectedPackageId = __ID__; onPackageChange()',
    'detailAction' => null,
    'detailRouteName' => null,
    'showSidebar' => true,
])

@php
    $allPackages = collect($packages)->map(function ($pkg) {
        $variants = $pkg->variants ?? collect();
        $firstVariant = $variants->first();

        $depDateRaw = $firstVariant?->departure_date ?? $pkg->departure_date;
        $depDateStr = $depDateRaw
            ? \Illuminate\Support\Carbon::parse($depDateRaw)->format('Y-m-d')
            : '9999-12-31';
        $depShort = $depDateRaw
            ? \Illuminate\Support\Carbon::parse($depDateRaw)->translatedFormat('d M')
            : '-';

        $durationRaw = trim((string) ($pkg->duration ?? ''));
        $durationLabel = $durationRaw !== ''
            ? (preg_match('/hari/i', $durationRaw) ? $durationRaw : $durationRaw . ' Hari')
            : '-';
        $durationDays = (int) ($pkg->duration_days ?? preg_replace('/\D+/', '', $durationRaw));

        $airlineModel = $firstVariant?->airlines?->first();
        $airlineName = trim((string) ($firstVariant?->airlines_display ?: ($airlineModel?->name ?: '')));
        if ($airlineName === '') {
            $airlineName = 'Lainnya';
        }

        $airlineLogo = null;
        if ($airlineModel) {
            if (!empty($airlineModel->logo)) {
                $airlineLogo = \App\Helpers\ImageHelper::url($airlineModel->logo);
            } else {
                $code = strtoupper((string) ($airlineModel->code ?? ''));
                $fallbackByCode = [
                    'SV' => 'images/saudia.webp',
                    'GA' => 'images/garuda-indonesia.svg',
                    'QR' => 'images/Qatar Airways.webp',
                    'EK' => 'images/Emirates.webp',
                    'WY' => 'images/oman-air.svg',
                    'TK' => 'images/turkish-airlines.webp',
                    'EY' => 'images/Etihad Airways.webp',
                    'JT' => 'images/lion-air.svg',
                ];
                $path = $fallbackByCode[$code] ?? null;
                if (!$path) {
                    $lowerName = strtolower((string) ($airlineModel->name ?? ''));
                    foreach ([
                        'saudia' => 'images/saudia.webp',
                        'garuda indonesia' => 'images/garuda-indonesia.svg',
                        'qatar airways' => 'images/Qatar Airways.webp',
                        'emirates' => 'images/Emirates.webp',
                        'oman air' => 'images/oman-air.svg',
                        'turkish airlines' => 'images/turkish-airlines.webp',
                        'etihad airways' => 'images/Etihad Airways.webp',
                        'lion air' => 'images/lion-air.svg',
                    ] as $needle => $candidate) {
                        if (str_contains($lowerName, $needle)) {
                            $path = $candidate;
                            break;
                        }
                    }
                }
                if ($path) {
                    $airlineLogo = asset($path);
                }
            }
        }

        $price = (float) ($pkg->lowest_price ?? $pkg->price ?? 0);
        $priceFormatted = $pkg->lowest_price_formatted ?: ('Rp ' . number_format($price, 0, ',', '.'));
        $seatsLeft = (int) ($pkg->remaining_quota ?? $pkg->seats_available ?? 0);
        $isSoldOut = $seatsLeft <= 0 && ($pkg->remaining_quota !== null || !empty($pkg->is_sold_out));

        return [
            'id' => (int) $pkg->id,
            'slug' => $pkg->slug,
            'name' => $pkg->name,
            'type' => $pkg->type ?? 'umrah',
            'thumbnail' => $pkg->thumbnail,
            'departure_date_raw' => $depDateStr,
            'dep_short' => $depShort,
            'duration' => $durationLabel,
            'duration_days' => $durationDays,
            'airline' => $airlineName,
            'airline_logo' => $airlineLogo,
            'hotel_makkah' => $firstVariant?->hotelMakkah?->name ?: ($pkg->hotel_makkah ?? '-'),
            'hotel_madinah' => $firstVariant?->hotelMadinah?->name ?: ($pkg->hotel_madinah ?? '-'),
            'price' => $price,
            'price_formatted' => $priceFormatted,
            'seats_available' => $seatsLeft,
            'is_sold_out' => $isSoldOut,
        ];
    });

    $totalPackages = $allPackages->count();
    $categoryCounts = $allPackages->countBy('type');

    $airlineCounts = $allPackages
        ->pluck('airline')
        ->countBy()
        ->sortKeys();
    $airlineOptions = $airlineCounts->keys()->values();

    $durationMeta = $allPackages
        ->map(fn($p) => ['label' => $p['duration'], 'days' => (int) $p['duration_days']])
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
        ->filter(fn($v) => $v > 0)
        ->values();
    $lowestPrice = (float) ($priceValues->min() ?? 0);
    $highestPrice = (float) ($priceValues->max() ?? 0);
    $priceCap = $highestPrice > 0 ? (int) (ceil($highestPrice / 1000000) * 1000000) : 100000000;
    $priceStep = 500000;
    $lowestPriceLabel = $lowestPrice > 0 ? 'Mulai Rp ' . number_format($lowestPrice, 0, ',', '.') : 'Rp 0';
    $priceMaxLabel = 'Rp ' . number_format($priceCap, 0, ',', '.');

    $catalogConfig = [
        'category' => 'all',
        'priceMax' => $priceCap,
        'airlines' => $airlineOptions->all(),
        'durations' => $durationOptions->all(),
        'packages' => $allPackages->map(function ($p) {
            return [
                'id' => $p['id'],
                'type' => $p['type'],
                'airline' => $p['airline'],
                'duration' => $p['duration'],
                'price' => $p['price'],
            ];
        })->values()->all(),
    ];
@endphp

@once
    <link rel="stylesheet" href="{{ asset('css/paket-index.css') }}?v={{ @filemtime(public_path('css/paket-index.css')) ?: '1' }}">
    <style>
        .pkg-picker-wrap .pl-layout--picker {
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 20px;
        }
        .pkg-picker-wrap .pl-layout--no-sidebar {
            grid-template-columns: minmax(0, 1fr);
        }
        .pkg-picker-wrap .pl-card {
            cursor: pointer;
        }
        .pkg-picker-wrap .pl-card.is-selected {
            border-color: #14523c;
            box-shadow: 0 0 0 2px rgba(20, 82, 60, .25), 0 14px 28px rgba(8, 36, 26, .12);
        }
        .pkg-picker-wrap .pl-card-link {
            cursor: pointer;
        }
        @media (max-width: 1024px) {
            .pkg-picker-wrap .pl-layout--picker {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
    <script>
        window.packageCatalogPicker = function (config) {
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
                    var grid = this.$refs.grid;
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
                }
            };
        };
    </script>
@endonce

<div class="pkg-list-page pkg-picker-wrap"
     x-data="packageCatalogPicker({{ Illuminate\Support\Js::from($catalogConfig) }})">
    <div class="pl-layout {{ $showSidebar ? 'pl-layout--picker' : 'pl-layout--no-sidebar' }}">

        @if($showSidebar)
            <aside class="pl-sidebar" aria-label="Filter paket">
                @include('pages.paket.partials.filter-panel')
            </aside>
        @endif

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
                <div class="pl-grid" :class="view" x-ref="grid">
                    @foreach($allPackages as $package)
                        @php
                            $clickExpr = str_replace('__ID__', (string) $package['id'], $onSelect);
                            $detailExpr = $detailAction ? str_replace('__ID__', (string) $package['id'], $detailAction) : null;
                        @endphp
                        <article class="pl-card"
                                 role="button"
                                 tabindex="0"
                                 data-package-id="{{ $package['id'] }}"
                                 data-order="{{ $loop->index }}"
                                 data-price="{{ $package['price'] }}"
                                 data-departure="{{ $package['departure_date_raw'] }}"
                                 data-duration="{{ $package['duration_days'] }}"
                                 x-show="isVisible({{ $package['id'] }})"
                                 :class="{ 'is-selected': {{ $selectedExpr }} == {{ $package['id'] }} }"
                                 @click="{{ $clickExpr }}"
                                 @keydown.enter.prevent.self="$el.click()"
                                 @keydown.space.prevent.self="$el.click()">
                            <div class="pl-card-link">
                                <div class="pl-card-img">
                                    <img src="{{ $package['thumbnail'] }}"
                                         alt="{{ $package['name'] }}"
                                         width="480" height="480"
                                         loading="lazy" decoding="async">

                                    @if($package['is_sold_out'])
                                        <span class="pl-badge is-red">Sold Out</span>
                                    @else
                                        <span class="pl-badge" x-show="{{ $selectedExpr }} == {{ $package['id'] }}" x-cloak>Dipilih</span>
                                    @endif

                                    <div class="pl-info-bar">
                                        <span class="pl-pill">
                                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                            {{ $package['dep_short'] }}
                                        </span>
                                        <span class="pl-pill">
                                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            {{ $package['duration'] }}
                                        </span>
                                    </div>
                                </div>

                                <div class="pl-card-body">
                                    <h3 class="pl-title">{{ $package['name'] }}</h3>

                                    <div class="pl-chips">
                                        @if($package['airline'] !== '' && $package['airline'] !== 'Lainnya')
                                            <span class="pl-chip is-airline">
                                                @if(!empty($package['airline_logo']))
                                                    <span class="pl-chip-logo">
                                                        <img src="{{ $package['airline_logo'] }}" alt="" loading="lazy">
                                                    </span>
                                                @endif
                                                <span class="pl-chip-text">{{ $package['airline'] }}</span>
                                            </span>
                                        @endif
                                        @if(!$package['is_sold_out'] && $package['seats_available'] > 0 && $package['seats_available'] <= 5)
                                            <span class="pl-chip is-plain is-warn">Sisa {{ $package['seats_available'] }} seat</span>
                                        @endif
                                    </div>

                                    <div class="pl-hotels">
                                        <div class="pl-hotel-row">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                                            <span title="{{ $package['hotel_makkah'] }}">{{ $package['hotel_makkah'] }}</span>
                                        </div>
                                        <div class="pl-hotel-row">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                                            <span title="{{ $package['hotel_madinah'] }}">{{ $package['hotel_madinah'] }}</span>
                                        </div>
                                    </div>

                                    <div class="pl-footer">
                                        <div class="pl-price-box">
                                            <span class="pl-price-lbl">Mulai dari</span>
                                            <span class="pl-price">{{ $package['price_formatted'] }} <small>/ orang</small></span>
                                        </div>
                                        @if($detailRouteName && !empty($package['slug']))
                                            <a href="{{ route($detailRouteName, $package['slug']) }}"
                                               @click.stop
                                               class="pl-detail-btn no-underline">
                                                Detail
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                                            </a>
                                        @elseif(!empty($package['slug']))
                                            <a href="{{ route('paket.detail', $package['slug']) }}"
                                               target="_blank"
                                               rel="noopener"
                                               @click.stop
                                               class="pl-detail-btn no-underline">
                                                Detail
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                                            </a>
                                        @elseif($detailExpr)
                                            <button type="button"
                                                    @click.stop="{{ $detailExpr }}"
                                                    class="pl-detail-btn cursor-pointer border-0">
                                                Detail
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                                            </button>
                                        @else
                                            <span class="pl-detail-btn">
                                                <span x-text="{{ $selectedExpr }} == {{ $package['id'] }} ? 'Dipilih' : 'Pilih'">Pilih</span>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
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

    {{-- Drawer Filter Mobile --}}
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
