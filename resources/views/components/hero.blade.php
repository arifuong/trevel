@props(['company' => null])

@php
    $phone = $company['whatsapp'] ?? '6281222222562';
@endphp

<section id="hero" class="relative isolate -mt-16 sm:-mt-24 overflow-hidden bg-white text-ink">
    {{-- Full-Bleed Atmospheric Hero Backdrop Ending Softly Above the Trust Strip --}}
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
        <picture data-hero-backdrop class="block h-full w-full will-change-transform">
            <source type="image/webp"
                    srcset="{{ asset('images/hero-480.webp') }} 480w, {{ asset('images/hero-640.webp') }} 640w, {{ asset('images/hero-1200.webp') }} 1200w, {{ asset('images/hero-1920.webp') }} 1920w"
                    sizes="100vw">
            <img src="{{ asset('images/hero-1200.webp') }}"
                 alt="Suasana Masjidil Haram di Makkah"
                 width="1920" height="1080"
                 fetchpriority="high" decoding="async"
                 class="h-full w-full object-cover object-[center_70%] saturate-[0.92]">
        </picture>

        {{-- Subtle top scrim so navbar stays crisp --}}
        <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-dark/65 to-transparent"></div>

        {{-- Soft directional scrim so white hero typography reads crisply over the mosque --}}
        <div class="absolute inset-0 bg-gradient-to-r from-dark/70 via-dark/35 to-dark/20"></div>

        {{-- Keep mosque clearly visible behind headline & buttons; fade to white cloud ONLY at the bottom edge --}}
        <div class="absolute inset-x-0 bottom-0 h-24 sm:h-28 bg-gradient-to-t from-white via-white/85 to-transparent"></div>

        {{-- Soft Organic Cloud Mist Blobs right along the bottom edge --}}
        <div class="absolute -left-16 -bottom-10 h-36 w-[55%] rounded-full bg-white/95 blur-2xl"></div>
        <div class="absolute -right-16 -bottom-10 h-40 w-[55%] rounded-full bg-white/95 blur-2xl"></div>
        <div class="absolute left-1/4 -bottom-12 h-32 w-[50%] rounded-full bg-white/90 blur-2xl"></div>
    </div>

    {{-- Clean Editorial Grid (High Contrast, Comfortable for Older Readers) --}}
    <div class="container-page relative z-10 pt-32 sm:pt-44 lg:pt-52 pb-6 sm:pb-10">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-10 items-start">
            {{-- Left Column: Main Headline, Description & Clear CTAs --}}
            <div class="lg:col-span-7 flex flex-col items-start gap-5 sm:gap-6">
                <h1 class="hero-rise font-display text-[2.5rem] sm:text-[3.5rem] lg:text-[4.25rem] font-extrabold tracking-[-0.03em] leading-[1.03] text-white max-w-[14ch] drop-shadow-[0_2px_18px_rgba(8,36,26,0.45)]" style="--d: 140ms;">
                    Umrah yang<br>
                    tenang,<br>
                    <span class="text-gold-light">perjalanan</span><br>
                    yang pasti.
                </h1>

                <p class="hero-rise text-[15px] sm:text-base font-medium leading-relaxed text-white/90 max-w-[48ch] drop-shadow-[0_1px_10px_rgba(8,36,26,0.45)]" style="--d: 240ms;">
                    Bimbingan ibadah sesuai Sunnah, penerbangan langsung tanpa transit, dan hotel ring 1 Masjidil Haram yang nyaman untuk seluruh keluarga termasuk orang tua.
                </p>

                <div class="hero-rise flex flex-wrap items-center gap-3 pt-1" style="--d: 340ms;">
                    <a href="#paket" class="group inline-flex h-12 items-center justify-center gap-3 rounded-full bg-white pl-6 pr-1.5 text-sm font-semibold text-dark shadow-md transition-all hover:shadow-lg active:scale-[0.98]">
                        <span>Lihat paket keberangkatan</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white transition-transform duration-300 group-hover:rotate-45">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 14L14 6M14 6H7.5M14 6V12.5"/></svg>
                        </span>
                    </a>
                    <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20konsultasi%20paket%20Umrah"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex h-12 items-center justify-center rounded-lg border border-white/35 bg-white/10 px-6 text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:border-white/60 hover:bg-white/20">
                        Konsultasi via WhatsApp
                    </a>
                </div>
            </div>

            {{-- Right Column: Tagline & Official Licenses --}}
            <div class="lg:col-span-4 lg:col-start-9 space-y-5 pt-2 lg:ml-auto lg:w-full">
                <p class="hero-fade flex items-center gap-3 text-[11px] font-bold tracking-[0.14em] text-gold-light uppercase drop-shadow-[0_1px_8px_rgba(8,36,26,0.5)]" style="--d: 80ms;">
                    <span class="h-px w-8 bg-gold-light"></span>
                    PT. Zein Internasional · Sejak 2012
                </p>

                <p class="text-sm sm:text-[15px] font-medium leading-relaxed text-white/90 max-w-xs drop-shadow-[0_1px_8px_rgba(8,36,26,0.5)]">
                    Penyelenggara Perjalanan Ibadah Umrah &amp; Haji Khusus resmi berizin Kemenag RI di Bandung Barat.
                </p>

                <dl class="hero-fade border-t border-white/25 max-w-xs" style="--d: 320ms;">
                    <div class="flex items-baseline justify-between gap-4 border-b border-white/20 py-2.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.1em] text-white/80">Izin PPIU</dt>
                        <dd class="num text-xs font-bold text-white">U.255 / 2020</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4 border-b border-white/20 py-2.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.1em] text-white/80">Izin PIHK</dt>
                        <dd class="num text-xs font-bold text-white">599 / 2021</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.1em] text-white/80">Akreditasi</dt>
                        <dd class="text-xs font-bold text-gold-light">A — IMS-SPPIU</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Bottom Trust Highlights Strip --}}
        <div class="mt-8 sm:mt-10 grid border-t border-border sm:grid-cols-3">
            <div class="flex items-start gap-3 py-4 sm:pr-8">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage text-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                </span>
                <div>
                    <p class="text-[13px] font-semibold text-ink">Penerbangan langsung</p>
                    <p class="mt-0.5 text-xs text-text-muted">Tanpa transit, jadwal terkonfirmasi</p>
                </div>
            </div>
            <div class="flex items-start gap-3 border-t border-border/70 py-4 sm:border-l sm:border-t-0 sm:px-8">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage text-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                </span>
                <div>
                    <p class="text-[13px] font-semibold text-ink">Hotel ring 1</p>
                    <p class="mt-0.5 text-xs text-text-muted">Dekat Masjidil Haram &amp; Nabawi</p>
                </div>
            </div>
            <div class="flex items-start gap-3 border-t border-border/70 py-4 sm:border-l sm:border-t-0 sm:pl-8">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sage text-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                </span>
                <div>
                    <p class="text-[13px] font-semibold text-ink">Pembimbing bersertifikat</p>
                    <p class="mt-0.5 text-xs text-text-muted">Bimbingan ibadah sesuai Sunnah</p>
                </div>
            </div>
        </div>
    </div>
</section>
