<x-layouts.admin title="Booking Saya — Agen PT. Zein Internasional">
    @php 
        $totalActionCount = ($pendingDocsCount ?? 0) + ($pendingPaymentCount ?? 0); 
    @endphp

    {{-- ═══════════════════════════════════════════════════════════════
         1. KHUSUS TAMPILAN MOBILE (< 1024px) — MOBILE APP DASHBOARD
         Struktur: Header → Greeting → Summary → Perlu Tindakan → Daftar Jamaah
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="lg:hidden space-y-4 max-w-lg mx-auto pb-4">

        {{-- Mobile Header: Greeting & Quick Action --}}
        <div class="flex items-center justify-between gap-3 pt-1">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#164E3A] bg-[#EFF3EB] px-2.5 py-0.5 rounded-full border border-[#CCD8C7] inline-flex items-center gap-1 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ now()->translatedFormat('l, d M Y') }}
                </span>
                <h1 class="text-lg sm:text-xl font-extrabold text-[#12271E] tracking-tight truncate">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="text-[11px] text-[#526057] truncate">Konsultan &amp; Mitra Keagenan</p>
            </div>

            <a href="{{ route('admin.manual-registration.create') }}" 
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-white bg-[#164E3A] hover:bg-[#12422f] active:scale-95 transition-all shadow-xs border border-[#2D5A43]">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>+ Jamaah</span>
            </a>
        </div>

        {{-- Mobile Card Utama: Ringkasan Keagenan --}}
        <div class="bg-gradient-to-br from-[#134E3A] via-[#165B40] to-[#12422f] text-white rounded-3xl p-4 sm:p-5 shadow-sm relative overflow-hidden border border-white/10">
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-[#C2A264]/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-8 -bottom-8 w-36 h-36 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 space-y-3.5">
                {{-- Card Header --}}
                <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-[#C2A264]">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-200/80 block">Ringkasan Keagenan</span>
                            <span class="text-xs font-bold text-white block">Statistik Jamaah Binaan</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-300 bg-white/10 px-2.5 py-0.5 rounded-full border border-white/10">
                        Agen Resmi
                    </span>
                </div>

                {{-- 2x2 Grid --}}
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-emerald-200/70 uppercase tracking-wider block mb-0.5">Jamaah Binaan</span>
                        <div class="text-lg sm:text-xl font-extrabold text-white truncate">
                            {{ $totalMembersCount ?? $totalCount }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">{{ $totalCount }} Booking Terdaftar</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-emerald-200/70 uppercase tracking-wider block mb-0.5">Booking Aktif</span>
                        <div class="text-lg sm:text-xl font-extrabold text-emerald-300 truncate">
                            {{ $activeCount ?? 0 }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Sedang Berjalan</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-emerald-200/70 uppercase tracking-wider block mb-0.5">Riwayat Selesai</span>
                        <div class="text-lg sm:text-xl font-extrabold text-purple-200 truncate">
                            {{ $historyCount ?? 0 }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Tuntas Ibadah</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-emerald-200/70 uppercase tracking-wider block mb-0.5">Perlu Tindakan</span>
                        <div class="text-lg sm:text-xl font-extrabold {{ $totalActionCount > 0 ? 'text-[#C2A264]' : 'text-emerald-300' }} truncate">
                            {{ $totalActionCount }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Dokumen &amp; Tagihan</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Perlu Tindakan --}}
        @if($totalActionCount > 0)
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#4D5E54] flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        <span>PERLU TINDAKAN</span>
                    </h2>
                    <span class="text-xs font-semibold text-[#526057]">
                        {{ $totalActionCount }} Antrean
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-2">
                    @if(($pendingDocsCount ?? 0) > 0)
                        <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                           class="bg-white border border-amber-200 rounded-2xl p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs shrink-0">
                                    !
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-bold text-gray-900 truncate">Dokumen Menunggu Verifikasi</h3>
                                    <p class="text-[10px] text-gray-500 truncate">{{ $pendingDocsCount }} berkas jamaah sedang diverifikasi</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full border border-amber-300 shrink-0">
                                {{ $pendingDocsCount }} Berkas
                            </span>
                        </a>
                    @endif

                    @if(($pendingPaymentCount ?? 0) > 0)
                        <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                           class="bg-white border border-blue-200 rounded-2xl p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs shrink-0">
                                    !
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-bold text-gray-900 truncate">Menunggu Pembayaran / DP</h3>
                                    <p class="text-[10px] text-gray-500 truncate">{{ $pendingPaymentCount }} pendaftaran belum lunas</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full border border-blue-300 shrink-0">
                                {{ $pendingPaymentCount }} Booking
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- Mobile Section: Daftar Jamaah --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#4D5E54]">Daftar Jamaah Binaan</h2>
                <span class="text-[10px] text-gray-400">{{ $registrations->total() }} Total</span>
            </div>

            {{-- Tabs Switcher Mobile --}}
            <div class="grid grid-cols-2 gap-2 p-1 bg-[#EFF3EB] rounded-2xl border border-[#CCD8C7]">
                <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                   class="py-2 px-3 text-center rounded-xl text-xs font-bold transition-all {{ $currentTab === 'aktif' ? 'bg-[#164E3A] text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                    <span>Booking Aktif</span>
                    <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ $currentTab === 'aktif' ? 'bg-white/20 text-white' : 'bg-white text-gray-700' }}">{{ $activeCount ?? 0 }}</span>
                </a>
                <a href="{{ route('agen.bookings.index', ['tab' => 'riwayat']) }}" 
                   class="py-2 px-3 text-center rounded-xl text-xs font-bold transition-all {{ $currentTab === 'riwayat' ? 'bg-[#164E3A] text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                    <span>Riwayat Selesai</span>
                    <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ $currentTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-white text-gray-700' }}">{{ $historyCount ?? 0 }}</span>
                </a>
            </div>

            {{-- Mobile Search Form --}}
            <form method="GET" action="{{ route('agen.bookings.index') }}" class="flex gap-2">
                <input type="hidden" name="tab" value="{{ $currentTab }}">
                <div class="relative flex-grow">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari jamaah atau nomor registrasi..."
                           class="w-full h-10 pl-9 pr-3 rounded-xl border border-[#E8E4D9] bg-white text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#164E3A]/20 focus:border-[#164E3A] transition-all">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <button type="submit" class="h-10 px-4 rounded-xl text-xs font-bold text-white bg-[#164E3A] hover:bg-[#12422f] active:scale-95 transition-all shadow-xs cursor-pointer">
                    Cari
                </button>
            </form>

            {{-- Mobile Cards List --}}
            <div class="space-y-2.5">
                @forelse($registrations as $reg)
                    <div class="bg-white rounded-2xl border border-[#E8E4D9] p-3.5 shadow-2xs space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-[11px] bg-[#EFF3EB] text-[#164E3A] px-2.5 py-0.5 rounded-lg border border-[#D5DFD1]">
                                {{ $reg->registration_number }}
                            </span>
                            <x-status-badge :status="$reg->status" size="xs" />
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-900 text-sm truncate leading-snug">
                                {{ $reg->user->name }}
                            </h3>
                            <p class="text-xs text-gray-500 font-medium truncate mt-0.5">
                                {{ $reg->package->name }}
                                @if($reg->packageVariant)
                                    <span class="text-[#164E3A] font-semibold">({{ $reg->packageVariant->name }})</span>
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-gray-500 pt-1 border-t border-gray-100">
                            <span>{{ $reg->members->count() }} Anggota Jamaah</span>
                            <span>{{ $reg->created_at->translatedFormat('d M Y') }}</span>
                        </div>

                        <a href="{{ route('agen.bookings.show', $reg) }}" 
                           class="w-full inline-flex items-center justify-center gap-1.5 min-h-[40px] py-2 px-3 rounded-xl text-xs font-bold text-[#164E3A] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all shadow-2xs active:scale-95">
                            <span>Lihat Detail Booking</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-[#E8E4D9] p-8 text-center text-gray-500 space-y-2">
                        <p class="font-bold text-gray-900 text-xs">Belum Ada Data Booking</p>
                        <p class="text-[11px]">Tidak ada booking yang ditemukan pada filter ini.</p>
                    </div>
                @endforelse

                @if($registrations->hasPages())
                    <div class="pt-2">
                        {{ $registrations->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. KHUSUS TAMPILAN DESKTOP & TABLET LEBAR (>= 1024px)
         Mempertahankan Desain Desktop yang Sudah Ada Tanpa Perubahan
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="hidden lg:block max-w-[1600px] mx-auto w-full space-y-6 pb-12">
        
        {{-- Header Desktop Khusus Agen --}}
        <div class="bg-gradient-to-r from-[#134E3A] via-[#165B40] to-[#1B3B2B] text-white rounded-3xl p-6 sm:p-7 shadow-sm border border-white/10 relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-52 h-52 bg-[#C2A264]/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 relative z-10">
                <div class="space-y-1">
                    <span class="text-xs uppercase font-bold tracking-wider text-emerald-200 bg-white/10 px-3 py-0.5 rounded-full border border-white/15 inline-block">
                        Konsultan &amp; Mitra Keagenan
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        Booking Saya
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed">
                        Pantau status pendaftaran, berkas dokumen, dan pembayaran seluruh jamaah binaan Anda.
                    </p>
                </div>
                
                <a href="{{ route('admin.manual-registration.create') }}" 
                   class="self-start sm:self-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-[#12271E] bg-[#C2A264] hover:bg-[#b09153] transition-all shadow-xs shrink-0 cursor-pointer active:scale-95">
                    <svg class="w-4 h-4 text-[#12271E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Daftarkan Jamaah Baru</span>
                </a>
            </div>
        </div>

        {{-- Stat Cards Desktop (4 Kolom) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            
            {{-- Card 1: Total Jamaah Binaan --}}
            <div class="bg-white rounded-2xl border border-[#E8E4D9] p-4 sm:p-5 flex items-center justify-between shadow-xs hover:border-[#164E3A]/40 transition-all">
                <div class="min-w-0 pr-2">
                    <span class="text-xs font-semibold text-gray-500 block truncate">Total Jamaah Binaan</span>
                    <span class="text-2xl sm:text-3xl font-black tracking-tight text-gray-900 mt-1 block">
                        {{ $totalMembersCount ?? $totalCount }}
                    </span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">{{ $totalCount }} Booking Terdaftar</span>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-[#EFF3EB] text-[#164E3A] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
            </div>

            {{-- Card 2: Booking Aktif --}}
            <div class="bg-white rounded-2xl border border-[#E8E4D9] p-4 sm:p-5 flex items-center justify-between shadow-xs hover:border-[#164E3A]/40 transition-all">
                <div class="min-w-0 pr-2">
                    <span class="text-xs font-semibold text-gray-500 block truncate">Booking Aktif</span>
                    <span class="text-2xl sm:text-3xl font-black tracking-tight text-[#164E3A] mt-1 block">
                        {{ $activeCount ?? 0 }}
                    </span>
                    <span class="text-[10px] text-emerald-700 block mt-0.5">Sedang Berjalan</span>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            {{-- Card 3: Riwayat Selesai --}}
            <div class="bg-white rounded-2xl border border-[#E8E4D9] p-4 sm:p-5 flex items-center justify-between shadow-xs hover:border-[#164E3A]/40 transition-all">
                <div class="min-w-0 pr-2">
                    <span class="text-xs font-semibold text-gray-500 block truncate">Riwayat Selesai</span>
                    <span class="text-2xl sm:text-3xl font-black tracking-tight text-gray-900 mt-1 block">
                        {{ $historyCount ?? 0 }}
                    </span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Ibadah Tuntas &bull; Mabrur</span>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center shrink-0 border border-purple-100">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            {{-- Card 4: Perlu Tindakan --}}
            <div class="bg-white rounded-2xl border border-[#E8E4D9] p-4 sm:p-5 flex items-center justify-between shadow-xs hover:border-[#164E3A]/40 transition-all">
                <div class="min-w-0 pr-2">
                    <span class="text-xs font-semibold text-gray-500 block truncate">Perlu Tindakan</span>
                    <span class="text-2xl sm:text-3xl font-black tracking-tight {{ $totalActionCount > 0 ? 'text-amber-600' : 'text-emerald-700' }} mt-1 block">
                        {{ $totalActionCount }}
                    </span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Dokumen &amp; Tagihan</span>
                </div>
                <div class="w-11 h-11 rounded-2xl {{ $totalActionCount > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-100' }} flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
            </div>

        </div>

        {{-- Desktop Tab Navigasi & Pencarian --}}
        <div class="bg-white rounded-3xl border border-[#E8E4D9] shadow-xs overflow-hidden">
            
            {{-- Header Tab & Search Bar --}}
            <div class="p-4 sm:p-6 border-b border-[#E8E4D9] bg-[#F8FAF7]/60 space-y-4">
                
                {{-- Baris Tab --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}"
                       class="inline-flex items-center gap-2.5 min-h-[44px] px-4 py-2 rounded-xl font-bold text-xs sm:text-sm transition-all shrink-0 cursor-pointer {{ $currentTab === 'aktif' ? 'bg-[#164E3A] text-white shadow-xs' : 'bg-white text-gray-600 border border-[#E8E4D9] hover:text-gray-900 hover:border-gray-300' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                        </svg>
                        <span>Booking Aktif</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'aktif' ? 'bg-white/20 text-white' : 'bg-[#EFF3EB] text-[#164E3A]' }}">
                            {{ $activeCount ?? 0 }}
                        </span>
                    </a>

                    <a href="{{ route('agen.bookings.index', ['tab' => 'riwayat']) }}"
                       class="inline-flex items-center gap-2.5 min-h-[44px] px-4 py-2 rounded-xl font-bold text-xs sm:text-sm transition-all shrink-0 cursor-pointer {{ $currentTab === 'riwayat' ? 'bg-[#164E3A] text-white shadow-xs' : 'bg-white text-gray-600 border border-[#E8E4D9] hover:text-gray-900 hover:border-gray-300' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Riwayat Selesai</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-[#EFF3EB] text-gray-700' }}">
                            {{ $historyCount ?? 0 }}
                        </span>
                    </a>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('agen.bookings.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <input type="hidden" name="tab" value="{{ $currentTab }}">
                    <div class="relative flex-grow">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari nama jamaah, paket perjalanan, atau nomor registrasi..."
                               class="w-full h-11 pl-10 pr-4 rounded-xl border border-[#E8E4D9] bg-white text-xs sm:text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#164E3A]/20 focus:border-[#164E3A] transition-all">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit" class="h-11 px-5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#164E3A] hover:bg-[#12422f] transition-all inline-flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto cursor-pointer">
                            <span>Cari</span>
                        </button>
                        @if(request('search'))
                            <a href="{{ route('agen.bookings.index', ['tab' => $currentTab]) }}" class="h-11 px-3.5 rounded-xl text-xs font-semibold text-gray-600 bg-[#EFF3EB] hover:bg-[#E0E7DC] transition-colors inline-flex items-center justify-center cursor-pointer">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Desktop --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm border-collapse">
                    <thead class="bg-[#F8FAF7] text-gray-800 uppercase text-[11px] font-bold tracking-wider border-b border-[#E8E4D9]">
                        <tr>
                            <th class="py-3.5 px-5 whitespace-nowrap">No. Registrasi</th>
                            <th class="py-3.5 px-4">Nama Jamaah</th>
                            <th class="py-3.5 px-4">Paket Pilihan</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Anggota</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Tanggal Booking</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8E4D9]/80 bg-white">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-[#F8FAF7] transition-colors group">
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs bg-[#EFF3EB] text-[#164E3A] px-2.5 py-1 rounded-lg border border-[#D5DFD1] inline-flex items-center gap-1.5">
                                        {{ $reg->registration_number }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-bold text-gray-900">{{ $reg->user->name }}</td>
                                <td class="py-4 px-4 font-semibold text-gray-900">
                                    {{ $reg->package->name }}
                                    @if($reg->packageVariant)
                                        <span class="text-xs text-gray-500 block font-normal">{{ $reg->packageVariant->name }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <span class="font-bold text-[#164E3A]">{{ $reg->members->count() }}</span> Orang
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <x-status-badge :status="$reg->status" size="xs" />
                                </td>
                                <td class="py-4 px-4 text-gray-500 whitespace-nowrap">
                                    {{ $reg->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('agen.bookings.show', $reg) }}" 
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[#164E3A] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all shadow-2xs">
                                        <span>Lihat Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 px-4 text-center text-gray-500">
                                    Belum ada booking yang ditemukan pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($registrations->hasPages())
                <div class="p-4 border-t border-[#E8E4D9] bg-[#F8FAF7]">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.admin>
