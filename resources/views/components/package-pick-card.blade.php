@props(['package', 'detailAction' => null])

@php
    $firstVariant = $package->variants->first();

    $thumb = $package->thumbnail;
    $isLocalImg = str_contains($thumb, '/img/');
    $baseImgUrl = strtok($thumb, '?');

    $nameBadgeClass = ($package->badge_color ?? '') === 'red'
        ? 'bg-status-danger text-white'
        : 'bg-accent text-ink';

    $durationLabel = $package->duration
        ? 'Mulai dari ' . \Illuminate\Support\Str::lower($package->duration) . ' hari'
        : '-';

    $airlineLabel = $firstVariant?->airlines_display ?: '-';
    $hotelLabel = $firstVariant?->hotelMakkah?->name ?: '-';
    $priceLabel = $package->lowest_price_formatted ?: '-';
    $description = $package->description ?: 'Perjalanan ibadah penuh kekhusyukan bersama PT. Zein Internasional dengan fasilitas terbaik.';
@endphp

<div role="button" tabindex="0"
        @keydown.enter.prevent.self="$el.click()"
        @keydown.space.prevent.self="$el.click()"
        {{ $attributes->merge(['class' => 'group relative flex h-full flex-col overflow-hidden rounded-xl border border-border bg-white text-left transition-all duration-200 hover:border-primary/60 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 cursor-pointer']) }}>
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-sage">
        <img src="{{ $isLocalImg ? $baseImgUrl . '?w=600' : $thumb }}"
             @if($isLocalImg)
                 srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
                 sizes="(max-width: 640px) 50vw, 300px"
             @endif
             alt="{{ $package->name }}"
             width="400" height="250" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
    </div>

    <div class="flex flex-1 flex-col p-3 sm:p-3.5">
        <span class="mb-2 block w-fit max-w-full rounded-md px-2 py-1 text-[11px] font-semibold leading-tight line-clamp-2 {{ $nameBadgeClass }}">
            {{ $package->name }}
        </span>

        <p class="line-clamp-2 text-[11px] leading-relaxed text-text-muted">
            {{ $description }}
        </p>

        @if($package->variants->isNotEmpty())
            <div class="mt-2 flex flex-wrap items-center gap-1">
                <span class="text-[10px] text-text-muted">Varian:</span>
                @foreach($package->variants as $variant)
                    <span class="rounded border border-border bg-white px-1.5 py-0.5 text-[10px] font-medium text-text-body">
                        {{ $variant->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="mt-2.5 space-y-1.5 text-[11px]">
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-text-muted">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.5"/></svg>
                    Durasi
                </span>
                <span class="min-w-0 truncate text-right text-ink">{{ $durationLabel }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-text-muted">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                    Maskapai
                </span>
                <span class="min-w-0 truncate text-right text-ink">{{ $airlineLabel }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-text-muted">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M15 21V11h2a2 2 0 012 2v8M8 9h1M8 13h1M8 17h1"/></svg>
                    Hotel
                </span>
                <span class="min-w-0 truncate text-right text-ink">{{ $hotelLabel }}</span>
            </div>
        </div>

        <div class="mt-auto flex items-end justify-between gap-2 border-t border-border pt-3">
            <span class="shrink-0 whitespace-nowrap text-[10px] text-text-muted">Mulai dari</span>
            <span class="flex min-w-0 flex-col items-end leading-none">
                @if($package->lowest_normal_price_formatted)
                    <span class="num mb-1 whitespace-nowrap text-[11px] font-medium text-text-muted line-through">{{ $package->lowest_normal_price_formatted }}</span>
                @endif
                <span class="num whitespace-nowrap text-[15px] font-semibold leading-none tracking-tight text-ink">{{ $priceLabel }}</span>
            </span>
        </div>

        @if($detailAction)
            <div class="mt-2 flex justify-end">
                <button type="button"
                        @click.stop="{{ $detailAction }}"
                        class="inline-flex items-center gap-1 text-[10px] font-semibold text-primary hover:text-primary-hover hover:underline underline-offset-2">
                    Lihat detail
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </button>
            </div>
        @endif
    </div>
</div>
