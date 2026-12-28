@props(['title' => 'Pusat Kendali Admin â€” PT. Zein Internasional'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#12271E">

    @vite(['resources/css/app.css'])

    <style>
        @keyframes pageFadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        .animate-pageIn {
            animation: pageFadeIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .portal-nav-link {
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

        .portal-nav-link:hover {
            color: #fff;
        }

        .portal-nav-link[data-active='true'] {
            color: #fff;
            font-weight: 600;
        }

        .portal-nav-link[data-active='true']::after {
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
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}?v={{ @filemtime(public_path('css/admin-theme.css')) ?: '1' }}">
    @stack('styles')
</head>
<body x-data="{ showMobileNav: false, mobileSidebarOpen: false }" @keydown.escape.window="mobileSidebarOpen = false" :class="{ 'overflow-hidden': mobileSidebarOpen }" class="ui-shell ui-admin font-sans antialiased {{ request()->is('admin/*') ? 'ui-admin-white bg-white' : (request()->routeIs('admin.account-settings.*', 'agen.account-settings.*') ? 'ui-profile-white bg-white' : 'bg-canvas') }} text-text-body min-h-screen flex flex-col selection:bg-primary selection:text-white">

    @php
        $adminNavItems = [
            [
                'name' => 'Beranda',
                'route' => 'admin.dashboard',
                'pattern' => 'admin.dashboard',
                'desc' => 'Ringkasan & statistik utama sistem',
                'icon_svg' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
                'is_bottom_tab' => true,
                'tab_label' => 'Beranda',
            ],
            [
                'name' => 'Data Peserta',
                'route' => 'admin.jamaah.index',
                'pattern' => 'admin.jamaah.*',
                'desc' => 'Data seluruh peserta pendaftaran, termasuk yang belum memiliki akun',
                'icon_svg' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Akun Jamaah',
                'route' => 'admin.users.index',
                'pattern' => 'admin.users.*',
                'desc' => 'Kelola akun login dan profil jamaah',
                'icon_svg' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Paket Umrah',
                'route' => 'admin.packages.index',
                'pattern' => 'admin.packages.*',
                'desc' => 'Kelola katalog paket perjalanan umrah & haji',
                'icon_svg' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
                'is_bottom_tab' => true,
                'tab_label' => 'Paket',
            ],
            [
                'name' => 'Master Hotel',
                'route' => 'admin.hotels.index',
                'pattern' => 'admin.hotels.*',
                'desc' => 'Kelola hotel Makkah & Madinah reusable',
                'icon_svg' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Master Maskapai',
                'route' => 'admin.airlines.index',
                'pattern' => 'admin.airlines.*',
                'desc' => 'Kelola maskapai penerbangan & logo',
                'icon_svg' => 'M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Verifikasi Dokumen',
                'route' => 'admin.registrations.index',
                'pattern' => 'admin.registrations.*',
                'desc' => 'Verifikasi paspor, KTP, dan kelengkapan jamaah',
                'icon_svg' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'is_bottom_tab' => true,
                'tab_label' => 'Dokumen',
            ],
            [
                'name' => 'Verifikasi Pembayaran',
                'route' => 'admin.payments.index',
                'pattern' => 'admin.payments.*',
                'desc' => 'Cek dan validasi setoran DP & cicilan pelunasan',
                'icon_svg' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Validasi Pembatalan',
                'route' => 'admin.cancellations.index',
                'pattern' => 'admin.cancellations.*',
                'desc' => 'Tinjau pengajuan pembatalan & hitung refund',
                'icon_svg' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
                'is_bottom_tab' => false,
            ],
            [
                'name' => 'Galeri Media',
                'route' => 'admin.galleries.index',
                'pattern' => 'admin.galleries.*',
                'desc' => 'Kelola foto dokumentasi & video kegiatan jamaah',
                'icon_svg' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
                'is_bottom_tab' => false,
                'section' => 'Menu Utama',
            ],
            [
                'name' => 'Laporan',
                'route' => 'admin.reports.index',
                'pattern' => 'admin.reports.*',
                'desc' => 'Rekapitulasi jamaah, pembayaran, piutang & keberangkatan',
                'icon_svg' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
                'is_bottom_tab' => false,
                'section' => 'Laporan & Rekap',
            ],
        ];

        // Filter menu berdasarkan role user yang login
        $userRole = auth()->user()->role ?? 'admin';
        
        // Menu khusus Agen: booking sendiri, pendaftaran baru, dan pengaturan akun.
        if ($userRole === 'agen') {
            $adminNavItems = [
                [
                    'name' => 'Booking Saya',
                    'route' => 'agen.bookings.index',
                    'pattern' => 'agen.bookings.*',
                    'desc' => 'Lihat status seluruh booking jamaah yang Anda daftarkan',
                    'icon_svg' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    'is_bottom_tab' => true,
                    'tab_label' => 'Booking',
                ],
                [
                    'name' => 'Daftarkan Jamaah',
                    'route' => 'agen.manual-registration.create',
                    'pattern' => 'agen.manual-registration.*',
                    'desc' => 'Buat pendaftaran jamaah baru secara manual',
                    'icon_svg' => 'M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z',
                    'is_bottom_tab' => true,
                    'tab_label' => 'Daftarkan',
                ],
                [
                    'name' => 'Pengaturan Akun',
                    'route' => 'agen.account-settings.index',
                    'pattern' => 'agen.account-settings.*',
                    'desc' => 'Kelola profil, nomor WhatsApp, email, dan kata sandi Anda',
                    'icon_svg' => 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.963 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z',
                    'is_bottom_tab' => true,
                    'tab_label' => 'Akun',
                ],
            ];
        } else {
            // Admin: sisipkan pendaftaran manual setelah data peserta dan akun jamaah.
            $insertIndex = 3;
            array_splice($adminNavItems, $insertIndex, 0, [[
                'name' => 'Daftarkan Jamaah',
                'route' => 'admin.manual-registration.create',
                'pattern' => 'admin.manual-registration.*',
                'desc' => 'Buat pendaftaran jamaah baru secara manual',
                'icon_svg' => 'M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z',
                'is_bottom_tab' => false,
            ]]);

            // Tambahkan "Kelola Akun Admin" di akhir
            $adminNavItems[] = [
                'name' => 'Kelola Akun',
                'route' => 'admin.admin-users.index',
                'pattern' => 'admin.admin-users.*',
                'desc' => 'Kelola akun admin dan agen',
                'icon_svg' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
                'is_bottom_tab' => false,
                'section' => 'Pengaturan',
            ];

            // Tambahkan "Pengaturan Sistem"
            $adminNavItems[] = [
                'name' => 'Pengaturan Sistem',
                'route' => 'admin.settings.index',
                'pattern' => 'admin.settings.*',
                'desc' => 'Pengaturan parameter & konfigurasi sistem',
                'icon_svg' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
                'is_bottom_tab' => false,
                'section' => 'Pengaturan',
            ];

            // Tambahkan "Pengaturan Akun" di section Pengaturan
            $adminNavItems[] = [
                'name' => 'Pengaturan Akun',
                'route' => 'admin.account-settings.index',
                'pattern' => 'admin.account-settings.*',
                'desc' => 'Kelola profil, email, dan kata sandi akun Anda',
                'icon_svg' => 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.963 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z',
                'is_bottom_tab' => false,
                'section' => 'Pengaturan',
            ];

            if ($userRole === 'super_admin') {
                $adminNavItems[] = [
                    'name' => 'Audit Log',
                    'route' => 'admin.audit-logs.index',
                    'pattern' => 'admin.audit-logs.*',
                    'desc' => 'Lihat riwayat tindakan penting pengguna',
                    'icon_svg' => '__clock__',
                    'is_bottom_tab' => false,
                    'section' => 'Pengaturan',
                ];
            }
        }
    @endphp

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         DESKTOP & TABLET SIDEBAR (NAVIGASI KIRI â€” KHUSUS ADMIN)
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    @if($userRole !== 'agen')
    <aside class="hidden lg:flex flex-col w-64 fixed inset-y-0 left-0 bg-ink text-white z-30 border-r border-white/10">
        
        {{-- Logo & Brand --}}
        <div class="h-16 flex items-center px-6 border-b border-white/10">
            <a href="{{ auth()->user()->role === 'agen' ? route('agen.bookings.index') : route('admin.dashboard') }}" class="flex items-center gap-3 group focus:outline-none" aria-label="Beranda Admin">
                <img src="{{ asset('images/logo-zein.webp') }}" 
                     alt="Logo Zein Tour" 
                     class="h-8 w-auto brightness-0 invert object-contain" 
                     width="110" 
                     height="32">
                <span class="rounded-sm border border-white/10 bg-white/5 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-accent">
                    {{ auth()->user()->role === 'agen' ? 'Agen' : 'Admin' }}
                </span>
            </a>
        </div>

        {{-- Menu Navigasi (Single Source of Truth) --}}
        <div class="sidebar-scroll flex-grow space-y-0.5 overflow-y-auto px-4 py-5">
            <div class="mb-1 px-2.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-white/35">
                Menu Utama
            </div>

            @php $currentSection = 'Menu Utama'; @endphp
            @foreach($adminNavItems as $nav)
                @php
                    $itemSection = $nav['section'] ?? 'Menu Utama';
                    $isActive = request()->routeIs($nav['pattern']);
                @endphp

                @if($itemSection !== $currentSection)
                    @php $currentSection = $itemSection; @endphp
                    <div class="mb-1 mt-3 border-t border-white/10 px-2.5 pb-1 pt-3 text-[10px] font-semibold uppercase tracking-[0.14em] text-white/35">
                        {{ $currentSection }}
                    </div>
                @endif

                <a href="{{ route($nav['route']) }}" 
                   data-active="{{ $isActive ? 'true' : 'false' }}"
                   class="admin-nav-item">
                    @if($nav['icon_svg'] === '__clock__')
                        <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-accent' : 'text-white/40' }}" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @else
                        <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-accent' : 'text-white/40' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon_svg'] }}"/>
                        </svg>
                    @endif
                    <span class="truncate">{{ $nav['name'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Sidebar Bagian Bawah --}}
        <div class="p-4 border-t border-white/10 space-y-3">
            <a href="{{ route('home') }}" target="_blank" 
               class="flex items-center justify-between px-3 py-2 rounded-xl text-xs text-white/70 hover:text-white hover:bg-white/10 transition-colors">
                <span class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    <span>Lihat Website</span>
                </span>
                <span class="text-[10px] text-white/40">&rarr;</span>
            </a>

            <div class="flex items-center justify-between pt-2 border-t border-white/10">
                <a href="{{ auth()->user()->role === 'agen' ? route('agen.account-settings.index') : route('admin.account-settings.index') }}" 
                   class="flex items-center gap-2.5 flex-1 min-w-0 group hover:opacity-90 transition-opacity"
                   title="Buka Pengaturan Akun">
                    <div class="h-8 w-8 shrink-0 overflow-hidden rounded-full border border-white/15 bg-white/10 text-[11px] font-semibold text-accent flex items-center justify-center">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <div class="truncate max-w-[105px]">
                        <span class="block truncate text-[12px] font-semibold leading-tight text-white transition-colors group-hover:text-accent">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <span class="block text-[10px] font-medium leading-tight text-white/45">{{ auth()->user()->role === 'agen' ? 'Agen' : (auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Pengelola') }}</span>
                    </div>
                </a>
                <x-logout
                    :action="route('admin.logout')"
                    label="Keluar dari Panel Admin"
                    heading="Keluar dari Panel Admin?"
                    description="Anda akan mengakhiri sesi panel admin ini dan kembali ke halaman masuk."
                    button-class="p-1.5 rounded-lg text-white/60 hover:text-status-danger-border hover:bg-status-danger/20 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                </x-logout>
            </div>
        </div>

    </aside>
    @else
    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         AGEN TOP NAVBAR (DESKTOP & MOBILE HAMBURGER)
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <header x-data="{ agenMenuOpen: false }" class="hdr-shell sticky top-0 z-40 bg-ink/95 text-white border-b border-white/10 backdrop-blur-lg">
        @php $currentUser = auth()->user(); @endphp

        {{-- Mobile Header (< md) --}}
        <div class="md:hidden max-w-7xl mx-auto px-4 sm:px-6">
            <div class="h-14 flex items-center justify-between gap-3">
                <a href="{{ route('agen.bookings.index') }}" class="flex items-center gap-2.5 focus:outline-none shrink-0" aria-label="Beranda Agen">
                    <img src="{{ asset('images/logo-zein.webp') }}"
                         alt="Logo Zein Tour"
                         class="h-7 w-auto brightness-0 invert object-contain"
                         width="110"
                         height="28">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-white/50">
                        Agen
                    </span>
                </a>

                <button type="button"
                        @click="agenMenuOpen = !agenMenuOpen"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-white/85 hover:text-white hover:bg-white/10 focus:outline-none cursor-pointer"
                        :aria-expanded="agenMenuOpen.toString()"
                        aria-label="Buka menu navigasi agen">
                    <svg x-show="!agenMenuOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="agenMenuOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Desktop Header (>= md) â€” Persis sama dengan Portal Jamaah --}}
        <div class="hidden md:block max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 h-16">
                {{-- Identitas portal --}}
                <div class="flex items-center gap-4 lg:gap-6 min-w-0">
                    <a href="{{ route('agen.bookings.index') }}"
                       class="flex items-center gap-3 shrink-0 focus-visible:outline-white"
                       aria-label="Beranda Portal Agen">
                        <img src="{{ asset('images/logo-zein.webp') }}"
                             alt="Zein Tour"
                             class="h-7 w-auto brightness-0 invert object-contain"
                             width="110"
                             height="28">
                        <span class="hidden sm:flex flex-col border-l border-white/15 pl-3 leading-none">
                            <span class="text-[13px] font-semibold tracking-tight text-white">Portal Agen</span>
                            <span class="mt-1 text-[10px] font-medium tracking-wide text-white/45">PT. Zein Internasional</span>
                        </span>
                    </a>

                    {{-- Navigasi desktop --}}
                    <nav class="hidden md:flex items-center gap-5 lg:gap-6 border-l border-white/10 pl-4 lg:pl-6"
                         aria-label="Navigasi portal agen">
                        @foreach($adminNavItems as $nav)
                            @php $isActive = request()->routeIs($nav['pattern']); @endphp
                            <a href="{{ route($nav['route']) }}"
                               class="portal-nav-link"
                               data-active="{{ $isActive ? 'true' : 'false' }}">
                                {{ $nav['name'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>

                {{-- Akun & Keluar --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('agen.account-settings.index') }}"
                       title="Pengaturan akun agen"
                       class="flex items-center gap-2.5 rounded-lg border border-white/15 bg-white/5 pl-1 pr-3 py-1 hover:bg-white/10 transition-colors">
                        <span class="w-7 h-7 rounded-full bg-white/10 text-white flex items-center justify-center font-semibold text-[11px] overflow-hidden shrink-0">
                            @if($currentUser?->avatar_url)
                                <img src="{{ $currentUser->avatar_url }}" alt="{{ $currentUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $currentUser?->initials ?? 'A' }}
                            @endif
                        </span>
                        <span class="hidden sm:block text-[12px] font-medium text-white/85 truncate max-w-[120px]">
                            {{ explode(' ', $currentUser?->name ?? 'Agen')[0] }}
                        </span>
                    </a>

                    <x-logout
                        :action="route('logout')"
                        heading="Keluar dari Portal Agen?"
                        description="Anda akan mengakhiri sesi portal agen ini dan kembali ke halaman masuk."
                        title="Keluar dari akun"
                        button-class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 px-2 sm:px-3 py-1.5 text-[12px] font-medium text-white/65 hover:border-white/25 hover:text-white transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </x-logout>
                </div>
            </div>
        </div>

        {{-- Mobile Hamburger Dropdown --}}
        <div x-show="agenMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden border-t border-white/10 bg-ink px-4 py-3 space-y-1">
            @foreach($adminNavItems as $nav)
                @php $isActive = request()->routeIs($nav['pattern']); @endphp
                <a href="{{ route($nav['route']) }}"
                   @click="agenMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ $isActive ? 'bg-white/15 text-white' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon_svg'] }}" />
                    </svg>
                    <span>{{ $nav['name'] }}</span>
                </a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-white/10 flex items-center justify-between px-3 py-1.5">
                <span class="text-xs text-white/70 truncate">{{ auth()->user()->name }}</span>
                <x-logout
                    :action="route('logout')"
                    heading="Keluar dari Portal Agen?"
                    description="Anda akan mengakhiri sesi portal agen ini dan kembali ke halaman masuk."
                    button-class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                    <span>Keluar</span>
                </x-logout>
            </div>
        </div>
    </header>
    @endif

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         KONTEN UTAMA (OFFSET DESKTOP + HEADER MOBILE)
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <div class="{{ $userRole !== 'agen' ? 'lg:pl-64 ' : '' }}flex flex-col flex-grow min-h-screen">

        @if($userRole !== 'agen')
        {{-- Header drawer mobile --}}
        <header class="hdr-shell md:hidden sticky top-0 z-30 bg-ink/95 text-white border-b border-white/10 backdrop-blur-lg">
            <x-mobile.portal-header
                :profile-url="auth()->user()->role === 'agen' ? route('agen.account-settings.index') : route('admin.account-settings.index')"
                :avatar-url="auth()->user()?->avatar_url"
                :initials="auth()->user()?->initials ?? 'A'" />
        </header>
        @endif

        @if($userRole !== 'agen')
        {{-- Header tablet yang sudah ada --}}
        <header class="hdr-shell hidden md:flex lg:hidden bg-ink/95 backdrop-blur-lg text-white sticky top-0 z-30 px-3.5 sm:px-4 h-14 items-center justify-between shadow-xs border-b border-white/10">
            <div class="flex items-center gap-2 min-w-0">
                <img src="{{ asset('images/logo-zein.webp') }}" 
                     alt="Logo Zein Tour" 
                     class="h-7 w-auto brightness-0 invert object-contain shrink-0" 
                     width="90" 
                     height="28">
                <span class="shrink-0 rounded-sm border border-white/10 bg-white/5 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-[0.1em] text-accent">
                    {{ auth()->user()->role === 'agen' ? 'Agen' : 'Admin' }}
                </span>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button type="button" @click="showMobileNav = !showMobileNav" class="p-2 text-white/75 hover:text-white rounded-lg transition-colors" :aria-expanded="showMobileNav ? 'true' : 'false'" aria-controls="admin-web-menu" aria-label="Buka menu portal">
                    <svg x-show="!showMobileNav" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg x-show="showMobileNav" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
                {{-- Info User Mobile --}}
                <a href="{{ auth()->user()->role === 'agen' ? route('agen.account-settings.index') : route('admin.account-settings.index') }}" 
                   class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20 rounded-full py-1 pl-1.5 pr-2.5 border border-white/10 transition-colors"
                   title="Buka Pengaturan Akun">
                    <div class="h-6 w-6 shrink-0 overflow-hidden rounded-full border border-white/15 bg-white/10 text-[10px] font-semibold text-accent flex items-center justify-center">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <span class="text-[11px] font-semibold text-white max-w-[65px] sm:max-w-[100px] truncate">
                        {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }}
                    </span>
                </a>

                <a href="{{ route('home') }}" target="_blank" 
                   class="p-2 text-white/70 hover:text-white rounded-lg transition-colors"
                   title="Lihat Website">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                </a>
                <x-logout
                    :action="route('admin.logout')"
                    label="Keluar"
                    heading="Keluar dari Panel Admin?"
                    description="Anda akan mengakhiri sesi panel admin ini dan kembali ke halaman masuk."
                    button-class="p-2 text-white/70 hover:text-status-danger-border rounded-lg transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                </x-logout>
            </div>
        </header>
        @endif

        <nav id="admin-web-menu" x-show="showMobileNav" x-transition class="lg:hidden sticky top-14 z-20 border-b border-border bg-white shadow-sm" style="display:none" aria-label="Menu portal">
            <div class="max-w-3xl mx-auto grid grid-cols-2 gap-x-1 gap-y-0 p-3 sm:grid-cols-3">
                @foreach($adminNavItems as $nav)
                    @php $isMobileActive = request()->routeIs($nav['pattern']); @endphp
                    <a href="{{ route($nav['route']) }}" @click="showMobileNav = false" class="flex items-center gap-2 rounded-md px-3 py-2.5 text-xs font-medium {{ $isMobileActive ? 'bg-primary-light text-primary' : 'text-ink hover:bg-sage' }}">
                        @if($nav['icon_svg'] === '__clock__')
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @else
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon_svg'] }}"/></svg>
                        @endif
                        <span class="truncate">{{ $nav['name'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Area Konten --}}
        <main class="flex-grow p-4 md:p-6 lg:p-8 pb-8 animate-pageIn">
            {{-- Notifikasi Berhasil --}}
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-status-success-border bg-status-success-bg p-4 text-[13px] text-status-success shadow-2xs">
                    <svg class="mt-0.5 h-4.5 w-4.5 shrink-0 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="font-medium leading-relaxed">{{ session('success') }}</div>
                </div>
            @endif

            {{-- Notifikasi Kendala --}}
            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-status-danger-border bg-status-danger-bg p-4 text-[13px] text-status-danger shadow-2xs">
                    <svg class="mt-0.5 h-4.5 w-4.5 shrink-0 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <div class="font-medium leading-relaxed">{{ session('error') }}</div>
                </div>
            @endif

            {{ $slot }}
        </main>

        {{-- Footer Layar Desktop --}}
        <footer class="hidden lg:block bg-white border-t border-border py-4 text-center text-xs text-text-body/70">
            &copy; {{ date('Y') }} PT. Zein Internasional â€” Sistem Administrasi Resmi
        </footer>

    </div>

    @php
        $mobileSidebarItems = collect($adminNavItems)->map(fn ($nav) => [
            'label' => $nav['name'],
            'url' => route($nav['route']),
            'active' => request()->routeIs($nav['pattern']),
            'icon' => $nav['icon_svg'],
        ])->all();
        $mobileProfileUrl = $userRole === 'agen'
            ? route('agen.account-settings.index')
            : route('admin.account-settings.index');
        $mobileRoleLabel = $userRole === 'agen'
            ? 'Agen'
            : ($userRole === 'super_admin' ? 'Super Admin' : 'Admin');
    @endphp
    <x-mobile.sidebar
        :items="$mobileSidebarItems"
        :name="auth()->user()?->name ?? 'Admin'"
        :role="$mobileRoleLabel"
        :avatar-url="auth()->user()?->avatar_url"
        :initials="auth()->user()?->initials ?? 'A'"
        :profile-url="$mobileProfileUrl"
        :logout-url="route('admin.logout')" />

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         NAVIGASI BAWAH LAYAR MOBILE (ADMIN)
         â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    @php
        $isOtherActive = false;
        foreach ($adminNavItems as $nav) {
            if (empty($nav['is_bottom_tab']) && request()->routeIs($nav['pattern'])) {
                $isOtherActive = true;
                break;
            }
        }
    @endphp

    <div x-data="{ showMoreMenu: false }" class="hidden">
        
        {{-- Backdrop Drawer "Fitur Lainnya" --}}
        <div x-show="showMoreMenu" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showMoreMenu = false"
             class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs"
             style="display: none;"></div>

        {{-- Bottom Sheet / Drawer "Fitur Lainnya" --}}
        <div x-show="showMoreMenu" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-250"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="fixed inset-x-0 bottom-0 z-50 flex max-h-[80vh] flex-col overflow-hidden rounded-t-2xl border-t border-border bg-white shadow-2xl"
             style="display: none; padding-bottom: max(1.25rem, env(safe-area-inset-bottom, 0px));">
            
            {{-- Handle Bar Drawer --}}
            <div class="pt-3 pb-2 flex justify-center cursor-pointer" @click="showMoreMenu = false">
                <div class="h-1 w-10 rounded-full bg-border-strong"></div>
            </div>

            {{-- Header Drawer --}}
            <div class="px-6 py-3 border-b border-border flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-ink">Fitur Lainnya</h3>
                    <p class="text-[11px] text-text-body mt-0.5">Kelola seluruh modul administrasi & layanan jamaah.</p>
                </div>
                <button type="button" 
                        @click="showMoreMenu = false" 
                        class="p-1.5 rounded-xl text-text-body hover:bg-sage transition-colors"
                        aria-label="Tutup Menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- List Menu Fitur Lainnya (Single Source of Truth) --}}
            <div id="admin-mobile-drawer-menu" class="p-4 space-y-2 overflow-y-auto max-h-[60vh]">
                @php $currentDrawerSection = 'Menu Utama'; @endphp
                @foreach($adminNavItems as $nav)
                    @if(empty($nav['is_bottom_tab']))
                        @php
                            $itemSection = $nav['section'] ?? 'Menu Utama';
                            $isItemActive = request()->routeIs($nav['pattern']);
                        @endphp
                        @if($itemSection !== $currentDrawerSection)
                            @php $currentDrawerSection = $itemSection; @endphp
                            <div class="mt-2 border-t border-border px-1.5 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-[0.14em] text-text-muted">
                                {{ $currentDrawerSection }}
                            </div>
                        @endif
                        <a href="{{ route($nav['route']) }}" 
                           @click="showMoreMenu = false" 
                           class="flex items-center gap-3 rounded-lg p-2.5 transition-colors {{ $isItemActive ? 'bg-primary-light text-ink' : 'text-ink hover:bg-canvas' }}">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md {{ $isItemActive ? 'bg-primary text-white' : 'bg-sage text-primary' }}">
                                @if($nav['icon_svg'] === '__clock__')
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @else
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon_svg'] }}"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <div class="text-[13px] font-semibold leading-tight">{{ $nav['name'] }}</div>
                                <div class="mt-0.5 text-[11px] font-normal leading-snug text-text-muted">{{ $nav['desc'] }}</div>
                            </div>
                            @if($isItemActive)
                                <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>

        </div>

        {{-- Bar Navigasi Bawah Mobile (4 Tab: 3 Tab Utama + Fitur Lainnya) --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-white/95 backdrop-blur-lg lg:hidden"
             style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom, 0px));">
            
            <div class="grid {{ $userRole === 'agen' ? 'grid-cols-3' : 'grid-cols-4' }} items-center h-16 px-1 max-w-md mx-auto relative">
                @foreach($adminNavItems as $nav)
                    @if(!empty($nav['is_bottom_tab']))
                        @php
                            $isTabActive = request()->routeIs($nav['pattern']);
                        @endphp
                        <a href="{{ route($nav['route']) }}" 
                           class="group relative flex h-full min-h-[44px] flex-col items-center justify-center py-1 text-center transition-colors {{ $isTabActive ? 'text-primary' : 'text-text-body hover:text-ink' }}"
                           aria-label="{{ $nav['tab_label'] ?? $nav['name'] }}">
                            <div class="relative p-1">
                                @if($nav['icon_svg'] === '__clock__')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @else
                                    <svg class="h-5 w-5 {{ $isTabActive ? 'stroke-[2]' : 'stroke-[1.7]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon_svg'] }}"/>
                                    </svg>
                                @endif
                                @if($isTabActive)
                                    <span class="absolute -top-1 left-1/2 h-0.5 w-8 -translate-x-1/2 rounded-full bg-primary"></span>
                                @endif
                            </div>
                            <span class="mt-1 text-[10px] tracking-tight {{ $isTabActive ? 'font-semibold text-primary' : 'font-medium text-text-body' }}">
                                {{ $nav['tab_label'] ?? $nav['name'] }}
                            </span>
                        </a>
                    @endif
                @endforeach

                @if($userRole !== 'agen')
                {{-- 4. Fitur Lainnya (Drawer Toggle) --}}
                <button type="button" 
                        @click="showMoreMenu = !showMoreMenu"
                        class="group relative flex h-full min-h-[44px] cursor-pointer flex-col items-center justify-center py-1 text-center transition-colors {{ $isOtherActive ? 'text-primary' : 'text-text-body hover:text-ink' }}"
                        aria-label="Buka Menu Fitur Lainnya">
                    <div class="relative p-1">
                        <svg class="h-5 w-5 {{ $isOtherActive ? 'stroke-[2]' : 'stroke-[1.7]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                        @if($isOtherActive)
                            <span class="absolute -top-1 left-1/2 h-0.5 w-8 -translate-x-1/2 rounded-full bg-primary"></span>
                        @endif
                    </div>
                    <span class="mt-1 text-[10px] tracking-tight {{ $isOtherActive ? 'font-semibold text-primary' : 'font-medium text-text-body' }}">
                        Fitur Lainnya
                    </span>
                </button>
                @endif

            </div>
        </nav>

    </div>

    {{-- Toast Notification System (Global for all admin actions & flash messages) --}}
    <x-toast-notification />

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>
