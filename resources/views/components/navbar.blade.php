@props(['company' => null])

@php
    $currentRoute = request()->route()?->getName() ?? '';

    $isHome = $currentRoute === 'home';
    $isProfil = $currentRoute === 'profil';
    $isLegalitas = $currentRoute === 'legalitas';
    $isPaket = str_starts_with($currentRoute, 'paket');
    $isGaleri = $currentRoute === 'galeri';
    $isKontak = $currentRoute === 'kontak';

    $phone = $company['whatsapp'] ?? '6281222222562';

    $navItems = [
        ['title' => 'Beranda', 'url' => $isHome ? '#hero' : route('home'), 'is_active' => $isHome, 'section' => 'hero'],
        ['title' => 'Profil', 'url' => route('profil'), 'is_active' => $isProfil, 'section' => 'profil'],
        ['title' => 'Legalitas', 'url' => route('legalitas'), 'is_active' => $isLegalitas, 'section' => 'legalitas'],
        ['title' => 'Paket', 'url' => route('paket'), 'is_active' => $isPaket, 'section' => 'paket'],
        ['title' => 'Galeri', 'url' => route('galeri'), 'is_active' => $isGaleri, 'section' => 'galeri'],
        [
            'title' => 'Layanan',
            'is_active' => false,
            'section' => 'layanan',
            'children' => [
                ['title' => 'Skema pendaftaran', 'url' => $isHome ? '#skema-pendaftaran' : route('home') . '#skema-pendaftaran', 'is_active' => false, 'section' => 'skema-pendaftaran'],
                ['title' => 'Skema perjalanan', 'url' => $isHome ? '#skema-perjalanan' : route('home') . '#skema-perjalanan', 'is_active' => false, 'section' => 'skema-perjalanan'],
                ['title' => 'Layanan di Saudi', 'url' => $isHome ? '#layanan-saudi' : route('home') . '#layanan-saudi', 'is_active' => false, 'section' => 'layanan-saudi'],
                ['title' => 'Hak & syarat jamaah', 'url' => $isHome ? '#hak-jamaah' : route('home') . '#hak-jamaah', 'is_active' => false, 'section' => 'hak-jamaah'],
            ],
        ],
        ['title' => 'Kontak', 'url' => route('kontak'), 'is_active' => $isKontak, 'section' => 'kontak'],
    ];
@endphp

