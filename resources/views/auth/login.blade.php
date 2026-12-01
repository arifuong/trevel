<x-layouts.main :title="'Masuk Portal Zein Tour — PT. Zein Internasional'">

    <section class="section bg-canvas">
        <div class="container-page">
            <div class="grid items-center gap-10 lg:grid-cols-[1.02fr_0.98fr] lg:gap-16">

                {{-- Panel brand: foto + izin, bukan kartu dekoratif --}}
                <aside class="relative hidden lg:flex min-h-[34rem] flex-col justify-between overflow-hidden rounded-2xl bg-dark p-10 text-white"
                       aria-hidden="true">
                    <img src="{{ asset('images/hero-640.webp') }}"
                         alt=""
                         class="absolute inset-0 h-full w-full object-cover opacity-35"
                         width="640" height="800" loading="lazy" decoding="async">
                    <div class="absolute inset-0 bg-dark/75"></div>

                    <div class="relative">
                        <img src="{{ asset('images/logo-zein-white.webp') }}"
                             alt="Zein Tour"
                             class="h-8 w-auto object-contain"
                             width="120" height="32">
                    </div>

                    <div class="relative max-w-sm">
                        <p class="eyebrow text-accent">Satu Portal Zein Tour</p>
                        <p class="mt-4 font-display text-[2rem] font-semibold leading-[1.1] tracking-[-0.03em] text-white">
                            Satu tempat untuk seluruh perjalanan ibadah Anda.
                        </p>
                        <p class="mt-4 text-sm leading-relaxed text-white/60">
                            Akses jamaah, agen, admin, dan super admin dari satu halaman. Sistem akan mengarahkan Anda ke portal sesuai peran akun.
                        </p>

                        <ul class="mt-8 space-y-3 border-t border-white/10 pt-6 text-[13px] text-white/70">
                            <li class="flex items-center gap-3">
                                <span class="h-1 w-1 rounded-full bg-accent"></span>
                                Jamaah: pendaftaran, dokumen, dan pembayaran
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="h-1 w-1 rounded-full bg-accent"></span>
                                Agen: pendaftaran dan pemantauan booking
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="h-1 w-1 rounded-full bg-accent"></span>
                                Admin: pengelolaan operasional perjalanan
                            </li>
                        </ul>
                    </div>

                    <p class="relative text-[11px] font-medium tracking-wide text-white/40">
                        PPIU Kemenag RI No. U.255/2020 &middot; PIHK No. 0721/2021
                    </p>
                </aside>

                {{-- Form --}}
                <div class="w-full max-w-[26rem] justify-self-center lg:justify-self-end"
                     x-data="{ showPassword: false, isSubmitting: false }">

                    <div class="mb-8">
                        <p class="eyebrow">Portal Zein Tour</p>
                        <h1 class="display-2 mt-3">Masuk ke akun Anda</h1>
                        <p class="mt-3 text-sm leading-relaxed text-text-body">
                            Gunakan email atau nomor WhatsApp yang terdaftar. Anda akan masuk ke portal sesuai peran akun.
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-success-border bg-status-success-bg px-3.5 py-3 text-xs text-status-success" role="status">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="font-medium leading-relaxed">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-warning-border bg-status-warning-bg px-3.5 py-3 text-xs text-status-warning" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            <span class="font-medium leading-relaxed">{{ session('warning') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs text-status-danger" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('login') }}"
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
                                   inputmode="email"
                                   class="w-full px-3.5 py-2.5 text-sm @error('email') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                   placeholder="nama@email.com"
                                   aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}">
                            @error('email')
                                <p id="email-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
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
                                       placeholder="Masukkan password Anda"
                                       aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}">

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
                                <p id="password-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <label class="inline-flex cursor-pointer select-none items-center gap-2 text-xs text-text-body">
                            <input type="checkbox" name="remember" id="remember"
                                   class="h-4 w-4 cursor-pointer accent-primary">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit"
                                :class="isSubmitting ? 'pointer-events-none opacity-70' : ''"
                                class="btn btn-primary btn-lg w-full">
                            <svg x-show="isSubmitting" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="isSubmitting ? 'Memproses…' : 'Masuk ke akun'">Masuk ke akun</span>
                            <svg x-show="!isSubmitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </button>
                    </form>

                    <div class="mt-8 border-t border-border pt-6 text-sm text-text-body">
                        Belum punya akun jamaah?
                        <a href="{{ route('register') }}" class="link-arrow mt-2">Daftar sekarang</a>
                    </div>

                    <p class="mt-8 flex items-start gap-2 text-[11px] leading-relaxed text-text-muted">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <span>Data Anda hanya digunakan untuk keperluan layanan perjalanan dan tidak dibagikan ke pihak lain.</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.main>
