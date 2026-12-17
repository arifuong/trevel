<x-layouts.admin title="Edit Paket">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-6" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.05s;">
            <a href="{{ route('admin.packages.index') }}" class="text-text-body hover:text-dark text-sm flex items-center mb-4 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Paket
            </a>
            <h1 class="text-2xl font-bold text-dark">Edit Paket: {{ $package->name }}</h1>
            <p class="text-text-body text-sm mt-1">Ubah informasi dasar paket umroh utama.</p>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 bg-status-danger-bg border border-status-danger-border rounded-xl text-status-danger text-sm" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.1s;">
            <div class="flex">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="font-medium">Terdapat kesalahan pada input Anda:</div>
            </div>
            <ul class="list-disc list-inside mt-2 ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="bg-white rounded-2xl border border-border shadow-xs overflow-hidden" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.15s;" x-data="{
            photoPreview: '{{ $package->main_photo ? Storage::url($package->main_photo) : '' }}',
            updatePreview(event) {
                const file = event.target.files[0];
                if(file) {
                    this.photoPreview = URL.createObjectURL(file);
                }
            }
        }">
            <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="p-6 space-y-6">
                    <!-- Basic Info -->
                    <div>
                        <h2 class="text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-4 border-b border-border pb-2">Informasi Dasar</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-2 md:col-span-1">
                                <label for="name" class="block text-sm font-medium text-dark mb-1">Nama Paket <span class="text-status-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $package->name) }}" required
                                    class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors">
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="status" class="block text-sm font-medium text-dark mb-1">Status</label>
                                <select id="status" name="status" class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors bg-white">
                                    <option value="aktif" {{ old('status', $package->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ old('status', $package->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="package_type" class="block text-sm font-medium text-dark mb-1">Jenis Paket <span class="text-status-danger">*</span></label>
                                <select id="package_type" name="package_type" class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors bg-white">
                                    <option value="umrah" {{ old('package_type', $package->package_type) == 'umrah' ? 'selected' : '' }}>Umrah</option>
                                    <option value="haji" {{ old('package_type', $package->package_type) == 'haji' ? 'selected' : '' }}>Haji</option>
                                </select>
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="category_label" class="block text-sm font-medium text-dark mb-1">Label Kategori (Opsional)</label>
                                <input type="text" id="category_label" name="category_label" value="{{ old('category_label', $package->category_label) }}" placeholder="Contoh: Umrah Kemerdekaan, Haji Mujamalah"
                                    class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors">
                                <p class="text-[11px] text-text-body mt-1">Akan ditampilkan sebagai badge kategori di kartu paket. Jika kosong, otomatis "Umrah Reguler" / "Haji Khusus".</p>
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="duration" class="block text-sm font-medium text-dark mb-1">Durasi (Hari) <span class="text-status-danger">*</span></label>
                                <div class="relative">
                                    <input type="number" id="duration" name="duration" value="{{ old('duration', $package->duration) }}" required min="1"
                                        class="w-full rounded-xl border border-border text-sm px-4 py-2.5 pr-12 focus:ring-primary focus:border-primary outline-none transition-colors">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <span class="text-text-body text-sm">Hari</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-2 md:col-span-1">
                                <label for="departure_date" class="block text-sm font-medium text-dark mb-1">Tanggal Keberangkatan <span class="text-status-danger">*</span></label>
                                <input type="date" id="departure_date" name="departure_date" value="{{ old('departure_date', $package->departure_date ? \Carbon\Carbon::parse($package->departure_date)->format('Y-m-d') : '') }}" required
                                    class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors">
                            </div>

                            <div class="col-span-2">
                                <label for="description" class="block text-sm font-medium text-dark mb-1">Deskripsi Umum</label>
                                <textarea id="description" name="description" rows="4" 
                                    class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors">{{ old('description', $package->description) }}</textarea>
                            </div>

                            <div class="col-span-2">
                                <label for="itinerary" class="block text-sm font-medium text-dark mb-1">Itinerary Perjalanan</label>
                                <textarea id="itinerary" name="itinerary" rows="7"
                                    class="w-full rounded-xl border border-border text-sm px-4 py-2.5 focus:ring-primary focus:border-primary outline-none transition-colors"
                                    placeholder="Satu baris = satu hari/tahapan perjalanan.&#10;Contoh:&#10;Hari 1: Berkumpul di Bandara Soekarno-Hatta lalu terbang menuju Madinah.&#10;Hari 2: Ziarah kota Madinah dan memperbanyak ibadah di Masjid Nabawi.">{{ old('itinerary', $package->itinerary) }}</textarea>
                                <p class="text-xs text-text-body mt-1">Opsional. Setiap baris baru akan tampil sebagai satu tahapan pada bagian Itinerari Perjalanan di halaman detail paket.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Media Foto -->
                    <div>
                        <h2 class="text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-4 border-b border-border pb-2">Foto Utama Paket</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Foto Utama -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-dark mb-2">Foto Utama</label>
                                <div class="mt-1 space-y-3 px-4 py-4 border-2 border-border border-dashed rounded-xl relative overflow-hidden bg-paper" :class="photoPreview ? 'p-2 border-solid' : ''">
    <template x-if="photoPreview">
                                        <div class="relative w-full group flex items-center justify-center min-h-[140px]">
                                            <img :src="photoPreview" class="w-full max-h-52 object-contain rounded-xl" alt="Preview" />
                                            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-xl">
                                                <button type="button" @click="photoPreview = null; $refs.photoInput.value = ''; window.refreshFilePicker($refs.photoInput)" class="bg-white text-status-danger rounded-lg px-3 py-1.5 text-xs font-semibold shadow-sm hover:bg-paper">
                                                    Ganti Foto
                                                </button>
                                            </div>
                                        </div>
                                    </template>
    <p x-show="!photoPreview" class="text-xs text-text-body">Pilih foto menggunakan tombol di bawah.</p>
    <x-file-input max-size-kb="5120" label="Pilih Foto Utama" input-label="Foto Utama" error-key="main_photo" external-preview="true" @file-picker-clear="photoPreview = null" id="main_photo" name="main_photo" accept="image/jpeg,image/png,image/webp,image/jpg" x-ref="photoInput" @change="updatePreview" />
    <p class="text-xs text-text-body">Kosongkan jika tidak ingin mengubah</p>
    
</div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="px-6 pb-6 space-y-6">
                    <!-- Include/Exclude Sections -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{
                        includes: {{ json_encode($package->includes->pluck('item')->toArray() ?: ['Tiket Pesawat PP', 'Visa Umrah', 'Hotel Makkah & Madinah', 'Makan 3x Sehari', 'Handling Bandara']) }},
                        excludes: {{ json_encode($package->excludes->pluck('item')->toArray() ?: ['Pembuatan Paspor', 'Vaksin Meningitis & Polio', 'Pengeluaran Pribadi (Laundry/Telepon)', 'Kelebihan Bagasi']) }}
                    }">
                        <!-- Biaya Termasuk -->
                        <div class="bg-paper rounded-xl border border-border p-5">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-[11px] font-semibold text-text-muted uppercase tracking-wider">Biaya Termasuk (Include)</h3>
                                <button type="button" @click="includes.push('')" class="text-xs text-primary hover:text-dark font-semibold flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah
                                </button>
                            </div>
                            <p class="text-xs text-text-body mb-3">Berlaku untuk <strong>semua sub-paket</strong>. Override per tier bisa di form sub-paket.</p>
                            <div class="space-y-2">
                                <template x-for="(item, index) in includes" :key="index">
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="includes[]" x-model="includes[index]" placeholder="Contoh: Tiket Pesawat PP"
                                               class="flex-1 rounded-xl border border-border text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                                        <button type="button" @click="includes.splice(index, 1)" class="p-1.5 text-status-danger hover:text-status-danger">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Biaya Tidak Termasuk -->
                        <div class="bg-paper rounded-xl border border-border p-5">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-[11px] font-semibold text-text-muted uppercase tracking-wider">Biaya Tidak Termasuk (Exclude)</h3>
                                <button type="button" @click="excludes.push('')" class="text-xs text-primary hover:text-dark font-semibold flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah
                                </button>
                            </div>
                            <p class="text-xs text-text-body mb-3">Berlaku untuk <strong>semua sub-paket</strong>.</p>
                            <div class="space-y-2">
                                <template x-for="(item, index) in excludes" :key="index">
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="excludes[]" x-model="excludes[index]" placeholder="Contoh: Pembuatan Paspor"
                                               class="flex-1 rounded-xl border border-border text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                                        <button type="button" @click="excludes.splice(index, 1)" class="p-1.5 text-status-danger hover:text-status-danger">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-paper border-t border-border flex justify-end gap-3">
                    <a href="{{ route('admin.packages.index') }}" class="px-4 py-2 bg-white border border-border text-dark rounded-xl text-sm font-medium hover:bg-paper transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-primary text-white rounded-xl text-sm font-medium hover:bg-ink transition-colors">
                        Perbarui Paket
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.admin>
