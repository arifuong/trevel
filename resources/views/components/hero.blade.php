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
                    <a href="#paket" class="btn btn-lg bg-white text-ink hover:bg-sage">
                        Lihat paket keberangkatan
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10h12m-5-5 5 5-5 5"/></svg>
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
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.3 3.1A60 60 0 0 1 21.5 12 60 60 0 0 1 3.3 20.9L6 12Zm0 0h7.5"/></svg>
                <div>
                    <p class="text-[13px] font-medium text-white">Penerbangan langsung</p>
                    <p class="mt-0.5 text-[12px] text-white/55">Tanpa transit, jadwal terkonfirmasi</p>
                </div>
            </div>
            <div class="flex items-start gap-3 border-t border-white/10 py-5 sm:border-l sm:border-t-0 sm:px-8">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v16M16 9h2a2 2 0 0 1 2 2v10M9 7h2M9 11h2M9 15h2"/></svg>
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
