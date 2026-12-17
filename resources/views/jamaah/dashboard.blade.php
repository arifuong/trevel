<x-layouts.jamaah :title="'Beranda Jamaah — PT. Zein Internasional'">

    @php
        $regsToRender = $activeRegistrations ?? ($registration ? collect([$registration]) : collect());
        $docService = app(\App\Services\DocumentRequirementService::class);
    @endphp

    {{-- ═══════════════════════════════════════════════════════════════
         1. KHUSUS TAMPILAN MOBILE (< 1024px)
         Layout Persis Sesuai Gambar Referensi Visual (Mobile-First)
         Header Hijau Emerald → Hero Card → Progress 2 Kolom → Perlu Tindakan → Rombongan
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="hidden">

        {{-- Pesan Notifikasi Flash --}}
        @if(session('success'))
            <div class="mx-3.5 pt-3">
                <div class="p-3.5 rounded-2xl bg-status-success-bg border border-status-success-border text-xs text-status-success flex items-start gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-medium leading-relaxed">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="mx-3.5 pt-3">
                <div class="p-3.5 rounded-2xl bg-status-warning-bg border border-status-warning-border text-xs text-status-warning flex items-start gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 shrink-0 mt-0.5 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    <span class="font-medium leading-relaxed">{{ session('warning') }}</span>
                </div>
            </div>
        @endif

        {{-- ── SECTION 1: HEADER HIJAU EMERALD & HERO CARD ── --}}
        <div class="bg-primary px-4 pt-4 pb-6 rounded-b-[28px] shadow-sm text-white space-y-4">
            {{-- Greeting & Avatar / Notification Bell --}}
            <div class="flex items-center justify-between gap-3 pt-0.5 px-1">
                <div class="min-w-0">
                    <span class="text-xs text-white/80 font-normal block leading-tight">
                        Assalamu'alaikum,
                    </span>
                    <h1 class="text-lg sm:text-xl font-bold text-white tracking-tight truncate leading-snug mt-0.5">
                        {{ $user->name }}
                    </h1>
                </div>

                {{-- Notification Bell / Profil Shortcut --}}
                <a href="{{ route('jamaah.profile') }}" 
                   class="w-10 h-10 rounded-full bg-white/15 border border-white/25 hover:bg-white/20 active:scale-95 flex items-center justify-center text-white relative shadow-xs transition-all shrink-0"
                   title="Pengaturan Profil">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    @if($regsToRender->isNotEmpty())
                        <span class="w-2.5 h-2.5 bg-status-danger rounded-full absolute top-1.5 right-1.5 ring-2 ring-primary"></span>
                    @endif
                </a>
            </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 KONDISI A (MOBILE): ADA BOOKING AKTIF (HERO CARD "PERJALANAN ANDA")
                 ═══════════════════════════════════════════════════════════════ --}}
            @if(($dashboardState ?? 'A') === 'A' && $regsToRender->isNotEmpty())
                @php
                    $leadReg = $regsToRender->first();
                    $depDateLead = $leadReg->package?->departure_date ? \Carbon\Carbon::parse($leadReg->package->departure_date)->startOfDay() : null;
                    $daysLeftLead = $depDateLead ? (int) now()->startOfDay()->diffInDays($depDateLead, false) : null;
                @endphp
                <div class="bg-jade/80 border border-white/15 rounded-2xl p-4 sm:p-5 text-white shadow-inner relative overflow-hidden backdrop-blur-xs">
                    {{-- Decorative Subtle Accent --}}
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-gold/10 rounded-full blur-xl pointer-events-none"></div>

                    {{-- Label Header --}}
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-accent/90 block">
                            PERJALANAN ANDA
                        </span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/15 text-accent border border-white/20">
                            {{ $leadReg->status_label }}
                        </span>
                    </div>

                    {{-- Nama Paket --}}
                    <h2 class="text-xl sm:text-2xl font-semibold text-white mt-1.5 tracking-tight leading-snug truncate">
                        {{ $leadReg->packageVariant ? $leadReg->packageVariant->name : ($leadReg->package->name ?? 'Paket Perjalanan Umrah') }}
                    </h2>

                    {{-- Tanggal & Durasi --}}
                    <p class="text-xs text-white/75 font-medium mt-1">
                        {{ $leadReg->package?->departure_date ? \Carbon\Carbon::parse($leadReg->package->departure_date)->translatedFormat('d F Y') : 'Jadwal Reguler' }} &bull; {{ $leadReg->package->duration ?? 9 }} hari
                    </p>

                    {{-- Countdown Hari & Kode Registrasi --}}
                    <div class="flex items-baseline justify-between mt-4 pt-1">
                        <div class="flex items-baseline gap-1.5">
                            @if($daysLeftLead !== null)
                                @if($daysLeftLead > 0)
                                    <span class="text-3xl sm:text-4xl font-display font-semibold num text-white leading-none tracking-tight">{{ $daysLeftLead }}</span>
                                    <span class="text-xs sm:text-sm text-white/80 font-medium">hari lagi</span>
                                @elseif($daysLeftLead === 0)
                                    <span class="text-2xl font-display font-semibold text-accent leading-none">Hari Ini</span>
                                    <span class="text-xs text-white/80 font-medium">Keberangkatan</span>
                                @else
                                    <span class="text-2xl font-semibold text-white leading-none">Berangkat</span>
                                @endif
                            @else
                                <span class="text-xl font-bold text-white leading-none">Segera Berangkat</span>
                            @endif
                        </div>

                        <span class="text-xs font-mono font-semibold text-accent/80 tracking-wider">
                            {{ $leadReg->registration_number }}
                        </span>
                    </div>
                </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 KONDISI B (MOBILE): SEMUA BOOKING SUDAH 'SELESAI' (PUNYA RIWAYAT)
                 ═══════════════════════════════════════════════════════════════ --}}
            @elseif(($dashboardState ?? '') === 'B' && $latestCompleted)
                <div class="bg-jade/80 border border-gold/30 rounded-2xl p-4 sm:p-5 text-white shadow-inner relative overflow-hidden backdrop-blur-xs space-y-3">
                    <div class="flex items-center justify-between border-b border-white/10 pb-2">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gold-light block">
                                Alhamdulillah &bull; Perjalanan Tuntas
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-accent/15 text-gold-light border border-accent/40">
                                Selesai
                            </span>
                        </div>
                        <span class="text-[10px] font-mono text-text-muted">{{ $latestCompleted->registration_number }}</span>
                    </div>
                    <h2 class="text-base sm:text-lg font-bold text-white tracking-tight leading-snug">
                        Terima kasih telah menyelesaikan ibadah Umrah bersama PT Zein Internasional 
                    </h2>
                    <p class="text-xs text-white/75 leading-relaxed">
                        {{ $latestCompleted->package->name ?? 'Paket Ibadah' }} &bull; Tahap 9 dari 9 &bull; 100% &bull; LUNAS ✓
                    </p>
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('jamaah.registration.create') }}" class="flex-1 py-2 px-3 rounded-xl bg-gold text-ink font-bold text-xs text-center shadow-xs hover:brightness-110 transition-all">
                            Pilih Paket Umrah/Haji Berikutnya
                        </a>
                        <a href="{{ route('jamaah.history') }}" class="py-2 px-3 rounded-xl bg-white/15 text-white font-bold text-xs border border-white/20 hover:bg-white/25 transition-all">
                            Lihat Riwayat Perjalanan Saya
                        </a>
                    </div>
                    <div class="pt-1 text-right">
                        <a href="{{ route('jamaah.my-registration', ['id' => $latestCompleted->id]) }}" class="text-[11px] font-bold text-accent hover:underline">
                            Detail Pendaftaran &rarr;
                        </a>
                    </div>
                </div>

            {{-- ═══════════════════════════════════════════════════════════════
                 KONDISI C (MOBILE): BELUM PERNAH BOOKING SAMA SEKALI (AKUN BARU)
                 ═══════════════════════════════════════════════════════════════ --}}
            @else
                <div class="bg-jade/80 border border-white/15 rounded-2xl p-4 sm:p-5 text-white shadow-inner relative overflow-hidden backdrop-blur-xs space-y-3">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-gold-light block">
                        Langkah Awal Ibadah
                    </span>
                    <h2 class="text-lg sm:text-xl font-bold text-white tracking-tight leading-snug">
                        Wujudkan Niat Suci Menuju Baitullah
                    </h2>
                    <p class="text-xs text-white/75 leading-relaxed">
                        Pilih paket ibadah Umrah & Haji Khusus terbaik dengan bimbingan resmi sesuai Sunnah.
                    </p>
                    <div class="pt-1 flex flex-col gap-2">
                        <a href="{{ route('jamaah.registration.create') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gold text-ink font-bold text-xs shadow-xs hover:brightness-110 transition-all">
                            <span>Pilih Paket Umrah/Haji Pertama Anda</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('jamaah.registration.create') }}" class="w-full text-center py-2 px-4 rounded-xl bg-white/15 text-white font-semibold text-xs border border-white/20 transition-all">
                            Daftar Paket Sekarang
                        </a>
                    </div>
                </div>
            @endif

        </div>

        {{-- ── SECTION 2: KONTEN UTAMA BODY (WARM STONE BACKGROUND) ── --}}
        <div class="px-3.5 sm:px-4 space-y-4">

            {{-- Multi-booking Switcher (jika ada lebih dari 1 booking aktif) --}}
            @if(($dashboardState ?? 'A') === 'A' && $regsToRender->count() > 1)
                <div class="p-3 bg-status-warning-bg rounded-2xl border border-status-warning-border text-xs text-status-warning font-semibold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-status-warning animate-pulse"></span>
                        <span>Anda memiliki {{ $regsToRender->count() }} Pendaftaran Aktif</span>
                    </div>
                    <span class="text-[10px] text-status-warning font-normal">Urutan Perhatian</span>
                </div>
            @endif

            @if(($dashboardState ?? 'A') === 'A' && $regsToRender->isNotEmpty())
                @foreach($regsToRender as $regIndex => $activeReg)
                    @php
                        $step = $activeReg->step_number;
                        $totalSteps = $activeReg->total_steps;
                        $progress = $activeReg->progress_percentage;

                        // Perhitungan Dokumen untuk Reg ini
                        $summaryReg = $docService->getDocumentsSummary($activeReg);
                        $rA = $summaryReg['group_a']['total_required'] ?? 0;
                        $vA = $summaryReg['group_a']['total_valid'] ?? 0;
                        $rB = $summaryReg['group_b']['total_required'] ?? 0;
                        $vB = $summaryReg['group_b']['total_valid'] ?? 0;
                        $totReq = $rA + $rB;
                        $totVal = $vA + $vB;
                        if ($totReq <= 0) {
                            $mCount = max(1, $activeReg->members->count());
                            $totReq = $mCount * 3;
                            $totVal = 0;
                            foreach ($activeReg->members as $m) {
                                if ($m->ktp_file) $totVal++;
                                if ($m->kk_file) $totVal++;
                                if ($m->passport_file) $totVal++;
                            }
                        }
                        $dPct = $totReq > 0 ? min(100, (int) round(($totVal / $totReq) * 100)) : 0;

                        // Perhitungan Pembayaran untuk Reg ini
                        $inv = $activeReg->invoice;
                        $tPrice = $inv && (float)$inv->total_price > 0 ? (float)$inv->total_price : (float)$activeReg->calculateOfficialTotalPrice();
                        $tPaid = $inv ? (float)$inv->total_paid : (float)$activeReg->payments()->where('status', 'disetujui')->sum('amount');
                        $pPct = $tPrice > 0 ? min(100, (int) round(($tPaid / $tPrice) * 100)) : 0;
                        $pdJt = number_format($tPaid / 1000000, 1, ',', '.');
                        $ttJt = number_format($tPrice / 1000000, 1, ',', '.');

                        // Perlu Tindakan
                        $regActions = [];
                        if ($activeReg->status === \App\Models\Registration::STATUS_MENUNGGU_PEMBAYARAN_DP || $activeReg->status === 'dokumen_disetujui') {
                            $regActions[] = [
                                'color' => 'red',
                                'title' => 'Termin 1 (DP) Menunggu Pembayaran',
                                'subtitle' => 'Rp ' . number_format($activeReg->calculateDpAmount(), 0, ',', '.') . ' · Segera selesaikan pembayaran DP',
                                'btn_text' => 'Bayar DP',
                                'url' => route('jamaah.payment.dp'),
                            ];
                        } elseif (in_array($activeReg->status, [\App\Models\Registration::STATUS_CICILAN_PELUNASAN, \App\Models\Registration::STATUS_JAMAAH])) {
                            $rem = $inv->remaining_balance ?? ($tPrice - $tPaid);
                            if ($rem > 0) {
                                $dueTxt = $inv?->due_date ? 'tempo ' . \Carbon\Carbon::parse($inv->due_date)->translatedFormat('d M Y') : 'sebelum keberangkatan';
                                $regActions[] = [
                                    'color' => 'red',
                                    'title' => 'Termin Pelunasan Jatuh Tempo',
                                    'subtitle' => 'Rp ' . number_format($rem, 0, ',', '.') . ' · ' . $dueTxt,
                                    'btn_text' => 'Bayar Pelunasan',
                                    'url' => route('jamaah.payment.pelunasan'),
                                ];
                            }
                        } elseif ($activeReg->status === \App\Models\Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP) {
                            $regActions[] = [
                                'color' => 'blue',
                                'title' => 'Verifikasi Pembayaran Sedang Diproses',
                                'subtitle' => 'Bukti setor Anda sedang divalidasi oleh tim verifikator',
                                'btn_text' => 'Lihat Status',
                                'url' => route('jamaah.my-registration'),
                            ];
                        }

                        if ($totReq > $totVal) {
                            $regActions[] = [
                                'color' => 'amber',
                                'title' => 'Unggah Kartu Vaksin Meningitis & Berkas',
                                'subtitle' => 'Dokumen belum lengkap (' . ($totReq - $totVal) . ' berkas lagi)',
                                'btn_text' => 'Lengkapi Berkas',
                                'url' => route('jamaah.my-registration'),
                            ];
                        }
                    @endphp

                    @if($regIndex > 0)
                        {{-- Sub-Header untuk Booking ke-2 dst --}}
                        <div class="pt-2 border-t border-border">
                            <span class="text-xs font-bold text-text-body uppercase tracking-wider">
                                Pendaftaran Aktif #{{ $regIndex + 1 }} &bull; {{ $activeReg->registration_number }}
                            </span>
                            <h3 class="text-base font-bold text-text-main mt-0.5">
                                {{ $activeReg->packageVariant ? $activeReg->packageVariant->name : ($activeReg->package->name ?? 'Paket Ibadah') }}
                            </h3>
                        </div>
                    @endif

                    {{-- ── PROGRESS CARDS: DOKUMEN & PEMBAYARAN SIDE BY SIDE ── --}}
                    <div class="grid grid-cols-2 gap-3">
                        
                        {{-- 1. Progress Dokumen (Biru) --}}
                        <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-sand shadow-xs flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm font-bold text-text-main">Dokumen</span>
                                    <span class="text-xs sm:text-sm font-semibold text-[#1D70B8]">{{ $dPct }}%</span>
                                </div>

                                {{-- Progress Bar --}}
                                <div class="w-full bg-[#EBF2F9] h-2 rounded-full overflow-hidden my-2.5">
                                    <div class="bg-[#1D70B8] h-full rounded-full transition-all duration-500" style="width: {{ $dPct }}%"></div>
                                </div>
                            </div>

                            <span class="text-[11px] text-text-body font-medium">
                                {{ $totVal }} dari {{ $totReq }} terverifikasi
                            </span>
                        </div>

                        {{-- 2. Progress Pembayaran (Emas/Cokelat) --}}
                        <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-sand shadow-xs flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs sm:text-sm font-bold text-text-main">Pembayaran</span>
                                    <span class="text-xs sm:text-sm font-semibold text-gold">{{ $pPct }}%</span>
                                </div>

                                {{-- Progress Bar --}}
                                <div class="w-full bg-[#FAF3E7] h-2 rounded-full overflow-hidden my-2.5">
                                    <div class="bg-gold h-full rounded-full transition-all duration-500" style="width: {{ $pPct }}%"></div>
                                </div>
                            </div>

                            <span class="text-[11px] text-text-body font-medium truncate block" title="Rp {{ $pdJt }} Jt / Rp {{ $ttJt }} Jt">
                                Rp {{ $pdJt }} Jt / Rp {{ $ttJt }} Jt
                            </span>
                        </div>

                    </div>

                    {{-- ── SECTION 3: PERLU TINDAKAN (ACTION REQUIRED) ── --}}
                    <div class="space-y-2 pt-1">
                        <h2 class="text-sm sm:text-base font-bold text-text-main tracking-tight">
                            Perlu Tindakan
                        </h2>

                        @if(count($regActions) > 0)
                            <div class="space-y-2.5">
                                @foreach($regActions as $item)
                                    @php
                                        $isRed = $item['color'] === 'red';
                                        $cardBg = $isRed ? 'bg-[#FDF3F2] border-[#F9D5D3] hover:border-status-danger-border' : ($item['color'] === 'amber' ? 'bg-[#FFF9EC] border-[#FDE6B4] hover:border-status-warning-border' : 'bg-[#EFF6FF] border-[#BFDBFE] hover:border-border-strong');
                                        $iconBg = $isRed ? 'bg-status-danger' : ($item['color'] === 'amber' ? 'bg-[#B45309]' : 'bg-[#2563EB]');
                                    @endphp
                                    <a href="{{ $item['url'] }}" 
                                       class="{{ $cardBg }} border rounded-2xl p-3.5 flex items-center justify-between gap-3 shadow-xs active:scale-[0.99] transition-all group">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-xl {{ $iconBg }} text-white flex items-center justify-center font-semibold text-sm shrink-0 shadow-2xs">
                                                !
                                            </div>
                                            <div class="min-w-0">
                                                <h3 class="text-xs sm:text-sm font-bold text-text-main leading-snug truncate">
                                                    {{ $item['title'] }}
                                                </h3>
                                                <p class="text-[11px] text-text-body truncate mt-0.5 font-medium">
                                                    {{ $item['subtitle'] }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            @if($item['btn_text'] === 'Bayar DP')
                                                <span class="text-xs font-bold text-white bg-status-danger px-3 py-1.5 rounded-xl shadow-xs">
                                                    Bayar DP
                                                </span>
                                            @else
                                                <span class="text-xs font-bold text-status-success bg-white/80 px-2.5 py-1 rounded-lg border border-border">
                                                    {{ $item['btn_text'] ?? 'Lihat' }}
                                                </span>
                                            @endif
                                            <svg class="w-4 h-4 text-text-muted group-hover:text-text-body group-hover:translate-x-0.5 transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                            </svg>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-[#F0FDF4] border border-[#BBF7D0] rounded-2xl p-3.5 flex items-center justify-between gap-3 shadow-xs">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-[#16A34A] text-white flex items-center justify-center font-bold text-base shrink-0 shadow-2xs">
                                        ✓
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-xs sm:text-sm font-bold text-text-main leading-snug">
                                            Semua Berkas & Pembayaran Beres
                                        </h3>
                                        <p class="text-[11px] text-text-body truncate mt-0.5 font-medium">
                                            Persiapan ibadah Anda sudah siap dan terverifikasi
                                        </p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- ── SECTION 4: ROMBONGAN ANDA ── --}}
                    <div class="space-y-2 pt-1">
                        <h2 class="text-sm sm:text-base font-bold text-text-main tracking-tight">
                            Rombongan Anda
                        </h2>

                        <div class="bg-white rounded-2xl border border-sand p-4 shadow-xs">
                            <div class="divide-y divide-border">
                                <div class="py-2.5 first:pt-0 flex items-center justify-between text-xs sm:text-sm">
                                    <span class="text-text-muted font-medium">Rombongan</span>
                                    <span class="font-semibold text-text-main text-right">
                                        {{ $activeReg->group_name ?? ($activeReg->packageVariant ? 'Kloter ' . $activeReg->packageVariant->name : 'Grup B') }}
                                    </span>
                                </div>
                                <div class="py-2.5 flex items-center justify-between text-xs sm:text-sm">
                                    <span class="text-text-muted font-medium">Muthawwif</span>
                                    <span class="font-semibold text-text-main text-right">
                                        {{ $activeReg->muthawwif_name ?? 'Ust. Fadhil' }}
                                    </span>
                                </div>
                                <div class="py-2.5 flex items-center justify-between text-xs sm:text-sm">
                                    <span class="text-text-muted font-medium">Tour Leader</span>
                                    <span class="font-semibold text-text-main text-right">
                                        {{ $activeReg->tour_leader_name ?? 'Bpk. Surya' }}
                                    </span>
                                </div>
                                <div class="py-2.5 last:pb-0 flex items-center justify-between text-xs sm:text-sm">
                                    <span class="text-text-muted font-medium">Tipe Kamar</span>
                                    <span class="font-semibold text-text-main text-right">
                                        {{ ucfirst($activeReg->room_type ?? 'Triple') }} - {{ $activeReg->room_number ?? 'Kamar 511' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── SECTION 5: METRIK RINGKASAN TAHAP & KEUANGAN ── --}}
                    <div class="bg-white rounded-2xl border border-sand p-4 shadow-xs space-y-3">
                        <div class="flex items-center justify-between border-b border-border pb-2.5">
                            <span class="text-xs font-bold text-text-main">{{ $activeReg->package->name ?? 'Paket Umrah' }}</span>
                            <div class="flex items-center gap-1.5 text-xs font-bold">
                                <span class="text-jade">Tahap {{ $step }} dari {{ $totalSteps }}</span>
                                <span class="text-text-muted">&bull;</span>
                                <span class="text-gold">{{ $progress }}%</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-white border border-sand">
                                <span class="text-[10px] text-text-muted font-medium uppercase tracking-wider block">Tahap Ibadah</span>
                                <span class="font-bold text-text-main block mt-0.5">Tahap {{ $step }} dari {{ $totalSteps }}</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-white border border-sand">
                                <span class="text-[10px] text-text-muted font-medium uppercase tracking-wider block">Keberangkatan</span>
                                <span class="font-bold text-text-main block mt-0.5">{{ $activeReg->package?->departure_date ? \Carbon\Carbon::parse($activeReg->package->departure_date)->translatedFormat('d M Y') : 'Reguler' }}</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-white border border-sand">
                                <span class="text-[10px] text-text-muted font-medium uppercase tracking-wider block">Sudah Dibayar</span>
                                <span class="font-bold text-status-success block mt-0.5">Rp {{ number_format($tPaid, 0, ',', '.') }}</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-white border border-sand">
                                <span class="text-[10px] text-text-muted font-medium uppercase tracking-wider block">Sisa Pelunasan</span>
                                <span class="font-bold {{ ($inv->remaining_balance ?? 0) <= 0 ? 'text-status-success' : 'text-status-warning' }} block mt-0.5">
                                    @if(($inv->remaining_balance ?? 0) <= 0)
                                        LUNAS ✓
                                    @else
                                        Rp {{ number_format($inv->remaining_balance ?? ($tPrice - $tPaid), 0, ',', '.') }}
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="pt-1 flex items-center gap-2">
                            @if($activeReg->status === 'menunggu_pembayaran_dp' || $activeReg->status === 'dokumen_disetujui')
                                <a href="{{ route('jamaah.payment.dp') }}" 
                                   class="flex-1 py-2 px-3 rounded-xl bg-gold text-ink font-bold text-xs text-center shadow-xs hover:brightness-110 transition-all">
                                    Bayar DP
                                </a>
                            @endif
                            <a href="{{ route('jamaah.my-registration', ['id' => $activeReg->id]) }}" 
                               class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white text-jade hover:bg-border font-bold text-xs transition-all">
                                <span>Detail Pendaftaran</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </div>
                    </div>

                    {{-- ── SECTION 6: ANGGOTA JAMAAH TERDAFTAR ── --}}
                    @if($activeReg->members->isNotEmpty())
                        <div class="bg-white rounded-2xl border border-sand p-4 shadow-xs space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-text-main">Anggota Jamaah Terdaftar</span>
                                <span class="text-[10px] font-bold text-jade bg-white px-2.5 py-0.5 rounded-full border border-sage-dark">
                                    {{ $activeReg->members->count() }} Orang
                                </span>
                            </div>
                            <div class="divide-y divide-border">
                                @foreach($activeReg->members as $idx => $member)
                                    <div class="py-2 first:pt-0 last:pb-0 flex items-center justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="w-6 h-6 rounded-full bg-white text-jade flex items-center justify-center font-bold text-[10.5px] shrink-0">
                                                {{ $idx + 1 }}
                                            </span>
                                            <div class="min-w-0">
                                                <span class="font-bold text-text-main block truncate">{{ $member->name }}</span>
                                                <span class="text-[10px] text-text-muted block">{{ $member->relationship_label ?? 'Jamaah' }}</span>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md {{ $member->isVerified() ? 'bg-status-success-bg text-status-success' : ($member->isRejected() ? 'bg-status-danger-bg text-status-danger' : 'bg-status-warning-bg text-status-warning') }}">
                                            {{ $member->isVerified() ? 'Terverifikasi' : ($member->isRejected() ? 'Perlu Perbaikan' : 'Menunggu') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach

            @endif

            {{-- ── SECTION 7: MENU LAYANAN SHORTCUTS (SELALU TAMPIL SEMUA KONDISI) ── --}}
            <div class="space-y-2 pt-1">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-text-body">Menu Layanan</h2>
                    <span class="text-[10px] text-text-muted">Akses Cepat</span>
                </div>

                <div class="grid grid-cols-4 gap-2">
                    <a href="{{ route('jamaah.my-registration') }}" 
                       class="flex flex-col items-center justify-center p-2 rounded-2xl bg-white border border-sand hover:border-jade text-center shadow-xs active:scale-95 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-white text-jade flex items-center justify-center mb-1">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-text-main leading-tight">Dokumen</span>
                    </a>

                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="flex flex-col items-center justify-center p-2 rounded-2xl bg-white border border-sand hover:border-jade text-center shadow-xs active:scale-95 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-white text-jade flex items-center justify-center mb-1">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-text-main leading-tight">Paket &amp; Manasik</span>
                    </a>

                    @php
                        $firstActive = $regsToRender->first();
                        $quickPayUrl = $firstActive && ($firstActive->status === 'menunggu_pembayaran_dp' || $firstActive->status === 'dokumen_disetujui') 
                            ? route('jamaah.payment.dp') 
                            : ($firstActive && in_array($firstActive->status, ['jamaah', 'cicilan_pelunasan']) ? route('jamaah.payment.pelunasan') : route('jamaah.my-registration'));
                    @endphp
                    <a href="{{ $quickPayUrl }}" 
                       class="flex flex-col items-center justify-center p-2 rounded-2xl bg-white border border-sand hover:border-jade text-center shadow-xs active:scale-95 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-white text-jade flex items-center justify-center mb-1">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0a60.07 60.07 0 0015.797 2.101c.727.198 1.453-.342 1.453-1.096V6a.75.75 0 00-.75-.75h-.75m-15.75 0H21"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-text-main leading-tight">Pembayaran</span>
                    </a>

                    <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum%20Zein%20Tour,%20saya%20jamaah%20ingin%20konsultasi" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="flex flex-col items-center justify-center p-2 rounded-2xl bg-white border border-sand hover:border-jade text-center shadow-xs active:scale-95 transition-all">
                        <div class="w-10 h-10 rounded-xl bg-white text-jade flex items-center justify-center mb-1">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-.84-.84 5.97 5.97 0 001.057-3.035C4.606 15.688 4 13.928 4 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                        </div>
                        <span class="text-[10px] font-bold text-text-main leading-tight">Bantuan CS</span>
                    </a>
                </div>
            </div>

            {{-- ── SECTION 8: PANDUAN IBADAH (SELALU TAMPIL SEMUA KONDISI) ── --}}
            <div class="space-y-2 pt-1">
                <h2 class="text-xs font-bold uppercase tracking-wider text-text-body">
                    Panduan Ibadah
                </h2>

                <div class="bg-white rounded-2xl border border-sand p-3.5 shadow-xs flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-white text-jade flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs font-bold text-text-main truncate">Jadwal & Buku Panduan Manasik</h3>
                            <p class="text-[11px] text-text-body truncate">Materi persiapan doa & tata cara umrah</p>
                        </div>
                    </div>
                    <a href="{{ route('jamaah.registration.create') }}" class="px-3 py-1.5 rounded-xl bg-white text-jade font-bold text-xs hover:bg-border transition-all shrink-0">
                        Lihat
                    </a>
                </div>
            </div>

        </div>

    </div>



    {{-- ═══════════════════════════════════════════════════════════════
         2. KHUSUS TAMPILAN DESKTOP & TABLET LEBAR (>= 1024px)
         Mempertahankan Desain Desktop yang Sudah Ada Tanpa Perubahan
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="jamaah-dashboard-surface max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10 space-y-8">

        {{-- 1. Kartu Sambutan & Profil Jamaah --}}
        <div class="jamaah-dashboard-hero bg-white rounded-2xl border border-border p-6 sm:p-8 shadow-xs relative overflow-hidden">
            <div class="jamaah-hero-layout">
                <div class="jamaah-hero-content">
                
                {{-- Avatar & Informasi Profil --}}
                <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                    {{-- Inisial Nama / Foto Profil --}}
                    <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-full bg-primary text-white flex items-center justify-center text-xl sm:text-2xl font-bold shadow-md shadow-md shrink-0 ring-4 ring-sage border border-border-strong overflow-hidden">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ $user->initials }}
                        @endif
                    </div>

                    <div class="min-w-0 space-y-1">
                        {{-- LEVEL 1: Greeting --}}
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-ink tracking-tight">
                            <span class="block md:inline">Assalamu'alaikum,</span>
                            <span class="block md:inline md:ml-1">{{ explode(' ', $user->name)[0] }}</span>
                        </h1>

                    </div>
                </div>

                <div class="jamaah-hero-metrics" aria-label="Informasi akun jamaah">
                    <div><span>Status Akun</span><strong>Terverifikasi</strong></div>
                    <div><span>Email</span><strong>{{ $user->email }}</strong></div>
                    <div><span>No. WhatsApp</span><strong>{{ $user->phone_formatted }}</strong></div>
                </div>
                <div class="jamaah-hero-note"><span aria-hidden="true">“</span><p>Informasi kontak dan status akun Anda tersimpan di ringkasan ini.</p></div>

                {{-- Tautan Cepat / Action Buttons --}}
                <div class="jamaah-hero-actions hidden md:flex items-center gap-3 self-stretch sm:self-start lg:self-center shrink-0 flex-wrap sm:flex-nowrap">
                    <a href="{{ route('jamaah.profile') }}" 
                       class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-primary bg-white hover:border-primary transition-colors border border-border-strong shadow-2xs">
                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span>Lihat Profil</span>
                    </a>
                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-2xs">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        <span>Pilihan Paket</span>
                    </a>
                </div>

                {{-- Tautan Cepat versi Mobile (desktop buttons disembunyikan, jadi ini yang tampil) --}}
                <div class="flex md:hidden items-center gap-2.5 w-full pt-1">
                    <a href="{{ route('jamaah.profile') }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-primary bg-white hover:border-primary transition-colors border border-border-strong shadow-2xs">
                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span>Lihat Profil</span>
                    </a>
                    <a href="{{ route('jamaah.registration.create') }}"
                       class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-2xs">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        <span>Pilihan Paket</span>
                    </a>
                </div>
                </div>

                <div class="jamaah-hero-art" aria-hidden="true">
                    <div class="jamaah-hero-art-card">
                        <svg viewBox="0 0 220 190" fill="none">
                            <circle cx="110" cy="94" r="82" fill="rgb(255 255 255 / .06)"/>
                            <path d="M48 82h124v82H48z" fill="#F4FAF6"/>
                            <path d="M40 78h140v18H40z" fill="#C7EFDA"/>
                            <path d="M55 98h110v66H55z" fill="#E7F4EC"/>
                            <path d="M100 112h20v52h-20z" fill="#176447"/>
                            <path d="M52 116h35v30H52zm81 0h35v30h-35z" fill="#B9E5CF"/>
                            <path d="M110 29c-11 12-17 24-17 36h34c0-12-6-24-17-36Z" fill="#C7EFDA"/>
                            <path d="M81 64h58v13H81z" fill="#D9F2E6"/>
                            <path d="M30 170h160" stroke="#B7D7C6" stroke-width="6" stroke-linecap="round"/>
                            <path d="m46 45 3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7Zm131 10 2 5 5 2-5 2-2 5-2-5-5-2 5-2 2-5Z" fill="#D9F2E6"/>
                        </svg>
                    </div>
                    <span class="jamaah-hero-art-caption">Perjalanan ibadah Anda</span>
                </div>
            </div>
        </div>

        {{-- Pesan Notifikasi --}}
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-status-success-bg border border-status-success-border text-xs sm:text-sm text-status-success flex items-start gap-3 shadow-2xs">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium leading-relaxed">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-4 rounded-2xl bg-status-warning-bg border border-status-warning-border text-xs sm:text-sm text-status-warning flex items-start gap-3 shadow-2xs">
                <svg class="w-5 h-5 shrink-0 mt-0.5 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                <span class="font-medium leading-relaxed">{{ session('warning') }}</span>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════════
             KONDISI A (DESKTOP): ADA BOOKING AKTIF (STATUS BUKAN 'SELESAI')
             ═══════════════════════════════════════════════════════════════ --}}
        @if(($dashboardState ?? 'A') === 'A' && count($activeRegistrations ?? ($registration ? [$registration] : [])) > 0)
            @php $desktopRegsToRender = $activeRegistrations ?? ($registration ? collect([$registration]) : collect()); @endphp
            @if($desktopRegsToRender->count() > 1)
                <div class="p-4 bg-status-warning-bg rounded-2xl border border-status-warning-border text-sm text-status-warning font-semibold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-status-warning animate-pulse"></span>
                        <span>Anda memiliki {{ $desktopRegsToRender->count() }} Pendaftaran Aktif</span>
                    </div>
                    <span class="text-xs text-status-warning font-normal">Diurutkan berdasarkan yang memerlukan perhatian terlebih dahulu</span>
                </div>
            @endif

            @foreach($desktopRegsToRender as $desktopRegIndex => $registration)
            @php
                $step = $registration->step_number;
                $totalSteps = \App\Models\Registration::TOTAL_STEPS;
                $progress = $registration->progress_percentage;
                $isCancelled = $registration->status === 'dibatalkan';
                $statusKey = $registration->status;

                $statusConfig = [
                    \App\Models\Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN => [
                        'theme' => 'amber',
                        'badge_bg' => 'bg-status-warning/20 text-gold-light border-status-warning-border/30',
                        'badge_bg_desktop' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                        'dot_color' => 'bg-status-warning',
                        'pulse' => true,
                        'icon' => 'doc_search',
                        'state_note' => 'Verifikasi Dokumen Berkas',
                    ],
                    \App\Models\Registration::STATUS_MENUNGGU_PEMBAYARAN_DP => [
                        'theme' => 'gold',
                        'badge_bg' => 'bg-gold/25 text-gold-light border-gold/40',
                        'badge_bg_desktop' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                        'dot_color' => 'bg-gold-light',
                        'pulse' => true,
                        'icon' => 'banknotes',
                        'state_note' => 'Menunggu Pembayaran DP',
                    ],
                    'dokumen_disetujui' => [
                        'theme' => 'gold',
                        'badge_bg' => 'bg-gold/25 text-gold-light border-gold/40',
                        'badge_bg_desktop' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                        'dot_color' => 'bg-gold-light',
                        'pulse' => true,
                        'icon' => 'banknotes',
                        'state_note' => 'Menunggu Pembayaran DP',
                    ],
                    \App\Models\Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP => [
                        'theme' => 'sky',
                        'badge_bg' => 'bg-accent/15 text-accent border-accent/30',
                        'badge_bg_desktop' => 'bg-white text-primary border-border',
                        'dot_color' => 'bg-accent',
                        'pulse' => true,
                        'icon' => 'refresh',
                        'state_note' => 'Verifikasi Setoran DP',
                    ],
                    \App\Models\Registration::STATUS_JAMAAH => [
                        'theme' => 'teal',
                        'badge_bg' => 'bg-gold/20 text-gold-light border-gold/30',
                        'badge_bg_desktop' => 'bg-white text-primary border-border',
                        'dot_color' => 'bg-gold-light',
                        'pulse' => false,
                        'icon' => 'badge_check',
                        'state_note' => 'Calon Jamaah Resmi',
                    ],
                    \App\Models\Registration::STATUS_CICILAN_PELUNASAN => [
                        'theme' => 'indigo',
                        'badge_bg' => 'bg-white/10 text-white/70 border-white/15',
                        'badge_bg_desktop' => 'bg-white text-text-body border-border',
                        'dot_color' => 'bg-accent',
                        'pulse' => true,
                        'icon' => 'trending_up',
                        'state_note' => 'Proses Pelunasan Bertahap',
                    ],
                    \App\Models\Registration::STATUS_LUNAS => [
                        'theme' => 'emerald',
                        'badge_bg' => 'bg-accent/25 text-accent border-status-success-border/40',
                        'badge_bg_desktop' => 'bg-status-success-bg text-status-success border-status-success-border',
                        'dot_color' => 'bg-accent',
                        'pulse' => false,
                        'icon' => 'shield_check',
                        'state_note' => 'Seluruh Biaya Lunas',
                    ],
                    \App\Models\Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN => [
                        'theme' => 'amber',
                        'badge_bg' => 'bg-status-warning/20 text-gold-light border-status-warning-border/30',
                        'badge_bg_desktop' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                        'dot_color' => 'bg-status-warning',
                        'pulse' => true,
                        'icon' => 'document_text',
                        'state_note' => 'Lengkapi Dokumen Keberangkatan',
                    ],
                    \App\Models\Registration::STATUS_BERANGKAT => [
                        'theme' => 'gold_emerald',
                        'badge_bg' => 'bg-gold/20 text-gold-light border-gold/50 shadow-sm shadow-[#C2A264]/20',
                        'badge_bg_desktop' => 'bg-status-success-bg text-primary border-status-success-border',
                        'dot_color' => 'bg-gold-light',
                        'pulse' => true,
                        'icon' => 'airplane',
                        'state_note' => 'Siap Berangkat ke Tanah Suci',
                    ],
                    \App\Models\Registration::STATUS_SELESAI => [
                        'theme' => 'purple_gold',
                        'badge_bg' => 'bg-status-success-bg text-status-success border-status-success-border shadow-sm shadow-accent/10',
                        'badge_bg_desktop' => 'bg-white text-ink border-border',
                        'dot_color' => 'bg-accent',
                        'pulse' => false,
                        'icon' => 'sparkles',
                        'state_note' => 'Perjalanan Tuntas & Mabrur',
                    ],
                    \App\Models\Registration::STATUS_DIBATALKAN => [
                        'theme' => 'rose',
                        'badge_bg' => 'bg-status-danger/20 text-status-danger-border border-status-danger/30',
                        'badge_bg_desktop' => 'bg-status-danger-bg text-status-danger border-status-danger-border',
                        'dot_color' => 'bg-status-danger',
                        'pulse' => false,
                        'icon' => 'x_circle',
                        'state_note' => 'Pendaftaran Dibatalkan',
                    ],
                ];

                $statusMeta = $statusConfig[$statusKey] ?? [
                    'theme' => 'emerald',
                    'badge_bg' => 'bg-white/10 text-accent border-white/15',
                    'badge_bg_desktop' => 'bg-white text-primary border-border-strong',
                    'dot_color' => 'bg-accent',
                    'pulse' => false,
                    'icon' => 'badge_check',
                    'state_note' => 'Dalam Proses',
                ];
            @endphp
            {{-- Kartu Pendaftaran Aktif --}}
            <div class="bg-white rounded-2xl border border-border shadow-xs overflow-hidden">
                
                {{-- Header Kartu & Informasi Paket --}}
                <div class="p-6 sm:p-8 border-b border-border bg-white">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                        
                        {{-- Detail Paket --}}
                        <div class="min-w-0 space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-gold"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-text-muted">
                                    Informasi Paket Pilihan
                                </span>
                            </div>

                            {{-- Nama Paket --}}
                            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-ink tracking-tight leading-tight">
                                {{ $registration->package->name ?? 'Paket Pilihan Umrah' }}
                                @if($registration->packageVariant)
                                    <span class="text-text-body font-normal text-lg sm:text-xl block sm:inline">— {{ $registration->packageVariant->name }}</span>
                                @endif
                            </h2>

                            {{-- Metadata Periode, Durasi, Jumlah Jamaah --}}
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm text-text-body pt-1">
                                @if($registration->packageVariant)
                                    <span class="inline-flex items-center gap-1.5 bg-primary text-white px-3 py-1 rounded-xl font-bold">
                                        <span>Varian {{ $registration->packageVariant->name }}</span>
                                    </span>
                                @endif

                                @if($registration->room_type)
                                    <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1 rounded-xl font-semibold text-ink border border-border-strong">
                                        <span>Kamar: {{ ucfirst($registration->room_type) }}</span>
                                    </span>
                                @endif

                                @if($registration->package->departure_date)
                                    <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1 rounded-xl font-semibold text-ink border border-border-strong">
                                        <svg class="w-4 h-4 text-status-success shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                        <span>{{ $registration->package->departure_date->translatedFormat('d F Y') }}</span>
                                    </span>
                                @endif

                                @if($registration->package->duration)
                                    <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1 rounded-xl font-semibold text-ink border border-border-strong">
                                        <svg class="w-4 h-4 text-status-success shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span>{{ $registration->package->duration }} Hari</span>
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1 rounded-xl font-semibold text-ink border border-border-strong">
                                    <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                                    <span>Terdaftar untuk {{ $registration->members->count() }} Jamaah</span>
                                </span>
                            </div>
                        </div>

                        {{-- Status Badge & Reference Number Chip --}}
                        <div class="shrink-0 flex flex-col items-end gap-2.5 self-start">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white text-primary border border-border-strong shadow-2xs font-mono text-xs font-bold">
                                <svg class="w-3.5 h-3.5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                                </svg>
                                <span>{{ $registration->registration_number }}</span>
                            </div>
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs sm:text-sm font-bold {{ $statusMeta['badge_bg_desktop'] }} border shadow-2xs">
                                <span class="w-2.5 h-2.5 rounded-full {{ $statusMeta['dot_color'] }} {{ $statusMeta['pulse'] ? 'animate-pulse' : '' }} shrink-0"></span>
                                @include('jamaah.partials.status-icon', ['icon' => $statusMeta['icon']])
                                <span>{{ $registration->status_label }}</span>
                            </span>
                        </div>

                    </div>
                </div>

                {{-- Konten Rincian & Indikator Tahapan --}}
                <div class="p-6 sm:p-8 space-y-6 sm:space-y-7">
                    
                    {{-- Progres Tahapan --}}
                    @if(!$isCancelled)
                        <div class="space-y-3 bg-white p-5 rounded-2xl border border-border-strong">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-bold text-ink">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                                    </svg>
                                    <span>Tahap Persiapan Ibadah</span>
                                </span>
                                <span class="text-primary font-semibold">Tahap {{ $step }} dari {{ \App\Models\Registration::TOTAL_STEPS }} ({{ $registration->progress_percentage }}%)</span>
                            </div>

                            {{-- Desktop 9-Segment Milestone Stepper --}}
                            <div class="grid grid-cols-9 gap-1.5 py-1">
                                @for($i = 1; $i <= $totalSteps; $i++)
                                    @php
                                        $isPassed = $i < $step;
                                        $isCurrent = $i === $step;
                                    @endphp
                                    <div class="group relative flex flex-col items-center">
                                        <div class="w-full h-2.5 rounded-full transition-all duration-300 {{ 
                                            $isCurrent 
                                                ? 'bg-status-success shadow-sm ring-2 ring-gold/40 animate-pulse' 
                                                : ($isPassed ? 'bg-status-success' : 'bg-border-strong/60') 
                                        }}"></div>
                                    </div>
                                @endfor
                            </div>

                            <div class="w-full bg-white rounded-full h-2 overflow-hidden border border-border-strong">
                                <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ $registration->progress_percentage }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs sm:text-sm text-status-danger space-y-1">
                            <span class="font-bold text-status-danger flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Pendaftaran Telah Dibatalkan</span>
                            </span>
                            <p class="text-status-danger text-xs">Pendaftaran ini telah resmi dibatalkan dan tidak memiliki kewajiban pembayaran aktif.</p>
                        </div>
                    @endif

                    {{-- Ringkasan Biaya (3 Kolom Proporsional) --}}
                    @if($registration->invoice)
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="min-w-0 bg-white p-5 rounded-2xl border border-border-strong flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-text-muted">
                                        Total Biaya
                                    </span>
                                    <svg class="w-4 h-4 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-lg sm:text-xl font-extrabold text-ink block truncate">
                                    Rp {{ number_format($registration->invoice->total_price, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-text-body block mt-1">Estimasi seluruh jamaah</span>
                            </div>

                            <div class="min-w-0 bg-status-success-bg/70 p-5 rounded-2xl border border-status-success-border flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-status-success">
                                        Sudah Dibayar
                                    </span>
                                    <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-lg sm:text-xl font-extrabold text-status-success block truncate">
                                    Rp {{ number_format($registration->invoice->total_paid, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-status-success/80 block mt-1">Telah diverifikasi keuangan</span>
                            </div>

                            <div class="min-w-0 bg-white p-5 rounded-2xl border border-border-strong flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-text-muted">
                                        Sisa Pembayaran
                                    </span>
                                    <svg class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0a60.07 60.07 0 0015.797 2.101c.727.198 1.453-.342 1.453-1.096V6a.75.75 0 00-.75-.75h-.75m-15.75 0H21"/></svg>
                                </div>
                                <span class="text-lg sm:text-xl font-extrabold {{ $registration->invoice->remaining_balance > 0 ? 'text-primary' : 'text-status-success' }} block truncate">
                                    {{ $registration->invoice->remaining_balance > 0 ? 'Rp ' . number_format($registration->invoice->remaining_balance, 0, ',', '.') : 'Lunas ✓' }}
                                </span>
                                <span class="text-[10px] text-text-body block mt-1">
                                    {{ $registration->invoice->remaining_balance > 0 ? 'Sesuai termin pelunasan' : 'Biaya tuntas seluruhnya' }}
                                </span>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Aksi Utama --}}
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                        <a href="{{ route('jamaah.my-registration') }}" 
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md shadow-md">
                            <span>Lihat Rincian Pendaftaran</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>

                        @if($registration->status === 'menunggu_pembayaran_dp' || $registration->status === 'dokumen_disetujui')
                            <a href="{{ route('jamaah.payment.dp') }}" 
                                class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-ink bg-gold hover:brightness-105 transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0 0a60.07 60.07 0 0015.797 2.101c.727.198 1.453-.342 1.453-1.096V6a.75.75 0 00-.75-.75h-.75m-15.75 0H21"/></svg>
                                <span>Bayar DP Sekarang</span>
                            </a>
                        @elseif($registration->status === 'menunggu_verifikasi_pembayaran_dp')
                            <span class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-xs font-bold text-primary bg-white border border-border">
                                <svg class="w-4 h-4 text-primary animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span>Verifikasi Pembayaran DP</span>
                            </span>
                        @elseif(in_array($registration->status, ['jamaah', 'cicilan_pelunasan']))
                            <a href="{{ route('jamaah.payment.pelunasan') }}" 
                                class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-status-success hover:bg-status-success transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Setor Pelunasan</span>
                            </a>
                        @endif
                    </div>

                </div>

            </div>
            @endforeach

        {{-- ═══════════════════════════════════════════════════════════════
             KONDISI B (DESKTOP): SEMUA BOOKING SUDAH 'SELESAI' (PUNYA RIWAYAT)
             ═══════════════════════════════════════════════════════════════ --}}
        @elseif(($dashboardState ?? '') === 'B')
            <div class="bg-dark text-white rounded-2xl p-8 sm:p-10 shadow-xl border border-gold/40 relative overflow-hidden space-y-6">
                {{-- Background decorative elements --}}
                <div class="absolute -right-12 -top-12 w-64 h-64 bg-gold/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -left-12 -bottom-12 w-64 h-64 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 space-y-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-6 border-b border-white/10">
                        <div class="flex items-center gap-5">
                            <div class="w-16 h-16 rounded-2xl bg-white/10 text-3xl flex items-center justify-center border border-gold/40 shadow-inner shrink-0">
                                🕋
                            </div>
                            <div>
                                <span class="text-xs uppercase font-bold tracking-widest text-gold-light block mb-1">
                                    Alhamdulillah &bull; Perjalanan Ibadah Tuntas
                                </span>
                                <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight">
                                    Terima kasih telah menyelesaikan ibadah Umrah bersama PT Zein Internasional 🕋
                                </h2>
                                <p class="text-xs sm:text-sm text-white/80 mt-1.5 leading-relaxed max-w-2xl">
                                    Semoga seluruh amal ibadah Bapak/Ibu <span class="font-bold text-white">{{ $user->name }}</span> menjadi haji/umrah yang mabrur, senantiasa dilimpahi keberkahan dan keridhaan Allah SWT.
                                </p>
                            </div>
                        </div>

                        <div class="shrink-0 flex items-center gap-3">
                            <a href="{{ route('jamaah.registration.create') }}" 
                               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-ink bg-gold hover:brightness-110 active:scale-[0.98] transition-all shadow-md shadow-[#C2A264]/30">
                                <span>Pilih Paket Umrah/Haji Berikutnya</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                            <a href="{{ route('jamaah.history') }}" 
                               class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl text-xs sm:text-sm font-semibold text-white bg-white/10 hover:bg-white/20 active:scale-[0.98] transition-all border border-white/20">
                                <svg class="w-4 h-4 text-gold-light" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span>Lihat Riwayat Perjalanan Saya</span>
                            </a>
                        </div>
                    </div>

                    {{-- Ringkasan Perjalanan Terakhir --}}
                    @if($latestCompleted)
                        <div class="bg-white/[0.07] rounded-2xl p-6 border border-white/10 backdrop-blur-xs space-y-4">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs uppercase font-bold tracking-wider text-accent">Ringkasan Perjalanan Terakhir</span>
                                    <span class="font-mono text-xs font-bold text-white bg-black/40 px-2.5 py-0.5 rounded-lg border border-gold/30">
                                        {{ $latestCompleted->registration_number }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-accent/15 text-gold-light border border-accent/40">
                                        Selesai
                                    </span>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-gold/20 text-gold-light border border-gold/40">
                                        Perjalanan Tuntas &bull; 100%
                                    </span>
                                    <a href="{{ route('jamaah.my-registration', ['id' => $latestCompleted->id]) }}" 
                                       class="px-3 py-1 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-white/20 border border-white/20 transition-all">
                                        Detail Pendaftaran
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-1">
                                <div class="bg-white/5 rounded-xl p-3.5 border border-white/10">
                                    <span class="text-[11px] text-text-muted uppercase font-semibold block">Paket Ibadah</span>
                                    <span class="font-bold text-sm text-white block mt-1 truncate">{{ $latestCompleted->package->name ?? 'Paket Ibadah' }}</span>
                                    <span class="text-[11px] text-gold-light block mt-0.5">{{ $latestCompleted->packageVariant?->name ?? 'Varian Standar' }}</span>
                                </div>

                                <div class="bg-white/5 rounded-xl p-3.5 border border-white/10">
                                    <span class="text-[11px] text-text-muted uppercase font-semibold block">Keberangkatan</span>
                                    <span class="font-bold text-sm text-white block mt-1">
                                        {{ $latestCompleted->package?->departure_date ? \Carbon\Carbon::parse($latestCompleted->package->departure_date)->translatedFormat('d M Y') : 'Tuntas' }}
                                    </span>
                                    <span class="text-[11px] text-text-muted block mt-0.5">{{ $latestCompleted->package?->duration ?? 9 }} Hari Perjalanan</span>
                                </div>

                                <div class="bg-white/5 rounded-xl p-3.5 border border-white/10">
                                    <span class="text-[11px] text-text-muted uppercase font-semibold block">Jumlah Jamaah</span>
                                    <span class="font-bold text-sm text-white block mt-1">{{ $latestCompleted->members->count() }} Orang</span>
                                    <span class="text-[11px] text-text-muted block mt-0.5">Kamar {{ ucfirst($latestCompleted->room_type ?? 'Quad') }}</span>
                                </div>

                                <div class="bg-white/5 rounded-xl p-3.5 border border-white/10">
                                    <span class="text-[11px] text-text-muted uppercase font-semibold block">Status & Pelunasan</span>
                                    <span class="font-bold text-sm text-accent block mt-1">
                                        LUNAS ✓
                                    </span>
                                    <span class="text-[11px] text-gold-light font-medium block mt-0.5">Tahap 9 dari 9 &bull; 100%</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        {{-- ═══════════════════════════════════════════════════════════════
             KONDISI C (DESKTOP): BELUM PERNAH BOOKING SAMA SEKALI (AKUN BARU)
             ═══════════════════════════════════════════════════════════════ --}}
        @else
            <div class="bg-white rounded-2xl border border-border p-6 sm:p-8 md:p-10 text-center shadow-xs">
                <div class="w-14 h-14 md:w-20 md:h-20 rounded-xl md:rounded-2xl bg-white text-primary flex items-center justify-center mx-auto mb-4 md:mb-5 shadow-xs border border-border-strong">
                    <svg class="w-7 h-7 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <h2 class="text-lg md:text-2xl font-bold text-ink mb-2">
                    Belum Ada Pendaftaran
                </h2>
                <p class="text-sm text-text-body max-w-md mx-auto mb-6 md:mb-8 leading-relaxed">
                    Anda belum memiliki paket perjalanan ibadah. Yuk, lihat pilihan paket umrah dan haji khusus yang tersedia bersama PT. Zein Internasional.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md shadow-md">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                        <span class="md:hidden">Lihat Pilihan Paket</span>
                        <span class="hidden md:inline">Pilih Paket Umrah/Haji Pertama Anda</span>
                    </a>
                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="inline-flex w-full sm:w-auto items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold text-ink bg-white hover:bg-border transition-colors border border-border-strong">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Daftar Sekarang</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- 3. Panduan Persiapan & Jaminan Layanan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
            
            <div class="bg-white rounded-2xl border border-border p-6 sm:p-7 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-white text-primary flex items-center justify-center mb-4 border border-border-strong">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-2">Persyaratan Dokumen</h3>
                    <p class="text-xs sm:text-sm text-text-body leading-relaxed">
                        Siapkan Paspor asli (masa berlaku minimal 8 bulan), KTP, Kartu Keluarga, dan Buku Nikah atau Akta Lahir bagi anggota keluarga.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-border p-6 sm:p-7 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-white text-primary flex items-center justify-center mb-4 border border-border-strong">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-2">Bimbingan & Manasik</h3>
                    <p class="text-xs sm:text-sm text-text-body leading-relaxed">
                        Setiap calon jamaah mendapatkan pembekalan intensif tata cara ibadah sesuai Sunnah sebelum hari keberangkatan.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-border p-6 sm:p-7 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-2xl bg-white text-primary flex items-center justify-center mb-4 border border-border-strong">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-ink mb-2">Izin PPIU Resmi</h3>
                    <p class="text-xs sm:text-sm text-text-body leading-relaxed">
                        Izin PPIU No. U.255/2020 oleh Kemenag RI dengan jaminan 5 Pasti Umrah: Pasti Travel, Jadwal, Terbang, Hotel, dan Visa.
                    </p>
                </div>
            </div>

        </div>

    </div>

    @push('styles')
    <style>
        body:has(.jamaah-dashboard-surface),
        main:has(.jamaah-dashboard-surface) { background: #fff !important; }
        .jamaah-dashboard-surface .jamaah-dashboard-hero {
            position: relative;
            isolation: isolate;
            border-color: rgb(255 255 255 / .14) !important;
            border-radius: 26px !important;
            color: #f5faf5;
            background: #104a36 !important;
            box-shadow: 0 14px 30px rgb(9 42 31 / .14) !important;
        }
        .jamaah-hero-layout { display: grid; grid-template-columns: minmax(0, 1fr) 250px; align-items: center; gap: 1.8rem; position: relative; z-index: 1; }
        .jamaah-hero-content { min-width: 0; }
        .jamaah-hero-actions { margin-top: .85rem; }
        .jamaah-hero-metrics { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .6rem; margin-top: 1.15rem; }
        .jamaah-hero-metrics > div { min-width: 0; padding: .7rem .8rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .09); }
        .jamaah-hero-metrics span, .jamaah-hero-metrics strong { display: block; }
        .jamaah-hero-metrics span { color: #c6ded1; font-size: .66rem; font-weight: 600; }
        .jamaah-hero-metrics strong { margin-top: .18rem; color: #fff; font-size: .85rem; font-weight: 800; overflow-wrap: anywhere; }
        .jamaah-hero-note { display: flex; align-items: flex-start; gap: .65rem; margin-top: .65rem; padding: .68rem .85rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .08); }
        .jamaah-hero-note > span { color: #c7efda; font-family: Georgia, serif; font-size: 1.6rem; font-weight: 700; line-height: 1; }
        .jamaah-hero-note p { color: #d9e8df !important; font-size: .72rem; line-height: 1.45; }
        .jamaah-hero-art { position: relative; display: grid; justify-items: center; gap: .55rem; }
        .jamaah-hero-art-card { width: min(100%, 235px); padding: .65rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 24px; background: rgb(255 255 255 / .08); }
        .jamaah-hero-art svg { display: block; width: 100%; height: auto; }
        .jamaah-hero-art-caption { color: #c6ded1; font-size: .68rem; font-weight: 650; letter-spacing: .02em; }
        .jamaah-dashboard-hero::before {
            content: "";
            position: absolute;
            z-index: 0;
            top: -430px;
            right: -14%;
            width: 500px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: transparent;
            border: 1px solid rgb(255 255 255 / .06);
            outline: 1px solid rgb(255 255 255 / .05);
            outline-offset: 40px;
            pointer-events: none;
        }
        .jamaah-dashboard-hero > :not(.absolute) { position: relative; z-index: 1; }
        .jamaah-dashboard-hero > .absolute { display: none !important; }
        .jamaah-dashboard-hero h1 { color: #fff !important; font-family: var(--font-display); letter-spacing: -.025em; }
        .jamaah-dashboard-hero p { color: #d6e4da !important; }
        .jamaah-dashboard-hero p .text-primary { color: #e3efcf !important; }
        .jamaah-dashboard-hero .ring-sage { --tw-ring-color: rgb(233 245 221 / .22); }
        .jamaah-dashboard-hero a:not([href*="pendaftaran"]) {
            color: #fff !important;
            border-color: rgb(255 255 255 / .28) !important;
            background: rgb(255 255 255 / .1) !important;
            box-shadow: none !important;
            backdrop-filter: blur(10px);
        }
        .jamaah-dashboard-hero a:not([href*="pendaftaran"]) svg { color: #c7efda !important; }
        .jamaah-dashboard-hero a[href*="pendaftaran"] {
            color: #173a2b !important;
            border-color: #c7efda !important;
            background: #c7efda !important;
        }
        .jamaah-dashboard-hero a[href*="pendaftaran"] svg { color: #173a2b !important; }
        .jamaah-dashboard-hero a[href*="pendaftaran"]:hover { background: #aee2c8 !important; }
        .jamaah-dashboard-surface .bg-paper { background: #fff !important; }
        .jamaah-dashboard-surface > div:not(.jamaah-dashboard-hero) .rounded-2xl.border,
        .jamaah-dashboard-surface > div:not(.jamaah-dashboard-hero) .rounded-3xl.border {
            border-color: #e1e7df;
        }
        @media (max-width: 639px) {
            .jamaah-dashboard-surface { padding-top: 1rem; }
            .jamaah-dashboard-surface .jamaah-dashboard-hero { border-radius: 20px !important; }
            .jamaah-dashboard-hero::before { right: -48%; top: -330px; width: 420px; }
            .jamaah-hero-layout { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
            .jamaah-hero-metrics { grid-template-columns: minmax(0, 1fr); gap: .45rem; margin-top: .9rem; }
            .jamaah-hero-metrics > div { padding: .6rem .65rem; }
            .jamaah-hero-metrics strong { font-size: .82rem; }
            .jamaah-hero-art { display: none; }
        }
        @media (min-width: 640px) and (max-width: 899px) { .jamaah-hero-layout { grid-template-columns: minmax(0, 1fr) 190px; gap: 1rem; } .jamaah-hero-art-card { width: 190px; } }
    </style>
    @endpush
</x-layouts.jamaah>
