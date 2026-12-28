@php
    $mode = $registrationMode ?? 'jamaah';
    $isJamaah = $mode === 'jamaah';
    $isAdmin = $mode === 'admin';
    $isAgen = $mode === 'agen';
    $isManual = $isAdmin || $isAgen;
    $backRoute = $backRoute ?? ($isAgen ? route('agen.bookings.index') : ($isAdmin ? route('admin.registrations.index') : route('jamaah.dashboard')));
    $backLabel = $backLabel ?? ($isAgen ? 'Booking Saya' : ($isAdmin ? 'Pendaftaran' : 'Beranda'));
    $storeRoute = $storeRoute ?? ($isAgen ? route('agen.manual-registration.store') : ($isAdmin ? route('admin.manual-registration.store') : route('jamaah.registration.store')));
    $detailRouteName = $detailRouteName ?? ($isAgen ? 'agen.manual-registration.package-detail' : ($isAdmin ? 'admin.manual-registration.package-detail' : 'jamaah.registration.package-detail'));
    $initialPackageId = old('package_id', $selectedPackage->id ?? null);
    $initialVariantId = old('package_variant_id', $selectedVariantId ?? null);
    $initialRoomType = old('room_type', $selectedRoomType ?? 'quad');
    $pjDefaultName = $isJamaah ? auth()->user()->name : 'Jamaah';
