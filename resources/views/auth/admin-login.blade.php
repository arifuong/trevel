<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — PT. Zein Internasional</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#08241A">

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
        @keyframes authIn {
            0% { opacity: 0; transform: translateY(12px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .animate-authIn {
            animation: authIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }

        .animate-shake {
            animation: shake 0.4s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-authIn,
            .animate-shake {
                animation: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="ui-shell ui-admin font-sans antialiased bg-dark text-text-body min-h-screen flex items-center justify-center p-4 sm:p-6"
      x-data="{ showPassword: false, isSubmitting: false }">

    <div class="w-full max-w-4xl overflow-hidden rounded-2xl border border-white/10 bg-white shadow-2xl shadow-black/30 animate-authIn">

        <div class="grid md:grid-cols-[0.95fr_1.05fr]">

            {{-- Panel identitas --}}
            <aside class="relative hidden md:flex flex-col justify-between bg-ink p-9 text-white">
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('images/logo-zein.webp') }}"
                             alt="Zein Tour"
                             class="h-7 w-auto object-contain brightness-0 invert"
                             width="110" height="28">
                        <span class="text-[11px] font-medium uppercase tracking-[0.16em] text-white/40">Panel internal</span>
                    </a>

                    <p class="mt-14 font-display text-[1.75rem] font-semibold leading-[1.15] tracking-[-0.028em] text-white">
                        Operasional umrah,<br>tercatat dalam satu panel.
                    </p>
                    <p class="mt-3 max-w-[16rem] text-[13px] leading-relaxed text-white/55">
                        Pendaftaran, pembayaran, dokumen, dan keberangkatan jamaah — untuk admin dan agen resmi Zein.
                    </p>
                </div>

                <div class="mt-12 border-t border-white/10 pt-6">
                    <dl class="space-y-2.5 text-[11px]">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-white/40">Izin PPIU</dt>
                            <dd class="font-medium text-white/75">U.255 / 2020</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-white/40">Izin PIHK</dt>
                            <dd class="font-medium text-white/75">0721 / 2021</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-white/40">Akses</dt>
                            <dd class="font-medium text-white/75">Admin &amp; agen terverifikasi</dd>
                        </div>
                    </dl>
                </div>
            </aside>

            {{-- Form --}}
            <div class="px-6 py-8 sm:px-9 sm:py-10">

                <div class="mb-7">
                    <p class="eyebrow">Portal Admin &amp; Agen</p>
                    <h1 class="display-3 mt-2.5">Masuk ke panel</h1>
                    <p class="mt-2 text-[13px] leading-relaxed text-text-body">
                        Gunakan akun internal yang diberikan oleh administrator.
                    </p>
                </div>

                @if(session('error'))
                    <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs text-status-danger" role="alert">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.login') }}"
                      @submit="if(isSubmitting) { $event.preventDefault(); return false; } isSubmitting = true;"
                      class="space-y-5">
                    @csrf

                    <div class="field">
                        <label for="email" class="field-label">Email atau nomor WhatsApp</label>
                        <input type="text"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="username"
                               class="w-full px-3.5 py-2.5 text-sm @error('email') !border-status-danger !bg-status-danger-bg/40 @enderror"
                               placeholder="Email atau nomor WhatsApp">
                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <div class="flex items-baseline justify-between gap-3">
                            <label for="password" class="field-label">Password</label>
                            <a href="{{ route('password.request') }}" class="text-[11px] font-medium text-primary hover:underline">Lupa password?</a>
                        </div>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   class="w-full px-3.5 py-2.5 pr-11 text-sm @error('password') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                   placeholder="••••••••">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-text-muted transition-colors hover:text-primary"
                                    :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                                    tabindex="-1">
                                <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <svg x-show="showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" style="display:none" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            :class="isSubmitting ? 'pointer-events-none opacity-70' : ''"
                            class="btn btn-primary btn-lg w-full">
                        <svg x-show="isSubmitting" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="isSubmitting ? 'Memverifikasi…' : 'Masuk ke panel'">Masuk ke panel</span>
                        <svg x-show="!isSubmitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-8 flex items-center justify-between gap-4 border-t border-border pt-5 text-[11px]">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-medium text-text-muted transition-colors hover:text-primary">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        Beranda website
                    </a>
                    <p class="text-text-muted">&copy; {{ date('Y') }} PT. Zein Internasional</p>
                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/app.js'])
</body>
</html>
