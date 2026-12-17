<x-layouts.admin :title="'Beranda Operasional — Admin PT. Zein Internasional'">

    {{-- ═══════════════════════════════════════════════════════════════
         1. KHUSUS TAMPILAN MOBILE (< 1024px) — MOBILE APP DASHBOARD
         Struktur: Header -> Ringkasan Statistik -> Informasi -> Menu
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="hidden">

        {{-- Mobile Header: Greeting & Quick Action --}}
        <div class="flex items-center justify-between gap-3 pt-1">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary bg-sage px-2.5 py-0.5 rounded-full border border-border-strong inline-flex items-center gap-1 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
                    {{ now()->translatedFormat('l, d M Y') }}
                </span>
                <h1 class="text-lg sm:text-xl font-extrabold text-ink tracking-tight truncate">
                    Halo, {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : (auth()->user()->name ?? 'Administrator') }}
                </h1>
                <p class="text-[11px] text-text-body truncate">Pusat Kendali Operasional</p>
            </div>

            <a href="{{ route('admin.packages.create') }}" 
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-95 transition-all shadow-xs border border-jade">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>+ Paket</span>
            </a>
        </div>

        {{-- Mobile Card Utama: Ringkasan Statistik Sistem --}}
        <div class="bg-primary text-white rounded-2xl p-4 sm:p-5 shadow-sm relative overflow-hidden border border-white/10">
            {{-- Background decorative elements --}}
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-gold/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-8 -bottom-8 w-36 h-36 bg-accent/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 space-y-3.5">
                {{-- Card Header --}}
                <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-gold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-accent/80 block">Ringkasan Sistem</span>
                            <span class="text-xs font-bold text-white block">Ikhtisar Keuangan & Data</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-accent bg-white/10 px-2.5 py-0.5 rounded-full border border-white/10">
                        Live Data
                    </span>
                </div>

                {{-- 2x2 Financial & Operational Stat Grid --}}
                <div class="grid grid-cols-2 gap-3 pt-1">
                    {{-- Dana Masuk --}}
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Dana Masuk</span>
                        <div class="text-sm sm:text-base font-extrabold text-accent truncate">
                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Diverifikasi</span>
                    </div>

                    {{-- Sisa Piutang --}}
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Sisa Tagihan</span>
                        <div class="text-sm sm:text-base font-extrabold text-gold truncate">
                            Rp {{ number_format($totalOutstanding, 0, ',', '.') }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Menunggu Pelunasan</span>
                    </div>

                    {{-- Total Jamaah --}}
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Total Jamaah</span>
                        <div class="text-lg sm:text-xl font-extrabold text-white truncate">
                            {{ $totalJamaah }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Akun Terdaftar</span>
                    </div>

                    {{-- Total Pendaftaran Aktif --}}
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Booking Aktif</span>
                        <div class="text-lg sm:text-xl font-extrabold text-white truncate">
                            {{ $totalPendaftaran }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">{{ $totalPaketAktif }} Paket Aktif</span>
                    </div>

                    {{-- Selesai Berangkat --}}
                    <div class="col-span-2 bg-ink/60 rounded-2xl p-3 border border-gold/30 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-gold-light uppercase tracking-wider block">Selesai Berangkat (Tahap 9)</span>
                            <span class="text-[9px] text-status-success/70 block">Jamaah Tuntas Ibadah</span>
                        </div>
                        <div class="text-base sm:text-lg font-extrabold text-white flex items-center gap-1.5">
                            <span class="text-gold-light font-bold text-xs">★</span>
                            <span>{{ $totalSelesai ?? 0 }} Jamaah</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Perlu Tindakan (Action Required Queues) --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-text-muted flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full {{ ($pendingDocsCount + $pendingPaymentsCount + $pendingCancellationsCount) > 0 ? 'bg-status-warning animate-pulse' : 'bg-accent' }}"></span>
                    <span>PERLU TINDAKAN</span>
                </h2>
                <span class="text-xs font-semibold text-text-body">
                    {{ $pendingDocsCount + $pendingPaymentsCount + $pendingCancellationsCount }} Antrean
                </span>
            </div>

            <div class="grid grid-cols-1 gap-2">
                {{-- Verifikasi Dokumen --}}
                <a href="{{ route('admin.registrations.index') }}" 
                   class="bg-white rounded-2xl border p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all min-h-[48px] {{ $pendingDocsCount > 0 ? 'border-status-warning-border bg-status-warning-bg/40' : 'border-border' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $pendingDocsCount > 0 ? 'bg-status-warning-bg text-status-warning' : 'bg-sage text-primary' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs font-bold text-ink truncate">Verifikasi Berkas Jamaah</h3>
                            <p class="text-[11px] text-text-body truncate">Paspor, KTP, KK, & Buku Nikah</p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingDocsCount > 0 ? 'bg-status-warning-bg text-status-warning border border-status-warning-border' : 'bg-sage text-text-body' }}">
                            {{ $pendingDocsCount }} Menunggu
                        </span>
                        <svg class="w-3.5 h-3.5 text-text-body" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>

                {{-- Verifikasi Pembayaran --}}
                <a href="{{ route('admin.payments.index') }}" 
                   class="bg-white rounded-2xl border p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all min-h-[48px] {{ $pendingPaymentsCount > 0 ? 'border-border bg-sage/40' : 'border-border' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $pendingPaymentsCount > 0 ? 'bg-primary-light text-primary' : 'bg-sage text-primary' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0a60.07 60.07 0 0015.797 2.101c.727.198 1.453-.342 1.453-1.096V6a.75.75 0 00-.75-.75h-.75m-15.75 0H21"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs font-bold text-ink truncate">Validasi Setoran Pembayaran</h3>
                            <p class="text-[11px] text-text-body truncate">Bukti transfer DP & Pelunasan</p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingPaymentsCount > 0 ? 'bg-primary-light text-primary border border-border-strong' : 'bg-sage text-text-body' }}">
                            {{ $pendingPaymentsCount }} Setoran
                        </span>
                        <svg class="w-3.5 h-3.5 text-text-body" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>

                {{-- Permohonan Batal --}}
                <a href="{{ route('admin.cancellations.index') }}" 
                   class="bg-white rounded-2xl border p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all min-h-[48px] {{ $pendingCancellationsCount > 0 ? 'border-status-warning-border bg-status-warning-bg/40' : 'border-border' }}">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $pendingCancellationsCount > 0 ? 'bg-status-warning-bg text-status-warning' : 'bg-sage text-primary' }}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs font-bold text-ink truncate">Validasi Pembatalan</h3>
                            <p class="text-[11px] text-text-body truncate">Pengajuan refund & pembatalan</p>
                        </div>
                    </div>
                    <div class="shrink-0 flex items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingCancellationsCount > 0 ? 'bg-status-warning-bg text-status-warning border border-status-warning-border' : 'bg-sage text-text-body' }}">
                            {{ $pendingCancellationsCount }} Pengajuan
                        </span>
                        <svg class="w-3.5 h-3.5 text-text-body" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
            </div>
        </div>

        {{-- Mobile Menu Cepat (Quick Shortcuts Grid) --}}
        <div class="space-y-2">
            <h2 class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Menu Cepat Admin</h2>
            <div class="grid grid-cols-4 gap-2">
                {{-- Paket --}}
                <a href="{{ route('admin.packages.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Paket</span>
                </a>

                {{-- Data Peserta --}}
                <a href="{{ route('admin.jamaah.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Peserta</span>
                </a>

                {{-- Pendaftaran --}}
                <a href="{{ route('admin.registrations.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Daftar</span>
                </a>

                {{-- Pembayaran --}}
                <a href="{{ route('admin.payments.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Bayar</span>
                </a>

                {{-- Hotel --}}
                <a href="{{ route('admin.hotels.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Hotel</span>
                </a>

                {{-- Maskapai --}}
                <a href="{{ route('admin.airlines.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Maskapai</span>
                </a>

                {{-- Galeri --}}
                <a href="{{ route('admin.galleries.index') }}" 
                   class="bg-white rounded-2xl border border-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-ink truncate w-full">Galeri</span>
                </a>

                {{-- Tambah Paket --}}
                <a href="{{ route('admin.packages.create') }}" 
                   class="bg-status-success-bg rounded-2xl border border-status-success-border p-2.5 flex flex-col items-center text-center shadow-2xs active:scale-95 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center mb-1.5 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </div>
                    <span class="text-[11px] font-bold text-primary truncate w-full">+ Paket</span>
                </a>
            </div>
        </div>

        {{-- Mobile Peringatan Jatuh Tempo (Hanya jika ada) --}}
        @if($upcomingDueInvoices->count() > 0)
            <div class="bg-white rounded-2xl border border-status-warning-border shadow-2xs overflow-hidden">
                <div class="p-3 bg-status-warning-bg/70 border-b border-status-warning-border flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-status-warning animate-pulse shrink-0"></span>
                        <h3 class="text-xs font-bold text-status-warning">Batas Pelunasan Dekat</h3>
                    </div>
                    <span class="text-[10px] font-bold text-status-warning bg-status-warning-bg px-2 py-0.5 rounded-full">
                        {{ $upcomingDueInvoices->count() }} Jamaah
                    </span>
                </div>
                <div class="divide-y divide-status-warning-border/60 p-1">
                    @foreach($upcomingDueInvoices->take(3) as $inv)
                        <div class="p-2.5 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <span class="font-bold text-ink block truncate text-xs">{{ $inv->registration->user->name ?? 'Jamaah' }}</span>
                                <span class="text-[10px] text-text-body block truncate">{{ $inv->registration->package->name ?? '-' }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-bold text-status-danger block text-xs">Rp {{ number_format($inv->remaining_balance, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-status-warning block">Jatuh: {{ \Carbon\Carbon::parse($inv->due_date)->translatedFormat('d M') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Mobile Pendaftaran Terbaru --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Pendaftaran Terbaru</h2>
                <a href="{{ route('admin.registrations.index') }}" class="text-[11px] font-bold text-primary hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if($recentRegistrations->count() > 0)
                <div class="space-y-2">
                    @foreach($recentRegistrations->take(4) as $reg)
                        <a href="{{ route('admin.registrations.show', $reg->id) }}" 
                           class="bg-white rounded-2xl border border-border p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-sage text-primary flex items-center justify-center font-bold text-xs shrink-0 border border-border-strong">
                                    {{ strtoupper(substr($reg->user->name ?? 'J', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-xs text-ink truncate">{{ $reg->user->name ?? 'Jamaah' }}</span>
                                    </div>
                                    <p class="text-[11px] text-text-body truncate mt-0.5">
                                        {{ $reg->package->name ?? '-' }} &bull; {{ $reg->members->count() }} Jamaah
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0 flex flex-col items-end gap-1">
                                <x-status-badge :status="$reg->status" size="xs" />
                                <span class="text-[9px] text-text-body">
                                    {{ $reg->created_at->diffForHumans(null, true) }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-border p-6 text-center shadow-2xs">
                    <p class="text-xs text-text-body">Belum ada pendaftaran jamaah baru.</p>
                </div>
            @endif
        </div>

        {{-- Mobile Ringkasan Kuota Paket --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Status Kuota Paket</h2>
                <a href="{{ route('admin.packages.index') }}" class="text-[11px] font-bold text-primary hover:underline">
                    Semua Paket &rarr;
                </a>
            </div>

            @if($packagesSummary->count() > 0)
                <div class="bg-white rounded-2xl border border-border divide-y divide-sage shadow-2xs overflow-hidden">
                    @foreach($packagesSummary->take(3) as $pkg)
                        <div class="p-3 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-xs text-ink truncate">{{ $pkg->name }}</span>
                                <span class="text-[10px] font-bold shrink-0 {{ $pkg->pax_count >= $pkg->quota ? 'text-status-danger' : 'text-primary' }}">
                                    {{ $pkg->pax_count }} / {{ $pkg->quota }} Kursi
                                </span>
                            </div>
                            @php
                                $fillPercentage = $pkg->quota > 0 ? min(100, round(($pkg->pax_count / $pkg->quota) * 100)) : 0;
                            @endphp
                            <div class="w-full bg-sage rounded-full h-1.5 overflow-hidden">
                                <div class="bg-primary h-full rounded-full transition-all" style="width: {{ $fillPercentage }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10px] text-text-body pt-0.5">
                                <span>{{ $pkg->departure_date ? \Carbon\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y') : 'TBA' }}</span>
                                <span class="font-semibold text-status-success">Rp {{ number_format($pkg->total_paid, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Mobile Analitik & Grafik Tren --}}
        <div class="space-y-3 pt-2">
            <div class="flex items-center justify-between">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-text-muted">Grafik Tren &amp; Analisis</h2>
                <span class="text-[10px] font-bold text-primary bg-sage px-2 py-0.5 rounded-full border border-border-strong">{{ $periodData['label'] }}</span>
            </div>

            <x-period-filter :filterData="$periodData" />

            <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-2">
                <div class="flex items-center justify-between border-b border-border pb-2">
                    <div>
                        <span class="text-xs font-bold text-ink block">Tren Pendaftaran</span>
                        <span class="text-[10px] text-text-body">Interval: {{ $periodData['granularity_label'] ?? 'Interval' }}</span>
                    </div>
                    <span class="text-xs font-extrabold text-primary">{{ number_format($totalPeriodRegistrations) }} Jamaah</span>
                </div>
                <div class="relative h-48 w-full">
                    <canvas id="registrationChartMobile"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs space-y-2">
                <div class="flex items-center justify-between border-b border-border pb-2">
                    <div>
                        <span class="text-xs font-bold text-ink block">Arus Kas Masuk</span>
                        <span class="text-[10px] text-text-body">Interval: {{ $periodData['granularity_label'] ?? 'Interval' }}</span>
                    </div>
                    <span class="text-xs font-extrabold text-gold">Rp {{ number_format($totalPeriodIncome, 0, ',', '.') }}</span>
                </div>
                <div class="relative h-48 w-full">
                    <canvas id="paymentChartMobile"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. KHUSUS TAMPILAN DESKTOP & TABLET LEBAR (>= 1024px)
         Mempertahankan Desain Desktop yang Sudah Ada Tanpa Perubahan
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="admin-dashboard-surface space-y-6 sm:space-y-8">

        {{-- 1. Header & Tombol Aksi --}}
        <div class="admin-dashboard-hero">
            <div class="admin-hero-content">
                <span class="admin-hero-role">Pusat Kendali · {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}</span>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                    Selamat datang, {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : auth()->user()->name }}!
                </h1>
                <p class="text-xs sm:text-sm mt-1">Pantau jamaah, pendaftaran, dan paket perjalanan dalam satu halaman.</p>

                <div class="admin-hero-metrics" aria-label="Ringkasan operasional">
                    <div><span>Jamaah</span><strong>{{ $totalJamaah }}</strong></div>
                    <div><span>Booking Aktif</span><strong>{{ $totalPendaftaran }}</strong></div>
                    <div><span>Paket Aktif</span><strong>{{ $totalPaketAktif }}</strong></div>
                </div>
                <div class="admin-hero-note"><span aria-hidden="true">“</span><p>Ringkasan operasional harian untuk membantu memantau data dan perjalanan jamaah.</p></div>

                <a href="{{ route('admin.packages.create') }}" class="admin-hero-action">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Tambah Paket Baru</span>
                </a>
            </div>

            <div class="admin-hero-art" aria-hidden="true">
                <div class="admin-hero-art-card">
                    <svg viewBox="0 0 220 190" fill="none">
                        <rect x="25" y="27" width="170" height="128" rx="18" fill="#F4FAF6"/>
                        <rect x="42" y="44" width="54" height="9" rx="4.5" fill="#B7D7C6"/>
                        <rect x="42" y="62" width="80" height="6" rx="3" fill="#D9E7DF"/>
                        <rect x="42" y="83" width="38" height="54" rx="9" fill="#D9F2E6"/>
                        <rect x="88" y="101" width="38" height="36" rx="9" fill="#B9E5CF"/>
                        <rect x="134" y="73" width="38" height="64" rx="9" fill="#94D6B5"/>
                        <path d="M45 92l14 11 17-17" stroke="#176447" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="171" cy="46" r="22" fill="#C7EFDA"/>
                        <path d="M162 46l6 6 12-13" stroke="#104A36" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M32 166h156" stroke="#B7D7C6" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="admin-hero-art-caption">Operasional terpantau</span>
            </div>
        </div>

        {{-- 2. Bagian Perlu Tindakan (Daftar Antrean) --}}
        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-text-muted mb-3">
                Perlu Tindakan
            </h2>
            @if(($pendingDocsCount + $pendingPaymentsCount + $pendingCancellationsCount) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                
                {{-- Verifikasi Dokumen --}}
                @if($pendingDocsCount > 0)
                <a href="{{ route('admin.registrations.index') }}" 
                   class="p-4 sm:p-5 rounded-2xl border transition-all duration-200 flex items-center justify-between shadow-2xs group {{ $pendingDocsCount > 0 ? 'bg-status-warning-bg/70 border-status-warning-border hover:border-status-warning-border' : 'bg-white border-border hover:border-primary/30' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold {{ $pendingDocsCount > 0 ? 'bg-status-warning-bg text-status-warning ring-2 ring-status-warning/30/40' : 'bg-sage text-text-body' }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-text-muted uppercase tracking-wider block">Verifikasi Dokumen</span>
                            <span class="text-sm sm:text-base font-bold text-ink block mt-0.5">
                                {{ $pendingDocsCount }} Berkas Menunggu
                            </span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-text-body group-hover:text-primary shadow-2xs border border-border">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
                @endif

                {{-- Verifikasi Pembayaran --}}
                @if($pendingPaymentsCount > 0)
                <a href="{{ route('admin.payments.index') }}" 
                   class="p-4 sm:p-5 rounded-2xl border transition-all duration-200 flex items-center justify-between shadow-2xs group {{ $pendingPaymentsCount > 0 ? 'bg-sage/70 border-border hover:border-border-strong' : 'bg-white border-border hover:border-primary/30' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold {{ $pendingPaymentsCount > 0 ? 'bg-primary-light text-primary ring-2 ring-border-strong/40' : 'bg-sage text-text-body' }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0a60.07 60.07 0 0015.797 2.101c.727.198 1.453-.342 1.453-1.096V6a.75.75 0 00-.75-.75h-.75m-15.75 0H21"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-text-muted uppercase tracking-wider block">Verifikasi Pembayaran</span>
                            <span class="text-sm sm:text-base font-bold text-ink block mt-0.5">
                                {{ $pendingPaymentsCount }} Setoran Menunggu
                            </span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-text-body group-hover:text-primary shadow-2xs border border-border">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
                @endif

                {{-- Validasi Pembatalan --}}
                @if($pendingCancellationsCount > 0)
                <a href="{{ route('admin.cancellations.index') }}" 
                   class="p-4 sm:p-5 rounded-2xl border transition-all duration-200 flex items-center justify-between shadow-2xs group {{ $pendingCancellationsCount > 0 ? 'bg-status-warning-bg/70 border-status-warning-border hover:border-status-warning-border' : 'bg-white border-border hover:border-primary/30' }}">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold {{ $pendingCancellationsCount > 0 ? 'bg-status-warning-bg text-status-warning ring-2 ring-status-warning/30/40' : 'bg-sage text-text-body' }}">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-text-muted uppercase tracking-wider block">Validasi Pembatalan</span>
                            <span class="text-sm sm:text-base font-bold text-ink block mt-0.5">
                                {{ $pendingCancellationsCount }} Permohonan
                            </span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-text-body group-hover:text-primary shadow-2xs border border-border">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
                @endif

            </div>
            @else
                <div class="rounded-2xl border border-status-success-border bg-status-success-bg/50 px-4 py-3 text-sm text-status-success">
                    Tidak ada antrean verifikasi yang perlu ditangani.
                </div>
            @endif
        </div>

        {{-- Grafik dan ringkasan paket tersedia melalui menu Laporan dan Paket. --}}

        {{-- Tampilkan daftar operasional hanya saat ada data yang perlu dilihat. --}}
        @if($upcomingDueInvoices->isNotEmpty() || $recentRegistrations->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

            {{-- Peringatan Batas Pembayaran --}}
            @if($upcomingDueInvoices->isNotEmpty())
            <div class="bg-white rounded-3xl border border-border shadow-xs overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-5 border-b border-border bg-sage/30">
                        <h2 class="text-base font-bold text-ink flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-status-warning animate-pulse"></span>
                            <span>Peringatan Batas Waktu Pembayaran</span>
                        </h2>
                        <p class="text-xs text-text-body mt-0.5">Daftar jamaah dengan sisa pembayaran yang mendekati batas waktu pelunasan.</p>
                    </div>

                    @if($upcomingDueInvoices->count() > 0)
                        <div class="divide-y divide-border">
                            @foreach($upcomingDueInvoices as $inv)
                                <div class="p-4 sm:px-6 hover:bg-sage/30 transition-colors flex items-center justify-between gap-4">
                                    <div class="truncate">
                                        <span class="font-bold text-ink block text-xs truncate">
                                            {{ $inv->registration->user->name ?? 'Jamaah' }}
                                        </span>
                                        <span class="text-[11px] text-text-body block truncate">
                                            {{ $inv->registration->package->name ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-bold text-status-danger block text-xs">
                                            Rp {{ number_format($inv->remaining_balance, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-text-body bg-status-warning-bg border border-status-warning-border px-2 py-0.5 rounded-md font-semibold inline-block mt-0.5">
                                            Batas: {{ \Carbon\Carbon::parse($inv->due_date)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-10 text-center text-xs text-text-body">
                            <svg class="w-8 h-8 text-status-success mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="font-semibold text-ink">Semua Pembayaran Tertib</p>
                            <p class="text-[11px] mt-0.5">Tidak ada jamaah yang melewati batas waktu pembayaran.</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Pendaftaran Terbaru --}}
            @if($recentRegistrations->isNotEmpty())
            <div class="bg-white rounded-3xl border border-border shadow-xs overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-6 py-5 border-b border-border flex items-center justify-between bg-sage/30">
                        <div>
                            <h2 class="text-base font-bold text-ink">
                                Pendaftaran Terbaru
                            </h2>
                            <p class="text-xs text-text-body mt-0.5">Daftar calon jamaah yang baru mendaftar.</p>
                        </div>
                        <a href="{{ route('admin.registrations.index') }}" class="text-xs font-bold text-primary hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    @if($recentRegistrations->count() > 0)
                        <div class="divide-y divide-border">
                            @foreach($recentRegistrations as $reg)
                                <a href="{{ route('admin.registrations.show', $reg->id) }}" class="p-4 sm:px-6 hover:bg-sage/30 transition-colors flex items-center justify-between gap-4 block group">
                                    <div class="truncate">
                                        <span class="font-bold text-ink block text-xs group-hover:text-primary transition-colors truncate">
                                            {{ $reg->user->name ?? 'Jamaah' }}
                                        </span>
                                        <span class="text-[11px] text-text-body block truncate">
                                            {{ $reg->package->name ?? '-' }} &bull; {{ $reg->members->count() }} Anggota Keluarga
                                        </span>
                                    </div>
                                    <div class="text-right shrink-0 flex flex-col items-end gap-1">
                                        <x-status-badge :status="$reg->status" size="xs" />
                                        <span class="text-[10px] text-text-body">
                                            {{ $reg->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="py-10 text-center text-xs text-text-body">
                            <svg class="w-8 h-8 text-text-body/40 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            <p class="font-semibold text-ink">Belum Ada Pendaftaran Baru</p>
                            <p class="text-[11px] mt-0.5">Pendaftaran calon jamaah akan langsung muncul di sini.</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
        @endif

    </div>

    @push('styles')
    <style>
        body:has(.admin-dashboard-surface),
        main:has(.admin-dashboard-surface) { background: #fff !important; }
        .admin-dashboard-surface { color: #17372a; }
        .admin-dashboard-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            align-items: center;
            gap: 1.5rem;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 1.6rem 1.8rem;
            border: 0;
            border-radius: 26px;
            color: #f5faf5;
            background: #104a36;
            box-shadow: 0 14px 30px rgb(9 42 31 / .14);
        }
        .admin-hero-content { position: relative; z-index: 1; min-width: 0; }
        .admin-hero-role {
            display: inline-flex;
            align-items: center;
            margin-bottom: .75rem;
            padding: .38rem .8rem;
            border: 1px solid rgb(255 255 255 / .2);
            border-radius: 999px;
            background: rgb(255 255 255 / .1);
            color: #d8f1e3;
            font-size: .68rem;
            font-weight: 750;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .admin-hero-metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .6rem; max-width: 720px; margin-top: 1.1rem; }
        .admin-hero-metrics > div { min-width: 0; padding: .7rem .85rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .09); }
        .admin-hero-metrics span, .admin-hero-metrics strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .admin-hero-metrics span { color: #c6ded1; font-size: .66rem; font-weight: 600; }
        .admin-hero-metrics strong { margin-top: .18rem; color: #fff; font-size: 1.08rem; font-weight: 800; }
        .admin-hero-note { display: flex; align-items: flex-start; gap: .65rem; max-width: 720px; margin-top: .65rem; padding: .68rem .85rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .08); }
        .admin-hero-note > span { color: #c7efda; font-family: Georgia, serif; font-size: 1.6rem; font-weight: 700; line-height: 1; }
        .admin-hero-note p { color: #d9e8df !important; font-size: .72rem; line-height: 1.45; }
        .admin-hero-action { display: inline-flex; align-items: center; justify-content: center; gap: .55rem; margin-top: .9rem; padding: .72rem 1rem; border: 1px solid #c7efda; border-radius: 13px; background: #c7efda; color: #173a2b !important; font-size: .78rem; font-weight: 750; box-shadow: 0 8px 18px rgb(0 0 0 / .12); transition: background .18s, transform .18s; }
        .admin-hero-action:hover { background: #aee2c8 !important; transform: translateY(-1px); }
        .admin-hero-art { position: relative; z-index: 1; display: grid; justify-items: center; gap: .55rem; }
        .admin-hero-art-card { width: min(100%, 250px); padding: .65rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 24px; background: rgb(255 255 255 / .08); }
        .admin-hero-art svg { display: block; width: 100%; height: auto; }
        .admin-hero-art-caption { color: #c6ded1; font-size: .68rem; font-weight: 650; letter-spacing: .02em; }
        .admin-dashboard-hero::before {
            content: "";
            position: absolute;
            z-index: 0;
            top: -300px;
            right: -12%;
            width: 500px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: transparent;
            border: 1px solid rgb(255 255 255 / .06);
            outline: 1px solid rgb(255 255 255 / .05);
            outline-offset: 40px;
            pointer-events: none;
        }
        .admin-dashboard-hero > :not(.absolute) { position: relative; z-index: 1; }
        .admin-dashboard-hero h1 { color: #fff !important; font-family: var(--font-display); letter-spacing: -.025em; }
        .admin-dashboard-hero p { color: #d6e4da !important; }
        .admin-dashboard-surface .rounded-2xl.border,
        .admin-dashboard-surface .rounded-3xl.border {
            border-color: #e1e7df;
            box-shadow: 0 5px 18px rgb(15 45 32 / .045);
        }
        .admin-dashboard-surface .bg-paper { background: #fff !important; }
        @media (max-width: 639px) {
            .admin-dashboard-hero { grid-template-columns: minmax(0, 1fr); gap: 1rem; padding: 1.25rem; border-radius: 20px; }
            .admin-dashboard-hero::before { right: -48%; top: -330px; width: 420px; }
            .admin-hero-metrics { grid-template-columns: minmax(0, 1fr); gap: .45rem; margin-top: .9rem; }
            .admin-hero-metrics > div { padding: .6rem .65rem; }
            .admin-hero-metrics strong { font-size: .95rem; }
            .admin-hero-art { display: none; }
        }
        @media (min-width: 640px) and (max-width: 899px) { .admin-dashboard-hero { grid-template-columns: minmax(0, 1fr) 190px; } .admin-hero-art-card { width: 190px; } }
    </style>
    @endpush



</x-layouts.admin>