<header id="navbar"
        class="zein-hdr fixed inset-x-0 top-0 z-50"
        x-data="{ mobileOpen: false, scrolled: false, hidden: false }"
        x-init="let last = window.scrollY;
            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                scrolled = y > 10;
                if (y < 90 || mobileOpen) hidden = false;
                else if (y > last) hidden = true;
                else if (y < last - 2) hidden = false;
                last = y;
            }, { passive: true })"
        :class="{ 'is-solid': scrolled, 'is-hidden': hidden }"
        @close-mobile-menu.window="mobileOpen = false"
        @keydown.escape.window="mobileOpen = false">

    <div class="zein-hdr__in">
        {{-- Logo (kiri) --}}
        <a href="{{ route('home') }}" class="zein-hdr__logo" aria-label="Beranda PT. Zein Internasional">
            <img src="{{ asset('images/logo-zein.webp') }}"
                 alt="PT. Zein Internasional"
                 width="150" height="60"
                 class="zein-hdr__logo-img">
        </a>

        {{-- Navigasi utama (tengah) --}}
        <nav class="zein-hdr__nav" aria-label="Navigasi utama">
            @foreach($navItems as $item)
                @if(empty($item['children']))
                    <a href="{{ $item['url'] }}"
                       class="zh-link"
                       data-nav-item
                       data-scrollspy-link
                       data-section="{{ $item['section'] ?? ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                       data-active="{{ $item['is_active'] ? 'true' : 'false' }}">
                        {{ $item['title'] }}
                    </a>
                @else
                    <div class="zh-drop"
                         x-data="{ open: false }"
                         @mouseenter="open = true"
                         @mouseleave="open = false"
                         @click.outside="open = false"
                         @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                         @keydown.escape.stop="open = false; $refs.trigger.focus()">
                        <button type="button"
                                x-ref="trigger"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-controls="layanan-dropdown"
                                aria-expanded="false"
                                class="zh-link zh-drop__btn"
                                data-nav-item
                                data-scrollspy-link
                                data-section="layanan"
                                data-active="{{ $item['is_active'] ? 'true' : 'false' }}">
                            <span>{{ $item['title'] }}</span>
                            <svg class="zh-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 7.5 10 12.5 15 7.5" />
                            </svg>
                        </button>
                        <div id="layanan-dropdown" class="zh-drop__panel" x-show="open" x-cloak>
                            <ul class="zh-drop__grid">
                                @foreach($item['children'] as $child)
                                    @php
                                        $childDesc = match($child['title']) {
                                            'Skema pendaftaran' => 'Alur 7 tahap registrasi umrah',
                                            'Skema perjalanan' => 'Standar udara & bus syariah',
                                            'Layanan di Saudi' => 'Hotel, bimbingan & ziarah',
                                            default => 'Transparansi syarat jamaah',
                                        };
                                    @endphp
                                    <li>
                                        <a href="{{ $child['url'] }}"
                                           class="zh-drop__item"
                                           data-nav-item
                                           data-scrollspy-link
                                           data-section="{{ $child['section'] ?? ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}">
                                            <span class="zh-drop__title">{{ $child['title'] }}</span>
                                            <span class="zh-drop__desc">{{ $childDesc }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ $isHome ? '#skema-pendaftaran' : route('home') . '#skema-pendaftaran' }}" class="zh-drop__foot">
                                <span>Semua layanan &amp; alur pendaftaran</span>
                                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h12m-5-5 5 5-5 5"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endif
            @endforeach
        </nav>

        {{-- Tombol kanan (gaya template: line + solid pill) --}}
        <div class="zein-hdr__tools">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="zh-btn zh-btn--solid hidden sm:inline-flex">Panel admin</a>
                @elseif(auth()->user()->isAgen())
                    <a href="{{ route('agen.bookings.index') }}" class="zh-btn zh-btn--solid hidden sm:inline-flex">Portal agen</a>
                @else
                    <a href="{{ route('jamaah.dashboard') }}" class="zh-btn zh-btn--solid hidden sm:inline-flex">
                        <span class="zh-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        Portal saya
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="zh-btn zh-btn--line">Masuk</a>
                <a href="{{ route('register') }}" class="zh-btn zh-btn--solid">Daftar</a>
            @endauth

            <button type="button"
                    @click="mobileOpen = !mobileOpen; document.body.style.overflow = mobileOpen ? 'hidden' : ''"
                    class="zh-menu-btn"
                    :aria-expanded="mobileOpen ? 'true' : 'false'"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi">
                <svg x-show="!mobileOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 8h16M4 16h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Drawer mobile: panel turun dari header seperti nav template --}}
    <div id="mobile-nav-drawer"
         x-show="mobileOpen"
         x-cloak
         class="zein-hdr__drawer">
        <nav class="zein-hdr__drawer-nav" aria-label="Navigasi seluler">
            @foreach($navItems as $item)
                @if(empty($item['children']))
                    <a href="{{ $item['url'] }}"
                       class="zh-drawer-link"
                       data-nav-item
                       data-scrollspy-link
                       data-section="{{ $item['section'] ?? ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                       @click="mobileOpen = false; document.body.style.overflow = ''">
                        {{ $item['title'] }}
                    </a>
                @else
                    <span class="zh-drawer-label">{{ $item['title'] }}</span>
                    @foreach($item['children'] as $child)
                        <a href="{{ $child['url'] }}"
                           class="zh-drawer-sublink"
                           data-scrollspy-link
                           data-section="{{ $child['section'] ?? ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                           @click="mobileOpen = false; document.body.style.overflow = ''">
                            {{ $child['title'] }}
                        </a>
                    @endforeach
                @endif
            @endforeach
        </nav>

        <div class="zein-hdr__drawer-cta">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isAgen() ? route('agen.bookings.index') : route('jamaah.dashboard')) }}" class="zh-btn zh-btn--solid w-full !flex">
                    {{ auth()->user()->isAdmin() ? 'Buka panel admin' : (auth()->user()->isAgen() ? 'Buka portal agen' : 'Buka portal jamaah') }}
                </a>
            @else
                <a href="{{ route('login') }}" class="zh-btn zh-btn--line w-full !flex">Masuk</a>
                <a href="{{ route('register') }}" class="zh-btn zh-btn--solid w-full !flex">Daftar</a>
            @endauth
            <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20bertanya%20tentang%20paket%20Umrah"
               target="_blank" rel="noopener noreferrer"
               class="zh-btn zh-btn--line w-full !flex">
                Chat admin
            </a>
        </div>
    </div>
</header>
