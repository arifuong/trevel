<x-layouts.main :title="'PT. Zein Internasional — Pengalaman Ibadah Umrah yang Khusyuk & Terpercaya'" :company="$company">
    
    <!-- ════════════════════════════════════════
         1. HERO SECTION 
         ════════════════════════════════════════ -->
    <x-hero :company="$company" />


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

                    <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-5 border-t border-border pt-6">
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Berdiri</dt>
                            <dd class="mt-1 font-display text-lg font-semibold text-text-main">2012</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Izin PPIU</dt>
                            <dd class="mt-1 font-display text-lg font-semibold text-text-main">U.255/2020</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Kantor</dt>
                            <dd class="mt-1 font-display text-lg font-semibold text-text-main">Bandung Barat</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Layanan</dt>
                            <dd class="mt-1 font-display text-lg font-semibold text-text-main">Umrah &amp; Haji</dd>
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

            <!-- Judul Section Rata Tengah -->
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <p class="eyebrow">Paket pilihan</p>
                <h2 class="display-2 mt-3">Paket umrah yang sedang dibuka.</h2>
                <p class="mt-4 text-sm leading-relaxed text-text-body">
                    Bandingkan jadwal, durasi, dan akomodasi sebelum memilih keberangkatan.
                </p>
            </div>

            @php
                $desktopPackageLimit = 6;
                $mobilePackageLimit = 3;
                $totalPackages = $packages->count();
                $landingPackages = $packages->take($desktopPackageLimit);
            @endphp

            <!-- Grid Kartu Paket Compact (Mobile maks. 3, Desktop maks. 6) -->
            <div data-reveal-stagger="80" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-5">
                @foreach($landingPackages as $package)
                    <x-package-card :package="$package" :company="$company" :hide-on-mobile="$loop->index >= $mobilePackageLimit" />
                @endforeach
            </div>

            @if($totalPackages > $mobilePackageLimit)
                <div data-reveal class="mt-12 flex justify-center {{ $totalPackages > $desktopPackageLimit ? '' : 'lg:hidden' }}">
                    <a href="{{ route('paket') }}" class="btn btn-outline btn-lg">
                        Lihat semua paket
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            @endif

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
                    <div data-reveal-child class="bg-white rounded-2xl p-4 sm:p-7 border border-border flex flex-col justify-between shadow-lg">
                        <div>
                            <span class="badge badge-ink mb-3.5">
                                {{ $legality['badge'] }}
                            </span>
                            <h3 class="font-display text-base font-semibold text-ink mb-1">{{ $legality['title'] }}</h3>
                            <p class="text-xs font-mono font-semibold num text-primary mb-2.5">{{ $legality['number'] }}</p>
                            <p class="text-xs text-text-body leading-relaxed">{{ $legality['description'] }}</p>
                        </div>
                        <div class="pt-3.5 mt-3.5 border-t border-border flex items-center justify-between text-xs">
                            <span class="text-primary font-semibold">Terverifikasi</span>
                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('legalitas') }}" class="btn btn-lg border-white/35 bg-dark/45 text-white backdrop-blur-sm hover:border-white/70 hover:bg-dark/65">
                    <span>Lihat Dokumen SK &amp; Prinsip 5 Pasti Umrah</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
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

            <!-- Box Konsultasi Dokumen: [ICON] [JUDUL + DESKRIPSI] [TOMBOL] -->
            <div data-reveal class="mt-12 sm:mt-16">
                <div class="relative overflow-hidden rounded-2xl border border-border bg-white p-5 transition-colors duration-200 group hover:border-primary/30 sm:p-7 md:p-8">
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

                        <!-- Kanan: Tombol Konsultasi Dokumen -->
                        <div class="shrink-0 w-full sm:w-auto">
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

            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2 text-white">Udara dan darat, satu standar layanan</h2>
                <p class="text-sm text-white/70 mt-4 leading-relaxed max-w-xl mx-auto">
                    Standar layanan transportasi lengkap mulai dari bandara keberangkatan dan kedatangan hingga armada di Tanah Suci.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                <!-- TRANSPORTASI UDARA -->
                <div data-reveal class="bg-white rounded-2xl p-6 sm:p-8 border border-border shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-2xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-semibold text-text-main">Transportasi udara</h3>
                            </div>
                        </div>

                        <div class="mb-5 pb-3 border-b border-border">
                            <h4 class="text-[13px] font-semibold text-primary">
                                Di Bandara Keberangkatan dan Kedatangan
                            </h4>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-ink">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Jamaah didampingi oleh tour leader dari Indonesia.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Jamaah dijemput oleh petugas handling di bandara Jeddah atau Madinah.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Bagasi diangkut oleh porter yang telah disiapkan oleh petugas handling.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Jamaah diberikan makanan berupa catering/snack.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- TRANSPORTASI DARAT -->
                <div data-reveal class="bg-white rounded-2xl p-6 sm:p-8 border border-border shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-2xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-semibold text-text-main">Transportasi darat</h3>
                            </div>
                        </div>

                        <div class="mb-5 pb-3 border-b border-border">
                            <h4 class="text-[13px] font-semibold text-primary">
                                Bus Syariah Kinglong & Mercedes Benz (49 Seat)
                            </h4>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-ink">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Disediakan Bus Syariah jenis <strong>Kinglong & Mercedes Benz</strong> dengan kapasitas <strong>49 seat</strong>, full AC dan memiliki toilet di dalamnya untuk mengantar jamaah ke hotel, tempat ibadah dan tempat-tempat ziarah.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Disediakan snack pada setiap perjalanan.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                <span class="leading-relaxed">Didampingi Muthawif / Guide yang berpengalaman.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         7. SECTION 3 — PELAYANAN DI ARAB SAUDI
         ════════════════════════════════════════ -->
    <section id="layanan-saudi" class="section relative z-10 scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2 text-white">Hotel, bimbingan, dan ziarah</h2>
                <p class="text-sm text-white/70 mt-4 leading-relaxed max-w-xl mx-auto">
                    Standar pelayanan hotel, bimbingan ibadah & ziarah, serta destinasi tempat ziarah bersejarah yang dikunjungi di Madinah, Makkah, dan Jeddah.
                </p>
            </div>

            <!-- Baris 1: Pelayanan di Hotel & Ibadah dan Ziarah (2 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-10">
                
                <!-- PELAYANAN DI HOTEL -->
                <div data-reveal class="bg-white rounded-2xl p-6 sm:p-8 border border-border shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-2xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-semibold text-text-main">Pelayanan di hotel</h3>
                            </div>
                        </div>

                        <div class="mb-5 pb-3 border-b border-border">
                            <h4 class="text-[13px] font-semibold text-primary">
                                Kenyamanan & Fasilitas Akomodasi
                            </h4>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-ink">
                            @foreach($saudiServices['hotel']['points'] as $pt)
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                    <span class="leading-relaxed">{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- IBADAH DAN ZIARAH -->
                <div data-reveal class="bg-white rounded-2xl p-6 sm:p-8 border border-border shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-11 h-11 rounded-2xl bg-primary-light text-primary flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                            </div>
                            <div>
                                <h3 class="font-display text-lg font-semibold text-text-main">Ibadah dan ziarah</h3>
                            </div>
                        </div>

                        <div class="mb-5 pb-3 border-b border-border">
                            <h4 class="text-[13px] font-semibold text-primary">
                                Bimbingan & Pendampingan Ibadah
                            </h4>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-ink">
                            @foreach($saudiServices['ibadah_ziarah']['points'] as $pt)
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></span>
                                    <span class="leading-relaxed">{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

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

                {{-- CARD MADINAH, MAKKAH, JEDDAH --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-7 items-stretch">
                    
                    {{-- 1. Madinah --}}
                    <div class="group flex h-full flex-col rounded-2xl border border-border bg-white p-6 transition-colors duration-200 hover:border-primary/30 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Madinah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                6 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Madinah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 group-hover/item:scale-125 group-hover/item:bg-primary transition-all"></span>
                                    <span class="font-medium text-ink leading-relaxed">{{ $loc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- 2. Makkah --}}
                    <div class="group flex h-full flex-col rounded-2xl border border-border bg-white p-6 transition-colors duration-200 hover:border-primary/30 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Makkah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                11 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Makkah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 group-hover/item:scale-125 group-hover/item:bg-primary transition-all"></span>
                                    <span class="font-medium text-ink leading-relaxed">{{ $loc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- 3. Jeddah --}}
                    <div class="group flex h-full flex-col rounded-2xl border border-border bg-white p-6 transition-colors duration-200 hover:border-primary/30 sm:p-7">
                        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-border">
                            <h4 class="font-display text-xl font-semibold text-text-main transition-colors group-hover:text-primary">
                                Jeddah
                            </h4>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-border bg-paper px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-primary">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                4 Tempat
                            </span>
                        </div>
                        <ul class="space-y-3 text-xs sm:text-sm text-ink flex-1">
                            @foreach($saudiServices['tempat_ziarah']['locations']['Jeddah'] as $loc)
                                <li class="flex items-center gap-2.5 group/item">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0 group-hover/item:scale-125 group-hover/item:bg-primary transition-all"></span>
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
    <section id="galeri" class="section bg-white border-b border-border">
        <div class="container-page">

            @php
                $desktopGalleryLimit = 6;
                $mobileGalleryLimit = 3;
                $totalGalleries = count($galleries);
                $landingGalleries = array_slice($galleries, 0, $desktopGalleryLimit);
            @endphp

            <div data-reveal class="mb-12 max-w-xl">
                <h2 class="display-2">Galeri perjalanan jamaah</h2>
                <p class="mt-4 text-sm leading-relaxed text-text-body">
                    Momen khidmat dan kebersamaan jamaah PT. Zein Internasional di Makkah dan Madinah.
                </p>
            </div>

            <!-- Grid Galeri Compact (Mobile maks. 3, Desktop maks. 6) -->
            <div data-reveal-stagger="60" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-3 lg:gap-3.5 items-stretch">
                @foreach($landingGalleries as $item)
                    @php
                        $galleryDisplayClass = $loop->index >= $mobileGalleryLimit ? 'hidden lg:block' : 'block';
                    @endphp
                    <div class="{{ $galleryDisplayClass }} h-full">
                        <x-gallery-item :item="$item" />
                    </div>
                @endforeach
            </div>

            @if($totalGalleries > $mobileGalleryLimit)
                <div data-reveal class="mt-12 flex justify-center {{ $totalGalleries > $desktopGalleryLimit ? '' : 'lg:hidden' }}">
                    <a href="{{ route('galeri') }}" class="btn btn-outline btn-lg">
                        Lihat galeri lengkap
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            @endif

        </div>
    </section>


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

</x-layouts.main>
