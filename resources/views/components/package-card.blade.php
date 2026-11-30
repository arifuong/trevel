@props(['package', 'company' => null])

@php
    $thumbSrc = !empty($package['thumbnail']) 
        ? $package['thumbnail'] 
        : 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=600&q=75';

    $isLocalImg = str_contains($thumbSrc, '/img/');
    $baseImgUrl = strtok($thumbSrc, '?');

    $detailUrl = route('paket.detail', $package['slug']);

    // Promo badge determination
    $hasPromo = !empty($package['savings']) || !empty($package['discount']) || !empty($package['old_price']);
    $promoLabel = !empty($package['savings']) 
        ? (str_starts_with($package['savings'], 'Hemat') ? $package['savings'] : 'Hemat ' . $package['savings'])
        : (!empty($package['discount']) ? $package['discount'] : 'PROMO');
@endphp

{{-- COMPACT PACKAGE CARD (Marketplace-inspired, Zein Brand Identity) --}}
<div data-reveal-child class="group bg-white rounded-xl sm:rounded-2xl border border-[#E8EDE5] shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-300 ease-out flex flex-col justify-between h-full overflow-hidden relative">

    {{-- Seluruh area atas & gambar terbungkus link --}}
    <a href="{{ $detailUrl }}" class="flex flex-col flex-1 focus:outline-hidden" aria-label="{{ $package['name'] }}">

        {{-- 1. GAMBAR PAKET (Aspect Ratio 4:3, Full Width, Dominan) --}}
        <div class="relative w-full aspect-[4/3] overflow-hidden bg-[#EFF3EB] shrink-0">
            <img src="{{ $isLocalImg ? $baseImgUrl . '?w=600' : $thumbSrc }}" 
                 @if($isLocalImg)
                     srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
                     sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 280px"
                 @endif
                 alt="{{ $package['name'] }}" 
                 width="400"
                 height="300"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

            {{-- Badge Promo / Status di Atas Gambar --}}
            @if(!empty($package['is_sold_out']))
                <span class="absolute top-2 left-2 bg-red-600 text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-1.5 sm:px-2 py-0.5 rounded shadow-xs z-10">
                    Sold Out
                </span>
            @elseif($hasPromo)
                <span class="absolute top-2 left-2 bg-red-600 text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-1.5 sm:px-2 py-0.5 rounded shadow-xs z-10">
                    {{ $promoLabel }}
                </span>
            @elseif(!empty($package['badge']) && !in_array($package['badge'], ['Paling Diminati', 'Sold Out']))
                <span class="absolute top-2 left-2 bg-[#1B3B2B]/90 backdrop-blur-xs text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-wider px-1.5 sm:px-2 py-0.5 rounded shadow-xs z-10">
                    {{ $package['badge'] }}
                </span>
            @endif
        </div>

        {{-- 2. KONTEN KARTU COMPACT --}}
        <div class="p-2.5 sm:p-3.5 flex flex-col flex-1 justify-between">
            <div>
                {{-- Nama Paket (Line clamp 2, font tegas, min-height agar tinggi kartu sejajar) --}}
                <h3 class="text-xs sm:text-sm font-bold text-[#12271E] group-hover:text-[#1B3B2B] transition-colors leading-snug line-clamp-2 min-h-[2rem] sm:min-h-[2.5rem]">
                    {{ $package['name'] }}
                </h3>

                {{-- Harga Utama & Harga Coret (Jika ada) --}}
                <div class="mt-1.5">
                    @if(!empty($package['old_price']))
                        <div class="text-[10px] sm:text-xs text-zinc-400 line-through leading-none mb-0.5">
                            {{ $package['old_price'] }}
                        </div>
                    @endif
                    <div class="text-sm sm:text-base font-extrabold text-[#1B3B2B] tracking-tight leading-tight">
                        {{ $package['price_formatted'] }}
                    </div>
                </div>

                {{-- Info Ringkas (Durasi & Tanggal Keberangkatan) --}}
                <div class="mt-2 pt-2 border-t border-[#F0F4EE] flex items-center flex-wrap gap-1 text-[10px] sm:text-[11px] text-[#526057] font-medium leading-none">
                    @if(!empty($package['duration']))
                        <span class="inline-flex items-center gap-1 font-semibold text-[#2D4A3A]">
                            <svg class="w-3 h-3 text-[#1B3B2B] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
                            </svg>
                            <span>{{ $package['duration'] }}</span>
                        </span>
                    @endif

                    @if(!empty($package['departure_date']) && $package['departure_date'] !== '-')
                        <span class="text-zinc-300">•</span>
                        <span class="truncate">{{ $package['departure_date'] }}</span>
                    @endif
                </div>

                {{-- Hotel Ringkas (Jika Ada) --}}
                @if(!empty($package['hotel_makkah']))
                    <div class="mt-1 text-[10px] sm:text-[11px] text-zinc-500 truncate flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#1B3B2B] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <span class="truncate">{{ $package['hotel_makkah'] }}</span>
                    </div>
                @endif
            </div>

            {{-- 3. TOMBOL COMPACT (Lihat Detail) --}}
            <div class="mt-3">
                <div class="w-full py-1.5 sm:py-2 px-3 rounded-lg text-center text-[11px] sm:text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] group-hover:bg-[#1B3B2B] group-hover:text-white transition-all duration-200 flex items-center justify-center gap-1">
                    <span>Lihat Detail</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                    </svg>
                </div>
            </div>
        </div>

    </a>

</div>
