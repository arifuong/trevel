<x-layouts.admin title="Daftarkan Jamaah Baru">
    <div class="manual-reg-page mx-auto max-w-7xl" x-data="manualRegistrationForm()">
        @if ($errors->any())
            <div class="p-4 rounded-xl bg-status-danger-bg text-status-danger mb-6">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $registrationRoleLabel = auth()->user()->isAgen()
                ? 'Agen'
                : (auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin');
            $registrationBackRoute = auth()->user()->isAgen()
                ? route('agen.bookings.index')
                : route('admin.registrations.index');
        @endphp

        <header class="manual-reg-hero">
            <div class="manual-reg-hero-main">
                <a class="manual-reg-back" href="{{ $registrationBackRoute }}" aria-label="Kembali ke daftar pendaftaran">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/><path stroke-linecap="round" d="M9 12h11"/></svg>
                    <span>Kembali</span>
                </a>
                <span class="manual-reg-role">{{ $registrationRoleLabel }}</span>
                <h1>Daftarkan jamaah baru</h1>
                <p>Lengkapi paket, kontak, dan identitas jamaah dalam satu alur.</p>
            </div>
            <ol class="manual-reg-steps" aria-label="Tahapan pendaftaran">
                <li><span>1</span><div><b>Paket</b><small>Pilih perjalanan</small></div></li>
                <li><span>2</span><div><b>Kontak</b><small>Info jamaah</small></div></li>
                <li><span>3</span><div><b>Identitas</b><small>Data & dokumen</small></div></li>
            </ol>
        </header>

        {{-- Desktop form --}}
        <div class="manual-reg-desktop hidden lg:block">

            <form action="{{ route($manualRegistrationStoreRoute) }}" method="POST" enctype="multipart/form-data" id="desktop-manual-reg-form" class="manual-reg-desktop-form">
                @csrf
                
                <div class="manual-reg-panel manual-reg-panel--package bg-white rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-bold text-ink mb-4">1. Pilih Paket & Varian</h3>

                    <div>
                        <label class="block text-xs font-semibold text-text-body uppercase mb-2">Paket *</label>
                        <input type="hidden" name="package_id" :value="selectedPackageId">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            @forelse($packages as $pkg)
                                <x-package-pick-card
                                    :package="$pkg"
                                    @click="selectedPackageId = {{ $pkg->id }}; onPackageChange()"
                                    x-bind:class="selectedPackageId == {{ $pkg->id }} ? 'ring-2 ring-primary border-primary shadow-md' : ''" />
                            @empty
                                <div class="manual-reg-empty-package sm:col-span-2 lg:col-span-3">
                                    <span class="manual-reg-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.75 8.5 4.5 8.5-4.5M12 12.5V21"/></svg></span>
                                    <div><b>Belum ada paket aktif</b><p>Aktifkan paket perjalanan agar pendaftaran jamaah dapat dimulai.</p></div>
                                    @if(auth()->user()->isAdmin())<a href="{{ route('admin.packages.index') }}">Kelola paket</a>@endif
                                </div>
                            @endforelse
                        </div>
                        @error('package_id')<p class="mt-1 text-xs text-status-danger">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Sub-Paket / Varian</label>
                            <select name="package_variant_id" x-model="selectedVariantId" class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                                <option value="">-- Pilih Varian (Jika Ada) --</option>
                                <template x-for="variant in availableVariants" :key="variant.id">
                                    <option :value="variant.id" x-text="variant.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Tipe Kamar *</label>
                            <select name="room_type" x-model="selectedRoomType" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                                <option value="quad">Quad (4 Orang)</option>
                                <option value="triple">Triple (3 Orang)</option>
                                <option value="double">Double (2 Orang)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Info harga paket/varian yang dipilih --}}
                    <template x-if="selectedPackageName">
                        <div class="mt-3 p-3 bg-sage rounded-xl border border-sage-dark text-xs text-primary">
                            <span class="font-bold">Paket terpilih:</span> <span x-text="selectedPackageName"></span>
                            <template x-if="selectedVariantName">
                                <span> — Varian: <span class="font-semibold" x-text="selectedVariantName"></span></span>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="manual-reg-panel manual-reg-panel--contact bg-white rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-bold text-ink">2. Kontak Jamaah (Opsional)</h3>
                    <p class="mt-1 mb-4 text-sm text-text-body">Akun hanya ditautkan jika email dan nomor telepon cocok dengan akun Jamaah yang sama. Form ini tidak membuat akun baru.</p>
                    @if(auth()->user()->isAdmin())
                        <div class="mb-4 max-w-sm">
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Sumber Pendaftaran *</label>
                            <select name="registration_source" required class="w-full px-4 py-2.5 rounded-xl border border-border">
                                <option value="walk_in" @selected(old('registration_source', 'walk_in') === 'walk_in')>Datang ke kantor</option>
                                <option value="whatsapp" @selected(old('registration_source') === 'whatsapp')>WhatsApp</option>
                                <option value="telepon" @selected(old('registration_source') === 'telepon')>Telepon</option>
                            </select>
                        </div>
                    @endif
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Email Jamaah</label>
                            <input type="email" name="penanggung_jawab[email]" value="{{ old('penanggung_jawab.email') }}" x-model="pjEmail" :required="needsContact && !pjPhone" class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                            <p class="mt-1 text-xs text-text-body">Email aktif milik jamaah.</p>
                            @error('penanggung_jawab.email')<p class="mt-1 text-xs text-status-danger">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">No. WhatsApp Jamaah</label>
                            <input type="text" name="penanggung_jawab[phone]" value="{{ old('penanggung_jawab.phone') }}" x-model="pjPhone" :required="needsContact && !pjEmail" class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                            <p class="mt-1 text-xs text-text-body">Nomor WhatsApp aktif milik jamaah.</p>
                            @error('penanggung_jawab.phone')<p class="mt-1 text-xs text-status-danger">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="manual-reg-panel manual-reg-panel--passenger bg-white rounded-2xl border border-border p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-ink">3. Data Jamaah</h3>
                        <span class="text-xs text-text-body">Satu pendaftaran untuk satu jamaah</span>
                    </div>
                    
                    <template x-for="(m, idx) in members" :key="idx">
                        <div class="p-4 mb-4 border border-border rounded-xl bg-paper">
                            <div class="flex justify-between font-bold mb-3">
                                <span x-text="'Jamaah ' + (idx + 1)"></span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Nama Lengkap *</label>
                                    <input type="text" :name="'members['+idx+'][name]'" x-model="m.name" required class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">NIK (16 Digit) *</label>
                                    <input type="text" :name="'members['+idx+'][nik]'" x-model="m.nik" maxlength="16" pattern="[0-9]{16}" required class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">No. KK (16 Digit) *</label>
                                    <input type="text" :name="'members['+idx+'][no_kk]'" x-model="m.no_kk" maxlength="16" pattern="[0-9]{16}" required class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">No. Paspor (Opsional)</label>
                                    <input type="text" :name="'members['+idx+'][no_passport]'" x-model="m.no_passport" class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Tempat Lahir *</label>
                                    <input type="text" :name="'members['+idx+'][birth_place]'" x-model="m.birth_place" required class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Tanggal Lahir *</label>
                                    <input type="date" :name="'members['+idx+'][birth_date]'" x-model="m.birth_date" required class="w-full px-3 py-2 rounded-lg border border-border">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Jenis Kelamin *</label>
                                    <select :name="'members['+idx+'][gender]'" x-model="m.gender" required class="w-full px-3 py-2 rounded-lg border border-border">
                                        <option value="laki-laki">Laki-laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Status Pernikahan *</label>
                                    <select :name="'members['+idx+'][marital_status]'" x-model="m.marital_status" required class="w-full px-3 py-2 rounded-lg border border-border">
                                        <option value="belum_menikah">Belum Menikah</option>
                                        <option value="menikah">Menikah</option>
                                        <option value="cerai_hidup">Cerai Hidup</option>
                                        <option value="cerai_mati">Cerai Mati</option>
                                    </select>
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Alamat *</label>
                                    <textarea :name="'members['+idx+'][address]'" x-model="m.address" required rows="2" class="w-full px-3 py-2 rounded-lg border border-border"></textarea>
                                </div>
                                
                                {{-- Document Uploads --}}
                                <div class="col-span-1 md:col-span-2 pt-4 border-t border-border">
                                    <h4 class="text-sm font-semibold mb-3">Unggah Dokumen</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">KTP / Identitas *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih KTP / Identitas" input-label="KTP / Identitas" error-key="members.0.ktp_file" ::name="'members['+idx+'][ktp_file]'" required accept=".jpg,.jpeg,.png,.pdf" />
                                            <div class="mt-1 flex items-center gap-2">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-border-strong">
                                                <span class="text-[10px]">Belum Punya KTP (Gunakan Akta/Ijazah)</span>
                                            </div>
                                        </div>
                                        <div x-show="isUnder17(m.birth_date)">
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Akta Kelahiran *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Akta Kelahiran" input-label="Akta Kelahiran" error-key="members.0.birth_certificate_file" ::name="'members['+idx+'][birth_certificate_file]'" ::required="isUnder17(m.birth_date)" accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Kartu Keluarga (KK) *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Kartu Keluarga" input-label="Kartu Keluarga" error-key="members.0.kk_file" ::name="'members['+idx+'][kk_file]'" required accept=".jpg,.jpeg,.png,.pdf" />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Paspor (Opsional)</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Paspor" input-label="Paspor" error-key="members.0.passport_file" ::name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Buku Nikah (Opsional)</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Buku Nikah" input-label="Buku Nikah" error-key="members.0.marriage_book_file" ::name="'members['+idx+'][marriage_book_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="manual-reg-submit flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-primary text-white font-bold rounded-xl">Daftarkan Jamaah</button>
                </div>
            </form>
        </div> {{-- End Desktop Layout --}}

        {{-- ═══════════════════════════════════════════════════════════════
             MOBILE LAYOUT (MARKETPLACE CHECKOUT FLOW — lg:hidden)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="manual-reg-mobile lg:hidden space-y-4 pb-36">

            {{-- Form Pendaftaran Mobile --}}
            <form action="{{ route($manualRegistrationStoreRoute) }}"
                  method="POST" 
                  enctype="multipart/form-data" 
                  id="mobile-manual-reg-form" 
                  class="space-y-4">
                @csrf

                {{-- Hidden Inputs for Room Type and Selected Package/Variant --}}
                <input type="hidden" name="package_id" :value="selectedPackageId">
                <input type="hidden" name="package_variant_id" :value="selectedVariantId">
                <input type="hidden" name="room_type" :value="selectedRoomType">

                {{-- CARD 1: Paket yang Dipilih (Checkout Product Hero Card - User Request #11) --}}
                <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-border">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span class="text-xs font-bold uppercase tracking-wider text-text-body truncate">Paket yang Dipilih</span>
                        </div>
                        <button type="button" 
                                @click="changePackageOpen = !changePackageOpen"
                                class="text-xs font-bold text-primary hover:underline flex items-center gap-1 cursor-pointer">
                            <span x-text="changePackageOpen ? 'Tutup Pilihan' : 'Ubah Opsi'"></span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="changePackageOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Selected Package Summary Display --}}
                    <template x-if="currentPackage">
                        <div class="flex items-start gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-sage shrink-0 border border-border">
                                <img :src="currentPackage.thumbnail || 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=120&q=70'" 
                                     alt="Paket" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-xs text-ink leading-snug" x-text="currentPackage.name"></h3>
                                <p class="text-[11px] text-text-body mt-0.5" x-text="(currentPackage.duration ? currentPackage.duration + ' Hari • ' : '') + (currentPackage.departure_date_formatted || 'Jadwal Reguler')"></p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-sage text-primary text-[10px] font-bold" x-text="selectedVariantName || 'Standar'"></span>
                                    <span class="px-2 py-0.5 rounded-md bg-sage text-text-body text-[10px] font-bold capitalize" x-text="selectedRoomType"></span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-black text-primary block" x-text="unitPrice ? 'Rp ' + new Intl.NumberFormat('id-ID').format(unitPrice) : '-'"></span>
                                <span class="text-[9px] text-text-muted">/ orang</span>
                            </div>
                        </div>
                    </template>

                    <template x-if="!currentPackage">
                        <div class="p-3 rounded-xl bg-status-warning-bg text-status-warning text-xs border border-status-warning-border">
                            Silakan pilih paket Umrah / Haji di bawah ini.
                        </div>
                    </template>

                    {{-- Package / Variant / Room Options Picker (Collapsible / Expandable) --}}
                    <div x-show="changePackageOpen || !selectedPackageId" x-transition class="pt-3 border-t border-border space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-text-body mb-2">Pilih Paket:</label>
                            <div class="grid grid-cols-1 gap-3">
                            @forelse($packages as $pkg)
                                    <x-package-pick-card
                                        :package="$pkg"
                                        @click="selectedPackageId = {{ $pkg->id }}; onPackageChange(); changePackageOpen = false"
                                        x-bind:class="selectedPackageId == {{ $pkg->id }} ? 'ring-2 ring-primary border-primary shadow-md' : ''" />
                            @empty
                                <div class="manual-reg-empty-package">
                                    <span class="manual-reg-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.75 8.5 4.5 8.5-4.5M12 12.5V21"/></svg></span>
                                    <div><b>Belum ada paket aktif</b><p>{{ auth()->user()->isAdmin() ? 'Aktifkan paket perjalanan agar pendaftaran dapat dimulai.' : 'Hubungi admin untuk mengaktifkan paket perjalanan.' }}</p></div>
                                    @if(auth()->user()->isAdmin())<a href="{{ route('admin.packages.index') }}">Kelola paket</a>@endif
                                </div>
                            @endforelse
                            </div>
                        </div>

                        <template x-if="availableVariants.length > 0">
                            <div>
                                <label class="block text-xs font-semibold text-text-body mb-1">Pilih Sub-Paket:</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <template x-for="v in availableVariants" :key="v.id">
                                        <button type="button" 
                                                @click="selectedVariantId = v.id"
                                                class="p-2 rounded-xl border text-left transition-all text-xs cursor-pointer"
                                                :class="selectedVariantId == v.id ? 'border-primary bg-sage text-primary font-bold ring-1 ring-primary' : 'border-border bg-white text-text-body'">
                                            <span x-text="v.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-text-body mb-1">Pilih Tipe Kamar:</label>
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="rtype in ['quad', 'triple', 'double']" :key="rtype">
                                    <button type="button" 
                                            @click="selectedRoomType = rtype"
                                            class="p-2 rounded-xl border text-center transition-all text-xs cursor-pointer"
                                            :class="selectedRoomType === rtype ? 'border-primary bg-primary text-white font-bold' : 'border-border bg-paper text-text-body'">
                                        <span class="capitalize" x-text="rtype === 'quad' ? 'Quad (4)' : (rtype === 'triple' ? 'Triple (3)' : 'Double (2)')"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: Data Akun Jamaah (Penanggung Jawab) --}}
                <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-border">
                        <span class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">2</span>
                        <div>
                            <h3 class="text-xs font-bold text-ink uppercase tracking-wider">Kontak Jamaah (Opsional)</h3>
                            <p class="text-[10px] text-text-muted">Akun hanya ditautkan bila email dan nomor cocok pada akun Jamaah yang sama. Akun baru tidak dibuat.</p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">Email Jamaah</label>
                            <input type="email" 
                                   name="penanggung_jawab[email]" 
                                   x-model="pjEmail" 
                                   :required="needsContact && !pjPhone"
                                   placeholder="email@example.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs focus:border-primary focus:ring-1 focus:ring-primary">
                            <p class="mt-1 text-[11px] text-text-body">Email aktif milik jamaah.</p>
                            @error('penanggung_jawab.email')<p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">No. WhatsApp Jamaah</label>
                            <input type="text" 
                                   name="penanggung_jawab[phone]" 
                                   x-model="pjPhone" 
                                   :required="needsContact && !pjEmail"
                                   placeholder="08123456789"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs focus:border-primary focus:ring-1 focus:ring-primary">
                            <p class="mt-1 text-[11px] text-text-body">Nomor WhatsApp aktif milik jamaah.</p>
                            @error('penanggung_jawab.phone')<p class="mt-1 text-[11px] text-status-danger">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    @if(auth()->user()->isAdmin())
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">Sumber Pendaftaran *</label>
                            <select name="registration_source" required class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs">
                                <option value="walk_in" @selected(old('registration_source', 'walk_in') === 'walk_in')>Datang ke kantor</option>
                                <option value="whatsapp" @selected(old('registration_source') === 'whatsapp')>WhatsApp</option>
                                <option value="telepon" @selected(old('registration_source') === 'telepon')>Telepon</option>
                            </select>
                        </div>
                    @endif
                </div>

                {{-- CARD 3: Data Calon Jamaah (Dynamic Stepper & Collapsible Cards - User Request #6 & #11) --}}
                <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-border">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">3</span>
                            <div>
                                <h3 class="text-xs font-bold text-ink uppercase tracking-wider">Data Calon Jamaah</h3>
                                <p class="text-[10px] text-text-muted">Identitas & Berkas Pendaftaran</p>
                            </div>
                        </div>

                        <span class="text-[10px] text-text-body">Satu pendaftaran untuk satu jamaah</span>
                    </div>

                    {{-- Members List --}}
                    <div class="space-y-3">
                        <template x-for="(m, idx) in mobileMembers" :key="idx">
                            <div class="border border-border rounded-xl overflow-hidden bg-white">
                                {{-- Card Accordion Header --}}
                                <div class="px-3.5 py-2.5 bg-paper border-b border-border flex items-center justify-between cursor-pointer"
                                     @click="m.expanded = !m.expanded">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-5 h-5 rounded-full bg-primary text-white text-[10px] font-bold flex items-center justify-center" x-text="idx + 1"></span>
                                        <span class="font-bold text-xs text-ink truncate" x-text="m.name ? m.name : ('Jamaah ' + (idx + 1))"></span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded-full" 
                                              :class="idx === 0 ? 'bg-status-success-bg text-status-success' : 'bg-sage-dark text-text-body'"
                                              x-text="idx === 0 ? 'Utama' : 'Anggota'"></span>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <svg class="w-4 h-4 text-text-muted transition-transform duration-200" 
                                             :class="m.expanded ? 'rotate-180' : ''" 
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>

                                {{-- Card Accordion Body (Collapsible) --}}
                                <div x-show="m.expanded" x-transition class="p-3.5 space-y-3 text-xs">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Nama Lengkap Sesuai KTP *</label>
                                        <input type="text" 
                                               :name="'members['+idx+'][name]'" 
                                               x-model="m.name" 
                                               required 
                                               placeholder="Nama Lengkap"
                                               class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">NIK (16 Digit) *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][nik]'" 
                                                   x-model="m.nik" 
                                                   maxlength="16" 
                                                   pattern="[0-9]{16}" 
                                                   required 
                                                   placeholder="16 Digit NIK"
                                                   class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">No. KK (16 Digit) *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][no_kk]'" 
                                                   x-model="m.no_kk" 
                                                   maxlength="16" 
                                                   pattern="[0-9]{16}" 
                                                   required 
                                                   placeholder="16 Digit KK"
                                                   class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Tempat Lahir *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][birth_place]'" 
                                                   x-model="m.birth_place" 
                                                   required 
                                                   placeholder="Kota Lahir"
                                                   class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Tanggal Lahir *</label>
                                            <input type="date" 
                                                   :name="'members['+idx+'][birth_date]'" 
                                                   x-model="m.birth_date" 
                                                   required 
                                                   class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Jenis Kelamin *</label>
                                            <select :name="'members['+idx+'][gender]'" x-model="m.gender" required class="w-full px-3 py-2 rounded-lg border border-border text-xs bg-white">
                                                <option value="laki-laki">Laki-laki</option>
                                                <option value="perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Status Nikah *</label>
                                            <select :name="'members['+idx+'][marital_status]'" x-model="m.marital_status" required class="w-full px-3 py-2 rounded-lg border border-border text-xs bg-white">
                                                <option value="belum_menikah">Belum Menikah</option>
                                                <option value="menikah">Menikah</option>
                                                <option value="cerai_hidup">Cerai Hidup</option>
                                                <option value="cerai_mati">Cerai Mati</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">No. Paspor</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][no_passport]'" 
                                                   x-model="m.no_passport" 
                                                   placeholder="Opsional"
                                                   class="w-full px-3 py-2 rounded-lg border border-border text-xs">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Alamat Tinggal *</label>
                                        <textarea :name="'members['+idx+'][address]'" x-model="m.address" required rows="2" placeholder="Alamat lengkap domisili" class="w-full px-3 py-2 rounded-lg border border-border text-xs"></textarea>
                                    </div>

                                    {{-- Dokumen Upload Section --}}
                                    <div class="pt-3 border-t border-border space-y-2.5">
                                        <span class="text-[11px] font-bold text-text-body uppercase tracking-wide block">Unggah Berkas Dokumen</span>
                                        
                                        <div class="p-2.5 rounded-lg bg-paper border border-border/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-text-body">KTP / Identitas *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih KTP / Identitas" input-label="KTP / Identitas" error-key="members.0.ktp_file" ::name="'members['+idx+'][ktp_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                            <div class="flex items-center gap-1.5 mt-1">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-border-strong">
                                                <span class="text-[10px] text-text-body">Belum Punya KTP (Gunakan Akta Lahir/Ijazah)</span>
                                            </div>
                                        </div>

                                        <div class="p-2.5 rounded-lg bg-paper border border-border/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-text-body">Kartu Keluarga (KK) *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Kartu Keluarga" input-label="Kartu Keluarga" error-key="members.0.kk_file" ::name="'members['+idx+'][kk_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                        </div>

                                        <div x-show="isUnder17(m.birth_date)" class="p-2.5 rounded-lg bg-paper border border-border/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-text-body">Akta Kelahiran *</label>
                                            <x-file-input max-size-kb="10240" label="Pilih Akta Kelahiran" input-label="Akta Kelahiran" error-key="members.0.birth_certificate_file" ::name="'members['+idx+'][birth_certificate_file]'" ::required="isUnder17(m.birth_date)" accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="p-2 rounded-lg bg-paper border border-border/70">
                                                <label class="block text-[10px] font-semibold text-text-body">Paspor (Opsional)</label>
                                                <x-file-input max-size-kb="10240" label="Pilih Paspor" input-label="Paspor" error-key="members.0.passport_file" ::name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                            </div>
                                            <div class="p-2 rounded-lg bg-paper border border-border/70">
                                                <label class="block text-[10px] font-semibold text-text-body">Buku Nikah (Opsional)</label>
                                                <x-file-input max-size-kb="10240" label="Pilih Buku Nikah" input-label="Buku Nikah" error-key="members.0.marriage_book_file" ::name="'members['+idx+'][marriage_book_file]'" accept=".jpg,.jpeg,.png,.pdf" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                </div>
            </form>

            {{-- ═══════════════════════════════════════════════════════════════
                 RINGKASAN SEBELUM SUBMIT (Review Modal - User Request #13)
            ═══════════════════════════════════════════════════════════════ --}}
            <div x-show="reviewModalOpen" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
                 style="display: none;"
                 @keydown.escape.window="reviewModalOpen = false">
                
                <div class="bg-white rounded-3xl max-w-sm w-full max-h-[85vh] overflow-y-auto p-5 shadow-2xl space-y-4"
                     @click.outside="reviewModalOpen = false">
                    
                    <div class="text-center pb-2 border-b border-border">
                        <span class="w-12 h-12 rounded-2xl bg-sage text-primary inline-flex items-center justify-center mb-2">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <h3 class="text-base font-bold text-ink">Ringkasan Pendaftaran</h3>
                        <p class="text-xs text-text-body">Periksa kembali data sebelum menyimpan</p>
                    </div>

                    {{-- Summary Items --}}
                    <div class="space-y-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-paper space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-text-body">Paket:</span>
                                <span class="font-bold text-text-main text-right" x-text="selectedPackageName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-text-body">Sub-Paket:</span>
                                <span class="font-semibold text-text-main" x-text="selectedVariantName || 'Standar'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-text-body">Tipe Kamar:</span>
                                <span class="font-semibold text-text-main capitalize" x-text="selectedRoomType"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-text-body">Jumlah Jamaah:</span>
                                <span class="font-bold text-primary" x-text="mobileMembers.length + ' Orang'"></span>
                            </div>
                        </div>

                        {{-- Jamaah List --}}
                        <div class="p-3 rounded-xl bg-paper space-y-1">
                            <span class="text-text-body block font-semibold mb-1">Daftar Jamaah:</span>
                            <template x-for="(jm, jIdx) in mobileMembers" :key="jIdx">
                                <div class="flex justify-between py-0.5 border-b border-border last:border-0 text-[11px]">
                                    <span class="font-medium text-text-main" x-text="(jIdx + 1) + '. ' + (jm.name || 'Jamaah ' + (jIdx + 1))"></span>
                                    <span class="text-text-muted font-mono" x-text="jm.nik || '-'"></span>
                                </div>
                            </template>
                        </div>

                        {{-- Total Price --}}
                        <div class="p-3 rounded-xl bg-sage flex items-center justify-between">
                            <span class="font-bold text-xs text-primary">Estimasi Total Biaya:</span>
                            <span class="font-black text-sm text-primary" x-text="totalEstimatedPriceFormatted"></span>
                        </div>

                        {{-- Role Verification Status Notice --}}
                        @if(auth()->user()->isAgen())
                            <div class="p-2.5 rounded-xl bg-status-warning-bg text-status-warning text-[11px] border border-status-warning-border">
                                <strong>Status Verifikasi:</strong> Berkas akan berstatus <em>Menunggu Verifikasi Admin</em>.
                            </div>
                        @else
                            <div class="p-2.5 rounded-xl bg-status-success-bg text-status-success text-[11px] border border-status-success-border">
                                <strong>Status Verifikasi:</strong> Berkas akan <em>Langsung Terverifikasi (Valid)</em> otomatis.
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="pt-2 flex gap-2">
                        <button type="button" 
                                @click="reviewModalOpen = false" 
                                class="flex-1 py-2.5 rounded-xl border border-border-strong text-text-body text-xs font-bold hover:bg-paper cursor-pointer">
                            Koreksi Data
                        </button>
                        <button type="button" 
                                @click="confirmAndSubmit()" 
                                class="flex-1 py-2.5 rounded-xl bg-primary text-white text-xs font-bold hover:bg-primary-hover shadow-md cursor-pointer">
                            Konfirmasi & Kirim
                        </button>
                    </div>

                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 STICKY BOTTOM ACTION ON MOBILE
                 Docked right above bottom navigation bar without overlapping!
            ═══════════════════════════════════════════════════════════════ --}}
            <div class="lg:hidden fixed inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-border px-4 py-2.5 shadow-[0_-8px_20px_rgba(0,0,0,0.08)]"
                 style="bottom: calc(4rem + env(safe-area-inset-bottom, 0px));">
                <div class="flex items-center justify-between gap-3 max-w-md mx-auto">
                    <div class="min-w-0 flex-1">
                        <span class="text-[9px] text-text-body uppercase font-bold tracking-wider block">Estimasi Total</span>
                        <span class="text-sm sm:text-base font-black text-primary truncate block" x-text="totalEstimatedPriceFormatted"></span>
                    </div>

                    <button type="button" 
                            @click="openReviewModal()" 
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-95 shadow-md shrink-0 transition-all cursor-pointer">
                        <span>Ringkasan & Submit</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </div>
            </div>

        </div> {{-- End Mobile Layout (lg:hidden) --}}
    </div>

    @push('styles')
    <style>
        body:has(.manual-reg-page),
        main:has(.manual-reg-page) { background-color: #fff !important; }
        .manual-reg-page { width: 100%; background-color: #fff; }
        .manual-reg-page .bg-paper { background-color: #fff !important; }
        .manual-reg-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(340px, .8fr);
            align-items: end;
            gap: 2.5rem;
            min-height: 244px;
            margin: 0 auto 1.5rem;
            padding: 2.1rem 2.5rem;
            border-radius: 24px;
            color: #f5faf5;
            background: linear-gradient(118deg, #0b2f23 0%, #14523c 58%, #1d6a4e 100%);
            box-shadow: 0 16px 34px rgb(9 42 31 / .16);
        }
        .manual-reg-hero::after {
            position: absolute;
            z-index: -1;
            right: 11%;
            top: -154px;
            width: 350px;
            height: 350px;
            border: 1px solid rgb(233 245 221 / .14);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgb(233 245 221 / .035), 0 0 0 72px rgb(233 245 221 / .025);
            content: "";
        }
        .manual-reg-hero-main { position: relative; z-index: 1; }
        .manual-reg-back {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            margin-bottom: 1.4rem;
            color: rgb(245 250 245 / .82);
            font-size: .78rem;
            font-weight: 600;
            text-decoration: none;
            transition: color .18s ease;
        }
        .manual-reg-back:hover { color: #fff; }
        .manual-reg-back:focus-visible { outline: 2px solid #d9e7ac; outline-offset: 4px; border-radius: 4px; }
        .manual-reg-back svg { width: 17px; height: 17px; }
        .manual-reg-role {
            display: inline-flex;
            align-items: center;
            min-height: 26px;
            margin-left: .75rem;
            padding: .25rem .65rem;
            border: 1px solid rgb(233 245 221 / .24);
            border-radius: 999px;
            color: #e3efcf;
            background: rgb(255 255 255 / .07);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .02em;
            vertical-align: middle;
        }
        .manual-reg-hero h1 {
            max-width: 14ch;
            margin: 0;
            color: #fff;
            font-family: var(--font-display);
            font-size: 2.25rem;
            font-weight: 700;
            letter-spacing: -.025em;
            line-height: 1.08;
        }
        .manual-reg-hero-main > p {
            max-width: 54ch;
            margin: .7rem 0 0;
            color: #d6e4da;
            font-size: .95rem;
            line-height: 1.55;
        }
        .manual-reg-steps {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-self: end;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .manual-reg-steps li {
            position: relative;
            display: flex;
            align-items: center;
            gap: .65rem;
            min-width: 0;
            padding: .6rem .55rem;
            color: #e7f0e9;
        }
        .manual-reg-steps li + li::before {
            position: absolute;
            top: 50%;
            left: -.25rem;
            width: .5rem;
            height: 1px;
            background: rgb(233 245 221 / .32);
            content: "";
        }
        .manual-reg-steps li > span {
            display: grid;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            place-items: center;
            border: 1px solid rgb(233 245 221 / .36);
            border-radius: 50%;
            color: #fff;
            background: rgb(255 255 255 / .08);
            font-size: .78rem;
            font-weight: 700;
        }
        .manual-reg-steps li:first-child > span { color: #183a2b; border-color: #d9e7ac; background: #d9e7ac; }
        .manual-reg-steps b, .manual-reg-steps small { display: block; white-space: nowrap; }
        .manual-reg-steps b { color: #fff; font-size: .76rem; font-weight: 700; }
        .manual-reg-steps small { margin-top: .14rem; color: #c6d9cd; font-size: .64rem; }

        .manual-reg-desktop-form {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            align-items: start;
            gap: 1.1rem;
        }
        .manual-reg-panel {
            min-width: 0;
            border-color: #dfe6dc !important;
            border-radius: 16px !important;
            box-shadow: 0 5px 18px rgb(15 45 32 / .045);
        }
        .manual-reg-panel--package { grid-column: 1 / -1; }
        .manual-reg-panel--contact { grid-column: span 5; }
        .manual-reg-panel--passenger { grid-column: span 7; }
        .manual-reg-panel h3 { letter-spacing: -.015em; }
        .manual-reg-panel--passenger > template + div,
        .manual-reg-panel--passenger > div > template + div { border-color: #e4e9e1; }
        .manual-reg-submit { grid-column: 1 / -1; }
        .manual-reg-submit button {
            min-height: 48px;
            padding-inline: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 7px 16px rgb(20 82 60 / .16);
            transition: transform .18s ease, background-color .18s ease, box-shadow .18s ease;
        }
        .manual-reg-submit button:hover { transform: translateY(-1px); box-shadow: 0 10px 20px rgb(20 82 60 / .2); }
        .manual-reg-submit button:focus-visible { outline: 3px solid rgb(20 82 60 / .3); outline-offset: 3px; }
        .manual-reg-page input:not([type="checkbox"]):not([type="file"]),
        .manual-reg-page select,
        .manual-reg-page textarea {
            min-height: 44px;
            border-color: #cfd9cc;
            border-radius: 10px;
            background-color: #fff;
            transition: border-color .16s ease, box-shadow .16s ease;
        }
        .manual-reg-page textarea { min-height: 88px; }
        .manual-reg-page input:focus,
        .manual-reg-page select:focus,
        .manual-reg-page textarea:focus {
            border-color: #1d6a4e;
            outline: none;
            box-shadow: 0 0 0 3px rgb(29 106 78 / .13);
        }
        .manual-reg-page input[type="checkbox"] { accent-color: #14523c; }
        .manual-reg-page [role="button"] { border-radius: 14px; }
        .manual-reg-page [role="button"]:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgb(15 45 32 / .1); }
        .manual-reg-empty-package {
            display: flex;
            align-items: center;
            gap: .9rem;
            min-height: 104px;
            padding: 1.1rem;
            border: 1px dashed #b9c9b7;
            border-radius: 14px;
            background: #fff;
            color: #173b2c;
        }
        .manual-reg-empty-icon {
            display: grid;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 12px;
            color: #14523c;
            border: 1px solid #dfe6dc;
            background: #fff;
        }
        .manual-reg-empty-icon svg { width: 22px; height: 22px; }
        .manual-reg-empty-package b { display: block; font-size: .88rem; }
        .manual-reg-empty-package p { margin: .2rem 0 0; color: #52655a; font-size: .76rem; line-height: 1.45; }
        .manual-reg-empty-package a {
            flex: 0 0 auto;
            margin-left: auto;
            padding: .65rem .85rem;
            border-radius: 9px;
            color: #fff;
            background: #14523c;
            font-size: .74rem;
            font-weight: 700;
            text-decoration: none;
        }
        .manual-reg-empty-package a:hover { background: #0d3f2e; }
        .manual-reg-mobile { padding-top: .25rem; }
        .manual-reg-mobile form > div {
            border-color: #dfe6dc !important;
            border-radius: 15px !important;
            box-shadow: 0 5px 18px rgb(15 45 32 / .045);
        }
        .manual-reg-mobile .mobile-sticky-action { box-shadow: 0 -8px 20px rgb(15 45 32 / .07); }

        @media (max-width: 1279px) {
            .manual-reg-panel--contact { grid-column: span 5; }
            .manual-reg-panel--passenger { grid-column: span 7; }
            .manual-reg-hero { grid-template-columns: minmax(0, 1fr) minmax(320px, .9fr); padding-inline: 2rem; }
        }
        @media (max-width: 1023px) {
            .manual-reg-hero {
                grid-template-columns: 1fr;
                gap: 1.4rem;
                min-height: 0;
                padding: 1.5rem;
                border-radius: 20px;
            }
            .manual-reg-hero::after { right: -170px; top: -220px; }
            .manual-reg-back { margin-bottom: 1rem; }
            .manual-reg-hero h1 { max-width: 18ch; font-size: 1.8rem; }
            .manual-reg-hero-main > p { margin-top: .45rem; font-size: .86rem; }
            .manual-reg-steps { max-width: 560px; }
            .manual-reg-desktop-form { grid-template-columns: 1fr; }
            .manual-reg-panel--package,
            .manual-reg-panel--contact,
            .manual-reg-panel--passenger,
            .manual-reg-submit { grid-column: 1; }
        }
        @media (max-width: 639px) {
            .manual-reg-hero { gap: 1rem; margin-bottom: 1rem; padding: 1.1rem; border-radius: 16px; }
            .manual-reg-back { margin-bottom: .75rem; font-size: .72rem; }
            .manual-reg-role { min-height: 23px; margin-left: .35rem; padding: .2rem .5rem; font-size: .63rem; }
            .manual-reg-hero h1 { max-width: 15ch; font-size: 1.65rem; }
            .manual-reg-hero-main > p { max-width: 34ch; font-size: .79rem; }
            .manual-reg-steps li { gap: .4rem; padding: .45rem .2rem; }
            .manual-reg-steps li > span { flex-basis: 28px; width: 28px; height: 28px; font-size: .7rem; }
            .manual-reg-steps b { font-size: .66rem; }
            .manual-reg-steps small { display: none; }
            .manual-reg-mobile { padding-top: 0; }
            .manual-reg-mobile form > div { padding: .95rem !important; }
            .manual-reg-empty-package { align-items: flex-start; gap: .65rem; padding: .8rem; }
            .manual-reg-empty-icon { flex-basis: 36px; width: 36px; height: 36px; }
            .manual-reg-empty-package a { align-self: center; padding: .55rem .65rem; font-size: .67rem; }
        }
        @media (min-width: 1024px) and (max-width: 1359px) {
            .manual-reg-panel--contact,
            .manual-reg-panel--passenger { grid-column: 1 / -1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .manual-reg-back,
            .manual-reg-submit button,
            .manual-reg-page [role="button"] { transition: none; }
            .manual-reg-page [role="button"]:hover,
            .manual-reg-submit button:hover { transform: none; }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        function manualRegistrationForm() {
            const oldMemberInput = @js(old('members', []));
            const oldMembers = Array.isArray(oldMemberInput) ? oldMemberInput : [];
            const makeMember = (data = {}) => ({
                name: data.name || '',
                nik: data.nik || '',
                no_kk: data.no_kk || '',
                no_passport: data.no_passport || '',
                birth_place: data.birth_place || '',
                birth_date: data.birth_date || '',
                gender: data.gender || 'laki-laki',
                marital_status: data.marital_status || 'belum_menikah',
                address: data.address || '',
                has_ktp: !(data.has_ktp === '0' || data.has_ktp === false),
                expanded: true,
            });
            const initialMembers = [makeMember(oldMembers[0] || {})];

            return {
                // Desktop repeater state
                members: initialMembers.map(m => ({ ...m })),

                // Mobile repeater state
                mobileMembers: initialMembers.map(m => ({ ...m })),
                pjEmail: @js(old('penanggung_jawab.email')),
                pjPhone: @js(old('penanggung_jawab.phone')),
                needsContact: @js(!auth()->user()->isAdmin()),
                reviewModalOpen: false,
                changePackageOpen: false,

                // Shared package state
                selectedPackageId: '{{ old("package_id", $selectedPackage?->id ?? "") }}',
                selectedVariantId: '{{ old("package_variant_id", $selectedVariantId ?? "") }}',
                selectedRoomType: '{{ old("room_type", $selectedRoomType ?? "quad") }}',
                packages: @js($packageOptions),
                availableVariants: [],
                selectedPackageName: '',
                selectedVariantName: '',

                init() {
                    if (this.selectedPackageId) {
                        this.onPackageChange();
                        if ('{{ old("package_variant_id", $selectedVariantId ?? "") }}') {
                            this.selectedVariantId = '{{ old("package_variant_id", $selectedVariantId ?? "") }}';
                        }
                    }
                },

                onPackageChange() {
                    this.selectedVariantId = '';
                    this.availableVariants = [];
                    this.selectedPackageName = '';

                    const pkg = this.packages.find(p => p.id == this.selectedPackageId);
                    if (pkg) {
                        this.selectedPackageName = pkg.name;
                        this.availableVariants = pkg.variants || [];
                        if (this.availableVariants.length > 0 && !this.selectedVariantId) {
                            this.selectedVariantId = this.availableVariants[0].id;
                        }
                    }
                },

                get currentPackage() {
                    return this.packages.find(p => p.id == this.selectedPackageId) || null;
                },

                get selectedVariantName() {
                    if (!this.selectedVariantId) return '';
                    const v = this.availableVariants.find(v => v.id == this.selectedVariantId);
                    return v ? v.name : '';
                },

                get unitPrice() {
                    const pkg = this.currentPackage;
                    if (!pkg) return 0;
                    if (this.selectedVariantId && pkg.variants) {
                        const v = pkg.variants.find(v => v.id == this.selectedVariantId);
                        if (v && v.prices) {
                            const p = v.prices.find(pr => pr.room_type === this.selectedRoomType);
                            if (p) return parseFloat(p.promo_price || p.normal_price || 0);
                        }
                        if (v && v.lowest_price) return parseFloat(v.lowest_price);
                    }
                    return parseFloat(pkg.price || 0);
                },

                isUnder17(birthDate) {
                    if (!birthDate) return false;
                    const birth = new Date(birthDate + 'T00:00:00');
                    const today = new Date();
                    let age = today.getFullYear() - birth.getFullYear();
                    const anniversary = new Date(birth);
                    anniversary.setFullYear(birth.getFullYear() + age);
                    if (today < anniversary) age--;
                    return age < 17;
                },

                get totalEstimatedPrice() {
                    return this.unitPrice * (this.mobileMembers ? this.mobileMembers.length : 1);
                },

                get totalEstimatedPriceFormatted() {
                    if (this.totalEstimatedPrice <= 0) return 'Rp 0';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(this.totalEstimatedPrice);
                },

                openReviewModal() {
                    if (!this.selectedPackageId) {
                        alert('Silakan pilih paket terlebih dahulu.');
                        return;
                    }
                    if (this.needsContact && !this.pjEmail && !this.pjPhone) {
                        alert('Agen wajib mengisi email atau nomor WhatsApp jamaah.');
                        return;
                    }
                    const m = this.mobileMembers[0];
                    if (!m.name || !m.nik || !m.no_kk || !m.birth_date) {
                        m.expanded = true;
                        alert('Mohon lengkapi nama, NIK, No. KK, dan tanggal lahir jamaah.');
                        return;
                    }
                    if (m.nik.length !== 16 || m.no_kk.length !== 16) {
                        m.expanded = true;
                        alert('NIK dan No. KK harus tepat 16 digit angka.');
                        return;
                    }
                    this.reviewModalOpen = true;
                },

                confirmAndSubmit() {
                    const form = document.getElementById('mobile-manual-reg-form');
                    if (form) {
                        form.submit();
                    }
                }
            };
        }
    </script>
    @endpush
</x-layouts.admin>
