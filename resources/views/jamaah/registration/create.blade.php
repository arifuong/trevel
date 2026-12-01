<x-layouts.jamaah title="Pendaftaran Paket - PT. Zein Internasional">
    
    <section class="py-8 sm:py-12 bg-[#F3F6F1] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Mobile Header: Marketplace Style (< Kembali  Pendaftaran Paket) --}}
            <div class="lg:hidden flex items-center justify-between gap-3 pb-2 -mt-2">
                <a href="{{ $selectedPackage ? route('paket.detail', $selectedPackage->slug) : route('paket') }}" 
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-primary bg-white px-3 py-2 rounded-xl border border-border shadow-2xs active:scale-95 transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    <span>Kembali</span>
                </a>
                <h1 class="text-base font-bold text-ink tracking-tight">Pendaftaran Paket</h1>
                <div class="w-16"></div>
            </div>

            {{-- Desktop Header: Breadcrumb & Title --}}
            <div class="hidden lg:block">
                <nav class="flex items-center gap-2 text-xs text-text-body mb-3">
                    <a href="{{ route('jamaah.dashboard') }}" class="hover:text-primary transition-colors">Beranda</a>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('paket') }}" class="hover:text-primary transition-colors">Katalog Paket</a>
                    @if($selectedPackage)
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <a href="{{ route('paket.detail', $selectedPackage->slug) }}" class="hover:text-primary transition-colors">{{ $selectedPackage->name }}</a>
                    @endif
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-ink font-medium">Form Pendaftaran Paket</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">Formulir Pendaftaran Umrah & Haji</h1>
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
                  action="{{ route('jamaah.registration.store') }}" 
                  enctype="multipart/form-data"
                  x-data="registrationForm({{ Js::from($packages) }}, {{ $selectedPackage->id ?? ($packages->first()->id ?? 1) }}, {{ $selectedVariantId ? (int)$selectedVariantId : 'null' }}, '{{ $selectedRoomType ?? 'quad' }}', '{{ addslashes(auth()->user()->name) }}')"
                  class="space-y-6 sm:space-y-8">
                @csrf

                {{-- ═══════════════════════════════════════════════════════════════
                     A. PAKET YANG DIPILIH (Marketplace Card Experience)
                     ═══════════════════════════════════════════════════════════════ --}}
                <div class="bg-white rounded-2xl sm:rounded-2xl border border-border p-5 sm:p-7 shadow-xs space-y-4" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                    <div class="flex items-center justify-between pb-3 border-b border-border">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl bg-sage text-primary flex items-center justify-center font-bold text-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                            </div>
                            <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-ink">
                                Paket yang Dipilih
                            </span>
                        </div>
                        <button type="button" 
                                @click="showAllPackages = !showAllPackages" 
                                class="text-xs font-bold text-primary hover:text-primary-hover inline-flex items-center gap-1.5 py-1 px-2.5 rounded-lg bg-sage hover:bg-border transition-all cursor-pointer">
                            <span x-text="showAllPackages ? 'Tutup Pilihan' : 'Ganti Paket Lain'"></span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showAllPackages ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                    </div>

                    {{-- Selected Package Hero Preview --}}
                    <template x-if="getSelectedPackage()">
                        <div class="flex flex-col sm:flex-row gap-4 sm:items-center">
                            <template x-if="getSelectedPackage()?.thumbnail">
                                <img :src="getSelectedPackage().thumbnail" :alt="getSelectedPackage().name" class="w-full sm:w-36 h-28 object-cover rounded-2xl border border-border-strong shrink-0">
                            </template>
                            <div class="flex-1 min-w-0 space-y-1.5">
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary/10 text-primary uppercase tracking-wider"
                                      x-text="getSelectedPackage()?.type ? getSelectedPackage().type.toUpperCase() : 'UMRAH'"></span>
                                <h3 class="text-base sm:text-lg font-bold text-ink tracking-tight leading-snug" x-text="getSelectedPackage()?.name"></h3>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-body">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span x-text="getSelectedPackage()?.duration ? getSelectedPackage().duration + ' Hari' : '-'"></span>
                                    </span>
                                    <span class="text-text-muted">•</span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        <span x-text="getSelectedPackage()?.departure_date_formatted || getSelectedPackage()?.departure_date || 'Segera Diumumkan'"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="text-left sm:text-right pt-2 sm:pt-0 border-t sm:border-t-0 border-border shrink-0">
                                <span class="text-[10px] uppercase font-bold text-text-body block">Harga Mulai Dari</span>
                                <span class="font-sans font-extrabold text-lg sm:text-xl text-primary block" x-text="getPackageStartingPrice(getSelectedPackage())"></span>
                                <span class="text-[10px] text-text-body">Per Jamaah</span>
                            </div>
                        </div>
                    </template>

                    {{-- Option to Switch Package Grid --}}
                    <div x-show="showAllPackages" x-transition class="pt-4 border-t border-border space-y-3">
                        <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-2">
                            Pilih Paket Ibadah Lainnya <span class="text-status-danger">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                            <template x-for="pkg in packages" :key="pkg.id">
                                <label class="relative flex flex-col p-3.5 rounded-2xl border transition-all cursor-pointer select-none"
                                       :class="selectedPackageId == pkg.id ? 'border-primary bg-sage/60 ring-2 ring-primary/20 shadow-xs' : 'border-border bg-white hover:border-primary/40'">
                                    <div class="flex items-start justify-between gap-2 mb-1.5">
                                        <div>
                                            <span class="inline-block text-[9px] font-bold px-1.5 py-0.5 rounded-full bg-primary/10 text-primary uppercase tracking-wider mb-0.5" x-text="pkg.duration ? pkg.duration + ' Hari' : 'Paket Umrah'"></span>
                                            <h4 class="font-bold text-xs sm:text-sm text-ink" x-text="pkg.name"></h4>
                                        </div>
                                        <input type="radio" name="package_id" :value="pkg.id" x-model="selectedPackageId" @change="onPackageChange()" class="mt-1 text-primary focus:ring-primary">
                                    </div>
                                    <div class="mt-auto pt-2 border-t border-border/60 flex items-baseline justify-between text-xs">
                                        <span class="text-[10px] text-text-body">Mulai dari</span>
                                        <span class="font-bold text-xs sm:text-sm text-primary" x-text="getPackageStartingPrice(pkg)"></span>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════════════════════════
                     B. DATA PEMESAN / PENANGGUNG JAWAB (Auto-filled from auth profile)
                     ═══════════════════════════════════════════════════════════════ --}}
                <div class="bg-white rounded-2xl sm:rounded-2xl border border-border p-5 sm:p-7 shadow-xs space-y-4" style="animation: fadeSlideUp 0.4s ease 0.08s both">
                    <div class="flex items-center justify-between pb-3 border-b border-border">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl bg-sage text-primary flex items-center justify-center font-bold text-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                            <div>
                                <h2 class="text-sm sm:text-base font-bold text-ink">Data Jamaah Pemesan (Penanggung Jawab)</h2>
                                <p class="text-[11px] text-text-body">Data akun Anda otomatis terisi sebagai kontak penanggung jawab pemesanan.</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-status-success bg-status-success-bg px-2.5 py-0.5 rounded-full border border-status-success-border">
                            Akun Terverifikasi
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="bg-paper rounded-xl p-3 border border-border">
                            <span class="text-[10px] font-semibold text-text-body block mb-0.5">Nama Lengkap</span>
                            <span class="font-bold text-ink block truncate">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="bg-paper rounded-xl p-3 border border-border">
                            <span class="text-[10px] font-semibold text-text-body block mb-0.5">Alamat Email</span>
                            <span class="font-bold text-ink block truncate">{{ auth()->user()->email }}</span>
                        </div>
                        <div class="bg-paper rounded-xl p-3 border border-border">
                            <span class="text-[10px] font-semibold text-text-body block mb-0.5">Nomor Telepon / WhatsApp</span>
                            <span class="font-bold text-ink block truncate">{{ auth()->user()->phone_formatted ?? auth()->user()->phone }}</span>
                        </div>
                    </div>
                </div>

                {{-- ═══════════════════════════════════════════════════════════════
                     C. DETAIL PENDAFTARAN (Sub-Paket & Tipe Kamar)
                     ═══════════════════════════════════════════════════════════════ --}}
                <div x-show="currentVariants.length > 0" class="bg-white rounded-2xl sm:rounded-2xl border border-border p-5 sm:p-7 shadow-xs space-y-6" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-border">
                        <div class="w-7 h-7 rounded-xl bg-sage text-primary flex items-center justify-center font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-ink">Pilihan Layanan & Tipe Kamar</h2>
                            <p class="text-[11px] text-text-body">Pilih sub-paket varian dan tipe kamar hotel sesuai kebutuhan Anda</p>
                        </div>
                    </div>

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
                                       :class="selectedVariantId == v.id ? 'border-primary bg-sage ring-2 ring-primary/20' : 'border-border bg-white hover:border-border-strong'">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-bold text-sm text-ink" x-text="v.name"></span>
                                        <input type="radio" name="package_variant_id" :value="v.id" x-model="selectedVariantId" @change="onVariantChange()" class="text-primary focus:ring-primary">
                                    </div>
                                    <div class="text-[11px] text-text-body mb-0.5">Mulai dari</div>
                                    <div class="font-bold text-sm text-primary" x-text="v.lowest_price_formatted || '-'"></div>
                                    <div class="mt-2 pt-2 border-t border-border/60 text-[10px] text-text-body flex justify-between">
                                        <span x-text="v.hotel_makkah_name || 'Hotel Bintang 4/5'"></span>
                                        <span class="font-bold" x-text="(v.remaining_quota !== undefined ? v.remaining_quota : v.quota) + ' Kursi Tersisa'"></span>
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
                                               :class="selectedRoomType == p.room_type ? 'border-primary bg-sage ring-2 ring-primary/20' : 'border-border bg-white hover:border-border-strong'">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-bold text-sm text-ink" x-text="p.room_label || ucfirst(p.room_type)"></span>
                                                <input type="radio" name="room_type" :value="p.room_type" x-model="selectedRoomType" class="text-primary focus:ring-primary">
                                            </div>
                                            <div class="text-[11px] text-text-body mb-0.5">Biaya per Jamaah</div>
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
                <div class="bg-white rounded-2xl border border-border p-6 sm:p-8 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.15s both">
                    <div class="flex items-center justify-between flex-wrap gap-4 mb-6 pb-4 border-b border-border">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs">2</div>
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-ink">Data Jamaah & Berkas Dokumen</h2>
                                <p class="text-[11px] text-text-body">Unggah berkas untuk mengisi data secara otomatis dan tinjau foto preview sebelum mengirim.</p>
                            </div>
                        </div>
                        <button type="button" @click="addMember()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all cursor-pointer shadow-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>+ Tambah Anggota Keluarga</span>
                        </button>
                    </div>

                    {{-- Stepper Jumlah Jamaah (Marketplace Style: [-] X Jamaah [+]) --}}
                    <div class="flex items-center justify-between bg-paper p-3.5 sm:p-4 rounded-2xl border border-border mb-6 shadow-2xs">
                        <div>
                            <span class="text-xs sm:text-sm font-bold text-ink block">Jumlah Jamaah</span>
                            <span class="text-[11px] text-text-body block">Termasuk jamaah utama (pemesan) dan anggota keluarga yang didaftarkan</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white rounded-xl border border-border-strong p-1 shadow-2xs shrink-0">
                            <button type="button" 
                                    @click="if(members.length > 1) removeMember(members.length - 1)" 
                                    :disabled="members.length <= 1"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-base text-primary hover:bg-sage disabled:opacity-30 disabled:cursor-not-allowed transition-all"
                                    aria-label="Kurangi Jamaah">
                                &minus;
                            </button>
                            <span class="w-8 text-center font-bold text-sm text-ink" x-text="members.length"></span>
                            <button type="button" 
                                    @click="addMember()" 
                                    class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-base text-white bg-primary hover:bg-primary-hover active:scale-95 transition-all"
                                    aria-label="Tambah Jamaah">
                                +
                            </button>
                        </div>
                    </div>

                    {{-- Members Accordion / Repeater --}}
                    <div class="space-y-6">
                        <template x-for="(member, index) in members" :key="member.uid">
                            <div class="rounded-2xl border border-border bg-paper p-5 sm:p-6 transition-all space-y-6">
                                
                                {{-- Card Header --}}
                                <div class="flex items-center justify-between pb-3 border-b border-border">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                                        <span class="font-bold text-sm text-ink" x-text="index === 0 ? 'Jamaah Utama (' + (member.name || 'Pemesan') + ')' : 'Anggota Keluarga ' + (index + 1)"></span>
                                    </div>
                                    <button type="button" x-show="members.length > 1" @click="removeMember(index)" 
                                            class="text-xs text-status-danger hover:text-status-danger font-semibold flex items-center gap-1 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        Hapus
                                    </button>
                                </div>

                                {{-- ════════════════════════════════════════════════════════════ --}}
                                {{-- 1. DATA IDENTITAS JAMAAH (SESUAI IDENTITAS RESMI)            --}}
                                {{-- ════════════════════════════════════════════════════════════ --}}
                                <div class="p-5 sm:p-6 rounded-2xl bg-white border border-border space-y-4 shadow-2xs">
                                    <div class="pb-2 border-b border-sage">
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
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="Nama lengkap sesuai KTP / Akta">
                                        </div>

                                        {{-- NIK (16 Digit) --}}
                                        <div class="sm:col-span-12">
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider">
                                                    NIK (16 Digit Angka) <span class="text-status-danger">*</span>
                                                </label>
                                                <span :class="member.nik && member.nik.length === 16 ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border'"
                                                      class="text-[10px] px-2 py-0.5 rounded-full border font-mono font-bold transition-all"
                                                      x-text="(member.nik ? member.nik.length : 0) + '/16 digit ' + (member.nik && member.nik.length === 16 ? '✓' : '⚠')">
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
                                                   title="NIK harus terdiri dari tepat 16 angka (0–9)"
                                                   required 
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink font-mono tracking-wider focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="3201xxxxxxxxxxxx">
                                            
                                            {{-- Cross Match Status --}}
                                            <div class="mt-1">
                                                <template x-if="member.nikCrossCheckStatus === 'matched'">
                                                    <p class="text-[10px] text-status-success font-bold flex items-center gap-1">
                                                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                        <span>✓ NIK cocok dengan data Kartu Keluarga</span>
                                                    </p>
                                                </template>
                                                <template x-if="member.nikCrossCheckStatus === 'different'">
                                                    <p class="text-[10px] text-status-warning font-semibold flex items-center gap-1">
                                                        <svg class="w-3 h-3 shrink-0 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                                                        <span>⚠ NIK pada KTP dan KK berbeda. Silakan periksa kembali.</span>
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
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                   placeholder="Contoh: BANDUNG">
                                        </div>

                                        {{-- Tanggal Lahir --}}
                                        <div class="sm:col-span-6">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Tanggal Lahir <span class="text-status-danger">*</span>
                                            </label>
                                            <input type="date" :name="'members[' + index + '][birth_date]'" x-model="member.birth_date" required
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                        </div>

                                        {{-- Jenis Kelamin --}}
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Jenis Kelamin <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][gender]'" x-model="member.gender" required
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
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
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="belum_menikah">Belum Menikah</option>
                                                <option value="menikah">Menikah</option>
                                                <option value="cerai_hidup">Cerai Hidup</option>
                                                <option value="cerai_mati">Cerai Mati</option>
                                            </select>
                                        </div>

                                        {{-- Hubungan Keluarga --}}
                                        <div class="sm:col-span-4">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Hubungan Keluarga <span class="text-status-danger">*</span>
                                            </label>
                                            <select :name="'members[' + index + '][relationship]'" x-model="member.relationship" required
                                                    @change="if (member.relationship === 'suami' || member.relationship === 'istri') { member.marital_status = 'menikah'; }"
                                                    class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                                <option value="diri_sendiri">Diri Sendiri (Pemesan Akun)</option>
                                                <option value="suami">Suami</option>
                                                <option value="istri">Istri</option>
                                                <option value="anak">Anak</option>
                                                <option value="orang_tua">Orang Tua</option>
                                                <option value="saudara">Saudara Kandung</option>
                                            </select>
                                        </div>

                                        {{-- Alamat Tinggal --}}
                                        <div class="sm:col-span-12">
                                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                Alamat Tinggal <span class="text-status-danger">*</span>
                                            </label>
                                            <textarea :name="'members[' + index + '][address]'" x-model="member.address" rows="2" required
                                                      class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                      placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan/Desa, Kecamatan, Kabupaten/Kota, Provinsi"></textarea>
                                            <p class="text-[10px] text-text-body mt-1">Isi persis berdasarkan alamat yang tertera pada KTP / KK.</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- ════════════════════════════════════════════════════════════ --}}
                                {{-- 2. KELOMPOK A: DOKUMEN WAJIB SEKARANG (TAHAP 1)              --}}
                                {{-- ════════════════════════════════════════════════════════════ --}}
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between pb-2 border-b border-border">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-md bg-status-warning text-white flex items-center justify-center text-xs font-bold">A</span>
                                            <h4 class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider">
                                                Dokumen Wajib Sekarang (Kelompok A)
                                            </h4>
                                        </div>
                                        <span class="text-[10px] font-bold text-status-warning bg-status-warning-bg border border-status-warning-border px-2 py-0.5 rounded-full">
                                            Wajib untuk Verifikasi Pendaftaran (Tahap 1)
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        
                                        {{-- 2.A: SLOT DOKUMEN IDENTITAS DIRI (KTP / AKTA / IJAZAH) --}}
                                        <div class="bg-white rounded-2xl border border-border p-5 space-y-4 shadow-2xs">
                                            <div class="flex items-start justify-between gap-3 pb-2.5 border-b border-sage flex-wrap">
                                                <div class="space-y-0.5">
                                                    <h5 class="text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                                                        <span>Dokumen Identitas Diri</span>
                                                        <span class="text-status-danger">*</span>
                                                    </h5>
                                                    <p class="text-[11px] text-text-body">
                                                        Wajib salah satu: <strong>KTP</strong> (jika punya) ATAU <strong>Akta Kelahiran / Ijazah</strong> (jika belum punya KTP).
                                                    </p>
                                                </div>

                                                <label class="inline-flex items-center gap-1.5 cursor-pointer select-none text-[11px] text-text-body bg-status-warning-bg hover:bg-status-warning-bg/80 px-2.5 py-1.5 rounded-xl border border-status-warning-border transition-colors">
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

                                                <input type="file" 
                                                       :id="'ktp_input_' + index"
                                                       :name="'members[' + index + '][ktp_file]'" 
                                                       :required="member.has_ktp" 
                                                       accept=".jpg,.jpeg,.png,.webp"
                                                       @change="handleKtpFileSelect($event, member)"
                                                       class="hidden">

                                                <div x-show="!member.ktpPreviewUrl" 
                                                     @click="document.getElementById('ktp_input_' + index).click()"
                                                     class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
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
                                                            <span>✓ KTP terpilih</span>
                                                        </span>
                                                        <div class="flex items-center gap-2">
                                                            <button type="button" @click="document.getElementById('ktp_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-sage text-primary text-[11px] font-semibold flex items-center gap-1">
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
                                                            class="w-full px-3.5 py-2.5 rounded-xl border border-border-strong bg-paper text-xs font-semibold text-ink focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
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

                                                    <input type="file" 
                                                           :id="'birth_input_' + index"
                                                           :name="'members[' + index + '][birth_certificate_file]'" 
                                                           :required="!member.has_ktp && member.selectedReplacement === 'AKTA_LAHIR'"
                                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                           @change="handleBirthCertificateFileSelect($event, member)"
                                                           class="hidden">

                                                    <div x-show="!member.birthCertificatePreviewUrl" 
                                                         @click="document.getElementById('birth_input_' + index).click()"
                                                         class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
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
                                                                    <span class="text-[10px] text-status-success font-medium">✓ Berkas PDF siap diunggah</span>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <div class="flex items-center justify-between gap-2 pt-1">
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">✓ Akta Kelahiran terpilih</span>
                                                            <div class="flex items-center gap-2">
                                                                <button type="button" @click="document.getElementById('birth_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-sage text-primary text-[11px] font-semibold">Ganti</button>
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
                                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded bg-sage text-text-body ml-1">Cadangan Kedua</span>
                                                        </div>
                                                    </div>
                                                    <p class="text-[11px] text-text-body">Unggah scan atau foto dokumen Ijazah pendidikan terakhir calon jamaah.</p>

                                                    <input type="file" 
                                                           :id="'ijazah_input_' + index"
                                                           :name="'members[' + index + '][ijazah_file]'" 
                                                           :required="!member.has_ktp && member.selectedReplacement === 'IJAZAH'"
                                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                           @change="handleIjazahFileSelect($event, member)"
                                                           class="hidden">

                                                    <div x-show="!member.ijazahPreviewUrl" 
                                                         @click="document.getElementById('ijazah_input_' + index).click()"
                                                         class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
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
                                                                    <span class="text-[10px] text-status-success font-medium">✓ Berkas PDF siap diunggah</span>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <div class="flex items-center justify-between gap-2 pt-1">
                                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-status-success">✓ Ijazah terpilih</span>
                                                            <div class="flex items-center gap-2">
                                                                <button type="button" @click="document.getElementById('ijazah_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-sage text-primary text-[11px] font-semibold">Ganti</button>
                                                                <button type="button" @click="removeIjazahFile(member, index)" class="px-2.5 py-1 rounded-lg bg-status-danger-bg text-status-danger text-[11px] font-semibold">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 2.B: KARTU KELUARGA (KK) --}}
                                        <div class="bg-white rounded-2xl border border-border p-5 space-y-4 shadow-2xs">
                                            <div class="pb-2.5 border-b border-sage">
                                                <h5 class="text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                    <span>Kartu Keluarga (KK)</span>
                                                    <span class="text-status-danger">*</span>
                                                </h5>
                                                <p class="text-[11px] text-text-body">
                                                    Wajib untuk seluruh jamaah. Nomor KK dan foto berkas Kartu Keluarga.
                                                </p>
                                            </div>

                                            {{-- Input Nomor KK --}}
                                            <div>
                                                <div class="flex items-center justify-between mb-1">
                                                    <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider">
                                                        Nomor KK (16 Digit Angka) <span class="text-status-danger">*</span>
                                                    </label>
                                                    <span :class="member.no_kk && member.no_kk.length === 16 ? 'text-status-success bg-status-success-bg border-status-success-border' : 'text-status-warning bg-status-warning-bg border-status-warning-border'"
                                                          class="text-[10px] px-2 py-0.5 rounded-full border font-mono font-bold transition-all"
                                                          x-text="(member.no_kk ? member.no_kk.length : 0) + '/16 digit ' + (member.no_kk && member.no_kk.length === 16 ? '✓' : '⚠')">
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
                                                       title="Nomor Kartu Keluarga harus terdiri dari tepat 16 angka (0–9)"
                                                       required 
                                                       class="w-full px-3.5 py-2.5 rounded-xl border border-border bg-paper text-xs sm:text-sm text-ink font-mono tracking-wider focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                       placeholder="3201xxxxxxxxxxxx">
                                            </div>

                                            {{-- Upload Foto KK --}}
                                            <div class="space-y-2.5">
                                                <input type="file" 
                                                       :id="'kk_input_' + index"
                                                       :name="'members[' + index + '][kk_file]'" 
                                                       required 
                                                       accept=".jpg,.jpeg,.png,.webp"
                                                       @change="handleKkFileSelect($event, member)"
                                                       class="hidden">

                                                <div x-show="!member.kkPreviewUrl" 
                                                     @click="document.getElementById('kk_input_' + index).click()"
                                                     class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-5 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2">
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
                                                            <span>✓ KK terpilih</span>
                                                        </span>
                                                        <div class="flex items-center gap-2">
                                                            <button type="button" @click="document.getElementById('kk_input_' + index).click()" class="px-2.5 py-1 rounded-lg bg-sage text-primary text-[11px] font-semibold flex items-center gap-1">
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

                                {{-- ════════════════════════════════════════════════════════════ --}}
                                {{-- 3. KELOMPOK B: DOKUMEN PERSIAPAN KEBERANGKATAN (TAHAP 7)     --}}
                                {{-- ════════════════════════════════════════════════════════════ --}}
                                <div class="space-y-4 pt-3 border-t border-border">
                                    <div class="flex items-center justify-between pb-2 border-b border-border">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-md bg-primary text-white flex items-center justify-center text-xs font-bold">B</span>
                                            <h4 class="text-xs sm:text-sm font-bold text-ink uppercase tracking-wider">
                                                Dokumen Persiapan Keberangkatan (Kelompok B)
                                            </h4>
                                        </div>
                                        <span class="text-[10px] font-bold text-primary bg-sage border border-border px-2 py-0.5 rounded-full">
                                            Boleh Diunggah Kapan Saja &bull; Opsional Sekarang
                                        </span>
                                    </div>

                                    <div class="p-3 rounded-xl bg-sage/70 border border-border text-xs text-ink space-y-1 leading-relaxed">
                                        <div class="font-bold flex items-center gap-1.5 text-ink">
                                            <svg class="w-4 h-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                                            <span>Informasi Dokumen Persiapan Keberangkatan:</span>
                                        </div>
                                        <p class="pl-5 text-text-body">Dokumen di bawah ini wajib dilengkapi sebelum proses keberangkatan (Tahap 7). Jika Anda sudah memiliki berkasnya, sangat disarankan untuk langsung mengunggah sekarang.</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        
                                        {{-- 3.A: PASPOR --}}
                                        <div class="bg-white rounded-2xl border border-border-strong p-4 space-y-3 shadow-2xs">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                    <span>Foto Paspor</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-sage px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <div>
                                                <label class="block text-[10.5px] font-semibold text-text-muted uppercase tracking-wider mb-1">
                                                    Nomor Paspor
                                                </label>
                                                <input type="text" :name="'members[' + index + '][no_passport]'" x-model="member.no_passport"
                                                       class="w-full px-3 py-2 rounded-xl border border-border bg-paper text-xs text-ink font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
                                                       placeholder="Contoh: A1234567">
                                            </div>

                                            <input type="file" 
                                                   :id="'passport_input_' + index"
                                                   :name="'members[' + index + '][passport_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handlePassportFileSelect($event, member)"
                                                   class="hidden">

                                            <div x-show="!member.passportPreviewUrl" 
                                                 @click="document.getElementById('passport_input_' + index).click()"
                                                 class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Paspor</span>
                                                    <span class="text-[9.5px] text-text-body">JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.passportPreviewUrl" class="space-y-2">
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
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">✓ Paspor terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('passport_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-sage text-primary text-[10px] font-semibold">Ganti</button>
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
                                        <div class="bg-white rounded-2xl border border-border-strong p-4 space-y-3 shadow-2xs">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                    <span>Pas Foto</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-sage px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                {{ $documentTypes['PAS_FOTO']->description ?? 'Pas foto terbaru dengan ketentuan ukuran dan latar belakang sesuai panduan PT Zein International.' }}
                                            </p>

                                            <input type="file" 
                                                   :id="'pas_foto_input_' + index"
                                                   :name="'members[' + index + '][pas_foto_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp"
                                                   @change="handlePasFotoFileSelect($event, member)"
                                                   class="hidden">

                                            <div x-show="!member.pasFotoPreviewUrl" 
                                                 @click="document.getElementById('pas_foto_input_' + index).click()"
                                                 class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Pas Foto</span>
                                                    <span class="text-[9.5px] text-text-body">Format: JPG, JPEG, PNG, WebP (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.pasFotoPreviewUrl" class="space-y-2">
                                                <div class="relative rounded-xl border border-border-strong overflow-hidden bg-ink/5 flex items-center justify-center min-h-[110px] max-h-[160px]">
                                                    <img :src="member.pasFotoPreviewUrl" alt="Preview Pas Foto" class="max-h-[150px] w-full object-contain">
                                                </div>
                                                <div class="flex items-center justify-between gap-1 pt-1">
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">✓ Pas Foto terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('pas_foto_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-sage text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removePasFotoFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.C: BUKU NIKAH (HANYA MUNCUL JIKA STATUS PERNIKAHAN = MENIKAH) --}}
                                        <div class="bg-white rounded-2xl border border-border-strong p-4 space-y-3 shadow-2xs" 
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

                                            <input type="file" 
                                                   :id="'marriage_input_' + index"
                                                   :name="'members[' + index + '][marriage_book_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleMarriageBookFileSelect($event, member)"
                                                   class="hidden">

                                            <div x-show="!member.marriageBookPreviewUrl" 
                                                 @click="document.getElementById('marriage_input_' + index).click()"
                                                 class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Scan Buku Nikah</span>
                                                    <span class="text-[9.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.marriageBookPreviewUrl" class="space-y-2">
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
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">✓ Buku Nikah terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('marriage_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-sage text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeMarriageBookFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.D: VISA UMRAH --}}
                                        <div class="bg-white rounded-2xl border border-border-strong p-4 space-y-3 shadow-2xs">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                                    <span>Visa Umrah</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-sage px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                Dokumen visa umrah resmi jika sudah diterbitkan oleh instansi terkait.
                                            </p>

                                            <input type="file" 
                                                   :id="'visa_input_' + index"
                                                   :name="'members[' + index + '][visa_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleVisaFileSelect($event, member)"
                                                   class="hidden">

                                            <div x-show="!member.visaPreviewUrl" 
                                                 @click="document.getElementById('visa_input_' + index).click()"
                                                 class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Visa</span>
                                                    <span class="text-[9.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.visaPreviewUrl" class="space-y-2">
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
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">✓ Visa terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('visa_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-sage text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeVisaFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3.E: SERTIFIKAT VAKSIN MENINGITIS --}}
                                        <div class="bg-white rounded-2xl border border-border-strong p-4 space-y-3 shadow-2xs">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-sage">
                                                <label class="block text-xs font-bold uppercase tracking-wider text-ink flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/></svg>
                                                    <span>Sertifikat Vaksin</span>
                                                </label>
                                                <span class="text-[10px] text-text-body font-semibold bg-sage px-2 py-0.5 rounded-md">Opsional</span>
                                            </div>

                                            <p class="text-[10.5px] text-text-body leading-relaxed">
                                                Sertifikat atau kartu kuning (ICV) vaksinasi meningitis resmi.
                                            </p>

                                            <input type="file" 
                                                   :id="'vaccine_input_' + index"
                                                   :name="'members[' + index + '][vaccine_file]'" 
                                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                   @change="handleVaccineFileSelect($event, member)"
                                                   class="hidden">

                                            <div x-show="!member.vaccinePreviewUrl" 
                                                 @click="document.getElementById('vaccine_input_' + index).click()"
                                                 class="border-2 border-dashed border-border-strong hover:border-primary bg-paper hover:bg-sage/40 rounded-xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-1.5">
                                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/></svg>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-primary block">Pilih Berkas Vaksin</span>
                                                    <span class="text-[9.5px] text-text-body">Format: JPG, PNG, PDF (Maks. 10 MB)</span>
                                                </div>
                                            </div>

                                            <div x-show="member.vaccinePreviewUrl" class="space-y-2">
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
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success">✓ Sertifikat terpilih</span>
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="document.getElementById('vaccine_input_' + index).click()" class="px-2 py-0.5 rounded-lg bg-sage text-primary text-[10px] font-semibold">Ganti</button>
                                                        <button type="button" @click="removeVaccineFile(member, index)" class="px-2 py-0.5 rounded-lg bg-status-danger-bg text-status-danger text-[10px] font-semibold">Hapus</button>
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
                     style="animation: fadeSlideUp 0.4s ease 0.2s both; padding-bottom: max(0.75rem, env(safe-area-inset-bottom, 0px));">
                    <div class="flex items-center justify-between gap-3 sm:gap-6 max-w-6xl mx-auto">
                        
                        <div class="min-w-0">
                            <span class="text-[9px] sm:text-[10px] uppercase tracking-wider text-text-muted font-bold block mb-0.5">Total Biaya Pendaftaran</span>
                            <div class="flex items-baseline gap-1.5 sm:gap-2">
                                <span class="text-lg sm:text-2xl lg:text-3xl font-extrabold text-primary truncate" x-text="calculateTotalFormatted()"></span>
                                <span class="text-[11px] sm:text-xs text-text-body shrink-0" x-text="'(' + members.length + ' Jamaah)'"></span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-text-body mt-0.5">
                                Pembayaran Uang Muka (DP) dilakukan setelah seluruh berkas diverifikasi.
                            </p>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                            <button type="button" 
                                    @click="openReviewModal()"
                                    class="inline-flex items-center justify-center gap-1 sm:gap-2 px-3 sm:px-6 py-2.5 sm:py-3.5 rounded-xl text-xs sm:text-sm font-bold text-primary bg-sage hover:bg-border active:scale-[0.98] transition-all cursor-pointer border border-border-strong">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Preview</span>
                            </button>

                            <button type="submit" 
                                    class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-5 sm:px-8 py-2.5 sm:py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                <span>Lanjutkan</span>
                            </button>
                        </div>

                    </div>
                </div>

                {{-- MODAL PREVIEW & RINGKASAN PENDAFTARAN --}}
                <div x-show="showReviewModal" 
                     x-cloak
                     class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
                     @keydown.escape.window="showReviewModal = false">
                    
                    <div class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 sm:p-8 space-y-6 shadow-2xl border border-border"
                         @click.outside="showReviewModal = false">
                        
                        <div class="flex items-center justify-between pb-4 border-b border-border">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-sage text-primary flex items-center justify-center font-bold">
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
                        <div class="p-4 rounded-2xl bg-paper border border-border-strong flex items-center justify-between flex-wrap gap-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-text-body block">Paket Dipilih</span>
                                <h4 class="font-bold text-sm text-primary" x-text="getSelectedPackage()?.name || 'Paket Umrah'"></h4>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-text-body block">Total Estimasi</span>
                                <span class="font-bold text-base text-primary" x-text="calculateTotalFormatted()"></span>
                            </div>
                        </div>

                        {{-- List Jamaah Review --}}
                        <div class="space-y-4">
                            <template x-for="(m, idx) in members" :key="m.uid">
                                <div class="p-4 rounded-2xl border border-border bg-paper space-y-4">
                                    <div class="flex items-center justify-between border-b border-border pb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-bold" x-text="idx + 1"></span>
                                            <span class="font-bold text-xs sm:text-sm text-ink" x-text="m.name || ('Jamaah ' + (idx + 1))"></span>
                                            <span class="text-[10px] px-2 py-0.5 rounded-md bg-sage text-primary font-semibold uppercase" x-text="m.relationship"></span>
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
                                                        <span :class="m.passportPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.passportPreviewUrl ? '✓ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Pas Foto</span>
                                                        <span :class="m.pasFotoPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.pasFotoPreviewUrl ? '✓ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <template x-if="m.marital_status === 'menikah'">
                                                        <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                            <span class="text-text-body font-medium">Buku Nikah</span>
                                                            <span :class="m.marriageBookPreviewUrl ? 'text-status-success font-bold' : 'text-status-warning font-medium'" x-text="m.marriageBookPreviewUrl ? '✓ Terunggah' : 'Belum'"></span>
                                                        </div>
                                                    </template>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Visa</span>
                                                        <span :class="m.visaPreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.visaPreviewUrl ? '✓ Terunggah' : 'Belum'"></span>
                                                    </div>
                                                    <div class="flex items-center justify-between p-1.5 rounded-lg bg-white border border-border">
                                                        <span class="text-text-body font-medium">Vaksin</span>
                                                        <span :class="m.vaccinePreviewUrl ? 'text-status-success font-bold' : 'text-text-muted'" x-text="m.vaccinePreviewUrl ? '✓ Terunggah' : 'Belum'"></span>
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
                                    class="px-5 py-2.5 rounded-xl border border-border-strong bg-paper text-xs font-bold text-ink hover:bg-sage cursor-pointer">
                                ✏️ Koreksi / Edit Data
                            </button>
                            <button type="button" 
                                    @click="submitDirectly()"
                                    class="px-7 py-2.5 rounded-xl bg-primary text-white text-xs font-bold hover:bg-primary-hover active:scale-[0.98] shadow-md cursor-pointer">
                                ✓ Konfirmasi & Kirim Sekarang
                            </button>
                        </div>

                    </div>
                </div>

            </form>

        </div>
    </section>

    @push('scripts')
    @vite(['resources/js/ocr.js'])
    <script>
        function registrationForm(packagesList, initialPackageId, initialVariantId, initialRoomType, userName) {
            return {
                packages: packagesList,
                selectedPackageId: initialPackageId,
                selectedVariantId: initialVariantId,
                selectedRoomType: initialRoomType || 'quad',
                showReviewModal: false,
                showAllPackages: false,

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
                    this.showAllPackages = false;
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

                members: [
                    {
                        uid: Date.now(),
                        name: userName,
                        relationship: 'diri_sendiri',
                        marital_status: 'belum_menikah',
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

                openReviewModal() {
                    this.showReviewModal = true;
                },

                submitDirectly() {
                    this.showReviewModal = false;
                    document.getElementById('registrationFormElement').submit();
                },

                // ──────────────────────────────────────────
                // KTP & REPLACEMENT TOGGLE
                // ──────────────────────────────────────────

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

                // ──────────────────────────────────────────
                // KTP PREVIEW & OCR HANDLER
                // ──────────────────────────────────────────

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
                                    member.ocrKtpMessage = `⚠ ${res.quality.warning} Mohon cocokkan NIK dan Nama Anda dengan teliti.`;
                                } else if (foundCount > 0) {
                                    member.ocrKtpStatus = 'success';
                                    member.ocrKtpMessage = `✓ Data KTP berhasil dibaca (${foundCount} kolom terisi otomatis). Silakan periksa atau koreksi jika diperlukan.`;
                                } else {
                                    member.ocrKtpStatus = 'warning';
                                    member.ocrKtpMessage = '⚠ NIK atau Nama belum terbaca dengan yakin. Silakan masukkan NIK 16 digit secara manual.';
                                }

                                this.checkNikCrossMatch(member);
                            } else {
                                member.ocrKtpStatus = 'warning';
                                member.ocrKtpMessage = '⚠ Gagal membaca KTP otomatis. Silakan masukkan data secara manual.';
                            }
                        }
                    } catch (err) {
                        console.error('KTP OCR Error:', err);
                        member.ocrKtpStatus = 'warning';
                        member.ocrKtpMessage = '⚠ Gagal memproses OCR KTP. Silakan isi data secara manual.';
                    }
                },

                removeKtpFile(member, index) {
                    member.ktpPreviewUrl = null;
                    member.ocrKtpStatus = 'idle';
                    member.ocrKtpMessage = '';
                    const el = document.getElementById('ktp_input_' + index);
                    if (el) el.value = '';
                },

                // ──────────────────────────────────────────
                // KK PREVIEW & OCR HANDLER
                // ──────────────────────────────────────────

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
                                    member.ocrKkMessage = `✓ No. KK berhasil dibaca otomatis (${res.data.no_kk}). Silakan periksa atau koreksi jika diperlukan.`;
                                } else {
                                    member.ocrKkStatus = 'warning';
                                    member.ocrKkMessage = '⚠ No. KK belum terbaca dengan yakin. Silakan masukkan No. KK 16 digit secara manual.';
                                }

                                member.kkRawText = res.data.raw_text || '';
                                this.checkNikCrossMatch(member);
                            }
                        }
                    } catch (err) {
                        console.error('KK OCR Error:', err);
                        member.ocrKkStatus = 'warning';
                        member.ocrKkMessage = '⚠ Gagal memproses OCR KK. Silakan isi No. KK secara manual.';
                    }
                },

                removeKkFile(member, index) {
                    member.kkPreviewUrl = null;
                    member.ocrKkStatus = 'idle';
                    member.ocrKkMessage = '';
                    member.kkRawText = '';
                    member.nikCrossCheckStatus = 'none';
                    const el = document.getElementById('kk_input_' + index);
                    if (el) el.value = '';
                },

                checkNikCrossMatch(member) {
                    if (member.nik && member.nik.length === 16 && member.kkRawText && window.OcrScanner) {
                        const match = window.OcrScanner.crossCheckNik(member.nik, member.kkRawText);
                        member.nikCrossCheckStatus = match;
                    } else {
                        member.nikCrossCheckStatus = 'none';
                    }
                },

                // ──────────────────────────────────────────
                // PASSPORT PREVIEW & OCR HANDLER
                // ──────────────────────────────────────────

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
                                member.ocrPassportMessage = `✓ No. Paspor berhasil dibaca otomatis (${res.data.no_passport}).`;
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
                    if (el) el.value = '';
                },

                // ──────────────────────────────────────────
                // AKTA LAHIR & IJAZAH HANDLERS
                // ──────────────────────────────────────────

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
                    if (el) el.value = '';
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
                    if (el) el.value = '';
                },

                // ──────────────────────────────────────────
                // KELOMPOK B: PAS FOTO, BUKU NIKAH, VISA, VAKSIN
                // ──────────────────────────────────────────

                handlePasFotoFileSelect(event, member) {
                    const file = event.target.files[0];
                    if (!file) return;
                    member.pasFotoPreviewUrl = URL.createObjectURL(file);
                },

                removePasFotoFile(member, index) {
                    member.pasFotoPreviewUrl = null;
                    const el = document.getElementById('pas_foto_input_' + index);
                    if (el) el.value = '';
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
                    if (el) el.value = '';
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
                    if (el) el.value = '';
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
                    if (el) el.value = '';
                },
            }
        }
    </script>
    @endpush

</x-layouts.jamaah>
