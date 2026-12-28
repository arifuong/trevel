<x-layouts.admin title="Kelola Paket: {{ $package->name }}">
    <div x-data="{
            deleteModalOpen: false,
            variantToDelete: null,
            variantNameToDelete: '',
            deletePackageModalOpen: false,
            completeBulkModalOpen: false,
            openDeleteModal(id, name) {
                this.variantToDelete = id;
                this.variantNameToDelete = name || '';
                this.deleteModalOpen = true;
                document.body.classList.add('overflow-hidden');
            },
            closeDeleteModal() {
                this.deleteModalOpen = false;
                this.variantToDelete = null;
                this.variantNameToDelete = '';
                document.body.classList.remove('overflow-hidden');
            },
            openDeletePackageModal() {
                this.deletePackageModalOpen = true;
                document.body.classList.add('overflow-hidden');
            },
            closeDeletePackageModal() {
                this.deletePackageModalOpen = false;
                document.body.classList.remove('overflow-hidden');
            }
        }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.05s;">
            <a href="{{ route('admin.packages.index') }}" class="text-text-body hover:text-dark text-sm flex items-center mb-4 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Paket
            </a>
        </div>

        <!-- Package Header Card -->
        <div class="bg-white rounded-2xl border border-border shadow-xs p-6 mb-8 flex flex-col md:flex-row gap-6 items-start" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.15s;">
            @if($package->main_photo)
            <div class="w-full md:w-64 aspect-[16/10] bg-paper border border-border rounded-xl overflow-hidden flex items-center justify-center p-1 shrink-0">
                <img src="{{ Storage::url($package->main_photo) }}" alt="{{ $package->name }}" class="w-full h-full object-contain">
            </div>
            @else
            <div class="w-full md:w-64 aspect-[16/10] bg-paper border border-border rounded-xl flex items-center justify-center text-text-body shrink-0">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            @endif

            <div class="flex-1 w-full">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-2">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h1 class="text-2xl font-bold text-dark">{{ $package->name }}</h1>
                            @if($package->status === 'aktif')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-sage text-primary border border-border">Aktif</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-status-danger-bg text-status-danger border border-status-danger-border">Nonaktif</span>
                            @endif
                        </div>
                        <p class="text-sm text-text-body">{{ $package->slug }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if(isset($readyToDepartCount) && $readyToDepartCount > 0)
                        @php $canBulkComplete = ($eligibleToCompleteCount ?? 0) > 0; @endphp
                        <button type="button" @if($canBulkComplete) @click="completeBulkModalOpen = true" @else disabled @endif
                                title="{{ $canBulkComplete ? '' : 'Belum ada peserta yang memenuhi syarat: lunas, tidak ada pembayaran menunggu verifikasi, dan dokumen wajib terverifikasi.' }}"
                                class="px-3.5 py-1.5 border rounded-xl text-xs font-bold transition-colors flex items-center shadow-2xs {{ $canBulkComplete ? 'bg-status-success hover:bg-status-success text-white border-status-success-border cursor-pointer' : 'bg-border/40 text-text-muted border-border cursor-not-allowed opacity-60' }}">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tandai Peserta Memenuhi Syarat Selesai ({{ $eligibleToCompleteCount ?? 0 }}/{{ $readyToDepartCount }})
                        </button>
                        @endif
                        <a href="{{ route('paket.detail', $package->slug) }}" target="_blank" class="px-3 py-1.5 bg-white border border-border text-dark rounded-xl text-xs font-medium hover:bg-paper transition-colors flex items-center shadow-2xs">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            Halaman Publik
                        </a>
                        <a href="{{ route('admin.packages.edit', $package) }}" class="px-3 py-1.5 bg-sage text-primary border border-border rounded-xl text-xs font-semibold hover:bg-border transition-colors flex items-center shadow-2xs">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit Paket
                        </a>
                        <button type="button" @click="openDeletePackageModal()" class="px-3 py-1.5 bg-status-danger-bg text-status-danger border border-status-danger-border rounded-xl text-xs font-semibold hover:bg-status-danger-bg transition-colors flex items-center shadow-2xs cursor-pointer">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Paket
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider mb-1">Durasi</p>
                        <p class="text-sm font-medium text-dark">{{ $package->duration }} Hari</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider mb-1">Keberangkatan</p>
                        <p class="text-sm font-medium text-dark">{{ $package->departure_date ? \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d M Y') : '-' }}</p>
                    </div>
                </div>

                @if($package->description)
                <div class="mt-4 pt-4 border-t border-border">
                    <p class="text-sm text-text-body line-clamp-2">{{ $package->description }}</p>
                </div>
                @endif

                <!-- Includes / Excludes Default -->
                @if($package->includes->isNotEmpty() || $package->excludes->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-border grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($package->includes->isNotEmpty())
                    <div>
                        <p class="text-[10px] font-semibold text-primary uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Biaya Termasuk (Default Seluruh Varian)
                        </p>
                        <ul class="space-y-1">
                            @foreach($package->includes as $inc)
                            <li class="text-xs text-text-body flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                {{ $inc->item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($package->excludes->isNotEmpty())
                    <div>
                        <p class="text-[10px] font-semibold text-status-danger uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Biaya Tidak Termasuk (Default Seluruh Varian)
                        </p>
                        <ul class="space-y-1">
                            @foreach($package->excludes as $exc)
                            <li class="text-xs text-text-body flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-status-danger"></span>
                                {{ $exc->item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                @endif
        <!-- Departure & Participants Status Card -->
        <div class="bg-white rounded-2xl border border-border shadow-xs p-6 mb-8" style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.18s;">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-border">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-status-success bg-status-success-bg px-2.5 py-0.5 rounded-full border border-status-success-border inline-block mb-1">
                        Manajemen Keberangkatan
                    </span>
                    <h2 class="text-lg font-bold text-dark">Peserta & Status Keberangkatan</h2>
                    <p class="text-xs text-text-body">Kelola penyelesaian perjalanan seluruh jamaah pada paket ini.</p>
                </div>
                @if(isset($readyToDepartCount) && $readyToDepartCount > 0)
                @php $canBulkComplete = ($eligibleToCompleteCount ?? 0) > 0; @endphp
                <button type="button" @if($canBulkComplete) @click="completeBulkModalOpen = true" @else disabled @endif
                        title="{{ $canBulkComplete ? '' : 'Belum ada peserta yang memenuhi syarat: lunas, tidak ada pembayaran menunggu verifikasi, dan dokumen wajib terverifikasi.' }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold border transition-all shadow-xs {{ $canBulkComplete ? 'text-white bg-status-success hover:bg-status-success border-status-success-border cursor-pointer' : 'bg-border/40 text-text-muted border-border cursor-not-allowed opacity-60' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Tandai Peserta Memenuhi Syarat Selesai ({{ $eligibleToCompleteCount ?? 0 }}/{{ $readyToDepartCount }})</span>
                </button>
                @endif
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 mb-4">
                <div class="bg-paper p-3.5 rounded-xl border border-border">
                    <span class="text-[10px] uppercase font-bold text-text-muted block">Total Booking</span>
                    <span class="text-xl font-bold text-ink">{{ $package->registrations->count() }}</span>
                    <span class="text-[10px] text-text-body block mt-0.5">{{ $package->registrations->sum(fn($r) => $r->members->count()) }} Jamaah</span>
                </div>
                <div class="bg-status-warning-bg/70 p-3.5 rounded-xl border border-status-warning-border">
                    <span class="text-[10px] uppercase font-bold text-status-warning block">Menunggu Dokumen (Tahap 7)</span>
                    <span class="text-xl font-bold text-status-warning">{{ $package->registrations->where('status', \App\Models\Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN)->count() }}</span>
                    <span class="text-[10px] text-status-warning block mt-0.5">Booking</span>
                </div>
                <div class="bg-status-success-bg/70 p-3.5 rounded-xl border border-status-success-border">
                    <span class="text-[10px] uppercase font-bold text-status-success block">Siap Berangkat (Tahap 8)</span>
                    <span class="text-xl font-bold text-status-success">{{ $readyToDepartCount ?? 0 }}</span>
                    <span class="text-[10px] text-status-success block mt-0.5">Dapat ditandai selesai</span>
                </div>
                <div class="bg-sage/70 p-3.5 rounded-xl border border-border">
                    <span class="text-[10px] uppercase font-bold text-primary block">Selesai Ibadah (Tahap 9)</span>
                    <span class="text-xl font-bold text-ink">{{ $completedCount ?? 0 }}</span>
                    <span class="text-[10px] text-primary block mt-0.5">Tuntas</span>
                </div>
            </div>

            {{-- Ringkasan Peserta --}}
            @if($package->registrations->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-border text-text-muted bg-paper">
                            <th class="py-2.5 px-3 font-semibold w-10 text-center">No</th>
                            <th class="py-2.5 px-3 font-semibold">No. Registrasi</th>
                            <th class="py-2.5 px-3 font-semibold">Pemesan</th>
                            <th class="py-2.5 px-3 font-semibold">Jumlah Jamaah</th>
                            <th class="py-2.5 px-3 font-semibold">Status Saat Ini</th>
                            <th class="py-2.5 px-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sage">
                        @foreach($package->registrations->take(8) as $reg)
                        <tr class="hover:bg-paper/60 transition-colors">
                            <td class="py-2.5 px-3 text-center text-text-body">{{ $loop->iteration }}</td>
                            <td class="py-2.5 px-3 font-mono font-medium text-ink">{{ $reg->registration_number }}</td>
                            <td class="py-2.5 px-3 text-ink font-medium">{{ $reg->user->name ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-text-body">{{ $reg->members->count() }} Orang</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold 
                                    {{ $reg->status === 'selesai' ? 'bg-primary-light text-primary border border-border' : ($reg->status === 'berangkat' ? 'bg-status-success-bg text-status-success border border-status-success-border' : 'bg-sage text-text-body') }}">
                                    {{ $reg->status_label }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('admin.registrations.show', $reg) }}" class="text-primary hover:underline font-semibold text-xs">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- Variants Section -->
        <div style="animation: fadeSlideUp 0.4s ease both; animation-delay: 0.2s;">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-dark">Sub-Paket / Varian</h2>
                    <p class="text-text-body text-sm mt-1">Kelola pilihan varian beserta harga kamar, kuota, maskapai, dan hotel.</p>
                </div>
                <a href="{{ route('admin.packages.variants.create', $package) }}" class="inline-flex items-center justify-center bg-primary text-white rounded-xl px-4 py-2 text-xs font-semibold hover:bg-ink transition-colors">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Sub-Paket
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($package->variants ?? [] as $variant)
                <div class="bg-white rounded-2xl border border-border shadow-xs overflow-hidden flex flex-col hover:border-primary transition-colors group">
                    @if($variant->main_photo)
                    <div class="aspect-[16/10] w-full overflow-hidden bg-paper border-b border-border flex items-center justify-center p-1">
                        <img src="{{ Storage::url($variant->main_photo) }}" alt="{{ $variant->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain">
                    </div>
                    @endif

                    <div class="p-5 flex-1">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-bold text-ink">{{ $variant->name }}</h3>
                            @if($variant->status === 'nonaktif')
                            <span class="px-2 py-1 bg-paper text-text-body border border-border rounded-lg text-[10px] font-semibold">Nonaktif</span>
                            @elseif($variant->is_sold_out)
                            <span class="px-2 py-1 bg-status-danger-bg text-status-danger border border-status-danger-border rounded-lg text-[10px] font-semibold">Sold Out</span>
                            @elseif($variant->remaining_quota <= 5)
                            <span class="px-2 py-1 bg-status-warning-bg text-status-warning border border-status-warning-border rounded-lg text-[10px] font-semibold">Hampir Penuh</span>
                            @else
                            <span class="px-2 py-1 bg-sage text-primary border border-border rounded-lg text-[10px] font-semibold">Aktif</span>
                            @endif
                        </div>

                        <!-- Harga Mulai Dari -->
                        <div class="mb-4">
                            <p class="text-[10px] font-semibold text-text-muted uppercase tracking-wider mb-0.5">Mulai dari</p>
                            <p class="text-xl font-bold text-primary">
                                {{ $variant->lowest_price_formatted }}
                            </p>
                        </div>

                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 text-text-body mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span class="text-dark font-medium">{{ $variant->remaining_quota }} Kursi</span>
                                <span class="text-text-body ml-1">tersedia (dari {{ $variant->quota }})</span>
                            </div>
                            
                            @if($variant->airlines_display)
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 text-text-body mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-text-body truncate text-xs">{{ $variant->airlines_display }}</span>
                            </div>
                            @endif

                            @if($variant->hotelMakkah)
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 text-text-body mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="text-text-body truncate text-xs">Makkah: {{ $variant->hotelMakkah->name }}</span>
                            </div>
                            @endif

                            @if($variant->hotelMadinah)
                            <div class="flex items-center text-sm">
                                <svg class="w-4 h-4 text-text-body mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="text-text-body truncate text-xs">Madinah: {{ $variant->hotelMadinah->name }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-4 bg-paper border-t border-border flex gap-2">
                        <a href="{{ route('admin.packages.variants.edit', [$package, $variant]) }}" class="flex-1 text-center bg-white border border-border text-dark rounded-xl px-3 py-2 text-xs font-semibold hover:bg-border transition-colors">
                            Kelola Sub-Paket
                        </a>
                        <button type="button" @click="openDeleteModal('{{ $variant->id }}', '{{ addslashes($variant->name) }}')" class="px-3 py-2 bg-white border border-status-danger-border text-status-danger rounded-xl text-xs font-semibold hover:bg-status-danger-bg transition-colors cursor-pointer" title="Hapus Sub-Paket">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
                @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-dashed border-border p-8 text-center">
                    <div class="w-16 h-16 bg-paper rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-text-body" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-dark mb-1">Belum ada sub-paket</h3>
                    <p class="text-text-body text-sm mb-6 max-w-md mx-auto">Tambahkan sub-paket untuk melengkapi paket ini dengan detail harga, kuota, dan fasilitas kamar.</p>
                    <a href="{{ route('admin.packages.variants.create', $package) }}" class="inline-flex items-center justify-center bg-primary text-white rounded-xl px-5 py-2.5 text-sm font-semibold hover:bg-ink transition-colors shadow-sm">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Sub-Paket Pertama
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Delete Variant Modal (Fixed Viewport Overlay) -->
        <template x-teleport="body">
            <div x-show="deleteModalOpen" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
                 style="display: none;"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="modal-variant-title"
                 @keydown.escape.window="closeDeleteModal()">

                {{-- Backdrop Overlay --}}
                <div x-show="deleteModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity" 
                     @click="closeDeleteModal()"></div>

                {{-- Modal Card --}}
                <div x-show="deleteModalOpen" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative w-full sm:max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all border border-border z-10 my-auto"
                     @click.outside="closeDeleteModal()">
                    <div class="bg-white px-6 pt-6 pb-5">
                        <div class="sm:flex sm:items-start gap-4">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-2xl bg-status-danger-bg text-status-danger sm:mx-0">
                                <svg class="h-6 w-6 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:text-left flex-1">
                                <h3 class="text-lg font-bold text-dark" id="modal-variant-title">Hapus Sub-Paket</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-text-body">
                                        Apakah Anda yakin ingin menghapus sub-paket <span x-text="'&quot;' + variantNameToDelete + '&quot;'" class="font-bold text-dark"></span>? Data sub-paket, harga kamar, dan foto terkait akan terhapus.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-paper px-6 py-4 sm:flex sm:flex-row-reverse gap-3 border-t border-border">
                        <form :action="'{{ url('admin/packages/' . $package->id . '/variants') }}/' + variantToDelete" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-status-danger text-xs font-bold text-white hover:bg-status-danger focus:outline-none transition-colors shadow-xs cursor-pointer">
                                Ya, Hapus Sub-Paket
                            </button>
                        </form>
                        <button type="button" @click="closeDeleteModal()" class="mt-3 sm:mt-0 w-full inline-flex justify-center items-center rounded-xl border border-border bg-white px-5 py-2.5 text-xs font-semibold text-dark hover:bg-paper focus:outline-none transition-colors cursor-pointer">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Delete Parent Package Modal (Fixed Viewport Overlay) -->
        <template x-teleport="body">
            <div x-show="deletePackageModalOpen" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
                 style="display: none;"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="modal-package-title"
                 @keydown.escape.window="closeDeletePackageModal()">

                {{-- Backdrop Overlay --}}
                <div x-show="deletePackageModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity" 
                     @click="closeDeletePackageModal()"></div>

                {{-- Modal Card --}}
                <div x-show="deletePackageModalOpen" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative w-full sm:max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all border border-border z-10 my-auto"
                     @click.outside="closeDeletePackageModal()">
                    <div class="bg-white px-6 pt-6 pb-5">
                        <div class="sm:flex sm:items-start gap-4">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-2xl bg-status-danger-bg text-status-danger sm:mx-0">
                                <svg class="h-6 w-6 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:text-left flex-1">
                                <h3 class="text-lg font-bold text-dark" id="modal-package-title">Hapus Paket Induk</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-text-body">
                                        Apakah Anda yakin ingin menghapus paket <span class="font-bold text-dark">"{{ $package->name }}"</span>?
                                    </p>
                                    <p class="text-xs text-status-danger mt-2 bg-status-danger-bg p-2.5 rounded-xl border border-status-danger">
                                        Perhatian: Seluruh sub-paket (VIP/Bisnis/Ekonomi), harga, fasilitas, dan foto terkait akan ikut terhapus secara permanen.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-paper px-6 py-4 sm:flex sm:flex-row-reverse gap-3 border-t border-border">
                        <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-status-danger text-xs font-bold text-white hover:bg-status-danger focus:outline-none transition-colors shadow-xs cursor-pointer">
                                Ya, Hapus Paket Ini
                            </button>
                        </form>
                        <button type="button" @click="closeDeletePackageModal()" class="mt-3 sm:mt-0 w-full inline-flex justify-center items-center rounded-xl border border-border bg-white px-5 py-2.5 text-xs font-semibold text-dark hover:bg-paper focus:outline-none transition-colors cursor-pointer">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Modal Konfirmasi Tandai Semua Selesai --}}
        <template x-teleport="body">
            <div x-show="completeBulkModalOpen" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto"
                 role="dialog" 
                 aria-modal="true">
                
                {{-- Backdrop --}}
                <div x-show="completeBulkModalOpen"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity" 
                     @click="completeBulkModalOpen = false"></div>

                {{-- Modal Card --}}
                <div x-show="completeBulkModalOpen" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative w-full sm:max-w-lg bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all border border-border z-10 my-auto"
                     @click.outside="completeBulkModalOpen = false">
                    <div class="bg-white px-6 pt-6 pb-5">
                        <div class="sm:flex sm:items-start gap-4">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-2xl bg-status-success-bg text-status-success sm:mx-0">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:text-left flex-1">
                                <h3 class="text-lg font-bold text-dark">Tandai Semua Jamaah Selesai Ibadah</h3>
                                <div class="mt-2 space-y-2">
                                    <p class="text-sm text-text-body">
                                        Tindakan ini akan menandai booking berstatus <span class="font-bold text-status-success">"Siap Berangkat"</span> yang <span class="font-bold text-dark">memenuhi seluruh syarat</span> ({{ $eligibleToCompleteCount ?? 0 }} dari {{ $readyToDepartCount ?? 0 }} booking) pada keberangkatan <span class="font-bold text-dark">"{{ $package->name }}"</span> menjadi <span class="font-bold text-primary">"Selesai"</span> (Tahap 9).
                                    </p>
                                    @php $blockedChecks = collect($completionChecks ?? [])->filter(fn ($c) => !($c['eligible'] ?? false)); @endphp
                                    @if($blockedChecks->isNotEmpty())
                                        <div class="text-xs text-status-danger bg-status-danger-bg p-3 rounded-xl border border-status-danger-border space-y-1 max-h-48 overflow-y-auto">
                                            <p class="font-bold">Peserta berikut akan dilewati karena belum memenuhi syarat:</p>
                                            @foreach($blockedChecks as $registrationId => $check)
                                                @php $blockedReg = $package->registrations->firstWhere('id', $registrationId); @endphp
                                                <p class="font-medium">• {{ $blockedReg?->registration_number ?? ('ID ' . $registrationId) }} — {{ implode(' ', $check['blockers'] ?? []) }}</p>
                                            @endforeach
                                        </div>
                                    @endif
                                    <p class="text-xs text-text-body bg-status-success-bg/70 p-3 rounded-xl border border-status-success-border">
                                        Setelah ditandai selesai, status jamaah akan diarsipkan sebagai alumni tuntas dan tidak lagi dihitung sebagai jamaah aktif. Riwayat akan dicatat di audit log.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-paper px-6 py-4 sm:flex sm:flex-row-reverse gap-3 border-t border-border">
                        <form action="{{ route('admin.departures.complete', $package) }}" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-status-success text-xs font-bold text-white hover:bg-status-success focus:outline-none transition-colors shadow-xs cursor-pointer">
                                Ya, Tandai Selesai
                            </button>
                        </form>
                        <button type="button" @click="completeBulkModalOpen = false" class="mt-3 sm:mt-0 w-full inline-flex justify-center items-center rounded-xl border border-border bg-white px-5 py-2.5 text-xs font-semibold text-dark hover:bg-paper focus:outline-none transition-colors cursor-pointer">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </template>

    </div>
</x-layouts.admin>
