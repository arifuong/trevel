@props(['company' => null])

@php
    $phone = $company['phone'] ?? '+62821 2148 3337';
    $phoneCall = $company['phone_call'] ?? '+6282121483337';
    $whatsapp = $company['whatsapp'] ?? '6281222222562';
    $whatsappFormatted = $company['whatsapp_formatted'] ?? '+62812 2222 2562';
    $address = $company['address'] ?? 'Jl. Cihanjuang Kp. Karangsari No.15, Parongpong Bandung Barat 40559';
    $mapsUrl = $company['maps_url'] ?? 'https://maps.app.goo.gl/tD2WzyGmeYhGFivSA';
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
                data-src="https://www.google.com/maps?q=-6.8522932,107.5689498&z=17&output=embed"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi kantor PT. Zein Internasional">
            </iframe>
        </div>
    </div>

</div>
