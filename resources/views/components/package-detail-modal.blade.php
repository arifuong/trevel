@props(['packages'])

@php
    $airlineLogoResolver = function (?object $airline): ?string {
        if (!$airline) {
            return null;
        }
        if (!empty($airline->logo)) {
            return \App\Helpers\ImageHelper::url($airline->logo);
        }
        $code = strtoupper((string) ($airline->code ?? ''));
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
            $lowerName = strtolower((string) ($airline->name ?? ''));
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
        return $path ? asset($path) : null;
    };

    $detailMap = collect($packages)->mapWithKeys(function ($pkg) use ($airlineLogoResolver) {
        $variants = ($pkg->variants ?? collect())->map(function ($var) use ($airlineLogoResolver) {
            $airlines = ($var->airlines ?? collect())->map(function ($a) use ($airlineLogoResolver) {
                return [
                    'id' => $a->id,
                    'name' => $a->name,
                    'code' => $a->code,
                    'logo' => $airlineLogoResolver($a),
                ];
            })->values()->all();

            $hotelMakkah = $var->hotelMakkah;
            $hotelMadinah = $var->hotelMadinah;

            $prices = ($var->prices ?? collect())
                ->where('is_active', true)
                ->filter(fn($p) => (float) $p->normal_price > 0)
                ->map(function ($p) {
                    $hasPromo = $p->promo_price && (float) $p->promo_price > 0;
                    return [
                        'id' => $p->id,
                        'room_type' => $p->room_type,
                        'room_label' => $p->room_label,
                        'normal_price' => (float) $p->normal_price,
                        'normal_price_formatted' => $p->normal_price_formatted,
                        'promo_price' => $hasPromo ? (float) $p->promo_price : null,
                        'promo_price_formatted' => $hasPromo ? $p->promo_price_formatted : null,
                        'effective_price' => (float) $p->effective_price,
                        'effective_price_formatted' => $p->effective_price_formatted,
                    ];
                })->values()->all();

            return [
                'id' => (int) $var->id,
                'name' => $var->name,
                'airlines_display' => $var->airlines_display ?: ($airlines[0]['name'] ?? '-'),
                'airlines' => $airlines,
                'departure_date_formatted' => $var->departure_date
                    ? \Illuminate\Support\Carbon::parse($var->departure_date)->translatedFormat('d M Y')
                    : null,
                'return_date_formatted' => $var->return_date
                    ? \Illuminate\Support\Carbon::parse($var->return_date)->translatedFormat('d M Y')
                    : null,
                'hotel_makkah_name' => $hotelMakkah?->name ?: '-',
                'hotel_makkah_star' => (int) ($hotelMakkah?->star_rating ?? 5),
                'hotel_makkah_distance' => $hotelMakkah?->distance_to_haram ?: 'Dekat Masjidil Haram',
                'hotel_makkah_photo' => $hotelMakkah?->main_photo ? \App\Helpers\ImageHelper::url($hotelMakkah->main_photo) : null,
                'hotel_madinah_name' => $hotelMadinah?->name ?: '-',
                'hotel_madinah_star' => (int) ($hotelMadinah?->star_rating ?? 4),
                'hotel_madinah_distance' => $hotelMadinah?->distance_to_haram ?: 'Dekat Masjid Nabawi',
                'hotel_madinah_photo' => $hotelMadinah?->main_photo ? \App\Helpers\ImageHelper::url($hotelMadinah->main_photo) : null,
                'prices' => $prices,
                'lowest_price_formatted' => $var->lowest_price_formatted,
                'is_sold_out' => (bool) ($var->is_sold_out ?? false),
            ];
        })->values()->all();

        $durationRaw = trim((string) ($pkg->duration ?? ''));
        $durationText = $durationRaw !== ''
            ? (preg_match('/hari/i', $durationRaw) ? $durationRaw : $durationRaw . ' Hari')
            : '-';

        $firstVar = $variants[0] ?? null;
        $itineraryRaw = trim((string) ($pkg->itinerary ?? ''));
        $itineraryLines = $itineraryRaw !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $itineraryRaw))))
            : [];

        return [
            (int) $pkg->id => [
                'id' => (int) $pkg->id,
                'name' => $pkg->name,
                'type' => $pkg->type ?? 'umrah',
                'thumbnail' => $pkg->thumbnail,
                'duration' => $durationText,
                'airline' => $firstVar['airlines_display'] ?? 'Maskapai Terpercaya',
                'airline_departure_logo' => $firstVar['airlines'][0]['logo'] ?? null,
                'departure_date_formatted' => $pkg->departure_date
                    ? \Illuminate\Support\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y')
                    : ($firstVar['departure_date_formatted'] ?? 'Segera Diumumkan'),
                'description' => $pkg->description ?: 'Perjalanan ibadah penuh kekhusyukan bersama PT. Zein Internasional dengan fasilitas terbaik, kepastian seat, dan pembimbing berpengalaman.',
                'itinerary_lines' => $itineraryLines,
                'includes_list' => ($pkg->includes ?? collect())->pluck('item')->values()->all(),
                'excludes_list' => ($pkg->excludes ?? collect())->pluck('item')->values()->all(),
                'variants' => $variants,
                'lowest_price_formatted' => $pkg->lowest_price_formatted ?: '-',
            ],
        ];
    });
