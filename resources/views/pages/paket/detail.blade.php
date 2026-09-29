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
        $hasVariants = !empty($package['variants']);
        
        // Extract days
        preg_match('/(\d+)/', $package['duration'] ?? '9', $m);
        $days = str_pad($m[1] ?? '9', 2, '0', STR_PAD_LEFT);
    @endphp

    <div x-data="{
        variants: {{ $variantsJson }},
        activeIndex: 0,
        lightboxOpen: false,
        lightboxImage: '',
        currentPhotoIndex: 0,
        selectedRoomType: 'quad',
        variantSheetOpen: false,
        showMoreDesc: false,
        openLightbox(url) {
            if(url) {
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
            if (mainPkgPhoto) {
                photos.push(mainPkgPhoto);
            }
            if (this.activeVariant && this.activeVariant.main_photo && !photos.includes(this.activeVariant.main_photo)) {
                photos.push(this.activeVariant.main_photo);
            }
            if (this.variants && this.variants.length > 0) {
                this.variants.forEach(v => {
                    if (v.main_photo && !photos.includes(v.main_photo)) {
                        photos.push(v.main_photo);
                    }
                });
            }
            return photos.length > 0 ? photos : ['{{ $package['thumbnail'] ?? '' }}'];
        },
        get currentPhotoUrl() {
            const photos = this.galleryPhotos;
            if (this.currentPhotoIndex >= photos.length) this.currentPhotoIndex = 0;
            return photos[this.currentPhotoIndex] || '{{ $package['thumbnail'] ?? '' }}';
        },
        get activeRoomPrice() {
            if (!this.activeVariant || !this.activeVariant.prices || this.activeVariant.prices.length === 0) return null;
            return this.activeVariant.prices.find(p => p.room_type === this.selectedRoomType) || this.activeVariant.prices[0] || null;
        },
        get displayPrice() {
            if (this.activeRoomPrice) {
                return this.activeRoomPrice.effective_price_formatted;
            }
            return this.activeVariant ? this.activeVariant.lowest_price_formatted : '{{ $package['price_formatted'] }}';
        },
        get normalPriceFormatted() {
            if (this.activeRoomPrice && this.activeRoomPrice.promo_price) {
                return this.activeRoomPrice.normal_price_formatted;
            }
            return null;
        },
        get registrationUrl() {
            let base = '{{ url('/paket/' . $package['slug'] . '/daftar') }}';
            let params = [];
            if (this.activeVariant) params.push('variant_id=' + this.activeVariant.id);
            if (this.selectedRoomType) params.push('room_type=' + this.selectedRoomType);
            return base + (params.length > 0 ? '?' + params.join('&') : '');
        }
    }">

        {{-- Sembunyikan floating widget whatsapp & scroll-top agar tidak tumpang tindih dengan bottom bar --}}
        <style>
            aside[aria-label='Layanan Konsultasi WhatsApp'], #scroll-top {
                display: none !important;
            }
        </style>

        {{-- ═══════════════════════════════════════════════════════════════
             UNIFIED RESPONSIVE DETAIL LAYOUT (MOBILE & DESKTOP HARMONY)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="bg-[#F8FAF7] min-h-screen text-[#12271E] -mt-6 max-w-full overflow-x-hidden pb-24 md:pb-28">

            {{-- 1. Sticky Top Navigation & Breadcrumbs Bar --}}
            <div class="sticky top-[80px] z-30 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-2xs">
                <div class="max-w-4xl mx-auto flex items-center justify-between px-3 sm:px-6 py-2.5 gap-2">
                    <a href="{{ route('paket') }}" 
                       class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700 hover:text-black active:scale-95 transition-all shrink-0 cursor-pointer"
                       aria-label="Kembali ke Katalog">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                        </svg>
                    </a>

                    <div class="min-w-0 flex-1 px-2">
                        <p class="text-xs sm:text-sm font-bold text-[#12271E] truncate">{{ $package['name'] }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-400 font-medium">PT. Zein Internasional</p>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <x-share-button 
                            :url="url()->current()"
                            :title="$package['name'] . ' — PT. Zein Internasional'"
                            :text="'Yuk lihat paket ' . $package['name'] . ' mulai dari ' . $package['price_formatted'] . ' bersama PT. Zein Internasional!'"
                            variant="icon"
                        />
                    </div>
                </div>

                {{-- Anchor Tabs: Galeri | Jadwal & Pesawat | Pilihan Varian | Hotel & Penginapan | Fasilitas | Tentang Paket --}}
                <div class="border-t border-gray-100 bg-white">
                    <div class="max-w-4xl mx-auto flex items-center gap-1.5 px-3 sm:px-6 py-1.5 text-[11px] sm:text-xs font-semibold text-gray-500 overflow-x-auto no-scrollbar whitespace-nowrap">
                        <a href="#sec-galeri" class="px-3 py-1 rounded-full bg-[#EFF3EB] text-[#1B3B2B] font-bold shrink-0">Galeri</a>
                        <a href="#sec-jadwal-pesawat" class="px-3 py-1 rounded-full hover:bg-gray-100 hover:text-gray-900 transition-colors shrink-0">Jadwal & Pesawat</a>
                        <a href="#sec-varian" class="px-3 py-1 rounded-full hover:bg-gray-100 hover:text-gray-900 transition-colors shrink-0">Pilihan Varian</a>
                        <a href="#sec-hotel" class="px-3 py-1 rounded-full hover:bg-gray-100 hover:text-gray-900 transition-colors shrink-0">Hotel & Penginapan</a>
                        <a href="#sec-fasilitas" class="px-3 py-1 rounded-full hover:bg-gray-100 hover:text-gray-900 transition-colors shrink-0">Fasilitas</a>
                        <a href="#sec-tentang" class="px-3 py-1 rounded-full hover:bg-gray-100 hover:text-gray-900 transition-colors shrink-0">Tentang Paket</a>
                    </div>
                </div>
            </div>

            {{-- Main Content Container (Max-W-4xl Centered) --}}
            <div class="max-w-4xl mx-auto px-0 sm:px-4 space-y-3 sm:space-y-4 pt-0 sm:pt-4">

                {{-- 2. Galeri Foto Marketplace (HANYA FOTO PAKET & VARIAN — TANPA BADGE DI SINI) --}}
                <div id="sec-galeri" class="relative bg-zinc-900 w-full overflow-hidden aspect-[4/3] sm:aspect-[16/9] max-w-full sm:rounded-3xl shadow-sm">
                    <img :src="currentPhotoUrl" 
                         @click="openLightbox(currentPhotoUrl)"
                         alt="{{ $package['name'] }}" 
                         class="w-full h-full object-cover cursor-pointer select-none transition-all duration-300"
                         fetchpriority="high">

                    {{-- Photo Index Indicator (1 / X style like Shopee) --}}
                    <div class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-xs text-white text-[11px] font-bold tracking-wider shadow-xs flex items-center gap-1">
                        <svg class="w-3 h-3 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span x-text="(currentPhotoIndex + 1) + ' / ' + galleryPhotos.length"></span>
                    </div>
                </div>

                {{-- Horizontal Thumbnails Strip (Hanya tampil jika foto > 1) --}}
                <template x-if="galleryPhotos.length > 1">
                    <div class="flex items-center gap-2 p-2.5 bg-white border-b sm:border border-gray-100 sm:rounded-2xl overflow-x-auto no-scrollbar shadow-2xs">
                        <template x-for="(photo, pIdx) in galleryPhotos" :key="pIdx">
                            <button type="button" 
                                    @click="currentPhotoIndex = pIdx"
                                    class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden shrink-0 border-2 transition-all cursor-pointer"
                                    :class="currentPhotoIndex === pIdx ? 'border-[#1B3B2B] ring-2 ring-[#1B3B2B]/30 scale-102 shadow-xs' : 'border-transparent opacity-60 hover:opacity-100'">
                                <img :src="photo" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>

                {{-- 3. Promo & Program Highlight Banner --}}
                <div class="bg-gradient-to-r from-[#12271E] via-[#1B3B2B] to-[#12271E] text-white px-4 py-3 sm:rounded-2xl flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="px-2.5 py-0.5 rounded bg-[#C2A264] text-[#12271E] text-[10px] sm:text-xs font-black uppercase tracking-wider">
                            PROGRAM RESMI
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-white/90">
                            {{ $package['duration'] }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs sm:text-sm text-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sisa <strong class="text-white">{{ $package['seats_available'] }}</strong> Kursi</span>
                    </div>
                </div>

                {{-- 4. Harga, Promo & Judul Paket --}}
                <div class="bg-white p-4 sm:p-6 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs space-y-3">
                    {{-- Price Row --}}
                    <div class="flex items-baseline flex-wrap gap-2.5">
                        <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#1B3B2B] tracking-tight" x-text="displayPrice"></span>
                        <template x-if="normalPriceFormatted">
                            <span class="line-through text-xs sm:text-sm text-gray-400 font-medium" x-text="normalPriceFormatted"></span>
                        </template>
                        <template x-if="normalPriceFormatted">
                            <span class="px-2 py-0.5 rounded-md bg-red-100 text-red-700 text-[10px] sm:text-xs font-extrabold uppercase tracking-wide">PROMO</span>
                        </template>
                    </div>
                    <p class="text-xs text-gray-500">Harga per jamaah • Sudah termasuk seluruh fasilitas resmi</p>

                    {{-- Title --}}
                    <h1 class="font-serif text-lg sm:text-2xl lg:text-3xl font-bold text-[#12271E] leading-snug pt-1 break-words">
                        {{ $package['name'] }}
                    </h1>

                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#EFF3EB] text-[#1B3B2B] text-xs font-bold">
                            <svg class="w-3.5 h-3.5 text-[#1B3B2B]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Izin Kemenag Resmi
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#EFF3EB] text-[#1B3B2B] text-xs font-bold">
                            Pasti Berangkat
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-50 text-amber-800 text-xs font-bold">
                            Direct Flight
                        </span>
                    </div>

                    {{-- Rating & Counter --}}
                    <div class="flex items-center gap-3 pt-3 text-xs sm:text-sm text-gray-600 border-t border-gray-100 mt-2 flex-wrap">
                        <div class="flex items-center gap-1 font-bold text-amber-600">
                            <span>★ 4.9</span>
                            <span class="text-gray-400 font-normal text-xs">(120+ ulasan)</span>
                        </div>
                        <span class="text-gray-300">•</span>
                        <div class="text-xs sm:text-sm">
                            <strong class="text-gray-900">{{ max(0, $package['seats_total'] - $package['seats_available']) }}</strong> Terdaftar
                        </div>
                        <span class="text-gray-300">•</span>
                        <div class="text-emerald-700 font-semibold text-xs sm:text-sm">PPIU U.255</div>
                    </div>
                </div>

                {{-- 5 & 6. JADWAL KEBERANGKATAN & MASKAPAI PENERBANGAN --}}
                <div id="sec-jadwal-pesawat" class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                    {{-- 5. Jadwal Keberangkatan Card --}}
                    <div class="bg-white p-4 sm:p-5 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#1B3B2B]"></span>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Jadwal Keberangkatan</h3>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F8FAF7] border border-gray-200/80 flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-[#1B3B2B] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] sm:text-xs text-gray-500 uppercase font-bold block">Tanggal Keberangkatan</span>
                                <span class="font-extrabold text-sm sm:text-base text-[#12271E] block truncate">{{ $package['departure_date'] }}</span>
                                <span class="text-xs text-[#1B3B2B] font-semibold mt-0.5 block">Durasi Program {{ $package['duration'] }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- 6. Maskapai Penerbangan Card dengan LOGO RESMI --}}
                    <div class="bg-white p-4 sm:p-5 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#1B3B2B]"></span>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Maskapai Penerbangan</h3>
                            </div>
                            <span class="text-[10px] text-[#1B3B2B] font-bold bg-[#EFF3EB] px-2.5 py-0.5 rounded-full">
                                Direct Flight
                            </span>
                        </div>

                        {{-- Loop Maskapai dari activeVariant.airlines --}}
                        <template x-if="activeVariant && activeVariant.airlines && activeVariant.airlines.length > 0">
                            <div class="space-y-2">
                                <template x-for="al in activeVariant.airlines" :key="al.id">
                                    <div class="p-3.5 rounded-2xl bg-[#F8FAF7] border border-gray-200/80 flex items-center gap-3.5">
                                        <div class="w-12 h-12 rounded-xl bg-white border border-gray-200 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                            <template x-if="al.logo">
                                                <img :src="al.logo" :alt="al.name" class="max-w-full max-h-full object-contain">
                                            </template>
                                            <template x-if="!al.logo">
                                                <span class="text-xl">✈️</span>
                                            </template>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-bold text-xs sm:text-sm text-[#12271E] truncate" x-text="al.name"></span>
                                                <template x-if="al.code">
                                                    <span class="px-1.5 py-0.5 rounded bg-gray-200/70 text-gray-700 text-[10px] font-mono font-bold" x-text="al.code"></span>
                                                </template>
                                            </div>
                                            <span class="text-xs text-gray-500 font-medium block mt-0.5">Penerbangan Pergi - Pulang Resmi</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- Fallback jika activeVariant tidak memiliki airlines array khusus --}}
                        <template x-if="!activeVariant || !activeVariant.airlines || activeVariant.airlines.length === 0">
                            <div class="p-3.5 rounded-2xl bg-[#F8FAF7] border border-gray-200/80 flex items-center gap-3.5">
                                @if(!empty($package['airline_departure_logo']))
                                    <div class="w-12 h-12 rounded-xl bg-white border border-gray-200 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                        <img src="{{ $package['airline_departure_logo'] }}" alt="Airline Logo" class="max-w-full max-h-full object-contain">
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0 text-xl">
                                        ✈️
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <span class="font-bold text-xs sm:text-sm text-[#12271E] block truncate">{{ $package['airline'] }}</span>
                                    <span class="text-xs text-gray-500 font-medium block mt-0.5">Penerbangan Pergi - Pulang Resmi PT. Zein</span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 7. Pilihan Sub-Paket & Tipe Kamar --}}
                <div id="sec-varian" class="bg-white p-4 sm:p-6 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#1B3B2B]"></span>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Pilihan Sub-Paket & Kamar</h3>
                        </div>
                        <button type="button" 
                                @click="variantSheetOpen = true"
                                class="text-xs font-bold text-[#1B3B2B] hover:text-[#12271E] flex items-center gap-1 cursor-pointer transition-colors">
                            <span>Buka Opsi Lengkap</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Sub-Paket Cards (VIP / Bisnis / Ekonomi) --}}
                    <div class="space-y-2">
                        <span class="text-xs font-semibold text-gray-500 block">Pilih Sub-Paket:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <template x-for="(variant, vIdx) in variants" :key="variant.id">
                                <button type="button" 
                                        @click="activeIndex = vIdx; currentPhotoIndex = 0;"
                                        class="p-3.5 rounded-2xl border text-left transition-all relative flex flex-col justify-between cursor-pointer"
                                        :class="activeIndex === vIdx ? 'border-[#1B3B2B] bg-[#EFF3EB] text-[#1B3B2B] ring-2 ring-[#1B3B2B]' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'">
                                    <div class="min-w-0 pr-2">
                                        <div class="font-bold text-xs sm:text-sm flex items-center gap-1.5">
                                            <span x-text="variant.name" class="truncate"></span>
                                            <template x-if="activeIndex === vIdx">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#1B3B2B] shrink-0"></span>
                                            </template>
                                        </div>
                                        <div class="text-[11px] text-gray-500 mt-1">
                                            Sisa <span x-text="variant.remaining_quota"></span> Kursi
                                        </div>
                                    </div>
                                    <div class="text-left mt-2">
                                        <span class="text-xs sm:text-sm font-black text-[#1B3B2B] block" x-text="variant.lowest_price_formatted"></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Room Type Pills (Quad / Triple / Double) --}}
                    <div class="pt-3 border-t border-gray-100">
                        <span class="text-xs font-semibold text-gray-500 block mb-2">Pilih Tipe Kamar:</span>
                        <div class="grid grid-cols-3 gap-2.5">
                            <template x-for="rtype in ['quad', 'triple', 'double']" :key="rtype">
                                <button type="button" 
                                        @click="selectedRoomType = rtype"
                                        class="p-2.5 sm:p-3 rounded-2xl border text-center transition-all cursor-pointer"
                                        :class="selectedRoomType === rtype ? 'border-[#1B3B2B] bg-[#1B3B2B] text-white font-bold shadow-xs' : 'border-gray-200 bg-gray-50/80 text-gray-700 hover:bg-gray-100'">
                                    <span class="text-xs sm:text-sm capitalize block" x-text="rtype === 'quad' ? 'Quad (4)' : (rtype === 'triple' ? 'Triple (3)' : 'Double (2)')"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- 8. HOTEL & PENGINAPAN (FOTO HOTEL MAKKAH & MADINAH DI SINI) --}}
                <div id="sec-hotel" class="bg-white p-4 sm:p-6 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#1B3B2B]"></span>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Hotel & Penginapan</h3>
                        </div>
                        <span class="text-xs text-gray-400 font-medium">Bintang Makkah & Madinah</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- KARTU HOTEL MAKKAH --}}
                        <div class="rounded-2xl border border-gray-200 bg-white overflow-hidden shadow-2xs flex flex-col justify-between">
                            <div>
                                {{-- Header Ribbon --}}
                                <div class="px-3.5 py-2.5 bg-[#1B3B2B] text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        <span class="text-xs font-bold uppercase tracking-wider">Hotel Makkah</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400 text-xs font-bold">
                                        <span x-text="'★'.repeat(activeVariant && activeVariant.hotel_makkah_star ? activeVariant.hotel_makkah_star : 5)"></span>
                                    </div>
                                </div>

                                {{-- Cover Photo Makkah --}}
                                <div class="relative w-full aspect-[16/9] bg-gray-100 overflow-hidden cursor-pointer group"
                                     @click="openLightbox(activeVariant && (activeVariant.hotel_makkah_main_photo || (activeVariant.hotel_makkah_photos && activeVariant.hotel_makkah_photos[0] ? activeVariant.hotel_makkah_photos[0].url : '')))">
                                    <template x-if="activeVariant && (activeVariant.hotel_makkah_main_photo || (activeVariant.hotel_makkah_photos && activeVariant.hotel_makkah_photos.length > 0))">
                                        <img :src="activeVariant.hotel_makkah_main_photo || activeVariant.hotel_makkah_photos[0].url" 
                                             :alt="activeVariant.hotel_makkah_name || 'Hotel Makkah'" 
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-102">
                                    </template>
                                    <template x-if="!activeVariant || (!activeVariant.hotel_makkah_main_photo && (!activeVariant.hotel_makkah_photos || activeVariant.hotel_makkah_photos.length === 0))">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 text-xs gap-1">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <span>Foto Hotel Makkah</span>
                                        </div>
                                    </template>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                                    <div class="absolute bottom-2.5 left-3.5 right-3.5 text-white">
                                        <h4 class="font-bold text-sm sm:text-base drop-shadow-xs truncate" x-text="activeVariant && activeVariant.hotel_makkah_name ? activeVariant.hotel_makkah_name : '{{ $package['hotel_makkah'] }}'"></h4>
                                        <span class="text-xs text-white/90 drop-shadow-xs block" x-text="activeVariant && activeVariant.hotel_makkah_distance ? activeVariant.hotel_makkah_distance : 'Dekat Masjidil Haram'"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Thumbnails Hotel Makkah --}}
                            <template x-if="activeVariant && activeVariant.hotel_makkah_photos && activeVariant.hotel_makkah_photos.length > 0">
                                <div class="flex items-center gap-2 p-2.5 bg-gray-50/70 border-t border-gray-100 overflow-x-auto no-scrollbar">
                                    <template x-for="(hp, hIdx) in activeVariant.hotel_makkah_photos" :key="hIdx">
                                        <button type="button" 
                                                @click="openLightbox(hp.url)"
                                                class="relative w-12 h-12 rounded-lg overflow-hidden shrink-0 border border-gray-200 hover:border-[#1B3B2B] transition-all cursor-pointer">
                                            <img :src="hp.url" :alt="hp.caption || 'Foto Hotel'" class="w-full h-full object-cover">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- KARTU HOTEL MADINAH --}}
                        <div class="rounded-2xl border border-gray-200 bg-white overflow-hidden shadow-2xs flex flex-col justify-between">
                            <div>
                                {{-- Header Ribbon --}}
                                <div class="px-3.5 py-2.5 bg-[#12271E] text-white flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        <span class="text-xs font-bold uppercase tracking-wider">Hotel Madinah</span>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400 text-xs font-bold">
                                        <span x-text="'★'.repeat(activeVariant && activeVariant.hotel_madinah_star ? activeVariant.hotel_madinah_star : 4)"></span>
                                    </div>
                                </div>

                                {{-- Cover Photo Madinah --}}
                                <div class="relative w-full aspect-[16/9] bg-gray-100 overflow-hidden cursor-pointer group"
                                     @click="openLightbox(activeVariant && (activeVariant.hotel_madinah_main_photo || (activeVariant.hotel_madinah_photos && activeVariant.hotel_madinah_photos[0] ? activeVariant.hotel_madinah_photos[0].url : '')))">
                                    <template x-if="activeVariant && (activeVariant.hotel_madinah_main_photo || (activeVariant.hotel_madinah_photos && activeVariant.hotel_madinah_photos.length > 0))">
                                        <img :src="activeVariant.hotel_madinah_main_photo || activeVariant.hotel_madinah_photos[0].url" 
                                             :alt="activeVariant.hotel_madinah_name || 'Hotel Madinah'" 
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-102">
                                    </template>
                                    <template x-if="!activeVariant || (!activeVariant.hotel_madinah_main_photo && (!activeVariant.hotel_madinah_photos || activeVariant.hotel_madinah_photos.length === 0))">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 text-xs gap-1">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            <span>Foto Hotel Madinah</span>
                                        </div>
                                    </template>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                                    <div class="absolute bottom-2.5 left-3.5 right-3.5 text-white">
                                        <h4 class="font-bold text-sm sm:text-base drop-shadow-xs truncate" x-text="activeVariant && activeVariant.hotel_madinah_name ? activeVariant.hotel_madinah_name : '{{ $package['hotel_madinah'] }}'"></h4>
                                        <span class="text-xs text-white/90 drop-shadow-xs block" x-text="activeVariant && activeVariant.hotel_madinah_distance ? activeVariant.hotel_madinah_distance : 'Dekat Masjid Nabawi'"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Thumbnails Hotel Madinah --}}
                            <template x-if="activeVariant && activeVariant.hotel_madinah_photos && activeVariant.hotel_madinah_photos.length > 0">
                                <div class="flex items-center gap-2 p-2.5 bg-gray-50/70 border-t border-gray-100 overflow-x-auto no-scrollbar">
                                    <template x-for="(hp, hIdx) in activeVariant.hotel_madinah_photos" :key="hIdx">
                                        <button type="button" 
                                                @click="openLightbox(hp.url)"
                                                class="relative w-12 h-12 rounded-lg overflow-hidden shrink-0 border border-gray-200 hover:border-[#12271E] transition-all cursor-pointer">
                                            <img :src="hp.url" :alt="hp.caption || 'Foto Hotel'" class="w-full h-full object-cover">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- 9. FASILITAS SUDAH & BELUM TERMASUK --}}
                <div id="sec-fasilitas" class="bg-white p-4 sm:p-6 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Fasilitas & Layanan</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        {{-- Sudah Termasuk --}}
                        <div class="space-y-3">
                            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wide block">✓ Biaya Sudah Termasuk:</span>
                            <div class="space-y-2 pl-1">
                                @foreach($package['includes'] as $inc)
                                    <div class="flex items-start gap-2.5 text-xs sm:text-sm text-gray-700">
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span class="break-words leading-relaxed">{{ $inc }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Belum Termasuk --}}
                        <div class="space-y-3 pt-3 md:pt-0 border-t md:border-t-0 md:border-l border-gray-100 md:pl-6">
                            <span class="text-xs font-bold text-red-700 uppercase tracking-wide block">✕ Biaya Belum Termasuk:</span>
                            <div class="space-y-2 pl-1">
                                @foreach($package['excludes'] as $exc)
                                    <div class="flex items-start gap-2.5 text-xs sm:text-sm text-gray-500">
                                        <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span class="break-words leading-relaxed">{{ $exc }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 10. TENTANG PAKET INI & LEGALITAS PPIU --}}
                <div id="sec-tentang" class="bg-white p-4 sm:p-6 border-y sm:border border-gray-100 sm:rounded-3xl shadow-2xs space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#1B3B2B]"></span>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Tentang Paket Ini</h3>
                    </div>

                    {{-- Detail Table --}}
                    <div class="bg-gray-50 rounded-2xl p-4 text-xs sm:text-sm space-y-2.5">
                        <div class="flex justify-between py-1 border-b border-gray-200/60">
                            <span class="text-gray-500">Izin Operasional PPIU</span>
                            <span class="font-semibold text-gray-900 text-right">U.255 Tahun 2020 Kemenag RI</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-gray-200/60">
                            <span class="text-gray-500">Penyelenggara</span>
                            <span class="font-semibold text-gray-900 text-right">PT. Zein Internasional</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-gray-200/60">
                            <span class="text-gray-500">Jenis Perjalanan</span>
                            <span class="font-semibold text-gray-900 text-right">{{ $package['type_label'] }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-gray-500">Durasi Perjalanan</span>
                            <span class="font-semibold text-gray-900 text-right">{{ $package['duration'] }}</span>
                        </div>
                    </div>

                    {{-- Deskripsi Program with Expand/Collapse --}}
                    <div class="text-xs sm:text-sm text-gray-600 leading-relaxed pt-1">
                        <div :class="showMoreDesc ? '' : 'line-clamp-4'" class="whitespace-pre-line break-words">
                            {{ $package['description'] }}
                        </div>

                        <button type="button" 
                                @click="showMoreDesc = !showMoreDesc"
                                class="mt-2 text-xs sm:text-sm font-bold text-[#1B3B2B] hover:underline flex items-center gap-1 cursor-pointer">
                            <span x-text="showMoreDesc ? 'Sembunyikan' : 'Tampilkan Selengkapnya'"></span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="showMoreDesc ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                </div>

            </div> {{-- End Main Content Container --}}

        </div> {{-- End Unified Detail Layout --}}

        {{-- ═══════════════════════════════════════════════════════════════
             VARIANT SELECTOR BOTTOM SHEET (Mobile) / MODAL (Desktop)
        ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="variantSheetOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex flex-col justify-end sm:justify-center sm:items-center p-0 sm:p-4"
             style="display: none;"
             @keydown.escape.window="variantSheetOpen = false">
            
            <div class="bg-white rounded-t-3xl sm:rounded-3xl p-4 sm:p-6 max-h-[85vh] sm:max-h-[90vh] sm:max-w-lg w-full overflow-y-auto space-y-4 shadow-2xl"
                 @click.outside="variantSheetOpen = false">
                
                {{-- Handle bar & Close button --}}
                <div class="flex items-center justify-between pb-1">
                    <div class="w-10 h-1 bg-gray-300 rounded-full mx-auto sm:hidden"></div>
                    <h3 class="hidden sm:block font-bold text-sm text-[#12271E]">Pilihan Opsi Paket</h3>
                    <button type="button" @click="variantSheetOpen = false" class="text-gray-400 hover:text-gray-700 p-1 cursor-pointer ml-auto">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Header Product Card Preview --}}
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <img :src="currentPhotoUrl" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover shrink-0 border border-gray-200">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-baseline gap-2">
                            <span class="text-lg sm:text-xl font-black text-[#1B3B2B]" x-text="displayPrice"></span>
                            <template x-if="normalPriceFormatted">
                                <span class="line-through text-xs text-gray-400 font-medium" x-text="normalPriceFormatted"></span>
                            </template>
                        </div>
                        <div class="text-xs font-semibold text-gray-700 truncate mt-0.5">
                            <span x-text="activeVariant ? activeVariant.name : '{{ $package['name'] }}'"></span>
                            <span class="text-gray-400"> • </span>
                            <span x-text="selectedRoomType.toUpperCase()"></span>
                        </div>
                        <div class="text-[10px] sm:text-xs text-emerald-700 font-medium mt-0.5">
                            Sisa <span x-text="activeVariant ? activeVariant.remaining_quota : '{{ $package['seats_available'] }}'"></span> kursi tersedia
                        </div>
                    </div>
                </div>

                {{-- Sub-Paket Selector --}}
                <div class="space-y-2">
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider block">PILIH SUB-PAKET:</span>
                    <div class="grid grid-cols-2 gap-2">
                        <template x-for="(variant, vIdx) in variants" :key="variant.id">
                            <button type="button" 
                                    @click="activeIndex = vIdx; currentPhotoIndex = 0;"
                                    class="p-3 rounded-xl border text-left transition-all relative flex flex-col justify-between cursor-pointer"
                                    :class="activeIndex === vIdx ? 'border-[#1B3B2B] bg-[#EFF3EB] text-[#1B3B2B] ring-2 ring-[#1B3B2B]' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'">
                                <span class="font-bold text-xs" x-text="variant.name"></span>
                                <span class="text-[11px] font-extrabold text-[#1B3B2B] mt-1" x-text="variant.lowest_price_formatted"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Room Type Selector --}}
                <div class="space-y-2 pt-2 border-t border-gray-100">
                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider block">TIPE KAMAR:</span>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="rtype in ['quad', 'triple', 'double']" :key="rtype">
                            <button type="button" 
                                    @click="selectedRoomType = rtype"
                                    class="p-2.5 rounded-xl border text-center transition-all cursor-pointer"
                                    :class="selectedRoomType === rtype ? 'border-[#1B3B2B] bg-[#1B3B2B] text-white font-bold' : 'border-gray-200 bg-gray-50 text-gray-700 hover:bg-gray-100'">
                                <span class="text-xs font-bold block" x-text="rtype === 'quad' ? 'Quad (4)' : (rtype === 'triple' ? 'Triple (3)' : 'Double (2)')"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Bottom CTA Inside Drawer --}}
                <div class="pt-3">
                    @if(!empty($package['is_sold_out']))
                        <button disabled class="w-full py-3.5 rounded-xl bg-gray-200 text-gray-500 font-bold text-xs sm:text-sm cursor-not-allowed">
                            Kuota Penuh (Sold Out)
                        </button>
                    @else
                        <a :href="registrationUrl" 
                           class="w-full py-3.5 rounded-xl bg-[#1B8344] hover:bg-[#166D38] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-lg active:scale-98 transition-all">
                            <span>Lanjutkan Pendaftaran</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    @endif
                </div>

            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             STICKY BOTTOM ACTION (Unified Mobile & Desktop)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-gray-200 px-3 sm:px-6 py-2.5 shadow-[0_-8px_25px_rgba(0,0,0,0.08)]"
             style="padding-bottom: max(0.6rem, env(safe-area-inset-bottom, 0px));">
            <div class="max-w-4xl mx-auto flex items-center justify-between gap-3 sm:gap-6">
                {{-- WhatsApp Consultation Button --}}
                <a href="https://wa.me/{{ $whatsapp }}?text=Assalamu%27alaikum%20PT.%20Zein%20Internasional,%20saya%20ingin%20konsultasi%20paket%20{{ urlencode($package['name']) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center gap-2 px-3 py-2 rounded-xl text-emerald-800 hover:bg-emerald-50 active:scale-95 transition-all shrink-0 border border-emerald-200/60"
                   aria-label="Konsultasi WhatsApp">
                    <svg class="w-5 h-5 text-emerald-700" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.99.54 1.761.819 2.796.819 3.18 0 5.767-2.587 5.767-5.766.001-3.18-2.585-5.766-5.767-5.766zm3.39 8.175c-.144.405-.837.774-1.17.824-.312.045-.634.072-1.025-.054-.374-.122-.857-.282-1.488-.564-1.391-.621-2.296-2.032-2.366-2.126-.07-.093-.564-.75-.564-1.429 0-.678.354-1.011.48-1.144.126-.134.275-.168.367-.168.092 0 .184.001.265.006.085.005.199-.033.31.235.115.277.392.955.426 1.025.034.07.057.151.011.242-.045.092-.068.149-.136.228-.068.079-.143.176-.205.236-.068.067-.14.14-.06.277.08.138.356.587.764.951.526.468.97.613 1.108.682.138.069.219.058.3-.035.08-.093.344-.402.436-.54.092-.138.184-.115.31-.069.126.046.804.379.942.448.138.069.23.103.264.161.034.057.034.333-.11.738z"/>
                    </svg>
                    <span class="text-xs font-bold text-emerald-900 whitespace-nowrap hidden sm:inline">Tanya CS</span>
                    <span class="text-[9px] font-bold text-gray-600 sm:hidden block">Tanya CS</span>
                </a>

                {{-- Price Display --}}
                <div class="min-w-0 flex-1 pl-1">
                    <span class="text-[10px] sm:text-xs text-gray-500 uppercase font-bold tracking-wider block">Harga Mulai Dari</span>
                    <span class="text-sm sm:text-lg font-black text-[#1B3B2B] truncate block" x-text="displayPrice"></span>
                </div>

                {{-- Primary CTA Button (Admin/Agen vs Jamaah) --}}
                @if(!empty($package['is_sold_out']))
                    <span class="px-4 py-2.5 rounded-xl bg-red-100 text-red-700 text-xs sm:text-sm font-bold shrink-0 whitespace-nowrap">Sold Out</span>
                @elseif(auth()->check() && auth()->user()->isAdminOrAgen())
                    <a :href="registrationUrl"
                       class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#1B3B2B] hover:bg-[#132E22] active:scale-95 transition-all shadow-md shrink-0 whitespace-nowrap">
                        <span>+ Tambah Jamaah</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                @else
                    <a :href="registrationUrl"
                       class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#1B8344] hover:bg-[#166D38] active:scale-95 transition-all shadow-md shrink-0 whitespace-nowrap">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                @endif
            </div>
        </div>

        {{-- Lightbox Modal --}}
        <div x-show="lightboxOpen" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-black/90 backdrop-blur-md flex items-center justify-center p-2 sm:p-4 md:p-6" 
             style="display: none;"
             @keydown.escape.window="lightboxOpen = false">
            
            <div class="relative max-w-[95vw] max-h-[92vh] flex flex-col items-center justify-center" @click.outside="lightboxOpen = false">
                <button type="button" 
                        @click="lightboxOpen = false"
                        class="absolute -top-10 right-0 sm:-top-12 sm:right-0 text-white/80 hover:text-white p-2 rounded-full hover:bg-white/10 transition-colors cursor-pointer z-10">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <div class="rounded-2xl overflow-hidden shadow-2xl bg-black/50 border border-white/10 flex items-center justify-center p-1">
                    <img :src="lightboxImage" class="max-w-[95vw] max-h-[90vh] w-auto h-auto object-contain rounded-xl mx-auto" alt="Preview Foto">
                </div>
            </div>
        </div>

    </div>

</x-layouts.main>
