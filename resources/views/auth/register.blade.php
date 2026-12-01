<x-layouts.main :title="'Daftar Akun Jamaah — PT. Zein Internasional'">

    <section class="section bg-canvas">
        <div class="container-page">
            <div class="grid items-start gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">

                {{-- Keterangan proses --}}
                <aside class="lg:sticky lg:top-28">
                    <p class="eyebrow">Pendaftaran Akun</p>
                    <h1 class="display-2 mt-3 max-w-md">Mulai dari akun, lanjut ke keberangkatan.</h1>
                    <p class="lede mt-4">
                        Akun jamaah menyimpan data keluarga, dokumen, dan pembayaran Anda dalam satu riwayat yang bisa dibuka kembali kapan pun.
                    </p>

                    <ol class="mt-8 space-y-5 border-t border-border pt-6">
                        <li class="flex gap-4">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-sage text-[11px] font-semibold text-primary">1</span>
                            <div>
                                <p class="text-[13px] font-semibold text-text-main">Buat akun</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-text-muted">Cukup nama sesuai KTP, email, dan nomor WhatsApp aktif.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-sage text-[11px] font-semibold text-primary">2</span>
                            <div>
                                <p class="text-[13px] font-semibold text-text-main">Pilih paket</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-text-muted">Bandingkan jadwal, hotel, dan durasi sebelum mengisi data jamaah.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-sage text-[11px] font-semibold text-primary">3</span>
                            <div>
                                <p class="text-[13px] font-semibold text-text-main">Lengkapi dokumen</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-text-muted">Tim kami memeriksa kelengkapan berkas sebelum keberangkatan.</p>
                            </div>
                        </li>
                    </ol>

                    <div class="mt-8 rounded-xl border border-border bg-paper p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-text-muted">Butuh bantuan?</p>
                        <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20ingin%20bertanya%20soal%20pendaftaran%20akun"
                           target="_blank" rel="noopener noreferrer"
                           class="link-arrow mt-2">
                            Hubungi tim via WhatsApp
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </aside>

                {{-- Form --}}
                <div x-data="{ showPassword: false, showConfirm: false, isSubmitting: false }">

                    @if(session('error'))
                        <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-status-danger-border bg-status-danger-bg px-3.5 py-3 text-xs text-status-danger" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <span class="font-medium leading-relaxed">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('register') }}"
                          @submit="if(isSubmitting) { $event.preventDefault(); return false; } isSubmitting = true;"
                          class="panel p-6 sm:p-8">
                        @csrf

                        <div class="mb-6 flex items-baseline justify-between gap-4 border-b border-border pb-5">
                            <h2 class="font-display text-lg font-semibold tracking-tight text-text-main">Data akun</h2>
                            <span class="text-[11px] text-text-muted">Semua kolom wajib</span>
                        </div>

                        <div class="space-y-5">
                            <div class="field">
                                <label for="name" class="field-label">Nama lengkap sesuai KTP</label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       autocomplete="name"
                                       class="w-full px-3.5 py-2.5 text-sm @error('name') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                       placeholder="Nama lengkap sesuai KTP"
                                       aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}">
                                @error('name')
                                    <p id="name-error" class="field-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="field">
                                    <label for="email" class="field-label">Alamat email</label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           required
                                           autocomplete="email"
                                           class="w-full px-3.5 py-2.5 text-sm @error('email') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                           placeholder="nama@email.com"
                                           aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}">
                                    @error('email')
                                        <p id="email-error" class="field-error">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="phone" class="field-label">Nomor HP / WhatsApp</label>
                                    <input type="tel"
                                           id="phone"
                                           name="phone"
                                           value="{{ old('phone') }}"
                                           required
                                           autocomplete="tel"
                                           class="w-full px-3.5 py-2.5 text-sm @error('phone') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                           placeholder="08xxxxxxxxxx"
                                           aria-describedby="{{ $errors->has('phone') ? 'phone-error' : 'phone-hint' }}">
                                    @error('phone')
                                        <p id="phone-error" class="field-error">{{ $message }}</p>
                                    @else
                                        <p id="phone-hint" class="field-hint">Dipakai untuk informasi pendaftaran dan keberangkatan.</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="field">
                                <label for="password" class="field-label">Password</label>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'"
                                           id="password"
                                           name="password"
                                           required
                                           autocomplete="new-password"
                                           class="w-full px-3.5 py-2.5 pr-11 text-sm @error('password') !border-status-danger !bg-status-danger-bg/40 @enderror"
                                           placeholder="Minimal 8 karakter"
                                           aria-describedby="{{ $errors->has('password') ? 'password-error' : 'password-hint' }}">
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
                                    <p id="password-error" class="field-error">{{ $message }}</p>
                                @else
                                    <p id="password-hint" class="field-hint">Gunakan kombinasi huruf dan angka.</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="password_confirmation" class="field-label">Konfirmasi password</label>
                                <div class="relative">
                                    <input :type="showConfirm ? 'text' : 'password'"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           required
                                           autocomplete="new-password"
                                           class="w-full px-3.5 py-2.5 pr-11 text-sm"
                                           placeholder="Ulangi password di atas">
                                    <button type="button"
                                            @click="showConfirm = !showConfirm"
                                            class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-text-muted transition-colors hover:text-primary"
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
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col gap-3 border-t border-border pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-text-muted">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a>
                            </p>
                            <button type="submit"
                                    :class="isSubmitting ? 'pointer-events-none opacity-70' : ''"
                                    class="btn btn-primary btn-lg w-full sm:w-auto">
                                <svg x-show="isSubmitting" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="isSubmitting ? 'Mendaftarkan…' : 'Buat akun'">Buat akun</span>
                                <svg x-show="!isSubmitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </button>
                        </div>
                    </form>

                    <p class="mt-5 flex items-start gap-2 text-[11px] leading-relaxed text-text-muted">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <span>Dengan mendaftar, Anda menyetujui pemrosesan data untuk kebutuhan layanan perjalanan umrah dan haji.</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.main>
