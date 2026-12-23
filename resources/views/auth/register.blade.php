<x-layouts.main :title="'Daftar Akun Jamaah — PT. Zein Internasional'">

    <section class="register-page section bg-canvas lg:bg-white pt-3 pb-12 sm:pt-5 lg:pt-[6.5rem] lg:pb-[6.5rem]">
        <div class="container-page">

            {{-- Hero ringkas khusus mobile: memberi konteks brand tanpa menambah fitur --}}
            <div class="register-hero relative mx-auto max-w-[26rem] overflow-hidden rounded-[1.75rem] bg-dark text-white shadow-[0_30px_60px_-40px_rgba(8,36,26,0.55)] lg:hidden">
                <img src="{{ asset('images/hero-640.webp') }}"
                     alt=""
                     class="register-hero-media absolute inset-0 h-full w-full object-cover object-center opacity-50"
                     width="640" height="800" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/80 to-dark/20"></div>
                <div class="relative flex min-h-[19rem] flex-col justify-between p-6 pb-14">
                    <div class="flex items-center justify-between gap-4">
                        <img src="{{ asset('images/logo-zein-white.webp') }}"
                             alt="Zein Tour"
                             class="h-7 w-auto object-contain"
                             width="120" height="32">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-accent">
                            <span class="h-1 w-1 rounded-full bg-accent"></span>
                            Pendaftaran Akun
                        </span>
                    </div>

                    <div class="register-hero-copy mt-12">
                        <p class="max-w-[15ch] font-display text-[1.9rem] font-semibold leading-[1.05] tracking-[-0.035em] text-white">
                            Mulai dari akun, lanjut ke <span class="text-accent">keberangkatan</span>.
                        </p>
                        <p class="mt-3 max-w-[30ch] text-[13px] leading-relaxed text-white/70">
                            Satu akun untuk seluruh perjalanan ibadah Anda.
                        </p>
                    </div>
                </div>
            </div>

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
                            Mulai dari akun, lanjut ke keberangkatan.
                        </p>
                        <p class="mt-4 text-sm leading-relaxed text-white/60">
                            Satu akun menyimpan data keluarga, dokumen, dan pembayaran Anda dalam satu riwayat yang bisa dibuka kembali kapan pun.
                        </p>
                    </div>

                    <p class="relative text-[11px] font-medium tracking-wide text-white/40">
                        PPIU Kemenag RI No. U.255/2020 &middot; PIHK No. 0721/2021
                    </p>
                </aside>

                {{-- Form --}}
                <div class="register-card relative z-10 mx-auto -mt-9 w-full max-w-[26rem] rounded-[1.5rem] border border-border bg-white p-5 shadow-[0_24px_50px_-30px_rgba(8,36,26,0.35)] sm:p-6 lg:mt-0 lg:justify-self-end lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none"
                     x-data="{
                        showPassword: false,
                        showConfirm: false,
                        isSubmitting: false,
                        pw: '',
                        confirm: '',
                        pwScore() {
                            let p = this.pw, s = 0;
                            if (p.length >= 8) s++;
                            if (p.length >= 12) s++;
                            if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++;
                            if (/[0-9]/.test(p)) s++;
                            if (/[^A-Za-z0-9]/.test(p)) s++;
                            return Math.min(s, 4);
                        },
                        pwLabel() {
                            return ['', 'Lemah', 'Cukup kuat', 'Kuat', 'Sangat kuat'][this.pwScore()];
                        },
                        pwBar(bar) {
                            const s = this.pwScore();
                            if (bar > s) return 'bg-border';
                            return s === 1 ? 'bg-status-danger' : s === 2 ? 'bg-status-warning' : s === 3 ? 'bg-gold' : 'bg-primary';
                        }
                     }">

                    <div class="mb-7 lg:mb-8">
                        <p class="eyebrow hidden lg:block">Portal Zein Tour</p>
                        <h1 class="display-2">Buat akun jamaah</h1>
                        <p class="mt-3 text-[13px] leading-relaxed text-text-body lg:text-sm">
                            Isi data berikut untuk mulai mendaftar. Anda bisa memilih paket setelah akun aktif.
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs text-status-danger" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                        </div>
                    @endif

                    <a href="{{ route('auth.google') }}"
                       class="btn btn-outline btn-lg min-h-12 w-full rounded-xl lg:min-h-0 lg:rounded-lg">
                        <svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span>Lanjutkan dengan Google</span>
                    </a>

                    <div class="my-5 flex items-center gap-3" aria-hidden="true">
                        <span class="h-px flex-1 bg-border"></span>
                        <span class="text-[11px] font-medium uppercase tracking-[0.12em] text-text-muted">atau</span>
                        <span class="h-px flex-1 bg-border"></span>
                    </div>

                    <form method="POST"
                          action="{{ route('register') }}"
                          @submit="if(isSubmitting) { $event.preventDefault(); return false; } isSubmitting = true;"
                          class="space-y-5">

                        @csrf

                        <div class="field">
                            <label for="name" class="field-label">Nama lengkap sesuai KTP</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       autocomplete="name"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-3.5 text-sm lg:min-h-0 lg:pl-3.5 @error('name') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                       placeholder="Nama lengkap sesuai KTP"
                                       aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}">
                            </div>
                            @error('name')
                                <p id="name-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="email" class="field-label">Alamat email</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required
                                       autocomplete="email"
                                       inputmode="email"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-3.5 text-sm lg:min-h-0 lg:pl-3.5 @error('email') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                       placeholder="nama@email.com"
                                       aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}">
                            </div>
                            @error('email')
                                <p id="email-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="phone" class="field-label">Nomor HP / WhatsApp</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
                                </svg>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       required
                                       autocomplete="tel"
                                       inputmode="tel"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-3.5 text-sm lg:min-h-0 lg:pl-3.5 @error('phone') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                       placeholder="08xxxxxxxxxx"
                                       aria-describedby="{{ $errors->has('phone') ? 'phone-error' : 'phone-hint' }}">
                            </div>
                            @error('phone')
                                <p id="phone-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @else
                                <p id="phone-hint" class="field-hint">Dipakai untuk informasi pendaftaran dan keberangkatan.</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="password" class="field-label">Password</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <input :type="showPassword ? 'text' : 'password'"
                                       id="password"
                                       name="password"
                                       x-model="pw"
                                       required
                                       autocomplete="new-password"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-11 text-sm lg:min-h-0 lg:pl-3.5 @error('password') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                       placeholder="Minimal 8 karakter"
                                       aria-describedby="{{ $errors->has('password') ? 'password-error' : 'password-hint' }}">
                                <button type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-2 text-text-muted transition-colors hover:text-primary lg:p-1.5"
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

                            {{-- Indikator kekuatan password: langsung memberi umpan balik --}}
                            <div x-show="pw.length > 0" x-cloak class="mt-0.5" role="status" aria-live="polite">
                                <div class="flex gap-1.5" aria-hidden="true">
                                    <span class="h-1 flex-1 rounded-full transition-colors duration-300" :class="pwBar(1)"></span>
                                    <span class="h-1 flex-1 rounded-full transition-colors duration-300" :class="pwBar(2)"></span>
                                    <span class="h-1 flex-1 rounded-full transition-colors duration-300" :class="pwBar(3)"></span>
                                    <span class="h-1 flex-1 rounded-full transition-colors duration-300" :class="pwBar(4)"></span>
                                </div>
                                <p class="mt-1.5 flex items-center justify-between gap-3 text-[11px]">
                                    <span class="text-text-muted">
                                        Kekuatan: <span class="font-semibold" :class="pwScore() >= 3 ? 'text-status-success' : 'text-text-main'" x-text="pwLabel()"></span>
                                    </span>
                                    <span class="text-text-muted" x-text="pw.length + ' karakter'"></span>
                                </p>
                            </div>

                            @error('password')
                                <p id="password-error" class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @else
                                <p id="password-hint" class="field-hint" x-show="pw.length === 0">Gunakan minimal 8 karakter, campur huruf dan angka.</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="password_confirmation" class="field-label">Konfirmasi password</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <input :type="showConfirm ? 'text' : 'password'"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       x-model="confirm"
                                       required
                                       autocomplete="new-password"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-11 text-sm lg:min-h-0 lg:pl-3.5"
                                       placeholder="Ulangi password di atas">
                                <button type="button"
                                        @click="showConfirm = !showConfirm"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-2 text-text-muted transition-colors hover:text-primary lg:p-1.5"
                                        :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'"
                                        tabindex="-1">
                                    <svg x-show="!showConfirm" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <svg x-show="showConfirm" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" style="display:none" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                    </svg>
                                </button>
                            </div>
                            <p x-show="confirm.length > 0" x-cloak class="flex items-center gap-1.5 text-[11px] font-medium" role="status" aria-live="polite" :class="confirm === pw ? 'text-status-success' : 'text-status-danger'">
                                <svg x-show="confirm === pw" class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <svg x-show="confirm !== pw" class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                <span x-text="confirm === pw ? 'Password cocok' : 'Password belum cocok'"></span>
                            </p>
                        </div>

                        <div class="field">
                            <label for="referral_code" class="field-label">Kode referral agen <span class="font-normal text-text-muted">(opsional)</span></label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                                </svg>
                                <input type="text"
                                       id="referral_code"
                                       name="referral_code"
                                       value="{{ old('referral_code', $referralCode ?? '') }}"
                                       autocomplete="off"
                                       class="min-h-12 w-full rounded-lg border border-border-strong bg-white py-2.5 pl-11 pr-3.5 font-mono text-sm uppercase tracking-wider lg:min-h-0 lg:pl-3.5"
                                       placeholder="Contoh: ZEIN000001">
                            </div>
                            @error('referral_code')
                                <p class="field-error flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @else
                                <p class="field-hint">Isi jika Anda menerima kode referral dari agen, atau biarkan kosong.</p>
                            @enderror
                        </div>

                        <button type="submit"
                                :class="isSubmitting ? 'pointer-events-none opacity-70' : ''"
                                class="btn btn-primary btn-lg min-h-12 w-full rounded-xl shadow-[0_14px_28px_-16px_rgba(20,82,60,0.65)] lg:min-h-0 lg:rounded-lg lg:shadow-none">
                            <svg x-show="isSubmitting" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="isSubmitting ? 'Mendaftarkan…' : 'Buat akun'">Buat akun</span>
                            <svg x-show="!isSubmitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </button>
                    </form>

                    <div class="mt-7 border-t border-border pt-6 text-sm text-text-body lg:mt-8">
                        <p class="text-center text-xs font-medium text-text-body lg:inline lg:text-left lg:text-sm">Sudah punya akun?</p>
                        <a href="{{ route('login') }}"
                           class="group mt-2.5 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border border-primary/15 bg-primary-light px-4 text-sm font-semibold leading-none text-primary transition-colors duration-200 hover:border-primary/30 hover:bg-sage-dark hover:text-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 focus-visible:ring-offset-2 lg:mt-0 lg:ml-1 lg:min-h-0 lg:w-auto lg:justify-start lg:gap-1.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:px-0 lg:py-0 lg:text-[13px] lg:leading-normal lg:hover:bg-transparent">
                            Masuk di sini
                            <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>

                    <p class="mt-7 flex items-start gap-2 text-[11px] leading-relaxed text-text-muted lg:mt-8">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <span>Dengan mendaftar, Anda menyetujui pemrosesan data untuk kebutuhan layanan perjalanan umrah dan haji.</span>
                    </p>

                    <p class="mt-4 text-center text-[10px] font-medium tracking-wide text-text-muted lg:hidden">
                        PPIU Kemenag RI No. U.255/2020 &middot; PIHK No. 0721/2021
                    </p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.main>
