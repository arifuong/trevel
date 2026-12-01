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
        ['title' => 'Beranda', 'url' => $isHome ? '#hero' : route('home'), 'is_active' => $isHome],
        ['title' => 'Profil', 'url' => $isHome ? '#profil' : route('profil'), 'is_active' => $isProfil],
        ['title' => 'Legalitas', 'url' => $isHome ? '#legalitas' : route('legalitas'), 'is_active' => $isLegalitas],
        ['title' => 'Paket', 'url' => $isHome ? '#paket' : route('paket'), 'is_active' => $isPaket],
        ['title' => 'Galeri', 'url' => route('galeri'), 'is_active' => $isGaleri],
        [
            'title' => 'Layanan',
            'is_active' => false,
            'children' => [
                ['title' => 'Skema pendaftaran', 'url' => $isHome ? '#skema-pendaftaran' : route('home') . '#skema-pendaftaran', 'is_active' => false],
                ['title' => 'Skema perjalanan', 'url' => $isHome ? '#skema-perjalanan' : route('home') . '#skema-perjalanan', 'is_active' => false],
                ['title' => 'Layanan di Saudi', 'url' => $isHome ? '#layanan-saudi' : route('home') . '#layanan-saudi', 'is_active' => false],
                ['title' => 'Hak & syarat jamaah', 'url' => $isHome ? '#hak-jamaah' : route('home') . '#hak-jamaah', 'is_active' => false],
            ],
        ],
        ['title' => 'Kontak', 'url' => $isHome ? '#kontak' : route('kontak'), 'is_active' => $isKontak],
    ];
@endphp

<header id="navbar"
        class="fixed inset-x-0 top-0 z-50"
        x-data="{ mobileOpen: false, layananDropdown: false }"
        @close-mobile-menu.window="mobileOpen = false"
        @keydown.escape.window="mobileOpen = false; layananDropdown = false">

    {{-- Primary navigation --}}
    <div class="border-b border-border bg-white/95 backdrop-blur-md">
        <div class="container-page flex h-16 items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="Beranda PT. Zein Internasional">
                <img src="{{ asset('images/logo-zein.webp') }}"
                     alt="PT. Zein Internasional"
                     width="150" height="60"
                     class="h-8 w-auto object-contain sm:h-9">
            </a>

            <nav class="hidden items-center gap-6 lg:flex xl:gap-7" aria-label="Navigasi utama">
                @foreach($navItems as $item)
                    @if(empty($item['children']))
                        <a href="{{ $item['url'] }}" data-nav-item data-scrollspy-link data-section="{{ ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}" data-active="{{ $item['is_active'] ? 'true' : 'false' }}" class="nav-link">
                            {{ $item['title'] }}
                        </a>
                    @else
                        <div class="relative" @mouseenter="layananDropdown = true" @mouseleave="layananDropdown = false" @click.outside="layananDropdown = false">
                            <button type="button"
                                    data-nav-item
                                    data-scrollspy-link
                                    data-section="layanan"
                                    data-active="{{ $item['is_active'] ? 'true' : 'false' }}"
                                    class="nav-link cursor-pointer"
                                    aria-haspopup="true"
                                    :aria-expanded="layananDropdown ? 'true' : 'false'">
                                {{ $item['title'] }}
                                <svg class="h-3 w-3 transition-transform duration-200" :class="{ 'rotate-180': layananDropdown }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 7.5 10 12.5 15 7.5" />
                                </svg>
                            </button>
                            <div x-show="layananDropdown"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 class="absolute left-0 top-full z-50 mt-2 w-60 rounded-xl border border-border bg-white p-1.5 shadow-lg"
                                 style="display: none;">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['url'] }}"
                                       data-nav-item
                                       data-scrollspy-link
                                       data-section="{{ ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                                       class="block rounded-md px-3 py-2 text-[13px] font-medium text-text-body transition-colors hover:bg-sage hover:text-ink">
                                        {{ $child['title'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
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
                    <a href="{{ route('login') }}" class="hidden text-[13px] font-medium text-text-body transition-colors hover:text-ink sm:inline-flex">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">
                        Daftar
                    </a>
                @endauth

                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border bg-paper text-ink transition-colors hover:bg-sage lg:hidden"
                        :aria-expanded="mobileOpen ? 'true' : 'false'"
                        aria-controls="mobile-nav-drawer"
                        aria-label="Buka menu navigasi">
                    <svg x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="display: none;">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                    </svg>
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
         class="max-h-[calc(100dvh-4rem)] overflow-y-auto border-b border-border bg-white px-5 pb-6 pt-3 shadow-lg lg:hidden"
         style="display: none;">
        <nav class="divide-y divide-border" aria-label="Navigasi seluler">
            @foreach($navItems as $item)
                @if(empty($item['children']))
                    <a href="{{ $item['url'] }}"
                       data-nav-item
                       data-scrollspy-link
                       data-section="{{ ltrim(parse_url($item['url'], PHP_URL_FRAGMENT) ?? '', '#') }}"
                       @click="mobileOpen = false"
                       class="flex items-center justify-between py-3 text-sm font-medium {{ $item['is_active'] ? 'text-primary' : 'text-ink' }}">
                        {{ $item['title'] }}
                        <svg class="h-4 w-4 text-text-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M7 5l5 5-5 5"/></svg>
                    </a>
                @else
                    <div class="py-2" x-data="{ open: {{ $item['is_active'] ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open" data-scrollspy-link data-section="layanan" class="flex w-full items-center justify-between py-1.5 text-sm font-medium text-ink">
                            {{ $item['title'] }}
                            <svg class="h-4 w-4 text-text-muted transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7.5 10 12.5 15 7.5"/></svg>
                        </button>
                        <div x-show="open" x-collapse class="space-y-1 pb-1 pt-2">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['url'] }}" @click="mobileOpen = false" data-scrollspy-link data-section="{{ ltrim(parse_url($child['url'], PHP_URL_FRAGMENT) ?? '', '#') }}" class="block py-1.5 pl-3 text-[13px] text-text-body">
                                    {{ $child['title'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="mt-5 grid gap-2">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isAgen() ? route('agen.bookings.index') : route('jamaah.dashboard')) }}" class="btn btn-primary w-full">
                    {{ auth()->user()->isAdmin() ? 'Buka panel admin' : (auth()->user()->isAgen() ? 'Buka portal agen' : 'Buka portal jamaah') }}
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary w-full">Daftar akun jamaah</a>
                <a href="{{ route('login') }}" class="btn btn-outline w-full">Masuk ke akun</a>
            @endauth
            <a href="https://wa.me/{{ $phone }}?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20bertanya%20tentang%20paket%20Umrah"
               target="_blank" rel="noopener noreferrer"
               class="btn btn-ghost w-full">
                Tanya via WhatsApp
            </a>
        </div>
    </div>
</header>
