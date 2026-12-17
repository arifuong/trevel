@props([
    'title' => 'Portal Layanan Jamaah — PT. Zein Internasional',
    'activeTab' => 'home'
])

@php
    // Beranda, Pendaftaran, dan Riwayat memakai latar putih; halaman lain tetap canvas.
    $useWhiteBackground = request()->routeIs(
        'jamaah.dashboard',
        'jamaah.my-registration',
        'jamaah.registration.*',
        'jamaah.history',
        'jamaah.profile*'
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#08241A">

    @vite(['resources/css/app.css'])

    <style>
        @keyframes pageFadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        .animate-pageIn {
            animation: pageFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Portal navigation on the ink header: underline, never a pill. */
        .jamaah-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding-block: 0.5rem;
            padding-inline: 0.125rem;
            font-size: 0.8125rem;
            font-weight: 500;
            line-height: 1.2;
            color: rgb(255 255 255 / 0.62);
            transition: color 0.18s ease;
        }

        .jamaah-nav-link:hover {
            color: #fff;
        }

        .jamaah-nav-link[data-active='true'] {
            color: #fff;
            font-weight: 600;
        }

        .jamaah-nav-link[data-active='true']::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 2px;
            border-radius: 2px;
            background: var(--color-accent);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-pageIn {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body x-data="{ mobileSidebarOpen: false }" @keydown.escape.window="mobileSidebarOpen = false" :class="{ 'overflow-hidden': mobileSidebarOpen }" @if($useWhiteBackground) style="background-color: #ffffff;" @endif class="ui-shell ui-jamaah font-sans antialiased {{ $useWhiteBackground ? 'bg-white' : 'bg-canvas' }} text-text-body min-h-screen flex flex-col selection:bg-primary selection:text-white">

    {{-- ═══════════════════════════════════════════════════════════════
         HEADER — ink, satu bahasa visual dengan panel admin/agen
         ═══════════════════════════════════════════════════════════════ --}}
    <header class="sticky top-0 z-40 bg-ink text-white border-b border-white/10">
        <x-mobile.portal-header :profile-url="route('jamaah.profile')" :avatar-url="auth()->user()?->avatar_url" :initials="auth()->user()?->initials ?? 'J'" help-url="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20jamaah%20membutuhkan%20bantuan" />
        <div class="hidden md:block max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 h-16">

                {{-- Identitas portal --}}
                <div class="flex items-center gap-4 lg:gap-6 min-w-0">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 shrink-0 focus-visible:outline-white"
                       aria-label="Kembali ke beranda Zein Tour">
                        <img src="{{ asset('images/logo-zein.webp') }}"
                             alt="Zein Tour"
                             class="h-7 w-auto brightness-0 invert object-contain"
                             width="110"
                             height="28">
                        <span class="hidden sm:flex flex-col border-l border-white/15 pl-3 leading-none">
                            <span class="text-[13px] font-semibold tracking-tight text-white">Portal Jamaah</span>
                            <span class="mt-1 text-[10px] font-medium tracking-wide text-white/45">PT. Zein Internasional</span>
                        </span>
                        <span class="sm:hidden text-[10px] font-semibold uppercase tracking-[0.14em] text-white/50">
                            Jamaah
                        </span>
                    </a>

                    {{-- Navigasi desktop --}}
                    <nav class="hidden md:flex items-center gap-5 lg:gap-6 border-l border-white/10 pl-4 lg:pl-6"
                         aria-label="Navigasi portal jamaah">
                        <a href="{{ route('jamaah.dashboard') }}" class="jamaah-nav-link" data-active="{{ request()->routeIs('jamaah.dashboard') ? 'true' : 'false' }}">Beranda</a>
                        <a href="{{ route('jamaah.registration.create') }}" class="jamaah-nav-link" data-active="{{ request()->routeIs('jamaah.registration.create') ? 'true' : 'false' }}">Paket</a>
                        <a href="{{ route('jamaah.my-registration') }}" class="jamaah-nav-link" data-active="{{ request()->routeIs('jamaah.my-registration') || request()->routeIs('jamaah.registration.status') ? 'true' : 'false' }}">Pendaftaran</a>
                        <a href="{{ route('jamaah.history') }}" class="jamaah-nav-link" data-active="{{ request()->routeIs('jamaah.history*') ? 'true' : 'false' }}">Riwayat</a>
                        <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20membutuhkan%20informasi%20bantuan%20ibadah"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="jamaah-nav-link">
                            Bantuan
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        </a>
                    </nav>
                </div>

                {{-- Akun --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @php $currentUser = auth()->user(); @endphp

                    <a href="{{ route('jamaah.profile') }}"
                       title="Buka profil saya"
                       class="flex items-center gap-2.5 rounded-lg border border-white/15 bg-white/5 pl-1 pr-3 py-1 hover:bg-white/10 transition-colors">
                        <span class="w-7 h-7 rounded-full bg-white/10 text-white flex items-center justify-center font-semibold text-[11px] overflow-hidden shrink-0">
                            @if($currentUser?->avatar_url)
                                <img src="{{ $currentUser->avatar_url }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $currentUser?->initials ?? 'J' }}
                            @endif
                        </span>
                        <span class="hidden sm:block text-[12px] font-medium text-white/85 truncate max-w-[120px]">
                            {{ explode(' ', $currentUser?->name ?? 'Jamaah')[0] }}
                        </span>
                    </a>

                    <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20jamaah%20membutuhkan%20bantuan"
                       target="_blank"
                       rel="noopener noreferrer"
                       title="Hubungi bantuan"
                       class="sm:hidden p-2 -mr-1 text-white/60 hover:text-white transition-colors">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-.84-.84 5.97 5.97 0 001.057-3.035C4.606 15.688 4 13.928 4 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                    </a>

                    <x-logout
                        :action="route('logout')"
                        title="Keluar dari akun"
                        button-class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 px-2 sm:px-3 py-1.5 text-[12px] font-medium text-white/65 hover:border-white/25 hover:text-white transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </x-logout>
                </div>

            </div>
        </div>
    </header>

    {{-- Konten utama --}}
    <main class="flex-grow w-full pb-12 animate-pageIn">
        @if(!request()->routeIs('jamaah.dashboard'))
            <a href="{{ route('jamaah.dashboard') }}"
               x-data="{ showFloatBack: false }"
               x-init="window.addEventListener('scroll', () => { showFloatBack = window.scrollY > 120 }, { passive: true })"
               x-show="showFloatBack"
               x-cloak
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 -translate-y-2"
               x-transition:enter-end="opacity-100 translate-y-0"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="opacity-100 translate-y-0"
               x-transition:leave-end="opacity-0 -translate-y-2"
               style="top: 96px;"
               class="lg:hidden fixed left-4 sm:left-6 z-40 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold text-ink bg-white/95 backdrop-blur-md border border-border hover:border-primary shadow-md active:scale-95 transition-all"
               aria-label="Kembali ke Beranda">
                <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                <span>Kembali</span>
            </a>
        @endif
        {{ $slot }}
    </main>

    {{-- Footer desktop --}}
    <footer class="hidden md:block border-t border-border bg-white py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-[12px] text-text-muted">
            <p>&copy; {{ date('Y') }} PT. Zein Internasional — PPIU Resmi Kemenag RI No. U.255/2020.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda website</a>
                <a href="{{ route('jamaah.registration.create') }}" class="hover:text-primary transition-colors">Paket umrah</a>
                <a href="{{ route('kontak') }}" class="hover:text-primary transition-colors">Bantuan &amp; kontak</a>
            </div>
        </div>
    </footer>

    @php
        $mobileSidebarItems = [
            ['label' => 'Beranda', 'url' => route('jamaah.dashboard'), 'active' => request()->routeIs('jamaah.dashboard'), 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['label' => 'Paket', 'url' => route('jamaah.registration.create'), 'active' => request()->routeIs('jamaah.registration.create'), 'icon' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
            ['label' => 'Daftar', 'url' => route('jamaah.my-registration'), 'active' => request()->routeIs('jamaah.my-registration') || request()->routeIs('jamaah.registration.status') || request()->routeIs('jamaah.payment.*'), 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            ['label' => 'Riwayat', 'url' => route('jamaah.history'), 'active' => request()->routeIs('jamaah.history*'), 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Profil', 'url' => route('jamaah.profile'), 'active' => request()->routeIs('jamaah.profile*'), 'icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-4.512-.645-7.499-1.632z'],
        ];
    @endphp
    <x-mobile.sidebar
        :items="$mobileSidebarItems"
        :name="auth()->user()?->name ?? 'Jamaah'"
        role="Jamaah"
        :avatar-url="auth()->user()?->avatar_url"
        :initials="auth()->user()?->initials ?? 'J'"
        :profile-url="route('jamaah.profile')"
        :logout-url="route('logout')" />

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>
