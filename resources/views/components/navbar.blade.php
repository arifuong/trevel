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
        class="hdr-shell fixed inset-x-0 top-0 z-50 border-b border-border/70 bg-white/90 backdrop-blur-lg"
        x-data="{ mobileOpen: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 10; window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 }, { passive: true })"
        :class="{ 'is-scrolled bg-white/95 border-border': scrolled }"
        @close-mobile-menu.window="mobileOpen = false"
        @keydown.escape.window="mobileOpen = false">

    {{-- Primary navigation --}}
    <div class="w-full">
        <div class="container-page flex h-14 items-center justify-between gap-4">
            <div class="flex items-center gap-5 min-w-0">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center rounded-md p-1.5 transition-colors hover:bg-sage" aria-label="Beranda PT. Zein Internasional">
                    <img src="{{ asset('images/logo-zein.webp') }}"
                         alt="PT. Zein Internasional"
                         width="150" height="60"
                         class="h-7 w-auto object-contain sm:h-8">
                </a>

                <nav class="hidden items-center space-x-1 lg:flex" aria-label="Navigasi utama">
                    @foreach($navItems as $item)
                        @if(empty($item['children']))
                            <a href="{{ $item['url'] }}"
                               data-nav-item
                               data-scrollspy-link
                               data-section="{{ $item['section'] ?? ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                               data-active="{{ $item['is_active'] ? 'true' : 'false' }}"
                               class="nav-link rounded-md px-3 py-1.5 text-sm font-medium transition-colors hover:bg-sage hover:text-ink">
                                {{ $item['title'] }}
                            </a>
                        @else
                            <div class="hdr-dropdown-wrapper"
                                 x-data="{ open: false }"
                                 @mouseenter="open = true"
                                 @mouseleave="open = false"
                                 @click.outside="open = false"
                                 @focusout="if (!$el.contains($event.relatedTarget)) open = false"
                                 @keydown.escape.stop="open = false; $refs.trigger.focus()">
                                <button type="button"
                                        x-ref="trigger"
                                        @click="open = true"
                                        :aria-expanded="open.toString()"
                                        aria-controls="layanan-dropdown"
                                        data-nav-item
                                        data-scrollspy-link
                                        data-section="layanan"
                                        data-active="{{ $item['is_active'] ? 'true' : 'false' }}"
                                        class="nav-link inline-flex h-9 w-max items-center justify-center rounded-md bg-transparent px-3 py-1.5 text-sm font-medium transition-colors hover:bg-sage hover:text-ink cursor-pointer"
                                        aria-expanded="false">
                                    <span>{{ $item['title'] }}</span>
                                    <svg class="hdr-chevron ml-1 h-3 w-3" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 7.5 10 12.5 15 7.5" />
                                    </svg>
                                </button>
                                <div id="layanan-dropdown" class="hdr-dropdown-content" x-show="open" x-cloak>
                                    <div class="hdr-mega-panel"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 -translate-y-1">
                                        <ul class="hdr-mega-grid">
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
                                                       data-nav-item
                                                       data-scrollspy-link
                                                       data-section="{{ $child['section'] ?? ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                                                       class="hdr-mega-item">
                                                        <span class="hdr-mega-icon" aria-hidden="true">
                                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                                            </svg>
                                                        </span>
                                                        <span class="hdr-mega-copy">
                                                            <span class="hdr-mega-title">{{ $child['title'] }}</span>
                                                            <span class="hdr-mega-desc">{{ $childDesc }}</span>
                                                        </span>
                                                        <svg class="hdr-mega-arrow" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 10h12m-5-5 5 5-5 5"/>
                                                        </svg>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">
                            Panel admin
                        </a>
                    @elseif(auth()->user()->isAgen())
                        <a href="{{ route('agen.bookings.index') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">
                            Portal agen
                        </a>
                    @else
                        <a href="{{ route('jamaah.dashboard') }}" class="btn btn-primary btn-sm hidden items-center gap-2 sm:inline-flex">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white/15 text-[10px] font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            Portal saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hidden h-9 items-center justify-center rounded-md border border-border-strong bg-white px-4 text-sm font-medium text-ink transition-colors hover:bg-sage sm:inline-flex">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-hover sm:inline-flex">
                        Daftar
                    </a>
                @endauth

                <button type="button"
                        @click="mobileOpen = !mobileOpen; document.body.style.overflow = mobileOpen ? 'hidden' : ''"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-strong bg-white text-ink transition-colors hover:bg-sage lg:hidden"
                        :aria-expanded="mobileOpen ? 'true' : 'false'"
                        aria-controls="mobile-nav-drawer"
                        aria-label="Buka menu navigasi">
                    <span class="relative flex size-5 items-center justify-center" aria-hidden="true">
                        <span class="hdr-bar hdr-bar-1"></span>
                        <span class="hdr-bar hdr-bar-2"></span>
                        <span class="hdr-bar hdr-bar-3"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div id="mobile-nav-drawer"
         x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="fixed top-14 right-0 bottom-0 left-0 z-40 overflow-y-auto border-y border-border bg-white/95 px-4 pb-8 pt-4 backdrop-blur-lg lg:hidden"
         style="display: none;">
        <div class="flex min-h-full flex-col justify-between gap-6">
            <nav class="flex w-full flex-col gap-y-1.5" aria-label="Navigasi seluler">
                @foreach($navItems as $item)
                    @if(empty($item['children']))
                        <a href="{{ $item['url'] }}"
                           data-nav-item
                           data-scrollspy-link
                           data-section="{{ $item['section'] ?? ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                           @click="mobileOpen = false; document.body.style.overflow = ''"
                           class="flex items-center justify-between rounded-md p-2.5 text-sm font-medium transition-colors hover:bg-sage {{ $item['is_active'] ? 'bg-sage/60 text-primary' : 'text-ink' }}">
                            {{ $item['title'] }}
                            <svg class="h-4 w-4 text-text-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M7 5l5 5-5 5"/></svg>
                        </a>
                    @else
                        <span class="px-2.5 pt-3 text-xs font-semibold uppercase tracking-wider text-text-muted">{{ $item['title'] }}</span>
                        @foreach($item['children'] as $child)
                            <a href="{{ $child['url'] }}"
                               @click="mobileOpen = false; document.body.style.overflow = ''"
                               data-scrollspy-link
                               data-section="{{ $child['section'] ?? ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                               class="flex items-center gap-x-2.5 rounded-sm p-2 transition-colors hover:bg-sage">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-md border border-border bg-paper text-primary">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                </span>
                                <span class="text-sm font-medium text-ink">{{ $child['title'] }}</span>
                            </a>
                        @endforeach
                    @endif
                @endforeach
            </nav>

            <div class="flex flex-col gap-2 pb-4">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isAgen() ? route('agen.bookings.index') : route('jamaah.dashboard')) }}" class="btn btn-primary w-full">
                        {{ auth()->user()->isAdmin() ? 'Buka panel admin' : (auth()->user()->isAgen() ? 'Buka portal agen' : 'Buka portal jamaah') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline w-full">Masuk ke akun</a>
                    <a href="{{ route('register') }}" class="btn btn-primary w-full">Daftar akun jamaah</a>
                @endauth
                <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20bertanya%20tentang%20paket%20Umrah"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-ghost w-full">
                    Tanya via WhatsApp
                </a>
            </div>
        </div>
    </div>
</header>
