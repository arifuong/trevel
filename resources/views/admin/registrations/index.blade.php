<x-layouts.admin :title="($currentTab === 'riwayat' ? 'Riwayat Booking Selesai' : 'Verifikasi Dokumen & Pendaftaran') . ' — Admin PT. Zein Internasional'">

    <div class="max-w-[1600px] mx-auto w-full space-y-6">

        {{-- ═══════════════════════════════════════════════════════════════
             1. HEADER HALAMAN
             ═══════════════════════════════════════════════════════════════ --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-[26px] font-bold text-ink tracking-tight">
                    {{ $currentTab === 'riwayat' ? 'Riwayat Booking & Perjalanan Selesai' : 'Verifikasi Dokumen & Pendaftaran' }}
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-1.5 leading-relaxed">
                    {{ $currentTab === 'riwayat' ? 'Arsip seluruh pendaftaran dan perjalanan ibadah jamaah yang telah tuntas dilaksanakan.' : 'Periksa kelengkapan berkas, validasi pembayaran, dan pantau status calon jamaah aktif.' }}
                </p>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             2. TAB BOOKING: AKTIF VS RIWAYAT (SEGMENTED NAVIGATION)
             ═══════════════════════════════════════════════════════════════ --}}
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.registrations.index', array_merge(request()->except('page', 'tab', 'status', 'phase', 'blocking_stage'), ['tab' => 'aktif'])) }}"
               class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all {{ $currentTab === 'aktif' ? 'bg-primary text-white shadow-xs border border-primary' : 'bg-white text-text-body border border-border hover:text-ink hover:border-border-strong hover:bg-paper' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                </svg>
                <span>Booking Aktif</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'aktif' ? 'bg-white/20 text-white' : 'bg-sage text-primary border border-sage-dark' }}">
                    {{ $activeCount }}
                </span>
            </a>
            <a href="{{ route('admin.registrations.index', array_merge(request()->except('page', 'tab', 'status', 'phase', 'blocking_stage'), ['tab' => 'riwayat'])) }}"
               class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all {{ $currentTab === 'riwayat' ? 'bg-primary text-white shadow-xs border border-primary' : 'bg-white text-text-body border border-border hover:text-ink hover:border-border-strong hover:bg-paper' }}">
                <svg class="w-4 h-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Riwayat Selesai</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-sage text-ink border border-sage-dark' }}">
                    {{ $historyCount }}
                </span>
            </a>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════
             3. STATISTIC CARDS (5 KOLOM TAB AKTIF / 3 KOLOM TAB RIWAYAT)
             ═══════════════════════════════════════════════════════════════ --}}
        @if($currentTab === 'aktif')
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
                {{-- 1. Total Booking Aktif --}}
                <div class="bg-white rounded-2xl border border-border p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-border-strong transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-text-body block truncate">Total Booking Aktif</span>
                        <span class="text-2xl font-bold tracking-tight text-ink mt-1 block">{{ $activeCount }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0 border border-sage-dark">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                    </div>
                </div>

                {{-- 2. Verifikasi Tahap Awal --}}
                <div class="bg-white rounded-2xl border border-status-warning-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-status-warning-border transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-status-warning block truncate">Verifikasi Tahap Awal</span>
                        <span class="text-2xl font-bold tracking-tight text-status-warning mt-1 block">{{ $pendingDocsCount }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0 border border-status-warning-border">
                        <svg class="w-5 h-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                </div>

                {{-- 3. Dokumen Keberangkatan --}}
                <div class="bg-white rounded-2xl border border-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-border-strong transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-primary block truncate">Dokumen Keberangkatan</span>
                        <span class="text-2xl font-bold tracking-tight text-ink mt-1 block">{{ $pendingDepartureDocsCount ?? 0 }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0 border border-border">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>

                {{-- 4. Menunggu Bayar DP --}}
                <div class="bg-white rounded-2xl border border-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-border-strong transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-primary block truncate">Menunggu Bayar DP</span>
                        <span class="text-2xl font-bold tracking-tight text-ink mt-1 block">{{ $pendingPaymentCount }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0 border border-border">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                        </svg>
                    </div>
                </div>

                {{-- 5. Jamaah Lunas / Berangkat --}}
                <div class="bg-white rounded-2xl border border-status-success-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-status-success-border transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-status-success block truncate">Jamaah Lunas / Berangkat</span>
                        <span class="text-2xl font-bold tracking-tight text-status-success mt-1 block">{{ $verifiedJamaahCount }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0 border border-status-success-border">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        @else
            {{-- Kartu Ringkasan Status (Tab Riwayat Selesai) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                {{-- 1. Total Perjalanan Selesai --}}
                <div class="bg-white rounded-2xl border border-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-border-strong transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-primary block truncate">Total Perjalanan Selesai</span>
                        <span class="text-2xl font-bold tracking-tight text-ink mt-1 block">{{ $historyCount }} Booking</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0 border border-border">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                {{-- 2. Total Jamaah Terlayani --}}
                <div class="bg-white rounded-2xl border border-border p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-border-strong transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-text-body block truncate">Total Jamaah Terlayani</span>
                        <span class="text-2xl font-bold tracking-tight text-ink mt-1 block">{{ $completedMembersCount }} Jamaah</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0 border border-sage-dark">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                </div>

                {{-- 3. Total Nilai Transaksi Tuntas --}}
                <div class="bg-white rounded-2xl border border-status-success-border/80 p-4.5 sm:p-5 flex items-center justify-between shadow-2xs hover:border-status-success-border transition-all min-h-[96px]">
                    <div class="min-w-0 pr-2">
                        <span class="text-xs font-medium text-status-success block truncate">Total Nilai Transaksi Tuntas</span>
                        <span class="text-2xl font-bold tracking-tight text-status-success mt-1 block">Rp {{ number_format($completedRevenue, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0 border border-status-success-border">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" />
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════
             4. FILTER, QUICK TABS, & PENCARIAN
             ═══════════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-2xl border border-border shadow-xs overflow-hidden">
            @if($currentTab === 'aktif')
                {{-- Quick Phase Navigation & Secondary Priority Filter --}}
                <div class="px-4 sm:px-5 py-3 bg-paper border-b border-border flex flex-wrap items-center justify-between gap-3 text-xs">
                    {{-- Primary Phase Segmented Tabs --}}
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <a href="{{ route('admin.registrations.index', array_merge(request()->except('phase', 'blocking_stage', 'page'), ['tab' => 'aktif'])) }}"
                           class="px-3.5 py-1.5 rounded-xl font-semibold transition-all inline-flex items-center gap-2 {{ !request('phase') && !request('blocking_stage') ? 'bg-primary text-white shadow-xs' : 'text-text-body hover:text-ink hover:bg-white' }}">
                            <span>Semua Tahap</span>
                        </a>
                        <a href="{{ route('admin.registrations.index', array_merge(request()->except('phase', 'blocking_stage', 'page'), ['phase' => 'awal', 'tab' => 'aktif'])) }}"
                           class="px-3.5 py-1.5 rounded-xl font-semibold transition-all inline-flex items-center gap-2 {{ request('phase') === 'awal' ? 'bg-primary text-white shadow-xs' : 'text-text-body hover:text-ink hover:bg-white' }}">
                            <span>Tahap 1: Verifikasi Awal</span>
                            @if($pendingDocsCount > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold font-mono {{ request('phase') === 'awal' ? 'bg-status-warning text-status-warning' : 'bg-status-warning-bg text-status-warning' }}">
                                    {{ $pendingDocsCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.registrations.index', array_merge(request()->except('phase', 'blocking_stage', 'page'), ['phase' => 'keberangkatan', 'tab' => 'aktif'])) }}"
                           class="px-3.5 py-1.5 rounded-xl font-semibold transition-all inline-flex items-center gap-2 {{ request('phase') === 'keberangkatan' ? 'bg-primary text-white shadow-xs' : 'text-text-body hover:text-ink hover:bg-white' }}">
                            <span>Tahap 7: Dokumen Keberangkatan</span>
                            @if(($pendingDepartureDocsCount ?? 0) > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold font-mono {{ request('phase') === 'keberangkatan' ? 'bg-accent text-ink' : 'bg-primary-light text-primary' }}">
                                    {{ $pendingDepartureDocsCount }}
                                </span>
                            @endif
                        </a>
                    </div>

                    {{-- Secondary Information: Filter Cepat --}}
                    <div class="flex items-center gap-1.5 text-xs">
                        <span class="text-[11px] font-semibold text-text-body/80 uppercase tracking-wider shrink-0 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-text-body/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span>Prioritas:</span>
                        </span>
                        <a href="{{ route('admin.registrations.index', array_merge(request()->except('blocking_stage', 'phase', 'page'), ['blocking_stage' => 'tahap_1', 'tab' => 'aktif'])) }}"
                           class="px-2.5 py-1 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1.5 {{ request('blocking_stage') === 'tahap_1' ? 'bg-status-warning text-white shadow-xs' : 'bg-white text-status-warning border border-status-warning-border/80 hover:bg-status-warning-bg' }}">
                            <span>Perlu Verifikasi Tahap 1</span>
                            @if(($blockingStageTahap1Count ?? 0) > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold font-mono {{ request('blocking_stage') === 'tahap_1' ? 'bg-white text-status-warning' : 'bg-status-warning-bg text-status-warning' }}">
                                    {{ $blockingStageTahap1Count }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('admin.registrations.index', array_merge(request()->except('blocking_stage', 'phase', 'page'), ['blocking_stage' => 'tahap_7', 'tab' => 'aktif'])) }}"
                           class="px-2.5 py-1 rounded-lg text-xs font-semibold transition-all inline-flex items-center gap-1.5 {{ request('blocking_stage') === 'tahap_7' ? 'bg-primary text-white shadow-xs' : 'bg-white text-primary border border-border/80 hover:bg-sage' }}">
                            <span>Perlu Verifikasi Tahap 7</span>
                            @if(($blockingStageTahap7Count ?? 0) > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold font-mono {{ request('blocking_stage') === 'tahap_7' ? 'bg-white text-ink' : 'bg-primary-light text-primary' }}">
                                    {{ $blockingStageTahap7Count }}
                                </span>
                            @endif
                        </a>
                    </div>
                </div>
            @endif

            {{-- Filter Bar: Search, Status, & Cari --}}
            <div class="p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.registrations.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <input type="hidden" name="tab" value="{{ $currentTab }}">
                    @if(request('phase') && $currentTab === 'aktif')
                        <input type="hidden" name="phase" value="{{ request('phase') }}">
                    @endif
                    @if(request('blocking_stage') && $currentTab === 'aktif')
                        <input type="hidden" name="blocking_stage" value="{{ request('blocking_stage') }}">
                    @endif

                    {{-- Search Input (Flexible Width) --}}
                    <div class="relative flex-grow">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari nama jamaah, email, nomor HP, paket, atau nomor pendaftaran..."
                               class="w-full h-10.5 pl-10 pr-4 rounded-xl border border-border bg-white text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        <svg class="w-4 h-4 text-text-body/60 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>

                    @if($currentTab === 'aktif')
                        {{-- Filter Status Dropdown --}}
                        <div class="w-full sm:w-64 shrink-0">
                            <select name="status" 
                                    class="w-full h-10.5 px-3.5 rounded-xl border border-border text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white cursor-pointer">
                                <option value="">Semua Status Aktif</option>
                                <option value="menunggu_verifikasi_dokumen" {{ request('status') === 'menunggu_verifikasi_dokumen' ? 'selected' : '' }}>Menunggu Verifikasi Dokumen</option>
                                <option value="menunggu_pembayaran_dp" {{ request('status') === 'menunggu_pembayaran_dp' ? 'selected' : '' }}>Menunggu Pembayaran DP</option>
                                <option value="menunggu_verifikasi_pembayaran_dp" {{ request('status') === 'menunggu_verifikasi_pembayaran_dp' ? 'selected' : '' }}>Menunggu Verifikasi DP</option>
                                <option value="jamaah" {{ request('status') === 'jamaah' ? 'selected' : '' }}>Sudah Terdaftar Resmi</option>
                                <option value="cicilan_pelunasan" {{ request('status') === 'cicilan_pelunasan' ? 'selected' : '' }}>Proses Pelunasan</option>
                                <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="menunggu_kelengkapan_keberangkatan" {{ request('status') === 'menunggu_kelengkapan_keberangkatan' ? 'selected' : '' }}>Kelengkapan Dokumen Keberangkatan</option>
                                <option value="berangkat" {{ request('status') === 'berangkat' ? 'selected' : '' }}>Siap Berangkat</option>
                                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    @endif

                    {{-- Actions: Cari & Reset Buttons --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit" 
                                class="h-10.5 px-5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-ink transition-colors inline-flex items-center justify-center gap-1.5 shadow-2xs cursor-pointer w-full sm:w-auto">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                            <span>Cari</span>
                        </button>
                        @if(request('search') || request('status') || request('phase') || request('blocking_stage'))
                            <a href="{{ route('admin.registrations.index', ['tab' => $currentTab]) }}" 
                               class="h-10.5 w-10.5 rounded-xl border border-border bg-white text-text-body hover:text-ink hover:bg-sage transition-colors inline-flex items-center justify-center shrink-0"
                               title="Reset filter">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 5. TABEL DATA REGISTRASI
                 ═══════════════════════════════════════════════════════════ --}}
            <div class="overflow-x-auto border-t border-border">
                <table class="w-full text-left text-xs sm:text-sm border-collapse">
                    <thead class="bg-paper text-ink uppercase text-[11px] font-bold tracking-wider border-b border-border">
                        <tr>
                            <th scope="col" class="py-3.5 px-4 w-12 text-center whitespace-nowrap">No</th>
                            <th scope="col" class="py-3.5 px-4 sm:px-6 whitespace-nowrap">No. Pendaftaran</th>
                            <th scope="col" class="py-3.5 px-4">Nama Jamaah</th>
                            <th scope="col" class="py-3.5 px-4">Paket Umrah</th>
                            <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap">Jumlah Anggota</th>
                            <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                            <th scope="col" class="py-3.5 px-4 text-center whitespace-nowrap">Sumber</th>
                            <th scope="col" class="py-3.5 px-4 text-right whitespace-nowrap">Total Biaya</th>
                            <th scope="col" class="py-3.5 px-4 sm:px-6 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/80 bg-white">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-paper transition-colors group">
                                <td class="py-4 px-4 text-center font-medium text-text-body align-middle">{{ ($registrations->firstItem() ?? 1) + $loop->index }}</td>
                                {{-- 1. No. Pendaftaran --}}
                                <td class="py-4 px-4 sm:px-6 whitespace-nowrap align-middle">
                                    <div class="inline-flex items-center gap-1.5 font-mono font-bold text-xs bg-sage text-primary px-2.5 py-1 rounded-lg border border-sage-dark">
                                        <span>{{ $reg->registration_number }}</span>
                                    </div>
                                    <div class="text-[11px] text-text-body mt-1 flex items-center gap-1 font-normal">
                                        <svg class="w-3 h-3 text-text-body/60 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span>{{ $reg->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                </td>

                                {{-- 2. Nama Jamaah --}}
                                <td class="py-4 px-4 align-middle">
                                    <div class="font-bold text-ink text-xs sm:text-sm tracking-tight group-hover:text-primary transition-colors">
                                        {{ $reg->members->first()?->name ?? $reg->user?->name ?? 'Jamaah' }}
                                    </div>
                                    <div class="text-[11px] text-text-body mt-0.5 flex items-center gap-1 font-normal">
                                        <svg class="w-3 h-3 text-text-body/60 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                        </svg>
                                        <span>{{ $reg->contact_phone ?? $reg->user?->phone ?? '-' }}</span>
                                    </div>
                                </td>

                                {{-- 3. Paket Umrah --}}
                                <td class="py-4 px-4 align-middle">
                                    <div class="font-semibold text-ink text-xs sm:text-sm">
                                        {{ $reg->package->name }}
                                    </div>
                                    <div class="text-[11px] text-text-body mt-0.5 flex items-center gap-1 font-normal">
                                        <svg class="w-3 h-3 text-text-body/60 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                        <span>Berangkat: {{ $reg->package->departure_date ? $reg->package->departure_date->translatedFormat('d M Y') : '-' }}</span>
                                    </div>
                                </td>

                                {{-- 4. Jumlah Anggota --}}
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-sage text-primary border border-sage-dark">
                                        <svg class="w-3.5 h-3.5 text-primary/70 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                        </svg>
                                        <span>{{ $reg->members->count() }} Orang</span>
                                    </span>
                                </td>

                                {{-- 5. Status --}}
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    <x-status-badge :status="$reg->status" size="xs" />
                                </td>

                                {{-- 6. Sumber Pendaftaran --}}
                                <td class="py-4 px-4 text-center whitespace-nowrap align-middle">
                                    @if(!$reg->created_by)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/>
                                            </svg>
                                            Online
                                        </span>
                                    @elseif($reg->creator && $reg->creator->role === 'agen')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sage text-primary border border-border" title="{{ $reg->creator->name }}">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                            </svg>
                                            Agen: {{ Str::limit($reg->creator->name, 15) }}
                                        </span>
                                    @elseif($reg->creator)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sage text-primary border border-sage-dark" title="{{ $reg->creator->name }}">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                            </svg>
                                            Admin: {{ Str::limit($reg->creator->name, 15) }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-paper text-text-body border border-border">
                                            Online
                                        </span>
                                    @endif
                                </td>

                                {{-- 7. Total Biaya --}}
                                <td class="py-4 px-4 text-right whitespace-nowrap align-middle">
                                    <span class="font-bold text-ink text-xs sm:text-sm font-mono tracking-tight">
                                        Rp {{ number_format($reg->invoice->total_price ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>

                                {{-- 8. Aksi --}}
                                <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap align-middle">
                                    <a href="{{ route('admin.registrations.show', $reg) }}" 
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-primary hover:bg-ink transition-all shadow-2xs group/btn">
                                        <span>{{ $currentTab === 'riwayat' ? 'Lihat Arsip / Detail' : 'Periksa Berkas' }}</span>
                                        <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 px-4 text-center text-text-body">
                                    <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3 border border-sage-dark">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                        </svg>
                                    </div>
                                    <p class="font-bold text-sm text-ink">
                                        {{ $currentTab === 'riwayat' ? 'Belum Ada Riwayat Perjalanan Selesai' : 'Belum Ada Pendaftaran Aktif' }}
                                    </p>
                                    <p class="text-xs text-text-body mt-1 max-w-sm mx-auto">
                                        {{ $currentTab === 'riwayat' ? 'Data jamaah yang telah tuntas melaksanakan ibadah akan diarsipkan di sini.' : 'Tidak ditemukan pendaftaran jamaah aktif yang sesuai filter pencarian.' }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 6. PAGINATION
                 ═══════════════════════════════════════════════════════════ --}}
            @if($registrations->hasPages())
                <div class="p-4 border-t border-border bg-paper">
                    {{ $registrations->links() }}
                </div>
            @endif

        </div>

    </div>

</x-layouts.admin>
