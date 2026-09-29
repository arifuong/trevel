<x-layouts.admin title="Daftarkan Jamaah Baru">
    <div class="max-w-4xl mx-auto space-y-6" x-data="manualRegistrationForm()">
        <div>
            <h1 class="text-2xl font-bold text-[#12271E]">Daftarkan Jamaah Baru</h1>
            <p class="text-sm text-[#526057]">Buat pendaftaran jamaah baru secara manual.</p>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 text-red-800">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.manual-registration.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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
    </div>

    @push('scripts')
    <script>
        function manualRegistrationForm() {
            return {
                members: [1],
                selectedPackageId: '{{ old("package_id") }}',
                selectedVariantId: '{{ old("package_variant_id") }}',
                packages: @js($packages),
                availableVariants: [],
                selectedPackageName: '',
                selectedVariantName: '',

                init() {
                    if (this.selectedPackageId) {
                        this.onPackageChange();
                    }
                },

                onPackageChange() {
                    this.selectedVariantId = '';
                    this.selectedVariantName = '';
                    this.availableVariants = [];
                    this.selectedPackageName = '';

                    const pkg = this.packages.find(p => p.id == this.selectedPackageId);
                    if (pkg) {
                        this.selectedPackageName = pkg.name;
                        this.availableVariants = pkg.variants || [];
                    }
                },

                get selectedVariantName() {
                    if (!this.selectedVariantId) return '';
                    const v = this.availableVariants.find(v => v.id == this.selectedVariantId);
                    return v ? v.name : '';
                }
            };
        }
    </script>
    @endpush
</x-layouts.admin>
