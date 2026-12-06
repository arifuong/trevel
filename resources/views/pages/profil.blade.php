<x-layouts.main :title="'Profil Perusahaan — PT. Zein Internasional (Zeintour)'" :company="$company">

    {{-- ═══════════════════════════════════════════════════════════════
         1. HEADER HALAMAN & PENGANTAR (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-white border-b border-border pt-8 pb-14 sm:pb-20">
        <div class="container-page">
            <x-breadcrumb :items="[['title' => 'Profil Perusahaan']]" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center mt-6">
                <div data-reveal class="lg:col-span-7 space-y-5 min-w-0">
                    <p class="eyebrow">Profil Perusahaan</p>
                    <h1 class="display-1 text-ink max-sm:text-[1.75rem]">
                        PT. ZEIN INTERNASIONAL
                    </h1>
                    
                    <p class="text-sm text-ink font-medium leading-relaxed">
                        {{ $company['about_summary'] ?? 'PT. ZEIN INTERNASIONAL (Zeintour) adalah salah satu perusahaan penyelenggara perjalanan Ibadah Umrah yang didirikan pada 19 Oktober 2012 di Bandung oleh H. Zenal Abidin, dengan motivasi membangun dua kebaikan (kebaikan dunia dan akhirat).' }}
                    </p>

                    <p class="text-sm text-text-body leading-relaxed">
                        {{ $company['about_description'] ?? 'Berdasarkan motivasi tersebut, Zeintour bertekad untuk menjadi pelayan para tamu Allah SWT, memberikan kemudahan atas segala hal yang berkaitan dengan proses pelaksanaan ibadahnya, mulai dari persiapan keberangkatan, pelaksanaan ibadah di Tanah Suci, sampai kembali ke tanah air dengan ikhlas dan tawakal kepadaNya, agar semua rangkaian ibadahnya diterima Allah SWT.' }}
                    </p>

                    <!-- Legalitas Izin Resmi -->
                    <div class="pt-2 grid grid-cols-1 gap-3">
                        <div class="group relative overflow-hidden bg-white rounded-2xl p-4 border border-border transition-all duration-300 hover:border-border-strong hover:shadow-md">
                            <svg aria-hidden="true" class="absolute -right-4 -bottom-4 w-20 h-20 text-primary/[0.06] transition-transform duration-500 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1.75 4.5 4.9v5.6c0 4.9 3.2 9.5 7.5 11.75 4.3-2.25 7.5-6.85 7.5-11.75V4.9L12 1.75Zm0 2.06 5.5 2.3v4.39c0 3.82-2.4 7.55-5.5 9.5-3.1-1.95-5.5-5.68-5.5-9.5V6.11l5.5-2.3Z"/></svg>
                            <div class="relative flex items-start gap-3">
                                <span class="w-9 h-9 shrink-0 rounded-xl bg-primary text-white grid place-items-center shadow-sm">
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block">Penyelenggara Perjalanan Ibadah Umrah (PPIU)</span>
                                    <span class="text-primary font-mono font-semibold num text-xs mt-1.5 block leading-relaxed">{{ $company['ppiu_number'] ?? $company['ppiu'] ?? 'IZIN KEMENAG RI NOMOR U.255 TAHUN 2020' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="group relative overflow-hidden bg-white rounded-2xl p-4 border border-border transition-all duration-300 hover:border-border-strong hover:shadow-md">
                            <svg aria-hidden="true" class="absolute -right-4 -bottom-4 w-20 h-20 text-primary/[0.06] transition-transform duration-500 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2c-3.6 0-6.5 2.9-6.5 6.5V21h13V8.5C18.5 4.9 15.6 2 12 2Zm-1.5 17v-2.25a1.5 1.5 0 0 1 3 0V19h-3Zm6.5 0h-1.75v-2.25a3 3 0 0 0-6 0V19H6V8.5C6 5.14 8.3 3.5 12 3.5s6 1.64 6 5V19Z"/></svg>
                            <div class="relative flex items-start gap-3">
                                <span class="w-9 h-9 shrink-0 rounded-xl bg-primary text-white grid place-items-center shadow-sm">
                                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5M4.5 21V10.5M3 21h18"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block">Penyelenggara Ibadah Haji Khusus (PIHK)</span>
                                    <span class="text-primary font-mono font-semibold num text-xs mt-1.5 block leading-relaxed">{{ $company['pihk_number'] ?? $company['pihk'] ?? 'IZIN KEMENAG RI NOMOR 599 TAHUN 2021' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-reveal class="lg:col-span-5">
                    @php
                        $heroImg = !empty($profileHero?->thumbnail_url)
                            ? $profileHero->thumbnail_url
                            : ($company['hero_image_url'] ?? 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format,webp&fit=crop&w=800&q=75');
                        $heroTitle = $profileHero?->title ?? 'Gedung Kantor Pusat PT. Zein Internasional';
                    @endphp
                    <div class="relative">
                        {{-- Bingkai sage bergeser untuk memberi kedalaman editorial --}}
                        <div aria-hidden="true" class="absolute -inset-2.5 sm:-inset-3 rounded-3xl border border-border bg-sage/70 rotate-[-1.5deg]"></div>

                        <div data-scroll-zoom class="relative rounded-3xl overflow-hidden border border-border shadow-lg bg-sage aspect-[4/3] sm:aspect-[16/11]">
                            <img src="{{ $heroImg }}"
                                 alt="{{ $heroTitle }}"
                                 width="800"
                                 height="600"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(8,36,26,.9) 0%, rgba(8,36,26,.45) 32%, rgba(8,36,26,0) 62%);"></div>

                            {{-- Chip legalitas di atas foto --}}
                            <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-1.5 shadow-sm backdrop-blur">
                                <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.1em] text-primary">Izin Resmi Kemenag RI</span>
                            </div>

                            {{-- Caption foto --}}
                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 flex items-end gap-3">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-accent">Kantor Pusat</span>
                                    <p class="mt-1 font-display text-sm sm:text-base font-semibold text-white leading-snug">{{ $heroTitle }}</p>
                                </div>
                                <span class="ml-auto shrink-0 w-9 h-9 rounded-full border border-white/30 bg-white/10 backdrop-blur grid place-items-center text-white">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Strip Statistik (Horizontal Row Rapi & Bersih) --}}
            <div data-reveal class="mt-14 pt-8 border-t border-border">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8">
                    @foreach($company['stats'] ?? [] as $stat)
                        <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5 min-w-0">
                            <span class="font-display text-3xl sm:text-4xl font-semibold num text-ink tracking-tight">
                                {{ $stat['number'] }}{{ $stat['suffix'] ?? '' }}
                            </span>
                            <span class="text-xs text-text-muted leading-tight">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. VISI & MISI ZEINTOUR (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section bg-white border-b border-border">
        <div class="container-page">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                
                {{-- Visi --}}
                <div data-reveal class="lg:col-span-5 panel p-7 sm:p-9 space-y-4">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-primary block">
                        VISI ZEINTOUR
                    </span>
                    <blockquote class="font-display text-xl sm:text-2xl font-semibold text-ink leading-snug italic">
                        "{{ $company['visi'] ?? 'Menjadi penyelenggara Haji dan Umrah dengan pelayanan terbaik berbasis Al Qur\'an di Indonesia.' }}"
                    </blockquote>
                    <p class="text-sm text-text-body leading-relaxed pt-2">
                        Komitmen kami dalam membimbing ibadah para tamu Allah SWT berlandaskan nilai-nilai murni Al-Qur'an dan Sunnah Rasulullah ﷺ.
                    </p>
                </div>

                {{-- Misi --}}
                <div data-reveal class="lg:col-span-7 space-y-6">
                    <div>
                        <h2 class="display-3 text-ink">
                            Misi Utama Pelayanan Ibadah
                        </h2>
                    </div>
                    
                    <div class="space-y-4">
                        @php
                            $misiList = $company['misi'] ?? [
                                [
                                    'num' => '01',
                                    'desc' => 'Membantu para calon Jemaah Umrah/Haji dalam pelaksanaan ibadahnya agar benar dan sempurna untuk mencapai ibadah yang mabrur.'
                                ],
                                [
                                    'num' => '02',
                                    'desc' => 'Mengembangkan perusahaan penyelenggara perjalanan ibadah Umrah/Haji yang baik, serta menjadi pembimbing ibadah yang siqah dengan pelayanan prima.'
                                ],
                                [
                                    'num' => '03',
                                    'desc' => "Mengembangkan Ukhuwah Islamiyah, Silaturrahim dan kerja sama untuk mencapai kehidupan yang rahmatan lil 'alamin."
                                ],
                            ];
                        @endphp

                        @foreach($misiList as $idx => $misi)
                            @php
                                $mNum = is_array($misi) && isset($misi['num']) ? $misi['num'] : sprintf('%02d', $idx + 1);
                                $mDesc = is_array($misi) ? ($misi['desc'] ?? '') : $misi;
                            @endphp
                            <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_6px_25px_rgba(0,0,0,0.06)] transition-all duration-300 flex items-start gap-4">
                                <span class="font-serif text-2xl sm:text-3xl font-extrabold text-primary/30 tracking-tighter leading-none shrink-0 pt-0.5" aria-hidden="true">
                                    {{ $mNum }}
                                </span>
                                <div class="flex-1">
                                    <p class="text-xs sm:text-sm text-ink font-medium leading-relaxed">{{ $mDesc }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         3. VIDEO PROFIL PERUSAHAAN (bg-dark)
    ═══════════════════════════════════════════════════════════════ --}}
    @php
        $videoEmbedUrl = $profileVideo?->embed_url ?? ($company['youtube_embed_url'] ?? null);
        $videoTitle = $profileVideo?->title ?? ($company['video_title'] ?? 'Profil PT. Zein Internasional');
        $videoCaption = $profileVideo?->caption ?? 'Saksikan komitmen dedikasi kami dalam melayani para tamu Allah menuju Baitullah dengan bimbingan ibadah yang mabrur.';
    @endphp
    @if(!empty($videoEmbedUrl))
    <section class="py-16 sm:py-24 bg-dark text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div data-reveal class="lg:col-span-5 space-y-4">
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.25em] text-accent block">
                        VIDEO PROFIL RESMI
                    </span>
                    <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight">
                        {{ $videoTitle }}
                    </h2>
                    <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                        {{ $videoCaption }}
                    </p>
                    <div class="pt-2">
                        <a href="https://www.youtube.com/@ZEINTV7" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-semibold text-accent hover:text-accent transition-colors">
                            <span>Kunjungi Saluran YouTube Resmi (@ZEINTV7)</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <div data-reveal class="lg:col-span-7">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/15 aspect-video bg-black"
                         x-data="{ isPlaying: false }">
                        <template x-if="!isPlaying">
                            <div class="relative w-full h-full group cursor-pointer"
                                 @click="isPlaying = true">
                                @php
                                    $videoThumb = $profileVideo?->thumbnail_url ?? (!empty($company['youtube_video_id']) ? "https://img.youtube.com/vi/{$company['youtube_video_id']}/hqdefault.jpg" : 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=1280&q=75');
                                @endphp
                                <img src="{{ $videoThumb }}" 
                                     alt="{{ $videoTitle }}" 
                                     width="640" 
                                     height="360" 
                                     loading="lazy" 
                                     decoding="async" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                
                                <div class="absolute inset-0 bg-black/45 group-hover:bg-black/30 transition-colors"></div>

                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <button type="button" 
                                            class="w-16 h-16 sm:w-18 sm:h-18 rounded-full bg-status-danger/90 text-white flex items-center justify-center shadow-2xl group-hover:scale-110 group-hover:bg-status-danger active:scale-95 transition-all duration-300 border-2 border-white/60 backdrop-blur-xs focus:outline-none cursor-pointer"
                                            aria-label="Putar video {{ $videoTitle }}">
                                        <svg class="w-7 h-7 sm:w-8 sm:h-8 fill-current ml-1" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="absolute bottom-4 inset-x-4 flex items-center justify-center pointer-events-none z-10">
                                    <span class="text-xs font-semibold text-white/90 bg-black/50 px-3.5 py-1 rounded-full backdrop-blur-xs border border-white/10">
                                        Klik untuk Memutar Video Profil
                                    </span>
                                </div>
                            </div>
                        </template>
                        
                        <template x-if="isPlaying">
                            <iframe
                                src="{{ $videoEmbedUrl }}{{ str_contains($videoEmbedUrl, '?') ? '&' : '?' }}autoplay=1&rel=0"
                                title="{{ $videoTitle }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                                class="w-full h-full rounded-3xl"
                            ></iframe>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         4. TUJUAN BERDIRINYA ZEINTOUR (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="py-20 sm:py-28 bg-white border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.25em] text-primary block mb-2">
                    TUJUAN PERUSAHAAN
                </span>
                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-ink tracking-tight">
                    Tujuan Berdirinya Zeintour
                </h2>
                <p class="text-xs sm:text-sm text-text-body mt-3 leading-relaxed">
                    Landasan niat dan arah pengembangan PT. Zein Internasional.
                </p>
            </div>

            <div data-reveal-stagger="90" class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                @php
                    $tujuanList = $company['tujuan'] ?? [
                        [
                            'num' => '01',
                            'title' => 'Dua Kebaikan',
                            'desc' => 'Mengelola usaha penyelenggara perjalanan ibadah yang berdimensi dua kebaikan.'
                        ],
                        [
                            'num' => '02',
                            'title' => 'Pendapatan Barokah',
                            'desc' => 'Menjadi salah satu sumber pendapatan yang barokah.'
                        ],
                        [
                            'num' => '03',
                            'title' => 'Pengembangan Usaha',
                            'desc' => 'Menjadi pintu masuk untuk mengembangkan berbagai usaha lain yang berkaitan.'
                        ],
                    ];

                    // Judul ringkas pendukung; data utama tetap berasal dari $company['tujuan'].
                    $tujuanTitles = ['Dua Kebaikan', 'Pendapatan Barokah', 'Pengembangan Usaha'];
                    $tujuanIcons = ['heart', 'coins', 'growth'];
                @endphp

                @foreach($tujuanList as $idx => $tujuan)
                    @php
                        $tNum = is_array($tujuan) && isset($tujuan['num']) ? $tujuan['num'] : sprintf('%02d', $idx + 1);
                        $tDesc = is_array($tujuan) ? ($tujuan['desc'] ?? '') : $tujuan;
                        $tTitle = is_array($tujuan) && !empty($tujuan['title'])
                            ? $tujuan['title']
                            : ($tujuanTitles[$idx] ?? 'Tujuan ' . ($idx + 1));
                        $tIcon = $tujuanIcons[$idx] ?? 'growth';
                    @endphp
                    <div data-reveal-child class="group relative overflow-hidden bg-white rounded-3xl p-6 sm:p-8 border border-border shadow-[0_4px_20px_rgba(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1 hover:border-border-strong hover:shadow-lg">
                        {{-- Angka besar sebagai penanda urutan --}}
                        <span aria-hidden="true" class="pointer-events-none absolute -right-2 -top-5 font-display text-[5.5rem] font-bold leading-none text-sage select-none transition-colors duration-300 group-hover:text-primary-light">
                            {{ $tNum }}
                        </span>

                        <div class="relative flex flex-col h-full">
                            <span class="w-11 h-11 rounded-2xl bg-sage text-primary grid place-items-center mb-5 transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                                @if($tIcon === 'heart')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                                @elseif($tIcon === 'coins')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.75A.75.75 0 0 1 3 4.5h.75m-.75 0h-.75m3 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75m0 0v2.25m0-2.25h3.75m0 0h.75m-.75 0h-.75"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/></svg>
                                @endif
                            </span>

                            <h3 class="font-display text-base sm:text-lg font-semibold text-ink tracking-tight">{{ $tTitle }}</h3>
                            <p class="mt-2 text-xs sm:text-sm text-text-body leading-relaxed">{{ $tDesc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         5. KEUNGGULAN ZEINTOUR (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="py-20 sm:py-28 bg-white border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.25em] text-primary block mb-2">
                    MENGAPA MEMILIH KAMI
                </span>
                <h2 class="font-serif text-2xl sm:text-4xl font-bold text-ink tracking-tight">
                    Keunggulan Zeintour
                </h2>
                <p class="text-xs sm:text-sm text-text-body mt-3 leading-relaxed">
                    Standar keunggulan pelayanan yang kami persembahkan untuk kenyamanan ibadah Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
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

                @foreach($keunggulanList as $keunggulan)
                    <div data-reveal-child class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_6px_25px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-2xl bg-primary-light text-primary flex items-center justify-center mb-4">
                                @if($keunggulan['icon'] === 'currency')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                @elseif($keunggulan['icon'] === 'sliders')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                                @elseif($keunggulan['icon'] === 'kaaba')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 0c-3 0-5 2.2-5 5.5V21h10V9.5C17 6.2 15 4 12 4z" /><path stroke-linecap="round" stroke-linejoin="round" d="M10 21v-4a2 2 0 0 1 4 0v4" /><path stroke-linecap="round" stroke-linejoin="round" d="M4 12v9m16-9v9M2 21h20" /></svg>
                                @elseif($keunggulan['icon'] === 'bolt')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                                @elseif($keunggulan['icon'] === 'lounge')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693l-1.57-.393m15.6 0a4.5 4.5 0 01-.2 1.408M4.2 15.3a4.5 4.5 0 00-.2 1.408M4 16.708V20.25a.75.75 0 00.75.75h14.5a.75.75 0 00.75-.75v-3.542" /></svg>
                                @elseif($keunggulan['icon'] === 'guide')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                @endif
                            </div>
                            <h3 class="font-serif text-base font-bold text-ink mb-2">{{ $keunggulan['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-text-body leading-relaxed">{{ $keunggulan['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         6. BANNER AJAKAN KONSULTASI (bg-ink)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="py-20 bg-ink text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="display-2 text-white">
                Siap Melangkah Menuju Baitullah Bersama Zeintour?
            </h2>
            <p class="text-sm text-white/75 leading-relaxed max-w-2xl mx-auto">
                Hubungi konsultan ibadah kami untuk informasi jadwal manasik, ketersediaan seat, atau konsultasi paket Umrah dan Haji Khusus.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="{{ route('paket') }}" class="btn btn-lg bg-white text-ink hover:bg-sage w-full sm:w-auto">
                    Lihat Pilihan Paket
                </a>
                <a href="https://wa.me/{{ $company['whatsapp'] ?? '6281222222562' }}?text=Assalamu%27alaikum,%20saya%20ingin%20konsultasi%20paket%20Umrah%20Zeintour"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 rounded-full text-xs sm:text-sm font-medium text-white bg-white/10 hover:bg-white/20 border border-white/30 transition-colors">
                    Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </section>

</x-layouts.main>
