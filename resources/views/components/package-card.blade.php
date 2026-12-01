@props(['package', 'company' => null])

@php
    $thumbSrc = !empty($package['thumbnail'])
        ? $package['thumbnail']
        : 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=600&q=75';

    $isLocalImg = str_contains($thumbSrc, '/img/');
    $baseImgUrl = strtok($thumbSrc, '?');
    $detailUrl = route('paket.detail', $package['slug']);

    $hasPromo = !empty($package['savings']) || !empty($package['discount']) || !empty($package['old_price']);
    $promoLabel = !empty($package['savings'])
        ? (str_starts_with($package['savings'], 'Hemat') ? $package['savings'] : 'Hemat ' . $package['savings'])
        : (!empty($package['discount']) ? $package['discount'] : 'Promo');
@endphp

<article data-reveal-child class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-border bg-white transition-[border-color,box-shadow,transform] duration-300 hover:-translate-y-0.5 hover:border-border-strong hover:shadow-md">
    <a href="{{ $detailUrl }}" class="flex flex-1 flex-col focus-visible:outline-none" aria-label="{{ $package['name'] }}">

        <div class="relative aspect-[4/3] w-full overflow-hidden bg-sage">
            <img src="{{ $isLocalImg ? $baseImgUrl . '?w=600' : $thumbSrc }}"
                 @if($isLocalImg)
                     srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
                     sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 300px"
                 @endif
                 alt="{{ $package['name'] }}"
                 width="400" height="300" loading="lazy" decoding="async"
                 class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">

            @if(!empty($package['is_sold_out']))
                <span class="absolute left-2.5 top-2.5 rounded-sm bg-status-danger px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-white">
                    Sold out
                </span>
            @elseif($hasPromo)
                <span class="absolute left-2.5 top-2.5 rounded-sm bg-accent px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-ink">
                    {{ $promoLabel }}
                </span>
            @elseif(!empty($package['badge']) && !in_array($package['badge'], ['Paling Diminati', 'Sold Out']))
                <span class="absolute left-2.5 top-2.5 rounded-sm bg-ink/90 px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-white backdrop-blur-sm">
                    {{ $package['badge'] }}
                </span>
            @endif
        </div>

        <div class="flex flex-1 flex-col p-3.5 sm:p-4">
            <div class="flex items-start justify-between gap-2">
                <h3 class="line-clamp-2 min-h-[2.5rem] font-display text-[13px] font-semibold leading-snug tracking-[-0.01em] text-ink transition-colors group-hover:text-primary sm:text-[14px]">
                    {{ $package['name'] }}
                </h3>
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-text-muted transition-transform duration-300 group-hover:translate-x-0.5 group-hover:text-primary" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h12m-5-5 5 5-5 5"/>
                </svg>
            </div>

            <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-text-muted">
                @if(!empty($package['duration']))
                    <span class="num">{{ $package['duration'] }}</span>
                @endif
                @if(!empty($package['departure_date']) && $package['departure_date'] !== '-')
                    @if(!empty($package['duration']))<span class="text-border-strong">·</span>@endif
                    <span class="truncate">{{ $package['departure_date'] }}</span>
                @endif
            </p>

            @if(!empty($package['hotel_makkah']))
                <p class="mt-1 truncate text-[11px] text-text-muted">
                    {{ $package['hotel_makkah'] }}@if(!empty($package['hotel_madinah'])) · {{ $package['hotel_madinah'] }}@endif
                </p>
            @endif

            <div class="mt-auto flex items-end justify-between gap-2 border-t border-border pt-3">
                <div>
                    @if(!empty($package['old_price']))
                        <span class="num block text-[10px] leading-none text-text-muted line-through">{{ $package['old_price'] }}</span>
                    @endif
                    <span class="num mt-1 block text-[15px] font-semibold leading-none tracking-tight text-primary">{{ $package['price_formatted'] }}</span>
                </div>
                <span class="mb-0.5 text-[10px] font-medium uppercase tracking-[0.08em] text-text-muted">Mulai</span>
            </div>
        </div>
    </a>
</article>
