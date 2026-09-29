<x-layouts.admin title="Daftarkan Jamaah Baru">
    <div class="max-w-4xl mx-auto" x-data="manualRegistrationForm()">
        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 text-red-800 mb-6">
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
                <h1 class="text-2xl font-bold text-[#12271E]">Daftarkan Jamaah Baru</h1>
                <p class="text-sm text-[#526057]">Buat pendaftaran jamaah baru secara manual.</p>
            </div>

            <form action="{{ route('admin.manual-registration.store') }}" method="POST" enctype="multipart/form-data" id="desktop-manual-reg-form" class="space-y-6">
                @csrf
                
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-6">
                    <h3 class="text-lg font-bold text-[#12271E] mb-4">1. Data Penanggung Jawab (Akun Jamaah)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Nama Penanggung Jawab *</label>
                            <input type="text" name="penanggung_jawab[name]" value="{{ old('penanggung_jawab.name') }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Email *</label>
                            <input type="email" name="penanggung_jawab[email]" value="{{ old('penanggung_jawab.email') }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">No. WhatsApp *</label>
                            <input type="text" name="penanggung_jawab[phone]" value="{{ old('penanggung_jawab.phone') }}" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-6">
                    <h3 class="text-lg font-bold text-[#12271E] mb-4">2. Pilih Paket & Varian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Paket *</label>
                            <select name="package_id" required x-model="selectedPackageId" @change="onPackageChange()" class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                                <option value="">-- Pilih Paket --</option>
                                @foreach($packages as $pkg)
                                    <option value="{{ $pkg->id }}">{{ $pkg->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Sub-Paket / Varian</label>
                            <select name="package_variant_id" x-model="selectedVariantId" class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                                <option value="">-- Pilih Varian (Jika Ada) --</option>
                                <template x-for="variant in availableVariants" :key="variant.id">
                                    <option :value="variant.id" x-text="variant.name"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Tipe Kamar *</label>
                            <select name="room_type" required class="w-full px-4 py-2.5 rounded-xl border border-[#E0E7DC] focus:border-[#1B3B2B] focus:ring focus:ring-[#1B3B2B]/20">
                                <option value="quad">Quad (4 Orang)</option>
                                <option value="triple">Triple (3 Orang)</option>
                                <option value="double">Double (2 Orang)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Info harga paket/varian yang dipilih --}}
                    <template x-if="selectedPackageName">
                        <div class="mt-3 p-3 bg-[#EFF3EB] rounded-xl border border-[#D5DFD1] text-xs text-[#1B3B2B]">
                            <span class="font-bold">Paket terpilih:</span> <span x-text="selectedPackageName"></span>
                            <template x-if="selectedVariantName">
                                <span> — Varian: <span class="font-semibold" x-text="selectedVariantName"></span></span>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-[#12271E]">3. Data Jamaah</h3>
                        <button type="button" @click="members.push(members.length + 1)" class="px-3 py-1.5 bg-[#1B3B2B] text-white text-xs font-bold rounded-lg">+ Tambah Jamaah</button>
                    </div>
                    
                    <template x-for="(m, idx) in members" :key="idx">
                        <div class="p-4 mb-4 border border-[#E0E7DC] rounded-xl bg-[#F8FAF7]">
                            <div class="flex justify-between font-bold mb-3">
                                <span x-text="'Jamaah ' + (idx + 1)"></span>
                                <button type="button" x-show="members.length > 1" @click="members.splice(idx, 1)" class="text-red-500 text-xs">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Nama Lengkap *</label>
                                    <input type="text" :name="'members['+idx+'][name]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">NIK (16 Digit) *</label>
                                    <input type="text" :name="'members['+idx+'][nik]'" maxlength="16" pattern="[0-9]{16}" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">No. KK (16 Digit) *</label>
                                    <input type="text" :name="'members['+idx+'][no_kk]'" maxlength="16" pattern="[0-9]{16}" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">No. Paspor (Opsional)</label>
                                    <input type="text" :name="'members['+idx+'][no_passport]'" class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Tempat Lahir *</label>
                                    <input type="text" :name="'members['+idx+'][birth_place]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Tanggal Lahir *</label>
                                    <input type="date" :name="'members['+idx+'][birth_date]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Jenis Kelamin *</label>
                                    <select :name="'members['+idx+'][gender]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                        <option value="laki-laki">Laki-laki</option>
                                        <option value="perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Hubungan Keluarga *</label>
                                    <select :name="'members['+idx+'][relationship]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                        <option value="diri_sendiri">Diri Sendiri</option>
                                        <option value="suami">Suami</option>
                                        <option value="istri">Istri</option>
                                        <option value="anak">Anak</option>
                                        <option value="orang_tua">Orang Tua</option>
                                        <option value="saudara">Saudara</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Status Pernikahan *</label>
                                    <select :name="'members['+idx+'][marital_status]'" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]">
                                        <option value="belum_menikah">Belum Menikah</option>
                                        <option value="menikah">Menikah</option>
                                        <option value="cerai_hidup">Cerai Hidup</option>
                                        <option value="cerai_mati">Cerai Mati</option>
                                    </select>
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Alamat *</label>
                                    <textarea :name="'members['+idx+'][address]'" required rows="2" class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC]"></textarea>
                                </div>
                                
                                {{-- Document Uploads --}}
                                <div class="col-span-1 md:col-span-2 pt-4 border-t border-[#E0E7DC]">
                                    <h4 class="text-sm font-semibold mb-3">Unggah Dokumen</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">KTP / Identitas *</label>
                                            <input type="file" :name="'members['+idx+'][ktp_file]'" required accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                            <div class="mt-1 flex items-center gap-2">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-[#CCD8C7]">
                                                <span class="text-[10px]">Belum Punya KTP (Gunakan Akta/Ijazah)</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Kartu Keluarga (KK) *</label>
                                            <input type="file" :name="'members['+idx+'][kk_file]'" required accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Paspor (Opsional)</label>
                                            <input type="file" :name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-[#526057] uppercase mb-1">Buku Nikah (Opsional)</label>
                                            <input type="file" :name="'members['+idx+'][marriage_book_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-[#1B3B2B] text-white font-bold rounded-xl">Daftarkan Jamaah</button>
                </div>
            </form>
        </div> {{-- End Desktop Layout --}}

        {{-- ═══════════════════════════════════════════════════════════════
             MOBILE LAYOUT (MARKETPLACE CHECKOUT FLOW — lg:hidden)
        ═══════════════════════════════════════════════════════════════ --}}
        <div class="lg:hidden space-y-4 pb-36">

            {{-- Mobile Header with Role Indicator --}}
            <div class="bg-white rounded-2xl border border-[#E0E7DC] p-3.5 flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-2.5">
                    <a href="{{ auth()->user()->isAgen() ? route('agen.bookings.index') : route('admin.registrations.index') }}"
                       class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center text-gray-700 hover:text-[#12271E] active:scale-95 transition-all">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-sm font-bold text-[#12271E]">Tambah Jamaah</h1>
                        <p class="text-[10px] text-[#526057]">Alur Pendaftaran Cepat</p>
                    </div>
                </div>

                @if(auth()->user()->isAgen())
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Agen
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Admin
                    </span>
                @endif
            </div>

            {{-- Form Pendaftaran Mobile --}}
            <form action="{{ route('admin.manual-registration.store') }}" 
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
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Paket yang Dipilih</span>
                        <button type="button" 
                                @click="changePackageOpen = !changePackageOpen"
                                class="text-xs font-bold text-[#1B3B2B] hover:underline flex items-center gap-1 cursor-pointer">
                            <span x-text="changePackageOpen ? 'Tutup Pilihan' : 'Ubah Opsi'"></span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="changePackageOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Selected Package Summary Display --}}
                    <template x-if="currentPackage">
                        <div class="flex items-start gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 shrink-0 border border-gray-200">
                                <img :src="currentPackage.thumbnail || 'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fm=webp&fit=crop&w=120&q=70'" 
                                     alt="Paket" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-xs text-[#12271E] leading-snug" x-text="currentPackage.name"></h3>
                                <p class="text-[11px] text-[#526057] mt-0.5" x-text="(currentPackage.duration ? currentPackage.duration + ' Hari • ' : '') + (currentPackage.departure_date_formatted || 'Jadwal Reguler')"></p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-[#EFF3EB] text-[#1B3B2B] text-[10px] font-bold" x-text="selectedVariantName || 'Standar'"></span>
                                    <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-[10px] font-bold capitalize" x-text="selectedRoomType"></span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-black text-[#1B3B2B] block" x-text="unitPrice ? 'Rp ' + new Intl.NumberFormat('id-ID').format(unitPrice) : '-'"></span>
                                <span class="text-[9px] text-gray-400">/ orang</span>
                            </div>
                        </div>
                    </template>

                    <template x-if="!currentPackage">
                        <div class="p-3 rounded-xl bg-amber-50 text-amber-800 text-xs border border-amber-200">
                            Silakan pilih paket Umrah / Haji di bawah ini.
                        </div>
                    </template>

                    {{-- Package / Variant / Room Options Picker (Collapsible / Expandable) --}}
                    <div x-show="changePackageOpen || !selectedPackageId" x-transition class="pt-3 border-t border-gray-100 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Paket:</label>
                            <select x-model="selectedPackageId" @change="onPackageChange()" class="w-full px-3 py-2 rounded-xl border border-[#E0E7DC] text-xs font-medium bg-white focus:border-[#1B3B2B] focus:ring-1 focus:ring-[#1B3B2B]">
                                <option value="">-- Pilih Paket --</option>
                                @foreach($packages as $pkg)
                                    <option value="{{ $pkg->id }}">{{ $pkg->name }} (Sisa {{ $pkg->remaining_quota }} Kursi)</option>
                                @endforeach
                            </select>
                        </div>

                        <template x-if="availableVariants.length > 0">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Sub-Paket:</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <template x-for="v in availableVariants" :key="v.id">
                                        <button type="button" 
                                                @click="selectedVariantId = v.id"
                                                class="p-2 rounded-xl border text-left transition-all text-xs cursor-pointer"
                                                :class="selectedVariantId == v.id ? 'border-[#1B3B2B] bg-[#EFF3EB] text-[#1B3B2B] font-bold ring-1 ring-[#1B3B2B]' : 'border-gray-200 bg-white text-gray-700'">
                                            <span x-text="v.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Tipe Kamar:</label>
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="rtype in ['quad', 'triple', 'double']" :key="rtype">
                                    <button type="button" 
                                            @click="selectedRoomType = rtype"
                                            class="p-2 rounded-xl border text-center transition-all text-xs cursor-pointer"
                                            :class="selectedRoomType === rtype ? 'border-[#1B3B2B] bg-[#1B3B2B] text-white font-bold' : 'border-gray-200 bg-gray-50 text-gray-700'">
                                        <span class="capitalize" x-text="rtype === 'quad' ? 'Quad (4)' : (rtype === 'triple' ? 'Triple (3)' : 'Double (2)')"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: Data Penanggung Jawab (Akun Jamaah) --}}
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 shadow-2xs space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
                        <span class="w-6 h-6 rounded-full bg-[#1B3B2B] text-white text-xs font-bold flex items-center justify-center">1</span>
                        <div>
                            <h3 class="text-xs font-bold text-[#12271E] uppercase tracking-wider">Data Penanggung Jawab</h3>
                            <p class="text-[10px] text-gray-400">Akun pemesan & penerima kuitansi resmi</p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#526057] uppercase mb-1">Nama Lengkap Penanggung Jawab *</label>
                            <input type="text" 
                                   name="penanggung_jawab[name]" 
                                   x-model="pjName" 
                                   required 
                                   placeholder="Contoh: H. Ahmad Subardjo"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-[#E0E7DC] text-xs focus:border-[#1B3B2B] focus:ring-1 focus:ring-[#1B3B2B]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#526057] uppercase mb-1">Email Aktif *</label>
                            <input type="email" 
                                   name="penanggung_jawab[email]" 
                                   x-model="pjEmail" 
                                   required 
                                   placeholder="email@example.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-[#E0E7DC] text-xs focus:border-[#1B3B2B] focus:ring-1 focus:ring-[#1B3B2B]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#526057] uppercase mb-1">No. WhatsApp / HP *</label>
                            <input type="text" 
                                   name="penanggung_jawab[phone]" 
                                   x-model="pjPhone" 
                                   required 
                                   placeholder="08123456789"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-[#E0E7DC] text-xs focus:border-[#1B3B2B] focus:ring-1 focus:ring-[#1B3B2B]">
                        </div>
                    </div>
                </div>

                {{-- CARD 3: Data Calon Jamaah (Dynamic Stepper & Collapsible Cards - User Request #6 & #11) --}}
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-[#1B3B2B] text-white text-xs font-bold flex items-center justify-center">2</span>
                            <div>
                                <h3 class="text-xs font-bold text-[#12271E] uppercase tracking-wider">Data Calon Jamaah</h3>
                                <p class="text-[10px] text-gray-400">Identitas & Berkas Pendaftaran</p>
                            </div>
                        </div>

                        {{-- Quantity Stepper Selector (User Request #6) --}}
                        <div class="flex items-center gap-1.5 bg-gray-100 p-1 rounded-xl">
                            <button type="button" 
                                    @click="removeLastMobileMember()" 
                                    class="w-7 h-7 rounded-lg bg-white shadow-2xs flex items-center justify-center text-xs font-black text-gray-700 active:scale-95 disabled:opacity-40 cursor-pointer"
                                    :disabled="mobileMembers.length <= 1">-</button>
                            <span class="px-2 text-xs font-bold text-[#1B3B2B]" x-text="mobileMembers.length + ' Jamaah'"></span>
                            <button type="button" 
                                    @click="addMobileMember()" 
                                    class="w-7 h-7 rounded-lg bg-[#1B3B2B] text-white flex items-center justify-center text-xs font-black active:scale-95 cursor-pointer">+</button>
                        </div>
                    </div>

                    {{-- Members List --}}
                    <div class="space-y-3">
                        <template x-for="(m, idx) in mobileMembers" :key="idx">
                            <div class="border border-gray-200 rounded-xl overflow-hidden bg-white">
                                {{-- Card Accordion Header --}}
                                <div class="px-3.5 py-2.5 bg-[#F8FAF7] border-b border-gray-100 flex items-center justify-between cursor-pointer"
                                     @click="m.expanded = !m.expanded">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-5 h-5 rounded-full bg-[#1B3B2B] text-white text-[10px] font-bold flex items-center justify-center" x-text="idx + 1"></span>
                                        <span class="font-bold text-xs text-[#12271E] truncate" x-text="m.name ? m.name : ('Jamaah ' + (idx + 1))"></span>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded-full" 
                                              :class="idx === 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700'"
                                              x-text="idx === 0 ? 'Utama' : 'Anggota'"></span>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" 
                                                x-show="mobileMembers.length > 1" 
                                                @click.stop="removeMobileMember(idx)" 
                                                class="text-red-500 hover:text-red-700 text-[11px] font-semibold p-1 cursor-pointer">
                                            Hapus
                                        </button>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" 
                                             :class="m.expanded ? 'rotate-180' : ''" 
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>

                                {{-- Card Accordion Body (Collapsible) --}}
                                <div x-show="m.expanded" x-transition class="p-3.5 space-y-3 text-xs">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Nama Lengkap Sesuai KTP *</label>
                                        <input type="text" 
                                               :name="'members['+idx+'][name]'" 
                                               x-model="m.name" 
                                               required 
                                               placeholder="Nama Lengkap"
                                               class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">NIK (16 Digit) *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][nik]'" 
                                                   x-model="m.nik" 
                                                   maxlength="16" 
                                                   pattern="[0-9]{16}" 
                                                   required 
                                                   placeholder="16 Digit NIK"
                                                   class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">No. KK (16 Digit) *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][no_kk]'" 
                                                   x-model="m.no_kk" 
                                                   maxlength="16" 
                                                   pattern="[0-9]{16}" 
                                                   required 
                                                   placeholder="16 Digit KK"
                                                   class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Tempat Lahir *</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][birth_place]'" 
                                                   x-model="m.birth_place" 
                                                   required 
                                                   placeholder="Kota Lahir"
                                                   class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Tanggal Lahir *</label>
                                            <input type="date" 
                                                   :name="'members['+idx+'][birth_date]'" 
                                                   x-model="m.birth_date" 
                                                   required 
                                                   class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Jenis Kelamin *</label>
                                            <select :name="'members['+idx+'][gender]'" x-model="m.gender" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs bg-white">
                                                <option value="laki-laki">Laki-laki</option>
                                                <option value="perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Hubungan *</label>
                                            <select :name="'members['+idx+'][relationship]'" x-model="m.relationship" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs bg-white">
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
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Status Nikah *</label>
                                            <select :name="'members['+idx+'][marital_status]'" x-model="m.marital_status" required class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs bg-white">
                                                <option value="belum_menikah">Belum Menikah</option>
                                                <option value="menikah">Menikah</option>
                                                <option value="cerai_hidup">Cerai Hidup</option>
                                                <option value="cerai_mati">Cerai Mati</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">No. Paspor</label>
                                            <input type="text" 
                                                   :name="'members['+idx+'][no_passport]'" 
                                                   x-model="m.no_passport" 
                                                   placeholder="Opsional"
                                                   class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#526057] uppercase mb-1">Alamat Tinggal *</label>
                                        <textarea :name="'members['+idx+'][address]'" x-model="m.address" required rows="2" placeholder="Alamat lengkap domisili" class="w-full px-3 py-2 rounded-lg border border-[#E0E7DC] text-xs"></textarea>
                                    </div>

                                    {{-- Dokumen Upload Section --}}
                                    <div class="pt-3 border-t border-gray-100 space-y-2.5">
                                        <span class="text-[11px] font-bold text-gray-700 uppercase tracking-wide block">Unggah Berkas Dokumen</span>
                                        
                                        <div class="p-2.5 rounded-lg bg-gray-50 border border-gray-200/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-gray-700">KTP / Identitas *</label>
                                            <input type="file" :name="'members['+idx+'][ktp_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                            <div class="flex items-center gap-1.5 mt-1">
                                                <input type="checkbox" :name="'members['+idx+'][has_ktp]'" value="0" class="rounded border-gray-300">
                                                <span class="text-[10px] text-gray-500">Belum Punya KTP (Gunakan Akta Lahir/Ijazah)</span>
                                            </div>
                                        </div>

                                        <div class="p-2.5 rounded-lg bg-gray-50 border border-gray-200/70 space-y-1">
                                            <label class="block text-[11px] font-semibold text-gray-700">Kartu Keluarga (KK) *</label>
                                            <input type="file" :name="'members['+idx+'][kk_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="p-2 rounded-lg bg-gray-50 border border-gray-200/70">
                                                <label class="block text-[10px] font-semibold text-gray-600">Paspor (Opsional)</label>
                                                <input type="file" :name="'members['+idx+'][passport_file]'" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[10px]">
                                            </div>
                                            <div class="p-2 rounded-lg bg-gray-50 border border-gray-200/70">
                                                <label class="block text-[10px] font-semibold text-gray-600">Buku Nikah (Opsional)</label>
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
                            class="w-full py-2.5 rounded-xl border border-dashed border-[#1B3B2B] text-[#1B3B2B] bg-[#EFF3EB]/50 hover:bg-[#EFF3EB] text-xs font-bold flex items-center justify-center gap-1.5 transition-all cursor-pointer">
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
                    
                    <div class="text-center pb-2 border-b border-gray-100">
                        <span class="w-12 h-12 rounded-2xl bg-[#EFF3EB] text-[#1B3B2B] inline-flex items-center justify-center mb-2">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <h3 class="text-base font-bold text-[#12271E]">Ringkasan Pendaftaran</h3>
                        <p class="text-xs text-gray-500">Periksa kembali data sebelum menyimpan</p>
                    </div>

                    {{-- Summary Items --}}
                    <div class="space-y-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-gray-50 space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Paket:</span>
                                <span class="font-bold text-gray-900 text-right" x-text="selectedPackageName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Sub-Paket:</span>
                                <span class="font-semibold text-gray-800" x-text="selectedVariantName || 'Standar'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Tipe Kamar:</span>
                                <span class="font-semibold text-gray-800 capitalize" x-text="selectedRoomType"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Penanggung Jawab:</span>
                                <span class="font-semibold text-gray-800" x-text="pjName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Jumlah Jamaah:</span>
                                <span class="font-bold text-[#1B3B2B]" x-text="mobileMembers.length + ' Orang'"></span>
                            </div>
                        </div>

                        {{-- Jamaah List --}}
                        <div class="p-3 rounded-xl bg-gray-50 space-y-1">
                            <span class="text-gray-500 block font-semibold mb-1">Daftar Jamaah:</span>
                            <template x-for="(jm, jIdx) in mobileMembers" :key="jIdx">
                                <div class="flex justify-between py-0.5 border-b border-gray-100 last:border-0 text-[11px]">
                                    <span class="font-medium text-gray-800" x-text="(jIdx + 1) + '. ' + (jm.name || 'Jamaah ' + (jIdx + 1))"></span>
                                    <span class="text-gray-400 font-mono" x-text="jm.nik || '-'"></span>
                                </div>
                            </template>
                        </div>

                        {{-- Total Price --}}
                        <div class="p-3 rounded-xl bg-[#EFF3EB] flex items-center justify-between">
                            <span class="font-bold text-xs text-[#1B3B2B]">Estimasi Total Biaya:</span>
                            <span class="font-black text-sm text-[#1B3B2B]" x-text="totalEstimatedPriceFormatted"></span>
                        </div>

                        {{-- Role Verification Status Notice --}}
                        @if(auth()->user()->isAgen())
                            <div class="p-2.5 rounded-xl bg-amber-50 text-amber-800 text-[11px] border border-amber-200">
                                <strong>Status Verifikasi:</strong> Berkas akan berstatus <em>Menunggu Verifikasi Admin</em>.
                            </div>
                        @else
                            <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-800 text-[11px] border border-emerald-200">
                                <strong>Status Verifikasi:</strong> Berkas akan <em>Langsung Terverifikasi (Valid)</em> otomatis.
                            </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="pt-2 flex gap-2">
                        <button type="button" 
                                @click="reviewModalOpen = false" 
                                class="flex-1 py-2.5 rounded-xl border border-gray-300 text-gray-700 text-xs font-bold hover:bg-gray-50 cursor-pointer">
                            Koreksi Data
                        </button>
                        <button type="button" 
                                @click="confirmAndSubmit()" 
                                class="flex-1 py-2.5 rounded-xl bg-[#1B3B2B] text-white text-xs font-bold hover:bg-[#132E22] shadow-md cursor-pointer">
                            Konfirmasi & Kirim
                        </button>
                    </div>

                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 STICKY BOTTOM ACTION ON MOBILE
                 Docked right above bottom navigation bar without overlapping!
            ═══════════════════════════════════════════════════════════════ --}}
            <div class="lg:hidden fixed inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-gray-200 px-4 py-2.5 shadow-[0_-8px_20px_rgba(0,0,0,0.08)]"
                 style="bottom: calc(4rem + env(safe-area-inset-bottom, 0px));">
                <div class="flex items-center justify-between gap-3 max-w-md mx-auto">
                    <div class="min-w-0 flex-1">
                        <span class="text-[9px] text-gray-500 uppercase font-bold tracking-wider block">Estimasi Total</span>
                        <span class="text-sm sm:text-base font-black text-[#1B3B2B] truncate block" x-text="totalEstimatedPriceFormatted"></span>
                    </div>

                    <button type="button" 
                            @click="openReviewModal()" 
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#1B3B2B] hover:bg-[#132E22] active:scale-95 shadow-md shrink-0 transition-all cursor-pointer">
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
            return {
                // Desktop repeater state
                members: [1],

                // Mobile repeater state
                mobileMembers: [
                    {
                        name: '',
                        nik: '',
                        no_kk: '',
                        no_passport: '',
                        birth_place: '',
                        birth_date: '',
                        gender: 'laki-laki',
                        relationship: 'diri_sendiri',
                        marital_status: 'belum_menikah',
                        address: '',
                        has_ktp: true,
                        expanded: true
                    }
                ],
                pjName: '{{ old("penanggung_jawab.name") }}',
                pjEmail: '{{ old("penanggung_jawab.email") }}',
                pjPhone: '{{ old("penanggung_jawab.phone") }}',
                reviewModalOpen: false,
                changePackageOpen: false,

                // Shared package state
                selectedPackageId: '{{ old("package_id", $selectedPackage?->id ?? "") }}',
                selectedVariantId: '{{ old("package_variant_id", $selectedVariantId ?? "") }}',
                selectedRoomType: '{{ old("room_type", $selectedRoomType ?? "quad") }}',
                packages: @js($packages),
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

                addMobileMember() {
                    this.mobileMembers.forEach(m => m.expanded = false);
                    this.mobileMembers.push({
                        name: '',
                        nik: '',
                        no_kk: '',
                        no_passport: '',
                        birth_place: '',
                        birth_date: '',
                        gender: 'laki-laki',
                        relationship: 'anak',
                        marital_status: 'belum_menikah',
                        address: this.mobileMembers[0]?.address || '',
                        has_ktp: true,
                        expanded: true
                    });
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
