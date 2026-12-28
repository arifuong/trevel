@props(['item', 'bento' => false])

@php
    $isModel = $item instanceof \App\Models\Gallery;

    $title = $isModel ? $item->title : ($item['title'] ?? '');
    $meta = $isModel
        ? ($item->caption ?? '')
        : ($item['caption'] ?? ($item['category'] ?? ''));
    $type = $isModel ? $item->type : ($item['type'] ?? 'photo');

    // Standard high-quality WebP fallback image
    $fallbackImg = 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=600&q=75';

    // Resolusi sumber gambar thumbnail yang aman (baik Model maupun Array)
    $rawSrc = $isModel
        ? $item->thumbnail_url
        : ($item['thumbnail_url'] ?? ($item['thumb'] ?? ($item['url'] ?? $fallbackImg)));
    $imgSrc = !empty($rawSrc) ? $rawSrc : $fallbackImg;

    // Resolusi URL gambar ukuran penuh untuk modal lightbox
    $rawFull = $isModel
        ? $item->thumbnail_url
        : ($item['url'] ?? ($item['thumbnail_url'] ?? ($item['thumb'] ?? $imgSrc)));
    $fullUrl = !empty($rawFull) ? $rawFull : $imgSrc;

    $embedUrl = $isModel ? $item->embed_url : ($item['embed_url'] ?? null);

    // If type is video or embedUrl exists
    $isVideo = ($type === 'video') || !empty($embedUrl);

    // Optimasi thumbnail responsif WebP untuk gambar lokal via /img/
    $isLocalImg = str_contains($imgSrc, '/img/');
    $baseImgUrl = strtok($imgSrc, '?');
    $displayThumb = $isLocalImg ? $baseImgUrl . '?w=480' : $imgSrc;
@endphp

<button type="button"
        data-reveal-child
        class="gallery-item group relative block size-full overflow-hidden rounded-xl border border-border bg-sage cursor-pointer text-left transition-transform duration-300 hover:scale-[1.015] hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        data-title="{{ $title }}"
        data-meta="{{ $meta }}"
        @if($isVideo && $embedUrl)
            data-embed="{{ $embedUrl }}"
            onclick="openVideoModal(this.dataset.embed, this.dataset.title)"
        @else
            data-src="{{ $fullUrl }}"
            onclick="openGalleryDialog(this.dataset.src, this.dataset.title, this.dataset.meta)"
        @endif
        aria-label="{{ $title ?: 'Lihat Foto Dokumentasi' }}">

    <img src="{{ $displayThumb }}"
         @if($isLocalImg)
             srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
             sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 240px"
         @endif
         alt="{{ $title ?: 'Dokumentasi Jamaah PT. Zein Internasional' }}"
         width="400"
         height="300"
         loading="lazy"
         decoding="async"
         onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
         class="size-full object-cover transition-all duration-300">

    @if($bento)
        <span class="gallery-bento__caption pointer-events-none absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/85 via-black/25 to-transparent p-3 sm:p-4">
            <span class="line-clamp-2 text-left text-xs font-semibold leading-tight text-white drop-shadow sm:text-sm">{{ $title }}</span>
            @if($meta)
                <span class="mt-1 line-clamp-2 text-left text-[11px] text-white/80 drop-shadow sm:text-xs">{{ $meta }}</span>
            @endif
        </span>
    @endif

    @if($isVideo)
        <!-- Tag Badge Video di Sudut Kiri Atas -->
        <span class="absolute top-2 left-2 z-10 inline-flex items-center gap-1 rounded-md bg-status-danger/90 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white shadow-xs backdrop-blur-sm sm:text-[10px]">
            <svg class="size-2.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            <span>Video</span>
        </span>

        <!-- Ikon Play di Tengah (Muncul saat Hover) -->
        <span class="absolute inset-0 flex items-center justify-center bg-ink/0 opacity-0 transition-opacity duration-300 group-hover:bg-ink/10 group-hover:opacity-100">
            <span class="flex size-9 items-center justify-center rounded-md bg-white/90 text-ink shadow-sm">
                <svg class="size-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </span>
        </span>
    @else
        <!-- Overlay + Ikon Zoom di Tengah (Muncul saat Hover) -->
        <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-ink/0 opacity-0 transition-opacity duration-300 group-hover:bg-ink/10 group-hover:opacity-100">
            <span class="flex size-9 items-center justify-center rounded-md bg-white/90 text-ink shadow-sm">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                    <path d="M11 8v6"/>
                    <path d="M8 11h6"/>
                </svg>
            </span>
        </span>
    @endif
</button>
