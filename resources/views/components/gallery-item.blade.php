@props(['item'])

@php
    $isModel = $item instanceof \App\Models\Gallery;

    $title = $isModel ? $item->title : ($item['title'] ?? '');
    $caption = $isModel ? $item->caption : ($item['caption'] ?? null);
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

    $clickHandler = $isVideo && $embedUrl 
        ? "openVideoModal('{$embedUrl}', '" . addslashes($title) . "')"
        : "openLightbox('{$fullUrl}', '" . addslashes($title) . "')";

    // Optimasi thumbnail responsif WebP untuk gambar lokal via /img/
    $isLocalImg = str_contains($imgSrc, '/img/');
    $baseImgUrl = strtok($imgSrc, '?');
    $displayThumb = $isLocalImg ? $baseImgUrl . '?w=480' : $imgSrc;
@endphp

<div data-reveal-child 
     class="group relative h-full flex flex-col justify-between bg-white rounded-xl sm:rounded-2xl overflow-hidden border border-[#E8EDE5] hover:border-[#1B3B2B]/40 shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 cursor-pointer"
     onclick="{{ $clickHandler }}"
     role="button"
     tabindex="0"
     aria-label="{{ $title ?: 'Lihat Foto Dokumentasi' }}">
    
    <!-- 1. Kontainer Gambar (Aspect Ratio 4:3 Konsisten & Object Cover) -->
    <div class="aspect-[4/3] w-full overflow-hidden bg-[#EFF3EB] relative">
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
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
        
        <!-- Overlay Halus saat Hover -->
        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>

        @if($isVideo)
            <!-- Tag Badge Video di Sudut Kiri Atas -->
            <div class="absolute top-2 left-2 z-10">
                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-red-600/90 text-white text-[9px] sm:text-[10px] font-bold tracking-wider uppercase shadow-xs backdrop-blur-xs">
                    <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <span>Video</span>
                </span>
            </div>

            <!-- Ikon Play Video di Tengah -->
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#1B3B2B]/90 text-white shadow-md flex items-center justify-center transform group-hover:scale-110 transition-all duration-300 border border-white/50 backdrop-blur-xs">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 fill-current ml-0.5" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            </div>
        @else
            <!-- Ikon Zoom di Tengah (Muncul saat hover) -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/90 text-[#1B3B2B] shadow-md flex items-center justify-center transform scale-75 group-hover:scale-100 opacity-0 group-hover:opacity-100 transition-all duration-300 border border-white/50 backdrop-blur-xs">
                    <svg class="w-3.5 h-3.5 fill-none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                    </svg>
                </div>
            </div>
        @endif
    </div>

    <!-- 2. Area Judul Singkat (Compact & Hemat Tempat) -->
    @if(!empty($title))
        <div class="p-2 sm:p-2.5 bg-white border-t border-[#F0F4EE]">
            <h3 class="font-sans text-[11px] sm:text-xs font-bold text-[#12271E] group-hover:text-[#1B3B2B] transition-colors truncate leading-tight">
                {{ $title }}
            </h3>
        </div>
    @endif
</div>
