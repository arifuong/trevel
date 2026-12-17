@props(['package', 'company' => null, 'hideOnMobile' => false])

@php
    $displayClass = $hideOnMobile ? 'hidden lg:flex' : 'flex';
    $thumbSrc = !empty($package['thumbnail'])
        ? $package['thumbnail']
        : 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=600&q=75';

    $isLocalImg = str_contains($thumbSrc, '/img/');
    $baseImgUrl = strtok($thumbSrc, '?');
    $detailUrl = route('paket.detail', $package['slug']);

    $nameBadgeClass = ($package['badge_color'] ?? '') === 'red'
        ? 'bg-status-danger text-white'
        : 'bg-accent text-ink';

    $durationLabel = !empty($package['duration'])
        ? 'Mulai dari ' . \Illuminate\Support\Str::lower($package['duration'])
        : null;
@endphp

<article data-reveal-child class="group relative {{ $displayClass }} h-full flex-col overflow-hidden rounded-xl border border-border bg-white transition-[border-color,box-shadow,transform] duration-300 hover:-translate-y-0.5 hover:border-border-strong hover:shadow-md">
    <a href="{{ $detailUrl }}" class="flex flex-1 flex-col focus-visible:outline-none" aria-label="{{ $package['name'] }}">

        <div class="relative aspect-[16/10] w-full overflow-hidden bg-sage">
            <img src="{{ $isLocalImg ? $baseImgUrl . '?w=600' : $thumbSrc }}"
                 @if($isLocalImg)
                     srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
                     sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 300px"
                 @endif
                 alt="{{ $package['name'] }}"
                 width="400" height="250" loading="lazy" decoding="async"
                 class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">

            @if(!empty($package['is_sold_out']))
                <span class="absolute left-2.5 top-2.5 rounded-sm bg-status-danger px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-white">
                    Sold out
                </span>
            @endif
        </div>

        <div class="flex flex-1 flex-col p-3 sm:p-3.5">

            <span class="mb-2 block w-fit max-w-full rounded-md px-2 py-1 text-[11px] font-semibold leading-tight line-clamp-2 {{ $nameBadgeClass }}">
                {{ $package['name'] }}
            </span>

            <p class="line-clamp-2 text-[11px] leading-relaxed text-text-muted">
                {{ $package['description'] ?? $package['name'] }}
            </p>

            <div class="mt-2.5 space-y-1.5 text-[11px]">
                <div class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-1.5 text-text-muted">
                        <svg class="h-3.5 w-3.5 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Durasi
                    </span>
                    <span class="min-w-0 truncate text-right text-ink">{{ $durationLabel ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-1.5 text-text-muted">
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                        Maskapai
                    </span>
                    <span class="min-w-0 truncate text-right text-ink">{{ $package['airline'] ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-1.5 text-text-muted">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M15 21V11h2a2 2 0 012 2v8M8 9h1M8 13h1M8 17h1"/></svg>
                        Hotel
                    </span>
                    <span class="min-w-0 truncate text-right text-ink">{{ $package['hotel_makkah'] ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-auto flex items-end justify-between gap-2 border-t border-border pt-3">
                <span class="shrink-0 whitespace-nowrap text-[10px] text-text-muted">Mulai dari</span>
                <div class="min-w-0 text-right">
                    @if(!empty($package['old_price']))
                        <span class="num block whitespace-nowrap text-[10px] leading-none text-text-muted line-through">{{ $package['old_price'] }}</span>
                    @endif
                    <span class="num block whitespace-nowrap text-[15px] font-semibold leading-none tracking-tight text-ink">{{ $package['price_formatted'] }}</span>
                </div>
            </div>
        </div>
    </a>
</article>
