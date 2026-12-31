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
                <div data-reveal class="lg:col-span-6">
                    <h2 class="legalitas-title">Dua belas tahun melayani tamu Allah.</h2>
                    <p class="legalitas-lead mt-6">
                        PT. Zein Internasional (Zeintour) didirikan pada 19 Oktober 2012 di Bandung oleh H. Zenal Abidin, dengan motivasi membangun dua kebaikan: kebaikan dunia dan akhirat.
                    </p>
                    <p class="legalitas-lead mt-4">
                        Dari motivasi itu, Zeintour bertekad menjadi pelayan para tamu Allah — memudahkan persiapan keberangkatan, pelaksanaan ibadah di Tanah Suci, hingga kepulangan ke tanah air dengan ikhlas dan tawakal.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <a href="{{ route('profil') }}" class="legalitas-link">
                            Profil lengkap
                        </a>
                        <div class="flex items-center gap-3 border-l border-border pl-6">
                            <div class="flex h-9 w-9 items-center justify-center rounded-md bg-sage font-sans text-xs font-semibold text-black">ZA</div>
                            <div>
                                <span class="faq-tpl__meta block m-0">Pimpinan</span>
                                <span class="block font-sans text-sm font-semibold text-black">H. Zenal Abidin, M.Si</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-reveal class="lg:col-span-6">
                    @php
                        $youtubeEmbedUrl = $company['youtube_embed_url'] ?? null;
                        $videoTitle = $company['video_title'] ?? 'Profil PT. Zein Internasional';
                        $youtubeVideoId = $company['youtube_video_id'] ?? null;
                        $thumbnail = $youtubeVideoId
                            ? "https://img.youtube.com/vi/{$youtubeVideoId}/hqdefault.jpg"
                            : ($company['hero_image_url'] ?? 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=1280&q=75');
                    @endphp

                    @if(!empty($youtubeEmbedUrl))
                        <div data-scroll-zoom class="relative aspect-video overflow-hidden rounded-2xl border border-border bg-ink shadow-xl" x-data="{ isPlaying: false }">
                            <template x-if="!isPlaying">
                                <div class="group relative h-full w-full cursor-pointer" @click="isPlaying = true">
                                    <img src="{{ $thumbnail }}" alt="{{ $videoTitle }}" width="640" height="360" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                    <div class="absolute inset-0 bg-dark/45 transition-colors group-hover:bg-dark/30"></div>
                                    <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-sm border border-white/20 bg-dark/70 px-2.5 py-1 text-[11px] font-semibold text-white">
                                        <svg class="h-3.5 w-3.5 fill-current text-accent" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                        Video Profil
                                    </span>
                                    <div class="absolute inset-0 z-10 flex items-center justify-center">
                                        <button type="button" class="flex h-16 w-16 items-center justify-center rounded-full border border-white/40 bg-dark/90 text-white shadow-xl transition-all duration-200 group-hover:scale-110 group-hover:bg-primary sm:h-20 sm:w-20" aria-label="Putar video {{ $videoTitle }}">
                                            <svg class="ml-1 h-7 w-7 fill-current sm:h-8 sm:w-8" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                        </button>
                                    </div>
                                    <span class="absolute inset-x-4 bottom-4 z-10 flex justify-center text-xs font-medium text-white/90">
                                        <span class="rounded-sm bg-dark/65 px-3 py-1">Klik untuk Memutar Video</span>
                                    </span>
                                </div>
                            </template>
                            <template x-if="isPlaying">
                                <iframe src="{{ $youtubeEmbedUrl }}{{ str_contains($youtubeEmbedUrl, '?') ? '&' : '?' }}autoplay=1&rel=0" title="{{ $videoTitle }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="h-full w-full rounded-2xl"></iframe>
                            </template>
                        </div>
                    @else
                        <div class="relative aspect-video overflow-hidden rounded-2xl border border-border bg-sage shadow-lg">
                            <img src="https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?auto=format&fm=webp&fit=crop&w=600&q=75" alt="Pelataran Masjid Nabawi Madinah" width="600" height="450" loading="lazy" decoding="async" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-black/15"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <button type="button" onclick="openLightbox('https://images.unsplash.com/photo-1565552645632-d725f8bfc19a?auto=format&fm=webp&fit=crop&w=1200&q=85', 'Dokumentasi Manasik & Perjalanan Jamaah PT. Zein Internasional')" class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-white/40 bg-primary/90 text-white shadow-2xl transition-transform duration-200 hover:scale-105 sm:h-20 sm:w-20" aria-label="Putar video dokumentasi">
                                    <svg class="ml-1 h-6 w-6 fill-current sm:h-8 sm:w-8" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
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
                    <div class="landing-packages-headmain">
                        <p class="eyebrow">Program terbaru</p>
                        <h2 class="landing-packages-title">Paket Umroh</h2>
                    </div>
                    <div class="landing-packages-headside">
                        <p class="landing-packages-lead">Pilih jadwal keberangkatan terdekat bersama PT. Zein Internasional.</p>
                        <a class="landing-packages-link" href="{{ route('paket') }}">Lihat semua paket umroh</a>
                    </div>
                </div>
                <div class="landing-carousel-controls" aria-label="Kontrol paket">
                    <button type="button" data-carousel-prev aria-label="Paket sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button type="button" data-carousel-next aria-label="Paket berikutnya">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                    </button>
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

            </div>

        </div>
    </section>


            <!-- ════════════════════════════════════════
         4. SECTION 2 — LEGALITAS & SERTIFIKASI
         Disamakan persis dengan section "Empat keberangkatan, dari yang terdekat"
         ════════════════════════════════════════ -->
    <section id="legalitas" class="section legalitas-section relative scroll-mt-24">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="kuningan" x1="0" y1="0" x2="0.6" y2="1">
                <stop offset="0" stop-color="#f6fbc4"/>
                <stop offset="0.5" stop-color="#b7d13c"/>
                <stop offset="1" stop-color="#7f9a20"/>
            </linearGradient>
        </defs>
    </svg>

        <div class="container-page">

            <div data-reveal class="legalitas-head">
                <h2 class="legalitas-title">Terdaftar Resmi di Kementerian Agama RI</h2>
                <div class="legalitas-head-side">
                    <p class="legalitas-lead">
                        Keamanan dan kepastian keberangkatan Anda terjamin dengan izin operasional resmi dan akreditasi A. Cocokkan nama PT dan nomor izin di aplikasi SatuHaji sebelum membayar.
                    </p>
                    <a class="legalitas-link" href="{{ route('legalitas') }}">
                        Lihat Dokumen SK &amp; Prinsip 5 Pasti Umrah
                    </a>
                </div>
            </div>

            @php
                $legalFoto = [
                    ['id' => '1565019001609-0e34a6a22189', 'alt' => 'Ka’bah dikelilingi jamaah yang sedang tawaf'],
                    ['id' => '1591604129939-f1efa4d9f7fa', 'alt' => 'Suasana Masjidil Haram di Makkah'],
                    ['id' => '1575101261474-5cb5653bb416', 'alt' => 'Masjid Nabawi di bawah langit biru'],
                    ['id' => '1497366754035-f200968a6e72', 'alt' => 'Ruang kantor perusahaan'],
                    ['id' => '1450101499163-c8848c66ca85', 'alt' => 'Penandatanganan dokumen resmi'],
                    ['id' => '1450101499163-c8848c66ca85', 'alt' => 'Dokumen akta pendirian perusahaan'],
                    ['id' => '1554224155-6726b3ff858f', 'alt' => 'Dokumen administrasi dan perpajakan'],
                    ['id' => '1488646953014-85cb44e25828', 'alt' => 'Perjalanan wisata dengan pesawat'],
                ];
                $legalTone = [1, 2, 4, 3, 5];
            @endphp

            <div class="legalitas-folders" data-legal-folders>
                @foreach($legalities as $i => $legality)
                    @php
                        $foto = $legalFoto[$i % count($legalFoto)];
                        $lowerTitle = strtolower($legality['title'] . ' ' . $legality['badge']);
                        if (str_contains($lowerTitle, 'ppiu') || (str_contains($lowerTitle, 'kemenag') && $i === 0)) {
                            $foto = $legalFoto[0];
                        } elseif (str_contains($lowerTitle, 'pihk')) {
                            $foto = $legalFoto[1];
                        } elseif (str_contains($lowerTitle, 'akreditasi')) {
                            $foto = $legalFoto[2];
                        } elseif (str_contains($lowerTitle, 'nib')) {
                            $foto = $legalFoto[3];
                        } elseif (str_contains($lowerTitle, 'menkumham')) {
                            $foto = $legalFoto[4];
                        } elseif (str_contains($lowerTitle, 'notaris') || str_contains($lowerTitle, 'akta')) {
                            $foto = $legalFoto[5];
                        } elseif (str_contains($lowerTitle, 'pajak') || str_contains($lowerTitle, 'npwp')) {
                            $foto = $legalFoto[6];
                        } elseif (str_contains($lowerTitle, 'pariwisata') || str_contains($lowerTitle, 'usaha')) {
                            $foto = $legalFoto[7];
                        }
                        preg_match('/\b(19|20)\d{2}\b/', $legality['number'], $tahunMatch);
                        $tahun = $tahunMatch[0] ?? 'Resmi';
                    @endphp

                    <article class="legalitas-folder tone-{{ $legalTone[$i % 5] }}" data-legal-folder>
                        <div class="legalitas-folder__in">
                            <h3 class="legalitas-folder__tab">{{ $legality['badge'] }}</h3>
                            <div class="legalitas-folder__body">
                                <figure class="legalitas-folder__photo">
                                    <img src="https://images.unsplash.com/photo-{{ $foto['id'] }}?auto=format&fit=crop&w=1200&q=70"
                                         alt="{{ $foto['alt'] }}"
                                         width="1200" height="675" loading="lazy" decoding="async">
                                </figure>
                                <div class="legalitas-potong">
                                    <span class="legalitas-fil legalitas-fil--tl" aria-hidden="true"></span>
                                    <span class="legalitas-fil legalitas-fil--br" aria-hidden="true"></span>

                                    <p class="legalitas-folder__lead">{{ $legality['title'] }}</p>

                                    <p class="legalitas-folder__meta">
                                        <span class="legalitas-folder__num">{{ $tahun }}</span>
                                        <span>tahun terbit,<br>dokumen resmi</span>
                                    </p>

                                    <dl class="legalitas-data">
                                        <div><dt>Nomor</dt><dd>{{ $legality['number'] }}</dd></div>
                                        <div><dt>Kategori</dt><dd>{{ $legality['badge'] }}</dd></div>
                                        <div><dt>Status</dt><dd>Terverifikasi</dd></div>
                                    </dl>

                                    <p class="legalitas-folder__desc">{{ $legality['description'] }}</p>

                                    <div class="legalitas-ajak">
                                        <a class="legalitas-btn" href="{{ route('legalitas') }}">
                                            Lihat dokumen
                                            <svg viewBox="0 0 40 40" aria-hidden="true">
                                                <path class="legalitas-btn__bintang" d="m20 1.5 5.4 5.4h7.7v7.7L38.5 20l-5.4 5.4v7.7h-7.7L20 38.5l-5.4-5.4H6.9v-7.7L1.5 20l5.4-5.4V6.9h7.7z"/>
                                                <path class="legalitas-btn__ikon" d="M12.5 20h14.5M21 14l6 6-6 6"/>
                                            </svg>
                                        </a>
                                        <span>Terverifikasi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </section>

    <script>
    (() => {
        const box = document.querySelector('[data-legal-folders]');
        if (!box) return;
        const items = [...box.querySelectorAll('.legalitas-folder')];
        const n = items.length;
        items.forEach((f, i) => {
            f.style.setProperty('--i', i);
            f.style.setProperty('--p', n > 1 ? (i / (n - 1)).toFixed(3) : 0);
        });
        const size = () => items.forEach(f => f.style.setProperty('--h', f.offsetHeight + 'px'));
        size();
        addEventListener('resize', size);
        if (window.ResizeObserver) new ResizeObserver(size).observe(box);

        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) return;
        let ticking = false;
        const update = () => {
            ticking = false;
            const vh = innerHeight;
            if (vh <= 700) {
                items.forEach(f => {
                    const inner = f.querySelector('.legalitas-folder__in');
                    const body = f.querySelector('.legalitas-folder__body');
                    if (inner) inner.style.transform = '';
                    if (body) body.style.setProperty('--dim', '0');
                });
                return;
            }
            items.forEach((f, i) => {
                const next = items[i + 1];
                if (!next) return;
                const inner = f.querySelector('.legalitas-folder__in');
                const body = f.querySelector('.legalitas-folder__body');
                if (!inner) return;
                const t = next.getBoundingClientRect().top;
                const target = parseFloat(getComputedStyle(next).top) || 0;
                const p = Math.max(0, Math.min(1, (vh - t) / Math.max(1, vh - target)));
                inner.style.transform = p > 0 ? 'scale(' + (1 - 0.045 * p).toFixed(4) + ')' : '';
                if (body) body.style.setProperty('--dim', (p * 0.3).toFixed(3));
            });
        };
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(update);
        };
        addEventListener('scroll', onScroll, { passive: true });
        addEventListener('resize', onScroll);
        update();
    })();
    </script>


    <!-- ════════════════════════════════════════
         5. ALUR PENDAFTARAN — Gaya template "Dari chat sampai berangkat"
         ════════════════════════════════════════ -->
    <section id="skema-pendaftaran" class="process-tpl relative scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="process-tpl__head">
                <div class="process-tpl__copy">
                    <h2 class="process-tpl__title">Tujuh tahap menuju Tanah Suci</h2>
                    <p class="process-tpl__lead">
                        Konsultasi paket, dokumen, pembayaran, hingga keberangkatan — semua tahap dibimbing admin dan konsultan resmi Zeintour.
                    </p>
                    <a class="legalitas-btn process-tpl__cta" href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Assalamualaikum, saya ingin konsultasi paket umrah Zeintour.') }}" target="_blank" rel="noopener">
                        <span>Mulai dari chat</span>
                        <svg viewBox="0 0 40 40" aria-hidden="true">
                            <path class="legalitas-btn__bintang" d="m20 1.5 5.4 5.4h7.7v7.7L38.5 20l-5.4 5.4v7.7h-7.7L20 38.5l-5.4-5.4H6.9v-7.7L1.5 20l5.4-5.4V6.9h7.7z"/>
                            <path class="legalitas-btn__ikon" d="M28.5 19.5a8.5 8.5 0 0 1-12.4 7L11.5 28l1.4-4.4a8.5 8.5 0 1 1 15.6-4.1z"/>
                        </svg>
                    </a>
                </div>
                <figure class="process-tpl__photo">
                    <img src="{{ asset('images/steps/green-dome.avif') }}"
                         alt="Kubah hijau Masjid Nabawi dilihat dari balik pagar"
                         width="1200" height="900" loading="lazy" decoding="async">
                </figure>
            </div>

            @php
                $journeySteps = [
                    [
                        'time' => 'Hari ini',
                        'title' => 'Pilih Paket dan Konsultasi',
                        'text' => 'Tentukan paket umrah atau haji khusus sesuai kebutuhan.',
                    ],
                    [
                        'time' => 'Setelah cocok',
                        'title' => 'Penyerahan Dokumen',
                        'text' => 'Maks. 1 bulan pra-berangkat.',
                    ],
                    [
                        'time' => 'Setelah dokumen',
                        'title' => 'DP Rp 10 juta per orang',
                        'text' => 'Ke rekening atas nama PT, lalu Anda menerima kuitansi.',
                    ],
                    [
                        'time' => 'Setelah DP',
                        'title' => 'Penerimaan Perlengkapan Ibadah',
                        'text' => 'Menerima perlengkapan umrah.',
                    ],
                    [
                        'time' => 'Setelah perlengkapan lengkap',
                        'title' => 'Bimbingan Manasik',
                        'text' => 'Mendapatkan informasi detail tentang keberangkatan.',
                    ],
                    [
                        'time' => 'Setelah bimbingan manasik',
                        'title' => 'Pelunasan',
                        'text' => 'Pelunasan biaya paket diselesaikan paling lambat 40 hari sebelum keberangkatan.',
                    ],
                    [
                        'time' => 'Hari keberangkatan',
                        'title' => 'Berangkat Menuju Baitullah',
                        'text' => 'Berkumpul sesuai jadwal, lalu berangkat bersama rombongan dan pembimbing.',
                    ],
                ];
            @endphp

            <ol class="process-tpl__steps" data-process-steps data-reveal-stagger="80">
                <li class="process-tpl__unta" aria-hidden="true"></li>
                <li class="process-tpl__tujuan" aria-hidden="true">
                    <img src="{{ asset('images/steps/kabah.avif') }}" alt="" width="900" height="750" loading="lazy" decoding="async">
                </li>
                @foreach($journeySteps as $i => $step)
                    <li data-reveal-child class="process-tpl__step">
                        <span class="process-tpl__dot" aria-hidden="true"></span>
                        <p class="process-tpl__time">{{ $step['time'] }}</p>
                        <h3 class="process-tpl__step-title">{{ $step['title'] }}</h3>
                        <p class="process-tpl__step-text">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>

        </div>
    </section>

    <script>
    (() => {
        const list = document.querySelector('[data-process-steps]');
        if (!list) return;
        const steps = [...list.querySelectorAll('.process-tpl__step')];
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        const setProgress = (p) => {
            list.style.setProperty('--prog', p.toFixed(3));
            steps.forEach((step, i) => {
                const mark = steps.length > 1 ? i / (steps.length - 1) : 0;
                step.classList.toggle('is-on', p >= mark - 0.01);
            });
        };
        if (reduce) {
            setProgress(1);
            return;
        }
        list.classList.add('is-progress-ready');
        let ticking = false;
        let walkTimer;
        const update = () => {
            ticking = false;
            const r = list.getBoundingClientRect();
            const vh = innerHeight;
            const narrow = innerWidth <= 1023;
            let p;
            if (narrow) {
                p = (vh * 0.75 - r.top) / Math.max(1, r.height + vh * 0.15);
            } else {
                p = (vh * 0.8 - r.top) / (vh * 0.45);
            }
            setProgress(Math.min(1, Math.max(0, p)));
            list.classList.add('is-jalan');
            clearTimeout(walkTimer);
            walkTimer = setTimeout(() => list.classList.remove('is-jalan'), 220);
        };
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(update);
        };
        addEventListener('scroll', onScroll, { passive: true });
        addEventListener('resize', onScroll);
        update();
    })();
    </script>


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
        <section id="skema-perjalanan" class="plans-tpl relative scroll-mt-24">
            <div class="container-page">

                <div data-reveal class="plans-tpl__head">
                    <h2 class="plans-tpl__title">Udara dan darat, satu standar layanan</h2>
                    <p class="plans-tpl__lead">
                        Standar layanan transportasi lengkap mulai dari bandara keberangkatan dan kedatangan hingga armada di Tanah Suci.
                    </p>
                </div>

                <div class="plans-tpl__grid">
                    <!-- TRANSPORTASI UDARA -->
                    <article data-reveal class="plan-tpl plan-tpl--main">
                        <p class="plan-tpl__tab">Transportasi Udara</p>
                        <div class="plan-tpl__price">
                            <span class="plan-tpl__num">4</span>
                            <span class="plan-tpl__per">Di Bandara Keberangkatan dan Kedatangan</span>
                            <div class="plan-tpl__koper" aria-hidden="true">
                                <img src="{{ asset('images/steps/koper.avif') }}" alt="" width="290" height="369" loading="lazy" decoding="async">
                            </div>
                        </div>
                        <ul class="plan-tpl__list">
                            <li><span>Jamaah didampingi oleh tour leader dari Indonesia.</span></li>
                            <li><span>Jamaah dijemput oleh petugas handling di bandara Jeddah atau Madinah.</span></li>
                            <li><span>Bagasi diangkut oleh porter yang telah disiapkan oleh petugas handling.</span></li>
                            <li><span>Jamaah diberikan makanan berupa catering/snack.</span></li>
                        </ul>
                    </article>

                    <!-- TRANSPORTASI DARAT -->
                    <article data-reveal class="plan-tpl">
                        <div class="plan-tpl__intip" aria-hidden="true">
                            <img class="plan-tpl__bus" src="{{ asset('images/steps/bus-coach.png') }}" alt="" width="700" height="354" loading="lazy" decoding="async">
                        </div>
                        <h3 class="plan-tpl__name">Transportasi Darat</h3>
                        <div class="plan-tpl__price">
                            <span class="plan-tpl__num">3</span>
                            <span class="plan-tpl__per">Bus Syariah Kinglong &amp; Mercedes Benz (49 Seat)</span>
                        </div>
                        <ul class="plan-tpl__list">
                            <li><span>Disediakan Bus Syariah jenis <strong>Kinglong &amp; Mercedes Benz</strong> dengan kapasitas <strong>49 seat</strong>, full AC dan memiliki toilet di dalamnya untuk mengantar jamaah ke hotel, tempat ibadah dan tempat-tempat ziarah.</span></li>
                            <li><span>Disediakan snack pada setiap perjalanan.</span></li>
                            <li><span>Didampingi Muthawif / Guide yang berpengalaman.</span></li>
                        </ul>
                    </article>
                </div>

            </div>
        </section>


    <!-- ════════════════════════════════════════
         7. SECTION 3 — PELAYANAN DI ARAB SAUDI
         ════════════════════════════════════════ -->
    <section id="layanan-saudi" class="section !pt-6 sm:!pt-8 relative z-10 scroll-mt-24">
        <div class="container-page">

            <div data-reveal class="saudi-head">
                <h2 class="saudi-head__title">Hotel, bimbingan, dan ziarah</h2>
                <p class="saudi-head__lead">Standar pelayanan hotel, bimbingan ibadah &amp; ziarah, serta destinasi tempat ziarah bersejarah yang dikunjungi di Madinah, Makkah, dan Jeddah.</p>
            </div>

                        @php
                $ziarahLocations = $saudiServices['tempat_ziarah']['locations'] ?? [];
                $svcGallery = [
                    [
                        'id' => 'hotel',
                        'number' => '01',
                        'chip' => 'Akomodasi',
                        'badge' => null,
                        'title' => 'Pelayanan di hotel',
                        'short' => 'Pelayanan di hotel',
                        'sub' => 'Kenyamanan & Fasilitas Akomodasi',
                        'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1400&q=80',
                        'type' => 'points',
                        'points' => $saudiServices['hotel']['points'],
                    ],
                    [
                        'id' => 'bimbingan',
                        'number' => '02',
                        'chip' => 'Bimbingan',
                        'badge' => null,
                        'title' => 'Ibadah dan ziarah',
                        'short' => 'Ibadah dan ziarah',
                        'sub' => 'Bimbingan & Pendampingan Ibadah',
                        'image' => 'https://images.unsplash.com/photo-1542816417-0983c9c9ad53?auto=format&fit=crop&w=1400&q=80',
                        'type' => 'points',
                        'points' => $saudiServices['ibadah_ziarah']['points'],
                    ],
                ];

                $ziarahMeta = [
                    'Madinah' => [
                        'number' => '03',
                        'sub' => 'Kota Nabi & Masjid Nabawi',
                        'image' => 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=1400&q=80',
                    ],
                    'Makkah' => [
                        'number' => '04',
                        'sub' => 'Kota Suci & Masjidil Haram',
                        'image' => asset('images/profil-kontak-baitullah.jpg'),
                        'pos' => '50% 86%',
                    ],
                    'Jeddah' => [
                        'number' => '05',
                        'sub' => 'Gerbang Laut Merah & Sejarah',
                        'image' => 'https://images.unsplash.com/photo-1578895101408-1a36b834405b?auto=format&fit=crop&w=1400&q=80',
                    ],
                ];

                foreach ($ziarahLocations as $city => $places) {
                    $meta = $ziarahMeta[$city] ?? [
                        'number' => sprintf('%02d', count($svcGallery) + 1),
                        'sub' => 'Destinasi ziarah bersejarah',
                        'image' => 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=1400&q=80',
                    ];
                    $svcGallery[] = [
                        'id' => 'ziarah-' . strtolower($city),
                        'number' => $meta['number'],
                        'chip' => 'Ziarah ' . $city,
                        'badge' => count($places) . ' Tempat',
                        'title' => $city,
                        'short' => 'Ziarah ' . $city,
                        'sub' => $meta['sub'],
                        'image' => $meta['image'],
                        'pos' => $meta['pos'] ?? '50% 50%',
                        'type' => 'places',
                        'places' => $places,
                    ];
                }
            @endphp

            <div data-reveal class="svc-gallery" data-svc-gallery>
                @foreach($svcGallery as $index => $item)
                    <article class="svc-gallery__item {{ $index === 0 ? 'is-active' : '' }}"
                             data-svc-item
                             tabindex="0"
                             role="button"
                             aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                             aria-label="{{ $item['title'] }}">
                        <div class="svc-gallery__bg" aria-hidden="true">
                            <img src="{{ $item['image'] }}"
                                 alt=""
                                 loading="lazy"
                                 decoding="async"
                                 style="object-position: {{ $item['pos'] ?? '50% 50%' }}"
                                 class="svc-gallery__img">
                            <div class="svc-gallery__shade"></div>
                        </div>

                        <div class="svc-gallery__stage">
                            <div class="svc-gallery__active">
                                <div class="svc-gallery__chips">
                                    <span class="svc-gallery__chip">{{ $item['chip'] }}</span>
                                    @if(!empty($item['badge']))
                                        <span class="svc-gallery__chip svc-gallery__chip--count">{{ $item['badge'] }}</span>
                                    @endif
                                </div>
                                <h3 class="svc-gallery__title">{{ $item['title'] }}</h3>
                                <p class="svc-gallery__sub">{{ $item['sub'] }}</p>

                                @if($item['type'] === 'points')
                                    <ul class="svc-gallery__points">
                                        @foreach($item['points'] as $pt)
                                            <li>
                                                <span class="svc-gallery__check" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5l4.2 4.2L19 7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                </span>
                                                <span>{{ $pt }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <ul class="svc-gallery__places">
                                        @foreach($item['places'] as $loc)
                                            <li>
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                                </svg>
                                                <span>{{ $loc }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="svc-gallery__label" aria-hidden="true">
                                <span class="svc-gallery__vlabel">{{ $item['short'] }}</span>
                                <span class="svc-gallery__num">{{ $item['number'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </section>


    <!-- ════════════════════════════════════════
         8. SECTION 4 — PERSYARATAN & HAK JAMAAH
         ════════════════════════════════════════ -->
    <section id="hak-jamaah" class="faq-tpl relative z-10 scroll-mt-24">
        <div class="container-page">

            <div class="faq-tpl__in">

                <!-- Kiri: kepala section sticky (gaya FAQ template) -->
                <div data-reveal class="faq-tpl__head">
                    <h2 class="faq-tpl__title">Persyaratan dan hak jamaah</h2>
                    <p class="faq-tpl__lead">
                        Transparansi penuh: mulai syarat administrasi, kebijakan pembatalan, hak sebelum berangkat, selama di Saudi, hingga kepulangan.
                    </p>
                    <a class="faq-tpl__link"
                       href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Assalamualaikum, saya ingin bertanya tentang persyaratan dan hak jamaah.') }}"
                       target="_blank" rel="noopener noreferrer">
                        Tanya admin
                    </a>
                    <p class="faq-tpl__meta">{{ count($pilgrimRights) }} topik wajib diketahui sebelum pendaftaran.</p>
                    <div class="faq-tpl__unta-box">
                        <button type="button" class="faq-tpl__mascot" aria-label="Sapa maskot Zein Tour">
                        <span class="faq-tpl__mascot-shadow" aria-hidden="true"></span>
                        <img src="{{ asset('images/mascot-zein.webp') }}"
                             alt="Maskot Zein Tour memakai peci dan rompi hijau"
                             width="665" height="960" loading="lazy" decoding="async"
                             draggable="false">
                    </button>
                        <p class="faq-tpl__kata" aria-live="polite">Tanya saja dulu, tidak harus langsung daftar.</p>
                    </div>
                </div>

                <!-- Kanan: daftar pertanyaan (details/summary) -->
                <div data-reveal class="faq-tpl__list">
                    @foreach($pilgrimRights as $index => $item)
                        <details class="faq-tpl__qa" name="faq-hak">
                            <summary>
                                <span>{{ $item['title'] }}</span>
                                <span class="faq-tpl__plus" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                        <path d="M12 5v14M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>
                            <div class="faq-tpl__a">{!! $item['content'] !!}</div>
                        </details>
                    @endforeach
                </div>

            </div>

        </div>
    </section>

    <script>
    (() => {
        const btn = document.querySelector('.faq-tpl__mascot');
        const bubble = document.querySelector('.faq-tpl__kata');
        if (!btn || !bubble) return;
        const lines = [
            'Tanya saja dulu, tidak harus langsung daftar.',
            'Admin kami siap membantu tanpa biaya konsultasi.',
            'Konsultasi dulu, baru tentukan paketnya.',
        ];
        let i = 0;
        btn.addEventListener('click', () => {
            i = (i + 1) % lines.length;
            bubble.textContent = lines[i];
            for (const el of [btn, bubble]) {
                el.classList.remove('is-goyang');
                void el.offsetWidth;
                el.classList.add('is-goyang');
            }
        });
    })();
    </script>
    </div>


    <!-- ============================================================
         SECTION — AUTHORIZED & PARTNERSHIP (SERTIFIKASI, OTORISASI & MITRA)
         Satu section, satu baris logo
         ============================================================ -->
    <section id="authorized" class="py-10 sm:py-12 bg-white border-b border-border scroll-mt-24 overflow-hidden">
        <span id="partnership" aria-hidden="true"></span>
        <div class="container-page">
            <div data-reveal class="legalitas-head">
                <h2 class="legalitas-title">Tersertifikasi dan terotorisasi resmi</h2>
                <div class="legalitas-head-side">
                    <p class="legalitas-lead">
                        Perusahaan kami sudah tersertifikasi dan diotorisasi oleh lembaga resmi, serta bekerja sama dengan hotel, maskapai, dan bank terbaik.
                    </p>
                    <a class="legalitas-link" href="{{ route('legalitas') }}">
                        Legalitas, Akreditasi &amp; Mitra Resmi
                    </a>
                </div>
            </div>
        </div>

        @php
            $allPartners = array_merge(
                $partners['hotel']['items'] ?? [],
                $partners['airlines']['items'] ?? [],
                $partners['bank']['items'] ?? []
            );
            $trustAll = array_merge(
                array_map(fn($a) => ['name' => $a['name'] ?? '', 'logo' => $a['logo'] ?? ''], $authorized),
                array_map(fn($p) => ['name' => $p['name'] ?? '', 'logo' => $p['logo'] ?? ''], $allPartners)
            );
            $trustRepeat = max(2, (int) ceil(14 / max(1, count($trustAll))));
        @endphp

        <div class="relative w-full overflow-hidden">
            <div class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-24 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-24 bg-gradient-to-l from-white to-transparent z-10"></div>

            <div class="flex w-max py-1" style="animation: tpl-marquee 85s linear infinite;" onmouseenter="this.style.animationPlayState='paused'" onmouseleave="this.style.animationPlayState='running'">
                @for($copy = 0; $copy < 2; $copy++)
                    <div class="flex items-center gap-3 sm:gap-4 pr-3 sm:pr-4 shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                        @for($r = 0; $r < $trustRepeat; $r++)
                            @foreach($trustAll as $item)
                                <div title="{{ $item['name'] }}" class="group w-36 sm:w-44 h-16 sm:h-20 px-4 py-2.5 rounded-xl bg-white border border-border shadow-xs hover:border-primary/40 hover:shadow-sm transition-all duration-200 flex items-center justify-center shrink-0">
                                    <img src="{{ asset($item['logo']) }}"
                                         alt="{{ $copy === 0 && $r === 0 ? $item['name'] : '' }}"
                                         width="140"
                                         height="56"
                                         loading="lazy"
                                         decoding="async"
                                         class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105">
                                </div>
                            @endforeach
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    </section>



            <!-- Testimoni jamaah: video + kutipan pilihan, satu kartu besar di kanan -->
    <section id="testimoni-jamaah" class="section pb-0 bg-white">
        <style>
            /* Testimoni jamaah */
            .zt-ref-container {
                --zt-card-bg: #FFFFFF;
                --zt-card-border: #E2E6DB;
                --zt-text-dark: #0D2B20;
                --zt-text-muted: #62706A;
                --zt-serif-font: "Instrument Sans", "Segoe UI", Helvetica, Arial, sans-serif;
                --zt-sans-font: "Instrument Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                --zt-ease: cubic-bezier(0.2, 0.8, 0.2, 1);

                max-width: 88rem;
                width: 100%;
                margin-inline: auto;
                padding-inline: clamp(1rem, 3.5vw, 3rem);
                box-sizing: border-box;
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
                font-family: 'Instrument Sans', var(--font-sans) !important;
                font-size: clamp(34px, 4.3vw, 66px);
                font-weight: 700 !important;
                color: #1a2b12;
                line-height: 1.02;
                letter-spacing: -0.035em;
                text-wrap: balance;
                text-align: center;
            }
            @media (max-width: 960px) {
                .zt-ref-heading h2 {
                    font-size: clamp(30px, 8.4vw, 46px);
                }
            }

            /* Grid Layout: Exactly 307px | 24px | 638px */
            .zt-ref-grid {
                display: grid;
                grid-template-columns: minmax(0, 0.34fr) minmax(0, 1fr);
                gap: 1.5rem;
                align-items: stretch;
            }

            /* Left Column: Width ≈ 307px */
            .zt-ref-left {
                display: flex;
                flex-direction: column;
                gap: 1.25rem;
                height: 100%;
            }
            .zt-ref-left .zt-ref-quote-card {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            /* Video Card: 307px × 173px (16:9) */
            .zt-ref-video-card {
                position: relative;
                width: 100%;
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
                    max-width: 88rem;
                    width: 100%;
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
            @php
                $ytChannelHead = ($company['social_media']['youtube'] ?? 'https://www.youtube.com/@ZEINTV7');
            @endphp
            <div data-reveal class="legalitas-head">
                <h2 class="legalitas-title">Pengalaman nyata dari jamaah kami</h2>
                <div class="legalitas-head-side">
                    <p class="legalitas-lead">
                        Testimoni langsung dari jamaah yang telah menunaikan ibadah Umrah dan Haji Khusus bersama PT. Zein Internasional.
                    </p>
                    <a class="legalitas-link" href="{{ $ytChannelHead }}" target="_blank" rel="noopener noreferrer">
                        Lihat testimoni di YouTube
                    </a>
                </div>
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
            .home-bento-gallery{position:relative;padding:3.5rem 0 7rem;overflow:clip;color:#0f172a;background:#fff}
            .home-bento-gallery__container{width:100%;max-width:88rem;margin-inline:auto;padding-inline:clamp(1rem,3.5vw,3rem)}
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


@push('styles')
<style>
    /* Skema perjalanan & layanan Saudi */
    .saudi-head { display: grid; gap: 24px; justify-items: start; max-width: 640px; margin-bottom: clamp(32px, 4.5vw, 64px); }
    .saudi-head__title { margin: 0; color: #1a2b12; font-family: 'Instrument Sans', var(--font-sans); font-size: clamp(34px, 4.3vw, 66px); font-weight: 700; line-height: 1.02; letter-spacing: -.035em; text-wrap: balance; }
    .saudi-head__lead { margin: 0; max-width: 34em; color: #5c6b63; font-size: clamp(17px, 1.2vw, 19px); line-height: 1.55; text-wrap: pretty; }
    @media (max-width: 760px) { .saudi-head { gap: 16px; } .saudi-head__title { font-size: clamp(30px, 8.4vw, 46px); } }
    .journey-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid #dce3d8; border-radius: 20px; background: #fff; box-shadow: 0 16px 38px rgba(8, 36, 26, .18); transition: transform .28s ease, box-shadow .28s ease; }
    .journey-card:hover { transform: translateY(-4px); box-shadow: 0 22px 48px rgba(8, 36, 26, .24); }
    .journey-card-head { position: relative; display: flex; align-items: center; gap: 14px; overflow: hidden; padding: 22px 24px; background: linear-gradient(135deg, #08241a 0%, #14523c 55%, #1d6a4e 100%); }
    .journey-card-head::after { content: ''; position: absolute; top: -70px; right: -55px; width: 190px; height: 190px; border: 30px solid rgba(217, 231, 172, .07); border-radius: 50%; pointer-events: none; }
    .journey-watermark { position: absolute; top: 50%; right: 12px; width: 150px; max-width: 32%; height: auto; transform: translateY(-50%); opacity: .08; filter: brightness(0) invert(1); pointer-events: none; user-select: none; }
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
    .landing-packages { position: relative; max-width: none; margin: 0; }
    .landing-packages-heading { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 24px clamp(24px, 5vw, 80px); align-items: end; margin: 0 0 clamp(32px, 4.5vw, 64px); text-align: left; }
    .landing-packages-headmain { display: grid; gap: 14px; justify-items: start; }
    .landing-packages-heading .eyebrow { margin: 0; color: var(--color-primary); font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .landing-packages-title { margin: 0; color: #1a2b12; font-family: 'Instrument Sans', var(--font-sans); font-size: clamp(34px, 4.3vw, 66px); font-weight: 700; line-height: 1.02; letter-spacing: -.035em; text-wrap: balance; }
    .landing-packages-headside { display: grid; gap: 22px; justify-items: start; }
    .landing-packages-lead { margin: 0; max-width: 34em; color: #5c6b63; font-size: clamp(17px, 1.2vw, 19px); line-height: 1.55; text-wrap: pretty; }
    .landing-packages-link { display: inline-flex; align-items: center; gap: 10px; padding: 2px 0 5px; background: linear-gradient(#93c34a, #93c34a) no-repeat 0 100% / 100% 2px; color: #1a2b12; font-size: 17px; font-weight: 600; line-height: 1.3; text-decoration: none; transition: background-size .45s cubic-bezier(.2, .75, .15, 1); }
    .landing-packages-link::before { content: ''; width: 15px; height: 15px; flex: none; background: #357d10; clip-path: polygon(50% 0, 64.6% 14.6%, 85.4% 14.6%, 85.4% 35.4%, 100% 50%, 85.4% 64.6%, 85.4% 85.4%, 64.6% 85.4%, 50% 100%, 35.4% 85.4%, 14.6% 85.4%, 14.6% 64.6%, 0 50%, 14.6% 35.4%, 14.6% 14.6%, 35.4% 14.6%); transition: transform .6s cubic-bezier(.2, .75, .15, 1); }
    @media (hover: hover) {
        .landing-packages-link:hover { background-size: 100% 46%; background-image: linear-gradient(#d9e88a, #d9e88a); }
        .landing-packages-link:hover::before { transform: rotate(90deg); }
    }
    .landing-packages-track { display: flex; gap: 18px; overflow-x: auto; overscroll-behavior-x: contain; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; cursor: grab; padding: 2px 3px 8px; touch-action: pan-y; }
    .landing-packages-track::-webkit-scrollbar { display: none; }
    .landing-packages-track.is-dragging { cursor: grabbing; scroll-snap-type: none; scroll-behavior: auto; user-select: none; }
    .landing-package-card { display: flex; flex: 0 0 calc((100% - 72px) / 5); min-width: 0; flex-direction: column; overflow: hidden; scroll-snap-align: start; border: 1px solid var(--color-sage-dark); border-radius: 17px; background: #fff; box-shadow: 0 5px 18px rgba(8, 36, 26, .08); transition: box-shadow .2s ease, transform .2s ease; }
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
    @media (max-width: 1100px) { .landing-package-card { flex-basis: calc((100% - 54px) / 4); } }
    @media (max-width: 900px) { .landing-package-card { flex-basis: calc((100% - 36px) / 3); } }
    @media (max-width: 700px) { .landing-package-card { flex-basis: calc((100% - 18px) / 2); } }
    @media (max-width: 600px) {
        .landing-packages-heading { grid-template-columns: minmax(0, 1fr); gap: 16px; margin-bottom: 24px; }
        .landing-packages-headmain { gap: 8px; }
        .landing-packages-headside { gap: 14px; }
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

    /* Galeri elastis: hotel, bimbingan, dan ziarah */
    #layanan-saudi { background: #fff; }

    .svc-gallery { display: flex; height: 620px; gap: 14px; }
    .svc-gallery__item { position: relative; flex: 1 1 0; min-width: 0; overflow: hidden; border: 1px solid rgb(255 255 255 / .08); border-radius: 22px; background: #08241a; box-shadow: 0 18px 40px -26px rgb(8 36 26 / .55); cursor: pointer; filter: brightness(.55); outline: none; transition: flex 700ms cubic-bezier(.25, 1, .5, 1), filter 700ms cubic-bezier(.25, 1, .5, 1), box-shadow .4s ease; }
    .svc-gallery__item:hover { filter: brightness(.75); }
    .svc-gallery__item.is-active { flex: 4 1 0; filter: brightness(1); box-shadow: 0 24px 50px -24px rgb(8 36 26 / .65); }
    .svc-gallery__item:focus-visible { box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--color-accent); }
    .svc-gallery__bg { position: absolute; inset: 0; }
    .svc-gallery__img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.12); transition: transform 1000ms cubic-bezier(.25, 1, .5, 1); }
    .svc-gallery__item.is-active .svc-gallery__img { transform: scale(1); }
    .svc-gallery__shade { position: absolute; inset: 0; background: linear-gradient(to top, rgb(4 24 16 / .96) 0%, rgb(4 24 16 / .78) 34%, rgb(4 24 16 / .32) 66%, rgb(4 24 16 / .18) 100%); opacity: 0; transition: opacity 500ms ease; }
    .svc-gallery__item.is-active .svc-gallery__shade { opacity: 1; }
    .svc-gallery__stage { position: absolute; inset: 0; z-index: 1; display: flex; flex-direction: column; justify-content: flex-end; padding: 26px 28px; }
    .svc-gallery__active { display: flex; max-height: 100%; flex-direction: column; gap: 8px; opacity: 0; transform: translateY(28px); pointer-events: none; transition: opacity 450ms ease, transform 450ms ease; }
    .svc-gallery__item.is-active .svc-gallery__active { opacity: 1; transform: translateY(0); pointer-events: auto; transition-delay: 180ms; }
    .svc-gallery__chips { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .svc-gallery__chip { display: inline-flex; align-items: center; border: 1px solid rgb(255 255 255 / .3); border-radius: 999px; background: rgb(255 255 255 / .12); padding: 5px 11px; color: #fff; font-size: 10.5px; font-weight: 600; letter-spacing: .08em; line-height: 1.3; text-transform: uppercase; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
    .svc-gallery__chip--count { border-color: rgb(196 214 0 / .45); background: rgb(196 214 0 / .16); color: #eef7c4; }
    .svc-gallery__title { margin: 0; color: #fff; font-family: var(--font-display); font-size: clamp(1.9rem, 2.9vw, 2.9rem); font-weight: 800; line-height: .98; letter-spacing: -.02em; text-transform: uppercase; text-wrap: balance; }
    .svc-gallery__sub { margin: 0 0 6px; color: rgb(255 255 255 / .82); font-size: 13.5px; line-height: 1.45; }
    .svc-gallery__points { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }
    .svc-gallery__points li { display: flex; align-items: flex-start; gap: 10px; border: 1px solid rgb(255 255 255 / .12); border-radius: 12px; background: rgb(8 36 26 / .5); padding: 9px 12px; color: rgb(255 255 255 / .9); font-size: 12.5px; line-height: 1.55; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .svc-gallery__check { display: inline-flex; width: 20px; height: 20px; flex: 0 0 auto; align-items: center; justify-content: center; margin-top: 1px; border-radius: 6px; background: var(--color-accent); color: #0d2b20; }
    .svc-gallery__check svg { width: 12px; height: 12px; }
    .svc-gallery__places { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px 8px; margin: 4px 0 0; padding: 0; list-style: none; }
    .svc-gallery__places li { display: flex; align-items: flex-start; gap: 7px; border: 1px solid rgb(255 255 255 / .12); border-radius: 10px; background: rgb(8 36 26 / .48); padding: 7px 10px; color: rgb(255 255 255 / .92); font-size: 12px; line-height: 1.4; -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
    .svc-gallery__places svg { width: 13px; height: 13px; flex: 0 0 auto; margin-top: 2px; color: #c4d600; }
    .svc-gallery__label { position: absolute; left: 50%; bottom: 26px; display: flex; flex-direction: column; align-items: center; gap: 10px; transform: translateX(-50%); opacity: 1; pointer-events: none; transition: opacity 300ms ease, transform 300ms ease; }
    .svc-gallery__item.is-active .svc-gallery__label { opacity: 0; transform: translateX(-50%) scale(.85); }
    .svc-gallery__vlabel { display: none; writing-mode: vertical-rl; white-space: nowrap; color: #fff; font-size: 15px; font-weight: 700; letter-spacing: .16em; line-height: 1; text-transform: uppercase; text-shadow: 0 1px 12px rgb(0 0 0 / .45); }
    .svc-gallery__num { color: #fff; font-size: 12px; font-weight: 700; letter-spacing: .14em; text-shadow: 0 1px 12px rgb(0 0 0 / .45); }
    @media (min-width: 961px) { .svc-gallery__vlabel { display: block; } .svc-gallery__num { display: none; } }

    @media (max-width: 960px) {
        .svc-gallery { flex-direction: column; height: auto; gap: 10px; }
        .svc-gallery__item { flex: none; height: 76px; border-radius: 18px; filter: brightness(.62); transition: filter .4s ease, height .5s cubic-bezier(.25, 1, .5, 1); }
        .svc-gallery__item:hover { filter: brightness(.72); }
        .svc-gallery__item.is-active { flex: none; height: auto; filter: brightness(1); }
        .svc-gallery__stage { position: relative; inset: auto; height: 100%; padding: 18px; }
        .svc-gallery__item.is-active .svc-gallery__stage { padding: 20px 18px; }
        .svc-gallery__active { max-height: none; opacity: 1; transform: none; transition: none; pointer-events: auto; }
        .svc-gallery__item:not(.is-active) .svc-gallery__active { display: none; }
        .svc-gallery__item.is-active .svc-gallery__label { display: none; }
        .svc-gallery__label { left: 18px; right: 18px; bottom: auto; top: 50%; flex-direction: row; align-items: center; justify-content: space-between; gap: 12px; transform: translateY(-50%); }
        .svc-gallery__vlabel { display: block; writing-mode: horizontal-tb; font-size: 12px; letter-spacing: .12em; }
        .svc-gallery__num { display: block; font-size: 12px; color: #c4d600; }
        .svc-gallery__title { font-size: clamp(1.7rem, 8vw, 2.3rem); }
        .svc-gallery__sub { font-size: 13px; }
    }
    @media (max-width: 480px) {
        .svc-gallery__places { grid-template-columns: minmax(0, 1fr); }
        .svc-gallery__chip { font-size: 10px; padding: 4px 9px; }
        .svc-gallery__points li { font-size: 12px; padding: 8px 10px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .svc-gallery__item, .svc-gallery__img, .svc-gallery__shade, .svc-gallery__active, .svc-gallery__label { transition: none !important; }
    }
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

@push('scripts')
<script>
    (() => {
        const gallery = document.querySelector('[data-svc-gallery]');
        if (!gallery) return;
        const items = [...gallery.querySelectorAll('[data-svc-item]')];
        if (!items.length) return;

        const setActive = (activeItem) => {
            items.forEach((item) => {
                const isCurrent = item === activeItem;
                item.classList.toggle('is-active', isCurrent);
                item.setAttribute('aria-expanded', isCurrent ? 'true' : 'false');
            });
        };

        const hoverFine = window.matchMedia('(hover: hover) and (pointer: fine)');
        const isVertical = () => window.matchMedia('(max-width: 960px)').matches;

        items.forEach((item, index) => {
            item.addEventListener('click', () => setActive(item));
            item.addEventListener('focus', () => setActive(item));
            if (hoverFine.matches) {
                item.addEventListener('mouseenter', () => setActive(item));
            }
            item.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    setActive(item);
                    return;
                }
                const forward = isVertical() ? 'ArrowDown' : 'ArrowRight';
                const backward = isVertical() ? 'ArrowUp' : 'ArrowLeft';
                if (event.key === forward || event.key === backward) {
                    event.preventDefault();
                    const next = items[(index + (event.key === forward ? 1 : -1) + items.length) % items.length];
                    setActive(next);
                    next.focus();
                }
            });
        });
    })();
</script>
@endpush

</x-layouts.main>