@endphp

    <section class="py-8 sm:py-12 bg-white min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Mobile Header: Marketplace Style (< Kembali  Pendaftaran Paket) --}}
            <div class="lg:hidden sticky top-[68px] z-30 flex items-center justify-between gap-3 pb-2 -mt-2 pointer-events-none">
                <a href="{{ $backRoute }}" 
                   class="pointer-events-auto inline-flex items-center gap-1.5 text-xs font-bold text-primary bg-white/95 backdrop-blur-md px-3.5 py-2 rounded-full border border-border shadow-md active:scale-95 transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    <span>Kembali</span>
                </a>
                <h1 class="whitespace-nowrap text-sm font-bold text-ink tracking-tight bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full border border-border/60 shadow-2xs">Pendaftaran Paket</h1>
                <div class="w-16"></div>
            </div>

            {{-- Desktop Header: Breadcrumb & Title --}}
            <div class="hidden lg:block">
                <nav class="flex items-center gap-2 text-xs text-text-body mb-3">
                    <a href="{{ $backRoute }}" class="hover:text-primary transition-colors">{{ $backLabel }}</a>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    @if($selectedPackage)
                        <span class="text-text-body">{{ $selectedPackage->name }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    @endif
                    <span class="text-ink font-medium">Form Pendaftaran Paket</span>
                </nav>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">Formulir Pendaftaran Umrah & Haji</h1>
                    @if($isManual)
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-primary/10 text-primary">
                            {{ $isAgen ? 'Agen' : (auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin') }}
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-text-body mt-1">Lengkapi data jamaah dan unggah berkas dokumen persyaratan.</p>
            </div>

            {{-- Alert Error Validation --}}
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger space-y-1 shadow-sm">
                    <div class="font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <span>Terdapat kesalahan pada formulir pendaftaran:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-[11px] pl-6 text-status-danger">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Main Form with Alpine.js --}}
            <form id="registrationFormElement"
                  method="POST" 
                  action="{{ $storeRoute }}" 
                  enctype="multipart/form-data"
                  x-data="registrationForm({{ Js::from($packagesData) }}, {{ $initialPackageId ? (int)$initialPackageId : 'null' }}, {{ $initialVariantId ? (int)$initialVariantId : 'null' }}, '{{ $initialRoomType }}', '{{ addslashes($pjDefaultName) }}', {{ Js::from($mode) }}, {{ Js::from(old('penanggung_jawab.email', '')) }}, {{ Js::from(old('penanggung_jawab.phone', '')) }})"
                  @submit="if (currentStep < 4) { $event.preventDefault(); nextStep(); }"
                  class="space-y-6 sm:space-y-8 pb-44 sm:pb-0">
                @csrf

                <input type="hidden" name="package_id" :value="selectedPackageId">
                <input type="hidden" name="agreement" :value="agreement ? '1' : ''">

                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                     A. PAKET YANG DIPILIH (Marketplace Card Experience)
                     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                <div x-show="currentStep === 1" class="space-y-4" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                    <div class="flex items-start gap-2.5 pb-3 border-b border-border">
                        <div class="w-7 h-7 rounded-xl bg-white text-primary flex items-center justify-center font-bold text-xs shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-ink">1. Pilih Paket Ibadah</h2>
                            <p class="text-[11px] text-text-body mt-0.5">Pilih salah satu paket di bawah ini, lalu klik Lanjut untuk mengatur kamar.</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-1">
                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider">
                                Paket Tersedia <span class="text-status-danger">*</span>
                            </label>
                            <span class="text-[10px] text-text-muted">Klik kartu untuk memilih paket</span>
                        </div>
                        <x-package-catalog-picker
                            :packages="$packages"
                            selected-expr="selectedPackageId"
                            on-select="selectedPackageId = __ID__; onPackageChange()"
                            :detail-route-name="$detailRouteName" />
                    </div>
                </div>

                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                     B. DATA PEMESAN / PENANGGUNG JAWAB (Auto-filled from auth profile)
                     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                <div x-show="currentStep === 4" class="bg-white rounded-2xl sm:rounded-2xl border border-border p-4 sm:p-7 shadow-xs space-y-4" style="animation: fadeSlideUp 0.4s ease 0.08s both">
                    @if($isJamaah)
                        <div class="flex flex-col gap-2.5 pb-3 border-b border-border sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-2.5">
                                <div class="w-7 h-7 shrink-0 rounded-xl bg-white text-primary flex items-center justify-center font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-base font-bold text-ink">Data Jamaah Pemesan (Penanggung Jawab)</h2>
                                    <p class="text-[11px] text-text-body">Data akun Anda otomatis terisi sebagai kontak penanggung jawab pemesanan.</p>
                                </div>
                            </div>
                            <span class="w-fit text-[10px] font-bold text-status-success bg-status-success-bg px-2.5 py-1 rounded-full border border-status-success-border shrink-0">
                                Akun Terverifikasi
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="bg-white rounded-xl p-3 border border-border">
                                <span class="text-[10px] font-semibold text-text-body block mb-0.5">Nama Lengkap</span>
                                <span class="font-bold text-ink block break-words">{{ auth()->user()->name }}</span>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-border">
                                <span class="text-[10px] font-semibold text-text-body block mb-0.5">Alamat Email</span>
                                <span class="font-bold text-ink block break-all">{{ auth()->user()->email }}</span>
                            </div>
                            <div class="bg-white rounded-xl p-3 border border-border">
                                <span class="text-[10px] font-semibold text-text-body block mb-0.5">Nomor Telepon / WhatsApp</span>
                                <span class="font-bold text-ink block break-words">{{ auth()->user()->phone_formatted ?? auth()->user()->phone }}</span>
                            </div>
                        </div>

                    @else
                        <div class="flex flex-col gap-2.5 pb-3 border-b border-border sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-2.5">
                                <div class="w-7 h-7 shrink-0 rounded-xl bg-white text-primary flex items-center justify-center font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-base font-bold text-ink">Kontak Jamaah &amp; Sumber Pendaftaran</h2>
                                    <p class="text-[11px] text-text-body">
                                        @if($isAgen)
                                            Isi minimal salah satu kontak (email atau no. WhatsApp). Jika cocok dengan akun Jamaah, pendaftaran tertaut otomatis.
                                        @else
                                            Opsional. Jika email &amp; no. WhatsApp cocok dengan akun Jamaah, pendaftaran tertaut otomatis.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <span class="w-fit text-[10px] font-bold text-primary bg-primary/10 px-2.5 py-1 rounded-full shrink-0">
                                {{ $isAgen ? 'Pendaftaran Agen' : 'Pendaftaran Manual' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 {{ $isAdmin ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-3.5 text-xs">
                            @if($isAdmin)
                                <div>
                                    <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                        Sumber Pendaftaran <span class="text-status-danger">*</span>
                                    </label>
                                    <select name="registration_source" required
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                        <option value="walk_in" @selected(old('registration_source', 'walk_in') === 'walk_in')>Datang ke kantor</option>
                                        <option value="whatsapp" @selected(old('registration_source') === 'whatsapp')>WhatsApp</option>
                                        <option value="telepon" @selected(old('registration_source') === 'telepon')>Telepon</option>
                                    </select>
                                    @error('registration_source')<p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>@enderror
                                </div>
                            @endif

                            <div>
                                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                    Email Akun Jamaah @if($isAgen)<span class="text-status-danger">*</span>@else<span class="text-text-muted normal-case font-normal">(Opsional)</span>@endif
                                </label>
                                <input type="email"
                                       name="penanggung_jawab[email]"
                                       x-model="pjEmail"
                                       :required="registrationMode === 'agen' && !pjPhone"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                       placeholder="jamaah@contoh.com">
                                @error('penanggung_jawab.email')<p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                    No. WhatsApp Akun Jamaah @if($isAgen)<span class="text-status-danger">*</span>@else<span class="text-text-muted normal-case font-normal">(Opsional)</span>@endif
                                </label>
                                <input type="text"
                                       name="penanggung_jawab[phone]"
                                       x-model="pjPhone"
                                       :required="registrationMode === 'agen' && !pjEmail"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                       placeholder="0812xxxxxxxx">
                                @error('penanggung_jawab.phone')<p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    @endif

                    {{-- Kode referral agen tersedia untuk semua role (jamaah, agen, admin) --}}
                    <div class="pt-4 border-t border-border">
                        <label for="referral_code" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                            Kode Referral Agen
                            @if($isAgen)
                                <span class="text-text-muted normal-case font-normal">(Kode Anda)</span>
                            @else
                                <span class="text-text-muted normal-case font-normal">(Opsional)</span>
                            @endif
                        </label>
                        @if($isAgen)
                            <input type="text"
                                   id="referral_code"
                                   name="referral_code"
                                   value="{{ auth()->user()->agent_code }}"
                                   maxlength="50"
                                   readonly
                                   autocomplete="off"
                                   class="w-full sm:max-w-xs px-3.5 py-2.5 rounded-xl border border-border bg-canvas text-xs sm:text-sm font-mono uppercase text-text-body cursor-not-allowed focus:outline-none"
                                   placeholder="Contoh: AGN-001">
                            <p class="mt-1 text-[11px] text-text-body">Kode referral Anda sebagai agen. Pendaftaran ini otomatis tercatat atas nama Anda.</p>
                        @else
                            <input type="text"
                                   id="referral_code"
                                   name="referral_code"
                                   value="{{ old('referral_code', $referralCode ?? '') }}"
                                   maxlength="50"
                                   autocomplete="off"
                                   class="w-full sm:max-w-xs px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm font-mono uppercase text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                   placeholder="Contoh: AGN-001">
                            @error('referral_code')
                                <p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-[11px] text-text-body">
                                    @if($isAdmin)
                                        Isi kode agen jika pendaftaran ini berasal dari agen, atau biarkan kosong.
                                    @else
                                        Isi jika Anda dibantu atau menerima kode referral dari agen, atau biarkan kosong.
                                    @endif
                                </p>
                            @enderror
                        @endif
                    </div>
                </div>

                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                     C. DETAIL PENDAFTARAN (Sub-Paket & Tipe Kamar)
                     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                <div x-show="currentStep === 2" class="bg-white rounded-2xl sm:rounded-2xl border border-border p-5 sm:p-7 shadow-xs space-y-6" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-border">
                        <div class="w-7 h-7 rounded-xl bg-white text-primary flex items-center justify-center font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-ink">2. Pilih Varian & Tipe Kamar</h2>
                            <p class="text-[11px] text-text-body">Pilih sub-paket dan tipe kamar hotel sesuai kebutuhan Anda</p>
                        </div>
                    </div>

                    {{-- Ringkasan Paket yang Dipilih --}}
                    <template x-if="getSelectedPackage()">
                        <div class="flex flex-col sm:flex-row gap-4 sm:items-center rounded-2xl border border-border p-4 bg-white">
                            <template x-if="getSelectedPackage()?.thumbnail">
                                <img :src="getSelectedPackage().thumbnail" :alt="getSelectedPackage().name" class="w-full sm:w-28 h-24 object-cover rounded-xl border border-border-strong shrink-0">
                            </template>
                            <div class="flex-1 min-w-0 space-y-1">
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary uppercase tracking-wider"
                                      x-text="getSelectedPackage()?.type ? getSelectedPackage().type.toUpperCase() : 'UMRAH'"></span>
                                <h3 class="text-sm sm:text-base font-bold text-ink tracking-tight leading-snug" x-text="getSelectedPackage()?.name"></h3>
                                <template x-if="getSelectedPackage()?.description">
                                    <p class="text-[11px] leading-relaxed text-text-body line-clamp-2" x-text="getSelectedPackage().description"></p>
                                </template>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-text-body">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-primary" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span x-text="getSelectedPackage()?.duration ? getSelectedPackage().duration + ' Hari' : '-'"></span>
                                    </span>
                                    <span class="text-text-muted">â€¢</span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-primary" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                        <span x-text="getSelectedPackage()?.departure_date_formatted || getSelectedPackage()?.departure_date || 'Segera Diumumkan'"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="text-left sm:text-right pt-2 sm:pt-0 border-t sm:border-t-0 border-border shrink-0">
                                <span class="text-[10px] uppercase font-bold text-text-body block">Mulai dari</span>
                                <template x-if="getPackageNormalPrice(getSelectedPackage())">
                                    <span class="block text-[11px] font-medium text-text-muted line-through" x-text="getPackageNormalPrice(getSelectedPackage())"></span>
                                </template>
                                <span class="font-sans font-extrabold text-base sm:text-lg text-primary block" x-text="getPackageStartingPrice(getSelectedPackage())"></span>
                                <span class="text-[10px] text-text-body">Per Jamaah</span>
                            </div>
                        </div>
                    </template>

                    {{-- 1B. Pilih Sub-Paket Varian (Jika ada) --}}
                    <div x-show="currentVariants.length > 0" class="pt-4 border-t border-border space-y-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                Pilih Sub-Paket (Varian) <span class="text-status-danger">*</span>
                            </label>
                            <p class="text-[11px] text-text-body mb-2.5">Setiap varian memiliki maskapai, hotel, dan fasilitas tersendiri.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <template x-for="v in currentVariants" :key="v.id">
                                <label class="relative flex flex-col p-4 rounded-xl border transition-all cursor-pointer select-none"
                                       :class="selectedVariantId == v.id ? 'border-primary bg-white ring-2 ring-primary/20' : 'border-border bg-white hover:border-border-strong'">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold text-sm text-ink" x-text="v.name"></span>
                                        <input type="radio" name="package_variant_id" :value="v.id" x-model="selectedVariantId" @change="onVariantChange()" class="text-primary focus:ring-primary">
                                    </div>
                                    <div class="text-[11px] text-text-body mb-0.5">Mulai dari</div>
                                    <template x-if="getVariantNormalPrice(v)">
                                        <div class="text-[10px] font-medium text-text-muted line-through" x-text="getVariantNormalPrice(v)"></div>
                                    </template>
                                    <div class="font-bold text-sm text-primary" x-text="v.lowest_price_formatted || '-'"></div>
                                    <div class="mt-2 space-y-1 border-t border-border/60 pt-2 text-[10px] text-text-body">
                                        <div class="flex items-center justify-between gap-2">
                                            <span>Durasi</span>
                                            <span class="text-right font-medium text-ink" x-text="(getSelectedPackage()?.duration || '-') + ' Hari'"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span>Maskapai</span>
                                            <span class="truncate text-right font-medium text-ink" x-text="v.airlines_display || '-'"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span>Hotel</span>
                                            <span class="truncate text-right font-medium text-ink" x-text="v.hotel_makkah_name || '-'"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span>Kursi tersisa</span>
                                            <span class="text-right font-medium text-ink" x-text="(v.remaining_quota !== undefined ? v.remaining_quota : v.quota) + ' Kursi'"></span>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>

                    {{-- 1C. Pilih Tipe Kamar --}}
                    <div x-show="currentVariants.length > 0" class="pt-4 border-t border-border space-y-4">
                        <template x-if="currentPrices.length > 0">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                        Pilih Tipe Kamar <span class="text-status-danger">*</span>
                                    </label>
                                    <p class="text-[11px] text-text-body mb-2.5">Harga dihitung otomatis per jamaah sesuai pilihan kamar.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <template x-for="p in currentPrices" :key="p.id">
                                        <label class="relative flex flex-col p-4 rounded-xl border transition-all cursor-pointer select-none"
                                               :class="selectedRoomType === p.room_type ? 'border-primary bg-primary/5 ring-2 ring-primary/25' : 'border-border bg-white hover:border-border-strong'"
                                               @click="selectedRoomType = p.room_type">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-bold text-sm" :class="selectedRoomType === p.room_type ? 'text-primary' : 'text-ink'" x-text="p.room_label || (p.room_type ? p.room_type.charAt(0).toUpperCase() + p.room_type.slice(1) : '')"></span>
                                                <input type="radio" name="room_type" :value="p.room_type" :checked="selectedRoomType === p.room_type" @change="selectedRoomType = p.room_type" class="text-primary focus:ring-primary">
                                            </div>
                                            <div class="text-[11px] text-text-body mb-0.5">Biaya per Jamaah</div>
                                            <template x-if="p.promo_price && parseFloat(p.normal_price) > parseFloat(p.promo_price)">
                                                <div class="text-[10px] font-medium text-text-muted line-through" x-text="'Rp ' + (parseFloat(p.normal_price) || 0).toLocaleString('id-ID')"></div>
                                            </template>
                                            <div class="font-display font-bold text-sm sm:text-base text-primary" x-text="'Rp ' + (parseFloat(p.promo_price || p.normal_price) || 0).toLocaleString('id-ID')"></div>
                                            <template x-if="p.promo_price">
                                                <span class="text-[10px] text-status-success font-semibold mt-0.5">Hemat Promo</span>
                                            </template>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <template x-if="currentVariants.length > 0 && currentPrices.length === 0">
                            <div class="p-4 rounded-xl bg-status-warning-bg border border-status-warning-border text-status-warning text-xs font-semibold">
                                Sub-paket ini belum memiliki pilihan tipe kamar aktif. Silakan pilih sub-paket yang lain.
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 2. Data Calon Jamaah & Dokumen --}}
                <div x-show="currentStep >= 3"
                     :class="currentStep === 4 ? 'bg-transparent border-0 p-0 shadow-none' : 'bg-white rounded-2xl border border-border p-3.5 sm:p-8 shadow-xs'"
                     style="animation: fadeSlideUp 0.4s ease 0.15s both">
                    <div x-show="currentStep === 4" class="flex items-start gap-3 mb-6 pb-4 border-b border-border">
                        <div class="mt-0.5 w-8 h-8 shrink-0 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs">4</div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-ink">Data Jamaah & Berkas Dokumen</h2>
                            <p class="text-[11px] text-text-body">Unggah berkas untuk mengisi data secara otomatis dan tinjau foto preview sebelum mengirim.</p>
                        </div>
                    </div>

                    {{-- Step 3: Jumlah Jamaah --}}
                    <div x-show="currentStep === 3" class="mb-4">
                        <h2 class="text-base sm:text-lg font-bold text-ink">3. Berapa Orang yang Akan Berangkat?</h2>
                        <p class="text-[11px] sm:text-xs text-text-body mt-1">Tentukan jumlah jamaah yang akan didaftarkan. Gunakan tombol tambah/kurang untuk menyesuaikan jumlah anggota keluarga.</p>
                    </div>

                    {{-- Stepper Jumlah Jamaah (Marketplace Style: [-] X Jamaah [+]) --}}
                    <div x-show="currentStep === 3" class="flex flex-col gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-border mb-6 shadow-2xs sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <span class="text-xs sm:text-sm font-bold text-ink block">Jumlah Jamaah</span>
                            <span class="text-[11px] text-text-body block">Termasuk jamaah utama (pemesan) dan anggota keluarga yang didaftarkan</span>
                        </div>
                        <div class="flex items-center justify-center bg-white rounded-xl border border-border-strong px-3 py-1.5 shadow-2xs w-full shrink-0 sm:w-auto">
                            <span class="font-bold text-xs text-ink">1 Jamaah</span>
                        </div>
                    </div>

                    {{-- Members Accordion / Repeater --}}
                    <div x-show="currentStep === 4" class="space-y-6">
                        <template x-for="(member, index) in members" :key="member.uid">
                            <div class="rounded-2xl border border-border bg-white p-4 sm:p-6 transition-all space-y-5 sm:space-y-6">
                                
                                {{-- Card Header --}}
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-border">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="w-6 h-6 shrink-0 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                                        <span class="min-w-0 truncate font-bold text-xs sm:text-sm text-ink" x-text="index === 0 ? 'Jamaah Utama (' + (member.name || 'Pemesan') + ')' : 'Anggota Keluarga ' + (index + 1)"></span>
                                    </div>
                                    <button type="button" x-show="members.length > 1" @click="removeMember(index)" 
                                            class="shrink-0 text-xs text-status-danger hover:text-status-danger font-semibold flex items-center gap-1 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        Hapus
                                    </button>
                                </div>

                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                {{-- 1. DATA IDENTITAS JAMAAH (SESUAI IDENTITAS RESMI)            --}}
                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                <div class="space-y-4">
                                    <div class="pb-2 border-b border-border">
                                        <h5 class="text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                            <span>Data Identitas Calon Jamaah</span>
                                        </h5>
                                        <p class="text-[11px] text-text-body mt-0.5">
                                            Data harus diisi persis sesuai dokumen resmi (KTP / KK / Akta Kelahiran). Data dapat terisi otomatis saat foto KTP diunggah.
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                                        {{-- Nama Lengkap --}}
                                        <div class="sm:col-span-12">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Nama Lengkap <span class="text-status-danger">*</span>
                                            </label>
                                            <input type="text" :name="'members[' + index + '][name]'" x-model="member.name" required
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="Nama lengkap sesuai KTP / Akta">
                                        </div>

                                        {{-- NIK (16 Digit) --}}
                                        <div class="sm:col-span-12">
                                            <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1">
                                                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider">
                                                    NIK (16 Digit Angka) <span class="text-status-danger">*</span>
                                                </label>
                                                <span :class="member.nik && member.nik.length === 16 ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border'"
                                                      class="shrink-0 text-[10px] px-2 py-0.5 rounded-full border font-mono font-bold transition-all"
                                                      x-text="(member.nik ? member.nik.length : 0) + '/16 digit ' + (member.nik && member.nik.length === 16 ? 'âœ“' : 'âš ')">
                                                </span>
                                            </div>
                                            <input type="text" 
                                                   inputmode="numeric" 
                                                   maxlength="16" 
                                                   :name="'members[' + index + '][nik]'" 
                                                   x-model="member.nik" 
                                                   @input="member.nik = $event.target.value.replace(/[^0-9]/g, '').slice(0, 16); $event.target.value = member.nik; checkNikCrossMatch(member)"
                                                   @keydown="if ($event.key.length === 1 && !/[0-9]/.test($event.key) && !$event.ctrlKey && !$event.metaKey) { $event.preventDefault(); }"
                                                   @paste="setTimeout(() => { member.nik = $event.target.value.replace(/[^0-9]/g, '').slice(0, 16); $event.target.value = member.nik; checkNikCrossMatch(member); }, 0)"
                                                   pattern="[0-9]{16}"
                                                   title="NIK harus terdiri dari tepat 16 angka (0â€“9)"
                                                   required 
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink font-mono tracking-wider focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="3201xxxxxxxxxxxx">
                                            
                                            {{-- Cross Match Status --}}
                                            <div class="mt-1">
                                                <template x-if="member.nikCrossCheckStatus === 'matched'">
                                                    <p class="text-[10px] text-status-success font-bold flex items-center gap-1">
                                                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                        <span>âœ“ NIK cocok dengan data Kartu Keluarga</span>
                                                    </p>
                                                </template>
                                                <template x-if="member.nikCrossCheckStatus === 'different'">
                                                    <p class="text-[10px] text-status-warning font-semibold flex items-center gap-1">
                                                        <svg class="w-3 h-3 shrink-0 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                                        <span>âš  NIK pada KTP dan KK berbeda. Silakan periksa kembali.</span>
                                                    </p>
                                                </template>
                                            </div>
                                        </div>

                                        {{-- Tempat Lahir --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Tempat Lahir <span class="text-status-danger">*</span>
                                            </label>
                                            <input type="text" :name="'members[' + index + '][birth_place]'" x-model="member.birth_place" required
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="Contoh: BANDUNG">
                                        </div>

                                        {{-- Tanggal Lahir --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Tanggal Lahir <span class="text-status-danger">*</span>
                                            </label>
                                            <input type="date" :name="'members[' + index + '][birth_date]'" x-model="member.birth_date" required
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                        </div>

                                        {{-- Jenis Kelamin --}}
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Jenis Kelamin <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][gender]'" x-model="member.gender" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="">-- Pilih Jenis Kelamin --</option>
                                                <option value="laki-laki">Laki-laki</option>
                                                <option value="perempuan">Perempuan</option>
                                            </select>
                                        </div>

                                        {{-- Status Pernikahan --}}
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Status Pernikahan <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][marital_status]'" x-model="member.marital_status" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="belum_menikah">Belum Menikah</option>
                                                <option value="menikah">Menikah</option>
                                                <option value="cerai_hidup">Cerai Hidup</option>
                                                <option value="cerai_mati">Cerai Mati</option>
                                            </select>
                                        </div>

                                        @if($isJamaah)
                                        {{-- Hubungan Keluarga --}}
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Hubungan Keluarga <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][relationship]'" x-model="member.relationship" required
                                                    @change="if (member.relationship === 'suami' || member.relationship === 'istri') { member.marital_status = 'menikah'; }"
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="diri_sendiri">Diri Sendiri (Pemesan Akun)</option>
                                                <option value="suami">Suami</option>
                                                <option value="istri">Istri</option>
                                                <option value="anak">Anak</option>
                                                <option value="orang_tua">Orang Tua</option>
                                                <option value="saudara">Saudara Kandung</option>
                                            </select>
                                        </div>
                                        @endif

                                        {{-- Pendidikan Terakhir --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Pendidikan Terakhir <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][last_education]'" x-model="member.last_education" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="">-- Pilih Pendidikan Terakhir --</option>
                                                @foreach(\App\Models\RegistrationMember::LAST_EDUCATION_OPTIONS as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Pekerjaan --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Pekerjaan <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][occupation]'" x-model="member.occupation" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="">-- Pilih Pekerjaan --</option>
                                                @foreach(\App\Models\RegistrationMember::OCCUPATION_OPTIONS as $label)
                                                    <option value="{{ $label }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Pekerjaan Lainnya (jika memilih Lainnya) --}}
                                        <div class="sm:col-span-6" x-show="member.occupation === 'Lainnya'" x-cloak>
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Sebutkan Pekerjaan Lainnya <span class="text-status-danger">*</span>
                                            </label>
                                            <input type="text" :name="'members[' + index + '][occupation_other]'" x-model="member.occupation_other" maxlength="100"
                                                   :required="member.occupation === 'Lainnya'"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="Contoh: Guru, Ibu Rumah Tangga">
                                        </div>

                                        {{-- Vaksin COVID-19 --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Vaksin COVID-19 <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][covid_vaccine_dose]'" x-model="member.covid_vaccine_dose" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="">-- Pilih Dosis Vaksin COVID-19 --</option>
                                                @foreach(\App\Models\RegistrationMember::COVID_VACCINE_DOSE_OPTIONS as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Riwayat Kesehatan / Kondisi Khusus --}}
                                        <div class="sm:col-span-12">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Riwayat Kesehatan / Kondisi Khusus
                                            </label>
                                            <p class="text-[10px] text-text-body mb-2">Centang kondisi yang dialami jamaah (boleh lebih dari satu). Kosongkan jika tidak ada.</p>
                                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                                @foreach(\App\Models\RegistrationMember::MEDICAL_CONDITION_OPTIONS as $value => $label)
                                                    <label class="flex items-center gap-2 rounded-xl border border-border bg-white px-3 py-2 text-xs cursor-pointer hover:border-primary transition-colors">
                                                        <input type="checkbox" :name="'members[' + index + '][medical_conditions][]'" value="{{ $value }}" x-model="member.medical_conditions"
                                                               class="rounded border-border-strong text-primary focus:ring-primary h-4 w-4 shrink-0">
                                                        <span class="font-medium text-ink">{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        {{-- Alamat Tinggal --}}
                                        <div class="sm:col-span-12">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Alamat Tinggal <span class="text-status-danger">*</span>
                                            </label>
                                            <textarea :name="'members[' + index + '][address]'" x-model="member.address" rows="3" required
                                                      class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                      placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan/Desa, Kecamatan, Kabupaten/Kota, Provinsi"></textarea>
                                            <p class="text-[10px] text-text-body mt-1">Isi persis berdasarkan alamat yang tertera pada KTP / KK.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                {{-- 2. KELOMPOK A: DOKUMEN WAJIB SEKARANG (TAHAP 1)              --}}
                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                <div class="space-y-4">
                                    <div class="flex flex-col gap-2 pb-2 border-b border-border sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 shrink-0 rounded-md bg-status-warning text-white flex items-center justify-center text-xs font-bold">A</span>
                                            <h4 class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider leading-snug">
                                                Dokumen Wajib Sekarang (Kelompok A)
                                            </h4>
                                        </div>
                                        <span class="w-fit text-[10px] font-bold leading-snug text-status-warning bg-status-warning-bg border border-status-warning-border px-2 py-1 rounded-full">
                                            Wajib untuk Verifikasi Pendaftaran (Tahap 1)
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                                        
                                        {{-- 2.A: SLOT DOKUMEN IDENTITAS DIRI (KTP / AKTA / IJAZAH) --}}
                                        <div class="space-y-4 lg:rounded-xl lg:border lg:border-border lg:p-4">
                                            <div class="flex items-start justify-between gap-3 pb-2.5 border-b border-sage flex-wrap">
                                                <div class="space-y-0.5">
                                                    <h5 class="text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                                                        <span>Dokumen Identitas Diri <span class="text-status-danger">*</span></span>
                                                    </h5>
                                                    <p class="text-[11px] text-text-body">
                                                        Wajib salah satu: <strong>KTP</strong> (jika punya) ATAU <strong>Akta Kelahiran / Ijazah</strong> (jika belum punya KTP).
                                                    </p>
                                                </div>

                                                <label class="inline-flex w-full items-center justify-center gap-1.5 cursor-pointer select-none text-[11px] text-text-body bg-status-warning-bg hover:bg-status-warning-bg/80 px-2.5 py-1.5 rounded-xl border border-status-warning-border transition-colors sm:w-auto">
                                                    <input type="checkbox" 
                                                           :checked="!member.has_ktp"
                                                           @change="toggleMemberHasKtp(member, $event.target.checked)"
                                                           class="rounded border-status-warning-border text-primary focus:ring-primary h-3.5 w-3.5 cursor-pointer">
                                                    <span class="font-medium text-status-warning">Saya belum memiliki KTP</span>
                                                </label>
                                            </div>

                                            <input type="hidden" :name="'members[' + index + '][has_ktp]'" :value="member.has_ktp ? '1' : '0'">

                                            {{-- DEFAULT: AREA UPLOAD KTP --}}
                                            <div x-show="member.has_ktp" x-transition class="space-y-3">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-xs font-bold text-ink">Foto / Scan KTP Asli</span>
                                                    <span class="text-[10px] font-bold text-status-danger">*Wajib</span>
                                                </div>
                                                <p class="text-[11px] text-text-body">Pastikan foto KTP terlihat jelas dan tidak buram (OCR otomatis akan mengisi data diri di atas).</p>

                                                <x-file-input max-size-kb="10240" label="Pilih KTP / Identitas" input-label="KTP / Identitas" error-key="members.*.ktp_file" external-trigger="true" external-preview="true" @file-picker-clear="removeKtpFile(member, index)" ::id="'ktp_input_' + index"
                                                       ::name="'members[' + index + '][ktp_file]'" 
                                                       ::required="@if($isJamaah) member.has_ktp @else false @endif" 
                                                       accept=".jpg,.jpeg,.png,.webp"
                                                       @change="handleKtpFileSelect($event, member)" />

                                                <div x-show="!member.ktpPreviewUrl" 
                                                     @click="document.getElementById('ktp_input_' + index).click()"
                                                     class="border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
                                                    <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-primary block">Pilih Foto / Scan KTP</span>
                                                        <span class="text-[10px] text-text-body">Format: JPG, JPEG, PNG, WebP (Maks. 10 MB)</span>
                                                    </div>
                                                </div>

                                                <div x-show="member.ktpPreviewUrl" class="space-y-2.5">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[140px] max-h-[220px]">
                                                        <img :src="member.ktpPreviewUrl" alt="Preview KTP" class="max-h-[210px] w-full object-contain">
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2 pt-1">
                                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                            <span>âœ“ KTP terpilih</span>
                                                        </span>
                                                        <div class="flex items-center gap-2">
                                                            <button type="button" @click="document.getElementById('ktp_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-white text-primary text-[11px] font-semibold flex items-center gap-1">
                                                                Ganti Foto
                                                            </button>
                                                            <button type="button" @click="removeKtpFile(member, index)" class="px-2.5 py-1 rounded-lg bg-status-danger-bg text-status-danger text-[11px] font-semibold flex items-center gap-1">
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Status OCR KTP --}}
                                                <div x-show="member.ocrKtpStatus !== 'idle'" class="text-[11px] pt-1">
                                                    <template x-if="member.ocrKtpStatus === 'scanning'">
                                                        <div class="flex items-center gap-2 text-status-warning font-medium">
                                                            <svg class="animate-spin w-3.5 h-3.5 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                                            <span x-text="member.ocrKtpMessage"></span>
                                                        </div>
                                                    </template>
                                                    <template x-if="member.ocrKtpStatus === 'success'">
                                                        <div class="flex items-center gap-1.5 text-status-success font-semibold">
                                                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                            <span x-text="member.ocrKtpMessage"></span>
                                                        </div>
                                                    </template>
                                                    <template x-if="member.ocrKtpStatus === 'warning' || member.ocrKtpStatus === 'quality_warning'">
                                                        <div class="p-2.5 rounded-xl bg-status-warning-bg/90 border border-status-warning-border text-status-warning space-y-1">
                                                            <div class="flex items-center gap-1.5 font-bold text-status-warning">
                                                                <svg class="w-4 h-4 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                                                <span>Pemberitahuan Pembacaan KTP</span>
                                                            </div>
                                                            <p class="text-[10.5px] leading-relaxed" x-text="member.ocrKtpMessage"></p>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>

                                            {{-- SAAT CHECKBOX BELUM PUNYA KTP DICENTANG: DROPDOWN PENGGANTI --}}
                                            <div x-show="!member.has_ktp" x-transition class="space-y-3.5">
                                                <div class="p-3 rounded-xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning space-y-1">
                                                    <div class="font-bold flex items-center gap-1 text-status-warning">
                                                        <svg class="w-4 h-4 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                                                        <span>Ketentuan Pengganti KTP:</span>
                                                    </div>
                                                    <p class="leading-relaxed">Dokumen identitas dipenuhi dengan mengunggah <strong>Akta Kelahiran</strong> (prioritas utama) atau <strong>Ijazah</strong> (cadangan kedua).</p>
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-bold text-ink uppercase tracking-wider mb-1">
                                                        Pilih Dokumen Pengganti: <span class="text-status-danger">*</span>
                                                    </label>
                                                    <select x-model="member.selectedReplacement" 
                                                            @change="changeMemberReplacement(member, $event.target.value)"
                                                            :name="'members[' + index + '][selected_replacement]'"
                                                            :required="!member.has_ktp"
                                                            class="w-full px-3.5 py-2.5 rounded-xl border border-border-strong bg-white text-xs font-semibold text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                        <option value="">-- Pilih Dokumen Pengganti --</option>
                                                        <option value="AKTA_LAHIR">Akta Kelahiran (Prioritas Utama)</option>
                                                        <option value="IJAZAH">Ijazah (Cadangan Kedua)</option>
                                                    </select>
                                                </div>

                                                {{-- Placeholder saat belum memilih --}}
                                                <div x-show="!member.selectedReplacement" class="p-3 rounded-xl bg-status-warning-bg/70 border border-status-warning-border text-center text-xs text-status-warning leading-relaxed">
                                                    Silakan pilih salah satu opsi dokumen pengganti di atas untuk mengunggah berkas.
                                                </div>

                                                {{-- UPLOAD AKTA KELAHIRAN --}}
                                                <div x-show="member.selectedReplacement === 'AKTA_LAHIR'" x-transition class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span class="text-xs font-bold text-ink">Scan / Foto Akta Kelahiran</span>
                                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-primary-light text-primary ml-1">Prioritas Utama</span>
                                                        </div>
                                                    </div>
                                                    <p class="text-[11px] text-text-body">Unggah scan atau foto dokumen Akta Kelahiran asli calon jamaah.</p>

                                                    <x-file-input max-size-kb="10240" label="Pilih Akta Kelahiran" input-label="Akta Kelahiran" error-key="members.*.birth_certificate_file" external-trigger="true" external-preview="true" @file-picker-clear="removeBirthCertificateFile(member, index)" ::id="'birth_input_' + index"
                                                           ::name="'members[' + index + '][birth_certificate_file]'" 
                                                           ::required="@if($isJamaah) !member.has_ktp && member.selectedReplacement === 'AKTA_LAHIR' @else false @endif"
                                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                           @change="handleBirthCertificateFileSelect($event, member)" />

                                                    <div x-show="!member.birthCertificatePreviewUrl" 
                                                         @click="document.getElementById('birth_input_' + index).click()"
                                                         class="border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
                                                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                        </div>
                                                        <div>
                                                            <span class="text-xs font-bold text-primary block">Pilih Berkas Akta Kelahiran</span>
                                                            <span class="text-[10px] text-text-body">Format: JPG, JPEG, PNG, WebP, PDF (Maks. 10 MB)</span>
                                                        </div>
                                                    </div>

                                                    <div x-show="member.birthCertificatePreviewUrl" class="space-y-2.5">
                                                        <template x-if="!member.birthCertificateIsPdf">
                                                            <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[140px] max-h-[220px]">
                                                                <img :src="member.birthCertificatePreviewUrl" alt="Preview Akta Kelahiran" class="max-h-[210px] w-full object-contain">
                                                            </div>
                                                        </template>
                                                        <template x-if="member.birthCertificateIsPdf">
                                                            <div class="p-4 rounded-xl border border-border-strong bg-white flex items-center gap-3">
                                                                <div class="w-10 h-10 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                                <div class="min-w-0">
                                                                    <span class="text-xs font-semibold text-ink block truncate" x-text="member.birthCertificateFileName || 'Dokumen Akta Kelahiran (PDF)'"></span>
                                                                    <span class="text-[10px] text-status-success font-medium">âœ“ Berkas PDF siap diunggah</span>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <div class="flex items-center justify-between gap-2 pt-1">
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">âœ“ Akta Kelahiran terpilih</span>
                                                            <div class="flex items-center gap-2">
                                                                <button type="button" @click="document.getElementById('birth_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-white text-primary text-[11px] font-semibold">Ganti</button>
                                                                <button type="button" @click="removeBirthCertificateFile(member, index)" class="px-2.5 py-1 rounded-lg bg-status-danger-bg text-status-danger text-[11px] font-semibold">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- UPLOAD IJAZAH --}}
                                                <div x-show="member.selectedReplacement === 'IJAZAH'" x-transition class="space-y-2.5">
                                                    <div class="flex items-center justify-between">
                                                        <div>
                                                            <span class="text-xs font-bold text-ink">Scan / Foto Ijazah</span>
                                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-white text-text-body ml-1">Cadangan Kedua</span>
                                                        </div>
                                                    </div>
                                                    <p class="text-[11px] text-text-body">Unggah scan atau foto dokumen Ijazah pendidikan terakhir calon jamaah.</p>

                                                    <x-file-input max-size-kb="10240" label="Pilih Ijazah" input-label="Ijazah" error-key="members.*.ijazah_file" external-trigger="true" external-preview="true" @file-picker-clear="removeIjazahFile(member, index)" ::id="'ijazah_input_' + index"
                                                           ::name="'members[' + index + '][ijazah_file]'" 
                                                           ::required="@if($isJamaah) !member.has_ktp && member.selectedReplacement === 'IJAZAH' @else false @endif"
                                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                           @change="handleIjazahFileSelect($event, member)" />

                                                    <div x-show="!member.ijazahPreviewUrl" 
                                                         @click="document.getElementById('ijazah_input_' + index).click()"
                                                         class="border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
                                                        <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                                                        </div>
                                                        <div>
                                                            <span class="text-xs font-bold text-primary block">Pilih Berkas Ijazah</span>
                                                            <span class="text-[10px] text-text-body">Format: JPG, JPEG, PNG, WebP, PDF (Maks. 10 MB)</span>
                                                        </div>
                                                    </div>

                                                    <div x-show="member.ijazahPreviewUrl" class="space-y-2.5">
                                                        <template x-if="!member.ijazahIsPdf">
                                                            <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[140px] max-h-[220px]">
                                                                <img :src="member.ijazahPreviewUrl" alt="Preview Ijazah" class="max-h-[210px] w-full object-contain">
                                                            </div>
                                                        </template>
                                                        <template x-if="member.ijazahIsPdf">
                                                            <div class="p-4 rounded-xl border border-border-strong bg-white flex items-center gap-3">
                                                                <div class="w-10 h-10 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                                <div class="min-w-0">
                                                                    <span class="text-xs font-semibold text-ink block truncate" x-text="member.ijazahFileName || 'Dokumen Ijazah (PDF)'"></span>
                                                                    <span class="text-[10px] text-status-success font-medium">âœ“ Berkas PDF siap diunggah</span>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <div class="flex items-center justify-between gap-2 pt-1">
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">âœ“ Ijazah terpilih</span>
                                                            <div class="flex items-center gap-2">
                                                                <button type="button" @click="document.getElementById('ijazah_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-white text-primary text-[11px] font-semibold">Ganti</button>
                                                                <button type="button" @click="removeIjazahFile(member, index)" class="px-2.5 py-1 rounded-lg bg-status-danger-bg text-status-danger text-[11px] font-semibold">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 2.B: KARTU KELUARGA (KK) --}}
                                        <div class="space-y-4 lg:rounded-xl lg:border lg:border-border lg:p-4">
                                            <div class="pb-2.5 border-b border-sage">
                                                <h5 class="text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                    <span>Kartu Keluarga (KK) <span class="text-status-danger">*</span></span>
                                                </h5>
                                                <p class="text-[11px] text-text-body">
                                                    Wajib untuk seluruh jamaah. Nomor KK dan foto berkas Kartu Keluarga.
                                                </p>
                                            </div>

                                            {{-- Input Nomor KK --}}
                                            <div>
                                                <div class="flex flex-wrap items-center justify-between gap-1.5 mb-1">
                                                    <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider">
                                                        Nomor KK (16 Digit Angka) <span class="text-status-danger">*</span>
                                                    </label>
                                                    <span :class="member.no_kk && member.no_kk.length === 16 ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border'"
                                                          class="shrink-0 text-[10px] px-2 py-0.5 rounded-full border font-mono font-bold transition-all"
                                                          x-text="(member.no_kk ? member.no_kk.length : 0) + '/16 digit ' + (member.no_kk && member.no_kk.length === 16 ? 'âœ“' : 'âš ')">
                                                    </span>
                                                </div>
                                                <input type="text" 
                                                       inputmode="numeric" 
                                                       maxlength="16" 
                                                       :name="'members[' + index + '][no_kk]'" 
                                                       x-model="member.no_kk" 
                                                       @input="member.no_kk = $event.target.value.replace(/[^0-9]/g, '').slice(0, 16); $event.target.value = member.no_kk"
                                                       @keydown="if ($event.key.length === 1 && !/[0-9]/.test($event.key) && !$event.ctrlKey && !$event.metaKey) { $event.preventDefault(); }"
                                                       @paste="setTimeout(() => { member.no_kk = $event.target.value.replace(/[^0-9]/g, '').slice(0, 16); $event.target.value = member.no_kk; }, 0)"
                                                       pattern="[0-9]{16}"
                                                       title="Nomor Kartu Keluarga harus terdiri dari tepat 16 angka (0â€“9)"
                                                       required 
                                                       class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink font-mono tracking-wider focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                       placeholder="3201xxxxxxxxxxxx">
                                            </div>

                                            {{-- Upload Foto KK --}}
                                            <div class="space-y-2.5">
                                                <x-file-input max-size-kb="10240" label="Pilih Kartu Keluarga" input-label="Kartu Keluarga" error-key="members.*.kk_file" external-trigger="true" external-preview="true" @file-picker-clear="removeKkFile(member, index)" ::id="'kk_input_' + index"
                                                       ::name="'members[' + index + '][kk_file]'" 
                                                       @if($isJamaah) required @endif
                                                       accept=".jpg,.jpeg,.png,.webp"
                                                       @change="handleKkFileSelect($event, member)" />

                                                <div x-show="!member.kkPreviewUrl" 
                                                     @click="document.getElementById('kk_input_' + index).click()"
                                                     class="border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
                                                    <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-primary block">Pilih Foto / Scan Kartu Keluarga</span>
                                                        <span class="text-[10px] text-text-body">Format: JPG, JPEG, PNG, WebP (Maks. 10 MB)</span>
                                                    </div>
                                                </div>

                                                <div x-show="member.kkPreviewUrl" class="space-y-2.5">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[140px] max-h-[220px]">
                                                        <img :src="member.kkPreviewUrl" alt="Preview Kartu Keluarga" class="max-h-[210px] w-full object-contain">
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2 pt-1">
                                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                            <span>âœ“ KK terpilih</span>
                                                        </span>
                                                        <div class="flex items-center gap-2">
                                                            <button type="button" @click="document.getElementById('kk_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-white text-primary text-[11px] font-semibold flex items-center gap-1">
                                                                Ganti Foto
                                                            </button>
                                                            <button type="button" @click="removeKkFile(member, index)" class="px-2.5 py-1 rounded-lg bg-status-danger-bg text-status-danger text-[11px] font-semibold flex items-center gap-1">
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Status OCR KK --}}
                                                <div x-show="member.ocrKkStatus !== 'idle'" class="text-[11px] pt-1">
                                                    <template x-if="member.ocrKkStatus === 'scanning'">
                                                        <div class="flex items-center gap-2 text-status-warning font-medium">
                                                            <svg class="animate-spin w-3.5 h-3.5 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                                            <span x-text="member.ocrKkMessage"></span>
                                                        </div>
                                                    </template>
                                                    <template x-if="member.ocrKkStatus === 'success'">
                                                        <div class="flex items-center gap-1.5 text-status-success font-semibold">
                                                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                            <span x-text="member.ocrKkMessage"></span>
                                                        </div>
                                                    </template>
                                                    <template x-if="member.ocrKkStatus === 'warning' || member.ocrKkStatus === 'quality_warning'">
                                                        <div class="p-2.5 rounded-xl bg-status-warning-bg/90 border border-status-warning-border text-status-warning space-y-1">
                                                            <div class="flex items-center gap-1.5 font-bold text-status-warning">
                                                                <svg class="w-4 h-4 text-status-warning shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                                                <span>Pemberitahuan Pembacaan KK</span>
                                                            </div>
                                                            <p class="text-[10.5px] leading-relaxed" x-text="member.ocrKkMessage"></p>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                {{-- 3. KELOMPOK B: DOKUMEN PERSIAPAN KEBERANGKATAN (TAHAP 7)     --}}
                                {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
                                <div class="space-y-4 pt-3 border-t border-border"
                                     x-data="{ optionalDocsOpen: false }"
                                     @resize.window="optionalDocsOpen = window.matchMedia('(min-width: 768px)').matches">
                                    <button type="button"
                                            class="md:hidden w-full min-h-12 flex items-center justify-between gap-3 border-b border-border px-1 py-3 text-left"
                                            @click="optionalDocsOpen = !optionalDocsOpen"
                                            :aria-expanded="optionalDocsOpen"
                                            :aria-controls="'optional-documents-' + index">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-ink">Dokumen Persiapan Keberangkatan</span>
                                            <span class="mt-0.5 block text-[11px] leading-snug text-text-body">Opsional sekarang, wajib dilengkapi sebelum berangkat</span>
                                        </span>
                                        <svg class="w-5 h-5 shrink-0 text-primary transition-transform" :class="optionalDocsOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                    </button>

                                    <div class="hidden md:flex flex-col gap-2 pb-2 border-b border-border sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 shrink-0 rounded-md bg-primary text-white flex items-center justify-center text-xs font-bold">B</span>
                                            <h4 class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider leading-snug">
                                                Dokumen Persiapan Keberangkatan (Kelompok B)
                                            </h4>
                                        </div>
                                        <span class="w-fit text-[10px] font-bold leading-snug text-primary bg-white border border-border px-2 py-1 rounded-full">
                                            Boleh Diunggah Kapan Saja &bull; Opsional Sekarang
                                        </span>
                                    </div>

                                    <div x-show="optionalDocsOpen || window.matchMedia('(min-width: 768px)').matches"
                                         x-cloak
                                         :id="'optional-documents-' + index"
                                         class="space-y-4">
                                    <div class="space-y-1 py-1 text-xs text-ink leading-relaxed">
                                        <div class="font-bold flex items-center gap-1.5 text-ink">
                                            <svg class="w-4 h-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                                            <span>Informasi Dokumen Persiapan Keberangkatan:</span>
                                        </div>
                                        <p class="pl-5 text-text-body">Dokumen di bawah ini wajib dilengkapi sebelum proses keberangkatan (Tahap 7). Jika Anda sudah memiliki berkasnya, sangat disarankan untuk langsung mengunggah sekarang.</p>
                                    </div>

                                    <div class="grid grid-cols-1 gap-y-4 md:grid-cols-2 md:gap-x-8 md:gap-y-6 lg:grid-cols-3">
                                        
                                        {{-- 3.A: PASPOR --}}
                                        <div class="space-y-3 border-b border-border pb-4 last:border-0 md:flex md:flex-col md:space-y-0 md:gap-y-3 md:rounded-xl md:border md:border-border md:bg-white md:p-4">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                    <span>Foto Paspor</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-white px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <div>
                                                <label class="block text-[10.5px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                    Nomor Paspor
                                                </label>
                                                <input type="text" :name="'members[' + index + '][no_passport]'" x-model="member.no_passport"
                                                       class="w-full px-3 py-2 rounded-xl border border-border bg-white text-xs text-ink font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                       placeholder="Contoh: A1234567">
                                            </div>

                                            <x-file-input max-size-kb="10240" label="Pilih Paspor" input-label="Paspor" error-key="members.*.passport_file" external-trigger="true" external-preview="true" @file-picker-clear="removePassportFile(member, index)" ::id="'passport_input_' + index"
                                                   ::name="'members[' + index + '][passport_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handlePassportFileSelect($event, member)" />

                                            <div x-show="!member.passportPreviewUrl" 
                                                 @click="document.getElementById('passport_input_' + index).click()"
                                                     class="md:mt-auto border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Paspor</span>
                                                    <span class="text-[10.5px] text-text-body">JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.passportPreviewUrl" class="md:mt-auto space-y-2">
                                                <template x-if="!member.passportIsPdf">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                        <img :src="member.passportPreviewUrl" alt="Preview Paspor" class="max-h-[150px] w-full object-contain">
                                                    </div>
                                                </template>
                                                <template x-if="member.passportIsPdf">
                                                    <div class="p-3 rounded-xl border border-border-strong bg-white flex items-center gap-2.5">
                                                        <div class="w-8 h-8 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                        <span class="text-xs font-semibold text-ink truncate" x-text="member.passportFileName || 'Paspor (PDF)'"></span>
                                                    </div>
                                                </template>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">âœ“ Paspor terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('passport_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-white text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removePassportFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div x-show="member.ocrPassportStatus !== 'idle'" class="text-[10.5px] pt-0.5">
                                                <template x-if="member.ocrPassportStatus === 'scanning'">
                                                    <span class="text-status-warning font-medium" x-text="member.ocrPassportMessage"></span>
                                                </template>
                                                <template x-if="member.ocrPassportStatus === 'success'">
                                                    <span class="text-status-success font-semibold" x-text="member.ocrPassportMessage"></span>
                                                </template>
                                            </div>
                                        </div>

                                        {{-- 3.B: PAS FOTO --}}
                                        <div class="space-y-3 border-b border-border pb-4 last:border-0 md:flex md:flex-col md:space-y-0 md:gap-y-3 md:rounded-xl md:border md:border-border md:bg-white md:p-4">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                    <span>Pas Foto</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-white px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                {{ $documentTypes['PAS_FOTO']->description ?? 'Pas foto terbaru dengan ketentuan ukuran dan latar belakang sesuai panduan PT Zein International.' }}
                                            </p>

                                            <x-file-input max-size-kb="10240" label="Pilih Pas Foto" input-label="Pas Foto" error-key="members.*.pas_foto_file" external-trigger="true" external-preview="true" @file-picker-clear="removePasFotoFile(member, index)" ::id="'pas_foto_input_' + index"
                                                   ::name="'members[' + index + '][pas_foto_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp"
                                                   @change="handlePasFotoFileSelect($event, member)" />

                                            <div x-show="!member.pasFotoPreviewUrl" 
                                                 @click="document.getElementById('pas_foto_input_' + index).click()"
                                                     class="md:mt-auto border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Pas Foto</span>
                                                    <span class="text-[10.5px] text-text-body">Format: JPG, JPEG, PNG, WebP (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.pasFotoPreviewUrl" class="md:mt-auto space-y-2">
                                                <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                    <img :src="member.pasFotoPreviewUrl" alt="Preview Pas Foto" class="max-h-[150px] w-full object-contain">
                                                </div>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">âœ“ Pas Foto terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('pas_foto_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-white text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removePasFotoFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.C: BUKU NIKAH (HANYA MUNCUL JIKA STATUS PERNIKAHAN = MENIKAH) --}}
                                        <div class="space-y-3 border-b border-border pb-4 last:border-0 md:flex md:flex-col md:space-y-0 md:gap-y-3 md:rounded-xl md:border md:border-border md:bg-white md:p-4"
                                             x-show="member.marital_status === 'menikah'">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                    <span>Scan Buku Nikah</span>
                                                </label>
                                                <span class="text-[10px] text-status-warning font-semibold bg-status-warning-bg border border-status-warning-border px-2 py-0.5 rounded-md">Wajib Menikah</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                Wajib dilengkapi bagi jamaah berstatus menikah sebelum keberangkatan (Tahap 7).
                                            </p>

                                            <x-file-input max-size-kb="10240" label="Pilih Buku Nikah" input-label="Buku Nikah" error-key="members.*.marriage_book_file" external-trigger="true" external-preview="true" @file-picker-clear="removeMarriageBookFile(member, index)" ::id="'marriage_input_' + index"
                                                   ::name="'members[' + index + '][marriage_book_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleMarriageBookFileSelect($event, member)" />

                                            <div x-show="!member.marriageBookPreviewUrl" 
                                                 @click="document.getElementById('marriage_input_' + index).click()"
                                                 class="md:mt-auto border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Scan Buku Nikah</span>
                                                    <span class="text-[10.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.marriageBookPreviewUrl" class="md:mt-auto space-y-2">
                                                <template x-if="!member.marriageBookIsPdf">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                        <img :src="member.marriageBookPreviewUrl" alt="Preview Buku Nikah" class="max-h-[150px] w-full object-contain">
                                                    </div>
                                                </template>
                                                <template x-if="member.marriageBookIsPdf">
                                                    <div class="p-3 rounded-xl border border-border-strong bg-white flex items-center gap-2.5">
                                                        <div class="w-8 h-8 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                        <span class="text-xs font-semibold text-ink truncate" x-text="member.marriageBookFileName || 'Buku Nikah (PDF)'"></span>
                                                    </div>
                                                </template>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">âœ“ Buku Nikah terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('marriage_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-white text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeMarriageBookFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.D: VISA UMRAH --}}
                                        <div class="space-y-3 border-b border-border pb-4 last:border-0 md:flex md:flex-col md:space-y-0 md:gap-y-3 md:rounded-xl md:border md:border-border md:bg-white md:p-4">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                                    <span>Visa Umrah</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-white px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                Dokumen visa umrah resmi jika sudah diterbitkan oleh instansi terkait.
                                            </p>

                                            <x-file-input max-size-kb="10240" label="Pilih Visa" input-label="Visa" error-key="members.*.visa_file" external-trigger="true" external-preview="true" @file-picker-clear="removeVisaFile(member, index)" ::id="'visa_input_' + index"
                                                   ::name="'members[' + index + '][visa_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleVisaFileSelect($event, member)" />

                                            <div x-show="!member.visaPreviewUrl" 
                                                 @click="document.getElementById('visa_input_' + index).click()"
                                                 class="md:mt-auto border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Visa</span>
                                                    <span class="text-[10.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.visaPreviewUrl" class="md:mt-auto space-y-2">
                                                <template x-if="!member.visaIsPdf">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                        <img :src="member.visaPreviewUrl" alt="Preview Visa" class="max-h-[150px] w-full object-contain">
                                                    </div>
                                                </template>
                                                <template x-if="member.visaIsPdf">
                                                    <div class="p-3 rounded-xl border border-border-strong bg-white flex items-center gap-2.5">
                                                        <div class="w-8 h-8 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                        <span class="text-xs font-semibold text-ink truncate" x-text="member.visaFileName || 'Visa Umrah (PDF)'"></span>
                                                    </div>
                                                </template>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">âœ“ Visa terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('visa_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-white text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeVisaFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.E: SERTIFIKAT VAKSIN MENINGITIS --}}
                                        <div class="space-y-3 border-b border-border pb-4 last:border-0 md:flex md:flex-col md:space-y-0 md:gap-y-3 md:rounded-xl md:border md:border-border md:bg-white md:p-4">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/></svg>
                                                    <span>Sertifikat Vaksin</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-white px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                Sertifikat atau kartu kuning (ICV) vaksinasi meningitis resmi.
                                            </p>

                                            <x-file-input max-size-kb="10240" label="Pilih Sertifikat Vaksin" input-label="Sertifikat Vaksin" error-key="members.*.vaccine_file" external-trigger="true" external-preview="true" @file-picker-clear="removeVaccineFile(member, index)" ::id="'vaccine_input_' + index"
                                                   ::name="'members[' + index + '][vaccine_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleVaccineFileSelect($event, member)" />

                                            <div x-show="!member.vaccinePreviewUrl" 
                                                 @click="document.getElementById('vaccine_input_' + index).click()"
                                                 class="md:mt-auto border-2 border-dashed border-border-strong hover:border-primary bg-white hover:bg-white rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Vaksin</span>
                                                    <span class="text-[10.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.vaccinePreviewUrl" class="md:mt-auto space-y-2">
                                                <template x-if="!member.vaccineIsPdf">
                                                    <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                        <img :src="member.vaccinePreviewUrl" alt="Preview Sertifikat Vaksin" class="max-h-[150px] w-full object-contain">
                                                    </div>
                                                </template>
                                                <template x-if="member.vaccineIsPdf">
                                                    <div class="p-3 rounded-xl border border-border-strong bg-white flex items-center gap-2.5">
                                                        <div class="w-8 h-8 rounded-lg bg-status-danger-bg text-status-danger flex items-center justify-center font-bold text-xs shrink-0">PDF</div>
                                                        <span class="text-xs font-semibold text-ink truncate" x-text="member.vaccineFileName || 'Sertifikat Vaksin (PDF)'"></span>
                                                    </div>
                                                </template>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">âœ“ Sertifikat terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('vaccine_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-white text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeVaccineFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    </div>
                                </div>

                            </div>
                        </template>
                    </div>

                </div>

                {{-- 3. Sticky Bottom Bar: Review & Submit (Marketplace Experience) --}}
                <div class="fixed sm:sticky bottom-0 sm:bottom-4 inset-x-0 sm:inset-x-auto z-40 bg-white/95 sm:bg-white backdrop-blur-md sm:backdrop-blur-none border-t sm:border border-border p-3.5 sm:p-6 rounded-t-2xl sm:rounded-2xl shadow-[0_-8px_25px_rgba(0,0,0,0.08)] sm:shadow-md" 
                     style="animation: fadeSlideUp 0.4s ease 0.2s both; margin: 0; padding-bottom: max(0.75rem, env(safe-area-inset-bottom, 0px));">
                    <div class="mx-auto flex max-w-6xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                        
                        <div class="min-w-0" x-show="selectedPackageId">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-wider text-text-muted font-bold block mb-0.5">Total Biaya Pendaftaran</span>
                            <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                <template x-if="calculateNormalTotalFormatted()">
                                    <span class="text-[11px] font-medium text-text-muted line-through" x-text="calculateNormalTotalFormatted()"></span>
                                </template>
                                <span class="text-lg sm:text-2xl lg:text-3xl font-extrabold text-primary truncate" x-text="calculateTotalFormatted()"></span>
                                <span class="text-[11px] sm:text-xs text-text-body shrink-0" x-text="'(' + members.length + ' Jamaah)'"></span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-text-body mt-0.5">
                                Pembayaran Uang Muka (DP) dilakukan setelah seluruh berkas diverifikasi.
                            </p>
                        </div>

                        <div class="min-w-0" x-show="!selectedPackageId">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-wider text-text-muted font-bold block mb-0.5">
                                Langkah <span x-text="currentStep"></span> dari 4
                            </span>
                            <p class="text-xs sm:text-sm font-bold text-ink">Pilih paket untuk melanjutkan</p>
                        </div>

                        <div class="flex w-full flex-wrap items-center justify-end gap-1.5 sm:w-auto sm:flex-nowrap sm:gap-3">
                            <button type="button" x-show="currentStep > 1" @click="prevStep()"
                                    class="inline-flex flex-1 items-center justify-center gap-1 sm:gap-2 px-2.5 sm:px-5 py-2.5 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-bold text-ink bg-white hover:border-primary active:scale-[0.98] transition-all cursor-pointer border border-border-strong whitespace-nowrap sm:flex-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                                <span>Kembali</span>
                            </button>

                            <button type="button" x-show="currentStep < 4" @click="nextStep()"
                                    class="inline-flex flex-1 items-center justify-center gap-1.5 sm:gap-2 px-4 sm:px-8 py-2.5 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md cursor-pointer sm:flex-none whitespace-nowrap">
                                <span>Lanjut</span>
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </button>

                            <button type="button" x-show="currentStep === 4"
                                    @click="openReviewModal()"
                                    class="inline-flex flex-1 items-center justify-center gap-1 sm:gap-2 px-2.5 sm:px-6 py-2.5 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-bold text-primary bg-white hover:bg-border active:scale-[0.98] transition-all cursor-pointer border border-border-strong whitespace-nowrap sm:flex-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Preview</span>
                            </button>

                            <button type="button" x-show="currentStep === 4"
                                    @click="openAgreementSubmitModal()"
                                    class="inline-flex flex-1 items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-8 py-2.5 sm:py-3.5 rounded-xl text-[11px] sm:text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md cursor-pointer sm:flex-none whitespace-nowrap">
                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                <span class="sm:hidden">Kirim</span>
                                <span class="hidden sm:inline">Kirim Pendaftaran</span>
                            </button>
                        </div>

                    </div>

                    <p x-show="stepWarning" x-text="stepWarning" class="mt-2 text-[11px] sm:text-xs font-semibold text-status-danger text-center sm:text-right"></p>
                </div>

                {{-- POPUP PERNYATAAN PERSETUJUAN SAAT MEMBUKA PENDAFTARAN BARU --}}
                <template x-teleport="body">
                <div x-show="showAgreementModal"
                     x-cloak
                     class="fixed inset-0 z-[100] overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div class="my-auto max-h-[90vh] overflow-y-auto bg-white rounded-2xl sm:rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl border border-border space-y-4 sm:space-y-5">
                        <div class="flex items-start gap-3 pb-3 border-b border-border">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-sage text-primary flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                            </div>
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-ink">Pernyataan Persetujuan</h2>
                                <p class="text-[11px] sm:text-xs text-text-body mt-0.5">Bacalah pernyataan berikut dengan saksama sebelum mendaftarkan jamaah.</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-sage/60 border border-border p-4 text-xs sm:text-sm leading-relaxed text-ink max-h-[45vh] overflow-y-auto">
                            Dengan ini saya akan menyerahkan dokumen serta pembiayaan 25% dari harga paket sebelum booking fee serta menyatakan akan turut dalam rombongan kafilah umrah/haji dan saya akan mematuhi semua ketentuan umum dalam perjalanan yang berlaku di dalam negeri maupun luar negeri, serta ketentuan umum dan kondisi paket umrah haji. Saya tidak akan melarikan diri dan akan ikut kembali pulang ke Indonesia sesuai dengan jadwal perjalanan umrah.
                        </div>

                        <label class="flex items-start gap-2.5 cursor-pointer select-none rounded-xl border border-border bg-white p-3">
                            <input type="checkbox" x-model="agreement" id="agreement-modal-checkbox"
                                   class="mt-0.5 rounded border-border-strong text-primary focus:ring-primary h-4 w-4 shrink-0">
                            <span class="text-[11px] sm:text-xs font-semibold text-ink">Saya telah membaca, memahami, dan menyetujui pernyataan persetujuan di atas.</span>
                        </label>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 pt-1">
                            <button type="button" @click="showAgreementModal = false"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-text-body bg-white hover:bg-paper border border-border-strong transition-all">
                                Batal
                            </button>
                            <button type="button"
                                    :disabled="!agreement"
                                    @click="confirmAgreementAndSubmit()"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span>Setuju &amp; Daftar</span>
                            </button>
                        </div>
                    </div>
                </div>
                </template>

                {{-- MODAL PREVIEW & RINGKASAN PENDAFTARAN --}}
                <template x-teleport="body">
                <div x-show="showReviewModal" 
                     x-cloak
                     class="fixed inset-0 z-[100] overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
                     @keydown.escape.window="showReviewModal = false">
                    
                    <div class="my-auto bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 sm:p-8 space-y-6 shadow-2xl border border-border"
                         @click.outside="showReviewModal = false">
                        
                        <div class="flex items-center justify-between pb-4 border-b border-border">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-white text-primary flex items-center justify-center font-bold">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-base sm:text-lg font-bold text-ink">Ringkasan Dokumen & Data Jamaah</h3>
                                    <p class="text-xs text-text-body">Pastikan foto dokumen dan data identitas telah cocok sebelum mengirim formulir.</p>
                                </div>
                            </div>
                            <button type="button" @click="showReviewModal = false" class="text-text-muted hover:text-text-body text-lg font-bold p-1">&times;</button>
                        </div>

                        {{-- Ringkasan Paket Terpilih --}}
                        <div class="p-4 rounded-2xl bg-white border border-border-strong flex items-center justify-between flex-wrap gap-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-text-body block">Paket Dipilih</span>
                                <h4 class="font-bold text-sm text-primary" x-text="getSelectedPackage()?.name || 'Paket Umrah'"></h4>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-text-body block">Total Estimasi</span>
                                <template x-if="calculateNormalTotalFormatted()">
                                    <span class="block text-[11px] font-medium text-text-muted line-through" x-text="calculateNormalTotalFormatted()"></span>
                                </template>
                                <span class="font-bold text-base text-primary" x-text="calculateTotalFormatted()"></span>
                            </div>
                        </div>

                        {{-- List Jamaah Review --}}
                        <div class="space-y-4">
                            <template x-for="(m, idx) in members" :key="m.uid">
                                <div class="p-4 rounded-2xl border border-border bg-white space-y-4">
                                    <div class="flex items-center justify-between border-b border-border pb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-bold" x-text="idx + 1"></span>
                                            <span class="font-bold text-xs sm:text-sm text-ink" x-text="m.name || ('Jamaah ' + (idx + 1))"></span>
                                            <span x-show="m.relationship" class="text-[10px] px-2 py-0.5 rounded-md bg-white text-primary font-semibold uppercase" x-text="m.relationship"></span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        {{-- Foto Preview Side --}}
                                        <div class="space-y-2.5">
                                            <span class="text-[10px] font-bold uppercase text-text-body">Preview Berkas Wajib (Kelompok A)</span>
                                            <div class="grid grid-cols-2 gap-2">
                                                {{-- Dokumen Identitas (KTP atau Akta/Ijazah) --}}
                                                <div class="rounded-xl border border-border-strong overflow-hidden bg-white p-2 text-center flex flex-col justify-between">
                                                    <div>
                                                        <span class="text-[9px] font-bold block text-text-body mb-1" x-text="m.has_ktp ? 'Foto KTP' : (m.selectedReplacement === 'IJAZAH' ? 'Ijazah' : 'Akta Kelahiran')"></span>
                                                        <template x-if="m.has_ktp">
                                                            <div>
                                                                <template x-if="m.ktpPreviewUrl">
                                                                    <img :src="m.ktpPreviewUrl" class="h-16 w-full object-contain mx-auto">
                                                                </template>
                                                                <template x-if="!m.ktpPreviewUrl">
                                                                    <div class="h-16 flex items-center justify-center text-[10px] text-status-danger font-semibold bg-status-danger-bg/50">Belum diunggah</div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                        <template x-if="!m.has_ktp">
                                                            <div>
                                                                <template x-if="m.selectedReplacement === 'AKTA_LAHIR'">
                                                                    <div>
                                                                        <template x-if="m.birthCertificatePreviewUrl && !m.birthCertificateIsPdf">
                                                                            <img :src="m.birthCertificatePreviewUrl" class="h-16 w-full object-contain mx-auto">
                                                                        </template>
                                                                        <template x-if="m.birthCertificatePreviewUrl && m.birthCertificateIsPdf">
                                                                            <div class="h-16 flex flex-col items-center justify-center bg-status-danger-bg rounded-lg">
                                                                                <span class="text-xs font-bold text-status-danger">PDF</span>
                                                                                <span class="text-[9px] text-text-body truncate max-w-[90px]" x-text="m.birthCertificateFileName || 'Akta'"></span>
                                                                            </div>
                                                                        </template>
                                                                        <template x-if="!m.birthCertificatePreviewUrl">
                                                                            <div class="h-16 flex items-center justify-center text-[10px] text-status-danger font-semibold bg-status-danger-bg/50">Belum diunggah</div>
                                                                        </template>
                                                                    </div>
                                                                </template>
                                                                <template x-if="m.selectedReplacement === 'IJAZAH'">
                                                                    <div>
                                                                        <template x-if="m.ijazahPreviewUrl && !m.ijazahIsPdf">
                                                                            <img :src="m.ijazahPreviewUrl" class="h-16 w-full object-contain mx-auto">
                                                                        </template>
                                                                        <template x-if="m.ijazahPreviewUrl && m.ijazahIsPdf">
                                                                            <div class="h-16 flex flex-col items-center justify-center bg-status-danger-bg rounded-lg">
                                                                                <span class="text-xs font-bold text-status-danger">PDF</span>
                                                                                <span class="text-[9px] text-text-body truncate max-w-[90px]" x-text="m.ijazahFileName || 'Ijazah'"></span>
                                                                            </div>
                                                                        </template>
                                                                        <template x-if="!m.ijazahPreviewUrl">
                                                                            <div class="h-16 flex items-center justify-center text-[10px] text-status-danger font-semibold bg-status-danger-bg/50">Belum diunggah</div>
                                                                        </template>
                                                                    </div>
                                                                </template>
                                                                <template x-if="!m.selectedReplacement">
                                                                    <div class="h-16 flex items-center justify-center text-[10px] text-status-warning font-semibold bg-status-warning-bg/50">Pilih Dokumen</div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>

                                                {{-- Foto Kartu Keluarga --}}
                                                <div class="rounded-xl border border-border-strong overflow-hidden bg-white p-2 text-center flex flex-col justify-between">
                                                    <div>
                                                        <span class="text-[9px] font-bold block text-text-body mb-1">Foto KK</span>
                                                        <template x-if="m.kkPreviewUrl">
                                                            <img :src="m.kkPreviewUrl" class="h-16 w-full object-contain mx-auto">
                                                        </template>
                                                        <template x-if="!m.kkPreviewUrl">
                                                            <div class="h-16 flex items-center justify-center text-[10px] text-status-danger font-semibold bg-status-danger-bg/50">Belum diunggah</div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Mini Badges Dokumen Tambahan (Kelompok B) --}}
                                            <div class="pt-2 border-t border-border">
                                                <span class="text-[10px] font-bold uppercase text-text-body block mb-1.5">Dokumen Keberangkatan (Kelompok B)</span>
                                                <div class="grid grid-cols-2 gap-1.5 text-[10px]">
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Paspor</span>
                                                        <span :class="m.passportPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.passportPreviewUrl ? 'âœ“ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Pas Foto</span>
                                                        <span :class="m.pasFotoPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.pasFotoPreviewUrl ? 'âœ“ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <template x-if="m.marital_status === 'menikah'">
                                                        <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                            <span class="text-text-body font-medium">Buku Nikah</span>
                                                            <span :class="m.marriageBookPreviewUrl ? 'text-status-success font-bold' : 'text-status-warning font-medium'" x-text="m.marriageBookPreviewUrl ? 'âœ“ Terunggah' : 'Belum'"></span>
                                                        </div>
                                                    </template>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Visa</span>
                                                        <span :class="m.visaPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.visaPreviewUrl ? 'âœ“ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Vaksin</span>
                                                        <span :class="m.vaccinePreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.vaccinePreviewUrl ? 'âœ“ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Data Teks Side --}}
                                        <div class="space-y-1.5 text-xs">
                                            <span class="text-[10px] font-bold uppercase text-text-body block">Data Identitas KTP</span>
                                            <div class="p-2.5 rounded-xl bg-white border border-border space-y-1">
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">NIK:</span>
                                                    <span class="font-mono font-bold" :class="m.nik && m.nik.length === 16 ? 'text-ink' : 'text-status-danger'" x-text="m.nik || 'Belum diisi'"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Tempat, Tgl Lahir:</span>
                                                    <span class="font-semibold text-ink" x-text="(m.birth_place || '-') + ', ' + (m.birth_date || '-')"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Jenis Kelamin:</span>
                                                    <span class="font-semibold text-ink" x-text="m.gender === 'laki-laki' ? 'Laki-laki' : (m.gender === 'perempuan' ? 'Perempuan' : '-')"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Status Pernikahan:</span>
                                                    <span class="font-semibold text-ink" x-text="m.marital_status === 'menikah' ? 'Menikah' : (m.marital_status === 'cerai_hidup' ? 'Cerai Hidup' : (m.marital_status === 'cerai_mati' ? 'Cerai Mati' : 'Belum Menikah'))"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">No. KK:</span>
                                                    <span class="font-mono font-bold" :class="m.no_kk && m.no_kk.length === 16 ? 'text-ink' : 'text-status-danger'" x-text="m.no_kk || 'Belum diisi'"></span>
                                                </div>
                                                <div class="flex justify-between" x-show="m.address">
                                                    <span class="text-text-body text-[11px]">Alamat:</span>
                                                    <span class="font-medium text-ink truncate max-w-[180px]" x-text="m.address"></span>
                                                </div>
                                                <div class="flex justify-between" x-show="m.no_passport">
                                                    <span class="text-text-body text-[11px]">Paspor:</span>
                                                    <span class="font-mono font-bold text-ink" x-text="m.no_passport"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Pendidikan Terakhir:</span>
                                                    <span class="font-semibold text-ink text-right" x-text="lastEducationLabels[m.last_education] || '-'"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Pekerjaan:</span>
                                                    <span class="font-semibold text-ink text-right" x-text="m.occupation === 'Lainnya' ? (m.occupation_other ? 'Lainnya: ' + m.occupation_other : 'Lainnya') : (m.occupation || '-')"></span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-text-body text-[11px]">Vaksin COVID-19:</span>
                                                    <span class="font-semibold text-ink text-right" x-text="covidVaccineLabels[m.covid_vaccine_dose] || '-'"></span>
                                                </div>
                                                <div class="flex justify-between gap-3">
                                                    <span class="text-text-body text-[11px] shrink-0">Kondisi Kesehatan:</span>
                                                    <span class="font-semibold text-ink text-right" x-text="(m.medical_conditions || []).map(c => medicalConditionLabels[c] || c).join(', ') || 'Tidak ada'"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Modal Footer --}}
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-border">
                            <button type="button" 
                                    @click="showReviewModal = false"
                                    class="px-5 py-2.5 rounded-xl border border-border-strong bg-white text-xs font-bold text-ink hover:border-primary cursor-pointer">
                                âœï¸ Koreksi / Edit Data
                            </button>
                            <button type="button" 
                                    @click="submitDirectly()"
                                    class="px-7 py-2.5 rounded-xl bg-primary text-white text-xs font-bold hover:bg-primary-hover active:scale-[0.98] shadow-md cursor-pointer">
                                âœ“ Konfirmasi & Kirim Sekarang
                            </button>
                        </div>

                    </div>
                </div>
                </template>

            </form>

        </div>
    </section>

    @push('scripts')
    @vite(['resources/js/ocr.js'])
    <script>
        function registrationForm(packagesList, initialPackageId, initialVariantId, initialRoomType, userName, registrationMode = 'jamaah', initialPjEmail = '', initialPjPhone = '') {
            return {
                packages: packagesList,
                registrationMode: registrationMode,
                pjEmail: initialPjEmail || '',
                pjPhone: initialPjPhone || '',
                selectedPackageId: initialPackageId,
                selectedVariantId: initialVariantId,
                selectedRoomType: initialRoomType || 'quad',
                showReviewModal: false,
                showAgreementModal: false,
                showPackageDetail: false,
                detailPackageId: null,
                currentStep: {{ $errors->has('referral_code') && !$errors->has('package_id') ? 4 : 'initialPackageId ? 2 : 1' }},
                stepWarning: '',
                agreement: false,
                lastEducationLabels: @js(\App\Models\RegistrationMember::LAST_EDUCATION_OPTIONS),
                medicalConditionLabels: @js(\App\Models\RegistrationMember::MEDICAL_CONDITION_OPTIONS),
                covidVaccineLabels: @js(\App\Models\RegistrationMember::COVID_VACCINE_DOSE_OPTIONS),

                init() {
                    const currentPkg = this.getSelectedPackage();
                    if (currentPkg && currentPkg.variants && currentPkg.variants.length > 0) {
                        if (!this.selectedVariantId || !currentPkg.variants.some(v => v.id == this.selectedVariantId)) {
                            this.selectedVariantId = currentPkg.variants[0].id;
                        }
                    }
                    this.ensureActiveRoomType();
                },

                get currentVariants() {
                    const pkg = this.getSelectedPackage();
                    return (pkg && pkg.variants) ? pkg.variants : [];
                },

                get detailPackage() {
                    return this.packages.find(p => p.id == this.detailPackageId) || null;
                },

                get currentVariant() {
                    return this.currentVariants.find(v => v.id == this.selectedVariantId) || null;
                },

                get currentPrices() {
                    const variant = this.currentVariant;
                    return (variant && variant.prices) ? variant.prices.filter(p => p.is_active && (parseFloat(p.normal_price) > 0 || parseFloat(p.promo_price) > 0)) : [];
                },

                ensureActiveRoomType() {
                    const prices = this.currentPrices;
                    if (prices.length > 0) {
                        if (!prices.some(p => p.room_type === this.selectedRoomType)) {
                            this.selectedRoomType = prices[0].room_type;
                        }
                    }
                },

                onPackageChange() {
                    this.stepWarning = '';
                    const pkg = this.getSelectedPackage();
                    if (pkg && pkg.variants && pkg.variants.length > 0) {
                        this.selectedVariantId = pkg.variants[0].id;
                        this.ensureActiveRoomType();
                    } else {
                        this.selectedVariantId = null;
                    }
                },

                onVariantChange() {
                    this.ensureActiveRoomType();
                },

                getPackageStartingPrice(pkg) {
                    if (pkg.variants && pkg.variants.length > 0) {
                        const lowest = pkg.variants.reduce((min, v) => {
                            const p = parseFloat(v.lowest_price) || 0;
                            return (p > 0 && (min === 0 || p < min)) ? p : min;
                        }, 0);
                        return lowest > 0 ? 'Rp ' + lowest.toLocaleString('id-ID') : '-';
                    }
                    return 'Rp ' + (parseFloat(pkg.price) || 0).toLocaleString('id-ID');
                },

                /**
                 * Harga normal (sebelum promo) yang berpasangan dengan harga
                 * efektif terendah, untuk ditampilkan sebagai harga coret.
                 */
                getPackageNormalPrice(pkg) {
                    if (!pkg || !pkg.variants || pkg.variants.length === 0) return null;

                    let bestNormal = null;
                    let bestEffective = null;

                    pkg.variants.forEach(v => {
                        (v.prices || []).forEach(p => {
                            const normal = parseFloat(p.normal_price) || 0;
                            const effective = parseFloat(p.promo_price) > 0 ? parseFloat(p.promo_price) : normal;
                            if (effective > 0 && (bestEffective === null || effective < bestEffective)) {
                                bestEffective = effective;
                                bestNormal = normal;
                            }
                        });
                    });

                    if (!bestNormal || !bestEffective || bestNormal <= bestEffective) return null;
                    return 'Rp ' + bestNormal.toLocaleString('id-ID');
                },

                getVariantNormalPrice(v) {
                    if (!v || !v.prices || v.prices.length === 0) return null;

                    let bestNormal = null;
                    let bestEffective = null;

                    v.prices.forEach(p => {
                        const normal = parseFloat(p.normal_price) || 0;
                        const effective = parseFloat(p.promo_price) > 0 ? parseFloat(p.promo_price) : normal;
                        if (effective > 0 && (bestEffective === null || effective < bestEffective)) {
                            bestEffective = effective;
                            bestNormal = normal;
                        }
                    });

                    if (!bestNormal || !bestEffective || bestNormal <= bestEffective) return null;
                    return 'Rp ' + bestNormal.toLocaleString('id-ID');
                },

                getPricePerPerson() {
                    const variant = this.currentVariant;
                    if (variant && variant.prices && variant.prices.length > 0) {
                        const priceObj = variant.prices.find(p => p.room_type === this.selectedRoomType && p.is_active);
                        if (priceObj) {
                            return parseFloat(priceObj.promo_price || priceObj.normal_price) || 0;
                        }
                        return parseFloat(variant.lowest_price) || 0;
                    }
                    const pkg = this.getSelectedPackage();
                    return pkg ? (parseFloat(pkg.price) || 0) : 0;
                },

                getNormalPricePerPerson() {
                    const variant = this.currentVariant;
                    if (variant && variant.prices && variant.prices.length > 0) {
                        const priceObj = variant.prices.find(p => p.room_type === this.selectedRoomType && p.is_active);
                        if (priceObj) {
                            return parseFloat(priceObj.normal_price) || 0;
                        }
                    }
                    return this.getPricePerPerson();
                },

                calculateNormalTotalFormatted() {
                    const normal = this.getNormalPricePerPerson();
                    const effective = this.getPricePerPerson();
                    if (!normal || !effective || normal <= effective) return null;
                    return 'Rp ' + (normal * this.members.length).toLocaleString('id-ID');
                },

                members: [
                    {
                        uid: Date.now(),
                        name: userName,
                        relationship: 'diri_sendiri',
                        marital_status: 'belum_menikah',
                        last_education: '',
                        occupation: '',
                        occupation_other: '',
                        medical_conditions: [],
                        covid_vaccine_dose: '',
                        has_ktp: true,
                        selectedReplacement: '',
                        previousChoice: '',
                        birth_place: '{{ addslashes(auth()->user()->birth_place ?? '') }}',
                        birth_date: '{{ auth()->user()->birth_date ? auth()->user()->birth_date->format('Y-m-d') : '' }}',
                        gender: '{{ auth()->user()->gender ?? '' }}',
                        address: '{{ addslashes(auth()->user()->address ?? '') }}',
                        nik: '',
                        no_kk: '',
                        no_passport: '',
                        ktpPreviewUrl: null,
                        kkPreviewUrl: null,
                        passportPreviewUrl: null,
                        passportIsPdf: false,
                        passportFileName: '',
                        marriageBookPreviewUrl: null,
                        marriageBookIsPdf: false,
                        marriageBookFileName: '',
                        birthCertificatePreviewUrl: null,
                        birthCertificateIsPdf: false,
                        birthCertificateFileName: '',
                        ijazahPreviewUrl: null,
                        ijazahIsPdf: false,
                        ijazahFileName: '',
                        pasFotoPreviewUrl: null,
                        visaPreviewUrl: null,
                        visaIsPdf: false,
                        visaFileName: '',
                        vaccinePreviewUrl: null,
                        vaccineIsPdf: false,
                        vaccineFileName: '',
                        ocrKtpStatus: 'idle',
                        ocrKtpMessage: '',
                        ocrKtpProgress: 0,
                        ocrKkStatus: 'idle',
                        ocrKkMessage: '',
                        ocrKkProgress: 0,
                        ocrPassportStatus: 'idle',
                        ocrPassportMessage: '',
                        kkRawText: '',
                        nikCrossCheckStatus: 'none',
                    }
                ],
                addMember() {
                    this.members.push({
                        uid: Date.now() + Math.random(),
                        name: '',
                        relationship: 'istri',
                        marital_status: 'menikah',
                        last_education: '',
                        occupation: '',
                        occupation_other: '',
                        medical_conditions: [],
                        covid_vaccine_dose: '',
                        has_ktp: true,
                        selectedReplacement: '',
                        previousChoice: '',
                        birth_place: '',
                        birth_date: '',
                        gender: '',
                        address: '',
                        nik: '',
                        no_kk: '',
                        no_passport: '',
                        ktpPreviewUrl: null,
                        kkPreviewUrl: null,
                        passportPreviewUrl: null,
                        passportIsPdf: false,
                        passportFileName: '',
                        marriageBookPreviewUrl: null,
                        marriageBookIsPdf: false,
                        marriageBookFileName: '',
                        birthCertificatePreviewUrl: null,
                        birthCertificateIsPdf: false,
                        birthCertificateFileName: '',
                        ijazahPreviewUrl: null,
                        ijazahIsPdf: false,
                        ijazahFileName: '',
                        pasFotoPreviewUrl: null,
                        visaPreviewUrl: null,
                        visaIsPdf: false,
                        visaFileName: '',
                        vaccinePreviewUrl: null,
                        vaccineIsPdf: false,
                        vaccineFileName: '',
                        ocrKtpStatus: 'idle',
                        ocrKtpMessage: '',
                        ocrKtpProgress: 0,
                        ocrKkStatus: 'idle',
                        ocrKkMessage: '',
                        ocrKkProgress: 0,
                        ocrPassportStatus: 'idle',
                        ocrPassportMessage: '',
                        kkRawText: '',
                        nikCrossCheckStatus: 'none',
                    });
                },
                removeMember(index) {
                    if (this.members.length > 1) {
                        this.members.splice(index, 1);
                    }
                },
                getSelectedPackage() {
                    return this.packages.find(p => p.id == this.selectedPackageId);
                },
                calculateTotal() {
                    return this.getPricePerPerson() * this.members.length;
                },
                calculateTotalFormatted() {
                    const total = this.calculateTotal();
                    return 'Rp ' + total.toLocaleString('id-ID');
                },

                nextStep() {
                    this.stepWarning = '';

                    if (this.currentStep === 1 && !this.selectedPackageId) {
                        this.stepWarning = 'Silakan pilih paket terlebih dahulu.';
                        return;
                    }

                    if (this.currentStep === 2) {
                        if (this.currentVariants.length > 0 && !this.selectedVariantId) {
                            this.stepWarning = 'Silakan pilih sub-paket / varian terlebih dahulu.';
                            return;
                        }
                        if (this.currentPrices.length > 0 && !this.selectedRoomType) {
                            this.stepWarning = 'Silakan pilih tipe kamar terlebih dahulu.';
                            return;
                        }
                    }

                    if (this.currentStep === 3 && this.members.length < 1) {
                        this.stepWarning = 'Jumlah jamaah minimal 1 orang.';
                        return;
                    }

                    if (this.currentStep < 4) {
                        this.currentStep++;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                prevStep() {
                    this.stepWarning = '';
                    if (this.currentStep > 1) {
                        this.currentStep--;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                openReviewModal() {
                    this.showReviewModal = true;
                },

                openPackageDetail(id) {
                    this.detailPackageId = id;
                    this.showPackageDetail = true;
                },

                openAgreementSubmitModal() {
                    this.stepWarning = '';
                    this.showAgreementModal = true;
                },

                confirmAgreementAndSubmit() {
                    this.agreement = true;
                    this.showAgreementModal = false;
                    this.showReviewModal = false;
                    this.$nextTick(() => {
                        const form = document.getElementById('registrationFormElement');
                        if (form) form.requestSubmit();
                    });
                },

                submitDirectly() {
                    this.showReviewModal = false;
                    this.openAgreementSubmitModal();
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // KTP & REPLACEMENT TOGGLE
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                toggleMemberHasKtp(member, checked) {
                    member.has_ktp = !checked;
                    if (!member.has_ktp && !member.selectedReplacement) {
                        member.selectedReplacement = 'AKTA_LAHIR';
                        member.previousChoice = 'AKTA_LAHIR';
                    }
                },

                changeMemberReplacement(member, newVal) {
                    const hadUploaded = (member.previousChoice === 'AKTA_LAHIR' && member.birthCertificatePreviewUrl) ||
                                        (member.previousChoice === 'IJAZAH' && member.ijazahPreviewUrl);

                    if (hadUploaded && member.previousChoice && newVal !== member.previousChoice && newVal !== '') {
                        if (confirm('Perhatian: Anda sudah memilih berkas untuk dokumen pengganti sebelumnya. Jika mengganti pilihan, dokumen baru ini yang akan diproses. Apakah Anda yakin ingin mengganti?')) {
                            member.previousChoice = newVal;
                            member.selectedReplacement = newVal;
                        } else {
                            member.selectedReplacement = member.previousChoice;
                        }
                    } else {
                        member.previousChoice = newVal;
                        member.selectedReplacement = newVal;
                    }
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // KTP PREVIEW & OCR HANDLER
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                async handleKtpFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;

                    // 1. Create instant preview URL
                    member.ktpPreviewUrl = URL.createObjectURL(file);

                    member.ocrKtpStatus = 'scanning';
                    member.ocrKtpProgress = 10;
                    member.ocrKtpMessage = 'Sedang memeriksa kualitas & membaca data KTP...';

                    try {
                        if (window.OcrScanner && window.OcrScanner.scanDocument) {
                            const res = await window.OcrScanner.scanDocument(file, 'ktp', (progress) => {
                                member.ocrKtpProgress = progress;
                                member.ocrKtpMessage = `Membaca data KTP... (${progress}%)`;
                            });

                            if (res.success && res.data) {
                                let foundCount = 0;

                                // Auto-fill NIK if extracted exactly
                                if (res.data.nik && /^[0-9]{16}$/.test(res.data.nik)) {
                                    member.nik = res.data.nik;
                                    foundCount++;
                                }

                                // Auto-fill Nama
                                if (res.data.name) {
                                    member.name = res.data.name;
                                    foundCount++;
                                }

                                // Auto-fill Tempat Lahir
                                if (res.data.birth_place) {
                                    member.birth_place = res.data.birth_place;
                                    foundCount++;
                                }

                                // Auto-fill Tanggal Lahir
                                if (res.data.birth_date) {
                                    member.birth_date = res.data.birth_date;
                                    foundCount++;
                                }

                                // Auto-fill Jenis Kelamin
                                if (res.data.gender) {
                                    member.gender = res.data.gender;
                                    foundCount++;
                                }

                                // Auto-fill Alamat
                                if (res.data.address) {
                                    member.address = res.data.address;
                                    foundCount++;
                                }

                                // Quality warning check
                                if (res.quality && !res.quality.isAcceptable && res.quality.warning) {
                                    member.ocrKtpStatus = 'quality_warning';
                                    member.ocrKtpMessage = `âš  ${res.quality.warning} Mohon cocokkan NIK dan Nama Anda dengan teliti.`;
                                } else if (foundCount > 0) {
                                    member.ocrKtpStatus = 'success';
                                    member.ocrKtpMessage = `âœ“ Data KTP berhasil dibaca (${foundCount} kolom terisi otomatis). Silakan periksa atau koreksi jika diperlukan.`;
                                } else {
                                    member.ocrKtpStatus = 'warning';
                                    member.ocrKtpMessage = 'âš  NIK atau Nama belum terbaca dengan yakin. Silakan masukkan NIK 16 digit secara manual.';
                                }

                                this.checkNikCrossMatch(member);
                            } else {
                                member.ocrKtpStatus = 'warning';
                                member.ocrKtpMessage = 'âš  Gagal membaca KTP otomatis. Silakan masukkan data secara manual.';
                            }
                        }
                    } catch (err) {
                        console.error('KTP OCR Error:', err);
                        member.ocrKtpStatus = 'warning';
                        member.ocrKtpMessage = 'âš  Gagal memproses OCR KTP. Silakan isi data secara manual.';
                    }
                },

                removeKtpFile(member, index) {
                    member.ktpPreviewUrl = null;
                    member.ocrKtpStatus = 'idle';
                    member.ocrKtpMessage = '';
                    const el = document.getElementById('ktp_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // KK PREVIEW & OCR HANDLER
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                async handleKkFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;

                    member.kkPreviewUrl = URL.createObjectURL(file);

                    member.ocrKkStatus = 'scanning';
                    member.ocrKkProgress = 10;
                    member.ocrKkMessage = 'Sedang membaca dokumen Kartu Keluarga...';

                    try {
                        if (window.OcrScanner && window.OcrScanner.scanDocument) {
                            const res = await window.OcrScanner.scanDocument(file, 'kk', (progress) => {
                                member.ocrKkProgress = progress;
                                member.ocrKkMessage = `Membaca No. KK... (${progress}%)`;
                            });

                            if (res.success && res.data) {
                                if (res.data.no_kk && /^[0-9]{16}$/.test(res.data.no_kk)) {
                                    member.no_kk = res.data.no_kk;
                                    member.ocrKkStatus = 'success';
                                    member.ocrKkMessage = `âœ“ No. KK berhasil dibaca otomatis (${res.data.no_kk}). Silakan periksa atau koreksi jika diperlukan.`;
                                } else {
                                    member.ocrKkStatus = 'warning';
                                    member.ocrKkMessage = 'âš  No. KK belum terbaca dengan yakin. Silakan masukkan No. KK 16 digit secara manual.';
                                }

                                member.kkRawText = res.data.raw_text || '';
                                this.checkNikCrossMatch(member);
                            }
                        }
                    } catch (err) {
                        console.error('KK OCR Error:', err);
                        member.ocrKkStatus = 'warning';
                        member.ocrKkMessage = 'âš  Gagal memproses OCR KK. Silakan isi No. KK secara manual.';
                    }
                },

                removeKkFile(member, index) {
                    member.kkPreviewUrl = null;
                    member.ocrKkStatus = 'idle';
                    member.ocrKkMessage = '';
                    member.kkRawText = '';
                    member.nikCrossCheckStatus = 'none';
                    const el = document.getElementById('kk_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                checkNikCrossMatch(member) {
                    if (member.nik && member.nik.length === 16 && member.kkRawText && window.OcrScanner) {
                        const match = window.OcrScanner.crossCheckNik(member.nik, member.kkRawText);
                        member.nikCrossCheckStatus = match;
                    } else {
                        member.nikCrossCheckStatus = 'none';
                    }
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // PASSPORT PREVIEW & OCR HANDLER
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                async handlePassportFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;

                    member.passportIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.passportFileName = file.name;
                    member.passportPreviewUrl = URL.createObjectURL(file);

                    if (member.passportIsPdf) {
                        member.ocrPassportStatus = 'idle';
                        return;
                    }

                    member.ocrPassportStatus = 'scanning';
                    member.ocrPassportMessage = 'Sedang membaca dokumen Paspor...';

                    try {
                        if (window.OcrScanner && window.OcrScanner.scanDocument) {
                            const res = await window.OcrScanner.scanDocument(file, 'passport', (progress) => {
                                member.ocrPassportMessage = `Membaca Paspor... (${progress}%)`;
                            });

                            if (res.success && res.data && res.data.no_passport) {
                                member.no_passport = res.data.no_passport;
                                member.ocrPassportStatus = 'success';
                                member.ocrPassportMessage = `âœ“ No. Paspor berhasil dibaca otomatis (${res.data.no_passport}).`;
                            } else {
                                member.ocrPassportStatus = 'idle';
                            }
                        }
                    } catch (err) {
                        console.error('Passport OCR Error:', err);
                        member.ocrPassportStatus = 'idle';
                    }
                },

                removePassportFile(member, index) {
                    member.passportPreviewUrl = null;
                    member.passportIsPdf = false;
                    member.passportFileName = '';
                    member.ocrPassportStatus = 'idle';
                    member.ocrPassportMessage = '';
                    const el = document.getElementById('passport_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // AKTA LAHIR & IJAZAH HANDLERS
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                handleBirthCertificateFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.birthCertificateIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.birthCertificateFileName = file.name;
                    member.birthCertificatePreviewUrl = URL.createObjectURL(file);
                },

                removeBirthCertificateFile(member, index) {
                    member.birthCertificatePreviewUrl = null;
                    member.birthCertificateIsPdf = false;
                    member.birthCertificateFileName = '';
                    const el = document.getElementById('birth_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                handleIjazahFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.ijazahIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.ijazahFileName = file.name;
                    member.ijazahPreviewUrl = URL.createObjectURL(file);
                },

                removeIjazahFile(member, index) {
                    member.ijazahPreviewUrl = null;
                    member.ijazahIsPdf = false;
                    member.ijazahFileName = '';
                    const el = document.getElementById('ijazah_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                // KELOMPOK B: PAS FOTO, BUKU NIKAH, VISA, VAKSIN
                // â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

                handlePasFotoFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.pasFotoPreviewUrl = URL.createObjectURL(file);
                },

                removePasFotoFile(member, index) {
                    member.pasFotoPreviewUrl = null;
                    const el = document.getElementById('pas_foto_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                handleMarriageBookFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.marriageBookIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.marriageBookFileName = file.name;
                    member.marriageBookPreviewUrl = URL.createObjectURL(file);
                },

                removeMarriageBookFile(member, index) {
                    member.marriageBookPreviewUrl = null;
                    member.marriageBookIsPdf = false;
                    member.marriageBookFileName = '';
                    const el = document.getElementById('marriage_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                handleVisaFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.visaIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.visaFileName = file.name;
                    member.visaPreviewUrl = URL.createObjectURL(file);
                },

                removeVisaFile(member, index) {
                    member.visaPreviewUrl = null;
                    member.visaIsPdf = false;
                    member.visaFileName = '';
                    const el = document.getElementById('visa_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },

                handleVaccineFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.vaccineIsPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                    member.vaccineFileName = file.name;
                    member.vaccinePreviewUrl = URL.createObjectURL(file);
                },

                removeVaccineFile(member, index) {
                    member.vaccinePreviewUrl = null;
                    member.vaccineIsPdf = false;
                    member.vaccineFileName = '';
                    const el = document.getElementById('vaccine_input_' + index);
                    if (el) { el.value = ''; window.refreshFilePicker(el); }
                },
            }
        }
    </script>
    @endpush
