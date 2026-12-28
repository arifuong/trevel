@php
    $ogImg = !empty($package['thumbnail'])
        ? (str_starts_with($package['thumbnail'], 'http') ? $package['thumbnail'] : url($package['thumbnail']))
        : asset('images/hero-1200.webp');
    $ogDesc = 'Paket ' . $package['name'] . ' (' . ($package['duration'] ?? '12 Hari') . ') mulai dari ' . $package['price_formatted'] . '. Hotel Makkah ' . ($package['hotel_makkah'] ?? 'Bintang 5') . ' & Madinah ' . ($package['hotel_madinah'] ?? 'Bintang 4') . ' bersama PT. Zein Internasional.';
@endphp

<x-layouts.main
    :title="$package['name'] . ' — PT. Zein Internasional'"
    :metaDescription="$ogDesc"
    :ogImage="$ogImg"
    ogType="product"
    :company="$company">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/paket-detail.css') }}?v={{ @filemtime(public_path('css/paket-detail.css')) ?: '1' }}">
    @endpush

    @php
        $variants = $package['variants'] ?? [];
        $firstVariant = $variants[0] ?? null;
        $variantsJson = json_encode($variants);
        $packageIncludesJson = json_encode($package['includes'] ?? []);
        $packageExcludesJson = json_encode($package['excludes'] ?? []);
        $packageDescJson = json_encode($package['description'] ?? '');
        $packageItineraryJson = json_encode($package['itinerary'] ?? '');
        $defaultRoomType = 'quad';
        if (!empty($firstVariant['prices'][0]['room_type'])) {
            $defaultRoomType = $firstVariant['prices'][0]['room_type'];
        }
        $whatsapp = $company['whatsapp'] ?? '6281222222562';
        $waText = 'Assalamu\'alaikum PT. Zein Internasional, saya ingin bertanya tentang paket ' . $package['name'];
        $waHref = 'https://wa.me/' . $whatsapp . '?text=' . urlencode($waText);
        $heroImage = $package['thumbnail'] ?: asset('images/hero-1200.webp');
        $firstHotelMakkah = $firstVariant['hotel_makkah_name'] ?? $package['hotel_makkah'] ?? 'Hotel Makkah';
        $firstHotelMadinah = $firstVariant['hotel_madinah_name'] ?? $package['hotel_madinah'] ?? 'Hotel Madinah';
    @endphp

    <div class="pkg-page overflow-x-hidden"
         x-data="{
            variants: {{ $variantsJson }},
            departures: @js($packageSchedules),
            defaultDescription: {{ $packageDescJson }},
            packageItinerary: {{ $packageItineraryJson }},
            packageIncludes: {{ $packageIncludesJson }},
            packageExcludes: {{ $packageExcludesJson }},
            activeIndex: 0,
            selectedRoomType: '{{ $defaultRoomType }}',
            variantSheetOpen: false,
            calendarOpen: false,
            lightboxOpen: false,
            lightboxImage: '',
            booking: { name: '', phone: '', email: '' },
            flightDates: @js([
                'departure' => $package['departure_date'] ?? 'Jadwal menyusul',
                'return' => $package['return_date'] ?? 'Jadwal menyusul',
            ]),

            init() {
                this.onVariantChange();
            },

            get activeVariant() {
                return this.variants && this.variants.length > 0 ? this.variants[this.activeIndex] : null;
            },

            get activePrices() {
                return (this.activeVariant && this.activeVariant.prices) ? this.activeVariant.prices : [];
            },

            get roomTabs() {
                return this.activePrices.map((p) => ({
                    room_type: p.room_type,
                    label: this.roomShortLabel(p.room_type),
                    short: this.shortPrice(p.effective_price || p.normal_price),
                }));
            },

            get activeRoomPrice() {
                if (!this.activePrices.length) return null;
                return this.activePrices.find((p) => p.room_type === this.selectedRoomType) || this.activePrices[0];
            },

            get displayPrice() {
                if (this.activeRoomPrice) return this.activeRoomPrice.effective_price_formatted;
                if (this.activeVariant) return this.activeVariant.lowest_price_formatted;
                return '{{ $package['price_formatted'] }}';
            },

            get normalPriceFormatted() {
                if (this.activeRoomPrice && this.activeRoomPrice.promo_price) return this.activeRoomPrice.normal_price_formatted;
                if (this.activeVariant) {
                    const price = this.activeVariant.prices.find((p) => p.room_type === this.selectedRoomType) || this.activeVariant.prices[0];
                    if (price && price.promo_price) return price.normal_price_formatted;
                }
                return null;
            },

            get priceNote() {
                const p = this.activeRoomPrice;
                return p ? ('Kamar ' + this.roomLongLabel(p.room_type) + ' — ' + this.occupancy(p.room_type)) : 'Harga paket per jamaah';
            },

            get airlineList() {
                return (this.activeVariant && this.activeVariant.airlines) ? this.activeVariant.airlines : [];
            },

            get departureAirline() {
                return this.airlineList[0] || null;
            },

            get returnAirline() {
                return this.airlineList[this.airlineList.length - 1] || this.departureAirline;
            },

            get itineraryLines() {
                const itinerary = String(this.packageItinerary || '').trim();
                if (itinerary) {
                    return itinerary.split(/\r?\n/).map((s) => s.trim()).filter((s) => s.length > 0);
                }
                const v = this.activeVariant;
                const raw = (v && v.description && String(v.description).trim()) ? v.description : (this.defaultDescription || '');
                return String(raw).split(/\r?\n/).map((s) => s.trim()).filter((s) => s.length > 0);
            },

            get includesList() {
                const v = this.activeVariant;
                if (v && v.includes && v.includes.length) return v.includes;
                return this.packageIncludes;
            },

            get excludesList() {
                const v = this.activeVariant;
                if (v && v.excludes && v.excludes.length) return v.excludes;
                return this.packageExcludes;
            },

            get registrationUrl() {
                let base = '{{ url('/paket/' . $package['slug'] . '/daftar') }}';
                let params = [];
                if (this.activeVariant) params.push('variant_id=' + this.activeVariant.id);
                if (this.selectedRoomType) params.push('room_type=' + this.selectedRoomType);
                return base + (params.length ? ('?' + params.join('&')) : '');
            },

            roomShortLabel(type) {
                if (type === 'double') return 'Double (2 org)';
                if (type === 'triple') return 'Triple (3 org)';
                return 'Quad (4 org)';
            },

            roomLongLabel(type) {
                if (type === 'double') return 'Double';
                if (type === 'triple') return 'Triple';
                if (type === 'quad') return 'Quad';
                return type ? (type.charAt(0).toUpperCase() + type.slice(1)) : '-';
            },

            occupancy(type) {
                if (type === 'double') return '2 orang per kamar';
                if (type === 'triple') return '3 orang per kamar';
                return '4 orang per kamar';
            },

            shortPrice(val) {
                const n = Number(val) || 0;
                if (!n) return '-';
                const jt = n / 1000000;
                return jt.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Jt';
            },

            onVariantChange() {
                const prices = this.activePrices;
                if (prices.length && !prices.some((p) => p.room_type === this.selectedRoomType)) {
                    this.selectedRoomType = prices[0].room_type;
                }
            },

            hotelName(city) {
                const v = this.activeVariant;
                if (city === 'makkah') return (v && v.hotel_makkah_name) || '{{ $firstHotelMakkah }}';
                return (v && v.hotel_madinah_name) || '{{ $firstHotelMadinah }}';
            },

            hotelStar(city) {
                const v = this.activeVariant;
                const n = city === 'makkah' ? (v && v.hotel_makkah_star) : (v && v.hotel_madinah_star);
                return Math.max(1, Math.min(5, parseInt(n) || 5));
            },

            hotelDistance(city) {
                const v = this.activeVariant;
                return city === 'makkah' ? (v && v.hotel_makkah_distance) : (v && v.hotel_madinah_distance);
            },

            hotelPhoto(city) {
                const v = this.activeVariant;
                if (!v) return null;
                const photos = city === 'makkah' ? (v.hotel_makkah_photos || []) : (v.hotel_madinah_photos || []);
                const main = city === 'makkah' ? v.hotel_makkah_main_photo : v.hotel_madinah_main_photo;
                return (photos[0] && photos[0].url) ? photos[0].url : (main || null);
            },

            hotelBg(city) {
                const url = this.hotelPhoto(city);
                return url ? ('background-image:url(' + url + ')') : '';
            },

            roomSummary() {
                if (!this.activePrices.length) return 'Quad / Triple / Double';
                return this.activePrices.map((p) => this.roomLongLabel(p.room_type)).join(' / ');
            },

            stars(n) {
                const count = Math.max(1, Math.min(5, parseInt(n) || 5));
                return '★'.repeat(count);
            },

            openLightbox(url) {
                if (!url) return;
                this.lightboxImage = url;
                this.lightboxOpen = true;
            }
         }">

        {{-- ═══ BREADCRUMB ═══ --}}
        <nav class="breadcrumb-wrap" aria-label="Breadcrumb">
            <div class="pkg-container">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5 9.5V21h5v-6h4v6h5V9.5"/></svg>
                            Beranda
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('paket') }}">Paket</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $package['name'] }}</li>
                </ol>
            </div>
        </nav>

        {{-- ═══ HERO PAKET ═══ --}}
        <section class="pkg-hero" id="sec-galeri">
            <div class="pkg-hero-bg" aria-hidden="true">
                <img src="{{ asset('images/logo-zein-white.webp') }}" alt="">
            </div>
            <div class="pkg-hero-bgimg" style="background-image:url('{{ $heroImage }}')" aria-hidden="true"></div>
            <div class="pkg-hero-overlay" aria-hidden="true"></div>
            <div class="pkg-hero-content">
                <div class="pkg-container">
                    <div class="pkg-hero-inner">
                        <div class="pkg-hero-text">
                            <div class="pkg-hero-badges">
                                @if(!empty($package['airline']))
                                    <span class="pkg-hero-badge glass">
                                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                        {{ $package['airline'] }}
                                    </span>
                                @endif
                            </div>
                            <h1>{{ $package['name'] }}</h1>
                            <div class="pkg-hero-meta">
                                <div class="pkg-hero-meta-item">
                                    <svg class="clock-icon clock-icon--inverse" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    {{ $package['duration'] }}
                                </div>
                                <div class="pkg-hero-meta-item">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                    {{ $package['airline'] ?? 'Maskapai Terpercaya' }}
                                </div>
                                <div class="pkg-hero-meta-item">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7M8 10h1M8 14h1"/></svg>
                                    Hotel Makkah &amp; Madinah
                                </div>
                            </div>
                        </div>
                        <div class="pkg-hero-card">
                            <img src="{{ $heroImage }}"
                                 alt="{{ $package['name'] }}"
                                 loading="eager"
                                 fetchpriority="high"
                                 @click="openLightbox('{{ $heroImage }}')">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══ LAYOUT UTAMA ═══ --}}
        <section class="detail-layout">
            <div class="pkg-container">
                <div class="detail-row">

                    {{-- ─── KOLOM KIRI ─── --}}
                    <div class="detail-main">

                        {{-- HIGHLIGHT STATS --}}
                        <div class="detail-block">
                            <div class="pkg-highlights">
                                <div class="pkg-hl-item">
                                    <div class="pkg-hl-icon">
                                        <svg class="clock-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </div>
                                    <span class="pkg-hl-val">{{ $package['duration'] }}</span>
                                    <span class="pkg-hl-lbl">Durasi Trip</span>
                                </div>
                                <div class="pkg-hl-item">
                                    <div class="pkg-hl-icon">
                                        @if(!empty($package['airline_departure_logo']))
                                            <img src="{{ $package['airline_departure_logo'] }}" alt="Logo {{ $package['airline'] }}" loading="lazy"
                                                 onerror="this.style.display='none'; if (this.nextElementSibling) { this.nextElementSibling.style.display='block'; }">
                                            <svg style="display:none" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                        @else
                                            <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                        @endif
                                    </div>
                                    <span class="pkg-hl-val">{{ $package['airline'] ?? 'Maskapai Terpercaya' }}</span>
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
                        <div class="detail-block" id="sec-hotel">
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
                                {{-- Hotel Makkah --}}
                                <div class="hotel-card">
                                    <div class="hotel-card-img">
                                        <div class="hotel-card-img-bg"
                                             :style="hotelBg('makkah')"
                                             @click="openLightbox(hotelPhoto('makkah'))"
                                             style="cursor: zoom-in;"></div>
                                        <span class="hotel-card-img-empty" x-show="!hotelPhoto('makkah')">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7"/></svg>
                                        </span>
                                        <span class="hotel-city-tag">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.8 5.6H20l-4.9 3.5 1.9 5.9L12 13.4 7 17l1.9-5.9L4 7.6h6.2L12 2z"/></svg>
                                            Makkah
                                        </span>
                                    </div>
                                    <div class="hotel-card-body">
                                        <h5 x-text="hotelName('makkah')">{{ $firstHotelMakkah }}</h5>
                                        <div class="hotel-stars" x-text="stars(hotelStar('makkah'))">★★★★★</div>
                                        <div class="hotel-card-meta">
                                            <span>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M4 12h16"/></svg>
                                                <span x-text="hotelDistance('makkah') || 'Dekat Masjidil Haram'">{{ $firstVariant['hotel_makkah_distance'] ?? 'Dekat Masjidil Haram' }}</span>
                                            </span>
                                            <span>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M4 21h16M8 7h1M8 11h1M8 15h1M16 11h2a2 2 0 0 1 2 2v8"/></svg>
                                                <span x-text="roomSummary()">Quad / Triple / Double</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Hotel Madinah --}}
                                <div class="hotel-card">
                                    <div class="hotel-card-img">
                                        <div class="hotel-card-img-bg"
                                             :style="hotelBg('madinah')"
                                             @click="openLightbox(hotelPhoto('madinah'))"
                                             style="cursor: zoom-in;"></div>
                                        <span class="hotel-card-img-empty" x-show="!hotelPhoto('madinah')">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v13M15 21V12h2a2 2 0 0 1 2 2v7"/></svg>
                                        </span>
                                        <span class="hotel-city-tag">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l1.8 5.6H20l-4.9 3.5 1.9 5.9L12 13.4 7 17l1.9-5.9L4 7.6h6.2L12 2z"/></svg>
                                            Madinah
                                        </span>
                                    </div>
                                    <div class="hotel-card-body">
                                        <h5 x-text="hotelName('madinah')">{{ $firstHotelMadinah }}</h5>
                                        <div class="hotel-stars" x-text="stars(hotelStar('madinah'))">★★★★</div>
                                        <div class="hotel-card-meta">
                                            <span>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M4 12h16"/></svg>
                                                <span x-text="hotelDistance('madinah') || 'Dekat Masjid Nabawi'">{{ $firstVariant['hotel_madinah_distance'] ?? 'Dekat Masjid Nabawi' }}</span>
                                            </span>
                                            <span>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M4 21h16M8 7h1M8 11h1M8 15h1M16 11h2a2 2 0 0 1 2 2v8"/></svg>
                                                <span x-text="roomSummary()">Quad / Triple / Double</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- INFORMASI PENERBANGAN / MASKAPAI --}}
                        <div class="detail-block" id="sec-jadwal-pesawat">
                            <div class="detail-block-title">
                                <span class="dbt-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                </span>
                                Informasi Penerbangan
                            </div>
                            <div class="flight-itinerary">
                                <template x-if="airlineList.length > 0">
                                    <div>
                                        <template x-for="flight in [
                                            { direction: 'Berangkat', from: 'Indonesia', to: 'Arab Saudi', airline: departureAirline, date: flightDates.departure },
                                            { direction: 'Pulang', from: 'Arab Saudi', to: 'Indonesia', airline: returnAirline, date: flightDates.return }
                                        ]" :key="flight.direction">
                                            <div class="flight-leg">
                                                <div class="airline-logo-box flight-leg-logo">
                                                    <template x-if="flight.airline && flight.airline.logo">
                                                        <img :src="flight.airline.logo" :alt="'Logo ' + flight.airline.name" loading="lazy"
                                                             x-on:error="$el.style.display='none'; if ($el.parentElement.querySelector('.airline-logo-txt')) { $el.parentElement.querySelector('.airline-logo-txt').style.display='flex'; }">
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

                                <template x-if="airlineList.length === 0">
                                    <p class="airline-empty">Informasi maskapai akan diinformasikan oleh tim kami saat konfirmasi keberangkatan.</p>
                                </template>
                            </div>
                        </div>

                        {{-- JADWAL KEBERANGKATAN --}}
                        <div class="detail-block" id="sec-jadwal">
                            <div class="detail-block-head">
                                <div class="detail-block-title">
                                    <span class="dbt-icon">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                    </span>
                                    Jadwal Keberangkatan {{ !empty($package['departure_date_raw']) ? \Carbon\Carbon::parse($package['departure_date_raw'])->format('Y') : now()->format('Y') }}
                                </div>
                                <button type="button" class="sched-btn" @click="calendarOpen = true">
                                    Lihat Kalender
                                </button>
                            </div>

                            <div class="schedule-wrap">
                                <table class="schedule-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tgl. Berangkat</th>
                                            <th>Durasi</th>
                                            <th>Maskapai</th>
                                            <th>Ketersediaan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($packageSchedules as $dep)
                                            <tr>
                                                <td data-label="No">{{ $loop->iteration }}</td>
                                                <td data-label="Tgl. Berangkat">
                                                    <strong>{{ $dep['departure_formatted'] }}</strong><br>
                                                    <small>{{ $dep['day_name'] ?? '' }}</small>
                                                </td>
                                                <td data-label="Durasi"><span class="schedule-duration"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $dep['duration_days'] }} Hari</span></td>
                                                <td data-label="Maskapai"><span class="schedule-airline">{{ $dep['airline'] ?? '-' }}</span></td>
                                                <td data-label="Ketersediaan">
                                                    <span class="sched-avail {{ $dep['status_key'] }}">
                                                        <span class="sched-dot"></span>{{ $dep['status_label'] }}
                                                    </span>
                                                </td>
                                                <td data-label="Aksi">
                                                    @if($dep['status_key'] === 'penuh')
                                                        <button type="button" class="sched-btn disabled" disabled>Penuh</button>
                                                    @else
                                                        <a href="{{ $dep['is_current'] ? '#sec-varian' : route('paket.detail', $dep['slug']) . '#sec-varian' }}" class="sched-btn">
                                                            {{ $dep['is_current'] ? 'Pilih' : 'Lihat Paket' }}
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" style="text-align:center; color: var(--pkg-muted);">Belum ada jadwal keberangkatan yang dipublikasikan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- ITINERARY / TENTANG PAKET --}}
                        <div class="detail-block" id="sec-tentang">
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

                            <div class="itinerary-list" x-show="itineraryLines.length > 0">
                                <template x-for="(line, idx) in itineraryLines" :key="idx">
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

                            <p class="itinerary-fallback" x-show="itineraryLines.length === 0">{{ $package['description'] }}</p>
                        </div>

                        {{-- SUDAH TERMASUK & TIDAK TERMASUK --}}
                        <div class="detail-block" id="sec-fasilitas">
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
                                        <template x-for="(item, iIdx) in includesList" :key="'inc-' + iIdx">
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
                                        <template x-for="(item, eIdx) in excludesList" :key="'exc-' + eIdx">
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
                                @php
                                    $prepItems = [
                                        'Paspor asli dengan masa berlaku minimal 7 bulan sebelum jadwal keberangkatan.',
                                        'Nama di paspor minimal 2 (dua) kata, sesuai dengan dokumen kependudukan.',
                                        'Soft file pas foto 4×6 berwarna latar putih dengan fokus wajah 80%.',
                                        'Soft file KTP dan Kartu Keluarga (KK).',
                                        'Buku vaksin meningitis / sertifikat vaksin yang berlaku.',
                                        'Pendaftaran disertai deposit awal, pelunasan maksimal 3 minggu sebelum keberangkatan.',
                                    ];
                                @endphp
                                @foreach($prepItems as $prep)
                                    <div class="prep-item">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l4 4v14H7V3zM14 3v4h4M9.5 12h5M9.5 16h5"/></svg>
                                        <span>{{ $prep }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- ─── KOLOM KANAN: BOOKING SIDEBAR ─── --}}
                    <aside class="detail-sidebar" id="sec-varian">
                        <div class="sidebar-sticky">
                            <div class="booking-card">
                                <div class="booking-header">
                                    <h3>Harga Paket</h3>
                                    <p>Pilih tipe kamar yang sesuai</p>
                                </div>
                                <div class="booking-body">
                                    {{-- Tab tipe kamar --}}
                                    <div class="price-tabs">
                                        <template x-for="tab in roomTabs" :key="tab.room_type">
                                            <button type="button"
                                                    class="price-tab"
                                                    :class="selectedRoomType === tab.room_type ? 'active' : ''"
                                                    @click="selectedRoomType = tab.room_type">
                                                <span class="pt-lbl" x-text="tab.label"></span>
                                                <span class="pt-val" x-text="tab.short"></span>
                                            </button>
                                        </template>
                                    </div>

                                    <div class="price-display">
                                        <span class="p-lbl">Harga Paket</span>
                                        <span class="p-val" x-text="displayPrice">{{ $package['price_formatted'] }}</span>
                                        <template x-if="normalPriceFormatted">
                                            <span class="p-note">Harga normal <s x-text="normalPriceFormatted"></s></span>
                                        </template>
                                        <span class="p-note" x-text="priceNote"></span>
                                    </div>

                                    @if(count($variants) > 1)
                                        <div class="booking-field">
                                            <label for="bookingVariant">Varian Paket</label>
                                            <select id="bookingVariant" x-model.number="activeIndex" @change="onVariantChange()">
                                                <template x-for="(v, vIdx) in variants" :key="v.id">
                                                    <option :value="vIdx" x-text="v.name + ' — ' + v.lowest_price_formatted"></option>
                                                </template>
                                            </select>
                                        </div>
                                    @else
                                        <input type="hidden" x-model.number="activeIndex" value="0">
                                    @endif

                                    <div class="booking-field">
                                        <label for="bookingDate">Tanggal Keberangkatan</label>
                                        <select id="bookingDate">
                                            <option value="{{ $package['departure_date_raw'] ?? '' }}">
                                                {{ $package['departure_date'] }}@if(!empty($package['is_sold_out'])) — Penuh @endif
                                            </option>
                                        </select>
                                    </div>

                                    <div class="booking-field">
                                        <label for="bookingName">Nama Anda</label>
                                        <input id="bookingName" type="text" x-model="booking.name" placeholder="Nama lengkap sesuai paspor" autocomplete="name">
                                    </div>

                                    <div class="booking-field">
                                        <label for="bookingPhone">Nomor WhatsApp</label>
                                        <input id="bookingPhone" type="tel" x-model="booking.phone" placeholder="+62 812-xxxx-xxxx" autocomplete="tel">
                                    </div>

                                    <div class="booking-field">
                                        <label for="bookingEmail">Email</label>
                                        <input id="bookingEmail" type="email" x-model="booking.email" placeholder="nama@email.com" autocomplete="email">
                                    </div>

                                    <a :href="registrationUrl"
                                       href="{{ url('/paket/' . $package['slug'] . '/daftar') }}"
                                       class="booking-cta primary">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.2l2.4 2.4 4.6-5"/></svg>
                                        Daftar Sekarang
                                    </a>

                                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="booking-cta secondary">
                                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12.04 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12.04 20zm4.4-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.4-.5c.1-.2.1-.3.2-.5 0-.2 0-.3-.1-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.8 2.7 4.3 3.8.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
                                        Konsultasi Dulu
                                    </a>

                                    <p class="booking-note">
                                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.3 5.9 20.6l1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg>
                                        Konsultasi gratis • Pembimbing berpengalaman
                                    </p>
                                </div>
                            </div>
                        </div>
                    </aside>

                </div>
            </div>
        </section>

        {{-- ═══ MOBILE STICKY BOOKING BAR ═══ --}}
        <div class="mobile-booking-bar">
            <div class="mbb-top">
                <div class="mbb-price">
                    <span class="p-lbl">Harga Mulai</span>
                    <span class="p-val" x-text="displayPrice">{{ $package['price_formatted'] }}</span>
                </div>
                <div class="mbb-actions">
                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="mbb-wa" aria-label="Konsultasi WhatsApp">
                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12.04 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12.04 20zm4.4-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7 1c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.7c-.1-.2 0-.4.1-.5l.4-.5c.1-.2.1-.3.2-.5 0-.2 0-.3-.1-.4l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.8 2.7 4.3 3.8.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z"/></svg>
                    </a>
                    <button type="button" class="mbb-btn" @click="variantSheetOpen = true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                        Daftar Sekarang
                    </button>
                </div>
            </div>
        </div>

        {{-- ═══ SHEET PILIH VARIAN & KAMAR (MOBILE) ═══ --}}
        <div class="pkg-sheet" x-show="variantSheetOpen" x-cloak role="dialog" aria-modal="true" aria-labelledby="pkg-sheet-title">
            <div class="pkg-sheet-backdrop" @click="variantSheetOpen = false"></div>
            <div class="pkg-sheet-panel" @keydown.escape.window="variantSheetOpen = false">
                <div class="pkg-sheet-handle"></div>
                <h3 class="pkg-sheet-title" id="pkg-sheet-title">Pilih Varian &amp; Tipe Kamar</h3>
                <p class="pkg-sheet-sub">{{ $package['name'] }} — {{ $package['duration'] }}</p>

                @if(count($variants) > 1)
                    <div class="booking-field">
                        <label for="sheetVariant">Varian Paket</label>
                        <select id="sheetVariant" x-model.number="activeIndex" @change="onVariantChange()">
                            <template x-for="(v, vIdx) in variants" :key="v.id">
                                <option :value="vIdx" x-text="v.name + ' — ' + v.lowest_price_formatted"></option>
                            </template>
                        </select>
                    </div>
                @endif

                <div class="pkg-sheet-options">
                    <template x-for="p in activePrices" :key="p.room_type">
                        <button type="button" class="pkg-sheet-option" :class="selectedRoomType === p.room_type ? 'active' : ''" @click="selectedRoomType = p.room_type">
                            <span>
                                <strong x-text="roomShortLabel(p.room_type)"></strong>
                                <span x-text="occupancy(p.room_type)"></span>
                            </span>
                            <span class="opt-price" x-text="p.effective_price_formatted"></span>
                        </button>
                    </template>
                </div>

                <div class="price-display">
                    <span class="p-lbl">Harga Paket</span>
                    <span class="p-val" x-text="displayPrice">{{ $package['price_formatted'] }}</span>
                    <span class="p-note" x-text="priceNote"></span>
                </div>

                <a :href="registrationUrl"
                   href="{{ url('/paket/' . $package['slug'] . '/daftar') }}"
                   class="booking-cta primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    Lanjut Daftar
                </a>
                <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="booking-cta secondary">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>

        {{-- ═══ LIGHTBOX FOTO ═══ --}}
        <div class="pkg-lightbox" x-show="lightboxOpen" x-cloak @click="lightboxOpen = false" @keydown.escape.window="lightboxOpen = false">
            <button type="button" class="pkg-lightbox-close" @click.stop="lightboxOpen = false" aria-label="Tutup foto">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img :src="lightboxImage" alt="Foto paket" @click.stop>
        </div>

        {{-- ═══ MODAL KALENDER KEBERANGKATAN ═══ --}}
        <div class="pkg-modal" x-show="calendarOpen" x-cloak role="dialog" aria-modal="true" aria-labelledby="departure-calendar-title" @keydown.escape.window="calendarOpen = false">
            <div class="pkg-modal-panel" @click.outside="calendarOpen = false">
                <div class="pkg-modal-head">
                    <div class="min-w-0">
                        <h2 id="departure-calendar-title">Kalender Keberangkatan</h2>
                        <p>Jadwal keberangkatan untuk paket ini. Sisa kursi dihitung otomatis dari pendaftaran aktif.</p>
                    </div>
                    <button type="button" class="pkg-modal-close" @click="calendarOpen = false" aria-label="Tutup kalender">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="pkg-modal-body">
                    <template x-for="d in departures" :key="d.id">
                        <div class="dep-row">
                            <div class="dep-date">
                                <strong x-text="d.departure_day"></strong>
                                <span x-text="d.departure_month + ' ' + d.departure_year"></span>
                            </div>
                            <div class="dep-info">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <strong x-text="d.name"></strong>
                                    <span class="dep-badge-current" x-show="d.is_current">Paket ini</span>
                                </div>
                                <p x-text="'Berangkat ' + d.departure_formatted + ' · Pulang ' + d.return_formatted + ' (' + d.duration_days + ' hari)'"></p>
                                <p class="dep-quota">Sisa kursi: <span x-text="d.seats_available"></span> dari <span x-text="d.seats_total"></span></p>
                                <p class="text-[11px] text-[var(--pkg-muted)]" x-show="d.variants.length > 0" x-text="'Varian: ' + d.variants.join(', ')"></p>
                                <div class="dep-badges">
                                    <span class="text-[11px] font-semibold text-[var(--pkg-text)]" x-text="d.seats_available > 0 ? ('Sisa ' + d.seats_available + ' dari ' + d.seats_total + ' kursi') : 'Kursi habis'"></span>
                                    <span class="sched-avail"
                                          :class="d.status_key === 'tersedia' ? 'tersedia' : (d.status_key === 'hampir_penuh' ? 'hampir_penuh' : 'penuh')">
                                        <span class="sched-dot"></span><span x-text="d.status_label"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="dep-empty" x-show="departures.length === 0">
                        <p>Belum ada jadwal keberangkatan</p>
                        <span>Jadwal paket aktif akan tampil di sini begitu dipublikasikan.</span>
                    </div>
                </div>

                <div class="pkg-modal-foot">
                    <span>Status kuota diperbarui otomatis.</span>
                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="pkg-modal-wa">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12a9 9 0 1 1-3.6-7.2L21 3l-1.2 3.6A9 9 0 0 1 21 12z"/></svg>
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-layouts.main>