@endphp

@once
    <link rel="stylesheet" href="{{ asset('css/paket-detail.css') }}?v={{ @filemtime(public_path('css/paket-detail.css')) ?: '1' }}">
    <style>
        .pkg-detail-modal-shell {
            width: 100%;
            max-width: 1180px;
            max-height: 92vh;
            overflow-y: auto;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 28px 70px rgba(8, 36, 26, .32);
            position: relative;
        }
        .pkg-detail-modal-shell .pkg-hero {
            padding: 28px 0 32px;
        }
        .pkg-detail-modal-shell .pkg-hero-card img {
            cursor: default;
        }
        .pkg-detail-modal-shell .detail-layout {
            padding: 24px 0 32px;
        }
        .pkg-detail-modal-shell .sidebar-sticky {
            position: sticky;
            top: 16px;
        }
        .pkg-detail-modal-close-wrap {
            position: sticky;
            top: 0;
            z-index: 40;
            height: 0;
            overflow: visible;
            display: flex;
            justify-content: flex-end;
            padding: 12px 14px 0 0;
            pointer-events: none;
        }
        .pkg-detail-modal-close {
            pointer-events: auto;
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .32);
            background: rgba(8, 36, 26, .78);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 6px 18px rgba(8, 36, 26, .25);
            transition: background .2s;
        }
        .pkg-detail-modal-close:hover {
            background: rgba(8, 36, 26, .95);
        }
    </style>
    <script>
        window.packageDetailModal = function (packagesById) {
            return {
                isOpen: false,
                packagesById: packagesById || {},
                pkg: null,
                selectedVariantId: null,
                selectedRoomType: 'quad',

                open(packageId) {
                    const found = this.packagesById[packageId] || this.packagesById[String(packageId)] || null;
                    if (!found) return;
                    this.pkg = found;
                    const firstVar = found.variants?.[0] || null;
                    this.selectedVariantId = firstVar ? firstVar.id : null;
                    const firstPrice = firstVar?.prices?.[0] || null;
                    this.selectedRoomType = firstPrice ? firstPrice.room_type : 'quad';
                    this.isOpen = true;
                    document.body.classList.add('overflow-hidden');
                },

                close() {
                    this.isOpen = false;
                    document.body.classList.remove('overflow-hidden');
                },

                get activeVariant() {
                    if (!this.pkg || !this.pkg.variants?.length) return null;
                    return this.pkg.variants.find(v => v.id == this.selectedVariantId) || this.pkg.variants[0];
                },

                get roomTabs() {
                    return this.activeVariant?.prices || [];
                },

                get activePriceObj() {
                    const tabs = this.roomTabs;
                    if (!tabs.length) return null;
                    return tabs.find(t => t.room_type === this.selectedRoomType) || tabs[0];
                },

                selectVariant(variantId) {
                    this.selectedVariantId = variantId;
                    const firstPrice = this.activeVariant?.prices?.[0];
                    if (firstPrice && !this.activeVariant.prices.some(p => p.room_type === this.selectedRoomType)) {
                        this.selectedRoomType = firstPrice.room_type;
                    }
                },

                stars(n) {
                    const count = Math.max(1, Math.min(5, Number(n || 5)));
                    return '★'.repeat(count);
                },

                roomSummary() {
                    const labels = this.roomTabs.map(t => t.room_label || t.room_type);
                    return labels.length ? labels.join(' / ') : 'Quad / Triple / Double';
                },

                choosePackage() {
                    if (!this.pkg) return;
                    this.$dispatch('select-package-from-detail', {
                        packageId: this.pkg.id,
                        variantId: this.activeVariant?.id || null,
                        roomType: this.activePriceObj?.room_type || null,
                    });
                    this.close();
                }
            };
        };
    </script>
