<x-layouts.main :title="'Profil Perusahaan — PT. Zein Internasional (Zeintour)'" :company="$company">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/profil.css') }}?v={{ @filemtime(public_path('css/profil.css')) ?: '1' }}">
    @endpush

    @php
        $profileName = $company['name'] ?? 'PT. ZEIN INTERNASIONAL';
        $waNumber = preg_replace('/\D+/', '', (string) ($company['whatsapp'] ?? '6281222222562'));
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waDisplay = $company['whatsapp_formatted'] ?? '+62 812 2222 2562';
        $officeHours = $company['office_hours'] ?? 'Senin - Sabtu: 08.30 - 17.00 WIB';
        $officeHoursParts = array_map('trim', explode(':', $officeHours, 2));
        $waGeneralText = rawurlencode("Assalamu’alaikum, saya ingin konsultasi paket Umrah dan Haji Khusus Zeintour.");
    @endphp

    <div class="profil-tpl">

        {{-- Simbol & gradasi bersama --}}
        <svg class="pp-defs" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="pp-brass" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#f4fbc8"/>
                    <stop offset=".5" stop-color="#c4d600"/>
                    <stop offset="1" stop-color="#6f8a1e"/>
                </linearGradient>
            </defs>
        </svg>

        {{-- ═══════════════════════════════════════════════════════════
             1. HERO: PROFIL PERUSAHAAN
        ═══════════════════════════════════════════════════════════ --}}
        <section class="pp-hero">
            <div class="pp-wrap">
                <nav class="pp-crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">
                        <span class="inline-flex items-center gap-1.5">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                            </svg>
                            Beranda
                        </span>
                    </a>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                    <span aria-current="page">Profil Perusahaan</span>
                </nav>

                <div class="pp-hero__grid">
                    <div class="pp-hero__copy" data-reveal>
                        <p class="pp-eyebrow">Profil Perusahaan</p>
                        <h1 class="pp-title">PT. ZEIN<br>INTERNASIONAL</h1>

                        <p class="pp-lead pp-lead--ink">
                            {{ $company['about_summary'] ?? 'PT. ZEIN INTERNASIONAL (Zeintour) adalah salah satu perusahaan penyelenggara perjalanan Ibadah Umrah yang didirikan pada 19 Oktober 2012 di Bandung oleh H. Zenal Abidin, dengan motivasi membangun dua kebaikan (kebaikan dunia dan akhirat).' }}
                        </p>
                        <p class="pp-lead">
                            {{ $company['about_description'] ?? 'Berdasarkan motivasi tersebut, Zeintour bertekad untuk menjadi pelayan para tamu Allah SWT, memberikan kemudahan atas segala hal yang berkaitan dengan proses pelaksanaan ibadahnya, mulai dari persiapan keberangkatan, pelaksanaan ibadah di Tanah Suci, sampai kembali ke tanah air dengan ikhlas dan tawakal kepadaNya, agar semua rangkaian ibadahnya diterima Allah SWT.' }}
                        </p>

                        <div class="pp-legal">
                            <div class="pp-legal__item">
                                <span class="pp-legal__icon" aria-hidden="true">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                </span>
                                <span>
                                    <span class="pp-legal__label">Penyelenggara Perjalanan Ibadah Umrah (PPIU)</span>
                                    <span class="pp-legal__num">{{ $company['ppiu_number'] ?? $company['ppiu'] ?? 'IZIN KEMENAG RI NOMOR U.255 TAHUN 2020' }}</span>
                                </span>
                            </div>
                            <div class="pp-legal__item">
                                <span class="pp-legal__icon" aria-hidden="true">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5M4.5 21V10.5M3 21h18"/></svg>
                                </span>
                                <span>
                                    <span class="pp-legal__label">Penyelenggara Ibadah Haji Khusus (PIHK)</span>
                                    <span class="pp-legal__num">{{ $company['pihk_number'] ?? $company['pihk'] ?? 'IZIN KEMENAG RI NOMOR 599 TAHUN 2021' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pp-hero__media" data-reveal>
                        @php
                            $heroImg = !empty($profileHero?->thumbnail_url)
                                ? $profileHero->thumbnail_url
                                : ($company['hero_image_url'] ?? 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format,webp&fit=crop&w=800&q=75');
                            $heroTitle = $profileHero?->title ?? 'Gedung Kantor Pusat PT. Zein Internasional';
                        @endphp
                        <figure class="pp-hero__photo pp-cut">
                            <img src="{{ $heroImg }}" alt="{{ $heroTitle }}" width="900" height="700" loading="eager" decoding="async" fetchpriority="high">
                            <span class="pp-hero__chip">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                Izin Resmi Kemenag RI
                            </span>
                            <figcaption class="pp-hero__caption">
                                <span>
                                    <span class="pp-hero__caption-kicker">Kantor Pusat</span>
                                    <span class="pp-hero__caption-title">{{ $heroTitle }}</span>
                                </span>
                                <span class="pp-hero__pin" aria-hidden="true">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                </span>
                            </figcaption>
                        </figure>
                    </div>
                </div>

                <div class="pp-stats" data-reveal>
                    @foreach($company['stats'] ?? [] as $stat)
                        <div class="pp-stat">
                            <span class="pp-stat__num">{{ $stat['number'] }}{{ $stat['suffix'] ?? '' }}</span>
                            <span class="pp-stat__label">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             2. VISI & MISI
        ═══════════════════════════════════════════════════════════ --}}
        <section class="pp-section" id="visi-misi">
            <div class="pp-wrap">
                <div class="pp-visi__grid">
                    <div class="pp-visi__card pp-berpola" data-reveal>
                        <span class="pp-eyebrow pp-eyebrow--light">VISI ZEINTOUR</span>
                        <blockquote class="pp-visi__quote">
                            "{{ $company['visi'] ?? 'Menjadi penyelenggara Haji dan Umrah dengan pelayanan terbaik berbasis Al Qur\'an di Indonesia.' }}"
                        </blockquote>
                        <p class="pp-visi__note">
                            Komitmen kami dalam membimbing ibadah para tamu Allah SWT berlandaskan nilai-nilai murni Al-Qur'an dan Sunnah Rasulullah ﷺ.
                        </p>
                    </div>

                    <div class="pp-visi__side" data-reveal>
                        <h2 class="pp-h2">Misi Utama Pelayanan Ibadah</h2>

                        @php
                            $misiList = $company['misi'] ?? [
                                [
                                    'num' => '01',
                                    'desc' => 'Membantu para calon Jemaah Umrah/Haji dalam pelaksanaan ibadahnya agar benar dan sempurna untuk mencapai ibadah yang mabrur.',
                                ],
                                [
                                    'num' => '02',
                                    'desc' => 'Mengembangkan perusahaan penyelenggara perjalanan ibadah Umrah/Haji yang baik, serta menjadi pembimbing ibadah yang siqah dengan pelayanan prima.',
                                ],
                                [
                                    'num' => '03',
                                    'desc' => "Mengembangkan Ukhuwah Islamiyah, Silaturrahim dan kerja sama untuk mencapai kehidupan yang rahmatan lil 'alamin.",
                                ],
                            ];
                        @endphp

                        <div class="pp-misi-list">
                            @foreach($misiList as $idx => $misi)
                                @php
                                    $mNum = is_array($misi) && isset($misi['num']) ? $misi['num'] : sprintf('%02d', $idx + 1);
                                    $mDesc = is_array($misi) ? ($misi['desc'] ?? '') : $misi;
                                @endphp
                                <article class="pp-misi">
                                    <span class="pp-misi__num" aria-hidden="true">{{ $mNum }}</span>
                                    <p>{{ $mDesc }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             3. VIDEO PROFIL PERUSAHAAN
        ═══════════════════════════════════════════════════════════ --}}
        @php
            $videoEmbedUrl = $profileVideo?->embed_url ?? ($company['youtube_embed_url'] ?? null);
            $videoTitle = $profileVideo?->title ?? ($company['video_title'] ?? 'Profil PT. Zein Internasional');
            $videoCaption = $profileVideo?->caption ?? 'Saksikan komitmen dedikasi kami dalam melayani para tamu Allah menuju Baitullah dengan bimbingan ibadah yang mabrur.';
        @endphp
        @if(!empty($videoEmbedUrl))
            <section class="pp-section" id="video-profil">
                <div class="pp-wrap">
                    <div class="pp-video pp-berpola" data-reveal>
                        <div class="pp-video__copy">
                            <span class="pp-eyebrow pp-eyebrow--light">VIDEO PROFIL RESMI</span>
                            <h2 class="pp-h2 pp-h2--cream">{{ $videoTitle }}</h2>
                            <p>{{ $videoCaption }}</p>
                            <a href="https://www.youtube.com/@ZEINTV7" target="_blank" rel="noopener noreferrer" class="pp-link-arrow">
                                <span>Kunjungi Saluran YouTube Resmi (@ZEINTV7)</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <div class="pp-video__player" x-data="{ isPlaying: false }">
                            <template x-if="!isPlaying">
                                <div class="pp-video__thumb" @click="isPlaying = true">
                                    @php
                                        $videoThumb = $profileVideo?->thumbnail_url ?? (!empty($company['youtube_video_id']) ? "https://img.youtube.com/vi/{$company['youtube_video_id']}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=1280&q=75');
                                    @endphp
                                    <img src="{{ $videoThumb }}" alt="{{ $videoTitle }}" width="640" height="360" loading="lazy" decoding="async">
                                    <span class="pp-video__shade"></span>
                                    <button type="button" class="pp-video__play" aria-label="Putar video {{ $videoTitle }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                    </button>
                                    <span class="pp-video__hint">Klik untuk Memutar Video Profil</span>
                                </div>
                            </template>

                            <template x-if="isPlaying">
                                <iframe
                                    src="{{ $videoEmbedUrl }}{{ str_contains($videoEmbedUrl, '?') ? '&' : '?' }}autoplay=1&rel=0"
                                    title="{{ $videoTitle }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                ></iframe>
                            </template>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- ═══════════════════════════════════════════════════════════
             4. TUJUAN BERDIRINYA ZEINTOUR
        ═══════════════════════════════════════════════════════════ --}}
        <section class="pp-section" id="tujuan">
            <div class="pp-wrap">
                <div class="pp-section-head" data-reveal>
                    <span class="pp-eyebrow">TUJUAN PERUSAHAAN</span>
                    <h2 class="pp-h2">Tujuan Berdirinya Zeintour</h2>
                    <p class="pp-section-lead">Landasan niat dan arah pengembangan PT. Zein Internasional.</p>
                </div>

                @php
                    $tujuanList = $company['tujuan'] ?? [
                        [
                            'num' => '01',
                            'title' => 'Dua Kebaikan',
                            'desc' => 'Mengelola usaha penyelenggara perjalanan ibadah yang berdimensi dua kebaikan.',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Pendapatan Barokah',
                            'desc' => 'Menjadi salah satu sumber pendapatan yang barokah.',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Pengembangan Usaha',
                            'desc' => 'Menjadi pintu masuk untuk mengembangkan berbagai usaha lain yang berkaitan.',
                        ],
                    ];

                    $tujuanTitles = ['Dua Kebaikan', 'Pendapatan Barokah', 'Pengembangan Usaha'];
                    $tujuanIcons = ['heart', 'coins', 'growth'];
                @endphp

                <div class="pp-tujuan__grid" data-reveal-stagger="90">
                    @foreach($tujuanList as $idx => $tujuan)
                        @php
                            $tNum = is_array($tujuan) && isset($tujuan['num']) ? $tujuan['num'] : sprintf('%02d', $idx + 1);
                            $tDesc = is_array($tujuan) ? ($tujuan['desc'] ?? '') : $tujuan;
                            $tTitle = is_array($tujuan) && !empty($tujuan['title'])
                                ? $tujuan['title']
                                : ($tujuanTitles[$idx] ?? 'Tujuan ' . ($idx + 1));
                            $tIcon = $tujuanIcons[$idx] ?? 'growth';
                        @endphp
                        <article class="pp-tujuan__card" data-reveal-child>
                            <span class="pp-tujuan__num" aria-hidden="true">{{ $tNum }}</span>
                            <span class="pp-tujuan__icon" aria-hidden="true">
                                @if($tIcon === 'heart')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                                @elseif($tIcon === 'coins')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.75A.75.75 0 0 1 3 4.5h.75m-.75 0h-.75m3 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75"/></svg>
                                @else
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/></svg>
                                @endif
                            </span>
                            <h3>{{ $tTitle }}</h3>
                            <p>{{ $tDesc }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             5. KEUNGGULAN ZEINTOUR
        ═══════════════════════════════════════════════════════════ --}}
        <section class="pp-section" id="keunggulan">
            <div class="pp-wrap">
                <div class="pp-section-head" data-reveal>
                    <span class="pp-eyebrow">MENGAPA MEMILIH KAMI</span>
                    <h2 class="pp-h2">Keunggulan Zeintour</h2>
                    <p class="pp-section-lead">Standar keunggulan pelayanan yang kami persembahkan untuk kenyamanan ibadah Anda.</p>
                </div>

                @php
                    $keunggulanList = [
                        [
                            'icon' => 'currency',
                            'title' => 'Harga Paket Terjangkau',
                            'desc' => 'Harga paket relatif lebih murah dengan pelayanan terbaik.'
                        ],
                        [
                            'icon' => 'sliders',
                            'title' => 'Pilihan Paket Fleksibel',
                            'desc' => 'Disediakan pilihan paket sesuai dengan kemampuan/kebutuhan jamaah.'
                        ],
                        [
                            'icon' => 'kaaba',
                            'title' => 'Fasilitas Umrah Sunnah',
                            'desc' => 'Memfasilitasi jamaah untuk melakukan Umrah sunnah.'
                        ],
                        [
                            'icon' => 'bolt',
                            'title' => 'Fast Track Imigrasi',
                            'desc' => 'Layanan cepat imigrasi di bandara Soekarno Hatta.'
                        ],
                        [
                            'icon' => 'lounge',
                            'title' => 'Lounge Bandara',
                            'desc' => 'Di bandara disediakan lounge umrah.'
                        ],
                        [
                            'icon' => 'guide',
                            'title' => 'Pembimbing Profesional',
                            'desc' => 'Pembimbing yang profesional di bidangnya.'
                        ],
                    ];
                @endphp

                <div class="pp-adv__grid" data-reveal-stagger="70">
                    @foreach($keunggulanList as $keunggulan)
                        <article class="pp-adv" data-reveal-child>
                            <span class="pp-adv__icon" aria-hidden="true">
                                @if($keunggulan['icon'] === 'currency')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($keunggulan['icon'] === 'sliders')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/></svg>
                                @elseif($keunggulan['icon'] === 'kaaba')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 0c-3 0-5 2.2-5 5.5V21h10V9.5C17 6.2 15 4 12 4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 21v-4a2 2 0 0 1 4 0v4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 12v9m16-9v9M2 21h20"/></svg>
                                @elseif($keunggulan['icon'] === 'bolt')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                                @elseif($keunggulan['icon'] === 'lounge')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693l-1.57-.393m15.6 0a4.5 4.5 0 01-.2 1.408M4.2 15.3a4.5 4.5 0 00-.2 1.408M4 16.708V20.25a.75.75 0 00.75.75h14.5a.75.75 0 00.75-.75v-3.542M18.75 5.25v3.375"/></svg>
                                @elseif($keunggulan['icon'] === 'guide')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                @endif
                            </span>
                            <div>
                                <h3>{{ $keunggulan['title'] }}</h3>
                                <p>{{ $keunggulan['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════
             6. KONSULTASI & KONTAK (gaya "Masih ragu? Tanya dulu saja")
        ═══════════════════════════════════════════════════════════ --}}
        <section class="pp-contact" id="kontak">
            <div class="pp-wrap pp-contact__in">
                <div class="pp-contact__copy" data-reveal>
                    <h2 class="pp-contact__title">Siap Melangkah Menuju Baitullah Bersama Zeintour?</h2>
                    <p class="pp-contact__lead">
                        Hubungi konsultan ibadah kami untuk informasi jadwal manasik, ketersediaan seat, atau konsultasi paket Umrah dan Haji Khusus.
                    </p>

                    <form class="pp-tanya" data-pp-tanya>
                        <fieldset>
                            <legend>Mau tanya soal apa?</legend>
                            <label>
                                <input type="checkbox" value="jadwal dan harga" checked>
                                <span>Jadwal dan harga</span>
                            </label>
                            <label>
                                <input type="checkbox" value="jarak hotel">
                                <span>Jarak hotel</span>
                            </label>
                            <label>
                                <input type="checkbox" value="kamar untuk lansia">
                                <span>Kamar untuk lansia</span>
                            </label>
                            <label>
                                <input type="checkbox" value="dokumen dan vaksin">
                                <span>Dokumen dan vaksin</span>
                            </label>
                        </fieldset>

                        <output class="pp-tanya__pesan">
                            <small>Pesan yang terkirim</small>
                            <span data-pp-pesan>Assalamu’alaikum, saya mau tanya soal jadwal dan harga. Jumlah jamaah: ... orang. Rencana berangkat bulan: ...</span>
                        </output>

                        <div class="pp-contact__actions">
                            <a class="pp-btn pp-btn--lg" data-pp-kirim
                               href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode("Assalamu’alaikum, saya mau tanya soal jadwal dan harga. Jumlah jamaah: ... orang. Rencana berangkat bulan: ...") }}"
                               target="_blank" rel="noopener noreferrer">
                                <span>Konsultasi via WhatsApp</span>
                                <svg class="pp-btn__arr" viewBox="0 0 40 40" aria-hidden="true">
                                    <path class="pp-btn__bintang" d="m20 1.5 5.4 5.4h7.7v7.7L38.5 20l-5.4 5.4v7.7h-7.7L20 38.5l-5.4-5.4H6.9v-7.7L1.5 20l5.4-5.4V6.9h7.7z"/>
                                    <path class="pp-btn__ikon" d="M28.5 19.5a8.5 8.5 0 0 1-12.4 7L11.5 28l1.4-4.4a8.5 8.5 0 1 1 15.6-4.1z"/>
                                </svg>
                            </a>
                            <a class="pp-btn pp-btn--line pp-btn--lg" href="{{ route('paket') }}">
                                <span>Lihat Pilihan Paket</span>
                                <svg class="pp-btn__arr" viewBox="0 0 40 40" aria-hidden="true">
                                    <path class="pp-btn__bintang" d="m20 1.5 5.4 5.4h7.7v7.7L38.5 20l-5.4 5.4v7.7h-7.7L20 38.5l-5.4-5.4H6.9v-7.7L1.5 20l5.4-5.4V6.9h7.7z"/>
                                    <path class="pp-btn__ikon" d="M12.5 20h14.5M21 14l6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </form>

                    <a class="pp-contact__phone" href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer">
                        {{ $waDisplay }}
                    </a>

                    <dl class="pp-contact__list">
                        <div>
                            <dt>Kantor</dt>
                            <dd>
                                {{ $company['address_line1'] ?? 'Jl. Cihanjuang Kp. Karangsari No.15' }}<br>
                                {{ $company['address_line2'] ?? 'Parongpong Bandung Barat 40559' }}
                            </dd>
                        </div>
                        <div>
                            <dt>Jam layanan</dt>
                            <dd>
                                {{ $officeHoursParts[0] ?? $officeHours }}<br>
                                {{ $officeHoursParts[1] ?? '' }}
                            </dd>
                        </div>
                        <div>
                            <dt>Nama perusahaan</dt>
                            <dd>{{ $profileName }}</dd>
                        </div>
                        <div>
                            <dt>Rekening resmi</dt>
                            <dd>Hanya atas nama<br>{{ $profileName }}</dd>
                        </div>
                    </dl>
                </div>

                <figure class="pp-contact__photo pp-cut" data-reveal>
                    <img src="{{ asset('images/profil-kontak-baitullah.jpg') }}"
                         alt="Suasana Masjidil Haram dan Ka'bah dengan Menara Jam Makkah"
                         width="1200"
                         height="1800"
                         loading="lazy"
                         decoding="async">
                </figure>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            (function () {
                const form = document.querySelector('[data-pp-tanya]');
                if (!form) return;

                const nomor = @json($waNumber);
                const output = form.querySelector('[data-pp-pesan]');
                const tombolKirim = form.querySelector('[data-pp-kirim]');
                const penutup = 'Jumlah jamaah: ... orang. Rencana berangkat bulan: ...';

                const susunPesan = () => {
                    const topik = Array.from(form.querySelectorAll('input[type="checkbox"]:checked')).map((input) => input.value);
                    let pesan;

                    if (!topik.length) {
                        pesan = 'Assalamu’alaikum, saya mau tanya paket umroh. ' + penutup;
                    } else {
                        const daftar = topik.length > 1
                            ? topik.slice(0, -1).join(', ') + (topik.length > 2 ? ',' : '') + ' dan ' + topik[topik.length - 1]
                            : topik[0];
                        pesan = 'Assalamu’alaikum, saya mau tanya soal ' + daftar + '. ' + penutup;
                    }

                    if (output) output.textContent = pesan;
                    if (tombolKirim) tombolKirim.href = 'https://wa.me/' + nomor + '?text=' + encodeURIComponent(pesan);
                };

                form.addEventListener('change', susunPesan);
                susunPesan();
            })();

            // Tombol chat melayang disembunyikan saat CTA kontak sudah terlihat,
            // agar tidak menutupi tombol WhatsApp di dalam halaman.
            (function () {
                const wa = document.querySelector('.pp-wa');
                const contact = document.querySelector('.pp-contact');
                if (!wa || !contact || !('IntersectionObserver' in window)) return;
                new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        wa.classList.toggle('is-hidden', entry.isIntersecting);
                    });
                }, { rootMargin: '0px 0px -22% 0px' }).observe(contact);
            })();
        </script>
    @endpush

</x-layouts.main>
