<x-layouts.main :title="'PT. Zein Internasional — Pengalaman Ibadah Umrah yang Khusyuk & Terpercaya'" :company="$company">
    
    <!-- ════════════════════════════════════════
         1. HERO SECTION 
         ════════════════════════════════════════ -->
    <x-hero :company="$company" />

    <!-- Ticker Marquee Strip (Template DNA: Testlit) -->
    <div class="tpl-ticker" aria-hidden="true">
        <div class="tpl-ticker-track">
            @php
                $tickerItems = [
                    'Izin PPIU U.255/2020',
                    'Izin PIHK 599/2021',
                    'Akreditasi A IMS-SPPIU',
                    'Hotel Ring 1 Haram',
                    'Penerbangan Langsung',
                    'Bimbingan Sesuai Sunnah',
                    'Visa & Asuransi Resmi',
                    'Manasik Terpadu Bandung',
                ];
            @endphp
            @foreach(array_merge($tickerItems, $tickerItems) as $tickerLabel)
                <span class="tpl-ticker-item">
                    <span class="tpl-ticker-dot"></span>
                    <span>{{ $tickerLabel }}</span>
                </span>
            @endforeach
        </div>
    </div>


    <!-- ════════════════════════════════════════
         2. TENTANG KAMI 
         ════════════════════════════════════════ -->
    <section id="profil" class="section bg-white border-b border-border">
        <div class="container-page">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                
                <!-- Kolom Kiri -->
                <div data-reveal class="lg:col-span-6">
                    <h2 class="display-2">
                        Dua belas tahun melayani tamu Allah.
                    </h2>

                    <p class="lede mt-5">
                        PT. Zein Internasional (Zeintour) didirikan pada 19 Oktober 2012 di Bandung oleh H. Zenal Abidin, dengan motivasi membangun dua kebaikan: kebaikan dunia dan akhirat.
                    </p>
                    <p class="mt-4 text-sm leading-relaxed text-text-body">
                        Dari motivasi itu, Zeintour bertekad menjadi pelayan para tamu Allah — memudahkan persiapan keberangkatan, pelaksanaan ibadah di Tanah Suci, hingga kepulangan ke tanah air dengan ikhlas dan tawakal.
                    </p>

                    <dl class="mt-10 grid grid-cols-2 gap-x-4 gap-y-8 pt-4">
                        <div class="tpl-folder-card tpl-hatch" data-tab="Berdiri">
                            <dt class="sr-only">Berdiri</dt>
                            <dd class="font-display text-2xl font-semibold text-text-main num">2012</dd>
                        </div>
                        <div class="tpl-folder-card tpl-hatch" data-tab="Izin PPIU">
                            <dt class="sr-only">Izin PPIU</dt>
                            <dd class="font-display text-xl font-semibold text-text-main num">U.255/2020</dd>
                        </div>
                        <div class="tpl-folder-card tpl-hatch" data-tab="Kantor">
                            <dt class="sr-only">Kantor</dt>
                            <dd class="font-display text-xl font-semibold text-text-main">Bandung Barat</dd>
                        </div>
                        <div class="tpl-folder-card tpl-hatch" data-tab="Layanan">
                            <dt class="sr-only">Layanan</dt>
                            <dd class="font-display text-xl font-semibold text-text-main">Umrah &amp; Haji</dd>
                        </div>
                    </dl>

                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <a href="{{ route('profil') }}" class="btn btn-primary">
                            Profil lengkap
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>

                        <div class="flex items-center gap-3 border-l border-border pl-6">
                            <div class="flex h-9 w-9 items-center justify-center rounded-md bg-sage font-display text-xs font-semibold text-primary">
                                ZA
                            </div>
                            <div>
                                <span class="block text-[10px] font-medium uppercase tracking-[0.12em] text-text-muted">Pimpinan</span>
                                <span class="block font-display text-sm font-semibold text-text-main">H. Zenal Abidin, M.Si</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (Video YouTube Embed Responsif 16:9 / Fallback) -->
                <div data-reveal class="lg:col-span-6">
                    @php
                        $youtubeEmbedUrl = $company['youtube_embed_url'] ?? null;
                        $videoTitle = $company['video_title'] ?? 'Profil PT. Zein Internasional';
                    @endphp

                    @if(!empty($youtubeEmbedUrl))
                        <div data-scroll-zoom class="relative rounded-2xl overflow-hidden shadow-xl border border-border aspect-video bg-ink"
                             x-data="{ isPlaying: false }">
                            <template x-if="!isPlaying">
                                <div class="relative w-full h-full group cursor-pointer"
                                     @click="isPlaying = true">
                                    @php
                                        $youtubeVideoId = $company['youtube_video_id'] ?? null;
                                        $thumbnail = $youtubeVideoId 
                                            ? "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg" 
                                            : ($company['hero_image_url'] ?? 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=1280&q=75');
                                    @endphp
                                    <img src="{{ $thumbnail }}" 
                                         alt="{{ $videoTitle }}" 
                                         width="640" 
                                         height="360" 
                                         loading="lazy" 
                                         decoding="async" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    
                                    <!-- Ink-tinted dark overlay -->
                                    <div class="absolute inset-0 bg-dark/45 group-hover:bg-dark/30 transition-colors"></div>

                                    <!-- Video Title Badge at Top -->
                                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between pointer-events-none z-10">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-sm text-[11px] font-semibold text-white bg-dark/70 backdrop-blur-sm border border-white/20">
                                            <svg class="w-3.5 h-3.5 text-accent fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            <span>Video Profil</span>
                                        </span>
                                    </div>

                                    <!-- YouTube Play Button in Center -->
                                    <div class="absolute inset-0 flex items-center justify-center z-10">
                                        <button type="button" 
                                                class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-dark/90 text-white flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:bg-primary active:scale-95 transition-all duration-200 border border-white/40 backdrop-blur-sm focus:outline-none cursor-pointer"
                                                aria-label="Putar video {{ $videoTitle }}">
                                            <svg class="w-7 h-7 sm:w-8 sm:h-8 fill-current ml-1" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Bottom duration/hint label -->
                                    <div class="absolute bottom-4 inset-x-4 flex items-center justify-center pointer-events-none z-10">
                                        <span class="text-xs font-medium text-white/90 bg-dark/65 px-3 py-1 rounded-sm backdrop-blur-sm">
                                            Klik untuk Memutar Video
                                        </span>
                                    </div>
                                </div>
                            </template>
                            
                            <template x-if="isPlaying">
                                <iframe
                                    src="{{ $youtubeEmbedUrl }}{{ str_contains($youtubeEmbedUrl, '?') ? '&' : '?' }}autoplay=1&rel=0"
                                    title="{{ $videoTitle }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                    class="w-full h-full rounded-2xl"
                                ></iframe>
                            </template>
                        </div>
                    @else
                        <!-- Fallback: Placeholder Gambar jika link YouTube belum diisi -->
                        <div class="relative rounded-2xl overflow-hidden shadow-lg border border-border aspect-video bg-sage">
                            <img src="https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?auto=format&fm=webp&fit=crop&w=600&q=75" 
                                 alt="Pelataran Masjid Nabawi Madinah" 
                                 width="600"
                                 height="450"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover">
                            
                            <!-- Lapisan Gelap -->
                            <div class="absolute inset-0 bg-black/15"></div>

                            <!-- Tombol Putar Video Bulat -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <button type="button"
                                        onclick="openLightbox('https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?auto=format&fm=webp&fit=crop&w=1200&q=85', 'Dokumentasi Manasik & Perjalanan Jamaah PT. Zein Internasional')"
                                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-primary/90 text-white flex items-center justify-center shadow-2xl hover:scale-105 transition-transform duration-200 cursor-pointer border-2 border-white/40 backdrop-blur-sm"
                                        aria-label="Putar video dokumentasi">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         3. SECTION 1 — PAKET PILIHAN (Jelajahi Paket Pilihan Kami)
         ════════════════════════════════════════ -->
    <section id="paket" class="section bg-white border-b border-border">
        <div class="container-page">

            <div class="landing-packages" data-package-carousel data-reveal>
                <div class="landing-packages-heading">
                    <div class="text-center">
                        <p class="eyebrow">Program terbaru</p>
                        <h2 class="display-2 mt-3">Paket Umroh</h2>
                        <p class="mt-3 text-sm leading-relaxed text-text-body">
                            Pilih jadwal keberangkatan terdekat bersama PT. Zein Internasional.
                        </p>
                    </div>
                    <div class="landing-carousel-controls" aria-label="Kontrol paket">
                        <button type="button" data-carousel-prev aria-label="Paket sebelumnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" data-carousel-next aria-label="Paket berikutnya">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </button>
                    </div>
                </div>

                <div class="landing-packages-track" data-carousel-track tabindex="0" aria-label="Daftar paket umroh. Geser untuk melihat paket lainnya.">
                    @forelse($packages as $package)
                        @php
                            $landingAirline = $package['airlines'][0] ?? null;
                            $landingLogo = $landingAirline['logo'] ?? $package['airline_departure_logo'] ?? null;
                            $landingAirlineName = $landingAirline['name'] ?? $package['airline'] ?? 'Maskapai pilihan';
                            $landingDeparture = !empty($package['departure_date_raw'])
                                ? \Carbon\Carbon::parse($package['departure_date_raw'])->translatedFormat('d M')
                                : ($package['departure_date'] ?? null);
                            $landingDuration = $package['duration'] ?? null;
                            $landingHotelMakkah = $package['hotel_makkah'] ?? null;
                            $landingHotelMadinah = $package['hotel_madinah'] ?? null;
                            $landingHotelStars = $package['variants'][0]['hotel_makkah_star'] ?? null;
                        @endphp
                        <article class="landing-package-card" data-carousel-card>
                            <a href="{{ route('paket.detail', $package['slug']) }}" class="landing-package-image" aria-label="Lihat {{ $package['name'] }}">
                                <img src="{{ $package['thumbnail'] }}" alt="{{ $package['name'] }}" loading="lazy" decoding="async">
                                <span class="landing-package-image-shade" aria-hidden="true"></span>
                                @if(!empty($package['is_sold_out']))
                                    <span class="landing-package-status">Seat habis</span>
                                @endif
                                <span class="landing-package-image-meta">
                                    @if($landingDeparture && $landingDeparture !== '-')
                                        <span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>{{ $landingDeparture }}</span>
                                    @endif
                                    @if($landingDuration)
                                        <span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $landingDuration }}</span>
                                    @endif
                                </span>
                            </a>
                            <div class="landing-package-content">
                                <h3>{{ $package['name'] }}</h3>
                                <div class="landing-package-badges">
                                    <span class="landing-package-badge">
                                        @if($landingLogo)<img src="{{ $landingLogo }}" alt="" loading="lazy">@else<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>@endif
                                        {{ $landingAirlineName }}
                                    </span>
                                    @if($landingHotelStars)
                                        <span class="landing-package-badge"><span class="landing-package-star">★</span> Bintang {{ $landingHotelStars }}</span>
                                    @endif
                                </div>
                                <div class="landing-package-hotels">
                                    @foreach([$landingHotelMakkah, $landingHotelMadinah] as $hotelName)
                                        @if($hotelName)
                                            <p><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 21h18v-2H3v2zm2-4h14V5H5v12zm3-9h2v2H8V8zm0 4h2v2H8v-2zm6-4h2v2h-2V8zm0 4h2v2h-2v-2zM2 3h20v2H2V3z"/></svg>{{ $hotelName }}</p>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="landing-package-footer">
                                    <div>
                                        <span>Mulai dari</span>
                                        @if(!empty($package['old_price']))
                                            <del class="landing-package-old-price">{{ $package['old_price'] }}</del>
                                        @endif
                                        <strong>{{ $package['price_formatted'] }} <small>/ orang</small></strong>
                                    </div>
                                    <a href="{{ route('paket.detail', $package['slug']) }}">Detail <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="landing-packages-empty">Paket keberangkatan akan segera tersedia.</div>
                    @endforelse
                </div>

                @if($packages->count() > 1)
                    <div class="landing-carousel-pagination" data-carousel-pagination aria-label="Pilih posisi paket"></div>
                @endif

                <div class="landing-packages-cta">
                    <a href="{{ route('paket') }}">Lihat Semua Paket Umroh <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                </div>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         4. SECTION 2 — LEGALITAS & SERTIFIKASI
         ════════════════════════════════════════ -->
    <section id="legalitas" class="section relative fixed-bg-section overflow-hidden scroll-mt-24" style="background-image: url('{{ asset('images/hero-1920.webp') }}');">
        <!-- Universal Parallax Background Layer (Always visible, hardware-accelerated, no-repeat) -->
        <div class="parallax-bg-layer" aria-hidden="true">
            <div class="parallax-bg-img" style="background-image: url('{{ asset('images/hero-1920.webp') }}');"></div>
        </div>

        <!-- Overlay Tipis Transparan Alami -->
        <div class="absolute -top-[2px] -bottom-[2px] inset-x-0 bg-dark/40 pointer-events-none z-1" aria-hidden="true"></div>

        <div class="relative z-10 container-page">

            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2 text-white">
                    Terdaftar Resmi di Kementerian Agama RI
                </h2>
                <p class="text-sm text-white/75 mt-4 leading-relaxed max-w-xl mx-auto">
                    Keamanan dan kepastian keberangkatan Anda terjamin dengan izin operasional resmi dan akreditasi A.
                </p>
            </div>
            
            <div data-reveal-stagger="100" class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
                @foreach($legalities as $legality)
                    <div data-reveal-child class="h-full bg-white rounded-[16px] p-5 sm:p-6 border border-slate-100 flex flex-col justify-between shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(0,0,0,0.18)]">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-[#064E3B] text-white text-[11px] font-bold tracking-wide leading-none mb-4">
                                {{ $legality['badge'] }}
                            </span>
                            <h3 class="font-sans text-[15px] sm:text-base font-semibold text-slate-900 leading-snug mb-1">{{ $legality['title'] }}</h3>
                            <p class="text-xs font-semibold text-[#064E3B] tracking-tight mb-3">{{ $legality['number'] }}</p>
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $legality['description'] }}</p>
                        </div>
                        <div class="pt-3.5 mt-5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-[#064E3B] font-semibold">Terverifikasi</span>
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#064E3B] text-white shrink-0" aria-hidden="true">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('legalitas') }}" class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-[#064E3B] hover:bg-[#04392b] text-white text-xs sm:text-sm font-semibold px-6 py-3.5 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <span>Lihat Dokumen SK &amp; Prinsip 5 Pasti Umrah</span>
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         SECTION — AUTHORIZED / SERTIFIKASI & OTORISASI
         ════════════════════════════════════════ -->
    <section id="authorized" class="section bg-white border-b border-border scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2">Tersertifikasi dan terotorisasi resmi</h2>
                <p class="text-sm text-text-body mt-4 leading-relaxed">
                    Perusahaan kami sudah tersertifikasi dan diotorisasi oleh lembaga-lembaga resmi berikut.
                </p>
            </div>

            <div data-reveal-stagger="80" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 sm:gap-6 max-w-6xl mx-auto">
                @foreach($authorized as $auth)
                    <div data-reveal-child class="group bg-white rounded-2xl p-5 sm:p-6 border border-border hover:border-primary/30 hover:shadow-sm transition-colors duration-200 flex flex-col items-center justify-center text-center">
                        <div class="w-full flex flex-col items-center">
                            <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3.5">
                                <img src="{{ asset($auth['logo']) }}" 
                                     alt="{{ $auth['name'] }}" 
                                     width="160"
                                     height="80"
                                     loading="lazy"
                                     decoding="async"
                                     class="max-h-full max-w-full object-contain opacity-100 transition-all duration-200 sm:grayscale sm:opacity-80 sm:group-hover:grayscale-0 sm:group-hover:opacity-100 sm:group-hover:scale-105">
                            </div>
                            <div class="min-h-[2.5rem] flex items-center justify-center w-full">
                                <h3 class="font-display font-semibold text-xs sm:text-sm text-ink group-hover:text-primary transition-colors leading-snug">
                                    {{ $auth['name'] }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         SECTION — PARTNERSHIP (MITRA KERJA SAMA)
         ════════════════════════════════════════ -->
    <section id="partnership" class="section bg-white border-b border-border scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2">Hotel, maskapai, dan bank mitra</h2>
                <p class="text-sm text-text-body mt-4 leading-relaxed">
                    Kami bekerja sama dengan yang terbaik. Kami bangga dengan mitra kami, yang bekerja bersama untuk memberikan layanan yang terbaik.
                </p>
            </div>

            <!-- Group 1: Hotel / Akomodasi -->
            <div data-reveal class="mb-14">
                <div class="flex items-center gap-3 mb-6 pb-2.5 border-b border-border-strong">
                    <h3 class="font-display text-sm font-semibold text-text-main">
                        {{ $partners['hotel']['title'] }}
                    </h3>
                    <span class="text-[10px] uppercase tracking-wider text-text-muted font-medium">
                        (4 Mitra Pilihan)
                    </span>
                </div>
                <div data-reveal-stagger="80" class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($partners['hotel']['items'] as $item)
                        <div data-reveal-child class="group bg-white rounded-2xl p-5 sm:p-6 border border-border hover:border-primary/30 hover:shadow-sm transition-colors duration-200 flex flex-col justify-between items-center text-center">
                            <div class="w-full flex flex-col items-center">
                                <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3.5">
                                    <img src="{{ asset($item['logo']) }}" 
                                         alt="{{ $item['name'] }}" 
                                         width="160"
                                         height="80"
                                         loading="lazy"
                                         decoding="async"
                                         class="max-h-full max-w-full object-contain opacity-100 transition-all duration-200 sm:grayscale sm:opacity-80 sm:group-hover:grayscale-0 sm:group-hover:opacity-100 sm:group-hover:scale-105">
                                </div>
                                <div class="min-h-[2.5rem] flex items-center justify-center w-full">
                                    <h4 class="font-display font-semibold text-xs sm:text-sm text-ink group-hover:text-primary transition-colors leading-snug">
                                        {{ $item['name'] }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Group 2: Maskapai Penerbangan -->
            <div data-reveal class="mb-14">
                <div class="flex items-center gap-3 mb-6 pb-2.5 border-b border-border-strong">
                    <h3 class="font-display text-sm font-semibold text-text-main">
                        {{ $partners['airlines']['title'] }}
                    </h3>
                    <span class="text-[10px] uppercase tracking-wider text-text-muted font-medium">
                        (5 Maskapai Internasional)
                    </span>
                </div>
                <div data-reveal-stagger="80" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
                    @foreach($partners['airlines']['items'] as $item)
                        <div data-reveal-child class="group bg-white rounded-2xl p-5 sm:p-6 border border-border hover:border-primary/30 hover:shadow-sm transition-colors duration-200 flex flex-col justify-between items-center text-center">
                            <div class="w-full flex flex-col items-center">
                                <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3.5">
                                    <img src="{{ asset($item['logo']) }}" 
                                         alt="{{ $item['name'] }}" 
                                         width="160"
                                         height="80"
                                         loading="lazy"
                                         decoding="async"
                                         class="max-h-full max-w-full object-contain opacity-100 transition-all duration-200 sm:grayscale sm:opacity-80 sm:group-hover:grayscale-0 sm:group-hover:opacity-100 sm:group-hover:scale-105">
                                </div>
                                <div class="min-h-[2.5rem] flex items-center justify-center w-full">
                                    <h4 class="font-display font-semibold text-xs sm:text-sm text-ink group-hover:text-primary transition-colors leading-snug">
                                        {{ $item['name'] }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Group 3: Bank -->
            <div data-reveal>
                <div class="flex items-center gap-3 mb-6 pb-2.5 border-b border-border-strong">
                    <h3 class="font-display text-sm font-semibold text-text-main">
                        {{ $partners['bank']['title'] }}
                    </h3>
                    <span class="text-[10px] uppercase tracking-wider text-text-muted font-medium">
                        (3 Bank Mitra)
                    </span>
                </div>
                <div data-reveal-stagger="80" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-3 gap-4 sm:gap-6 max-w-4xl mx-auto">
                    @foreach($partners['bank']['items'] as $item)
                        <div data-reveal-child class="group bg-white rounded-2xl p-5 sm:p-6 border border-border hover:border-primary/30 hover:shadow-sm transition-colors duration-200 flex flex-col justify-between items-center text-center">
                            <div class="w-full flex flex-col items-center">
                                <div class="h-16 sm:h-20 w-full flex items-center justify-center mb-3.5">
                                    <img src="{{ asset($item['logo']) }}" 
                                         alt="{{ $item['name'] }}" 
                                         width="160"
                                         height="80"
                                         loading="lazy"
                                         decoding="async"
                                         class="max-h-full max-w-full object-contain opacity-100 transition-all duration-200 sm:grayscale sm:opacity-80 sm:group-hover:grayscale-0 sm:group-hover:opacity-100 sm:group-hover:scale-105">
                                </div>
                                <div class="min-h-[2.5rem] flex items-center justify-center w-full">
                                    <h4 class="font-display font-semibold text-xs sm:text-sm text-ink group-hover:text-primary transition-colors leading-snug">
                                        {{ $item['name'] }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         5. ALUR PENDAFTARAN (Skema Pendaftaran)
         ════════════════════════════════════════ -->
    <section id="skema-pendaftaran" class="section bg-white border-b border-border scroll-mt-24">
        <div class="container-page">

            <!-- Staircase 3-Langkah Ringkas (Template DNA: Kos Randu Bandung) -->
            <div data-reveal class="tpl-stairs mb-12 pt-4">
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">01</span>
                    <span class="inline-flex items-center rounded-md bg-sage px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-primary">Langkah 1</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Pilih Paket &amp; Jadwal</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Tentukan program Umrah atau Haji Khusus sesuai kebutuhan dan tanggal keberangkatan.</p>
                </article>
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">02</span>
                    <span class="inline-flex items-center rounded-md bg-sage px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-primary">Langkah 2</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Lengkapi Dokumen &amp; DP</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Unggah paspor, KTP, KK, dan konfirmasi uang muka dengan pendampingan konsultan.</p>
                </article>
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">03</span>
                    <span class="inline-flex items-center rounded-md bg-primary px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white">Langkah 3</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Manasik &amp; Berangkat</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Ikuti manasik terpadu bersama pembimbing, lalu berangkat menuju Tanah Suci dengan tenang.</p>
                </article>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                
                <!-- Kiri: Info Sticky (Diam saat scroll pada desktop) -->
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28 space-y-4">
                        <div data-reveal class="space-y-4">
                            <h2 class="display-2">Tujuh tahap menuju Tanah Suci</h2>
                            <p class="mt-4 text-sm leading-relaxed text-text-body">
                                Proses registrasi yang transparan dan terstruktur, didampingi konsultan resmi dari awal hingga kepulangan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Daftar Tahapan -->
                <div class="lg:col-span-8">
                    <x-stepper :steps="$registrationSteps" />
                </div>
            </div>

            <!-- Box Konsultasi Dokumen (Template DNA: Ticket Tear-Line) -->
            <div data-reveal class="mt-12 sm:mt-16">
                <div class="tpl-ticket p-5 sm:p-7 md:p-8 transition-colors duration-200 hover:border-primary/40">
                    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-5 sm:gap-6 lg:gap-8">
                        
                        <!-- Kiri: Icon Dokumen / Konsultasi -->
                        <div class="shrink-0 flex items-center">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-border bg-white text-primary transition-colors duration-200 sm:h-14 sm:w-14">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 9h5.25m-5.25 3h3m-6.75-15h6.75l4.5 4.5v12.75a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V5.25A2.25 2.25 0 016 3z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Tengah/Kiri: Teks (Judul di atas, Deskripsi tepat di bawahnya) -->
                        <div class="flex-1 space-y-1 text-left">
                            <h3 class="font-display text-lg font-semibold text-text-main">
                                Butuh panduan pengurusan paspor & dokumen?
                            </h3>
                            <p class="text-xs sm:text-sm text-text-body leading-relaxed max-w-2xl">
                                Konsultan resmi Zeintour siap mendampingi verifikasi berkas, pembuatan paspor baru, hingga suntik meningitis agar ibadah Anda tenang dan lancar.
                            </p>
                        </div>

                        <!-- Kanan: Tombol Konsultasi Dokumen dengan Tear-Line -->
                        <div class="tpl-tear shrink-0 w-full sm:w-auto flex items-center">
                            <a href="https://wa.me/{{ $company['whatsapp'] ?? '6281222222562' }}?text=Assalamu%27alaikum,%20mohon%20panduan%20dokumen%20pendaftaran%20Umrah" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="btn btn-primary w-full sm:w-auto">
                                Konsultasi dokumen
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- ═══════════════════════════════════════════════════════════════
         CONTINUOUS FIXED BACKGROUND GROUP:
         6. SKEMA PERJALANAN + 7. LAYANAN SAUDI + 8. PERSYARATAN & HAK
         Single continuous background & overlay — 100% seamless, zero lines
         ═══════════════════════════════════════════════════════════════ -->
    <div class="relative fixed-bg-section overflow-clip" style="background-image: url('{{ asset('images/hero-1920.webp') }}');">
        <!-- Universal Parallax Background Layer (Always visible, hardware-accelerated, no-repeat) -->
        <div class="parallax-bg-layer" aria-hidden="true">
            <div class="parallax-bg-img" style="background-image: url('{{ asset('images/hero-1920.webp') }}');"></div>
        </div>

        <!-- Single Unified Dark Overlay across all 3 sections -->
        <div class="absolute inset-0 bg-dark/40 pointer-events-none z-1" aria-hidden="true"></div>

        <!-- ════════════════════════════════════════
             6. SKEMA PERJALANAN (Udara & Darat)
             ════════════════════════════════════════ -->
        <section id="skema-perjalanan" class="section relative z-10 scroll-mt-24">
            <div class="container-page">

            <div data-reveal class="journey-head">
                <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                <div class="journey-icon">
                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                </div>
                <div class="journey-head-text">
                    <h2>Udara dan darat, satu standar layanan</h2>
                    <p>Standar layanan transportasi lengkap mulai dari bandara keberangkatan dan kedatangan hingga armada di Tanah Suci.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                <!-- TRANSPORTASI UDARA -->
                <article data-reveal class="journey-card">
                    <div class="journey-card-head">
                        <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                        <div class="journey-icon">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                        </div>
                        <div>
                            <span class="journey-kicker">Transportasi</span>
                            <h3 class="font-display text-lg font-semibold text-text-main">Transportasi udara</h3>
                        </div>
                    </div>

                    <div class="journey-body">
                        <div class="journey-sub">
                            <h4>Di Bandara Keberangkatan dan Kedatangan</h4>
                        </div>

                        <ul class="journey-list">
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Jamaah didampingi oleh tour leader dari Indonesia.</span>
                            </li>
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Jamaah dijemput oleh petugas handling di bandara Jeddah atau Madinah.</span>
                            </li>
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Bagasi diangkut oleh porter yang telah disiapkan oleh petugas handling.</span>
                            </li>
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Jamaah diberikan makanan berupa catering/snack.</span>
                            </li>
                        </ul>
                    </div>
                </article>

                <!-- TRANSPORTASI DARAT -->
                <article data-reveal class="journey-card">
                    <div class="journey-card-head">
                        <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                        <div class="journey-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                        </div>
                        <div>
                            <span class="journey-kicker">Transportasi</span>
                            <h3 class="font-display text-lg font-semibold text-text-main">Transportasi darat</h3>
                        </div>
                    </div>

                    <div class="journey-body">
                        <div class="journey-sub">
                            <h4>Bus Syariah Kinglong &amp; Mercedes Benz (49 Seat)</h4>
                        </div>

                        <ul class="journey-list">
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Disediakan Bus Syariah jenis <strong>Kinglong &amp; Mercedes Benz</strong> dengan kapasitas <strong>49 seat</strong>, full AC dan memiliki toilet di dalamnya untuk mengantar jamaah ke hotel, tempat ibadah dan tempat-tempat ziarah.</span>
                            </li>
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Disediakan snack pada setiap perjalanan.</span>
                            </li>
                            <li class="journey-item">
                                <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                <span class="journey-item-text">Didampingi Muthawif / Guide yang berpengalaman.</span>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         7. SECTION 3 — PELAYANAN DI ARAB SAUDI
         ════════════════════════════════════════ -->
    <section id="layanan-saudi" class="section relative z-10 scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="journey-head">
                <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                <div class="journey-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                </div>
                <div class="journey-head-text">
                    <h2>Hotel, bimbingan, dan ziarah</h2>
                    <p>Standar pelayanan hotel, bimbingan ibadah &amp; ziarah, serta destinasi tempat ziarah bersejarah yang dikunjungi di Madinah, Makkah, dan Jeddah.</p>
                </div>
            </div>

            <!-- Baris 1: Pelayanan di Hotel & Ibadah dan Ziarah (2 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-10">

                <!-- PELAYANAN DI HOTEL -->
                <article data-reveal class="journey-card">
                    <div class="journey-card-head">
                        <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                        <div class="journey-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        </div>
                        <div>
                            <span class="journey-kicker">Akomodasi</span>
                            <h3 class="font-display text-lg font-semibold text-text-main">Pelayanan di hotel</h3>
                        </div>
                    </div>

                    <div class="journey-body">
                        <div class="journey-sub">
                            <h4>Kenyamanan &amp; Fasilitas Akomodasi</h4>
                        </div>

                        <ul class="journey-list">
                            @foreach($saudiServices['hotel']['points'] as $pt)
                                <li class="journey-item">
                                    <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                    <span class="journey-item-text">{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>

                <!-- IBADAH DAN ZIARAH -->
                <article data-reveal class="journey-card">
                    <div class="journey-card-head">
                        <img class="journey-watermark" src="{{ asset('images/logo-zein-white.webp') }}" alt="" aria-hidden="true" loading="lazy">
                        <div class="journey-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                        </div>
                        <div>
                            <span class="journey-kicker">Bimbingan</span>
                            <h3 class="font-display text-lg font-semibold text-text-main">Ibadah dan ziarah</h3>
                        </div>
                    </div>

                    <div class="journey-body">
                        <div class="journey-sub">
                            <h4>Bimbingan &amp; Pendampingan Ibadah</h4>
                        </div>

                        <ul class="journey-list">
                            @foreach($saudiServices['ibadah_ziarah']['points'] as $pt)
                                <li class="journey-item">
                                    <span class="journey-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                    <span class="journey-item-text">{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>

            </div>

            <!-- Baris 2: TEMPAT-TEMPAT ZIARAH YANG DIKUNJUNGI -->
            <div data-reveal class="bg-white rounded-2xl p-6 sm:p-8 lg:p-10 border border-border shadow-lg">

                {{-- HEADER SECTION --}}
                <div class="flex items-start sm:items-center gap-3.5 sm:gap-4 mb-7 sm:mb-9 pb-5 sm:pb-6 border-b border-border">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-paper border border-border text-primary flex items-center justify-center shrink-0 shadow-2xs">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display text-xl font-semibold text-text-main">Tempat ziarah yang dikunjungi</h3>
                        <p class="text-xs sm:text-sm text-text-body mt-0.5 leading-relaxed">
                            Destinasi napak tilas sejarah Islam selama berada di Tanah Suci
                        </p>
                    </div>
                </div>

                {{-- CARD MADINAH, MAKKAH, JEDDAH (Template DNA: Expanding Vertical Panels) --}}
                <div class="tpl-panels">

                    {{-- 1. Madinah --}}
                    <div class="tpl-panel group flex h-full flex-col rounded-2xl border border-border bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Madinah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                6 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Madinah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="font-medium text-ink leading-relaxed">{{ $loc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- 2. Makkah --}}
                    <div class="tpl-panel group flex h-full flex-col rounded-2xl border border-border bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Makkah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                11 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Makkah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="font-medium text-ink leading-relaxed">{{ $loc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- 3. Jeddah --}}
                    <div class="tpl-panel group flex h-full flex-col rounded-2xl border border-border bg-white p-6 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Jeddah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                4 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Jeddah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="font-medium text-ink leading-relaxed">{{ $loc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         8. SECTION 4 — PERSYARATAN & HAK JAMAAH
         ════════════════════════════════════════ -->
    <section id="hak-jamaah" class="section relative z-10">
        <div class="container-page">

            <!-- Staircase 3-Langkah Ringkas (Template DNA: Kos Randu Bandung) -->
            <div data-reveal class="tpl-stairs mb-12 pt-4">
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">01</span>
                    <span class="inline-flex items-center rounded-md bg-sage px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-primary">Langkah 1</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Pilih Paket &amp; Jadwal</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Tentukan program Umrah atau Haji Khusus sesuai kebutuhan dan tanggal keberangkatan.</p>
                </article>
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">02</span>
                    <span class="inline-flex items-center rounded-md bg-sage px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-primary">Langkah 2</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Lengkapi Dokumen &amp; DP</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Unggah paspor, KTP, KK, dan konfirmasi uang muka dengan pendampingan konsultan.</p>
                </article>
                <article class="tpl-stair-card tpl-hatch">
                    <span class="tpl-stair-num" aria-hidden="true">03</span>
                    <span class="inline-flex items-center rounded-md bg-primary px-2 py-0.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white">Langkah 3</span>
                    <h3 class="mt-3 font-display text-lg font-semibold text-text-main">Manasik &amp; Berangkat</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-text-body relative z-10">Ikuti manasik terpadu bersama pembimbing, lalu berangkat menuju Tanah Suci dengan tenang.</p>
                </article>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                
                <!-- Kiri: Info Sticky (Diam saat scroll pada desktop) -->
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28 space-y-4">
                        <div data-reveal class="space-y-4">
                            <h2 class="display-2 text-white">Persyaratan dan hak jamaah</h2>
                            <p class="text-sm text-white/70 leading-relaxed">
                                Transparansi penuh: mulai syarat administrasi, kebijakan pembatalan, hak sebelum berangkat, selama di Saudi, hingga kepulangan.
                            </p>
                            <p class="border-t border-white/15 pt-4 text-xs text-white/55">
                                <span class="font-semibold text-white/85">{{ count($pilgrimRights) }} topik</span> wajib diketahui sebelum pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Accordion (6 Kategori) -->
                <div class="lg:col-span-8 space-y-3.5" x-data="{ activeIndex: 0 }">
                    @foreach($pilgrimRights as $index => $item)
                        <x-accordion :title="$item['title']" :index="$index">
                            {!! $item['content'] !!}
                        </x-accordion>
                    @endforeach
                </div>

            </div>

        </div>
    </section>
    </div>


    <!-- Testimoni jamaah: video + kutipan pilihan, satu kartu besar di kanan -->
    <section id="testimoni-jamaah" class="section pb-0 bg-white">
        <style>
            /* Testimoni jamaah */
            .zt-ref-container {
                --zt-card-bg: #FFFFFF;
                --zt-card-border: #E2E6DB;
                --zt-text-dark: #0D2B20;
                --zt-text-muted: #62706A;
                --zt-serif-font: "Bricolage Grotesque", "Instrument Sans", sans-serif;
                --zt-sans-font: "Instrument Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                --zt-ease: cubic-bezier(0.2, 0.8, 0.2, 1);

                max-width: 68rem;
                width: 100%;
                margin-inline: auto;
                padding-inline: 1rem;
                box-sizing: border-box;
            }

            @media (min-width: 640px) {
                .zt-ref-container { padding-inline: 1.5rem; }
            }

            @media (min-width: 1024px) {
                .zt-ref-container { padding-inline: 2rem; }
            }

            .zt-ref-container * {
                box-sizing: border-box;
            }

            /* Heading: Serif 32px, margin-bottom ~55px */
            .zt-ref-heading {
                text-align: center;
                margin-bottom: 3rem;
            }
            .zt-ref-heading h2 {
                margin: 0;
                font-family: var(--zt-serif-font) !important;
                font-size: clamp(1.75rem, 2.9vw, 2.75rem);
                font-weight: 600 !important;
                letter-spacing: -0.026em;
                color: var(--zt-text-dark);
                line-height: 1.15;
                letter-spacing: -0.02em;
                text-align: center;
            }

            /* Grid Layout: Exactly 307px | 24px | 638px */
            .zt-ref-grid {
                display: grid;
                grid-template-columns: minmax(0, 0.34fr) minmax(0, 1fr);
                gap: 1.5rem;
                align-items: start;
            }

            /* Left Column: Width ≈ 307px */
            .zt-ref-left {
                width: 100%;
                display: flex;
                flex-direction: column;
                gap: 18px;
            }

            /* Video Card: 307px × 173px (16:9) */
            .zt-ref-video-card {
                position: relative;
                width: 100%;
                aspect-ratio: 16 / 9;
                aspect-ratio: 16 / 9;
                border-radius: var(--radius-xl);
                overflow: hidden;
                background: #08241A;
                cursor: pointer;
                box-shadow: 0 1px 3px rgba(8, 36, 26, 0.07);
            }

            .zt-ref-video-thumb {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 400ms var(--zt-ease);
            }

            .zt-ref-video-card:hover .zt-ref-video-thumb {
                transform: scale(1.025);
            }

            /* Dark pill play button */
            .zt-ref-play-btn {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 50px;
                height: 34px;
                border-radius: 9px;
                background: rgba(8, 36, 26, 0.88);
                backdrop-filter: blur(4px);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 200ms var(--zt-ease), background 200ms ease;
                pointer-events: none;
                z-index: 2;
                box-shadow: 0 4px 10px rgba(8, 36, 26, 0.28);
            }

            .zt-ref-video-card:hover .zt-ref-play-btn {
                background: rgba(8, 36, 26, 0.96);
                transform: translate(-50%, -50%) scale(1.06);
            }

            .zt-ref-play-btn svg {
                width: 15px;
                height: 15px;
                fill: #ffffff;
                margin-left: 2px;
            }

            .zt-ref-video-card iframe {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                border: none;
                z-index: 5;
            }

            /* Left Quote Card: Width ≈ 307px, Min-Height ≈ 290px */
            .zt-ref-quote-card {
                width: 100%;
                min-height: 290px;
                background: var(--zt-card-bg);
                border: 1px solid var(--zt-card-border);
                border-radius: var(--radius-2xl);
                padding: 26px 24px 22px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-shadow: 0 1px 3px rgba(8, 36, 26, 0.05);
            }

            .zt-ref-quote-text {
                margin: 0;
                font-family: var(--zt-serif-font) !important;
                font-size: 16px;
                font-weight: 400 !important;
                font-style: normal !important;
                color: var(--zt-text-dark);
                line-height: 1.45;
                letter-spacing: normal;
                -webkit-font-smoothing: antialiased;
            }

            .zt-ref-quote-mark {
                font-family: var(--zt-serif-font) !important;
                font-size: 19px;
                font-weight: 400 !important;
                font-style: normal !important;
                color: var(--zt-text-dark);
                line-height: 1;
                display: inline;
            }

            .zt-ref-yt-info {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-top: 20px;
                text-decoration: none;
            }

            .zt-ref-yt-icon {
                width: 30px;
                height: 30px;
                flex-shrink: 0;
            }

            .zt-ref-yt-name {
                font-family: var(--zt-sans-font);
                font-size: 13.5px;
                font-weight: 700;
                color: var(--zt-text-dark);
                line-height: 1.25;
            }

            .zt-ref-yt-handle {
                font-family: var(--zt-sans-font);
                font-size: 11.5px;
                color: var(--zt-text-muted);
                margin-top: 1px;
            }

            /* Right Column: Width ≈ 638px, Min-Height ≈ 481px */
            .zt-ref-main-card {
                width: 100%;
                max-width: 100%;
                min-height: 481px;
                background: var(--zt-card-bg);
                border: 1px solid var(--zt-card-border);
                border-radius: var(--radius-3xl);
                padding: 40px 44px 36px;
                position: relative;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                box-shadow: 0 1px 3px rgba(8, 36, 26, 0.05);
            }

            /* Slides Viewport */
            .zt-ref-viewport {
                position: relative;
                width: 100%;
                overflow: hidden;
                flex: 1;
                display: flex;
                flex-direction: column;
            }

            /* Slide item */
            .zt-ref-slide {
                display: none;
                width: 100%;
                flex-direction: column;
                justify-content: space-between;
                min-height: 400px;
            }

            .zt-ref-slide.is-active {
                display: flex;
                position: relative;
                transform: translateX(0);
                opacity: 1;
            }

            .zt-ref-slide.is-transitioning {
                display: flex;
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                transition: transform 420ms var(--zt-ease), opacity 420ms ease;
                will-change: transform, opacity;
            }

            /* Header: Logo + Title + Date */
            .zt-ref-slide-header {
                display: flex;
                align-items: center;
                gap: 14px;
                margin-bottom: 24px;
            }

            .zt-ref-logo-wrap {
                width: 38px;
                height: 38px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .zt-ref-logo-wrap img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
            }

            .zt-ref-source-title {
                font-family: var(--zt-sans-font);
                font-size: 15px;
                font-weight: 700;
                color: var(--zt-text-dark);
                line-height: 1.25;
            }

            .zt-ref-source-date {
                font-family: var(--zt-sans-font);
                font-size: 13px;
                color: var(--zt-text-muted);
                margin-top: 2px;
            }

            /* Middle: Quote Body */
            .zt-ref-quote-body {
                margin: 0 0 28px 0;
                flex: 1;
            }

            .zt-ref-quote-content {
                font-family: var(--zt-serif-font) !important;
                font-size: 17px;
                font-weight: 400 !important;
                font-style: normal !important;
                color: var(--zt-text-dark);
                line-height: 1.44;
                letter-spacing: normal;
                margin: 0;
                -webkit-font-smoothing: antialiased;
            }

            .zt-ref-quote-mark-large {
                font-family: var(--zt-serif-font) !important;
                font-size: 24px;
                font-weight: 400 !important;
                font-style: normal !important;
                color: var(--zt-text-dark);
                line-height: 0.8;
                vertical-align: -0.08em;
                margin-right: 2px;
            }

            /* Absolute guarantee: No bolding on quote texts */
            .zt-ref-quote-text,
            .zt-ref-quote-text *,
            .zt-ref-quote-content,
            .zt-ref-quote-content * {
                font-weight: 400 !important;
                font-style: normal !important;
            }

            /* Footer: Author Info */
            .zt-ref-slide-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-right: 105px; /* Space for pinned navigation arrows */
            }

            .zt-ref-author-box {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .zt-ref-author-avatar {
                width: 44px;
                height: 44px;
                border-radius: 50%;
                object-fit: cover;
                background: #E2E6DB;
                flex-shrink: 0;
                box-shadow: 0 1px 3px rgba(8, 36, 26, 0.14);
            }

            .zt-ref-author-name {
                font-family: var(--zt-sans-font);
                font-size: 14.5px;
                font-weight: 600;
                color: var(--zt-text-dark);
                line-height: 1.3;
            }

            .zt-ref-author-sub {
                font-family: var(--zt-sans-font);
                font-size: 13px;
                color: var(--zt-text-muted);
                margin-top: 2px;
            }

            /* Pinned Circular Arrow Buttons */
            .zt-ref-nav-arrows {
                position: absolute;
                bottom: 36px;
                right: 40px;
                display: flex;
                align-items: center;
                gap: 10px;
                z-index: 10;
            }

            .zt-ref-arrow-btn {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #FFFFFF;
                border: 1px solid #E2E6DB;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                outline: none;
                transition: background 200ms ease, border-color 200ms ease, box-shadow 200ms ease, transform 150ms ease;
                box-shadow: 0 1px 4px rgba(8, 36, 26, 0.07);
                -webkit-tap-highlight-color: transparent;
            }

            .zt-ref-arrow-btn:hover {
                background: #FBFAF6;
                border-color: #CDD6C6;
                box-shadow: 0 2px 8px rgba(8, 36, 26, 0.14);
            }

            .zt-ref-arrow-btn:active {
                transform: scale(0.94);
            }

            .zt-ref-arrow-btn svg {
                width: 16px;
                height: 16px;
                stroke: #122B21;
                stroke-width: 2.2;
                fill: none;
            }

            /* Responsive */
            @media (max-width: 1024px) {
                .zt-ref-container {
                    max-width: 100%;
                    width: calc(100% - 32px);
                }
                .zt-ref-grid {
                    grid-template-columns: minmax(0, 0.38fr) minmax(0, 1fr);
                    gap: 20px;
                }
                .zt-ref-left {
                    width: 100%;
                }
                .zt-ref-video-card {
                    width: 100%;
                    height: auto;
                    aspect-ratio: 16 / 9;
                }
                .zt-ref-quote-card {
                    width: 100%;
                }
                .zt-ref-main-card {
                    padding: 32px 32px 30px;
                }
            }

            @media (max-width: 860px) {
                .zt-ref-heading {
                    margin-bottom: 36px;
                }
                .zt-ref-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }
                .zt-ref-left {
                    width: 100%;
                    max-width: 480px;
                    margin: 0 auto;
                }
                .zt-ref-video-card {
                    width: 100%;
                    height: auto;
                    aspect-ratio: 16 / 9;
                }
                .zt-ref-quote-card {
                    width: 100%;
                    min-height: auto;
                }
                .zt-ref-main-card {
                    width: 100%;
                    max-width: 100%;
                    min-height: auto;
                    padding: 28px 24px 28px;
                }
                .zt-ref-slide {
                    min-height: auto;
                }
                .zt-ref-slide-footer {
                    padding-right: 90px;
                }
            }

            @media (max-width: 640px) {
                .zt-ref-slide-footer {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 16px;
                    padding-right: 0;
                    margin-bottom: 44px; /* Space for arrow buttons */
                }
                .zt-ref-nav-arrows {
                    bottom: 20px;
                    right: 20px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .zt-ref-slide.is-transitioning {
                    transition-duration: 0.001ms !important;
                }
            }

        </style>

        <div class="zt-ref-container">

            <!-- Judul -->
            <div class="zt-ref-heading" data-reveal>
                <p class="eyebrow" style="margin: 0 0 0.75rem;">Testimoni Jamaah</p>
                <h2>Pengalaman nyata dari jamaah kami</h2>
            </div>

            @php
                // Video & Social parameters
                $videoThumb = 'https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?auto=format&fm=webp&fit=crop&w=800&q=80';
                $videoEmbed = ($company['youtube_embed_url'] ?? 'https://www.youtube.com/embed/QrYcpXEC0RU');
                $ytChannel  = ($company['social_media']['youtube'] ?? 'https://www.youtube.com/@ZEINTV7');

                // 4 Testimonial Items for PT Zein matching screenshot format
                $testimoniItems = [
                    [
                        'source_title' => 'Jamaah PT Zein',
                        'source_date'  => 'Umrah 22 Agustus 2024',
                        'quote'        => 'MasyaAllah, PT Zein sangat bagus dalam mengatur seluruh kegiatan dan proses Ibadah dari awal mendaftar, pelaksanaan ibadah sampai selesai proses ibadah. Semua sangat smooth sehingga kami jamaah benar-benar merasa nyaman, harga dengan fasilitas yang kami dapat sesuai. Satu hal yang ingin kami sampaikan "ibadah bersama PT Zein, sudah pasti BIKIN NAGIH", dan jika ada yang menanyakan bagaimana PT Zein, LUAR BIASAAAAA ...',
                        'name'         => 'AKBP Tri Suryanti Suratno, S.I.K., M.Si.',
                        'sub'          => 'Polda Sulsel',
                        'avatar'       => asset('images/testimonials/jamaah-01.svg'),
                    ],
                    [
                        'source_title' => 'Jamaah PT Zein',
                        'source_date'  => 'Umrah 14 Februari 2025',
                        'quote'        => 'Pelayanan yang diberikan sangat baik dan membuat perjalanan ibadah terasa lebih nyaman. Para pembimbing juga sangat perhatian kepada jamaah. Penanganan lansia sangat sabar dan penuh kehangatan, hotel bintang 5 dekat pelataran masjid mempermudah ibadah rawatib setiap waktu.',
                        'name'         => 'Ibu Siti Aminah',
                        'sub'          => 'Jamaah Umrah 2025 · Cimahi',
                        'avatar'       => asset('images/testimonials/jamaah-02.svg'),
                    ],
                    [
                        'source_title' => 'Jamaah PT Zein',
                        'source_date'  => 'Umrah 18 Oktober 2024',
                        'quote'        => 'Pengalaman Umrah bersama PT Zein International Travel sangat berkesan. Informasi yang diberikan jelas dan pendampingan selama di Tanah Suci sangat membantu. Manasik terarah sesuai tuntunan sunnah, penerbangan langsung tanpa transit sangat meringankan jamaah.',
                        'name'         => 'Bapak Dedi Supriatna',
                        'sub'          => 'Jamaah Umrah 2024 · Bandung Barat',
                        'avatar'       => asset('images/testimonials/jamaah-03.svg'),
                    ],
                    [
                        'source_title' => 'Jamaah PT Zein',
                        'source_date'  => 'Umrah 28 Desember 2024',
                        'quote'        => 'Alhamdulillah mendapatkan pengalaman ibadah yang sangat berkesan. Timnya ramah, responsif, dan selalu membantu kebutuhan jamaah. Tata kelola ziarah di Makkah dan Madinah terjadwal tertib dan teratur. Kami sekeluarga merasa sangat puas dan bersyukur.',
                        'name'         => 'Ibu Nurhayati',
                        'sub'          => 'Jamaah Umrah 2024 · Jakarta',
                        'avatar'       => asset('images/testimonials/jamaah-04.svg'),
                    ],
                ];
            @endphp

            <!-- Dua kolom: media + kartu kutipan -->
            <div class="zt-ref-grid" data-reveal>

                <!-- Kolom media -->
                <div class="zt-ref-left">

                    <!-- Video Thumbnail Card -->
                    <div class="zt-ref-video-card" id="ztRefVideoCard" role="button" aria-label="Putar video testimoni jamaah" tabindex="0">
                        <img
                            src="{{ $videoThumb }}"
                            alt="Dokumentasi Jamaah PT Zein International Travel"
                            width="307"
                            height="173"
                            loading="lazy"
                            decoding="async"
                            class="zt-ref-video-thumb"
                            id="ztRefVideoThumb"
                        >
                        <!-- Dark pill play button matching screenshot -->
                        <div class="zt-ref-play-btn" id="ztRefPlayBtn" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><polygon points="7,4 20,12 7,20"/></svg>
                        </div>
                    </div>

                    <!-- Kutipan singkat -->
                    <div class="zt-ref-quote-card">
                        <p class="zt-ref-quote-text">
                            <span class="zt-ref-quote-mark">“</span> Rasa syukur dan haru melebur menjadi satu menjalani ibadah umrah. Nikmat tiada terukur Allah ﷻ izinkan untuk bisa bertamu ke Tanah Suci. <span class="zt-ref-quote-mark">“</span>
                        </p>

                        <!-- YouTube Attribution -->
                        <a href="{{ $ytChannel }}" target="_blank" rel="noopener noreferrer" class="zt-ref-yt-info group">
                            <!-- YouTube Red Icon -->
                            <svg class="zt-ref-yt-icon" viewBox="0 0 32 32" fill="none">
                                <rect width="32" height="32" rx="7" fill="#FF0000"/>
                                <path d="M22.5 16L12.5 21.5V10.5L22.5 16Z" fill="#FFFFFF"/>
                            </svg>
                            <div>
                                <div class="zt-ref-yt-name group-hover:text-primary transition-colors">ZEIN TV</div>
                                <div class="zt-ref-yt-handle">@ZEINTV7</div>
                            </div>
                        </a>
                    </div>

                </div>

                <!-- Kolom kutipan -->
                <div class="zt-ref-main-card">

                    <!-- Slides Viewport -->
                    <div class="zt-ref-viewport" id="ztRefViewport" aria-live="polite">
                        @foreach($testimoniItems as $index => $item)
                        <div class="zt-ref-slide{{ $index === 0 ? ' is-active' : '' }}" data-slide="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                            
                            <!-- Header: Logo + Identitas Sumber -->
                            <div class="zt-ref-slide-header">
                                <div class="zt-ref-logo-wrap">
                                    <img
                                        src="{{ asset('images/logo-zein.webp') }}"
                                        alt="Logo PT Zein"
                                        width="38"
                                        height="38"
                                        loading="lazy"
                                    >
                                </div>
                                <div>
                                    <div class="zt-ref-source-title">{{ $item['source_title'] }}</div>
                                    <div class="zt-ref-source-date">{{ $item['source_date'] }}</div>
                                </div>
                            </div>

                            <!-- Middle: Testimonial Quote -->
                            <div class="zt-ref-quote-body">
                                <p class="zt-ref-quote-content">
                                    <span class="zt-ref-quote-mark-large">“</span>{{ $item['quote'] }}<span class="zt-ref-quote-mark-large">“</span>
                                </p>
                            </div>

                            <!-- Footer: Profile Jamaah -->
                            <div class="zt-ref-slide-footer">
                                <div class="zt-ref-author-box">
                                    <img
                                        src="{{ $item['avatar'] }}"
                                        alt="{{ $item['name'] }}"
                                        class="zt-ref-author-avatar"
                                        width="44"
                                        height="44"
                                        loading="lazy"
                                    >
                                    <div>
                                        <div class="zt-ref-author-name">{{ $item['name'] }}</div>
                                        <div class="zt-ref-author-sub">{{ $item['sub'] }}</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div>

                    <!-- Navigasi -->
                    <div class="zt-ref-nav-arrows">
                        <button class="zt-ref-arrow-btn" type="button" id="ztRefPrev" aria-label="Testimoni sebelumnya">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </button>
                        <button class="zt-ref-arrow-btn" type="button" id="ztRefNext" aria-label="Testimoni selanjutnya">
                            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    </div>

                </div>

            </div>

        </div>

        <!-- Unified Slide Transition Script -->
        <script>
        (() => {
            const viewport = document.getElementById("ztRefViewport");
            const slides = [...viewport.querySelectorAll(".zt-ref-slide")];
            const prevBtn = document.getElementById("ztRefPrev");
            const nextBtn = document.getElementById("ztRefNext");
            const total = slides.length;
            let currentIndex = 0;
            let isAnimating = false;

            /**
             * Transitions slides with unified translateX & subtle opacity.
             * Direction 'next' (right arrow clicked):
             * Current slide moves to the LEFT (translateX -100%)
             * Incoming slide enters from the RIGHT (translateX 100% -> 0)
             *
             * Direction 'prev' (left arrow clicked):
             * Current slide moves to the RIGHT (translateX 100%)
             * Incoming slide enters from the LEFT (translateX -100% -> 0)
             */
            function slideTo(targetIndex, direction) {
                if (isAnimating || targetIndex === currentIndex) return;
                isAnimating = true;

                const currentSlide = slides[currentIndex];
                const targetSlide = slides[targetIndex];

                // Calculate exit & entry positions
                const currentExitX = direction === 'next' ? '-100%' : '100%';
                const targetEnterX = direction === 'next' ? '100%' : '-100%';

                // Maintain viewport height during slide
                const currentHeight = currentSlide.offsetHeight;
                viewport.style.minHeight = currentHeight + 'px';

                // Setup target slide for entry
                targetSlide.style.display = 'flex';
                targetSlide.style.position = 'absolute';
                targetSlide.style.top = '0';
                targetSlide.style.left = '0';
                targetSlide.style.width = '100%';
                targetSlide.style.transform = `translateX(${targetEnterX})`;
                targetSlide.style.opacity = '0.35';
                targetSlide.style.transition = 'none';

                // Setup current slide
                currentSlide.style.position = 'relative';
                currentSlide.style.width = '100%';
                currentSlide.style.transition = 'none';

                // Force layout reflow
                void targetSlide.offsetWidth;

                // Animate both simultaneously
                const transitionStyle = 'transform 420ms cubic-bezier(0.2, 0.8, 0.2, 1), opacity 420ms ease';
                currentSlide.style.transition = transitionStyle;
                targetSlide.style.transition = transitionStyle;

                currentSlide.style.transform = `translateX(${currentExitX})`;
                currentSlide.style.opacity = '0.25';

                targetSlide.style.transform = 'translateX(0)';
                targetSlide.style.opacity = '1';

                // Complete transition
                const onComplete = () => {
                    // Reset current slide
                    currentSlide.classList.remove('is-active');
                    currentSlide.setAttribute('aria-hidden', 'true');
                    currentSlide.style.display = 'none';
                    currentSlide.style.position = '';
                    currentSlide.style.transform = '';
                    currentSlide.style.opacity = '';
                    currentSlide.style.transition = '';

                    // Settle target slide
                    targetSlide.classList.add('is-active');
                    targetSlide.setAttribute('aria-hidden', 'false');
                    targetSlide.style.position = 'relative';
                    targetSlide.style.transform = '';
                    targetSlide.style.opacity = '';
                    targetSlide.style.transition = '';

                    viewport.style.minHeight = '';
                    currentIndex = targetIndex;
                    isAnimating = false;
                };

                setTimeout(onComplete, 430);
            }

            nextBtn.addEventListener('click', () => {
                const nextIdx = (currentIndex + 1) % total;
                slideTo(nextIdx, 'next');
            });

            prevBtn.addEventListener('click', () => {
                const prevIdx = (currentIndex - 1 + total) % total;
                slideTo(prevIdx, 'prev');
            });

            // Video Playback handling
            const videoCard = document.getElementById("ztRefVideoCard");
            const videoThumb = document.getElementById("ztRefVideoThumb");
            const playBtn = document.getElementById("ztRefPlayBtn");
            let isVideoActive = false;

            function playVideo() {
                if (isVideoActive) return;
                isVideoActive = true;
                const embedUrl = @json($videoEmbed) + "?autoplay=1&rel=0";
                const iframe = document.createElement("iframe");
                iframe.src = embedUrl;
                iframe.allow = "autoplay; encrypted-media; fullscreen";
                iframe.allowFullscreen = true;
                iframe.title = "Video testimoni jamaah PT Zein";
                videoThumb.style.opacity = "0";
                playBtn.style.opacity = "0";
                setTimeout(() => {
                    videoCard.appendChild(iframe);
                    videoThumb.style.display = "none";
                    playBtn.style.display = "none";
                }, 250);
            }

            videoCard.addEventListener("click", playVideo);
            videoCard.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    playVideo();
                }
            });
        })();
        </script>
    </section>


    <!-- ════════════════════════════════════════
         9. SECTION 5 — DOKUMENTASI PERJALANAN (Galeri)
         ════════════════════════════════════════ -->
    @php
        $desktopGalleryLimit = 6;
        $totalGalleries = count($galleries);
        $landingGalleries = array_slice($galleries, 0, $desktopGalleryLimit);
        $homeBentoItems = collect($landingGalleries)->map(function ($item) {
            $isModel = $item instanceof \App\Models\Gallery;
            $type = $isModel ? $item->type : ($item['type'] ?? 'photo');
            $title = $isModel ? $item->title : ($item['title'] ?? 'Dokumentasi Jamaah');
            $description = $isModel ? ($item->caption ?? '') : ($item['caption'] ?? ($item['category'] ?? ''));
            $thumbnail = $isModel ? $item->thumbnail_url : ($item['thumbnail_url'] ?? ($item['thumb'] ?? ($item['url'] ?? '')));
            $source = $isModel ? ($type === 'video' ? $item->embed_url : $item->thumbnail_url) : ($item['embed_url'] ?? ($item['url'] ?? $thumbnail));
            return ['type' => $type === 'video' ? 'video' : 'image', 'title' => $title, 'description' => $description, 'thumbnail' => $thumbnail, 'source' => $source];
        })->values();
    @endphp

    <section id="galeri" class="home-bento-gallery">
        <div class="home-bento-gallery__container">
            <header class="home-bento-gallery__header">
                <h2>Galeri perjalanan jamaah</h2>
                <p>Momen khidmat dan kebersamaan jamaah PT. Zein Internasional di Makkah dan Madinah.</p>
            </header>

            <div class="home-bento-gallery__grid" id="home-bento-grid">
                @foreach($homeBentoItems as $index => $item)
                    <button type="button" class="home-bento-gallery__card" data-home-gallery-index="{{ $index }}" draggable="true" aria-label="Lihat {{ $item['title'] }}">
                        <img src="{{ $item['thumbnail'] }}" alt="{{ $item['title'] }}" loading="lazy" decoding="async">
                        @if($item['type'] === 'video') <span class="home-bento-gallery__video-badge">▶</span> @endif
                        <span class="home-bento-gallery__caption">
                            <span class="home-bento-gallery__title">{{ $item['title'] }}</span>
                            @if($item['description']) <span class="home-bento-gallery__description">{{ $item['description'] }}</span> @endif
                        </span>
                    </button>
                @endforeach
            </div>

            <div class="home-bento-gallery__modal" id="home-bento-modal" aria-hidden="true">
                <div class="home-bento-gallery__frame" role="dialog" aria-modal="true" aria-labelledby="home-bento-title">
                    <button type="button" class="home-bento-gallery__close" id="home-bento-close" aria-label="Tutup">×</button>
                    <div class="home-bento-gallery__media-wrap">
                        <div class="home-bento-gallery__media" id="home-bento-media"></div>
                        <div class="home-bento-gallery__modal-copy"><h3 id="home-bento-title"></h3><p id="home-bento-desc"></p></div>
                    </div>
                </div>
            </div>

            @if($totalGalleries > $desktopGalleryLimit)
                <div class="home-bento-gallery__more"><a href="{{ route('galeri') }}" class="btn btn-outline btn-lg">Lihat galeri lengkap <span aria-hidden="true">→</span></a></div>
            @endif
        </div>
    </section>

    @push('styles')
        <style>
            .home-bento-gallery{position:relative;padding:3.5rem 1rem 7rem;overflow:clip;color:#0f172a;background:#fff}
            .home-bento-gallery__container{width:100%;max-width:64rem;margin-inline:auto}
            .home-bento-gallery__header{max-width:42rem;margin:0 0 2rem;text-align:left}
            .home-bento-gallery__header h2{margin:0;color:#18352b;font-size:clamp(1.75rem,4vw,2.75rem);font-weight:700;line-height:1.2;letter-spacing:-.035em}
            .home-bento-gallery__header p{max-width:38rem;margin:.75rem 0 0;color:#64716b;font-size:.9rem;line-height:1.6}
            .home-bento-gallery__grid{display:grid;grid-template-columns:minmax(0,1fr);grid-auto-rows:4.2rem;grid-auto-flow:dense;gap:.75rem}
            .home-bento-gallery__card{position:relative;grid-column:span 1;grid-row:span 4;min-width:0;overflow:hidden;padding:0;border:0;border-radius:.75rem;background:#e2e8f0;box-shadow:0 1px 3px rgb(15 23 42 / .08);cursor:pointer;text-align:left;transition:transform 300ms ease,box-shadow 300ms ease}
            .home-bento-gallery__card:nth-child(6n+2),.home-bento-gallery__card:nth-child(6n+3),.home-bento-gallery__card:nth-child(6n+5){grid-row:span 3}.home-bento-gallery__card:nth-child(6n){grid-row:span 2}
            .home-bento-gallery__card:hover,.home-bento-gallery__card:focus-visible{z-index:1;transform:scale(1.015);box-shadow:0 10px 24px rgb(15 23 42 / .18)}.home-bento-gallery__card.is-dragging{opacity:.4}
            .home-bento-gallery__card:focus-visible{outline:3px solid #0ea5e9;outline-offset:3px}.home-bento-gallery__card>img{display:block;width:100%;height:100%;object-fit:cover;transition:transform 500ms ease}.home-bento-gallery__card:hover>img,.home-bento-gallery__card:focus-visible>img{transform:scale(1.05)}
            .home-bento-gallery__caption{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;padding:.8rem;background:linear-gradient(0deg,rgb(0 0 0 / .85),rgb(0 0 0 / .4) 40%,transparent);opacity:0;transform:translateY(.5rem);transition:opacity 200ms ease,transform 200ms ease;pointer-events:none}.home-bento-gallery__card:hover .home-bento-gallery__caption,.home-bento-gallery__card:focus-visible .home-bento-gallery__caption{opacity:1;transform:translateY(0)}
            .home-bento-gallery__title{overflow:hidden;color:#fff;font-size:.85rem;font-weight:600;line-height:1.25;text-overflow:ellipsis}.home-bento-gallery__description{display:-webkit-box;overflow:hidden;margin-top:.25rem;color:rgb(255 255 255 / .82);font-size:.7rem;line-height:1.35;-webkit-box-orient:vertical;-webkit-line-clamp:2}
            .home-bento-gallery__video-badge{position:absolute;top:.65rem;left:.65rem;display:grid;width:2rem;height:2rem;place-items:center;border:1px solid rgb(255 255 255 / .2);border-radius:999px;color:white;background:rgb(15 23 42 / .65);backdrop-filter:blur(8px)}
            .home-bento-gallery__modal{position:fixed;inset:0;z-index:100;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgb(0 0 0 / .4);backdrop-filter:blur(18px);opacity:0;pointer-events:none;transition:opacity 250ms ease}.home-bento-gallery__modal.is-open{opacity:1;pointer-events:auto}
            .home-bento-gallery__frame{position:relative;display:flex;width:min(100%,64rem);height:min(90svh,38.75rem);flex-direction:column;overflow:hidden;border:1px solid rgb(255 255 255 / .1);border-radius:1rem;background:rgb(3 7 18 / .92);box-shadow:0 24px 80px rgb(0 0 0 / .35);transform:scale(.98);transition:transform 250ms ease}.home-bento-gallery__modal.is-open .home-bento-gallery__frame{transform:scale(1)}
            .home-bento-gallery__close{position:absolute;top:.75rem;right:.75rem;z-index:2;display:grid;width:2.5rem;height:2.5rem;place-items:center;border:1px solid rgb(255 255 255 / .12);border-radius:999px;color:white;background:rgb(255 255 255 / .1);font-size:1.5rem;cursor:pointer}.home-bento-gallery__media-wrap{position:relative;display:flex;flex:1;align-items:center;justify-content:center;overflow:hidden;padding:1rem}
            .home-bento-gallery__media{position:relative;display:flex;width:min(100%,50rem);max-height:68svh;aspect-ratio:16/9;align-items:center;justify-content:center;overflow:hidden;border:1px solid rgb(255 255 255 / .1);border-radius:.75rem;background:rgb(0 0 0 / .5)}.home-bento-gallery__media img,.home-bento-gallery__media iframe{display:block;width:100%;height:100%;border:0;object-fit:contain}
            .home-bento-gallery__modal-copy{position:absolute;right:1rem;bottom:1rem;left:1rem;padding:2rem 1rem .75rem;color:white;background:linear-gradient(0deg,rgb(0 0 0 / .9),transparent);pointer-events:none}.home-bento-gallery__modal-copy h3{margin:0;font-size:1rem;font-weight:600}.home-bento-gallery__modal-copy p{margin:.25rem 0 0;max-width:42rem;color:rgb(255 255 255 / .8);font-size:.8rem}
            .home-bento-gallery__more{display:flex;justify-content:center;margin-top:3rem}
            @media(min-width:640px){.home-bento-gallery{padding-inline:1.5rem}.home-bento-gallery__grid{grid-template-columns:repeat(3,minmax(0,1fr))}.home-bento-gallery__card:nth-child(6n+1){grid-column:span 2;grid-row:span 4}.home-bento-gallery__card:nth-child(6n+2){grid-column:span 1;grid-row:span 3}.home-bento-gallery__card:nth-child(6n+3){grid-column:span 1;grid-row:span 3}.home-bento-gallery__card:nth-child(6n+4){grid-column:span 1;grid-row:span 4}.home-bento-gallery__card:nth-child(6n+5){grid-column:span 2;grid-row:span 3}.home-bento-gallery__card:nth-child(6n){grid-column:span 1;grid-row:span 2}}
            @media(min-width:768px){.home-bento-gallery__grid{grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:4.2rem}.home-bento-gallery__card:nth-child(6n+1){grid-column:1/span 2;grid-row:1/span 4}.home-bento-gallery__card:nth-child(6n+2){grid-column:3/span 1;grid-row:1/span 3}.home-bento-gallery__card:nth-child(6n+3){grid-column:4/span 1;grid-row:1/span 3}.home-bento-gallery__card:nth-child(6n+4){grid-column:1/span 2;grid-row:5/span 3}.home-bento-gallery__card:nth-child(6n+5){grid-column:3/span 1;grid-row:4/span 4}.home-bento-gallery__card:nth-child(6n){grid-column:4/span 1;grid-row:4/span 4}}@media(max-width:639px){.home-bento-gallery__modal{padding:0}.home-bento-gallery__frame{width:100%;height:100%;border-radius:0}}
            @media(prefers-reduced-motion:reduce){.home-bento-gallery *,.home-bento-gallery *::before,.home-bento-gallery *::after{transition-duration:.01ms!important;animation-duration:.01ms!important}}
        </style>
    @endpush

    @push('scripts')
        <script>
        (()=>{const items=@json($homeBentoItems),grid=document.getElementById('home-bento-grid'),modal=document.getElementById('home-bento-modal'),media=document.getElementById('home-bento-media'),title=document.getElementById('home-bento-title'),desc=document.getElementById('home-bento-desc');let dragged=null;
        const select=(index)=>{const item=items[index];if(!item)return;title.textContent=item.title||'';desc.textContent=item.description||'';media.replaceChildren();if(item.type==='video'){const frame=document.createElement('iframe');frame.src=item.source;frame.title=item.title||'Video galeri';frame.allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';frame.allowFullscreen=true;media.appendChild(frame)}else{const image=document.createElement('img');image.src=item.source;image.alt=item.title||'Foto galeri';media.appendChild(image)}modal.classList.add('is-open');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'};
        document.querySelectorAll('[data-home-gallery-index]').forEach(button=>button.addEventListener('click',()=>select(Number(button.dataset.homeGalleryIndex))));document.getElementById('home-bento-close').addEventListener('click',()=>{modal.classList.remove('is-open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';setTimeout(()=>{if(!modal.classList.contains('is-open'))media.replaceChildren()},260)});modal.addEventListener('click',event=>{if(event.target===modal)document.getElementById('home-bento-close').click()});document.addEventListener('keydown',event=>{if(event.key==='Escape'&&modal.classList.contains('is-open'))document.getElementById('home-bento-close').click()});
        const move=(parent,from,to)=>{const children=[...parent.children],node=children[from],target=children[to];if(node&&target&&from!==to)parent.insertBefore(node,from<to?target.nextSibling:target)};grid.addEventListener('dragstart',event=>{const card=event.target.closest('.home-bento-gallery__card');if(!card)return;dragged=Number(card.dataset.homeGalleryIndex);card.classList.add('is-dragging');event.dataTransfer.effectAllowed='move'});grid.addEventListener('dragend',event=>{event.target.closest('.home-bento-gallery__card')?.classList.remove('is-dragging');dragged=null});grid.addEventListener('dragover',event=>{if(event.target.closest('.home-bento-gallery__card'))event.preventDefault()});grid.addEventListener('drop',event=>{const target=event.target.closest('.home-bento-gallery__card');if(!target||dragged===null)return;event.preventDefault();const to=Number(target.dataset.homeGalleryIndex);if(to===dragged)return;const [item]=items.splice(dragged,1);items.splice(to,0,item);move(grid,dragged,to);[...grid.children].forEach((card,i)=>card.dataset.homeGalleryIndex=i)});
        })();
        </script>
    @endpush


    <!-- Kontak kantor -->
    <section id="kontak" class="section bg-white border-t border-border">
        <div class="container-page">

            <div data-reveal class="mb-12 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-xl">
                    <h2 class="display-2">Bicarakan rencana ibadah Anda.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-body">
                        Kunjungi kantor kami di Bandung Barat atau hubungi konsultan untuk konsultasi jadwal dan estimasi biaya.
                    </p>
                </div>
                <a href="https://wa.me/{{ $company['whatsapp'] ?? '6281222222562' }}?text=Assalamu%27alaikum%20PT.%20Zein%20Internasional,%20saya%20ingin%20konsultasi%20jadwal%20Umrah"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-primary shrink-0">
                    WhatsApp konsultan
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.03 6.17a5.77 5.77 0 0 0-4.75 8.92l-.71 2.6 2.66-.7a5.77 5.77 0 1 0 2.8-10.82Zm3.39 8.18c-.14.4-.84.77-1.17.82-.31.05-.63.07-1.02-.05-.38-.13-.86-.29-1.49-.57a8.9 8.9 0 0 1-2.37-2.12c-.56-.75-.56-1.43-.56-1.43 0-.68.35-1.01.48-1.14.13-.14.28-.17.37-.17h.26c.09 0 .2-.03.31.24.12.28.4.96.43 1.03.03.07.06.15.01.24-.04.1-.07.15-.14.23-.07.08-.14.18-.2.24-.07.06-.15.14-.06.27.08.14.36.59.77.95.53.47.97.61 1.1.68.15.07.23.06.31-.03.09-.1.35-.4.44-.54.09-.14.18-.12.31-.07.13.05.8.38.94.45.14.07.23.1.26.16.04.06.04.34-.1.74Z"/></svg>
                </a>
            </div>

            <x-contact-card :company="$company" />

        </div>
    </section>

@push('styles')
<style>
    /* Skema perjalanan & layanan Saudi */
    .journey-head { position: relative; display: flex; align-items: center; gap: 16px; overflow: hidden; margin-bottom: 2.5rem; padding: 22px 24px; border-radius: 20px; background: linear-gradient(135deg, #08241a 0%, #14523c 55%, #1d6a4e 100%); box-shadow: 0 16px 38px rgba(8, 36, 26, .18); }
    .journey-head::after { content: ''; position: absolute; top: -70px; right: -50px; width: 200px; height: 200px; border: 32px solid rgba(217, 231, 172, .07); border-radius: 50%; pointer-events: none; }
    .journey-head .journey-icon { width: 54px; height: 54px; border-radius: 16px; }
    .journey-head .journey-icon svg { width: 26px; height: 26px; }
    .journey-head-text { position: relative; z-index: 1; min-width: 0; }
    .journey-head h2 { color: #fff; font-family: var(--font-display); font-size: clamp(1.25rem, 2.4vw, 1.65rem); font-weight: 700; line-height: 1.2; letter-spacing: -.01em; }
    .journey-head p { max-width: 720px; margin: 6px 0 0; color: rgba(255, 255, 255, .76); font-size: 13px; line-height: 1.6; }
    @media (min-width: 768px) { .journey-head { gap: 18px; padding: 26px 30px; } .journey-head p { font-size: 13.5px; } }
    .journey-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid #dce3d8; border-radius: 20px; background: #fff; box-shadow: 0 16px 38px rgba(8, 36, 26, .18); transition: transform .28s ease, box-shadow .28s ease; }
    .journey-card:hover { transform: translateY(-4px); box-shadow: 0 22px 48px rgba(8, 36, 26, .24); }
    .journey-card-head { position: relative; display: flex; align-items: center; gap: 14px; overflow: hidden; padding: 22px 24px; background: linear-gradient(135deg, #08241a 0%, #14523c 55%, #1d6a4e 100%); }
    .journey-card-head::after { content: ''; position: absolute; top: -70px; right: -55px; width: 190px; height: 190px; border: 30px solid rgba(217, 231, 172, .07); border-radius: 50%; pointer-events: none; }
    .journey-watermark { position: absolute; top: 50%; right: 12px; width: 150px; max-width: 32%; height: auto; transform: translateY(-50%); opacity: .08; filter: brightness(0) invert(1); pointer-events: none; user-select: none; }
    .journey-head > .journey-watermark { right: 24px; width: 190px; max-width: 26%; opacity: .09; }
    .journey-icon { position: relative; z-index: 1; display: flex; width: 48px; height: 48px; flex-shrink: 0; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, .24); border-radius: 14px; background: rgba(255, 255, 255, .12); color: #e6f0b8; }
    .journey-icon svg { width: 24px; height: 24px; }
    .journey-card-head h3 { position: relative; z-index: 1; color: #fff; }
    .journey-kicker { position: relative; z-index: 1; display: block; margin-bottom: 1px; color: #c9dc8a; font-size: 10px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .journey-body { display: flex; flex: 1; flex-direction: column; padding: 20px 24px 22px; }
    .journey-sub { display: flex; align-items: center; gap: 10px; margin-bottom: 4px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border); }
    .journey-sub::before { content: ''; width: 4px; height: 15px; flex-shrink: 0; border-radius: 999px; background: var(--color-accent); }
    .journey-sub h4 { color: var(--color-primary); font-size: 12.5px; font-weight: 700; line-height: 1.45; }
    .journey-list { display: flex; flex-direction: column; }
    .journey-item { display: flex; align-items: flex-start; gap: 12px; border-bottom: 1px solid #eef1ea; padding: 12px 8px; transition: background .2s ease; }
    .journey-item:last-child { border-bottom: 0; }
    .journey-item:hover { background: #f7faf5; }
    .journey-check { display: inline-flex; width: 22px; height: 22px; flex: 0 0 auto; align-items: center; justify-content: center; margin-top: 1px; border-radius: 7px; background: var(--color-primary-light); color: var(--color-primary); }
    .journey-check svg { width: 13px; height: 13px; }
    .journey-item-text { color: var(--color-text-body); font-size: 13px; line-height: 1.65; }
    .journey-item-text strong { color: var(--color-ink); font-weight: 600; }
    @media (min-width: 640px) { .journey-item-text { font-size: 13.5px; } }
    .landing-packages { position: relative; max-width: 1010px; margin: 0 auto; }
    .landing-packages-heading { margin: 0 auto 24px; }
    .landing-packages-heading .eyebrow { display: inline-flex; align-items: center; padding: 5px 12px; border: 1px solid var(--color-sage-dark); border-radius: 999px; background: var(--color-sage); color: var(--color-primary); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .landing-packages-heading .display-2 { color: var(--color-ink); }
    .landing-packages-heading p:last-child { color: var(--color-text-body); }
    .landing-packages-track { display: flex; gap: 18px; overflow-x: auto; overscroll-behavior-x: contain; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; cursor: grab; padding: 2px 3px 8px; touch-action: pan-y; }
    .landing-packages-track::-webkit-scrollbar { display: none; }
    .landing-packages-track.is-dragging { cursor: grabbing; scroll-snap-type: none; scroll-behavior: auto; user-select: none; }
    .landing-package-card { display: flex; flex: 0 0 calc((100% - 36px) / 3); min-width: 0; flex-direction: column; overflow: hidden; scroll-snap-align: start; border: 1px solid var(--color-sage-dark); border-radius: 17px; background: #fff; box-shadow: 0 5px 18px rgba(8, 36, 26, .08); transition: box-shadow .2s ease, transform .2s ease; }
    .landing-package-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(8, 36, 26, .12); }
    .landing-package-image { position: relative; display: block; overflow: hidden; aspect-ratio: 1 / 1; background: #f1f3f6; }
    .landing-package-image img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
    .landing-package-card:hover .landing-package-image img { transform: scale(1.035); }
    .landing-package-image-shade { position: absolute; inset: 0; background: linear-gradient(180deg, rgba(8, 36, 26, .18) 0%, rgba(8, 36, 26, 0) 32%, rgba(8, 36, 26, 0) 54%, rgba(8, 36, 26, .62) 100%); pointer-events: none; }
    .landing-package-status { position: absolute; top: 12px; left: 12px; border-radius: 999px; background: #b42318; padding: 5px 10px; color: #fff; font-size: 10px; font-weight: 700; }
    .landing-package-image-meta { position: absolute; right: 9px; bottom: 9px; left: 9px; z-index: 2; display: flex; flex-wrap: wrap; gap: 5px; color: #fff; }
    .landing-package-image-meta span { display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, .38); border-radius: 999px; background: linear-gradient(120deg, rgba(255, 255, 255, .28) 0%, rgba(255, 255, 255, 0) 45%), rgba(86, 98, 106, .5); padding: 5px 11px; box-shadow: inset 0 1px 0 rgba(255, 255, 255, .45), inset 0 -1px 1px rgba(0, 0, 0, .12), 0 4px 12px rgba(8, 36, 26, .2); color: #fff; font-size: 11.5px; font-weight: 700; line-height: 1.2; text-shadow: 0 1px 2px rgba(0, 0, 0, .25); -webkit-backdrop-filter: blur(10px) saturate(150%); backdrop-filter: blur(10px) saturate(150%); }
    .landing-package-image-meta svg { width: 13px; height: 13px; flex-shrink: 0; color: #f4c552; filter: drop-shadow(0 1px 1px rgba(0, 0, 0, .2)); }
    .landing-package-content { display: flex; flex: 1; flex-direction: column; padding: 14px 15px 15px; }
    .landing-package-content h3 { min-height: 40px; margin: 0 0 8px; color: var(--color-primary); font-size: 14px; font-weight: 700; line-height: 1.4; }
    .landing-package-badges { display: flex; flex-wrap: wrap; gap: 6px; min-height: 26px; }
    .landing-package-badge { display: inline-flex; align-items: center; gap: 5px; max-width: 100%; border: 1px solid #dce4f2; border-radius: 999px; background: #f6f8fc; padding: 4px 8px; color: #526985; font-size: 10px; line-height: 1.2; }
    .landing-package-badge img { width: 18px; height: 14px; object-fit: contain; }
    .landing-package-badge svg { width: 13px; height: 13px; color: var(--color-primary); }
    .landing-package-star { color: var(--color-accent-ink); }
    .landing-package-hotels { display: grid; gap: 7px; margin: 12px 0 10px; }
    .landing-package-hotels p { display: flex; align-items: center; gap: 7px; overflow: hidden; margin: 0; color: var(--color-text-body); font-size: 10.5px; line-height: 1.35; text-overflow: ellipsis; white-space: nowrap; }
    .landing-package-hotels svg { width: 13px; height: 13px; flex: 0 0 auto; color: var(--color-accent-ink); }
    .landing-package-footer { display: flex; align-items: end; justify-content: space-between; gap: 8px; margin-top: auto; border-top: 1px solid var(--color-sage-dark); padding-top: 12px; }
    .landing-package-footer div { min-width: 0; }
    .landing-package-footer div > span { display: block; margin-bottom: 4px; color: var(--color-text-muted); font-size: 10px; }
    .landing-package-old-price { display: block; margin: 0 0 3px; color: var(--color-text-muted); font-size: 10px; line-height: 1.1; text-decoration: line-through; }
    .landing-package-footer strong { display: block; color: var(--color-ink); font-size: 15px; font-weight: 700; white-space: nowrap; }
    .landing-package-footer small { color: var(--color-text-muted); font-size: 10px; font-weight: 400; }
    .landing-package-footer a { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; gap: 6px; min-height: 34px; border-radius: 11px; background: var(--color-primary); padding: 0 15px; color: #fff; font-size: 11px; font-weight: 700; transition: background .2s ease; }
    .landing-package-footer a:hover { background: var(--color-primary-hover); }
    .landing-package-footer a svg { width: 14px; height: 14px; }
    .landing-carousel-controls { position: absolute; top: 50%; left: -19px; right: -19px; z-index: 30; display: flex; align-items: center; justify-content: space-between; pointer-events: none; transform: translateY(-50%); }
    .landing-carousel-controls button { position: relative; z-index: 31; display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border: 1px solid var(--color-sage-dark); border-radius: 50%; background: #fff; color: var(--color-primary); box-shadow: 0 3px 12px rgba(8, 36, 26, .13); cursor: pointer; pointer-events: auto; transition: opacity .2s ease, transform .2s ease; }
    .landing-carousel-controls button:hover { transform: scale(1.06); }
    .landing-carousel-controls button:disabled { opacity: .38; cursor: default; }
    .landing-carousel-controls button svg { width: 18px; height: 18px; }
    .landing-carousel-pagination { display: flex; min-height: 20px; align-items: center; justify-content: center; gap: 7px; margin-top: 17px; }
    .landing-carousel-pagination button { width: 8px; height: 5px; border: 0; border-radius: 999px; background: var(--color-sage-dark); padding: 0; cursor: pointer; transition: width .2s ease, background .2s ease; }
    .landing-carousel-pagination button.is-active { width: 19px; background: var(--color-accent); }
    .landing-packages-cta { display: flex; justify-content: center; margin-top: 28px; }
    .landing-packages-cta a { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 44px; border-radius: 999px; background: var(--color-primary); padding: 0 24px; color: #fff; font-size: 12px; font-weight: 700; box-shadow: 0 5px 14px rgba(20, 82, 60, .22); transition: background .2s ease, transform .2s ease; }
    .landing-packages-cta a:hover { transform: translateY(-1px); background: var(--color-primary-hover); }
    .landing-packages-cta svg { width: 16px; height: 16px; }
    .landing-packages-empty { width: 100%; padding: 45px 20px; text-align: center; color: #748198; }
    @media (max-width: 900px) { .landing-package-card { flex-basis: calc((100% - 18px) / 2); } }
    @media (max-width: 600px) {
        .landing-packages { max-width: 100%; }
        .landing-packages-heading { margin-bottom: 19px; }
        .landing-packages-heading .display-2 { font-size: clamp(28px, 8vw, 36px); }
        .landing-packages-track { gap: 13px; margin-right: -1rem; padding-right: 1rem; }
        .landing-package-card { flex-basis: min(82vw, 350px); border-radius: 15px; }
        .landing-package-image { aspect-ratio: 1 / .94; }
        .landing-package-content { padding: 12px; }
        .landing-package-content h3 { min-height: 38px; font-size: 13px; }
        .landing-package-footer strong { font-size: 14px; }
        .landing-package-footer a { min-height: 32px; padding: 0 12px; }
        .landing-carousel-controls { left: -7px; right: -7px; }
        .landing-carousel-controls button { width: 32px; height: 32px; }
        .landing-carousel-pagination { justify-content: flex-start; padding-right: 82px; margin-top: 12px; }
        .landing-packages-cta { margin-top: 23px; }
    }
    @media (prefers-reduced-motion: reduce) { .landing-packages-track { scroll-behavior: auto; } .landing-package-card, .landing-package-image img, .landing-carousel-controls button, .landing-packages-cta a { transition: none; } }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const root = document.querySelector('[data-package-carousel]');
        if (!root) return;
        const track = root.querySelector('[data-carousel-track]');
        const cards = [...root.querySelectorAll('[data-carousel-card]')];
        const prev = root.querySelector('[data-carousel-prev]');
        const next = root.querySelector('[data-carousel-next]');
        const pagination = root.querySelector('[data-carousel-pagination]');
        if (!track || cards.length < 1) return;

        let activeIndex = 0;
        let dots = [];
        const getStep = () => cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap || 0);
        const getMaxIndex = () => Math.max(0, Math.round((track.scrollWidth - track.clientWidth) / getStep()));
        const update = () => {
            const step = getStep();
            activeIndex = Math.min(getMaxIndex(), Math.max(0, Math.round(track.scrollLeft / step)));
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
            dots.forEach((dot, index) => {
                const active = index === activeIndex;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });
        };
        const buildDots = () => {
            if (!pagination) return;
            const count = getMaxIndex() + 1;
            pagination.replaceChildren();
            dots = Array.from({ length: count }, (_, index) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', `Tampilkan posisi paket ${index + 1}`);
                dot.addEventListener('click', () => track.scrollTo({ left: index * getStep(), behavior: 'smooth' }));
                pagination.append(dot);
                return dot;
            });
            update();
        };
        prev?.addEventListener('click', () => track.scrollBy({ left: -getStep(), behavior: 'smooth' }));
        next?.addEventListener('click', () => track.scrollBy({ left: getStep(), behavior: 'smooth' }));
        track.addEventListener('scroll', update, { passive: true });

        let pointerStart = null;
        let startScroll = 0;
        let dragged = false;
        track.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            pointerStart = event.clientX;
            startScroll = track.scrollLeft;
            dragged = false;
        });
        track.addEventListener('pointermove', (event) => {
            if (pointerStart === null) return;
            const distance = event.clientX - pointerStart;
            if (Math.abs(distance) > 5) {
                dragged = true;
                track.classList.add('is-dragging');
                track.scrollLeft = startScroll - distance;
            }
        });
        const stopDrag = () => {
            if (pointerStart === null) return;
            pointerStart = null;
            track.classList.remove('is-dragging');
            if (dragged) {
                const preventClick = (event) => { event.preventDefault(); event.stopPropagation(); };
                track.addEventListener('click', preventClick, { capture: true, once: true });
                window.setTimeout(() => track.removeEventListener('click', preventClick, true), 0);
            }
        };
        track.addEventListener('pointerup', stopDrag);
        track.addEventListener('pointercancel', stopDrag);
        track.addEventListener('pointerleave', stopDrag);
        track.addEventListener('dragstart', (event) => event.preventDefault());

        buildDots();
        let resizeTimer;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(buildDots, 120);
        }, { passive: true });
    })();
</script>
@endpush

</x-layouts.main>
