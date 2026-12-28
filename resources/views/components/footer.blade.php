@props(['company' => null])

@php
    $phone = $company['whatsapp'] ?? '6281222222562';
    $phoneCall = $company['phone_call'] ?? '+6282121483337';
    $displayPhone = $company['phone'] ?? '+62 821 2148 3337';
    $displayWa = $company['whatsapp_formatted'] ?? '+62 812 2222 2562';
    $address = $company['address'] ?? 'Jl. Cihanjuang Kp. Karangsari No.15, Parongpong, Bandung Barat 40559';
    $mapsUrl = $company['maps_url'] ?? 'https://maps.app.goo.gl/tD2WzyGmeYhGFivSA';
    $fbUrl = $company['social_media']['facebook'] ?? 'https://id-id.facebook.com/PTZeinInternasional/';
    $ytUrl = $company['social_media']['youtube'] ?? 'https://www.youtube.com/@ZEINTV7';
    $igUrl = $company['social_media']['instagram'] ?? 'https://www.instagram.com/zeintour_official/';
@endphp

<footer class="bg-ink text-white">
    {{-- Closing action --}}
    <div class="border-b border-white/10">
        <div class="container-page flex flex-col gap-6 py-12 md:flex-row md:items-center md:justify-between md:py-14">
            <div>
                <p class="text-[11px] uppercase tracking-[0.16em] text-accent">Rencana keberangkatan</p>
                <h2 class="display-3 mt-2 max-w-[24ch] text-white">Bicarakan tanggal dan paket yang Anda inginkan.</h2>
            </div>
            <div class="flex flex-wrap items-center gap-5">
                <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20merencanakan%20keberangkatan"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-lg bg-accent text-ink hover:bg-gold-light">
                    WhatsApp {{ $displayWa }}
                </a>
                <a href="tel:{{ $phoneCall }}" class="link-arrow text-white">Telepon {{ $displayPhone }}</a>
            </div>
        </div>
    </div>

    <div class="container-page grid gap-10 py-14 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-4">
            <img src="{{ asset('images/logo-zein-white.webp') }}"
                 alt="PT. Zein Internasional"
                 width="160" height="66" loading="lazy" decoding="async"
                 class="h-9 w-auto object-contain">
            <p class="mt-4 max-w-sm text-[13px] leading-relaxed text-white/55">
                Penyelenggara Perjalanan Ibadah Umrah dan Haji Khusus resmi Kementerian Agama RI. Berangkat dari Bandung sejak 2012.
            </p>
            <div class="mt-5 flex items-center gap-2">
                <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Zein Tour" class="flex h-9 w-9 items-center justify-center rounded-md border border-white/15 text-white/65 transition-colors hover:border-white/40 hover:text-white">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.67 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.15-3.23 1.67-4.77 4.92-4.92C8.42 2.17 8.8 2.16 12 2.16Zm0 1.8c-3.15 0-3.5.01-4.74.07-2.4.11-3.52 1.24-3.63 3.63-.06 1.24-.07 1.6-.07 4.74s.01 3.5.07 4.74c.11 2.39 1.23 3.52 3.63 3.63 1.24.06 1.6.07 4.74.07s3.5-.01 4.74-.07c2.39-.11 3.52-1.24 3.63-3.63.06-1.24.07-1.6.07-4.74s-.01-3.5-.07-4.74c-.11-2.39-1.24-3.52-3.63-3.63-1.24-.06-1.6-.07-4.74-.07Zm0 3.06a4.98 4.98 0 1 1 0 9.96 4.98 4.98 0 0 1 0-9.96Zm0 1.8a3.18 3.18 0 1 0 0 6.36 3.18 3.18 0 0 0 0-6.36Zm5.2-2.05a1.16 1.16 0 1 1 0 2.32 1.16 1.16 0 0 1 0-2.32Z"/></svg>
                </a>
                <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube Zein TV" class="flex h-9 w-9 items-center justify-center rounded-md border border-white/15 text-white/65 transition-colors hover:border-white/40 hover:text-white">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81ZM9.55 15.57V8.43L15.82 12l-6.27 3.57Z"/></svg>
                </a>
                <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook PT. Zein Internasional" class="flex h-9 w-9 items-center justify-center rounded-md border border-white/15 text-white/65 transition-colors hover:border-white/40 hover:text-white">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.07C24 5.44 18.63.07 12 .07S0 5.44 0 12.07c0 5.99 4.39 10.95 10.13 11.85v-8.38H7.08v-3.47h3.05V9.43c0-3.01 1.79-4.67 4.53-4.67 1.31 0 2.68.24 2.68.24v2.95h-1.5c-1.5 0-1.96.93-1.96 1.87v2.25h3.33l-.53 3.47h-2.8v8.38C19.61 23.02 24 18.06 24 12.07Z"/></svg>
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <h3 class="text-[12px] font-semibold tracking-[0.08em] text-white">Navigasi</h3>
            <ul class="mt-4 space-y-2.5 text-[13px]">
                <li><a href="{{ route('home') }}" class="text-white/55 transition-colors hover:text-white">Beranda</a></li>
                <li><a href="{{ route('profil') }}" class="text-white/55 transition-colors hover:text-white">Profil perusahaan</a></li>
                <li><a href="{{ route('legalitas') }}" class="text-white/55 transition-colors hover:text-white">Legalitas</a></li>
                <li><a href="{{ route('paket') }}" class="text-white/55 transition-colors hover:text-white">Paket</a></li>
                <li><a href="{{ route('galeri') }}" class="text-white/55 transition-colors hover:text-white">Galeri</a></li>
                <li><a href="{{ route('kontak') }}" class="text-white/55 transition-colors hover:text-white">Kontak</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-[12px] font-semibold tracking-[0.08em] text-white">Kantor</h3>
            <address class="mt-4 space-y-3 text-[13px] not-italic text-white/55">
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="block leading-relaxed transition-colors hover:text-white">
                    {{ $address }}
                </a>
                <div class="space-y-1.5 pt-1">
                    <p><a href="tel:{{ $phoneCall }}" class="inline-flex items-center gap-2 transition-colors hover:text-white">
                        <svg class="h-3.5 w-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" d="M2.25 6.75c0 8.28 6.72 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.37c0-.52-.35-.97-.85-1.1l-4.42-1.1c-.44-.11-.9.05-1.18.42l-.97 1.29c-.28.38-.77.54-1.21.38a12.04 12.04 0 0 1-7.14-7.14c-.16-.44 0-.93.38-1.21l1.29-.97c.36-.27.53-.73.42-1.17L6.96 3.1a1.13 1.13 0 0 0-1.09-.85H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        {{ $displayPhone }}
                    </a></p>
                    <p><a href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 transition-colors hover:text-white">
                        <svg class="h-3.5 w-3.5 text-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M12.03 6.17a5.77 5.77 0 0 0-4.75 8.92l-.71 2.6 2.66-.7a5.77 5.77 0 1 0 2.8-10.82Zm3.39 8.18c-.14.4-.84.77-1.17.82-.31.05-.63.07-1.02-.05-.38-.13-.86-.29-1.49-.57a8.9 8.9 0 0 1-2.37-2.12c-.56-.75-.56-1.43-.56-1.43 0-.68.35-1.01.48-1.14.13-.14.28-.17.37-.17h.26c.09 0 .2-.03.31.24.12.28.4.96.43 1.03.03.07.06.15.01.24-.04.1-.07.15-.14.23-.07.08-.14.18-.2.24-.07.06-.15.14-.06.27.08.14.36.59.77.95.53.47.97.61 1.1.68.15.07.23.06.31-.03.09-.1.35-.4.44-.54.09-.14.18-.12.31-.07.13.05.8.38.94.45.14.07.23.1.26.16.04.06.04.34-.1.74Z"/></svg>
                        {{ $displayWa }}
                    </a></p>
                </div>
            </address>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-[12px] font-semibold tracking-[0.08em] text-white">Izin resmi</h3>
            <dl class="mt-4 border-t border-white/15 text-[13px]">
                <div class="flex items-baseline justify-between gap-3 border-b border-white/10 py-2.5">
                    <dt class="text-white/45">PPIU Kemenag</dt>
                    <dd class="num text-white/85">U.255 / 2020</dd>
                </div>
                <div class="flex items-baseline justify-between gap-3 border-b border-white/10 py-2.5">
                    <dt class="text-white/45">PIHK Kemenag</dt>
                    <dd class="num text-white/85">599 / 2021</dd>
                </div>
                <div class="flex items-baseline justify-between gap-3 py-2.5">
                    <dt class="text-white/45">Akreditasi</dt>
                    <dd class="text-accent">A · IMS-SPPIU</dd>
                </div>
            </dl>
            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-[12px]">
                <a href="{{ route('legalitas') }}" class="text-white/45 transition-colors hover:text-white">Kebijakan privasi</a>
                <a href="{{ route('legalitas') }}" class="text-white/45 transition-colors hover:text-white">Syarat &amp; ketentuan</a>
            </div>
        </div>
    </div>

    <div class="tpl-wordmark-wrap" aria-hidden="true">
        <span class="tpl-wordmark">ZEINTOUR</span>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-2 py-5 text-[11px] text-white/40 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} PT. Zein Internasional. Seluruh hak cipta dilindungi.</p>
            <p>Bandung Barat, Jawa Barat · Indonesia</p>
        </div>
    </div>
</footer>