@endonce

<div x-data="packageDetailModal({{ Illuminate\Support\Js::from($detailMap) }})"
     @open-package-detail.window="open($event.detail)"
     @keydown.escape.window="if (isOpen) close()"
     {{ $attributes }}>
    <template x-teleport="body">
        <div x-show="isOpen"
             x-cloak
             class="fixed inset-0 z-[110] flex items-center justify-center p-3 sm:p-5 bg-black/65 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             @click.self="close()">

            <div class="pkg-detail-modal-shell pkg-page my-auto" @click.stop>
                <div class="pkg-detail-modal-close-wrap">
                    <button type="button" class="pkg-detail-modal-close" @click="close()" aria-label="Tutup detail paket">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <template x-if="pkg">
                    <div>
                        {{-- ═══ HERO PAKET ═══ --}}
                        <section class="pkg-hero">
                            <div class="pkg-hero-bg" aria-hidden="true">
                                <img src="{{ asset('images/logo-zein-white.webp') }}" alt="">
                            </div>
                            <div class="pkg-hero-bgimg" :style="'background-image:url(\'' + pkg.thumbnail + '\')'" aria-hidden="true"></div>
                            <div class="pkg-hero-overlay" aria-hidden="true"></div>
                            <div class="pkg-hero-content">
                                <div class="pkg-container">
                                    <div class="pkg-hero-inner">
                                        <div class="pkg-hero-text">
                                            <div class="pkg-hero-badges">
                                                <template x-if="pkg.airline">
                                                    <span class="pkg-hero-badge glass">
                                                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                        <span x-text="pkg.airline"></span>
                                                    </span>
                                                </template>
                                            </div>
                                            <h1 x-text="pkg.name"></h1>
                                            <div class="pkg-hero-meta">
                                                <div class="pkg-hero-meta-item">
                                                    <svg class="clock-icon clock-icon--inverse" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    <span x-text="pkg.duration"></span>
                                                </div>
                                                <div class="pkg-hero-meta-item">
                                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                    <span x-text="pkg.airline || 'Maskapai Terpercaya'"></span>
                                                </div>
                                                <div class="pkg-hero-meta-item">
                                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7M8 10h1M8 14h1"/></svg>
                                                    Hotel Makkah &amp; Madinah
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pkg-hero-card">
                                            <img :src="pkg.thumbnail" :alt="pkg.name" loading="lazy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- ═══ LAYOUT UTAMA ═══ --}}
                        <section class="detail-layout">
                            <div class="pkg-container">
                                <div class="detail-row">
                                    {{-- KOLOM KIRI --}}
                                    <div class="detail-main">
                                        {{-- HIGHLIGHT STATS --}}
                                        <div class="detail-block">
                                            <div class="pkg-highlights">
                                                <div class="pkg-hl-item">
                                                    <div class="pkg-hl-icon">
                                                        <svg class="clock-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    </div>
                                                    <span class="pkg-hl-val" x-text="pkg.duration"></span>
                                                    <span class="pkg-hl-lbl">Durasi Trip</span>
                                                </div>
                                                <div class="pkg-hl-item">
                                                    <div class="pkg-hl-icon">
                                                        <template x-if="pkg.airline_departure_logo">
                                                            <img :src="pkg.airline_departure_logo" :alt="pkg.airline" loading="lazy">
                                                        </template>
                                                        <template x-if="!pkg.airline_departure_logo">
                                                            <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                        </template>
                                                    </div>
                                                    <span class="pkg-hl-val" x-text="activeVariant?.airlines_display || pkg.airline"></span>
                                                    <span class="pkg-hl-lbl">Maskapai</span>
                                                </div>
                                                <div class="pkg-hl-item">
                                                    <div class="pkg-hl-icon">
                                                        <svg viewBox="0 0 48 48" aria-hidden="true">
                                                            <path fill="currentColor" d="M8.5 8h31A2.5 2.5 0 0 1 42 10.5V13H6v-2.5A2.5 2.5 0 0 1 8.5 8ZM9 15h30v22H9zM5.5 37h37a1.5 1.5 0 0 1 0 3h-37a1.5 1.5 0 0 1 0-3Z"/>
                                                            <path fill="#ffffff" d="M14 18h6v5h-6zM22 18h6v5h-6zM30 18h5v5h-5zM14 26h6v5h-6zM22 26h6v5h-6zM30 26h5v5h-5z"/>
                                                            <path fill="#ffffff" d="M20.5 37v-4a3.5 3.5 0 0 1 7 0v4z"/>
                                                        </svg>
                                                    </div>
                                                    <span class="pkg-hl-val">Makkah &amp; Madinah</span>
                                                    <span class="pkg-hl-lbl">Hotel &amp; Akomodasi</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- HOTEL & AKOMODASI --}}
                                        <div class="detail-block">
                                            <div class="detail-block-title">
                                                <span class="dbt-icon">
                                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                                        <path fill="currentColor" d="M8.5 8h31A2.5 2.5 0 0 1 42 10.5V13H6v-2.5A2.5 2.5 0 0 1 8.5 8ZM9 15h30v22H9zM5.5 37h37a1.5 1.5 0 0 1 0 3h-37a1.5 1.5 0 0 1 0-3Z"/>
                                                        <path fill="#eef1f5" d="M14 18h6v5h-6zM22 18h6v5h-6zM30 18h5v5h-5zM14 26h6v5h-6zM22 26h6v5h-6zM30 26h5v5h-5z"/>
                                                        <path fill="#eef1f5" d="M20.5 37v-4a3.5 3.5 0 0 1 7 0v4z"/>
                                                    </svg>
                                                </span>
                                                Hotel &amp; Akomodasi
                                            </div>
                                            <div class="hotel-cards">
                                                <div class="hotel-card">
                                                    <div class="hotel-card-img">
                                                        <div class="hotel-card-img-bg" :style="activeVariant?.hotel_makkah_photo ? 'background-image:url(\'' + activeVariant.hotel_makkah_photo + '\')' : ''"></div>
                                                        <span class="hotel-card-img-empty" x-show="!activeVariant?.hotel_makkah_photo">
                                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7"/></svg>
                                                        </span>
                                                        <span class="hotel-city-tag">
                                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.8 5.6H20l-4.9 3.5 1.9 5.9L12 13.4 7 17l1.9-5.9L4 7.6h6.2L12 2z"/></svg>
                                                            Makkah
                                                        </span>
                                                    </div>
                                                    <div class="hotel-card-body">
                                                        <h5 x-text="activeVariant?.hotel_makkah_name || '-'"></h5>
                                                        <div class="hotel-stars" x-text="stars(activeVariant?.hotel_makkah_star)"></div>
                                                        <div class="hotel-card-meta">
                                                            <span>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M4 12h16"/></svg>
                                                                <span x-text="activeVariant?.hotel_makkah_distance || 'Dekat Masjidil Haram'"></span>
                                                            </span>
                                                            <span>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M4 21h16M8 7h1M8 11h1M8 15h1M16 11h2a2 2 0 0 1 2 2v8"/></svg>
                                                                <span x-text="roomSummary()"></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="hotel-card">
                                                    <div class="hotel-card-img">
                                                        <div class="hotel-card-img-bg" :style="activeVariant?.hotel_madinah_photo ? 'background-image:url(\'' + activeVariant.hotel_madinah_photo + '\')' : ''"></div>
                                                        <span class="hotel-card-img-empty" x-show="!activeVariant?.hotel_madinah_photo">
                                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7"/></svg>
                                                        </span>
                                                        <span class="hotel-city-tag">
                                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.8 5.6H20l-4.9 3.5 1.9 5.9L12 13.4 7 17l1.9-5.9L4 7.6h6.2L12 2z"/></svg>
                                                            Madinah
                                                        </span>
                                                    </div>
                                                    <div class="hotel-card-body">
                                                        <h5 x-text="activeVariant?.hotel_madinah_name || '-'"></h5>
                                                        <div class="hotel-stars" x-text="stars(activeVariant?.hotel_madinah_star)"></div>
                                                        <div class="hotel-card-meta">
                                                            <span>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M4 12h16"/></svg>
                                                                <span x-text="activeVariant?.hotel_madinah_distance || 'Dekat Masjid Nabawi'"></span>
                                                            </span>
                                                            <span>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M4 21h16M8 7h1M8 11h1M8 15h1M16 11h2a2 2 0 0 1 2 2v8"/></svg>
                                                                <span x-text="roomSummary()"></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- INFORMASI PENERBANGAN --}}
                                        <div class="detail-block">
                                            <div class="detail-block-title">
                                                <span class="dbt-icon">
                                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                </span>
                                                Informasi Penerbangan
                                            </div>
                                            <div class="flight-itinerary">
                                                <template x-if="(activeVariant?.airlines || []).length > 0">
                                                    <div>
                                                        <template x-for="flight in [
                                                            { direction: 'Berangkat', from: 'Indonesia', to: 'Arab Saudi', airline: activeVariant.airlines[0], date: activeVariant.departure_date_formatted },
                                                            { direction: 'Pulang', from: 'Arab Saudi', to: 'Indonesia', airline: activeVariant.airlines[1] || activeVariant.airlines[0], date: activeVariant.return_date_formatted }
                                                        ]" :key="flight.direction">
                                                            <div class="flight-leg">
                                                                <div class="airline-logo-box flight-leg-logo">
                                                                    <template x-if="flight.airline && flight.airline.logo">
                                                                        <img :src="flight.airline.logo" :alt="flight.airline.name" loading="lazy">
                                                                    </template>
                                                                    <span class="airline-logo-txt" x-show="!flight.airline || !flight.airline.logo" x-text="flight.airline?.code || 'PESAWAT'"></span>
                                                                </div>
                                                                <div class="flight-leg-content">
                                                                    <div class="flight-route-line">
                                                                        <div class="flight-route-point">
                                                                            <strong x-text="flight.from"></strong>
                                                                            <span class="flight-number" x-text="flight.airline ? flight.airline.name + ' · Nomor penerbangan menyusul' : 'Nomor penerbangan menyusul'"></span>
                                                                        </div>
                                                                        <span class="flight-route-arrow" aria-hidden="true">→</span>
                                                                        <div class="flight-route-point flight-route-destination">
                                                                            <strong x-text="flight.to"></strong>
                                                                            <span x-text="flight.direction === 'Berangkat' ? 'Tujuan perjalanan' : 'Kepulangan'"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flight-times">
                                                                        <span>
                                                                            <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                                            <span x-text="flight.direction + ' ' + (flight.date || 'tanggal menyusul')"></span>
                                                                        </span>
                                                                        <span>
                                                                            <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                                                            Waktu penerbangan dikonfirmasi maskapai
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="!(activeVariant?.airlines || []).length">
                                                    <p class="airline-empty">Informasi maskapai akan diinformasikan oleh tim kami saat konfirmasi keberangkatan.</p>
                                                </template>
                                            </div>
                                        </div>

                                        {{-- ITINERARI PERJALANAN --}}
                                        <div class="detail-block">
                                            <div class="detail-block-title">
                                                <span class="dbt-icon">
                                                    <svg fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path fill="currentColor" d="M16 2.5c-2.2 0-4 1.8-4 4 0 2.9 4 7 4 7s4-4.1 4-7c0-2.2-1.8-4-4-4zm0 5.6a1.6 1.6 0 1 1 0-3.2 1.6 1.6 0 0 1 0 3.2z"/>
                                                        <path fill="currentColor" d="M7.5 10.5c-2.2 0-4 1.8-4 4 0 2.9 4 7 4 7s4-4.1 4-7c0-2.2-1.8-4-4-4zm0 5.6a1.6 1.6 0 1 1 0-3.2 1.6 1.6 0 0 1 0 3.2z"/>
                                                        <path d="M16 12.5c0 1.7-4.6.9-4.6 2.8 0 1.8 4.6.9 4.6 2.7 0 .7-.6 1.2-1.3 1.2H8.8" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                                Itinerari Perjalanan
                                            </div>
                                            <div class="itinerary-list" x-show="(pkg.itinerary_lines || []).length > 0">
                                                <template x-for="(line, idx) in (pkg.itinerary_lines || [])" :key="idx">
                                                    <div class="itin-item">
                                                        <div class="itin-day-col">
                                                            <div class="itin-day-num" x-text="idx + 1"></div>
                                                            <div class="itin-line"></div>
                                                        </div>
                                                        <div class="itin-content">
                                                            <div class="itin-day-label" x-text="'Hari ke-' + (idx + 1)"></div>
                                                            <div class="itin-activities">
                                                                <div class="itin-act">
                                                                    <span class="itin-bullet"></span>
                                                                    <span x-text="line"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <p class="itinerary-fallback" x-show="!(pkg.itinerary_lines || []).length" x-text="pkg.description"></p>
                                        </div>

                                        {{-- SUDAH TERMASUK & TIDAK TERMASUK --}}
                                        <div class="detail-block">
                                            <div class="detail-block-title">
                                                <span class="dbt-icon">
                                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                        <path d="M2.8 6.2l1.7 1.7 3.2-3.4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M2.8 12.2l1.7 1.7 3.2-3.4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <circle cx="4.6" cy="18" r="1.7" fill="currentColor"/>
                                                        <rect x="10" y="4.9" width="11" height="2.3" rx="1.15" fill="currentColor"/>
                                                        <rect x="10" y="10.9" width="11" height="2.3" rx="1.15" fill="currentColor"/>
                                                        <rect x="10" y="16.9" width="11" height="2.3" rx="1.15" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                Sudah Termasuk &amp; Tidak Termasuk
                                            </div>
                                            <div class="incex-grid">
                                                <div class="incex-col inc">
                                                    <h5>
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.2l2.4 2.4 4.6-5"/></svg>
                                                        Sudah Termasuk
                                                    </h5>
                                                    <ul class="incex-list">
                                                        <template x-for="(item, iIdx) in (pkg.includes_list || [])" :key="'inc-' + iIdx">
                                                            <li>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                                <span x-text="item"></span>
                                                            </li>
                                                        </template>
                                                    </ul>
                                                </div>
                                                <div class="incex-col exc">
                                                    <h5>
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l6 6M15 9l-6 6"/></svg>
                                                        Tidak Termasuk
                                                    </h5>
                                                    <ul class="incex-list">
                                                        <template x-for="(item, eIdx) in (pkg.excludes_list || [])" :key="'exc-' + eIdx">
                                                            <li>
                                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                <span x-text="item"></span>
                                                            </li>
                                                        </template>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- YANG PERLU DIBAWA --}}
                                        <div class="detail-block">
                                            <div class="detail-block-title">
                                                <span class="dbt-icon">
                                                    <svg fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M8 9V7a4 4 0 0 1 8 0v2" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                                        <path fill="currentColor" d="M7 8.5h10a3 3 0 0 1 3 3V18a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3v-6.5a3 3 0 0 1 3-3Z"/>
                                                        <circle cx="9" cy="12" r="1.1" fill="#fff"/>
                                                        <circle cx="15" cy="12" r="1.1" fill="#fff"/>
                                                    </svg>
                                                </span>
                                                Yang Perlu Dibawa
                                            </div>
                                            <div class="prep-grid">
                                                @foreach([
                                                    'Paspor asli dengan masa berlaku minimal 7 bulan sebelum jadwal keberangkatan.',
                                                    'Nama di paspor minimal 2 (dua) kata, sesuai dengan dokumen kependudukan.',
                                                    'Soft file pas foto 4×6 berwarna latar putih dengan fokus wajah 80%.',
                                                    'Soft file KTP dan Kartu Keluarga (KK).',
                                                    'Buku vaksin meningitis / sertifikat vaksin yang berlaku.',
                                                    'Pendaftaran disertai deposit awal, pelunasan maksimal 3 minggu sebelum keberangkatan.',
                                                ] as $prep)
                                                    <div class="prep-item">
                                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l4 4v14H7V3zM14 3v4h4M9.5 12h5M9.5 16h5"/></svg>
                                                        <span>{{ $prep }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    {{-- KOLOM KANAN: HARGA & VARIAN --}}
                                    <aside class="detail-sidebar">
                                        <div class="sidebar-sticky">
                                            <div class="booking-card">
                                                <div class="booking-header">
                                                    <h3>Harga Paket</h3>
                                                    <p>Pilih varian &amp; tipe kamar yang sesuai</p>
                                                </div>
                                                <div class="booking-body">
                                                    <template x-if="(pkg.variants || []).length > 1">
                                                        <div class="mb-3 space-y-1.5">
                                                            <label class="block text-[11px] font-bold uppercase tracking-wider text-text-muted">Varian Paket</label>
                                                            <div class="flex flex-wrap gap-1.5">
                                                                <template x-for="v in pkg.variants" :key="v.id">
                                                                    <button type="button"
                                                                            @click="selectVariant(v.id)"
                                                                            :class="activeVariant?.id === v.id ? 'bg-primary text-white border-primary' : 'bg-white text-ink border-border hover:border-primary'"
                                                                            class="px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold transition-all cursor-pointer"
                                                                            x-text="v.name"></button>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <div class="price-tabs" x-show="roomTabs.length > 0">
                                                        <template x-for="tab in roomTabs" :key="tab.room_type">
                                                            <button type="button"
                                                                    class="price-tab"
                                                                    :class="{ 'is-active': selectedRoomType === tab.room_type }"
                                                                    @click="selectedRoomType = tab.room_type"
                                                                    x-text="tab.room_label || tab.room_type"></button>
                                                        </template>
                                                    </div>

                                                    <div class="booking-price-box">
                                                        <span class="bpb-lbl" x-text="'Harga ' + (activePriceObj?.room_label || 'Mulai dari')"></span>
                                                        <template x-if="activePriceObj?.promo_price_formatted">
                                                            <span class="block text-xs text-text-muted line-through" x-text="activePriceObj.normal_price_formatted"></span>
                                                        </template>
                                                        <div class="bpb-price" x-text="activePriceObj?.effective_price_formatted || activeVariant?.lowest_price_formatted || pkg.lowest_price_formatted"></div>
                                                        <span class="bpb-note">per jamaah</span>
                                                    </div>

                                                    <div class="mt-4 flex flex-col gap-2">
                                                        <button type="button"
                                                                @click="choosePackage()"
                                                                class="w-full py-3 px-4 rounded-xl bg-primary hover:bg-primary-hover text-white text-xs font-bold shadow-md transition-all cursor-pointer">
                                                            Pilih Paket Ini
                                                        </button>
                                                        <button type="button"
                                                                @click="close()"
                                                                class="w-full py-2.5 px-4 rounded-xl border border-border-strong bg-white hover:bg-paper text-ink text-xs font-semibold transition-all cursor-pointer">
                                                            Tutup
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </aside>
                                </div>
                            </div>
                        </section>
                    </div>
                </template>
            </div>
        </div>
    </template>
</div>
