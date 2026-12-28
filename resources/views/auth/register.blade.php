<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Jamaah — PT. Zein Internasional</title>
    <meta name="description" content="Daftar akun jamaah Portal Zein Tour untuk mulai mendaftar paket umrah dan haji, mengunggah dokumen, serta memantau keberangkatan.">
    <meta name="robots" content="noindex, follow">
    <meta name="theme-color" content="#ffffff">

    <link rel="preload" href="{{ asset('fonts/instrument-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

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

    @if(!empty($compiledCssContent))
        <style>{!! $compiledCssContent !!}</style>
    @else
        @vite(['resources/css/app.css'])
    @endif

    <style>
        .mouth-path {
            transition: d 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .brow-path {
            transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (prefers-reduced-motion: reduce) {
            .mouth-path, .brow-path {
                transition: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-white font-sans text-[#09090b] antialiased">
    <div class="flex min-h-[max(560px,100svh)] w-full items-center justify-center px-4 py-8 sm:px-6 sm:py-10">
        <div
            id="card-container"
            data-auth-error="{{ $errors->any() || session('error') ? '1' : '0' }}"
            class="grid w-full max-w-5xl overflow-hidden rounded-2xl border border-[#e4e4e7] bg-white text-[#09090b] shadow-[0_2px_12px_-4px_rgb(9_9_11/0.08)] md:grid-cols-[minmax(0,5fr)_minmax(0,8fr)]"
        >
            {{-- Lookout Left Pane — disembunyikan sepenuhnya di mobile (wajah tidak ditampilkan) --}}
            <aside class="hidden flex-col items-center justify-center gap-6 bg-[#f4f4f5]/60 px-8 py-12 md:flex" aria-label="Ilustrasi pendamping">
                <div
                    id="lookout-host"
                    data-slot="lookout"
                    class="pointer-events-none inline-block select-none"
                    style="width: 176px; height: 176px;"
                >
                    <svg viewBox="0 0 120 120" width="176" height="176" aria-hidden="true" focusable="false" class="block overflow-visible">
                        <defs>
                            <clipPath id="lookout-clip-0">
                                <ellipse cx="41" cy="64" rx="13.5" ry="15.5"></ellipse>
                            </clipPath>
                            <clipPath id="lookout-clip-1">
                                <ellipse cx="79" cy="64" rx="13.5" ry="15.5"></ellipse>
                            </clipPath>
                        </defs>

                        <!-- Head -->
                        <circle cx="60" cy="62" r="52" class="fill-white stroke-[#e4e4e7]" stroke-width="1.5"></circle>

                        <!-- Left Eye -->
                        <g data-slot="eye">
                            <ellipse cx="41" cy="64" rx="13.5" ry="15.5" class="fill-white stroke-[#e4e4e7]" stroke-width="1"></ellipse>
                            <g id="pupil-0">
                                <circle cx="41" cy="64" r="7.5" style="fill: #6366f1;"></circle>
                                <circle cx="41" cy="64" r="3.6" class="fill-[#09090b]"></circle>
                                <circle cx="38.4" cy="61" r="2" class="fill-white" opacity="0.95"></circle>
                            </g>
                            <g clip-path="url(#lookout-clip-0)">
                                <rect
                                    id="lid-0"
                                    x="26"
                                    y="48"
                                    width="30"
                                    height="34"
                                    class="fill-white"
                                    style="transform: translateY(-20px);"
                                ></rect>
                            </g>
                        </g>

                        <!-- Right Eye -->
                        <g data-slot="eye">
                            <ellipse cx="79" cy="64" rx="13.5" ry="15.5" class="fill-white stroke-[#e4e4e7]" stroke-width="1"></ellipse>
                            <g id="pupil-1">
                                <circle cx="79" cy="64" r="7.5" style="fill: #6366f1;"></circle>
                                <circle cx="79" cy="64" r="3.6" class="fill-[#09090b]"></circle>
                                <circle cx="76.4" cy="61" r="2" class="fill-white" opacity="0.95"></circle>
                            </g>
                            <g clip-path="url(#lookout-clip-1)">
                                <rect
                                    id="lid-1"
                                    x="64"
                                    y="48"
                                    width="30"
                                    height="34"
                                    class="fill-white"
                                    style="transform: translateY(-20px);"
                                ></rect>
                            </g>
                        </g>

                        <!-- Eyebrows -->
                        <path
                            id="brow-left"
                            d="M30 44 Q41 38.5 52 44"
                            fill="none"
                            stroke-width="2.6"
                            stroke-linecap="round"
                            class="brow-path stroke-[#09090b]"
                            style="transform: translateY(-2px) rotate(-6deg); transform-origin: 41px 42px;"
                        ></path>
                        <path
                            id="brow-right"
                            d="M68 44 Q79 38.5 90 44"
                            fill="none"
                            stroke-width="2.6"
                            stroke-linecap="round"
                            class="brow-path stroke-[#09090b]"
                            style="transform: translateY(-2px) rotate(6deg); transform-origin: 79px 42px;"
                        ></path>

                        <!-- Mouth -->
                        <path
                            id="mouth"
                            d="M54 92 Q60 90 66 92 Q60 90 54 92"
                            fill="none"
                            stroke-width="2.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="mouth-path stroke-[#09090b]"
                        ></path>
                    </svg>
                </div>
                <p class="max-w-[22ch] text-center text-sm text-pretty text-[#71717a]">
                    Saya membaca seiring Anda mengetik. Saya tidak akan melihat password Anda.
                </p>
            </aside>

            {{-- Form Right Pane --}}
            <div class="flex flex-col justify-center gap-4 px-6 py-8 sm:px-8 sm:py-9">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="Zein Tour — kembali ke beranda">
                        <img src="{{ asset('images/logo-zein.webp') }}"
                             alt="Zein Tour"
                             class="h-8 w-auto object-contain"
                             width="120" height="40">
                    </a>
                </div>

                <div>
                    <h1 class="font-sans text-2xl font-semibold tracking-tight text-[#09090b]">Daftar Akun Jamaah</h1>
                    <p class="mt-1 text-sm text-[#71717a]">Buat akun untuk mulai mendaftar paket. Anda bisa memilih paket setelah akun aktif.</p>
                </div>

                @if(session('success'))
                    <div class="flex items-start gap-2.5 rounded-lg border border-status-success-border bg-status-success-bg px-3.5 py-3 text-xs text-status-success" role="status">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium leading-relaxed">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="flex items-start gap-2.5 rounded-lg border border-status-warning-border bg-status-warning-bg px-3.5 py-3 text-xs text-status-warning" role="alert">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        <span class="font-medium leading-relaxed">{{ session('warning') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-start gap-2.5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs text-status-danger" role="alert">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                    </div>
                @endif

                <form id="auth-form" method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-x-4 gap-y-4 lg:grid-cols-2">
                    <div class="flex flex-col gap-1.5 lg:col-span-2">
                        <label for="name" class="text-sm font-medium text-[#09090b]">Nama lengkap sesuai KTP</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap sesuai KTP"
                            required
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            @class([
                                'h-11 w-full rounded-md border bg-white px-3 text-base font-normal text-[#09090b] outline-none transition placeholder:text-[#a1a1aa] focus-visible:ring-[3px] md:text-sm',
                                'border-[#dc2626] focus-visible:border-[#dc2626] focus-visible:ring-[#dc2626]/20' => $errors->has('name'),
                                'border-[#e4e4e7] focus-visible:border-[#18181b] focus-visible:ring-[#18181b]/20' => ! $errors->has('name'),
                            ])
                        >
                        @error('name')
                            <p id="name-error" class="flex items-center gap-1.5 text-xs font-medium text-[#dc2626]">
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-sm font-medium text-[#09090b]">Alamat email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            inputmode="email"
                            autocomplete="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            @class([
                                'h-11 w-full rounded-md border bg-white px-3 text-base font-normal text-[#09090b] outline-none transition placeholder:text-[#a1a1aa] focus-visible:ring-[3px] md:text-sm',
                                'border-[#dc2626] focus-visible:border-[#dc2626] focus-visible:ring-[#dc2626]/20' => $errors->has('email'),
                                'border-[#e4e4e7] focus-visible:border-[#18181b] focus-visible:ring-[#18181b]/20' => ! $errors->has('email'),
                            ])
                        >
                        @error('email')
                            <p id="email-error" class="flex items-center gap-1.5 text-xs font-medium text-[#dc2626]">
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="phone" class="text-sm font-medium text-[#09090b]">Nomor HP / WhatsApp</label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            required
                            @error('phone') aria-invalid="true" aria-describedby="phone-error" @else aria-describedby="phone-hint" @enderror
                            @class([
                                'h-11 w-full rounded-md border bg-white px-3 text-base font-normal text-[#09090b] outline-none transition placeholder:text-[#a1a1aa] focus-visible:ring-[3px] md:text-sm',
                                'border-[#dc2626] focus-visible:border-[#dc2626] focus-visible:ring-[#dc2626]/20' => $errors->has('phone'),
                                'border-[#e4e4e7] focus-visible:border-[#18181b] focus-visible:ring-[#18181b]/20' => ! $errors->has('phone'),
                            ])
                        >
                        @error('phone')
                            <p id="phone-error" class="flex items-center gap-1.5 text-xs font-medium text-[#dc2626]">
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @else
                            <p id="phone-hint" class="text-xs text-[#71717a]">Dipakai untuk informasi pendaftaran dan keberangkatan.</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-sm font-medium text-[#09090b]">Password</label>
                        <span class="relative flex">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                required
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                @class([
                                    'h-11 w-full rounded-md border bg-white px-3 pr-11 text-base font-normal text-[#09090b] outline-none transition placeholder:text-[#a1a1aa] focus-visible:ring-[3px] md:text-sm',
                                    'border-[#dc2626] focus-visible:border-[#dc2626] focus-visible:ring-[#dc2626]/20' => $errors->has('password'),
                                    'border-[#e4e4e7] focus-visible:border-[#18181b] focus-visible:ring-[#18181b]/20' => ! $errors->has('password'),
                                ])
                            >
                            <button
                                type="button"
                                id="show-password"
                                data-password-toggle="password"
                                data-label-show="Tampilkan password"
                                data-label-hide="Sembunyikan password"
                                data-slot="cta-primary"
                                data-lookout="reveal"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 inline-flex w-11 cursor-pointer items-center justify-center rounded-r-md text-[#71717a] outline-none hover:text-[#09090b] focus-visible:ring-[3px] focus-visible:ring-[#18181b]/20"
                            >
                                <svg data-eye-on aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-eye-off aria-hidden="true" viewBox="0 0 24 24" class="hidden size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18"></path>
                                    <path d="M10.6 5.2A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1"></path>
                                    <path d="M6.6 6.6A17.9 17.9 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.3-.9"></path>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
                                </svg>
                            </button>
                        </span>

                        <div id="pw-strength" class="hidden" role="status" aria-live="polite">
                            <div class="flex flex-col gap-1.5">
                                <div class="flex gap-1.5" aria-hidden="true">
                                    <span data-pw-bar class="h-1 flex-1 rounded-full bg-[#e4e4e7] transition-colors duration-300"></span>
                                    <span data-pw-bar class="h-1 flex-1 rounded-full bg-[#e4e4e7] transition-colors duration-300"></span>
                                    <span data-pw-bar class="h-1 flex-1 rounded-full bg-[#e4e4e7] transition-colors duration-300"></span>
                                    <span data-pw-bar class="h-1 flex-1 rounded-full bg-[#e4e4e7] transition-colors duration-300"></span>
                                </div>
                                <p class="flex items-center justify-between gap-3 text-[11px] text-[#71717a]">
                                    <span>Kekuatan: <span id="pw-label" class="font-semibold text-[#09090b]"></span></span>
                                    <span id="pw-count"></span>
                                </p>
                            </div>
                        </div>

                        @error('password')
                            <p id="password-error" class="flex items-center gap-1.5 text-xs font-medium text-[#dc2626]">
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @else
                            <p id="password-hint" class="text-xs text-[#71717a]">Gunakan minimal 8 karakter, campur huruf dan angka.</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password_confirmation" class="text-sm font-medium text-[#09090b]">Konfirmasi password</label>
                        <span class="relative flex">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Ulangi password di atas"
                                required
                                class="h-11 w-full rounded-md border border-[#e4e4e7] bg-white px-3 pr-11 text-base font-normal text-[#09090b] outline-none transition placeholder:text-[#a1a1aa] focus-visible:border-[#18181b] focus-visible:ring-[3px] focus-visible:ring-[#18181b]/20 md:text-sm"
                            >
                            <button
                                type="button"
                                id="show-password-confirmation"
                                data-password-toggle="password_confirmation"
                                data-label-show="Tampilkan konfirmasi password"
                                data-label-hide="Sembunyikan konfirmasi password"
                                data-slot="cta-primary"
                                data-lookout="reveal"
                                aria-label="Tampilkan konfirmasi password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 inline-flex w-11 cursor-pointer items-center justify-center rounded-r-md text-[#71717a] outline-none hover:text-[#09090b] focus-visible:ring-[3px] focus-visible:ring-[#18181b]/20"
                            >
                                <svg data-eye-on aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg data-eye-off aria-hidden="true" viewBox="0 0 24 24" class="hidden size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18"></path>
                                    <path d="M10.6 5.2A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1"></path>
                                    <path d="M6.6 6.6A17.9 17.9 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.3-.9"></path>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"></path>
                                </svg>
                            </button>
                        </span>

                        <div id="confirm-status" class="hidden">
                            <p class="flex items-center gap-1.5 text-[11px] font-medium">
                                <svg id="confirm-icon-ok" class="hidden size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <svg id="confirm-icon-bad" class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span id="confirm-text"></span>
                            </p>
                        </div>
                    </div>
                    </div>

                    <button
                        type="submit"
                        id="submit-button"
                        class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-[#254d35] px-4 text-sm font-medium text-[#fafafa] shadow-sm outline-none transition-[transform,box-shadow,background-color] duration-150 hover:bg-[#1d3e2b] hover:shadow-md focus-visible:ring-[3px] focus-visible:ring-[#254d35]/40 active:scale-[0.98]"
                    >
                        <svg id="submit-spinner" class="hidden size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span id="submit-label">Buat akun</span>
                    </button>

                    <p id="form-note" aria-live="polite" class="empty:hidden text-sm text-[#71717a]"></p>
                </form>

                <div class="flex items-center gap-3" aria-hidden="true">
                    <span class="h-px flex-1 bg-[#e4e4e7]"></span>
                    <span class="text-[11px] font-medium uppercase tracking-[0.12em] text-[#71717a]">atau</span>
                    <span class="h-px flex-1 bg-[#e4e4e7]"></span>
                </div>

                <a href="{{ route('auth.google') }}"
                   class="inline-flex h-11 w-full items-center justify-center gap-2.5 rounded-md border border-[#e4e4e7] bg-white px-4 text-sm font-medium text-[#09090b] shadow-sm outline-none transition-colors hover:bg-[#f4f4f5] focus-visible:ring-[3px] focus-visible:ring-[#18181b]/20">
                    <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>

                <p class="text-center text-sm text-[#71717a]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-[#09090b] underline underline-offset-4 hover:text-[#14523c]">Masuk di sini</a>
                </p>

                <p class="flex items-start gap-2 text-[11px] leading-relaxed text-[#71717a]">
                    <svg class="mt-0.5 size-3.5 shrink-0 text-[#14523c]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <span>Dengan mendaftar, Anda menyetujui pemrosesan data untuk kebutuhan layanan perjalanan umrah dan haji.</span>
                </p>

                <p class="text-center text-[10px] font-medium tracking-wide text-[#a1a1aa]">
                    PPIU Kemenag RI No. U.255/2020 &middot; PIHK No. 0721/2021
                </p>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#e4e4e7] pt-4 text-[11px] text-[#71717a]">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium transition-colors hover:text-[#09090b]">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        Kembali ke beranda
                    </a>
                    <span>&copy; {{ date('Y') }} PT. Zein Internasional</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const LID = {
                neutral: -30,
                reading: -32,
                secret: -20,
                peek: -38,
                happy: -25,
                sad: -27,
                sleepy: -13,
            };

            const BROWS = {
                neutral: { left: 'translateY(0)', right: 'translateY(0)' },
                reading: { left: 'translateY(-1px)', right: 'translateY(-1px)' },
                secret: { left: 'translateY(-2px) rotate(-6deg)', right: 'translateY(-2px) rotate(6deg)' },
                peek: { left: 'translateY(-6px)', right: 'translateY(-6px)' },
                happy: { left: 'translateY(-3px)', right: 'translateY(-3px)' },
                sad: { left: 'translateY(2px) rotate(-14deg)', right: 'translateY(2px) rotate(14deg)' },
                sleepy: { left: 'translateY(4px)', right: 'translateY(4px)' },
            };

            const MOUTH = {
                neutral: 'M52 91 Q60 93.5 68 91 Q60 93.5 52 91',
                reading: 'M53 91 Q60 92.5 67 91 Q60 92.5 53 91',
                secret: 'M54 92 Q60 90 66 92 Q60 90 54 92',
                peek: 'M56 89 Q60 97 64 89 Q60 82 56 89',
                happy: 'M49 89 Q60 100 71 89 Q60 100 49 89',
                sad: 'M51 95 Q60 87.5 69 95 Q60 87.5 51 95',
                sleepy: 'M55 92 Q60 92.2 65 92 Q60 92.2 55 92',
            };

            const host = document.getElementById('lookout-host');
            const pupils = [document.getElementById('pupil-0'), document.getElementById('pupil-1')];
            const lids = [document.getElementById('lid-0'), document.getElementById('lid-1')];
            const browLeft = document.getElementById('brow-left');
            const browRight = document.getElementById('brow-right');
            const mouth = document.getElementById('mouth');
            const form = document.getElementById('auth-form');
            const card = document.getElementById('card-container');
            const formNote = document.getElementById('form-note');
            const submitBtn = document.getElementById('submit-button');
            const submitLabel = document.getElementById('submit-label');
            const submitSpinner = document.getElementById('submit-spinner');

            if (!host || !form || !card) return;

            const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
            const hasError = card.dataset.authError === '1';

            // The face is hidden on mobile. Don't run the animation loop there.
            let enabled = host.getClientRects().length > 0;

            // Mirror span for measuring caret
            const mirror = document.createElement('span');
            mirror.setAttribute('aria-hidden', 'true');
            mirror.style.cssText = 'position:absolute;visibility:hidden;white-space:pre;left:-9999px;top:-9999px;pointer-events:none;';
            document.body.appendChild(mirror);
            let maskWidth = 0;

            const adoptFieldFont = (el) => {
                const cs = getComputedStyle(el);
                const props = ['fontFamily', 'fontSize', 'fontWeight', 'fontStyle', 'fontVariant', 'fontStretch', 'letterSpacing', 'wordSpacing', 'textTransform'];
                for (const p of props) mirror.style[p] = cs[p];
                mirror.textContent = '•';
                maskWidth = mirror.getBoundingClientRect().width;
            };

            const caretPoint = (el) => {
                const r = el.getBoundingClientRect();
                const cs = getComputedStyle(el);
                const centre = { x: r.left + r.width / 2, y: r.top + r.height / 2 };
                if (cs.direction === 'rtl' || !['left', 'start'].includes(cs.textAlign)) return centre;
                const upTo = el.selectionStart ?? el.value.length;
                let w = 0;
                if (el.type === 'password') {
                    w = maskWidth * upTo;
                } else {
                    mirror.textContent = el.value.slice(0, upTo);
                    w = upTo ? mirror.getBoundingClientRect().width : 0;
                }
                const inset = (parseFloat(cs.paddingLeft) || 0) + (parseFloat(cs.borderLeftWidth) || 0);
                return { x: r.left + clamp(inset + w - el.scrollLeft, inset, r.width - 8), y: centre.y };
            };

            let gaze = { x: -0.9, y: 0.55 };
            let target = { x: -0.9, y: 0.55 };
            let lid = { y: LID.secret, target: LID.secret, blinkTo: null };
            let expr = 'secret';
            let mood = hasError ? 'sad' : 'secret';
            let rect = host.getBoundingClientRect();
            let focused = null;
            let pointer = null;
            let pointerDirty = false;
            let peekTarget = null;
            let sleepy = false;
            let raf = 0;
            let blinkTimer = 0;
            let blinkBack = 0;
            let idleTimer = 0;
            let peekTimer = 0;
            let decideTimer = 0;
            let lastArm = 0;
            let firstBlink = true;

            const paint = () => {
                for (const p of pupils) if (p) p.style.transform = `translate(${(gaze.x * 6).toFixed(2)}px, ${(gaze.y * 5).toFixed(2)}px)`;
                for (const l of lids) if (l) l.style.transform = `translateY(${lid.y.toFixed(2)}px)`;
            };

            const aimAt = (px, py) => {
                const w = Math.max(rect.width, 1);
                const h = Math.max(rect.height, 1);
                const cx = rect.left + rect.width / 2;
                const cy = rect.top + rect.height * 0.5;
                target.x = clamp((px - cx) / (w * 1.6), -1, 1);
                target.y = clamp((py - cy) / (h * 1.6), -1, 1);
            };

            const setExpr = (next) => {
                if (next === expr) return;
                expr = next;
                lid.target = LID[next];
                browLeft.style.transform = BROWS[next].left;
                browRight.style.transform = BROWS[next].right;
                mouth.setAttribute('d', MOUTH[next]);
            };

            const tick = () => {
                raf = 0;
                if (!enabled) return;
                if (pointerDirty) {
                    pointerDirty = false;
                    if (pointer && !focused && !peekTarget && !sleepy && mood === 'auto') {
                        aimAt(pointer.x, pointer.y);
                    }
                }
                const lidGoal = lid.blinkTo !== null ? lid.blinkTo : lid.target;
                if (reduce.matches) {
                    gaze.x = target.x;
                    gaze.y = target.y;
                    lid.y = lidGoal;
                    paint();
                    return;
                }
                gaze.x += (target.x - gaze.x) * 0.18;
                gaze.y += (target.y - gaze.y) * 0.18;
                lid.y += (lidGoal - lid.y) * (lid.blinkTo !== null ? 0.55 : 0.28);
                paint();
                const moving = Math.abs(target.x - gaze.x) > 0.002 || Math.abs(target.y - gaze.y) > 0.002 || Math.abs(lidGoal - lid.y) > 0.05;
                if (moving) raf = requestAnimationFrame(tick);
                else {
                    gaze.x = target.x;
                    gaze.y = target.y;
                    lid.y = lidGoal;
                    paint();
                }
            };

            const wake = () => {
                if (!enabled) return;
                if (!raf) raf = requestAnimationFrame(tick);
            };

            const lookAway = () => {
                const f = focused ? focused.getBoundingClientRect() : null;
                const fieldIsRight = f ? f.left + f.width / 2 > rect.left + rect.width / 2 : true;
                target.x = fieldIsRight ? -0.9 : 0.9;
                target.y = 0.55;
            };

            const restPose = () => {
                target.x = 0.45;
                target.y = 0.1;
            };

            const decide = () => {
                if (!enabled) return;
                const secretField = !!focused && focused.type === 'password';
                if (mood !== 'auto') {
                    setExpr(mood);
                } else if (peekTarget) {
                    setExpr('peek');
                } else if (secretField) {
                    setExpr('secret');
                } else if (focused) {
                    setExpr('reading');
                } else if (sleepy) {
                    setExpr('sleepy');
                } else {
                    setExpr('neutral');
                }

                if (peekTarget) {
                    aimAt(peekTarget.x, peekTarget.y);
                } else if (expr === 'secret' || (mood === 'secret' && !focused)) {
                    lookAway();
                } else if (focused) {
                    const p = caretPoint(focused);
                    aimAt(p.x, p.y);
                } else if (expr === 'sleepy') {
                    target.x = 0;
                    target.y = 0.5;
                } else if (pointer && mood === 'auto') {
                    aimAt(pointer.x, pointer.y);
                } else {
                    restPose();
                }
                wake();
            };

            const scheduleDecide = () => {
                if (!enabled || decideTimer) return;
                decideTimer = window.setTimeout(() => {
                    decideTimer = 0;
                    decide();
                }, 0);
            };

            const armIdle = (force = false) => {
                if (!enabled) return;
                const now = performance.now();
                if (!force && now - lastArm < 800 && !sleepy) return;
                lastArm = now;
                window.clearTimeout(idleTimer);
                if (sleepy) {
                    sleepy = false;
                    scheduleDecide();
                }
                if (!reduce.matches) {
                    idleTimer = window.setTimeout(() => {
                        sleepy = true;
                        scheduleDecide();
                    }, 8000);
                }
            };

            const doBlink = () => {
                if (!enabled || reduce.matches || document.hidden) return;
                lid.blinkTo = 0;
                wake();
                blinkBack = window.setTimeout(() => {
                    lid.blinkTo = null;
                    wake();
                    if (Math.random() < 0.18) blinkTimer = window.setTimeout(doBlink, 180);
                    else scheduleBlink();
                }, 110);
            };

            const scheduleBlink = () => {
                window.clearTimeout(blinkTimer);
                if (!enabled || reduce.matches || document.hidden) return;
                const delay = firstBlink ? 6500 + Math.random() * 2500 : 2500 + Math.random() * 3500;
                firstBlink = false;
                blinkTimer = window.setTimeout(doBlink, delay);
            };

            const peek = (at, ms) => {
                if (!enabled) return;
                peekTarget = at;
                scheduleDecide();
                window.clearTimeout(peekTimer);
                peekTimer = window.setTimeout(() => {
                    peekTarget = null;
                    scheduleDecide();
                }, ms);
            };

            const live = () => {
                if (mood === 'secret') {
                    mood = 'auto';
                    scheduleDecide();
                }
            };

            card.addEventListener('pointerdown', live, true);
            card.addEventListener('focusin', live, true);

            form.addEventListener('focusin', (e) => {
                const t = e.target;
                if (t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA')) {
                    focused = t;
                    adoptFieldFont(focused);
                    rect = host.getBoundingClientRect();
                    armIdle(true);
                    scheduleDecide();
                }
            });

            form.addEventListener('focusout', () => {
                focused = null;
                scheduleDecide();
            });

            form.addEventListener('input', () => {
                armIdle();
                if (focused) scheduleDecide();
            });

            document.addEventListener('selectionchange', () => {
                if (focused && document.activeElement === focused) scheduleDecide();
            });

            window.addEventListener('pointermove', (e) => {
                pointer = { x: e.clientX, y: e.clientY };
                pointerDirty = true;
                armIdle();
                wake();
            }, { passive: true });

            const refreshRect = () => {
                rect = host.getBoundingClientRect();
                scheduleDecide();
            };

            window.addEventListener('resize', () => {
                if (!enabled) return;
                refreshRect();
            });

            window.addEventListener('scroll', () => {
                if (!enabled) return;
                refreshRect();
            }, { passive: true, capture: true });

            // Pause/resume the face when crossing the mobile breakpoint.
            const desktopQuery = window.matchMedia('(min-width: 768px)');
            const syncEnabled = () => {
                const next = host.getClientRects().length > 0;
                if (next === enabled) {
                    if (enabled) rect = host.getBoundingClientRect();
                    return;
                }
                enabled = next;
                if (enabled) {
                    rect = host.getBoundingClientRect();
                    armIdle(true);
                    scheduleBlink();
                    scheduleDecide();
                    paint();
                } else {
                    window.clearTimeout(blinkTimer);
                    window.clearTimeout(idleTimer);
                    window.clearTimeout(peekTimer);
                    window.clearTimeout(decideTimer);
                    decideTimer = 0;
                    window.cancelAnimationFrame(raf);
                    raf = 0;
                }
            };
            if (desktopQuery.addEventListener) desktopQuery.addEventListener('change', syncEnabled);
            else if (desktopQuery.addListener) desktopQuery.addListener(syncEnabled);

            // Password reveal buttons (peek at the field while revealing)
            document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
                const targetInput = document.getElementById(btn.dataset.passwordToggle);
                const eyeOn = btn.querySelector('[data-eye-on]');
                const eyeOff = btn.querySelector('[data-eye-off]');
                if (!targetInput || !eyeOn || !eyeOff) return;

                const showLabel = btn.dataset.labelShow || 'Tampilkan password';
                const hideLabel = btn.dataset.labelHide || 'Sembunyikan password';

                btn.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                });

                btn.addEventListener('click', () => {
                    const reveal = targetInput.type === 'password';
                    targetInput.type = reveal ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', String(reveal));
                    btn.setAttribute('aria-label', reveal ? hideLabel : showLabel);
                    eyeOn.classList.toggle('hidden', reveal);
                    eyeOff.classList.toggle('hidden', !reveal);

                    const r = btn.getBoundingClientRect();
                    peek({ x: r.left + r.width / 2, y: r.top + r.height / 2 }, 1400);

                    targetInput.focus({ preventScroll: true });
                    const end = targetInput.value.length;
                    try { targetInput.setSelectionRange(end, end); } catch (_) {}
                });
            });

            // Password strength & confirmation feedback
            const pwInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const pwStrength = document.getElementById('pw-strength');
            const pwBars = Array.from(document.querySelectorAll('[data-pw-bar]'));
            const pwLabel = document.getElementById('pw-label');
            const pwCount = document.getElementById('pw-count');
            const pwHint = document.getElementById('password-hint');
            const confirmStatus = document.getElementById('confirm-status');
            const confirmText = document.getElementById('confirm-text');
            const confirmOk = document.getElementById('confirm-icon-ok');
            const confirmBad = document.getElementById('confirm-icon-bad');

            const pwScore = (p) => {
                let s = 0;
                if (p.length >= 8) s++;
                if (p.length >= 12) s++;
                if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++;
                if (/[0-9]/.test(p)) s++;
                if (/[^A-Za-z0-9]/.test(p)) s++;
                return Math.min(s, 4);
            };
            const pwLabels = ['', 'Lemah', 'Cukup kuat', 'Kuat', 'Sangat kuat'];
            const pwBarColor = (score) => score === 1 ? '#dc2626' : score === 2 ? '#d97706' : score === 3 ? '#18181b' : '#16a34a';

            const syncConfirmUi = () => {
                if (!confirmInput || !confirmStatus) return;
                const val = confirmInput.value;
                const hasVal = val.length > 0;
                confirmStatus.classList.toggle('hidden', !hasVal);
                if (!hasVal) return;

                const match = val === (pwInput ? pwInput.value : '');
                if (confirmText) confirmText.textContent = match ? 'Password cocok' : 'Password belum cocok';
                if (confirmOk) confirmOk.classList.toggle('hidden', !match);
                if (confirmBad) confirmBad.classList.toggle('hidden', match);
                confirmStatus.style.color = match ? '#16a34a' : '#dc2626';
            };

            const syncPasswordUi = () => {
                if (!pwInput) return;
                const val = pwInput.value;
                if (pwStrength) pwStrength.classList.toggle('hidden', val.length === 0);
                if (pwHint) pwHint.classList.toggle('hidden', val.length > 0);

                const s = pwScore(val);
                pwBars.forEach((bar, i) => {
                    bar.style.backgroundColor = i < s ? pwBarColor(s) : '';
                });
                if (pwLabel) {
                    pwLabel.textContent = pwLabels[s];
                    pwLabel.style.color = s >= 3 ? '#16a34a' : '#09090b';
                }
                if (pwCount) pwCount.textContent = val.length + ' karakter';
                syncConfirmUi();
            };

            if (pwInput) pwInput.addEventListener('input', syncPasswordUi);
            if (confirmInput) confirmInput.addEventListener('input', syncConfirmUi);

            // Real form submission: let native validation + server handle it.
            form.addEventListener('submit', (e) => {
                if (form.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset.submitting = '1';
                mood = 'happy';
                if (formNote) formNote.textContent = 'Membuat akun Anda…';
                scheduleDecide();
                if (submitBtn) {
                    submitBtn.classList.add('pointer-events-none', 'opacity-70');
                    submitBtn.setAttribute('aria-disabled', 'true');
                }
                if (submitSpinner) submitSpinner.classList.remove('hidden');
                if (submitLabel) submitLabel.textContent = 'Mendaftarkan…';
            });

            // Restore the button if the page is brought back from bfcache.
            window.addEventListener('pageshow', (e) => {
                if (!e.persisted) return;
                form.dataset.submitting = '';
                mood = 'auto';
                if (formNote) formNote.textContent = '';
                if (submitBtn) {
                    submitBtn.classList.remove('pointer-events-none', 'opacity-70');
                    submitBtn.removeAttribute('aria-disabled');
                }
                if (submitSpinner) submitSpinner.classList.add('hidden');
                if (submitLabel) submitLabel.textContent = 'Buat akun';
                scheduleDecide();
            });

            if (enabled) {
                armIdle(true);
                scheduleBlink();
                decide();
                paint();
            }
        })();
    </script>
</body>
</html>
