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

    @php
        $whatsapp = $company['whatsapp'] ?? '6281222222562';
        $variantsJson = json_encode($package['variants'] ?? []);
        $waText = urlencode("Assalamu'alaikum PT. Zein Internasional, saya ingin bertanya tentang paket " . $package['name']);
        $waHref = 'https://wa.me/' . $whatsapp . '?text=' . $waText;
    @endphp

    <div x-data="{
        variants: {{ $variantsJson }},
        activeIndex: 0,
        openVariant: null,
        lightboxOpen: false,
        lightboxImage: '',
        calendarOpen: false,
        departures: @js($departureCalendar),
        currentPhotoIndex: 0,
        selectedRoomType: 'quad',
        openLightbox(url) {
            if (url) {
                this.lightboxImage = url;
                this.lightboxOpen = true;
            }
        },
        get activeVariant() {
            return this.variants && this.variants.length > 0 ? this.variants[this.activeIndex] : null;
        },
        get galleryPhotos() {
            let photos = [];
            const mainPkgPhoto = '{{ !empty($package['thumbnail']) ? $package['thumbnail'] : '' }}';
            if (mainPkgPhoto) photos.push(mainPkgPhoto);
            if (this.activeVariant && this.activeVariant.main_photo && !photos.includes(this.activeVariant.main_photo)) {
                photos.push(this.activeVariant.main_photo);
            }
            if (this.variants && this.variants.length > 0) {
                this.variants.forEach(v => {
                    if (v.main_photo && !photos.includes(v.main_photo)) photos.push(v.main_photo);
                });
            }
            if (this.activeVariant && this.activeVariant.hotel_makkah_photos) {
                this.activeVariant.hotel_makkah_photos.forEach(p => { if (p.url && !photos.includes(p.url)) photos.push(p.url); });
            }
            if (this.activeVariant && this.activeVariant.hotel_madinah_photos) {
                this.activeVariant.hotel_madinah_photos.forEach(p => { if (p.url && !photos.includes(p.url)) photos.push(p.url); });
            }
            return photos.length > 0 ? photos : ['{{ $package['thumbnail'] ?? '' }}'];
        },
        get activeRoomPrice() {
            if (!this.activeVariant || !this.activeVariant.prices || this.activeVariant.prices.length === 0) return null;
            return this.activeVariant.prices.find(p => p.room_type === this.selectedRoomType) || this.activeVariant.prices[0] || null;
        },
        get displayPrice() {
            if (this.activeRoomPrice) return this.activeRoomPrice.effective_price_formatted;
            return this.activeVariant ? this.activeVariant.lowest_price_formatted : '{{ $package['price_formatted'] }}';
        },
        get normalPriceFormatted() {
            if (this.activeRoomPrice && this.activeRoomPrice.promo_price) return this.activeRoomPrice.normal_price_formatted;
            if (this.activeVariant) {
                const price = (this.activeVariant.prices || []).find(p => p.room_type === this.selectedRoomType) || (this.activeVariant.prices || [])[0];
                if (price && price.promo_price) return price.normal_price_formatted;
            }
            return null;
        },
        normalPriceFor(variant) {
            if (!variant || !variant.prices || variant.prices.length === 0) return null;
            const price = variant.prices.find(p => p.room_type === this.selectedRoomType) || variant.prices[0];
            return price && price.promo_price ? price.normal_price_formatted : null;
        },
        get registrationUrl() {
            let base = '{{ url('/paket/' . $package['slug'] . '/daftar') }}';
            let params = [];
            if (this.activeVariant) params.push('variant_id=' + this.activeVariant.id);
            if (this.selectedRoomType) params.push('room_type=' + this.selectedRoomType);
            return base + (params.length > 0 ? '?' + params.join('&') : '');
        }
    }">

        <div class="bg-white min-h-screen text-ink -mt-6 max-w-full overflow-x-hidden pb-16">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6 sm:pt-8 space-y-7">

                {{-- 1. Judul & Meta --}}
                <div>
                    <a href="{{ route('paket') }}" class="mb-3 inline-flex items-center gap-1.5 text-xs font-medium text-text-muted hover:text-primary transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        Semua paket
                    </a>

                    <h1 class="font-display text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-3xl lg:text-[34px]">
                        {{ $package['name'] }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-text-body sm:text-sm">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 shrink-0 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.5"/></svg>
                            <span class="text-text-muted">Durasi</span>
                            <span class="font-medium text-ink">Mulai dari {{ \Illuminate\Support\Str::lower($package['duration']) }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 shrink-0 text-text-muted" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                            <span class="text-text-muted">Maskapai</span>
                            <span class="font-medium text-ink">{{ $package['airline'] }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 shrink-0 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M15 21V11h2a2 2 0 012 2v8M8 9h1M8 13h1M8 17h1"/></svg>
                            <span class="text-text-muted">Hotel</span>
                            <span class="font-medium text-ink">{{ $package['hotel_makkah'] }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 shrink-0 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.5a7.5 7.5 0 0115 0"/></svg>
                            <span class="font-medium text-ink">Pembimbing berpengalaman</span>
                        </span>
                    </div>
                </div>

                {{-- 2. Galeri --}}
                <div class="grid grid-cols-2 gap-2 md:grid-cols-4 md:grid-rows-2 md:h-[420px]">
                    <div class="relative col-span-2 row-span-2 overflow-hidden rounded-2xl bg-sage">
                        <img :src="galleryPhotos[0]"
                             @click="openLightbox(galleryPhotos[0])"
                             alt="{{ $package['name'] }}"
                             class="aspect-[16/10] h-full w-full cursor-pointer select-none object-cover transition-transform duration-500 hover:scale-[1.02] md:aspect-auto"
                             fetchpriority="high">
                    </div>
                    <template x-for="(photo, pIdx) in galleryPhotos.slice(1, 5)" :key="pIdx">
                        <div class="relative hidden overflow-hidden rounded-xl bg-sage md:block">
                            <img :src="photo"
                                 @click="openLightbox(photo)"
                                 alt="{{ $package['name'] }}"
                                 class="h-full w-full cursor-pointer object-cover transition-transform duration-500 hover:scale-105">
                        </div>
                    </template>
                </div>

                {{-- 3. Deskripsi & Harga --}}
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-2xl bg-[#F2F5F9] p-5 text-sm leading-relaxed text-text-body sm:p-6 md:col-span-2">
                        {{ $package['description'] }}
                    </div>
                    <div class="flex flex-col justify-center rounded-2xl bg-[#FBF6E9] p-5 sm:p-6">
                        <span class="text-xs text-text-body">Mulai dari</span>
                        <div class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-1">
                            <span class="font-display text-2xl font-bold leading-none text-[#B8912F] sm:text-3xl" x-text="displayPrice"></span>
                            <template x-if="normalPriceFormatted">
                                <span class="num text-xs font-medium text-text-muted line-through sm:text-sm" x-text="normalPriceFormatted"></span>
                            </template>
                        </div>
                        <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                           class="mt-4 inline-flex items-center justify-center rounded-full bg-accent px-6 py-2.5 text-sm font-semibold text-ink transition-colors hover:brightness-95">
                            Konsultasi Gratis
                        </a>
                        <a :href="registrationUrl"
                           class="mt-2 inline-flex items-center justify-center gap-1.5 rounded-full border border-[#D9C688] bg-white px-6 py-2.5 text-sm font-semibold text-ink transition-colors hover:border-[#B8912F]">
                            Daftar paket ini
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>

                {{-- 4. Pilih Tanggal --}}
                <div class="pt-2">
                    <h2 class="font-display text-xl font-semibold tracking-tight text-ink sm:text-2xl">
                        Pilih Tanggalnya dan Rencanakan Perjalanan
                    </h2>

                    <div class="mt-4 flex flex-wrap items-stretch gap-2">
                        <button type="button" @click="calendarOpen = true"
                           class="inline-flex items-center gap-2 rounded-xl border border-border bg-white px-4 py-2.5 text-xs font-medium text-ink transition-colors hover:border-border-strong">
                            <svg class="h-4 w-4 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                            Lihat Kalender
                        </button>

                        @if(!empty($package['variants']))
                            <template x-for="(variant, vIdx) in variants" :key="variant.id">
                                <button type="button"
                                        @click="activeIndex = vIdx"
                                        class="rounded-xl border px-4 py-2 text-left transition-colors"
                                        :class="activeIndex === vIdx ? 'border-accent bg-accent/10' : 'border-border bg-white hover:border-border-strong'">
                                    <span class="block text-[10px] font-medium text-text-muted" x-text="variant.name"></span>
                                    <span class="num mt-0.5 block text-xs font-semibold text-ink">{{ $package['departure_date'] }}</span>
                                </button>
                            </template>
                        @else
                            <div class="rounded-xl border border-accent bg-accent/10 px-4 py-2">
                                <span class="block text-[10px] font-medium text-text-muted">Keberangkatan</span>
                                <span class="num mt-0.5 block text-xs font-semibold text-ink">{{ $package['departure_date'] }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 5. Daftar Keberangkatan / Varian --}}
                <div class="space-y-4">
                    <template x-for="(variant, vIdx) in variants" :key="variant.id">
                        <div class="rounded-2xl border border-border bg-white p-4 sm:p-6">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-display text-base font-semibold text-ink sm:text-lg">
                                            <span x-text="variant.name"></span>
                                            <span class="ml-1 text-sm font-normal text-text-muted">({{ $package['duration'] }})</span>
                                        </h3>
                                        <template x-if="variant.remaining_quota > 0">
                                            <span class="rounded-full bg-[#E7F5EE] px-2.5 py-1 text-[10px] font-semibold text-[#1B8344]">Seats available</span>
                                        </template>
                                        <template x-if="variant.remaining_quota <= 0">
                                            <span class="rounded-full bg-status-danger-bg px-2.5 py-1 text-[10px] font-semibold text-status-danger">Sold out</span>
                                        </template>
                                    </div>

                                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-text-body">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path stroke-linecap="round" d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                                            {{ $package['departure_date'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.5"/></svg>
                                            {{ $package['duration'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 text-text-muted" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                            {{ $package['airline'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-3.5 w-3.5 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M15 21V11h2a2 2 0 012 2v8M8 9h1M8 13h1M8 17h1"/></svg>
                                            {{ $package['hotel_makkah'] }}
                                        </span>
                                    </div>

                                    <button type="button"
                                            @click="activeIndex = vIdx; openVariant = (openVariant === vIdx ? null : vIdx)"
                                            class="mt-4 text-xs font-semibold text-[#B8912F] transition-colors hover:text-[#8f6f20]"
                                            x-text="openVariant === vIdx ? 'Tutup' : 'Lihat Detail'"></button>
                                </div>

                                <div class="flex shrink-0 flex-row items-center justify-between gap-4 border-t border-border pt-4 md:flex-col md:items-end md:border-t-0 md:pt-0">
                                    <div class="md:text-right">
                                        <span class="block text-[11px] text-text-muted">Mulai dari</span>
                                        <div class="flex flex-wrap items-baseline gap-x-2 md:justify-end">
                                            <span class="num block text-lg font-bold leading-tight text-ink sm:text-xl" x-text="variant.lowest_price_formatted"></span>
                                            <template x-if="normalPriceFor(variant)">
                                                <span class="num text-[11px] font-medium text-text-muted line-through" x-text="normalPriceFor(variant)"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end gap-2">
                                        <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center rounded-full bg-accent px-5 py-2.5 text-xs font-semibold text-ink transition-colors hover:brightness-95">
                                            Konsultasi Gratis
                                        </a>
                                        <a :href="'{{ url('/paket/' . $package['slug'] . '/daftar') }}?variant_id=' + variant.id + '&room_type=' + selectedRoomType"
                                           class="inline-flex items-center justify-center gap-1 rounded-full border border-border px-4 py-2 text-[11px] font-semibold text-ink transition-colors hover:border-primary hover:text-primary">
                                            Daftar paket ini
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Detail expand --}}
                            <div x-show="openVariant === vIdx" x-transition class="mt-4 space-y-4 border-t border-border pt-4">
                                <div class="rounded-2xl bg-[#F7F7F7] p-4 sm:p-5">
                                    <h4 class="text-sm font-semibold text-ink">Itineraries</h4>
                                    <div class="mt-2 whitespace-pre-line text-xs leading-relaxed text-text-body sm:text-sm">
                                        <template x-if="variant.description">
                                            <span x-text="variant.description"></span>
                                        </template>
                                        <template x-if="!variant.description">
                                            <span>{{ $package['description'] }}</span>
                                        </template>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <h4 class="text-sm font-semibold text-ink">Fasilitas yang didapatkan</h4>
                                        <ul class="mt-2 space-y-1.5">
                                            @foreach($package['includes'] as $inc)
                                                <li class="flex items-start gap-2 text-xs text-text-body">
                                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                    <span>{{ $inc }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-ink">Biaya Tidak Termasuk</h4>
                                        <ul class="mt-2 space-y-1.5">
                                            @foreach($package['excludes'] as $exc)
                                                <li class="flex items-start gap-2 text-xs text-text-body">
                                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    <span>{{ $exc }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- 6. CTA Banner --}}
                <div class="rounded-2xl bg-[#FBF6E9] p-6 text-center sm:p-8">
                    <h3 class="font-display text-base font-semibold text-ink sm:text-lg">Ingin tahu informasi lengkapnya?</h3>
                    <p class="mx-auto mt-1.5 max-w-xl text-xs leading-relaxed text-text-body sm:text-sm">
                        Dapatkan informasi terkait fasilitas lengkap hingga syarat dan ketentuan program kami.
                    </p>
                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center justify-center rounded-full bg-accent px-6 py-2.5 text-sm font-semibold text-ink transition-colors hover:brightness-95">
                        Konsultasi Gratis
                    </a>
                </div>

            </div>
        </div>

        {{-- Lightbox Modal --}}
        <div x-show="lightboxOpen"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="lightboxOpen = false"
             @keydown.escape.window="lightboxOpen = false"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-4 backdrop-blur-sm"
             style="display: none;">
            <button type="button" @click="lightboxOpen = false" class="absolute right-4 top-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20" aria-label="Tutup">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img :src="lightboxImage" alt="Foto paket" class="max-h-[90vh] max-w-full rounded-xl object-contain">
        </div>

        {{-- Kalender Keberangkatan Modal --}}
        <div x-show="calendarOpen"
             x-cloak
             @keydown.escape.window="calendarOpen = false"
             class="fixed inset-0 z-[100] flex items-end justify-center bg-black/50 p-0 sm:items-center sm:p-6"
             role="dialog" aria-modal="true" aria-labelledby="departure-calendar-title"
             style="display: none;">
            <div @click.outside="calendarOpen = false"
                 class="flex max-h-[88vh] w-full max-w-2xl flex-col overflow-hidden rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-border px-4 py-3 sm:px-6 sm:py-4">
                    <div class="min-w-0">
                        <h2 id="departure-calendar-title" class="font-display text-base font-semibold text-ink sm:text-lg">Kalender Keberangkatan</h2>
                        <p class="mt-0.5 text-[11px] text-text-body sm:text-xs">Jadwal paket aktif. Sisa kursi dihitung otomatis dari pendaftaran aktif.</p>
                    </div>
                    <button type="button" @click="calendarOpen = false"
                            class="shrink-0 rounded-lg border border-border p-1.5 text-text-body hover:bg-paper"
                            aria-label="Tutup kalender">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 space-y-2 overflow-y-auto px-3 py-3 sm:px-6 sm:py-4">
                    <template x-for="d in departures" :key="d.id">
                        <div class="flex items-start gap-3 rounded-xl border border-border p-3">
                            <div class="w-14 shrink-0 rounded-lg bg-[#FBF6E9] py-2 text-center">
                                <span class="block text-base font-bold leading-none text-ink" x-text="d.departure_day"></span>
                                <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-wide text-text-muted" x-text="d.departure_month + ' ' + d.departure_year"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-sm font-semibold leading-snug text-ink" x-text="d.name"></span>
                                    <span x-show="d.is_current" class="rounded-full bg-sage px-2 py-0.5 text-[9px] font-bold text-primary">Paket ini</span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-text-body" x-text="'Berangkat ' + d.departure_formatted + ' · Pulang ' + d.return_formatted + ' (' + d.duration_days + ' hari)'"></p>
                                <p class="mt-0.5 text-[11px] text-text-muted" x-show="d.variants.length > 0" x-text="'Varian: ' + d.variants.join(', ')"></p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-semibold" x-text="d.seats_available > 0 ? ('Sisa ' + d.seats_available + ' dari ' + d.seats_total + ' kursi') : 'Kursi habis'"></span>
                                    <span class="rounded-full border px-2 py-0.5 text-[10px] font-bold"
                                          :class="d.status_key === 'tersedia' ? 'border-status-success-border bg-status-success-bg text-status-success' : (d.status_key === 'hampir_penuh' ? 'border-status-warning-border bg-status-warning-bg text-status-warning' : 'border-status-danger-border bg-status-danger-bg text-status-danger')"
                                          x-text="d.status_label"></span>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="departures.length === 0" class="rounded-xl border border-dashed border-border px-4 py-8 text-center">
                        <p class="text-sm font-semibold text-ink">Belum ada jadwal keberangkatan</p>
                        <p class="mt-1 text-xs text-text-body">Jadwal paket aktif akan tampil di sini begitu dipublikasikan.</p>
                    </div>
                </div>

                <div class="flex flex-col gap-2 border-t border-border px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <span class="text-[11px] text-text-muted">Status kuota diperbarui otomatis.</span>
                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#D9C688] bg-white px-4 py-2 text-xs font-semibold text-ink hover:border-[#B8912F]">
                        <svg class="h-4 w-4 text-status-success" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5.1-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20z"/><path d="M8.5 7.7c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .5.4l.7 1.6c.1.2 0 .4-.1.6l-.5.6c-.1.2-.2.3 0 .6.4.7 1 1.3 1.8 1.7.3.2.5.1.6 0l.6-.7c.2-.2.3-.2.6-.1l1.6.8c.2.1.4.2.4.4 0 .7-.3 1.4-.9 1.8-.5.3-1.2.5-2 .3-1-.2-2.2-.8-3.2-1.7-1-1-1.7-2.2-1.9-3.2-.2-.8 0-1.5.3-2z"/></svg>
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>

    </div>
</x-layouts.main>
