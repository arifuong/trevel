<x-layouts.admin :title="'Akun Jamaah — PT. Zein Internasional'">

    <div x-data="{ 
            deleteModalOpen: false, 
            selectedUser: { id: null, name: '', phone: '', url: '' },
            openDeleteModal(user) {
                this.selectedUser = user;
                this.deleteModalOpen = true;
                document.body.classList.add('overflow-hidden');
            },
            closeDeleteModal() {
                this.deleteModalOpen = false;
                this.selectedUser = { id: null, name: '', phone: '', url: '' };
                document.body.classList.remove('overflow-hidden');
            }
        }" class="space-y-6 sm:space-y-8">
        
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">
                    Akun Jamaah
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-1">
                    Kelola akun login jamaah dan lihat pendaftaran yang terhubung ke setiap akun.
                </p>
            </div>
        </div>

        {{-- Bar Pencarian & Filter Server-Side --}}
        <div class="bg-white rounded-3xl border border-border p-5 sm:p-6 shadow-xs">
            <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-4">
                
                <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                    
                    {{-- Search Box --}}
                    <div class="relative flex-grow">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-body">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari nama jamaah, NIK, No. KK, No. Paspor, WhatsApp..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-paper border border-border-strong text-xs sm:text-sm text-ink font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                    {{-- Tombol Cari & Reset --}}
                    <div class="flex items-center gap-2">
                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-98 transition-all shadow-xs cursor-pointer">
                            <span>Cari</span>
                        </button>
                        @if(request()->hasAny(['search', 'status', 'reg_status', 'doc_status']))
                            <a href="{{ route('admin.users.index') }}" 
                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-text-body bg-sage hover:bg-sage-dark transition-colors border border-border-strong">
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Dropdown Filter --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-border">
                    
                    {{-- Filter Status Jamaah / Pendaftaran --}}
                    <div>
                        <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-text-body mb-1">
                            Status Jamaah
                        </label>
                        @php
                            $currentStatus = request('status', request('reg_status', ''));
                        @endphp
                        <select id="status" 
                                name="status" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-paper border border-border-strong text-xs text-ink font-medium focus:bg-white focus:outline-none">
                            <option value="">Semua Status Jamaah</option>
                            <option value="menunggu" {{ $currentStatus === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi (Dokumen / DP)</option>
                            <option value="terverifikasi" {{ $currentStatus === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi (Jamaah Resmi / Aktif)</option>
                            <option value="pembayaran" {{ $currentStatus === 'pembayaran' ? 'selected' : '' }}>Proses Pembayaran (DP / Cicilan)</option>
                            <option value="dibatalkan" {{ $currentStatus === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            <option value="belum_daftar" {{ $currentStatus === 'belum_daftar' ? 'selected' : '' }}>Belum Memilih Paket</option>
                        </select>
                    </div>

                    {{-- Filter Status Dokumen --}}
                    <div>
                        <label for="doc_status" class="block text-[10px] font-bold uppercase tracking-wider text-text-body mb-1">
                            Status Dokumen
                        </label>
                        <select id="doc_status" 
                                name="doc_status" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-paper border border-border-strong text-xs text-ink font-medium focus:bg-white focus:outline-none">
                            <option value="">Semua Status Dokumen</option>
                            <option value="disetujui" {{ request('doc_status') === 'disetujui' ? 'selected' : '' }}>Disetujui / Lengkap</option>
                            <option value="menunggu_verifikasi" {{ request('doc_status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="ditolak" {{ request('doc_status') === 'ditolak' ? 'selected' : '' }}>Perlu Perbaikan / Ditolak</option>
                        </select>
                    </div>

                </div>

            </form>
        </div>

        {{-- Tabel Data Seluruh Jamaah (Desktop & Tablet) --}}
        <div class="hidden md:block bg-white rounded-3xl border border-border overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-text-body">
                    <thead class="bg-sage/60 border-b border-border text-[10px] uppercase font-bold tracking-wider text-ink">
                        <tr>
                            <th scope="col" class="py-4 px-4 w-12 text-center">No</th>
                            <th scope="col" class="py-4 px-4">Nama Jamaah</th>
                            <th scope="col" class="py-4 px-4">NIK & No. KK</th>
                            <th scope="col" class="py-4 px-4">Paket</th>
                            <th scope="col" class="py-4 px-4">Status</th>
                            <th scope="col" class="py-4 px-4">Pembayaran</th>
                            <th scope="col" class="py-4 px-4">Dokumen</th>
                            <th scope="col" class="py-4 px-4">Tanggal Daftar</th>
                            <th scope="col" class="py-4 px-4 text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($users as $index => $userItem)
                            @php
                                $latestReg = $userItem->registrations->first();
                                $primaryMember = $latestReg ? ($latestReg->members->where('relationship', 'diri_sendiri')->first() ?? $latestReg->members->first()) : null;
                                $isCancelled = $latestReg && ($latestReg->status === 'dibatalkan' || $latestReg->cancellation_status === 'approved');
                            @endphp
                            <tr class="hover:bg-paper transition-colors">
                                
                                {{-- Nomor Urut Pagination --}}
                                <td class="py-4 px-4 text-center font-medium text-text-body/70">
                                    {{ $users->firstItem() + $index }}
                                </td>

                                {{-- Nama Jamaah & Kontak --}}
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-sage">
                                            @if($userItem->avatar_url)
                                                <img src="{{ $userItem->avatar_url }}" alt="{{ $userItem->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                            @else
                                                {{ $userItem->initials }}
                                            @endif
                                        </div>
                                        <div>
                                            <span class="font-bold text-ink block text-sm leading-snug">
                                                {{ $userItem->name }}
                                            </span>
                                            <span class="text-[11px] text-primary font-medium block mt-0.5">
                                                {{ $userItem->phone_formatted }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- NIK & Nomor KK --}}
                                <td class="py-4 px-4">
                                    <div class="space-y-0.5 text-[11px]">
                                        <div class="flex items-center gap-1 font-mono text-ink">
                                            <span class="text-text-body font-sans text-[10px] font-bold uppercase">NIK:</span>
                                            <span>{{ $primaryMember?->nik ?: '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 font-mono text-text-body">
                                            <span class="text-text-body font-sans text-[10px] font-bold uppercase">KK:</span>
                                            <span>{{ $primaryMember?->no_kk ?: '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Paket --}}
                                <td class="py-4 px-4">
                                    @if($latestReg && $latestReg->package)
                                        <div>
                                            <span class="font-bold text-ink block truncate max-w-[180px]">
                                                {{ $latestReg->package->name }}
                                            </span>
                                            <span class="text-[10px] text-text-body block mt-0.5">
                                                {{ $latestReg->members->count() }} Jamaah
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-text-body/60 italic">Belum Memilih Paket</span>
                                    @endif
                                </td>

                                {{-- Status Jamaah --}}
                                <td class="py-4 px-4">
                                    @if($isCancelled)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-status-danger-bg text-status-danger border border-status-danger-border">
                                            <span class="w-1.5 h-1.5 rounded-full bg-status-danger"></span>
                                            <span>Dibatalkan</span>
                                        </span>
                                    @elseif($latestReg)
                                        @if(in_array($latestReg->status, ['jamaah', 'lunas', 'berangkat']))
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-status-success-bg text-status-success border border-status-success-border">
                                                <span class="w-1.5 h-1.5 rounded-full bg-status-success"></span>
                                                <span>Terverifikasi</span>
                                            </span>
                                        @elseif(in_array($latestReg->status, ['menunggu_verifikasi_dokumen', 'menunggu_pembayaran_dp', 'menunggu_verifikasi_pembayaran_dp']))
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-status-warning-bg text-status-warning border border-status-warning-border">
                                                <span class="w-1.5 h-1.5 rounded-full bg-status-warning"></span>
                                                <span>Menunggu</span>
                                            </span>
                                        @elseif($latestReg->status === 'cicilan_pelunasan')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-primary-light text-primary border border-border">
                                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                                <span>Pembayaran</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-full bg-sage text-text-main border border-border">
                                                {{ $latestReg->status_label }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center text-[10px] font-medium px-2 py-0.5 rounded-full bg-sage text-text-body">
                                            Belum Daftar
                                        </span>
                                    @endif
                                </td>

                                {{-- Status Pembayaran --}}
                                <td class="py-4 px-4">
                                    @if($isCancelled)
                                        <span class="text-[10px] font-bold text-status-danger bg-status-danger-bg px-2 py-0.5 rounded-full border border-status-danger-border">
                                            Dibatalkan
                                        </span>
                                    @elseif($latestReg && $latestReg->invoice)
                                        @if($latestReg->invoice->remaining_balance <= 0)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-status-success-bg text-status-success">
                                                <span>Lunas</span>
                                            </span>
                                        @elseif($latestReg->invoice->total_paid > 0)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary-light text-primary">
                                                <span>DP / Cicilan</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-status-warning-bg text-status-warning">
                                                <span>Belum Bayar</span>
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-[11px] text-text-body/60">-</span>
                                    @endif
                                </td>

                                {{-- Status Dokumen --}}
                                <td class="py-4 px-4">
                                    @if($primaryMember && $primaryMember->document_status)
                                        <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full {{ $primaryMember->document_status === 'disetujui' ? 'bg-status-success-bg text-status-success' : ($primaryMember->document_status === 'ditolak' ? 'bg-status-danger-bg text-status-danger' : 'bg-status-warning-bg text-status-warning') }}">
                                            {{ $primaryMember->document_status_label ?? $primaryMember->document_status }}
                                        </span>
                                    @else
                                        <span class="text-[10px] text-text-body/60 italic">Belum Upload</span>
                                    @endif
                                </td>

                                {{-- Tanggal Terdaftar --}}
                                <td class="py-4 px-4 text-xs text-text-body">
                                    {{ $latestReg ? $latestReg->created_at->translatedFormat('d M Y') : $userItem->created_at->translatedFormat('d M Y') }}
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="py-4 px-4 text-right">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        <a href="{{ route('admin.users.show', $userItem->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-sage-dark transition-colors border border-border-strong shadow-2xs">
                                            <span>Lihat Detail</span>
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                        </a>
                                        <button type="button" 
                                                @click="selectedUser = { id: {{ $userItem->id }}, name: '{{ addslashes($userItem->name) }}', phone: '{{ $userItem->phone_formatted }}', url: '{{ route('admin.users.destroy', $userItem->id) }}' }; deleteModalOpen = true;"
                                                class="p-1.5 text-status-danger hover:text-status-danger hover:bg-status-danger-bg rounded-lg border border-transparent hover:border-status-danger-border transition-colors shadow-2xs cursor-pointer"
                                                title="Hapus Jamaah">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 px-4 text-center">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <div class="w-12 h-12 rounded-2xl bg-sage text-primary flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                        </div>
                                        <h3 class="text-base font-bold text-ink">Tidak ada jamaah yang ditemukan</h3>
                                        <p class="text-xs text-text-body leading-relaxed">
                                            Coba gunakan kata kunci nama jamaah, NIK, No. KK, No. Paspor, atau reset filter.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Desktop --}}
            @if($users->hasPages())
                <div class="p-4 sm:p-5 border-t border-border bg-sage/20">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        {{-- Tampilan Kartu Khusus Mobile --}}
        <div class="md:hidden space-y-3.5">
            @forelse($users as $userItem)
                @php
                    $latestReg = $userItem->registrations->first();
                    $primaryMember = $latestReg ? ($latestReg->members->where('relationship', 'diri_sendiri')->first() ?? $latestReg->members->first()) : null;
                    $isCancelled = $latestReg && ($latestReg->status === 'dibatalkan' || $latestReg->cancellation_status === 'approved');
                @endphp
                <div class="bg-white rounded-2xl border border-border p-4 shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-sage">
                                @if($userItem->avatar_url)
                                    <img src="{{ $userItem->avatar_url }}" alt="{{ $userItem->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                @else
                                    {{ $userItem->initials }}
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-ink leading-snug">{{ $userItem->name }}</h3>
                                <p class="text-[11px] text-text-body">{{ $userItem->phone_formatted }}</p>
                            </div>
                        </div>

                        {{-- Badge Status Mobile --}}
                        @if($isCancelled)
                            <span class="text-[9px] font-bold uppercase text-status-danger bg-status-danger-bg px-2.5 py-0.5 rounded-full border border-status-danger-border shrink-0">
                                Dibatalkan
                            </span>
                        @elseif($latestReg && in_array($latestReg->status, ['jamaah', 'lunas', 'berangkat']))
                            <span class="text-[9px] font-bold uppercase text-status-success bg-status-success-bg/80 px-2.5 py-0.5 rounded-full border border-status-success-border shrink-0">
                                Terverifikasi
                            </span>
                        @elseif($latestReg)
                            <span class="text-[9px] font-bold uppercase text-status-warning bg-status-warning-bg px-2.5 py-0.5 rounded-full border border-status-warning-border shrink-0">
                                Menunggu
                            </span>
                        @else
                            <span class="text-[9px] font-medium text-text-body bg-sage px-2 py-0.5 rounded-full shrink-0">
                                Belum Daftar
                            </span>
                        @endif
                    </div>

                    {{-- Data Detail Ringkas Mobile --}}
                    <div class="text-xs border-t border-border pt-2.5 space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-text-body">NIK:</span>
                            <span class="font-mono font-semibold text-ink">{{ $primaryMember?->nik ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">No. KK:</span>
                            <span class="font-mono font-semibold text-ink">{{ $primaryMember?->no_kk ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Paket:</span>
                            <span class="font-semibold text-primary truncate max-w-[200px]">{{ $latestReg?->package?->name ?? 'Belum Memilih Paket' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Pembayaran:</span>
                            <span class="font-semibold text-ink">
                                @if($isCancelled)
                                    Dibatalkan
                                @elseif($latestReg && $latestReg->invoice)
                                    {{ $latestReg->invoice->remaining_balance <= 0 ? 'Lunas' : ($latestReg->invoice->total_paid > 0 ? 'DP / Sebagian' : 'Belum Bayar') }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Dokumen:</span>
                            <span class="font-semibold text-ink">{{ $primaryMember?->document_status_label ?? 'Belum Upload' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Tanggal Daftar:</span>
                            <span class="text-text-body">{{ $latestReg ? $latestReg->created_at->translatedFormat('d M Y') : $userItem->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-border flex items-center gap-2 justify-between">
                        <a href="{{ route('admin.users.show', $userItem->id) }}" 
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-sage-dark transition-colors border border-border-strong">
                            <span>Lihat Detail</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                        <button type="button" 
                                @click="selectedUser = { id: {{ $userItem->id }}, name: '{{ addslashes($userItem->name) }}', phone: '{{ $userItem->phone_formatted }}', url: '{{ route('admin.users.destroy', $userItem->id) }}' }; deleteModalOpen = true;"
                                class="px-3 py-2 text-status-danger hover:text-status-danger bg-status-danger-bg hover:bg-status-danger-bg rounded-xl border border-status-danger-border transition-colors cursor-pointer text-xs font-bold flex items-center gap-1"
                                title="Hapus Jamaah">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-border p-8 text-center">
                    <p class="text-xs text-text-body">Tidak ada data jamaah yang sesuai kriteria pencarian.</p>
                </div>
            @endforelse

            @if($users->hasPages())
                <div class="pt-2">
                    {{ $users->links() }}
                </div>
            @endif
        </div>        {{-- Modal Konfirmasi Hapus Jamaah (Fixed Viewport Overlay) --}}
        <template x-teleport="body">
            <div x-show="deleteModalOpen" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" 
                 style="display: none;"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="modal-user-title"
                 @keydown.escape.window="closeDeleteModal()">

                {{-- Backdrop --}}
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
                                <h3 class="text-lg font-bold text-dark" id="modal-user-title">Hapus Akun Jamaah?</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-text-body">
                                        Apakah Anda yakin ingin menghapus akun jamaah <span class="font-bold text-ink" x-text="selectedUser.name"></span> (<span x-text="selectedUser.phone"></span>)?
                                    </p>
                                    <p class="text-xs text-status-danger mt-2 bg-status-danger-bg p-2.5 rounded-xl border border-status-danger">
                                        Perhatian: Seluruh data pendaftaran, berkas dokumen (KTP, KK, Paspor), dan riwayat setoran pembayaran milik akun ini akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-paper px-6 py-4 sm:flex sm:flex-row-reverse gap-3 border-t border-border">
                        <form :action="selectedUser.url" method="POST" class="inline-block w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-status-danger text-xs font-bold text-white hover:bg-status-danger focus:outline-none transition-colors shadow-xs cursor-pointer">
                                Ya, Hapus Akun Jamaah
                            </button>
                        </form>
                        <button type="button" @click="closeDeleteModal()" class="mt-3 sm:mt-0 w-full inline-flex justify-center items-center rounded-xl border border-border bg-white px-5 py-2.5 text-xs font-semibold text-dark hover:bg-paper focus:outline-none transition-colors cursor-pointer">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </template>

    </div>

</x-layouts.admin>
