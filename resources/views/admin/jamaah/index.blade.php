<x-layouts.admin :title="'Manajemen Jamaah — PT. Zein Internasional'">

    <div class="space-y-6 sm:space-y-8">
        
        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#12271E] tracking-tight">
                    Manajemen Jamaah
                </h1>
                <p class="text-xs sm:text-sm text-[#526057] mt-1">
                    Seluruh data jamaah yang terdaftar dalam sistem — termasuk yang didaftarkan oleh Penanggung Jawab tanpa akun login sendiri.
                </p>
            </div>
        </div>

        {{-- Bar Pencarian & Filter Server-Side --}}
        <div class="bg-white rounded-3xl border border-[#E0E7DC] p-5 sm:p-6 shadow-xs">
            <form method="GET" action="{{ route('admin.jamaah.index') }}" class="space-y-4">
                
                <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                    
                    {{-- Search Box --}}
                    <div class="relative flex-grow">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#526057]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari nama jamaah, NIK, No. KK, No. Paspor, WhatsApp..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#F8FAF7] border border-[#CCD8C7] text-xs sm:text-sm text-[#12271E] font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-all">
                    </div>

                    {{-- Tombol Cari & Reset --}}
                    <div class="flex items-center gap-2">
                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#1B3B2B] hover:bg-[#132E22] active:scale-98 transition-all shadow-xs cursor-pointer">
                            <span>Cari</span>
                        </button>
                        @if(request()->hasAny(['search', 'status', 'doc_status', 'relationship']))
                            <a href="{{ route('admin.jamaah.index') }}" 
                               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-[#526057] bg-[#EFF3EB] hover:bg-[#E2EBDC] transition-colors border border-[#CCD8C7]">
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Dropdown Filter --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-[#E0E7DC]">
                    
                    {{-- Filter Status Booking --}}
                    <div>
                        <label for="status" class="block text-[10px] font-bold uppercase tracking-wider text-[#526057] mb-1">
                            Status Booking
                        </label>
                        <select id="status" 
                                name="status" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-[#F8FAF7] border border-[#CCD8C7] text-xs text-[#12271E] font-medium focus:bg-white focus:outline-none">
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
                        <label for="doc_status" class="block text-[10px] font-bold uppercase tracking-wider text-[#526057] mb-1">
                            Status Dokumen
                        </label>
                        <select id="doc_status" 
                                name="doc_status" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-[#F8FAF7] border border-[#CCD8C7] text-xs text-[#12271E] font-medium focus:bg-white focus:outline-none">
                            <option value="">Semua Status Dokumen</option>
                            <option value="disetujui" {{ request('doc_status') === 'disetujui' ? 'selected' : '' }}>Disetujui / Lengkap</option>
                            <option value="menunggu_verifikasi" {{ request('doc_status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="ditolak" {{ request('doc_status') === 'ditolak' ? 'selected' : '' }}>Perlu Perbaikan / Ditolak</option>
                        </select>
                    </div>

                    {{-- Filter Hubungan --}}
                    <div>
                        <label for="relationship" class="block text-[10px] font-bold uppercase tracking-wider text-[#526057] mb-1">
                            Hubungan
                        </label>
                        <select id="relationship" 
                                name="relationship" 
                                onchange="this.form.submit()" 
                                class="w-full px-3 py-2 rounded-xl bg-[#F8FAF7] border border-[#CCD8C7] text-xs text-[#12271E] font-medium focus:bg-white focus:outline-none">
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
        <div class="hidden md:block bg-white rounded-3xl border border-[#E0E7DC] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#526057]">
                    <thead class="bg-[#EFF3EB]/60 border-b border-[#E0E7DC] text-[10px] uppercase font-bold tracking-wider text-[#12271E]">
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
                    <tbody class="divide-y divide-[#E0E7DC]">
                        @forelse($jamaahMembers as $index => $member)
                            @php
                                $reg = $member->registration;
                                $package = $reg?->package;
                                $bookerUser = $reg?->user;
                                $isCancelled = $reg && ($reg->status === 'dibatalkan' || $reg->cancellation_status === 'approved');
                                $hasAccount = $member->relationship === 'diri_sendiri' && $bookerUser !== null;
                            @endphp
                            <tr class="hover:bg-[#F8FAF7] transition-colors">
                                
                                {{-- Nomor Urut Pagination --}}
                                <td class="py-4 px-4 text-center font-medium text-[#526057]/70">
                                    {{ $jamaahMembers->firstItem() + $index }}
                                </td>

                                {{-- Nama Jamaah & Info Kontak --}}
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl {{ $hasAccount ? 'bg-[#1B3B2B]' : 'bg-[#526057]' }} text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-[#EFF3EB]">
                                            {{ strtoupper(substr($member->name ?? 'J', 0, 1)) }}{{ strtoupper(substr(explode(' ', trim($member->name ?? 'J'))[1] ?? '', 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-[#12271E] block text-sm leading-snug">
                                                {{ $member->name }}
                                            </span>
                                            <span class="text-[11px] text-[#526057] block mt-0.5">
                                                {{ $member->gender_label }}{{ $member->birth_date ? ', ' . $member->birth_date->translatedFormat('d M Y') : '' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- NIK & Nomor Paspor --}}
                                <td class="py-4 px-4">
                                    <div class="space-y-0.5 text-[11px]">
                                        <div class="flex items-center gap-1 font-mono text-[#12271E]">
                                            <span class="text-[#526057] font-sans text-[10px] font-bold uppercase">NIK:</span>
                                            <span>{{ $member->nik ?: '-' }}</span>
                                        </div>
                                        <div class="flex items-center gap-1 font-mono text-[#526057]">
                                            <span class="text-[#526057] font-sans text-[10px] font-bold uppercase">Paspor:</span>
                                            <span>{{ $member->no_passport ?: '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Hubungan Keluarga --}}
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full
                                        {{ $member->relationship === 'diri_sendiri' ? 'bg-[#EFF3EB] text-[#1B3B2B] border border-[#CCD8C7]' : 'bg-zinc-100 text-zinc-700 border border-zinc-200' }}">
                                        {{ $member->relationship_label }}
                                    </span>
                                </td>

                                {{-- Status Pernikahan --}}
                                <td class="py-4 px-4 text-[11px] font-medium text-[#12271E]">
                                    {{ $member->marital_status_label }}
                                </td>

                                {{-- Paket / Booking --}}
                                <td class="py-4 px-4">
                                    @if($package)
                                        <div>
                                            <span class="font-bold text-[#12271E] block truncate max-w-[180px]">
                                                {{ $package->name }}
                                            </span>
                                            <span class="text-[10px] text-[#526057] block mt-0.5">
                                                {{ $reg->registration_number }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-[#526057]/60 italic">Data tidak tersedia</span>
                                    @endif
                                </td>

                                {{-- Status Dokumen --}}
                                <td class="py-4 px-4">
                                    @if($member->document_status)
                                        <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full {{ $member->document_status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($member->document_status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $member->document_status_label ?? $member->document_status }}
                                        </span>
                                    @else
                                        <span class="text-[10px] text-[#526057]/60 italic">Belum Upload</span>
                                    @endif
                                </td>

                                {{-- Punya Akun Login --}}
                                <td class="py-4 px-4">
                                    @if($hasAccount)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                            Ya
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Tidak
                                        </span>
                                    @endif
                                </td>

                                {{-- Tombol Aksi --}}
                                <td class="py-4 px-4 text-right">
                                    @if($reg)
                                        <a href="{{ route('admin.registrations.show', $reg->id) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E2EBDC] transition-colors border border-[#CCD8C7] shadow-2xs">
                                            <span>Lihat Detail</span>
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                        </a>
                                    @else
                                        <span class="text-[10px] text-[#526057]/50 italic">-</span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 px-4 text-center">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <div class="w-12 h-12 rounded-2xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                        </div>
                                        <h3 class="text-base font-bold text-[#12271E]">Tidak ada jamaah yang ditemukan</h3>
                                        <p class="text-xs text-[#526057] leading-relaxed">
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
                <div class="p-4 sm:p-5 border-t border-[#E0E7DC] bg-[#EFF3EB]/20">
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
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl {{ $hasAccount ? 'bg-[#1B3B2B]' : 'bg-[#526057]' }} text-white flex items-center justify-center font-bold text-xs shrink-0 overflow-hidden shadow-xs ring-2 ring-[#EFF3EB]">
                                {{ strtoupper(substr($member->name ?? 'J', 0, 1)) }}{{ strtoupper(substr(explode(' ', trim($member->name ?? 'J'))[1] ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-[#12271E] leading-snug">{{ $member->name }}</h3>
                                <p class="text-[11px] text-[#526057]">
                                    {{ $member->relationship_label }}
                                    @if(!$hasAccount)
                                        <span class="text-zinc-400">· Tanpa Akun</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Badge Status Dokumen Mobile --}}
                        @if($member->document_status === 'disetujui')
                            <span class="text-[9px] font-bold uppercase text-emerald-800 bg-emerald-100/80 px-2.5 py-0.5 rounded-full border border-emerald-200 shrink-0">
                                Lengkap
                            </span>
                        @elseif($member->document_status === 'ditolak')
                            <span class="text-[9px] font-bold uppercase text-red-800 bg-red-100 px-2.5 py-0.5 rounded-full border border-red-200 shrink-0">
                                Ditolak
                            </span>
                        @elseif($member->document_status === 'menunggu_verifikasi')
                            <span class="text-[9px] font-bold uppercase text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-full border border-amber-200 shrink-0">
                                Menunggu
                            </span>
                        @else
                            <span class="text-[9px] font-medium text-zinc-600 bg-zinc-100 px-2 py-0.5 rounded-full shrink-0">
                                Belum Upload
                            </span>
                        @endif
                    </div>

                    {{-- Data Detail Ringkas Mobile --}}
                    <div class="text-xs border-t border-[#E0E7DC] pt-2.5 space-y-1.5">
                        <div class="flex justify-between">
                            <span class="text-[#526057]">NIK:</span>
                            <span class="font-mono font-semibold text-[#12271E]">{{ $member->nik ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#526057]">No. Paspor:</span>
                            <span class="font-mono font-semibold text-[#12271E]">{{ $member->no_passport ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#526057]">Status Nikah:</span>
                            <span class="font-semibold text-[#12271E]">{{ $member->marital_status_label }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#526057]">Paket:</span>
                            <span class="font-semibold text-[#1B3B2B] truncate max-w-[200px]">{{ $package?->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#526057]">No. Booking:</span>
                            <span class="font-mono text-[#526057]">{{ $reg?->registration_number ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#526057]">Punya Akun:</span>
                            <span class="font-semibold {{ $hasAccount ? 'text-emerald-700' : 'text-zinc-500' }}">
                                {{ $hasAccount ? 'Ya' : 'Tidak' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-[#E0E7DC]">
                        @if($reg)
                            <a href="{{ route('admin.registrations.show', $reg->id) }}" 
                               class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E2EBDC] transition-colors border border-[#CCD8C7]">
                                <span>Lihat Detail Booking</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-[#E0E7DC] p-8 text-center">
                    <p class="text-xs text-[#526057]">Tidak ada data jamaah yang sesuai kriteria pencarian.</p>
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
