<x-layouts.admin title="Daftarkan Jamaah Baru">
    <div class="max-w-4xl mx-auto" x-data="manualRegistrationForm()">
        @if ($errors->any())
            <div class="p-4 rounded-xl bg-status-danger-bg text-status-danger mb-6">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════
             DESKTOP LAYOUT (LOCKED — PRESERVED 100% UNCHANGED)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="hidden lg:block space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-ink">Daftarkan Jamaah Baru</h1>
                <p class="text-sm text-text-body">Buat pendaftaran jamaah baru secara manual.</p>
            </div>

            <form action="{{ route($manualRegistrationStoreRoute) }}" method="POST" enctype="multipart/form-data" id="desktop-manual-reg-form" class="space-y-6">
                @csrf
                
                <div class="bg-white rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-bold text-ink mb-4">1. Data Penanggung Jawab (Akun Jamaah)</h3>
                    @if(auth()->user()->isAdmin())
                        <div class="mb-4 max-w-sm">
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Sumber Pendaftaran *</label>
                            <select name="registration_source" required class="w-full px-4 py-2.5 rounded-xl border border-border">
                                <option value="walk_in" @selected(old('registration_source', 'walk_in') === 'walk_in')>Datang ke kantor</option>
                                <option value="whatsapp" @selected(old('registration_source') === 'whatsapp')>WhatsApp</option>
                                <option value="telepon" @selected(old('registration_source') === 'telepon')>Telepon</option>
                            </select>
                        </div>
                        <div class="max-w-sm">
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Atribusikan ke Agen (opsional)</label>
                            <select name="agent_id" class="w-full px-4 py-2.5 rounded-xl border border-border">
                                <option value="">Kantor pusat / langsung</option>
                                @foreach($agents as $agent)<option value="{{ $agent->id }}" @selected((string) old('agent_id') === (string) $agent->id)>{{ $agent->name }} — {{ $agent->agent_code }}</option>@endforeach
                            </select>
                            @error('agent_id')<p class="mt-1 text-xs text-status-danger">{{ $message }}</p>@enderror
                        </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Nama Penanggung Jawab *</label>
                            <input type="text" name="penanggung_jawab[name]" value="{{ old('penanggung_jawab.name') }}" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Email *</label>
                            <input type="email" name="penanggung_jawab[email]" value="{{ old('penanggung_jawab.email') }}" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">No. WhatsApp *</label>
                            <input type="text" name="penanggung_jawab[phone]" value="{{ old('penanggung_jawab.phone') }}" required class="w-full px-4 py-2.5 rounded-xl border border-border focus:border-primary focus:ring focus:ring-primary/20">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-border p-6">
                    <h3 class="text-lg font-bold text-ink mb-4">2. Pilih Paket & Varian</h3>

                    <div>
                        <label class="block text-xs font-semibold text-text-body uppercase mb-2">Paket *</label>
                        <input type="hidden" name="package_id" :value="selectedPackageId">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            @foreach($packages as $pkg)
                                <x-package-pick-card
                                    :package="$pkg"
                                    @click="selectedPackageId = {{ $pkg->id }}; onPackageChange()"
                                    x-bind:class="selectedPackageId == {{ $pkg->id }} ? 'ring-2 ring-primary border-primary shadow-md' : ''" />
                            @endforeach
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

                <div class="bg-white rounded-2xl border border-border p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-ink">3. Data Jamaah</h3>
                        <button type="button" @click="addDesktopMember()" class="px-3 py-1.5 bg-primary text-white text-xs font-bold rounded-lg">+ Tambah Jamaah</button>
                    </div>
                    
                    <template x-for="(m, idx) in members" :key="idx">
                        <div class="p-4 mb-4 border border-border rounded-xl bg-paper">
                            <div class="flex justify-between font-bold mb-3">
                                <span x-text="'Jamaah ' + (idx + 1)"></span>
                                <button type="button" x-show="members.length > 1" @click="members.splice(idx, 1)" class="text-status-danger text-xs">Hapus</button>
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
                                    <label class="block text-xs font-semibold text-text-body uppercase mb-1">Hubungan Keluarga *</label>
                                    <select :name="'members['+idx+'][relationship]'" x-model="m.relationship" required class="w-full px-3 py-2 rounded-lg border border-border">
                                        <option value="diri_sendiri">Diri Sendiri</option>
                                        <option value="suami">Suami</option>
                                        <option value="istri">Istri</option>
                                        <option value="anak">Anak</option>
                                        <option value="orang_tua">Orang Tua</option>
                                        <option value="saudara">Saudara</option>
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
                                            <input type="file" :name="'members['+idx+'][ktp_file]'" required accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                            <div class="mt-1 flex items-center gap-2">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-border-strong">
                                                <span class="text-[10px]">Belum Punya KTP (Gunakan Akta/Ijazah)</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Kartu Keluarga (KK) *</label>
                                            <input type="file" :name="'members['+idx+'][kk_file]'" required accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Paspor (Opsional)</label>
                                            <input type="file" :name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-text-body uppercase mb-1">Buku Nikah (Opsional)</label>
                                            <input type="file" :name="'members['+idx+'][marriage_book_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-primary text-white font-bold rounded-xl">Daftarkan Jamaah</button>
                </div>
            </form>
        </div> {{-- End Desktop Layout --}}

        {{-- ═══════════════════════════════════════════════════════════════
             MOBILE LAYOUT (MARKETPLACE CHECKOUT FLOW — lg:hidden)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="lg:hidden space-y-4 pb-36">

            {{-- Mobile Header with Role Indicator --}}
            <div class="bg-white rounded-2xl border border-border p-3.5 flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <a href="{{ auth()->user()->isAgen() ? route('agen.bookings.index') : route('admin.registrations.index') }}"
                       class="w-8 h-8 rounded-xl bg-sage flex items-center justify-center text-text-body hover:text-ink active:scale-95 transition-all">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-sm font-bold text-ink">Tambah Jamaah</h1>
                        <p class="text-[10px] text-text-body">Alur Pendaftaran Cepat</p>
                    </div>
                </div>

                @if(auth()->user()->isAgen())
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-status-warning-bg text-status-warning text-[10px] font-bold border border-status-warning-border">
                        <span class="w-1.5 h-1.5 rounded-full bg-status-warning"></span>
                        Agen
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-status-success-bg text-status-success text-[10px] font-bold border border-status-success-border">
                        <span class="w-1.5 h-1.5 rounded-full bg-status-success"></span>
                        Admin
                    </span>
                @endif
            </div>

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
                    <div class="flex items-center justify-between pb-2 border-b border-border">
                        <span class="text-xs font-bold uppercase tracking-wider text-text-body">Paket yang Dipilih</span>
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
                                @foreach($packages as $pkg)
                                    <x-package-pick-card
                                        :package="$pkg"
                                        @click="selectedPackageId = {{ $pkg->id }}; onPackageChange(); changePackageOpen = false"
                                        x-bind:class="selectedPackageId == {{ $pkg->id }} ? 'ring-2 ring-primary border-primary shadow-md' : ''" />
                                @endforeach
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

                {{-- CARD 2: Data Penanggung Jawab (Akun Jamaah) --}}
                <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-border">
                        <span class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">1</span>
                        <div>
                            <h3 class="text-xs font-bold text-ink uppercase tracking-wider">Data Penanggung Jawab</h3>
                            <p class="text-[10px] text-text-muted">Akun pemesan & penerima kuitansi resmi</p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">Nama Lengkap Penanggung Jawab *</label>
                            <input type="text" 
                                   name="penanggung_jawab[name]" 
                                   x-model="pjName" 
                                   required 
                                   placeholder="Contoh: H. Ahmad Subardjo"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">Email Aktif *</label>
                            <input type="email" 
                                   name="penanggung_jawab[email]" 
                                   x-model="pjEmail" 
                                   required 
                                   placeholder="email@example.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">No. WhatsApp / HP *</label>
                            <input type="text" 
                                   name="penanggung_jawab[phone]" 
                                   x-model="pjPhone" 
                                   required 
                                   placeholder="08123456789"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs focus:border-primary focus:ring-1 focus:ring-primary">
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
                        <div>
                            <label class="block text-[11px] font-bold text-text-body uppercase mb-1">Atribusikan ke Agen (opsional)</label>
                            <select name="agent_id" class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs">
                                <option value="">Kantor pusat / langsung</option>
                                @foreach($agents as $agent)<option value="{{ $agent->id }}" @selected((string) old('agent_id') === (string) $agent->id)>{{ $agent->name }} — {{ $agent->agent_code }}</option>@endforeach
                            </select>
                            @error('agent_id')<p class="mt-1 text-xs text-status-danger">{{ $message }}</p>@enderror
                        </div>
                    @endif
                </div>

                {{-- CARD 3: Data Calon Jamaah (Dynamic Stepper & Collapsible Cards - User Request #6 & #11) --}}
                <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-border">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">2</span>
                            <div>
                                <h3 class="text-xs font-bold text-ink uppercase tracking-wider">Data Calon Jamaah</h3>
                                <p class="text-[10px] text-text-muted">Identitas & Berkas Pendaftaran</p>
                            </div>
                        </div>

                        {{-- Quantity Stepper Selector (User Request #6) --}}
                        <div class="flex items-center gap-1.5 bg-sage p-1 rounded-xl">
                            <button type="button" 
                                    @click="removeLastMobileMember()" 
                                    class="w-7 h-7 rounded-lg bg-white shadow-2xs flex items-center justify-center text-xs font-black text-text-body active:scale-95 disabled:opacity-40 cursor-pointer"
                                    :disabled="mobileMembers.length <= 1">-</button>
                            <span class="px-2 text-xs font-bold text-primary" x-text="mobileMembers.length + ' Jamaah'"></span>
                            <button type="button" 
                                    @click="addMobileMember()" 
                                    class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center text-xs font-black active:scale-95 cursor-pointer">+</button>
                        </div>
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
                                        <button type="button" 
                                                x-show="mobileMembers.length > 1" 
                                                @click.stop="removeMobileMember(idx)" 
                                                class="text-status-danger hover:text-status-danger text-[11px] font-semibold p-1 cursor-pointer">
                                            Hapus
                                        </button>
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

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Jenis Kelamin *</label>
                                            <select :name="'members['+idx+'][gender]'" x-model="m.gender" required class="w-full px-3 py-2 rounded-lg border border-border text-xs bg-white">
                                                <option value="laki-laki">Laki-laki</option>
                                                <option value="perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-text-body uppercase mb-1">Hubungan *</label>
                                            <select :name="'members['+idx+'][relationship]'" x-model="m.relationship" required class="w-full px-3 py-2 rounded-lg border border-border text-xs bg-white">
                                                <option value="diri_sendiri">Diri Sendiri</option>
                                                <option value="suami">Suami</option>
                                                <option value="istri">Istri</option>
                                                <option value="anak">Anak</option>
                                                <option value="orang_tua">Orang Tua</option>
                                                <option value="saudara">Saudara</option>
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
                                            <input type="file" :name="'members['+idx+'][ktp_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                            <div class="flex items-center gap-1.5 mt-1">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-border-strong">
                                                <span class="text-[10px] text-text-body">Belum Punya KTP (Gunakan Akta Lahir/Ijazah)</span>
                                            </div>
                                        </div>

                                        <div class="p-2.5 rounded-lg bg-paper border border-border/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-text-body">Kartu Keluarga (KK) *</label>
                                            <input type="file" :name="'members['+idx+'][kk_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="p-2 rounded-lg bg-paper border border-border/70">
                                                <label class="block text-[10px] font-semibold text-text-body">Paspor (Opsional)</label>
                                                <input type="file" :name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[10px]">
                                            </div>
                                            <div class="p-2 rounded-lg bg-paper border border-border/70">
                                                <label class="block text-[10px] font-semibold text-text-body">Buku Nikah (Opsional)</label>
                                                <input type="file" :name="'members['+idx+'][marriage_book_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[10px]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Add Member Button --}}
                    <button type="button" 
                            @click="addMobileMember()" 
                            class="w-full py-2.5 rounded-xl border border-dashed border-primary text-primary bg-sage/50 hover:bg-sage text-xs font-bold flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        <span>+ Tambah Jamaah Berikutnya</span>
                    </button>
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
                                <span class="text-text-body">Penanggung Jawab:</span>
                                <span class="font-semibold text-text-main" x-text="pjName"></span>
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
                relationship: data.relationship || 'diri_sendiri',
                marital_status: data.marital_status || 'belum_menikah',
                address: data.address || '',
                has_ktp: !(data.has_ktp === '0' || data.has_ktp === false),
                expanded: true,
            });
            const initialMembers = oldMembers.length ? oldMembers.map(makeMember) : [makeMember()];

            return {
                // Desktop repeater state
                members: initialMembers.map(m => ({ ...m })),

                // Mobile repeater state
                mobileMembers: initialMembers.map(m => ({ ...m })),
                pjName: '{{ old("penanggung_jawab.name") }}',
                pjEmail: '{{ old("penanggung_jawab.email") }}',
                pjPhone: '{{ old("penanggung_jawab.phone") }}',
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

                get totalEstimatedPrice() {
                    return this.unitPrice * (this.mobileMembers ? this.mobileMembers.length : 1);
                },

                get totalEstimatedPriceFormatted() {
                    if (this.totalEstimatedPrice <= 0) return 'Rp 0';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(this.totalEstimatedPrice);
                },

                addDesktopMember() {
                    this.members.push(makeMember());
                },

                addMobileMember() {
                    this.mobileMembers.forEach(m => m.expanded = false);
                    this.mobileMembers.push(makeMember({
                        relationship: 'anak',
                        address: this.mobileMembers[0]?.address || '',
                    }));
                },

                removeMobileMember(idx) {
                    if (this.mobileMembers.length > 1) {
                        this.mobileMembers.splice(idx, 1);
                    }
                },

                removeLastMobileMember() {
                    if (this.mobileMembers.length > 1) {
                        this.mobileMembers.pop();
                    }
                },

                openReviewModal() {
                    if (!this.selectedPackageId) {
                        alert('Silakan pilih paket terlebih dahulu.');
                        return;
                    }
                    if (!this.pjName || !this.pjEmail || !this.pjPhone) {
                        alert('Mohon lengkapi Data Penanggung Jawab.');
                        return;
                    }
                    for (let i = 0; i < this.mobileMembers.length; i++) {
                        const m = this.mobileMembers[i];
                        if (!m.name || !m.nik || !m.no_kk) {
                            m.expanded = true;
                            alert('Mohon lengkapi Nama, NIK (16 digit), dan No. KK untuk Jamaah ke-' + (i + 1));
                            return;
                        }
                        if (m.nik.length !== 16 || m.no_kk.length !== 16) {
                            m.expanded = true;
                            alert('NIK dan No. KK harus tepat 16 digit angka (Jamaah ke-' + (i + 1) + ')');
                            return;
                        }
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
