@props(['company' => null])

@php
    $phone = $company['whatsapp'] ?? '6281222222562';
@endphp

<section id="hero" class="relative isolate overflow-hidden bg-dark text-white">
    <div class="absolute inset-0 -z-10 overflow-hidden">
        <picture data-hero-backdrop class="block h-full w-full will-change-transform">
            <source type="image/webp"
                    srcset="{{ asset('images/hero-480.webp') }} 480w, {{ asset('images/hero-640.webp') }} 640w, {{ asset('images/hero-1200.webp') }} 1200w, {{ asset('images/hero-1920.webp') }} 1920w"
                    sizes="100vw">
            <img src="{{ asset('images/hero-1200.webp') }}"
                 alt="Suasana Masjidil Haram di Makkah"
                 width="1920" height="1080"
                 fetchpriority="high" decoding="async"
                 class="h-full w-full object-cover object-center saturate-[0.88]">
        </picture>
        <div class="absolute inset-0 bg-dark/65"></div>
    </div>

    <div class="container-page flex min-h-[min(86dvh,700px)] flex-col justify-end">
        <div class="grid items-end gap-10 pb-12 pt-16 lg:grid-cols-12 lg:pb-16 lg:pt-24">
            <div class="lg:col-span-8">
                <p class="hero-fade flex items-center gap-3 text-[11px] font-medium tracking-[0.14em] text-white/65 uppercase" style="--d: 80ms;">
                    <span class="h-px w-8 bg-accent"></span>
                    PT. Zein Internasional · Sejak 2012
                </p>

                <h1 class="hero-rise display-1 mt-5 max-w-[19ch] text-white" style="--d: 160ms;">
                    Umrah yang tenang, perjalanan yang pasti.
                </h1>

                <p class="hero-rise mt-5 max-w-[46ch] text-[15px] leading-relaxed text-white/75 sm:text-base" style="--d: 280ms;">
                    Penyelenggara resmi Kemenag RI. Bimbingan sesuai Sunnah, penerbangan langsung, dan hotel di ring 1 Masjidil Haram.
                </p>

                <div class="hero-rise mt-8 flex flex-wrap items-center gap-3" style="--d: 400ms;">
                    <a href="#paket" class="tpl-pill-btn bg-white text-ink hover:bg-sage">
                        <span>Lihat paket keberangkatan</span>
                        <span class="tpl-pill-arrow bg-primary text-white" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15 15 5m0 0H7m8 0v8"/></svg>
                        </span>
                    </a>
                    <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20konsultasi%20paket%20Umrah"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-lg border-white/30 text-white hover:border-white/60 hover:bg-white/10">
                        Konsultasi via WhatsApp
                    </a>
                </div>
            </div>

            <div class="hidden lg:col-span-4 lg:block">
                <dl class="hero-fade ml-auto w-full max-w-[17rem] border-t border-white/20" style="--d: 520ms;">
                    <div class="flex items-baseline justify-between gap-4 border-b border-white/15 py-3">
                        <dt class="text-[11px] uppercase tracking-[0.12em] text-white/45">Izin PPIU</dt>
                        <dd class="num text-[12px] font-medium text-white/90">U.255 / 2020</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4 border-b border-white/15 py-3">
                        <dt class="text-[11px] uppercase tracking-[0.12em] text-white/45">Izin PIHK</dt>
                        <dd class="num text-[12px] font-medium text-white/90">599 / 2021</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4 py-3">
                        <dt class="text-[11px] uppercase tracking-[0.12em] text-white/45">Akreditasi</dt>
                        <dd class="text-[12px] font-medium text-accent">A — IMS-SPPIU</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="grid border-t border-white/15 sm:grid-cols-3">
            <div class="flex items-start gap-3 py-5 sm:pr-8">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                <div>
                    <p class="text-[13px] font-medium text-white">Penerbangan langsung</p>
                    <p class="mt-0.5 text-[12px] text-white/55">Tanpa transit, jadwal terkonfirmasi</p>
                </div>
            </div>
            <div class="flex items-start gap-3 border-t border-white/10 py-5 sm:border-l sm:border-t-0 sm:px-8">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="currentColor" d="M8.5 8h31A2.5 2.5 0 0 1 42 10.5V13H6v-2.5A2.5 2.5 0 0 1 8.5 8ZM9 15h30v22H9zM5.5 37h37a1.5 1.5 0 0 1 0 3h-37a1.5 1.5 0 0 1 0-3Z"/>
                    <path fill="#fff" d="M14 18h6v5h-6zM22 18h6v5h-6zM30 18h5v5h-5zM14 26h6v5h-6zM22 26h6v5h-6zM30 26h5v5h-5z"/>
                    <path fill="#fff" d="M20.5 37v-4a3.5 3.5 0 0 1 7 0v4z"/>
                </svg>
                <div>
                    <p class="text-[13px] font-medium text-white">Hotel ring 1</p>
                    <p class="mt-0.5 text-[12px] text-white/55">Makkah dan Madinah</p>
                </div>
            </div>
            <div class="flex items-start gap-3 border-t border-white/10 py-5 sm:border-l sm:border-t-0 sm:pl-8">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.8.9.7a3 3 0 0 0 4.2 0 2.4 2.4 0 0 0 0-3.6A3.4 3.4 0 0 0 12 12a3.4 3.4 0 0 1-2-.7 2.4 2.4 0 0 1 0-3.6 3 3 0 0 1 4.2 0l.4.3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <div>
                    <p class="text-[13px] font-medium text-white">Pembimbing bersertifikat</p>
                    <p class="mt-0.5 text-[12px] text-white/55">Bimbingan ibadah sesuai Sunnah</p>
                </div>
            </div>
        </div>
    </div>
</section>
