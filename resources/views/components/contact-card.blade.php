@props(['company' => null])

@php
    $phone = $company['phone'] ?? '+62821 2148 3337';
    $phoneCall = $company['phone_call'] ?? '+6282121483337';
    $whatsapp = $company['whatsapp'] ?? '6281222222562';
    $whatsappFormatted = $company['whatsapp_formatted'] ?? '+62812 2222 2562';
    $address = $company['address'] ?? 'Jl. Cihanjuang Kp. Karangsari No.15, Parongpong Bandung Barat 40559';
    $mapsUrl = $company['maps_url'] ?? 'https://maps.app.goo.gl/mbTWxdHMtDLWKu9k7';
    $officeHours = $company['office_hours'] ?? 'Senin - Sabtu: 08.30 - 17.00 WIB';
@endphp

<div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12">

    {{-- Informasi --}}
    <div data-reveal class="panel flex flex-col justify-between p-6 sm:p-8 lg:col-span-5">
        <div>
            <div class="flex items-center justify-between border-b border-border pb-4">
                <h3 class="font-display text-base font-semibold text-text-main">Informasi &amp; pendaftaran</h3>
                <span class="badge badge-success">Buka</span>
            </div>

            <dl class="mt-2">
                <div class="border-b border-border py-5">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Alamat kantor</dt>
                    <dd class="mt-2 text-sm font-medium leading-relaxed text-text-main">
                        {{ $address }}
                    </dd>
                    <dd class="mt-2">
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="link-arrow">
                            Buka di Google Maps
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </dd>
                </div>

                <div class="border-b border-border py-5">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Telepon &amp; WhatsApp</dt>
                    <dd class="mt-2 space-y-1 text-sm">
                        <a href="tel:{{ $phoneCall }}" class="block font-medium text-text-main transition-colors hover:text-primary">{{ $phone }}</a>
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="block font-medium text-text-main transition-colors hover:text-primary">{{ $whatsappFormatted }}</a>
                    </dd>
                    <dd class="mt-4">
                        <a href="https://wa.me/{{ $whatsapp }}?text=Assalamu%27alaikum,%20saya%20ingin%20konsultasi%20Umrah"
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-primary w-full">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.274.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.072.043.419-.101.824z"/></svg>
                            Chat konsultan
                        </a>
                    </dd>
                </div>

                <div class="py-5">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">Jam operasional</dt>
                    <dd class="mt-2 text-sm font-medium text-text-main">{{ $officeHours }}</dd>
                    <dd class="mt-1 text-xs text-text-muted">Konsultasi tatap muka dan pendaftaran langsung.</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Peta --}}
    <div data-reveal class="panel flex flex-col overflow-hidden lg:col-span-7">
        <div class="flex items-center justify-between gap-4 border-b border-border p-4 sm:p-5">
            <div class="min-w-0">
                <span class="block font-display text-sm font-semibold text-text-main">Peta lokasi kantor</span>
                <span class="mt-0.5 block truncate text-[11px] text-text-muted">{{ $address }}</span>
            </div>
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-[11px] font-semibold text-primary hover:underline">Buka peta</a>
        </div>
        <div class="relative min-h-[300px] w-full flex-1 bg-sage sm:min-h-[380px]">
            <iframe
                class="h-full w-full border-0"
                width="600"
                height="380"
                data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.464674681664!2d107.5670732!3d-6.8347714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e3f462bb1e29%3A0xe9ea0c354784a0ec!2sJl.%20Cihanjuang%20No.15%2C%20Cihanjuang%20Rahayu%2C%20Kec.%20Parongpong%2C%20Kabupaten%20Bandung%20Barat%2C%20Jawa%20Barat%2040559!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi kantor PT. Zein Internasional">
            </iframe>
        </div>
    </div>

</div>
