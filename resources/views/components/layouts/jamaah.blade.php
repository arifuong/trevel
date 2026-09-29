@props([
    'title' => 'Portal Layanan Jamaah — PT. Zein Internasional',
    'activeTab' => 'home'
])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1B3B2B">

    @php
        $manifestPath = public_path('build/manifest.json');
        $compiledCssContent = '';
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true) ?: [];
            $cssEntry = $manifest['resources/css/app.css']['file'] ?? null;
            if ($cssEntry && file_exists(public_path('build/' . $cssEntry))) {
                $compiledCssContent = file_get_contents(public_path('build/' . $cssEntry));
            }
        }
    @endphp

    @if(!empty($compiledCssContent) && !app()->runningUnitTests())
        <style>{!! $compiledCssContent !!}</style>
    @else
        @vite(['resources/css/app.css'])
    @endif

    <style>
        @keyframes pageFadeIn {
            0% { opacity: 0; transform: translateY(8px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .animate-pageIn {
            animation: pageFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Safe area inset support */
        .pb-safe {
            padding-bottom: calc(4.5rem + env(safe-area-inset-bottom, 0px));
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-pageIn {
                animation: none !important;
                transform: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#F7F5F0] text-[#526057] min-h-screen flex flex-col selection:bg-[#1B3B2B] selection:text-white">

    {{-- ═══════════════════════════════════════════════════════════════
         HEADER ATAS LAYAR DESKTOP & TABLET
         ═══════════════════════════════════════════════════════════════ --}}
    <header class="bg-[#1B3B2B] text-white shadow-sm sticky top-0 z-40 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-16">
                
                {{-- Logo & Identitas Portal --}}
                <div class="flex items-center gap-2 sm:gap-6 min-w-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group focus:outline-none shrink-0" aria-label="Kembali ke Beranda Zein Tour">
                        <img src="{{ asset('images/logo-zein.webp') }}" 
                             alt="Logo Zein Tour" 
                             class="h-7 sm:h-9 w-auto brightness-0 invert object-contain" 
                             width="110" 
                             height="32">
                        <div class="hidden sm:block border-l border-white/20 pl-3">
                            <span class="text-xs font-bold tracking-tight text-white block leading-none">Portal Jamaah</span>
                            <span class="text-[10px] text-emerald-300/80 block leading-none mt-0.5 font-medium">PT. Zein Internasional</span>
                        </div>
                    </a>
                    <span class="sm:hidden text-[9px] uppercase font-bold tracking-wider text-emerald-300 bg-white/10 px-1.5 py-0.5 rounded border border-white/10 shrink-0">
                        Jamaah
                    </span>

                    {{-- Menu Navigasi Layar Komputer --}}
                    <nav class="hidden md:flex items-center space-x-1 pl-3 border-l border-white/10 text-xs">
                        <a href="{{ route('jamaah.dashboard') }}" 
                           class="px-3.5 py-2 rounded-full font-semibold transition-all {{ request()->routeIs('jamaah.dashboard') ? 'bg-white/15 text-white shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                            Beranda
                        </a>
                        <a href="{{ route('paket') }}" 
                           class="px-3.5 py-2 rounded-full font-semibold transition-all {{ request()->routeIs('paket*') ? 'bg-white/15 text-white shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                            Paket Umrah
                        </a>
                        <a href="{{ route('jamaah.my-registration') }}" 
                           class="px-3.5 py-2 rounded-full font-semibold transition-all {{ request()->routeIs('jamaah.my-registration') || request()->routeIs('jamaah.registration.*') ? 'bg-white/15 text-white shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                            Pendaftaran Saya
                        </a>
                        <a href="{{ route('jamaah.history') }}" 
                           class="px-3.5 py-2 rounded-full font-semibold transition-all {{ request()->routeIs('jamaah.history*') ? 'bg-white/15 text-white shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                            Riwayat
                        </a>
                        <a href="{{ route('jamaah.profile') }}" 
                           class="px-3.5 py-2 rounded-full font-semibold transition-all {{ request()->routeIs('jamaah.profile*') ? 'bg-white/15 text-white shadow-2xs' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                            Profil Saya
                        </a>
                        <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20membutuhkan%20informasi%20bantuan%20ibadah" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="px-3.5 py-2 rounded-full font-semibold text-white/75 hover:text-white hover:bg-white/10 transition-all inline-flex items-center gap-1.5">
                            <span>Bantuan</span>
                            <svg class="w-3 h-3 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        </a>
                    </nav>
                </div>

                {{-- Profil & Tombol Aksi --}}
                <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                    @php $currentUser = auth()->user(); @endphp

                    {{-- User Profile Pill (Mobile & Desktop) --}}
                    <a href="{{ route('jamaah.profile') }}" 
                       title="Buka Profil Saya"
                       class="flex items-center gap-1.5 sm:gap-2.5 bg-white/10 hover:bg-white/20 rounded-full py-1 pl-1 sm:pl-1.5 pr-2.5 sm:pr-3.5 border border-white/10 transition-all">
                        <div class="w-5 h-5 sm:w-7 sm:h-7 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-300/30 flex items-center justify-center font-bold text-[10px] sm:text-xs overflow-hidden shrink-0">
                            @if($currentUser?->avatar_url)
                                <img src="{{ $currentUser->avatar_url }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $currentUser?->initials ?? 'J' }}
                            @endif
                        </div>
                        <span class="text-[11px] sm:text-xs font-semibold text-white truncate max-w-[65px] sm:max-w-[130px]">
                            {{ explode(' ', $currentUser?->name ?? 'Jamaah')[0] }}
                        </span>
                    </a>

                    {{-- Tombol Bantuan WA Cepat Mobile --}}
                    <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20jamaah%20membutuhkan%20bantuan" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       title="Hubungi Bantuan CS"
                       class="p-2 text-white/70 hover:text-emerald-300 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-.84-.84 5.97 5.97 0 001.057-3.035C4.606 15.688 4 13.928 4 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                    </a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                title="Keluar dari Akun"
                                class="inline-flex items-center gap-1.5 p-2 sm:px-3 sm:py-1.5 rounded-full text-xs font-semibold text-white/80 bg-white/10 hover:bg-red-500/20 hover:text-red-200 hover:border-red-400/40 border border-white/10 transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    {{-- Wadah Konten Utama --}}
    <main class="flex-grow w-full pb-safe md:pb-12 animate-pageIn">
        {{ $slot }}
    </main>

    {{-- Footer Layar Desktop --}}
    <footer class="hidden md:block bg-white border-t border-[#E0E7DC] py-6 text-center text-xs text-[#526057]/70">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>&copy; {{ date('Y') }} PT. Zein Internasional — PPIU Resmi Kemenag RI No. U.255/2020.</p>
            <div class="flex items-center gap-4 text-xs font-medium text-[#1B3B2B]">
                <a href="{{ route('home') }}" class="hover:underline">Beranda Website</a>
                <a href="{{ route('paket') }}" class="hover:underline">Paket Umrah</a>
                <a href="{{ route('kontak') }}" class="hover:underline">Bantuan & Kontak</a>
            </div>
        </div>
    </footer>

    {{-- ═══════════════════════════════════════════════════════════════
         NAVIGASI BAWAH LAYAR MOBILE (JAMAAH) — 5 TABS MODERN
         Item: Beranda | Bayar | Dokumen | Perjalanan | Profil
         ═══════════════════════════════════════════════════════════════ --}}
    @php
        $userActiveReg = auth()->user()?->registrations()
            ->whereNotIn('status', [\App\Models\Registration::STATUS_SELESAI, \App\Models\Registration::STATUS_DIBATALKAN])
            ->first();
        $navPayUrl = route('jamaah.my-registration');
        if ($userActiveReg) {
            if (in_array($userActiveReg->status, [\App\Models\Registration::STATUS_MENUNGGU_PEMBAYARAN_DP, 'dokumen_disetujui'])) {
                $navPayUrl = route('jamaah.payment.dp');
            } elseif (in_array($userActiveReg->status, [\App\Models\Registration::STATUS_JAMAAH, \App\Models\Registration::STATUS_CICILAN_PELUNASAN])) {
                $navPayUrl = route('jamaah.payment.pelunasan');
            }
        }
        $isHome = request()->routeIs('jamaah.dashboard');
        $isPay = request()->routeIs('jamaah.payment.*');
        $isDocs = request()->routeIs('jamaah.my-registration') || request()->routeIs('jamaah.registration.*');
        $isJourney = request()->routeIs('jamaah.history*') || request()->routeIs('paket*');
        $isProfile = request()->routeIs('jamaah.profile*');
    @endphp
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-xl border-t border-[#E8E4D9] shadow-[0_-4px_25px_rgba(22,78,58,0.06)]"
         style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom, 0px));">
        <div class="grid grid-cols-5 items-center h-16 px-2 max-w-md mx-auto">
            
            {{-- 1. Beranda --}}
            <a href="{{ route('jamaah.dashboard') }}" 
               class="flex flex-col items-center justify-center h-full min-h-[44px] py-1 text-center transition-all group {{ $isHome ? 'text-[#164E3A]' : 'text-[#8C988F] hover:text-[#164E3A]' }}"
               aria-label="Beranda">
                <div class="relative flex flex-col items-center">
                    <svg class="w-5 h-5 {{ $isHome ? 'stroke-[2.3] text-[#164E3A]' : 'stroke-[1.75] text-[#8C988F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    @if($isHome)
                        <span class="w-1.5 h-1.5 bg-[#164E3A] rounded-full mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 opacity-0 mt-0.5"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight {{ $isHome ? 'font-bold text-[#164E3A]' : 'font-medium text-[#8C988F]' }}">
                    Beranda
                </span>
            </a>

            {{-- 2. Bayar --}}
            <a href="{{ $navPayUrl }}" 
               class="flex flex-col items-center justify-center h-full min-h-[44px] py-1 text-center transition-all group {{ $isPay ? 'text-[#164E3A]' : 'text-[#8C988F] hover:text-[#164E3A]' }}"
               aria-label="Bayar">
                <div class="relative flex flex-col items-center">
                    <svg class="w-5 h-5 {{ $isPay ? 'stroke-[2.3] text-[#164E3A]' : 'stroke-[1.75] text-[#8C988F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    @if($isPay)
                        <span class="w-1.5 h-1.5 bg-[#164E3A] rounded-full mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 opacity-0 mt-0.5"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight {{ $isPay ? 'font-bold text-[#164E3A]' : 'font-medium text-[#8C988F]' }}">
                    Bayar
                </span>
            </a>

            {{-- 3. Dokumen --}}
            <a href="{{ route('jamaah.my-registration') }}" 
               class="flex flex-col items-center justify-center h-full min-h-[44px] py-1 text-center transition-all group {{ $isDocs ? 'text-[#164E3A]' : 'text-[#8C988F] hover:text-[#164E3A]' }}"
               aria-label="Dokumen">
                <div class="relative flex flex-col items-center">
                    <svg class="w-5 h-5 {{ $isDocs ? 'stroke-[2.3] text-[#164E3A]' : 'stroke-[1.75] text-[#8C988F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    @if($isDocs)
                        <span class="w-1.5 h-1.5 bg-[#164E3A] rounded-full mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 opacity-0 mt-0.5"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight {{ $isDocs ? 'font-bold text-[#164E3A]' : 'font-medium text-[#8C988F]' }}">
                    Dokumen
                </span>
            </a>

            {{-- 4. Perjalanan --}}
            <a href="{{ route('jamaah.history') }}" 
               class="flex flex-col items-center justify-center h-full min-h-[44px] py-1 text-center transition-all group {{ $isJourney ? 'text-[#164E3A]' : 'text-[#8C988F] hover:text-[#164E3A]' }}"
               aria-label="Perjalanan">
                <div class="relative flex flex-col items-center">
                    <svg class="w-5 h-5 {{ $isJourney ? 'stroke-[2.3] text-[#164E3A]' : 'stroke-[1.75] text-[#8C988F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    @if($isJourney)
                        <span class="w-1.5 h-1.5 bg-[#164E3A] rounded-full mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 opacity-0 mt-0.5"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight {{ $isJourney ? 'font-bold text-[#164E3A]' : 'font-medium text-[#8C988F]' }}">
                    Perjalanan
                </span>
            </a>

            {{-- 5. Profil --}}
            <a href="{{ route('jamaah.profile') }}" 
               class="flex flex-col items-center justify-center h-full min-h-[44px] py-1 text-center transition-all group {{ $isProfile ? 'text-[#164E3A]' : 'text-[#8C988F] hover:text-[#164E3A]' }}"
               aria-label="Profil">
                <div class="relative flex flex-col items-center">
                    <svg class="w-5 h-5 {{ $isProfile ? 'stroke-[2.3] text-[#164E3A]' : 'stroke-[1.75] text-[#8C988F]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    @if($isProfile)
                        <span class="w-1.5 h-1.5 bg-[#164E3A] rounded-full mt-0.5"></span>
                    @else
                        <span class="w-1.5 h-1.5 opacity-0 mt-0.5"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight {{ $isProfile ? 'font-bold text-[#164E3A]' : 'font-medium text-[#8C988F]' }}">
                    Profil
                </span>
            </a>

        </div>
    </nav>

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>
