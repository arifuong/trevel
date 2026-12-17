<x-layouts.admin :title="'Data Peserta — PT. Zein Internasional'">

    <div class="space-y-6 sm:space-y-8">
        
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">
                    Data Peserta
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-1">
                    Seluruh data jamaah yang terdaftar dalam sistem — termasuk yang didaftarkan oleh Penanggung Jawab tanpa akun login sendiri.
                </p>
            </div>
        </div>

        {{-- Bar Pencarian & Filter Server-Side --}}
        <div class="bg-white rounded-3xl border border-border p-5 sm:p-6 shadow-xs">
            <form method="GET" action="{{ route('admin.jamaah.index') }}" class="space-y-4">
                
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
                        @if(request()->hasAny(['search', 'status', 'doc_status', 'relationship']))
                            <a href="{{ route('admin.jamaah.index') }}" 
                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-text-body bg-sage hover:bg-sage-dark transition-colors border border-border-strong">
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Dropdown Filter --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-border">
                    
                    {{-- Filter Status Booking --}}
                    <div>
                        <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-text-body mb-1">
                            Status Booking
                        </label>
                        <select id="status" 
                                name="status" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-paper border border-border-strong text-xs text-ink font-medium focus:bg-white focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="terverifikasi" {{ request('status') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi / Jamaah Aktif</option>
                            <option value="pembayaran" {{ request('status') === 'pembayaran' ? 'selected' : '' }}>Proses Pembayaran</option>
                            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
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

                    {{-- Filter Hubungan --}}
                    <div>
                        <label for="relationship" class="block text-[10px] font-bold uppercase tracking-wider text-text-body mb-1">
                            Hubungan
                        </label>
                        <select id="relationship" 
                                name="relationship" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-paper border border-border-strong text-xs text-ink font-medium focus:bg-white focus:outline-none">
                            <option value="">Semua Hubungan</option>
                            <option value="diri_sendiri" {{ request('relationship') === 'diri_sendiri' ? 'selected' : '' }}>Diri Sendiri (Pemesan)</option>
                            <option value="suami" {{ request('relationship') === 'suami' ? 'selected' : '' }}>Suami</option>
                            <option value="istri" {{ request('relationship') === 'istri' ? 'selected' : '' }}>Istri</option>
                            <option value="anak" {{ request('relationship') === 'anak' ? 'selected' : '' }}>Anak</option>
                            <option value="orang_tua" {{ request('relationship') === 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                            <option value="saudara" {{ request('relationship') === 'saudara' ? 'selected' : '' }}>Saudara</option>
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
                            <th scope="col" class="py-4 px-4">NIK & No. Paspor</th>
                            <th scope="col" class="py-4 px-4">Hubungan</th>
                            <th scope="col" class="py-4 px-4">Status Nikah</th>
                            <th scope="col" class="py-4 px-4">Paket / Booking</th>
                            <th scope="col" class="py-4 px-4">Status Dokumen</th>
                            <th scope="col" class="py-4 px-4">Punya Akun</th>
                            <th scope="col" class="py-4 px-4 text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($jamaahMembers as $index => $member)
                            @php
                                $reg = $member->registration;
                                $package = $reg?->package;
                                $bookerUser = $reg?->user;
                                $isCancelled = $reg && ($reg->status === 'dibatalkan' || $reg->cancellation_status === 'approved');
                                $hasAccount = $member->relationship === 'diri_sendiri' && $bookerUser !== null;
                            @endphp
                            <tr class="hover:bg-paper transition-colors">
                                
                                {{-- Nomor Urut Pagination --}}
                                <td class="py-4 px-4 text-center font-medium text-text-body/70">
                                    {{ $jamaahMembers->firstItem() + $index }}
                                </td>

                                {{-- Nama Jamaah & Info Kontak --}}
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl {{ $hasAccount ? 'bg-primary' : 'bg-body' }} text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-sage">
                                            {{ strtoupper(substr($member->name ?? 'J', 0, 1)) }}{{ strtoupper(substr(explode(' ', trim($member->name ?? 'J'))[1] ?? '', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-ink block text-sm leading-snug">
                                                {{ $member->name }}
                                            </span>
                                            <span class="text-[11px] text-text-body block mt-0.5">
                                                {{ $member->gender_label }}{{ $member->birth_date ? ', ' . $member->birth_date->translatedFormat('d M Y') : '' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- NIK & Nomor Paspor --}}
                                <td class="py-4 px-4">
                                    <div class="space-y-0.5 text-[11px]">
                                        <div class="flex items-center gap-1 font-mono text-ink">
                                            <span class="text-text-body font-sans text-[10px] font-bold uppercase">NIK:</span>
                                            <span>{{ $member->nik ?: '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 font-mono text-text-body">
                                            <span class="text-text-body font-sans text-[10px] font-bold uppercase">Paspor:</span>
                                            <span>{{ $member->no_passport ?: '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Hubungan Keluarga --}}
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full
                                        {{ $member->relationship === 'diri_sendiri' ? 'bg-sage text-primary border border-border-strong' : 'bg-sage text-text-body border border-border' }}">
                                        {{ $member->relationship_label }}
                                    </span>
                                </td>

                                {{-- Status Pernikahan --}}
                                <td class="py-4 px-4 text-[11px] font-medium text-ink">
                                    {{ $member->marital_status_label }}
                                    @if($member->last_education || $member->occupation)
                                        <span class="block text-[10px] font-normal text-text-body mt-0.5">
                                            {{ $member->last_education_label }}{{ $member->occupation ? ' • ' . $member->occupation : '' }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Paket / Booking --}}
                                <td class="py-4 px-4">
                                    @if($package)
                                        <div>
                                            <span class="font-bold text-ink block truncate max-w-[180px]">
                                                {{ $package->name }}
                                            </span>
                                            <span class="text-[10px] text-text-body block mt-0.5">
                                                {{ $reg->registration_number }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-text-body/60 italic">Data tidak tersedia</span>
                                    @endif
                                </td>

                                {{-- Status Dokumen --}}
                                <td class="py-4 px-4">
                                    @if($member->document_status)
                                        <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full {{ $member->document_status === 'disetujui' ? 'bg-status-success-bg text-status-success' : ($member->document_status === 'ditolak' ? 'bg-status-danger-bg text-status-danger' : 'bg-status-warning-bg text-status-warning') }}">
                                            {{ $member->document_status_label ?? $member->document_status }}
                                        </span>
                                    @else
                                        <span class="text-[10px] text-text-body/60 italic">Belum Upload</span>
                                    @endif
                                </td>

                                {{-- Punya Akun Login --}}
                                <td class="py-4 px-4">
                                    @if($hasAccount)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-sage text-text-body border border-border">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Tidak
                                        </span>
                                    @endif
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="py-4 px-4 text-right">
                                    @if($reg)
                                        <a href="{{ route('admin.registrations.show', $reg->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-sage-dark transition-colors border border-border-strong shadow-2xs">
                                            <span>Lihat Detail</span>
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                        </a>
                                    @else
                                        <span class="text-[10px] text-text-body/50 italic">-</span>
                                    @endif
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
                                            Coba gunakan kata kunci nama jamaah, NIK, No. Paspor, atau reset filter.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Desktop --}}
            @if($jamaahMembers->hasPages())
                <div class="p-4 sm:p-5 border-t border-border bg-sage/20">
                    {{ $jamaahMembers->links() }}
                </div>
            @endif
        </div>

        {{-- Tampilan Kartu Khusus Mobile --}}
        <div class="md:hidden space-y-3.5">
            @forelse($jamaahMembers as $member)
                @php
                    $reg = $member->registration;
                    $package = $reg?->package;
                    $bookerUser = $reg?->user;
                    $isCancelled = $reg && ($reg->status === 'dibatalkan' || $reg->cancellation_status === 'approved');
                    $hasAccount = $member->relationship === 'diri_sendiri' && $bookerUser !== null;
                @endphp
                <div class="bg-white rounded-2xl border border-border p-4 shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl {{ $hasAccount ? 'bg-primary' : 'bg-body' }} text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-sage">
                                {{ strtoupper(substr($member->name ?? 'J', 0, 1)) }}{{ strtoupper(substr(explode(' ', trim($member->name ?? 'J'))[1] ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-ink leading-snug">{{ $member->name }}</h3>
                                <p class="text-[11px] text-text-body">
                                    {{ $member->relationship_label }}
                                    @if(!$hasAccount)
                                        <span class="text-text-muted">· Tanpa Akun</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Badge Status Dokumen Mobile --}}
                        @if($member->document_status === 'disetujui')
                            <span class="text-[9px] font-bold uppercase text-status-success bg-status-success-bg/80 px-2.5 py-0.5 rounded-full border border-status-success-border shrink-0">
                                Lengkap
                            </span>
                        @elseif($member->document_status === 'ditolak')
                            <span class="text-[9px] font-bold uppercase text-status-danger bg-status-danger-bg px-2.5 py-0.5 rounded-full border border-status-danger-border shrink-0">
                                Ditolak
                            </span>
                        @elseif($member->document_status === 'menunggu_verifikasi')
                            <span class="text-[9px] font-bold uppercase text-status-warning bg-status-warning-bg px-2.5 py-0.5 rounded-full border border-status-warning-border shrink-0">
                                Menunggu
                            </span>
                        @else
                            <span class="text-[9px] font-medium text-text-body bg-sage px-2 py-0.5 rounded-full shrink-0">
                                Belum Upload
                            </span>
                        @endif
                    </div>

                    {{-- Data Detail Ringkas Mobile --}}
                    <div class="text-xs border-t border-border pt-2.5 space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-text-body">NIK:</span>
                            <span class="font-mono font-semibold text-ink">{{ $member->nik ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">No. Paspor:</span>
                            <span class="font-mono font-semibold text-ink">{{ $member->no_passport ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Status Nikah:</span>
                            <span class="font-semibold text-ink">{{ $member->marital_status_label }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Pendidikan:</span>
                            <span class="font-semibold text-ink">{{ $member->last_education_label }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Pekerjaan:</span>
                            <span class="font-semibold text-ink">{{ $member->occupation ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Vaksin COVID:</span>
                            <span class="font-semibold text-ink">{{ $member->covid_vaccine_dose_label }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-text-body shrink-0">Kondisi Kesehatan:</span>
                            <span class="font-semibold text-ink text-right">{{ !empty($member->medical_conditions_labels) ? implode(', ', $member->medical_conditions_labels) : 'Tidak ada' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Paket:</span>
                            <span class="font-semibold text-primary truncate max-w-[200px]">{{ $package?->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">No. Booking:</span>
                            <span class="font-mono text-text-body">{{ $reg?->registration_number ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-body">Punya Akun:</span>
                            <span class="font-semibold {{ $hasAccount ? 'text-status-success' : 'text-text-body' }}">
                                {{ $hasAccount ? 'Ya' : 'Tidak' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-border">
                        @if($reg)
                            <a href="{{ route('admin.registrations.show', $reg->id) }}" 
                               class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-primary bg-sage hover:bg-sage-dark transition-colors border border-border-strong">
                                <span>Lihat Detail Booking</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-border p-8 text-center">
                    <p class="text-xs text-text-body">Tidak ada data jamaah yang sesuai kriteria pencarian.</p>
                </div>
            @endforelse

            @if($jamaahMembers->hasPages())
                <div class="pt-2">
                    {{ $jamaahMembers->links() }}
                </div>
            @endif
        </div>

    </div>

</x-layouts.admin>
