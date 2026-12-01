<x-layouts.admin :title="'Pengaturan Akun — ' . ($user->isAgen() ? 'Agen' : 'Admin')">

    <div class="max-w-4xl mx-auto w-full space-y-6 sm:space-y-8 pb-12">
        
        {{-- ═══════ 1. HEADER HALAMAN & IDENTITAS ═══════ --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-border">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    @if($user->isAgen())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-status-success-bg text-status-success border border-status-success-border">
                            <svg class="w-3.5 h-3.5 text-status-success" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Akun Mitra Agen Resmi
                        </span>
                    @elseif($user->isSuperAdmin())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-status-warning-bg text-status-warning border border-status-warning-border">
                            <svg class="w-3.5 h-3.5 text-status-warning" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Super Administrator
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-primary-light text-primary border border-border">
                            <svg class="w-3.5 h-3.5 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Administrator
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-success-bg text-status-success border border-status-success-border">
                        <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
                        Status: Aktif
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">
                    Pengaturan Akun
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-1">
                    Kelola profil, nomor WhatsApp, kredensial login email, dan kata sandi akun Anda secara mandiri.
                </p>
            </div>
            
            <div class="shrink-0">
                <a href="{{ $user->isAgen() ? route('agen.bookings.index') : route('admin.dashboard') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-ink bg-white border border-border hover:border-primary hover:bg-sage/50 transition-all shadow-2xs">
                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    <span>Kembali ke {{ $user->isAgen() ? 'Booking Saya' : 'Dashboard' }}</span>
                </a>
            </div>
        </div>

        {{-- ═══════ 2. KARTU PROFIL & FOTO ═══════ --}}
        <div class="bg-white rounded-3xl border border-border p-6 sm:p-8 shadow-xs relative overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-6 border-b border-border">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 text-center sm:text-left">
                    
                    {{-- Avatar Foto Profil --}}
                    <div class="relative group shrink-0">
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl overflow-hidden bg-primary text-white flex items-center justify-center text-3xl font-bold shadow-lg shadow-[#1B3B2B]/20 ring-4 ring-sage border border-border-strong">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" 
                                     alt="Foto Profil {{ $user->name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <span>{{ $user->initials }}</span>
                            @endif
                        </div>

                        {{-- Tombol Ganti Foto Overlay --}}
                        <label for="avatar_input" 
                               class="absolute -bottom-2 -right-2 p-2 rounded-2xl bg-primary text-white hover:bg-ink transition-transform active:scale-95 shadow-md border-2 border-white cursor-pointer"
                               title="Pilih & Unggah Foto Baru">
                            <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                            </svg>
                        </label>
                    </div>

                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-ink tracking-tight">
                            {{ $user->name }}
                        </h2>
                        <p class="text-xs sm:text-sm text-text-body mt-1 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <span class="font-medium text-primary">{{ $user->email }}</span>
                            <span class="text-border-strong">&bull;</span>
                            <span>{{ $user->phone_formatted }}</span>
                        </p>
                        <p class="text-[11px] text-text-body/70 mt-1">
                            Format foto yang didukung: JPG, PNG, WEBP (maks. 10 MB)
                        </p>
                    </div>
                </div>

                {{-- Aksi Upload / Hapus Foto --}}
                <div class="flex flex-row sm:flex-col items-center sm:items-end justify-center gap-2">
                    <form id="photo-upload-form" action="{{ route($routePrefix . 'update-photo') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" 
                               id="avatar_input" 
                               name="avatar" 
                               accept="image/jpeg,image/png,image/webp,image/jpg" 
                               class="hidden"
                               onchange="document.getElementById('photo-upload-form').submit();">
                    </form>

                    <label for="avatar_input" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-border transition-colors border border-border-strong cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        <span>{{ $user->avatar ? 'Ganti Foto' : 'Unggah Foto Profil' }}</span>
                    </label>

                    @if($user->avatar)
                        <form action="{{ route($routePrefix . 'delete-photo') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-status-danger hover:text-status-danger hover:bg-status-danger-bg transition-colors border border-transparent hover:border-status-danger-border cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                                <span>Hapus Foto</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @error('avatar')
                <div class="mt-4 p-3 rounded-xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger">
                    {{ $message }}
                </div>
            @enderror

            {{-- Formulir Data Diri (Nama & WhatsApp) --}}
            <div class="pt-6">
                <div class="mb-4">
                    <h3 class="text-base sm:text-lg font-bold text-ink">
                        Informasi Profil & Kontak
                    </h3>
                    <p class="text-xs text-text-body mt-0.5">
                        Pastikan nama dan nomor WhatsApp Anda akurat agar dapat dihubungi oleh tim pusat dan jamaah.
                    </p>
                </div>

                <form action="{{ route($routePrefix . 'update-profile') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        
                        {{-- Nama Lengkap --}}
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-status-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required
                                   placeholder="Contoh: Muhammad Arif Hasbi"
                                   class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('name') border-status-danger bg-status-danger-bg/50 @enderror">
                            @error('name')
                                <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor WhatsApp --}}
                        <div class="sm:col-span-2">
                            <label for="phone" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                                Nomor WhatsApp / HP Aktif <span class="text-status-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   required
                                   placeholder="Contoh: 081234567890 atau 6281234567890"
                                   class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('phone') border-status-danger bg-status-danger-bg/50 @enderror">
                            <p class="text-[11px] text-text-body/80 mt-1">
                                Digunakan untuk menerima pemberitahuan sistem dan notifikasi keamanan akun.
                            </p>
                            @error('phone')
                                <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Info Hak Akses Terkunci (Read-Only) --}}
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-canvas border border-border space-y-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-ink">
                                <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                                <span>Kewenangan & Status Keanggotaan Terpusat</span>
                            </div>
                            <p class="text-xs text-text-body leading-relaxed">
                                Role akun Anda saat ini adalah <strong>{{ strtoupper($user->role) }}</strong> dengan status <strong>Aktif</strong>. Perubahan hak akses, peran sistem, dan status aktif akun merupakan kewenangan penuh Super Administrator.
                            </p>
                        </div>

                    </div>

                    <div class="pt-4 border-t border-border flex justify-end">
                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-ink active:scale-98 transition-all shadow-md shadow-[#1B3B2B]/20 cursor-pointer">
                            <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ═══════ 3. FORMULIR UBAH EMAIL (KEAMANAN KHUSUS) ═══════ --}}
        <div class="bg-white rounded-3xl border border-border p-6 sm:p-8 shadow-xs">
            <div class="border-b border-border pb-4 mb-6">
                <div class="flex items-center gap-2 text-xs font-bold text-status-success uppercase tracking-wider mb-1">
                    <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    <span>Kredensial Akun</span>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-ink">
                    Ubah Alamat Email
                </h2>
                <p class="text-xs text-text-body mt-0.5">
                    Alamat email digunakan sebagai identitas login utama. Diperlukan konfirmasi kata sandi saat ini sebelum email dapat diperbarui.
                </p>
            </div>

            <form action="{{ route($routePrefix . 'update-email') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    
                    {{-- Email Saat Ini (Read-Only) --}}
                    <div>
                        <label class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Alamat Email Saat Ini
                        </label>
                        <div class="relative">
                            <input type="email" 
                                   value="{{ $user->email }}" 
                                   disabled 
                                   class="w-full px-4 py-3 rounded-xl bg-sage/60 border border-border-strong text-sm text-text-body font-medium cursor-not-allowed">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-primary text-white">
                                Terverifikasi
                            </span>
                        </div>
                    </div>

                    {{-- Alamat Email Baru --}}
                    <div>
                        <label for="new_email" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Alamat Email Baru <span class="text-status-danger">*</span>
                        </label>
                        <input type="email" 
                               id="new_email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required
                               placeholder="Contoh: nama.baru@zein-travel.com"
                               class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('email') border-status-danger bg-status-danger-bg/50 @enderror">
                        @error('email')
                            <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Kata Sandi Saat Ini --}}
                    <div class="sm:col-span-2">
                        <label for="current_password_for_email" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini (Konfirmasi Keamanan) <span class="text-status-danger">*</span>
                        </label>
                        <input type="password" 
                               id="current_password_for_email" 
                               name="current_password" 
                               required
                               placeholder="Masukkan kata sandi saat ini untuk menyetujui perubahan email"
                               class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('current_password') border-status-danger bg-status-danger-bg/50 @enderror">
                        <p class="text-[11px] text-text-body/80 mt-1">
                            Langkah ini wajib untuk memastikan bahwa perubahan email dilakukan secara sah oleh pemilik akun.
                        </p>
                        @error('current_password')
                            <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="p-3.5 rounded-2xl bg-status-warning-bg/80 border border-status-warning-border text-xs text-status-warning flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-status-warning shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/>
                    </svg>
                    <div class="leading-relaxed font-medium">
                        <strong>Perhatian:</strong> Setelah alamat email diperbarui, Anda harus menggunakan email baru tersebut saat login berikutnya. Sesi aktif di perangkat lain akan dinonaktifkan otomatis.
                    </div>
                </div>

                <div class="pt-4 border-t border-border flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-ink active:scale-98 transition-all shadow-md shadow-[#1B3B2B]/20 cursor-pointer">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                        </svg>
                        <span>Perbarui Alamat Email</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ═══════ 4. FORMULIR UBAH KATA SANDI (KEAMANAN KHUSUS) ═══════ --}}
        <div class="bg-white rounded-3xl border border-border p-6 sm:p-8 shadow-xs">
            <div class="border-b border-border pb-4 mb-6">
                <div class="flex items-center gap-2 text-xs font-bold text-status-success uppercase tracking-wider mb-1">
                    <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                    <span>Keamanan Akun</span>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-ink">
                    Ubah Kata Sandi
                </h2>
                <p class="text-xs text-text-body mt-0.5">
                    Gunakan kombinasi kata sandi yang kuat dan ubah secara berkala untuk menjaga keamanan akses sistem.
                </p>
            </div>

            <form action="{{ route($routePrefix . 'update-password') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    
                    {{-- Kata Sandi Saat Ini --}}
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini <span class="text-status-danger">*</span>
                        </label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               required
                               placeholder="••••••••"
                               class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('current_password') border-status-danger bg-status-danger-bg/50 @enderror">
                        @error('current_password')
                            <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kata Sandi Baru --}}
                    <div>
                        <label for="password" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Kata Sandi Baru <span class="text-status-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('password') border-status-danger bg-status-danger-bg/50 @enderror">
                        @error('password')
                            <p class="text-xs text-status-danger mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Kata Sandi Baru --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-ink uppercase tracking-wider mb-1.5">
                            Konfirmasi Kata Sandi Baru <span class="text-status-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required
                               placeholder="Ulangi kata sandi baru"
                               class="w-full px-4 py-3 rounded-xl bg-paper border border-border-strong text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                </div>

                <div class="p-3.5 rounded-2xl bg-canvas border border-border text-xs text-text-body flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-primary shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <div class="leading-relaxed">
                        Sistem mewajibkan kata sandi baru minimal 8 karakter. Setelah kata sandi berhasil diperbarui, seluruh sesi login di perangkat lain akan dinonaktifkan otomatis untuk memastikan keamanan akun.
                    </div>
                </div>

                <div class="pt-4 border-t border-border flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-ink active:scale-98 transition-all shadow-md shadow-[#1B3B2B]/20 cursor-pointer">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-layouts.admin>
