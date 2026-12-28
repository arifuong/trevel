<x-layouts.main :title="'Galeri Dokumentasi — PT. Zein Internasional'" :company="$company">
    @php
        $mediaItems = collect($galleries)->map(function ($item) {
            $isModel = $item instanceof \App\Models\Gallery;
            $type = $isModel ? $item->type : ($item['type'] ?? 'photo');
            $title = $isModel ? $item->title : ($item['title'] ?? 'Dokumentasi Jamaah');
            $description = $isModel ? ($item->caption ?? '') : ($item['caption'] ?? ($item['category'] ?? ''));
            $thumbnail = $isModel
                ? $item->thumbnail_url
                : ($item['thumbnail_url'] ?? ($item['thumb'] ?? ($item['url'] ?? '')));
            $source = $isModel
                ? ($type === 'video' ? $item->embed_url : $item->thumbnail_url)
                : ($item['embed_url'] ?? ($item['url'] ?? $thumbnail));

            return [
                'type' => $type === 'video' ? 'video' : 'image',
                'title' => $title,
                'description' => $description,
                'thumbnail' => $thumbnail,
                'source' => $source,
            ];
        })->values();
    @endphp

    <section class="bento-gallery">
        <div class="bento-gallery__container">
            <header class="bento-gallery__header">
                <h1>Galeri Bento Eksplorasi Visual</h1>
                <p>Koleksi momen ibadah dan kebersamaan jamaah. Klik media untuk melihat detail atau pratinjau interaktif.</p>
            </header>

            <div class="bento-gallery__grid" id="bento-grid">
                @foreach($mediaItems as $index => $item)
                    <button type="button"
                            class="bento-gallery__card"
                            data-gallery-index="{{ $index }}"
                            draggable="true"
                            aria-label="Lihat {{ $item['title'] }}">
                        <img src="{{ $item['thumbnail'] }}" alt="{{ $item['title'] }}" loading="lazy" decoding="async">
                        @if($item['type'] === 'video')
                            <span class="bento-gallery__video-badge" aria-label="Video">▶</span>
                        @endif
                        <span class="bento-gallery__caption">
                            <span class="bento-gallery__title">{{ $item['title'] }}</span>
                            @if($item['description'])
                                <span class="bento-gallery__description">{{ $item['description'] }}</span>
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bento-gallery__modal" id="gallery-modal" aria-hidden="true">
            <div class="bento-gallery__frame" role="dialog" aria-modal="true" aria-labelledby="modal-title">
                <button type="button" class="bento-gallery__close" id="close-modal-btn" aria-label="Tutup">×</button>
                <div class="bento-gallery__media-wrap">
                    <div class="bento-gallery__media" id="modal-media-content"></div>
                    <div class="bento-gallery__modal-copy">
                        <h2 id="modal-title"></h2>
                        <p id="modal-desc"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bento-gallery__dock" id="dock-wrapper" aria-label="Pilih media galeri">
            <div class="bento-gallery__dock-inner" id="dock-items-container">
                @foreach($mediaItems as $index => $item)
                    <button type="button" class="bento-gallery__dock-item" data-gallery-index="{{ $index }}" aria-label="Buka {{ $item['title'] }}">
                        <img src="{{ $item['thumbnail'] }}" alt="" loading="lazy">
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .bento-gallery {
                position: relative;
                min-height: calc(100svh - 6rem);
                padding: 2rem 1rem 7rem;
                overflow: clip;
                color: #0f172a;
                background: #f8fafc;
                selection-background-color: #0ea5e9;
            }
            .bento-gallery__container { width: 100%; max-width: 56rem; margin-inline: auto; }
            .bento-gallery__header { margin: 0 auto 2rem; max-width: 42rem; text-align: center; }
            .bento-gallery__header h1 {
                margin: 0;
                color: transparent;
                background: linear-gradient(90deg, #111827, #334155, #111827);
                background-clip: text;
                font-size: clamp(1.5rem, 4vw, 2.25rem);
                font-weight: 700;
                line-height: 1.2;
            }
            .bento-gallery__header p { margin: .5rem auto 0; max-width: 38rem; color: #4b5563; font-size: .9rem; line-height: 1.6; }
            .bento-gallery__grid {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                grid-auto-rows: 3.75rem;
                gap: .75rem;
            }
            .bento-gallery__card {
                position: relative;
                grid-column: span 1;
                grid-row: span 4;
                min-width: 0;
                overflow: hidden;
                padding: 0;
                border: 0;
                border-radius: .75rem;
                background: #e2e8f0;
                box-shadow: 0 1px 3px rgb(15 23 42 / .08);
                cursor: pointer;
                text-align: left;
                transition: transform 300ms ease, box-shadow 300ms ease;
            }
            .bento-gallery__card:nth-child(6n + 2), .bento-gallery__card:nth-child(6n + 3), .bento-gallery__card:nth-child(6n + 5) { grid-row: span 3; }
            .bento-gallery__card:nth-child(6n) { grid-row: span 2; }
            .bento-gallery__card:hover, .bento-gallery__card:focus-visible { z-index: 1; transform: scale(1.015); box-shadow: 0 10px 24px rgb(15 23 42 / .18); }
            .bento-gallery__card.is-dragging { opacity: .4; }
            .bento-gallery__card:focus-visible { outline: 3px solid #0ea5e9; outline-offset: 3px; }
            .bento-gallery__card > img { display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 500ms ease; }
            .bento-gallery__card:hover > img, .bento-gallery__card:focus-visible > img { transform: scale(1.05); }
            .bento-gallery__caption {
                position: absolute;
                inset: 0;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                padding: .8rem;
                background: linear-gradient(0deg, rgb(0 0 0 / .85), rgb(0 0 0 / .4) 40%, transparent);
                opacity: 0;
                transform: translateY(.5rem);
                transition: opacity 200ms ease, transform 200ms ease;
                pointer-events: none;
            }
            .bento-gallery__card:hover .bento-gallery__caption, .bento-gallery__card:focus-visible .bento-gallery__caption { opacity: 1; transform: translateY(0); }
            .bento-gallery__title { overflow: hidden; color: #fff; font-size: .85rem; font-weight: 600; line-height: 1.25; text-overflow: ellipsis; }
            .bento-gallery__description { display: -webkit-box; overflow: hidden; margin-top: .25rem; color: rgb(255 255 255 / .82); font-size: .7rem; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
            .bento-gallery__video-badge { position: absolute; top: .65rem; left: .65rem; display: grid; width: 2rem; height: 2rem; place-items: center; border: 1px solid rgb(255 255 255 / .2); border-radius: 999px; color: white; background: rgb(15 23 42 / .65); backdrop-filter: blur(8px); }
            .bento-gallery__modal { position: fixed; inset: 0; z-index: 80; display: flex; align-items: center; justify-content: center; padding: 1rem; background: rgb(0 0 0 / .4); backdrop-filter: blur(18px); opacity: 0; pointer-events: none; transition: opacity 250ms ease; }
            .bento-gallery__modal.is-open { opacity: 1; pointer-events: auto; }
            .bento-gallery__frame { position: relative; display: flex; width: min(100%, 64rem); height: min(90svh, 38.75rem); flex-direction: column; overflow: hidden; border: 1px solid rgb(255 255 255 / .1); border-radius: 1rem; background: rgb(3 7 18 / .92); box-shadow: 0 24px 80px rgb(0 0 0 / .35); transform: scale(.98); transition: transform 250ms ease; }
            .bento-gallery__modal.is-open .bento-gallery__frame { transform: scale(1); }
            .bento-gallery__close { position: absolute; top: .75rem; right: .75rem; z-index: 2; display: grid; width: 2.5rem; height: 2.5rem; place-items: center; border: 1px solid rgb(255 255 255 / .12); border-radius: 999px; color: white; background: rgb(255 255 255 / .1); font-size: 1.5rem; cursor: pointer; }
            .bento-gallery__media-wrap { position: relative; display: flex; flex: 1; align-items: center; justify-content: center; overflow: hidden; padding: 1rem; }
            .bento-gallery__media { position: relative; display: flex; width: min(100%, 50rem); max-height: 68svh; aspect-ratio: 16 / 9; align-items: center; justify-content: center; overflow: hidden; border: 1px solid rgb(255 255 255 / .1); border-radius: .75rem; background: rgb(0 0 0 / .5); }
            .bento-gallery__media img, .bento-gallery__media iframe { display: block; width: 100%; height: 100%; border: 0; object-fit: contain; }
            .bento-gallery__modal-copy { position: absolute; right: 1rem; bottom: 1rem; left: 1rem; padding: 2rem 1rem .75rem; color: white; background: linear-gradient(0deg, rgb(0 0 0 / .9), transparent); pointer-events: none; }
            .bento-gallery__modal-copy h2 { margin: 0; font-size: 1rem; font-weight: 600; }
            .bento-gallery__modal-copy p { margin: .25rem 0 0; max-width: 42rem; color: rgb(255 255 255 / .8); font-size: .8rem; }
            .bento-gallery__dock { position: fixed; z-index: 90; bottom: 1.25rem; left: 50%; touch-action: none; transform: translateX(-50%); cursor: grab; user-select: none; }
            .bento-gallery__dock:active { cursor: grabbing; }
            .bento-gallery__dock-inner { display: flex; align-items: center; gap: 0; padding: .5rem .75rem; border: 1px solid rgb(56 189 248 / .3); border-radius: 1rem; background: rgb(14 165 233 / .2); box-shadow: 0 15px 40px rgb(15 23 42 / .25); backdrop-filter: blur(24px); }
            .bento-gallery__dock-item { position: relative; width: 2.5rem; height: 2.5rem; flex: 0 0 auto; overflow: hidden; margin-left: -.5rem; padding: 0; border: 1px solid rgb(255 255 255 / .3); border-radius: .55rem; background: #0f172a; cursor: pointer; transition: transform 300ms ease, z-index 300ms ease; }
            .bento-gallery__dock-item:first-child { margin-left: 0; }
            .bento-gallery__dock-item:nth-child(even) { transform: rotate(12deg); }
            .bento-gallery__dock-item:nth-child(odd) { transform: rotate(-12deg); }
            .bento-gallery__dock-item:hover, .bento-gallery__dock-item.is-selected { z-index: 10; transform: translateY(-.5rem) scale(1.2) rotate(0); }
            .bento-gallery__dock-item.is-selected { outline: 2px solid white; }
            .bento-gallery__dock-item img { width: 100%; height: 100%; object-fit: cover; }
            @media (min-width: 640px) {
                .bento-gallery { padding-inline: 1.5rem; }
                .bento-gallery__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .bento-gallery__card:nth-child(6n + 1) { grid-column: span 2; grid-row: span 4; }
                .bento-gallery__card:nth-child(6n + 2) { grid-column: span 1; grid-row: span 3; }
                .bento-gallery__card:nth-child(6n + 3) { grid-column: span 1; grid-row: span 3; }
                .bento-gallery__card:nth-child(6n + 4) { grid-column: span 1; grid-row: span 4; }
                .bento-gallery__card:nth-child(6n + 5) { grid-column: span 2; grid-row: span 3; }
                .bento-gallery__card:nth-child(6n) { grid-column: span 1; grid-row: span 2; }
            }
            @media (min-width: 768px) { .bento-gallery__grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
            @media (max-width: 639px) {
                .bento-gallery__modal { padding: 0; }
                .bento-gallery__frame { width: 100%; height: 100%; border-radius: 0; }
                .bento-gallery__media-wrap { padding: .75rem; }
                .bento-gallery__dock-item { width: 2.25rem; height: 2.25rem; }
            }
            @media (prefers-reduced-motion: reduce) {
                .bento-gallery *, .bento-gallery *::before, .bento-gallery *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (() => {
                const items = @json($mediaItems);
                const modal = document.getElementById('gallery-modal');
                const media = document.getElementById('modal-media-content');
                const title = document.getElementById('modal-title');
                const desc = document.getElementById('modal-desc');
                const dock = document.getElementById('dock-wrapper');
                let dockItems = [...document.querySelectorAll('.bento-gallery__dock-item')];
                let activeIndex = null;
                let draggedIndex = null;

                const setItem = (index) => {
                    const item = items[index];
                    if (!item) return;
                    activeIndex = index;
                    title.textContent = item.title || '';
                    desc.textContent = item.description || '';
                    media.replaceChildren();

                    if (item.type === 'video') {
                        const frame = document.createElement('iframe');
                        frame.src = item.source;
                        frame.title = item.title || 'Video galeri';
                        frame.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                        frame.allowFullscreen = true;
                        media.appendChild(frame);
                    } else {
                        const image = document.createElement('img');
                        image.src = item.source;
                        image.alt = item.title || 'Foto galeri';
                        media.appendChild(image);
                    }

                    dockItems.forEach((button, buttonIndex) => button.classList.toggle('is-selected', buttonIndex === index));
                };

                const openModal = (index) => {
                    setItem(index);
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                };

                const closeModal = () => {
                    modal.classList.remove('is-open');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                    window.setTimeout(() => {
                        if (!modal.classList.contains('is-open')) media.replaceChildren();
                    }, 260);
                };

                document.querySelectorAll('[data-gallery-index]').forEach((button) => {
                    button.addEventListener('click', () => openModal(Number(button.dataset.galleryIndex)));
                });

                const grid = document.getElementById('bento-grid');
                const moveNode = (parent, from, to) => {
                    const children = [...parent.children];
                    const moved = children[from];
                    const target = children[to];
                    if (!moved || !target || from === to) return;
                    parent.insertBefore(moved, from < to ? target.nextSibling : target);
                };
                grid.addEventListener('dragstart', (event) => {
                    const card = event.target.closest('.bento-gallery__card');
                    if (!card) return;
                    draggedIndex = Number(card.dataset.galleryIndex);
                    card.classList.add('is-dragging');
                    event.dataTransfer.effectAllowed = 'move';
                });
                grid.addEventListener('dragend', (event) => {
                    event.target.closest('.bento-gallery__card')?.classList.remove('is-dragging');
                    draggedIndex = null;
                });
                grid.addEventListener('dragover', (event) => {
                    if (event.target.closest('.bento-gallery__card')) event.preventDefault();
                });
                grid.addEventListener('drop', (event) => {
                    const target = event.target.closest('.bento-gallery__card');
                    if (!target || draggedIndex === null) return;
                    event.preventDefault();
                    const targetIndex = Number(target.dataset.galleryIndex);
                    if (draggedIndex === targetIndex) return;
                    const [movedItem] = items.splice(draggedIndex, 1);
                    items.splice(targetIndex, 0, movedItem);
                    moveNode(grid, draggedIndex, targetIndex);
                    moveNode(document.getElementById('dock-items-container'), draggedIndex, targetIndex);
                    [...grid.children].forEach((card, index) => card.dataset.galleryIndex = index);
                    dockItems = [...document.querySelectorAll('.bento-gallery__dock-item')];
                    dockItems.forEach((button, index) => button.dataset.galleryIndex = index);
                });
                document.getElementById('close-modal-btn').addEventListener('click', closeModal);
                modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
                });

                let dragging = false;
                let startX = 0;
                let startY = 0;
                let offsetX = 0;
                let offsetY = 0;
                dock.addEventListener('pointerdown', (event) => {
                    if (event.target.closest('.bento-gallery__dock-item')) return;
                    dragging = true;
                    startX = event.clientX - offsetX;
                    startY = event.clientY - offsetY;
                    dock.setPointerCapture(event.pointerId);
                });
                dock.addEventListener('pointermove', (event) => {
                    if (!dragging) return;
                    offsetX = event.clientX - startX;
                    offsetY = event.clientY - startY;
                    dock.style.transform = `translate(calc(-50% + ${offsetX}px), ${offsetY}px)`;
                });
                const stopDragging = (event) => {
                    if (!dragging) return;
                    dragging = false;
                    if (dock.hasPointerCapture(event.pointerId)) dock.releasePointerCapture(event.pointerId);
                };
                dock.addEventListener('pointerup', stopDragging);
                dock.addEventListener('pointercancel', stopDragging);
            })();
        </script>
    @endpush
</x-layouts.main>
