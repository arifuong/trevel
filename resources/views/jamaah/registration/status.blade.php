<x-layouts.jamaah :title="'Pendaftaran Saya — PT. Zein Internasional'">

    <section class="py-6 md:py-10 min-h-[calc(100vh-140px)]">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8 space-y-6 md:space-y-8">

            {{-- Tombol Kembali Mengambang (Sticky Top-Left saat scroll) --}}
            <div class="sticky top-20 z-30 flex justify-start pointer-events-none">
                <a href="{{ route('jamaah.dashboard') }}" 
                   class="pointer-events-auto inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-semibold text-ink bg-white/95 backdrop-blur-md border border-border hover:border-primary hover:bg-white transition-all shadow-md">
                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            {{-- Header Halaman --}}
            <div class="pb-2 border-b border-border/60" style="animation: fadeSlideUp 0.4s ease both">
                <div class="min-w-0">
                    <h1 class="text-xl md:text-3xl font-bold text-ink tracking-tight">Pendaftaran Saya</h1>
                    <p class="text-sm text-text-body mt-1">Pantau perkembangan tahapan persiapan perjalanan ibadah Umrah & Haji Anda</p>
                </div>
            </div>

            {{-- Pesan Notifikasi --}}
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-status-success-bg border border-status-success-border text-xs sm:text-sm text-status-success flex items-start gap-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                    <svg class="w-5 h-5 shrink-0 mt-0.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="leading-relaxed">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="p-4 rounded-2xl bg-status-warning-bg border border-status-warning-border text-xs sm:text-sm text-status-warning flex items-start gap-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                    <svg class="w-5 h-5 shrink-0 mt-0.5 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    <div class="leading-relaxed">{{ session('warning') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs sm:text-sm text-status-danger flex items-start gap-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                    <svg class="w-5 h-5 shrink-0 mt-0.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9.303 3.376c-.866 1.5-.217 3.374-1.948 3.374H4.236c-1.73 0-2.813-1.874-1.948-3.374L10.051 3.378c.866-1.5 3.032-1.5 3.898 0l8.354 14.748zM12 15.75h.007v.008H12v-.008z"/></svg>
                    <div class="leading-relaxed">{{ session('error') }}</div>
                </div>
            @endif

            @if($registration)

                @php
                    $currentStep = $registration->step_number;
                    $isCancelled = $registration->status === 'dibatalkan';

                    $steps = [
                        1 => ['title' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan KTP, KK, Paspor & Dokumen'],
                        2 => ['title' => 'Pembayaran DP', 'desc' => 'Batas waktu 7 hari sejak disetujui'],
                        3 => ['title' => 'Verifikasi Pembayaran', 'desc' => 'Pengecekan bukti setoran oleh tim keuangan'],
                        4 => ['title' => 'Calon Jamaah Resmi', 'desc' => 'Tercatat dalam manifes keberangkatan'],
                        5 => ['title' => 'Pelunasan Bertahap', 'desc' => 'Setor tabungan umrah sesuai kemampuan'],
                        6 => ['title' => 'Lunas', 'desc' => 'Seluruh biaya perjalanan telah selesai'],
                        7 => ['title' => 'Kelengkapan Dokumen Keberangkatan', 'desc' => 'Unggah Paspor, Buku Nikah, Visa, Vaksin & Pas Foto'],
                        8 => ['title' => 'Siap Berangkat', 'desc' => 'Manasik final dan penerbangan ke Tanah Suci'],
                        9 => ['title' => 'Selesai', 'desc' => 'Rangkaian ibadah tuntas & kepulangan mabrur'],
                    ];
                @endphp

                {{-- Status Alert Banner --}}
                <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs overflow-hidden relative" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-13 h-13 md:w-14 md:h-14 rounded-2xl flex items-center justify-center shrink-0 shadow-sm {{ $isCancelled ? 'bg-status-danger-bg text-status-danger' : 'bg-white text-primary border border-border-strong' }}">
                                @if($isCancelled)
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                @else
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block">Status Pendaftaran Terkini</span>
                                <h2 class="text-xl md:text-2xl font-bold tracking-tight mt-0.5 {{ $isCancelled ? 'text-status-danger' : 'text-ink' }}">
                                    {{ $registration->status_label }}
                                </h2>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 self-start md:self-center shrink-0">
                            <span class="text-xs text-text-body font-medium hidden md:inline">No. Registrasi:</span>
                            <span class="font-mono font-bold text-xs bg-white text-primary px-3 py-1.5 rounded-xl border border-border-strong">
                                {{ $registration->registration_number }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Banner Status Pengajuan Pembatalan (Jika Ada) --}}
                @php
                    $latestCancel = $registration->latestCancellation;
                @endphp

                @if($registration->hasPendingCancellation() || ($latestCancel && $latestCancel->isPending()))
                    <div class="p-4 md:p-6 rounded-2xl bg-status-warning-bg/90 border border-status-warning-border text-xs text-status-warning space-y-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.12s both">
                        <div class="flex items-center gap-2 text-status-warning font-bold text-sm">
                            <svg class="w-5 h-5 text-status-warning shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>⏳ Pengajuan Pembatalan Sedang Menunggu Validasi Admin</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-status-warning-border space-y-1.5 shadow-2xs">
                            <div class="flex justify-between items-center text-[10px] text-text-body">
                                <span class="font-bold uppercase tracking-wider text-status-warning">Alasan Pembatalan yang Diajukan:</span>
                                <span>{{ $latestCancel?->requested_at ? $latestCancel->requested_at->translatedFormat('d F Y, H:i') : '' }} WIB</span>
                            </div>
                            <p class="text-xs text-ink font-medium leading-relaxed">{{ $latestCancel?->reason }}</p>
                        </div>
                        <p class="text-status-warning leading-relaxed font-medium">
                            Tim administrasi PT. Zein Internasional sedang meninjau permohonan pembatalan Anda. Status pendaftaran akan diperbarui setelah validasi selesai.
                        </p>
                    </div>
                @elseif($registration->hasApprovedCancellation() || $registration->status === 'dibatalkan')
                    @php
                        $approvedPaymentsTotal = (float) $registration->payments->where('status', 'disetujui')->sum('amount');
                        $invoicePaidTotal = (float) ($registration->invoice->total_paid ?? 0);
                        $hasApprovedPayments = $approvedPaymentsTotal > 0 || $invoicePaidTotal > 0;
                        $hasPendingPayments = $registration->payments->where('status', 'menunggu_verifikasi')->isNotEmpty();
                        
                        $adminWa = config('services.whatsapp.admin_number', '6281222222562');
                        $waRefundText = "Halo Admin, saya ingin mengajukan proses pengembalian dana karena pendaftaran saya telah dibatalkan.\n" .
                                        "Nama: " . ($user->name ?? 'Jamaah') . "\n" .
                                        "Paket: " . ($registration->package->name ?? 'Paket Umrah') . "\n" .
                                        "Terima kasih.";
                        $waRefundUrl = "https://wa.me/{$adminWa}?text=" . rawurlencode($waRefundText);
                    @endphp

                    <div class="p-4 md:p-6 rounded-2xl bg-status-success-bg/90 border border-status-success-border text-xs text-status-success space-y-4 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.12s both">
                        <div class="flex items-center gap-2 text-status-success font-bold text-sm">
                            <svg class="w-5 h-5 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>✓ Pembatalan Disetujui</span>
                        </div>
                        
                        <p class="text-status-success leading-relaxed font-medium">
                            Pendaftaran Anda telah dibatalkan.
                        </p>

                        @if($hasApprovedPayments)
                            {{-- Section Pengembalian Dana --}}
                            <div class="p-4 sm:p-5 rounded-2xl bg-white border border-status-success-border/90 space-y-3.5 shadow-2xs">
                                <div class="flex items-center gap-2 text-status-success font-bold text-sm border-b border-status-success-border pb-2">
                                    <span class="text-base">💰</span>
                                    <span>Pengembalian Dana</span>
                                </div>

                                <div class="space-y-1.5 text-xs text-text-body">
                                    <p class="font-medium text-ink">
                                        Pembayaran Anda telah tercatat sebesar <strong class="text-status-success font-bold">Rp {{ number_format(max($approvedPaymentsTotal, $invoicePaidTotal), 0, ',', '.') }}</strong>.
                                    </p>
                                    <p class="leading-relaxed">
                                        Karena Anda sudah melakukan pembayaran, untuk proses pengembalian dana silakan hubungi Admin melalui WhatsApp.
                                    </p>
                                </div>

                                @if($latestCancel && ($latestCancel->fee_amount > 0 || $latestCancel->refund_amount > 0))
                                    <div class="p-3 rounded-xl bg-white border border-border-strong space-y-1 text-[11px]">
                                        <div class="flex justify-between">
                                            <span>Kategori:</span>
                                            <strong class="text-ink">{{ $latestCancel->category }}</strong>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Potongan Biaya Batal:</span>
                                            <strong class="text-status-danger">- {{ $latestCancel->fee_amount_formatted }}</strong>
                                        </div>
                                        <div class="flex justify-between text-xs font-bold pt-1 border-t border-border-strong">
                                            <span class="text-primary">Estimasi Pengembalian:</span>
                                            <span class="text-status-success">{{ $latestCancel->refund_amount_formatted }}</span>
                                        </div>
                                    </div>
                                @endif

                                {{-- Tombol WhatsApp Refund --}}
                                <div class="pt-1">
                                    <a href="{{ $waRefundUrl }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#25D366] hover:bg-[#20ba5a] active:scale-[0.98] transition-all shadow-xs">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                                        <span>Hubungi Admin via WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        @elseif($hasPendingPayments)
                            <div class="p-3.5 rounded-2xl bg-white border border-status-warning-border space-y-1 shadow-2xs">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-status-warning block">Status Pembayaran:</span>
                                <p class="text-xs text-ink font-medium leading-relaxed">
                                    Bukti pembayaran Anda sebelumnya sedang dalam proses peninjauan oleh tim admin. Silakan hubungi Admin jika memerlukan informasi lebih lanjut.
                                </p>
                            </div>
                        @endif
                    </div>
                @elseif($registration->hasRejectedCancellation() || ($latestCancel && $latestCancel->isRejected()))
                    <div class="p-4 md:p-6 rounded-2xl bg-status-danger-bg/90 border border-status-danger-border text-xs text-status-danger space-y-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.12s both">
                        <div class="flex items-center gap-2 text-status-danger font-bold text-sm">
                            <svg class="w-5 h-5 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            <span>⚠ Pembatalan Ditolak</span>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-status-danger-border space-y-1 shadow-2xs">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan dari Admin:</span>
                            <p class="text-xs text-ink font-medium leading-relaxed">{{ $latestCancel?->rejection_reason }}</p>
                            @if($latestCancel?->rejected_at)
                                <span class="text-[10px] text-status-danger/80 block mt-0.5">{{ $latestCancel->rejected_at->translatedFormat('d F Y, H:i') }} WIB</span>
                            @endif
                        </div>
                        <p class="text-status-danger font-medium leading-relaxed">
                            Pengajuan pembatalan Anda tidak dapat diproses. Pendaftaran dan jadwal ibadah Anda tetap aktif.
                        </p>
                    </div>
                @endif

                {{-- Banner Selebrasi Selesai Ibadah (Tahap 9) --}}
                @if($registration->status === 'selesai' || $currentStep === 9)
                    <div class="bg-ink rounded-2xl p-4 md:p-8 text-white shadow-lg relative overflow-hidden border border-white/10" style="animation: fadeSlideUp 0.4s ease 0.12s both">
                        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                            <div class="space-y-3 max-w-2xl">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-sm text-[11px] font-semibold uppercase tracking-[0.12em] bg-white/10 text-accent border border-white/15">
                                    <span>Alhamdulillah &bull; Perjalanan Ibadah Telah Selesai</span>
                                </div>
                                <h3 class="text-xl md:text-3xl font-display font-semibold tracking-tight text-white">
                                    Semoga Menjadi Ibadah yang Mabrur
                                </h3>
                                <p class="text-white/80 text-xs sm:text-sm leading-relaxed">
                                    Keluarga besar <strong>PT. Zein Internasional</strong> mengucapkan terima kasih yang sebesar-besarnya atas kepercayaan Bapak/Ibu <strong>{{ $user->name }}</strong> dan keluarga telah beribadah ke Tanah Suci bersama kami. Semoga seluruh amal ibadah, tawaf, sa'i, dan doa yang dipanjatkan diijabah oleh Allah SWT serta membawa keberkahan abadi bagi keluarga.
                                </p>
                                <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-accent/80">
                                    <span class="flex items-center gap-1.5 font-medium">
                                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Status: Selesai & Terarsip
                                    </span>
                                    <span>&bull;</span>
                                    <span>Paket: {{ $registration->package->name }}</span>
                                </div>
                            </div>
                            <div class="shrink-0 flex flex-wrap items-center justify-center sm:justify-end gap-2 w-full md:w-auto">
                                <a href="{{ route('documents.invoice.pdf', $registration) }}" 
                                   class="w-full md:w-auto inline-flex min-h-11 items-center justify-center gap-2 px-4 py-2.5 rounded-2xl text-sm font-bold text-white bg-status-success hover:bg-status-success transition-all shadow-md active:scale-98">
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    <span>Unduh PDF Invoice</span>
                                </a>
                                <a href="{{ route('documents.invoice', $registration) }}" target="_blank"
                                   class="w-full md:w-auto inline-flex min-h-11 items-center justify-center gap-2 px-4 py-2.5 rounded-2xl text-sm font-bold text-ink bg-white hover:bg-status-success-bg transition-all shadow-md active:scale-98">
                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                    <span>Lihat Invoice</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Indikator Tahapan Perjalanan --}}
                @if(!$isCancelled)
                    <div class="bg-white rounded-2xl border border-border p-4 md:p-8 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.15s both">
                        <div class="flex items-center justify-between mb-6 pb-3 border-b border-border/70">
                            <span class="text-xs font-bold uppercase tracking-wider text-text-muted">Tahapan Persiapan Ibadah Anda</span>
                            <span class="text-xs font-semibold text-primary">Langkah {{ $currentStep }} dari {{ \App\Models\Registration::TOTAL_STEPS }}</span>
                        </div>
                        
                        {{-- Desktop Horizontal Stepper --}}
                        <div class="hidden lg:grid grid-cols-9 gap-3 relative">
                            {{-- Connecting Track Line --}}
                            <div class="absolute top-5 left-8 right-8 h-0.5 bg-border z-0"></div>

                            @foreach($steps as $stepIdx => $stepInfo)
                                @php
                                    $isPassed = $currentStep > $stepIdx;
                                    $isCurrent = $currentStep === $stepIdx;
                                    $isUpcoming = $currentStep < $stepIdx;
                                    $isDone = $isPassed || ($stepIdx === 9 && $currentStep === 9);
                                @endphp
                                <div class="flex flex-col items-center text-center relative z-10 min-w-0">
                                    {{-- Lingkaran Angka / Checkmark --}}
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition-all mb-2.5 shrink-0
                                                {{ $isDone ? 'bg-status-success text-white shadow-sm ring-4 ring-white' : ($isCurrent ? 'bg-primary text-white ring-4 ring-sage shadow-md' : 'bg-white text-text-body border border-border-strong ring-4 ring-white') }}">
                                        @if($isDone)
                                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        @else
                                            {{ $stepIdx }}
                                        @endif
                                    </div>
                                    <span class="text-xs font-semibold leading-tight line-clamp-2 px-1 {{ $isDone ? 'text-status-success font-bold' : ($isCurrent ? 'text-primary font-bold' : 'text-text-body') }}">
                                        {{ $stepInfo['title'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Mobile Vertical Stepper --}}
                        <div class="lg:hidden space-y-3.5 pt-1">
                            @foreach($steps as $stepIdx => $stepInfo)
                                @php
                                    $isPassed = $currentStep > $stepIdx;
                                    $isCurrent = $currentStep === $stepIdx;
                                    $isUpcoming = $currentStep < $stepIdx;
                                    $isDone = $isPassed || ($stepIdx === 9 && $currentStep === 9);
                                @endphp
                                <div class="flex items-start gap-3.5 p-2 rounded-xl {{ $isCurrent && !$isDone ? 'bg-white border border-border-strong' : ($isDone && $stepIdx === 9 ? 'bg-status-success-bg/70 border border-status-success-border' : '') }}">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5
                                                {{ $isDone ? 'bg-status-success text-white' : ($isCurrent ? 'bg-primary text-white ring-2 ring-primary/20' : 'bg-white text-text-body') }}">
                                        @if($isDone)
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        @else
                                            {{ $stepIdx }}
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold {{ $isDone ? 'text-status-success' : ($isCurrent ? 'text-primary' : 'text-text-body') }}">
                                            {{ $stepInfo['title'] }}
                                        </p>
                                        <p class="text-[11px] text-text-body mt-0.5 leading-snug">{{ $stepInfo['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                @endif

                {{-- 1. Paket yang Didaftarkan --}}
                    <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.15s both">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5 pb-4 border-b border-border">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-white text-primary flex items-center justify-center border border-border-strong">
                                <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v1.069m7.5 0c1.26.115 2.502.274 3.722.476 1.069.176 1.84 1.11 1.84 2.19v2.5m-15 0v-2.5c0-1.08.771-2.014 1.84-2.19 1.22-.202 2.462-.361 3.722-.476"/></svg>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-ink">Paket yang Didaftarkan</h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if($registration->packageVariant)
                                <span class="text-xs font-bold text-primary bg-white px-3 py-1 rounded-full border border-border-strong">
                                    Varian: {{ $registration->packageVariant->name }}
                                </span>
                            @endif
                            <span class="text-xs font-semibold text-status-success bg-status-success-bg/80 px-3 py-1 rounded-full border border-status-success-border">
                                {{ $registration->package->status === 'aktif' ? 'Program Aktif' : 'Terjadwal' }}
                            </span>
                            <span class="text-xs font-bold text-primary bg-white px-3 py-1 rounded-full border border-border-strong">
                                {{ $registration->members->count() }} Orang Jamaah
                            </span>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="min-w-0 space-y-3">
                            <h4 class="text-xl md:text-2xl font-extrabold text-primary tracking-tight">
                                {{ $registration->package->name }}
                                @if($registration->packageVariant)
                                    <span class="text-text-body font-medium text-lg sm:text-xl block sm:inline mt-0.5 sm:mt-0">— {{ $registration->packageVariant->name }}</span>
                                @endif
                            </h4>
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs text-text-body">
                                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-xl font-semibold text-ink border border-border-strong">
                                    <svg class="w-4 h-4 text-status-success" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span>Durasi: {{ $registration->package->duration }} Hari</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-xl font-semibold text-ink border border-border-strong">
                                    <svg class="w-4 h-4 text-status-success" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                                    <span>Keberangkatan: {{ $registration->package->departure_date ? $registration->package->departure_date->translatedFormat('d F Y') : 'Jadwal Menyesuaikan' }}</span>
                                </span>
                                @if($registration->room_type)
                                    <span class="inline-flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-xl font-semibold text-ink border border-border-strong">
                                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                        <span>Tipe Kamar: {{ ucfirst($registration->room_type) }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="text-left lg:text-right shrink-0 bg-white lg:bg-transparent p-4 lg:p-0 rounded-2xl border lg:border-0 border-border-strong">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-text-muted block">Harga per Orang</span>
                            <span class="text-2xl font-semibold text-primary block mt-0.5">
                                @if($registration->invoice && $registration->members->count() > 0)
                                    Rp {{ number_format((float) ($registration->invoice->total_price / $registration->members->count()), 0, ',', '.') }}
                                @else
                                    {{ $registration->package->price_formatted }}
                                @endif
                            </span>
                            @if($registration->members->count() > 1 && $registration->invoice)
                                <span class="text-xs text-text-body font-medium block mt-1">
                                    Total Tagihan: Rp {{ number_format((float) $registration->invoice->total_price, 0, ',', '.') }} ({{ $registration->members->count() }} Jamaah)
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- 2. Rincian Tagihan & Status Pembayaran --}}
                @if($registration->invoice)
                    @php
                        $totalPrice = (float) $registration->invoice->total_price;
                        $totalPaid = (float) $registration->invoice->total_paid;
                        $remainingBalance = (float) $registration->invoice->remaining_balance;
                        $percentPaid = $totalPrice > 0 ? min(100, round(($totalPaid / $totalPrice) * 100)) : 0;
                        $lastDp = $registration->payments->where('type', 'dp')->last();
                        $lastPelunasan = $registration->payments->where('type', 'pelunasan')->last();
                        $hasPendingPayment = $registration->payments->where('status', 'menunggu_verifikasi')->isNotEmpty();
                        $hasApprovedPayment = $registration->payments->where('status', 'disetujui')->isNotEmpty();
                    @endphp

                    <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.18s both">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-center">
                            {{-- Kolom Kiri: Metrik Tagihan & Progres Pelunasan (7 Kolom) --}}
                            <div class="lg:col-span-7 space-y-4">
                                <div class="flex items-center justify-between pb-3 border-b border-border">
                                    <div>
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-text-muted block mb-0.5">Rincian Pembayaran</span>
                                        <h3 class="text-base sm:text-lg font-bold text-ink">
                                            Total Biaya Pendaftaran
                                        </h3>
                                    </div>
                                    @if($registration->status === 'menunggu_pembayaran_dp' && !$isCancelled && $registration->invoice->due_date)
                                        <div class="text-right">
                                            <span class="text-[10px] uppercase font-bold tracking-wider text-status-danger block">Batas Waktu DP</span>
                                            <span class="text-xs font-bold text-status-danger">{{ \Carbon\Carbon::parse($registration->invoice->due_date)->translatedFormat('d M Y') }}</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Progress Pelunasan --}}
                                @if(!$isCancelled)
                                    <div class="space-y-1.5">
                                        <div class="flex justify-between text-xs font-semibold">
                                            <span class="text-text-muted">Progres Pelunasan Paket</span>
                                            <span class="text-primary font-bold">{{ $percentPaid }}%</span>
                                        </div>
                                        <div class="w-full bg-white h-2.5 rounded-full overflow-hidden border border-border-strong">
                                            <div class="bg-primary h-full rounded-full transition-all duration-300" style="width: {{ $percentPaid }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2.5 rounded-xl bg-status-danger-bg/80 border border-status-danger-border text-status-danger text-xs font-semibold text-center">
                                        Pendaftaran Dibatalkan
                                    </div>
                                @endif

                                {{-- 3 Stat Cards --}}
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1">
                                    <div class="p-3.5 rounded-2xl bg-white border border-border-strong">
                                        <span class="text-[11px] font-semibold text-text-body block">Total Biaya ({{ $registration->members->count() }} Jamaah)</span>
                                        <strong class="text-base font-bold text-ink block mt-1">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-status-success-bg/70 border border-status-success-border">
                                        <span class="text-[11px] font-semibold text-status-success block">Sudah Dibayar</span>
                                        <strong class="text-base font-bold text-status-success block mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                                    </div>
                                    <div class="p-3.5 rounded-2xl bg-white border {{ $remainingBalance > 0 && !$isCancelled ? 'border-primary/40' : 'border-border-strong' }} shadow-2xs">
                                        <span class="text-[11px] font-semibold text-text-body block">Sisa Tagihan</span>
                                        <strong class="text-base font-bold {{ $isCancelled ? 'text-text-body' : 'text-primary' }} block mt-1">
                                            {{ $isCancelled ? '-' : 'Rp ' . number_format($remainingBalance, 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            {{-- Kolom Kanan: Aksi Pembayaran & Tombol Invoice (5 Kolom) --}}
                            <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-border space-y-4">
                                {{-- Aksi Pembayaran Sesuai Status --}}
                                @if($isCancelled)
                                    <div class="p-3.5 rounded-xl bg-white border border-border text-xs text-text-body space-y-1">
                                        <div class="flex items-center gap-2 font-bold text-ink">
                                            <svg class="w-4 h-4 text-text-body shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            <span>Pendaftaran Dibatalkan</span>
                                        </div>
                                        <p class="text-[11px] text-text-body">Pendaftaran ini telah resmi dibatalkan. Tidak ada tagihan atau pembayaran aktif.</p>
                                    </div>
                                @elseif($registration->status === 'menunggu_pembayaran_dp')
                                    @if($lastDp && $lastDp->status === 'ditolak')
                                        <div class="p-4 rounded-xl bg-status-danger-bg/90 border border-status-danger-border text-xs text-status-danger space-y-2.5">
                                            <div class="flex items-center gap-2 text-status-danger font-bold text-xs">
                                                <svg class="w-4 h-4 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                                <span>Pembayaran DP Ditolak</span>
                                            </div>
                                            <div class="p-2.5 rounded-lg bg-white border border-status-danger-border text-[11px]">
                                                <span class="font-bold text-status-danger">Alasan: </span>
                                                <span class="text-ink">{{ $lastDp->rejection_reason ?? 'Nominal atau bukti transfer tidak valid.' }}</span>
                                            </div>
                                            <a href="{{ route('jamaah.payment.dp') }}" 
                                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-status-danger hover:bg-status-danger active:scale-[0.98] transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                                <span>Upload Bukti Pembayaran DP</span>
                                            </a>
                                        </div>
                                    @else
                                        <div class="p-4 rounded-xl bg-white border border-border text-xs text-ink space-y-2.5">
                                            <div class="flex items-center gap-2 font-bold text-ink">
                                                <span class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
                                                <span>Dokumen Terverifikasi!</span>
                                            </div>
                                            <p class="text-ink leading-relaxed text-[11px]">
                                                Silakan transfer uang muka (DP) dan unggah bukti transfer sebelum batas waktu.
                                            </p>
                                            <a href="{{ route('jamaah.payment.dp') }}" 
                                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                                                <span>Bayar DP Sekarang &rarr;</span>
                                            </a>
                                        </div>
                                    @endif
                                @elseif($registration->status === 'menunggu_verifikasi_pembayaran_dp')
                                    <div class="p-4 rounded-xl bg-status-warning-bg/90 border border-status-warning-border text-xs text-status-warning space-y-1.5">
                                        <div class="flex items-center gap-2 text-status-warning font-bold">
                                            <svg class="w-4 h-4 text-status-warning shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <span>Menunggu Verifikasi DP</span>
                                        </div>
                                        <p class="text-[11px] text-status-warning leading-relaxed">Tim keuangan kami sedang memeriksa bukti setoran DP Anda. Pembayaran sedang menunggu verifikasi Admin. Status akan otomatis diperbarui.</p>
                                    </div>
                                @elseif(in_array($registration->status, ['jamaah', 'cicilan_pelunasan']))
                                    @if($lastPelunasan && $lastPelunasan->status === 'ditolak' && !$hasPendingPayment)
                                        <div class="p-4 rounded-xl bg-status-danger-bg/90 border border-status-danger-border text-xs text-status-danger space-y-2.5">
                                            <div class="flex items-center gap-2 text-status-danger font-bold text-xs">
                                                <svg class="w-4 h-4 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                                <span>Pembayaran Ditolak</span>
                                            </div>
                                            <div class="p-2.5 rounded-lg bg-white border border-status-danger-border text-[11px]">
                                                <span class="font-bold text-status-danger">Alasan: </span>
                                                <span class="text-ink">{{ $lastPelunasan->rejection_reason ?? 'Nominal atau bukti transfer tidak valid.' }}</span>
                                            </div>
                                            <a href="{{ route('jamaah.payment.pelunasan') }}" 
                                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-status-danger hover:bg-status-danger active:scale-[0.98] transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                                <span>Upload Bukti Pembayaran Pelunasan</span>
                                            </a>
                                        </div>
                                    @elseif($hasPendingPayment)
                                        <div class="p-4 rounded-xl bg-status-warning-bg/90 border border-status-warning-border text-xs text-status-warning space-y-1.5">
                                            <div class="flex items-center gap-2 text-status-warning font-bold">
                                                <svg class="w-4 h-4 text-status-warning shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                <span>Verifikasi Pelunasan Diproses</span>
                                            </div>
                                            <p class="text-[11px] text-status-warning leading-relaxed">Setoran pelunasan terbaru Anda sedang diverifikasi. Total saldo akan bertambah setelah disetujui.</p>
                                        </div>
                                    @else
                                        <div class="p-4 rounded-xl bg-status-success-bg/90 border border-status-success-border text-xs text-status-success space-y-2.5">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span class="font-bold text-xs">Pembayaran Terverifikasi</span>
                                            </div>
                                            <p class="text-[11px] text-status-success leading-relaxed">Pembayaran telah diverifikasi. Anda dapat menyetor pelunasan secara bertahap kapan saja sesuai kemampuan tabungan Anda.</p>
                                            @if(($registration->invoice->remaining_balance ?? 0) > 0)
                                                <a href="{{ route('jamaah.payment.pelunasan') }}" 
                                                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span>Setor Pelunasan &rarr;</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                @elseif(in_array($registration->status, ['lunas', 'berangkat']))
                                    <div class="p-4 rounded-xl bg-status-success-bg/90 border border-status-success-border text-xs text-status-success space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="font-bold text-xs">Administrasi Lunas!</span>
                                        </div>
                                        <p class="text-[11px] text-status-success leading-relaxed">Alhamdulillah, seluruh administrasi pembayaran paket Anda telah selesai dan LUNAS.</p>
                                    </div>
                                @elseif($registration->status === 'menunggu_verifikasi_dokumen')
                                    <div class="p-4 rounded-xl bg-white border border-border-strong text-xs text-ink space-y-1">
                                        <span class="font-bold block">📋 Dokumen Sedang Diperiksa</span>
                                        <p class="text-text-body text-[11px] leading-relaxed">Setelah dokumen diverifikasi oleh tim admin, tombol pembayaran DP akan aktif secara otomatis.</p>
                                    </div>
                                @endif

                                {{-- Tombol Dokumen Invoice --}}
                                <div class="flex items-center gap-2 pt-1">
                                    <a href="{{ route('documents.invoice.pdf', $registration) }}" 
                                       class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                        <span>Unduh PDF</span>
                                    </a>
                                    <a href="{{ route('documents.invoice', $registration) }}" 
                                       target="_blank"
                                       class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl text-xs font-bold text-primary bg-white hover:bg-white active:scale-[0.98] transition-all border border-border-strong shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        <span>Lihat</span>
                                    </a>
                                    <a href="{{ route('documents.invoice.download', $registration) }}" 
                                       title="Unduh File Excel Invoice Resmi"
                                       class="inline-flex items-center justify-center p-2 rounded-xl text-xs font-bold text-status-success bg-status-success-bg hover:bg-status-success-bg border border-status-success-border transition-all shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- 3. Checklist Dokumen Jamaah (Seluruh Dokumen: Tahap 1 + Tahap 2) --}}
                <div style="animation: fadeSlideUp 0.4s ease 0.2s both">
                    @include('jamaah.partials.dokumen-saya', ['registration' => $registration, 'documentsSummary' => $documentsSummary])
                </div>

                {{-- 4. Daftar Jamaah & Status Verifikasi (Mode Revisi jika ada dokumen ditolak) --}}


                        {{-- Anggota Keluarga & Status Dokumen --}}
                        <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs space-y-5">
                            <div class="flex items-center justify-between pb-3 border-b border-border">
                                <div>
                                    <h3 class="text-base font-bold text-ink">
                                        Daftar Jamaah & Status Dokumen
                                    </h3>
                                    <p class="text-xs text-text-body mt-0.5">Verifikasi berkas persyaratan untuk setiap calon jamaah</p>
                                </div>
                                <span class="text-xs font-bold text-primary bg-white px-3 py-1 rounded-full border border-border-strong shrink-0">
                                    {{ $registration->members->count() }} Orang
                                </span>
                            </div>

                            <div class="space-y-5">
                                @foreach($registration->members as $idx => $member)
                                    <div class="p-5 rounded-2xl border border-border bg-white space-y-4 shadow-2xs">
                                        
                                        {{-- Header Member --}}
                                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 pb-3 border-b border-border">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <span class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold shrink-0">
                                                    {{ $idx + 1 }}
                                                </span>
                                                <div class="min-w-0">
                                                    <h5 class="text-sm font-bold text-ink truncate">{{ $member->name }}</h5>
                                                    <span class="text-xs text-text-body block truncate mt-0.5">
                                                        {{ $member->relationship_label }} &bull; NIK: <strong class="font-mono text-ink">{{ $member->nik }}</strong>
                                                        @if($member->birth_place && $member->birth_date)
                                                            &bull; {{ $member->birth_place }}, {{ $member->birth_date->translatedFormat('d M Y') }}
                                                        @endif
                                                        @if($member->gender)
                                                            &bull; {{ $member->gender_label }}
                                                        @endif
                                                    </span>
                                                    @if($member->last_education || $member->occupation || $member->covid_vaccine_dose || !empty($member->medical_conditions_labels))
                                                        <span class="text-[11px] text-text-body block mt-1">
                                                            @if($member->last_education) Pendidikan: <strong class="text-ink">{{ $member->last_education_label }}</strong> &bull; @endif
                                                            @if($member->occupation) Pekerjaan: <strong class="text-ink">{{ $member->occupation }}</strong> &bull; @endif
                                                            @if($member->covid_vaccine_dose) Vaksin COVID: <strong class="text-ink">{{ $member->covid_vaccine_dose_label }}</strong> &bull; @endif
                                                            @if(!empty($member->medical_conditions_labels)) Kondisi: <strong class="text-ink">{{ implode(', ', $member->medical_conditions_labels) }}</strong> @else Kondisi: <strong class="text-ink">Tidak ada</strong> @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Badge Status Dokumen --}}
                                            <div class="shrink-0 self-start md:self-auto">
                                                @if($member->document_status === 'disetujui')
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                        <span>Terverifikasi</span>
                                                    </span>
                                                @elseif($member->document_status === 'ditolak')
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        <span>❌ Ditolak</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                                                        <svg class="w-3.5 h-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                        <span>Menunggu Verifikasi</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Status Detail Messages --}}
                                        @if($member->document_status === 'disetujui')
                                            <div class="p-4 rounded-xl bg-status-success-bg/80 border border-status-success-border text-xs text-status-success space-y-1">
                                                <p class="font-bold flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span>Dokumen Telah Terverifikasi</span>
                                                </p>
                                                <p class="text-status-success leading-relaxed">
                                                    Dokumen jamaah telah diverifikasi oleh tim admin dan tidak memerlukan tindakan lebih lanjut.
                                                </p>
                                            </div>
                                        @elseif($member->document_status === 'ditolak')
                                            <div class="p-4 sm:p-5 rounded-2xl bg-status-danger-bg/90 border border-status-danger-border text-xs text-status-danger space-y-3 shadow-2xs">
                                                <div class="flex items-center gap-2 text-status-danger font-bold text-sm">
                                                    <svg class="w-5 h-5 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.008v.008H12v-.008z"/></svg>
                                                    <span>Terdapat Dokumen yang Perlu Diperbaiki</span>
                                                                                     @if($member->rejection_reason)
                                                    <div class="p-3.5 rounded-xl bg-white border border-status-danger-border space-y-1 shadow-2xs">
                                                        <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Catatan Penolakan dari Admin:</span>
                                                        <p class="text-xs text-ink font-medium leading-relaxed">{{ $member->rejection_reason }}</p>
                                                    </div>
                                                @endif

                                                <p class="text-status-danger leading-relaxed">
                                                    Silakan unggah ulang dokumen yang ditolak melalui bagian <strong>Checklist Dokumen Jamaah</strong> di atas. Dokumen lain yang sudah berstatus <em>Terverifikasi Valid</em> tetap tersimpan dan tidak perlu diunggah ulang.
                                                </p>
                                            </div>
                                        @elseif($member->document_status === 'menunggu_verifikasi')
                                            <div class="p-4 rounded-xl bg-status-warning-bg/70 border border-status-warning-border text-xs text-status-warning space-y-1">
                                                <p class="font-bold flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-status-warning shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                                    <span>Sedang Diperiksa oleh Admin</span>
                                                </p>
                                                <p class="text-status-warning leading-relaxed">
                                                    Dokumen sedang dalam antrean pemeriksaan. Anda akan mendapatkan notifikasi status setelah verifikasi selesai.
                                                </p>
                                            </div>
                                        @endif

                                        {{-- Cek Kelengkapan Berkas (Grid 4 Kolom Proporsional) --}}
                                        @php
                                            $memberSummary = collect($documentsSummary['members_data'] ?? [])->firstWhere('member.id', $member->id);
                                            $docsA = collect($memberSummary['docs_a'] ?? []);
                                            $docsB = collect($memberSummary['docs_b'] ?? []);
                                            $allMemberDocs = $docsA->concat($docsB);
                                            $docMap = $allMemberDocs->keyBy(fn($d) => $d['doc_type']->code ?? ($d['type']->code ?? ''));
                                            $ktpItem = $docMap->get(\App\Models\DocumentType::CODE_KTP);
                                            $kkItem = $docMap->get(\App\Models\DocumentType::CODE_KK);
                                            $passportItem = $docMap->get(\App\Models\DocumentType::CODE_PASPOR);
                                            $marriageItem = $docMap->get(\App\Models\DocumentType::CODE_BUKU_NIKAH);
                                            $birthItem = $docMap->get(\App\Models\DocumentType::CODE_AKTA_LAHIR);
                                            $ijazahItem = $docMap->get(\App\Models\DocumentType::CODE_IJAZAH);

                                            $identityItem = $ktpItem;
                                            $identityTitle = '1. KTP';
                                            if (!$member->has_ktp) {
                                                if ($birthItem && ($birthItem['document']?->file_path || $birthItem['status'] !== 'belum_unggah')) {
                                                    $identityItem = $birthItem;
                                                    $identityTitle = '1. Akta Lahir';
                                                } elseif ($ijazahItem && ($ijazahItem['document']?->file_path || $ijazahItem['status'] !== 'belum_unggah')) {
                                                    $identityItem = $ijazahItem;
                                                    $identityTitle = '1. Ijazah';
                                                } else {
                                                    $identityItem = null;
                                                    $identityTitle = '1. Identitas';
                                                }
                                            }
                                        @endphp
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 pt-3 border-t border-border">
                                            
                                            {{-- Dokumen Identitas (KTP / Akta Lahir / Ijazah) --}}
                                            <div class="p-2.5 rounded-xl bg-white border border-border min-w-0">
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block truncate">{{ $identityTitle }}</span>
                                                <div class="mt-1 flex items-center gap-1">
                                                    @if($identityItem && $identityItem['status'] === 'valid')
                                                        <span class="text-xs font-bold text-status-success truncate">Valid ✓</span>
                                                    @elseif($identityItem && $identityItem['status'] === 'ditolak')
                                                        <span class="text-xs font-bold text-status-danger truncate">Perlu Revisi ✕</span>
                                                    @elseif($identityItem && $identityItem['status'] === 'menunggu_verifikasi')
                                                        <span class="text-xs font-bold text-status-warning truncate">Menunggu ⏳</span>
                                                    @elseif(($member->has_ktp && $member->ktp_file) || (!$member->has_ktp && ($member->birth_certificate_file || !empty($identityItem['document']?->file_path))))
                                                        <span class="text-xs font-bold text-status-success truncate">Sudah Ada ✓</span>
                                                    @else
                                                        <span class="text-xs font-bold text-status-danger truncate">Belum Ada ✗</span>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- KK --}}
                                            <div class="p-2.5 rounded-xl bg-white border border-border min-w-0">
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block truncate">2. Kartu Keluarga</span>
                                                <div class="mt-1 flex items-center gap-1">
                                                    @if($kkItem && $kkItem['status'] === 'valid')
                                                        <span class="text-xs font-bold text-status-success truncate">Valid ✓</span>
                                                    @elseif($kkItem && $kkItem['status'] === 'ditolak')
                                                        <span class="text-xs font-bold text-status-danger truncate">Perlu Revisi ✕</span>
                                                    @elseif($kkItem && $kkItem['status'] === 'menunggu_verifikasi')
                                                        <span class="text-xs font-bold text-status-warning truncate">Menunggu ⏳</span>
                                                    @elseif($member->kk_file)
                                                        <span class="text-xs font-bold text-status-success truncate">Sudah Ada ✓</span>
                                                    @else
                                                        <span class="text-xs font-bold text-status-danger truncate">Belum Ada ✗</span>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Paspor --}}
                                            <div class="p-2.5 rounded-xl bg-white border border-border min-w-0">
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block truncate">3. Paspor</span>
                                                <div class="mt-1 flex items-center gap-1">
                                                    @if($passportItem && $passportItem['status'] === 'valid')
                                                        <span class="text-xs font-bold text-status-success truncate">Valid ✓</span>
                                                    @elseif($passportItem && $passportItem['status'] === 'ditolak')
                                                        <span class="text-xs font-bold text-status-danger truncate">Perlu Revisi ✕</span>
                                                    @elseif($passportItem && $passportItem['status'] === 'menunggu_verifikasi')
                                                        <span class="text-xs font-bold text-status-warning truncate">Menunggu ⏳</span>
                                                    @elseif($member->passport_file)
                                                        <span class="text-xs font-bold text-status-success truncate">Sudah Ada ✓</span>
                                                    @else
                                                        <span class="text-xs font-semibold text-text-body truncate">Menyusul</span>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Dokumen Pelengkap --}}
                                            @php
                                                $pelengkapItem = in_array($member->relationship, ['suami', 'istri']) ? $marriageItem : ($member->relationship === 'anak' ? $birthItem : null);
                                                $pelengkapTitle = in_array($member->relationship, ['suami', 'istri']) ? 'Buku Nikah' : ($member->relationship === 'anak' ? 'Akta Lahir' : 'Pelengkap');
                                            @endphp
                                            <div class="p-2.5 rounded-xl bg-white border border-border min-w-0">
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block truncate">
                                                    4. {{ $pelengkapTitle }}
                                                </span>
                                                <div class="mt-1 flex items-center gap-1">
                                                    @if($pelengkapItem && $pelengkapItem['status'] === 'valid')
                                                        <span class="text-xs font-bold text-status-success truncate">Valid ✓</span>
                                                    @elseif($pelengkapItem && $pelengkapItem['status'] === 'ditolak')
                                                        <span class="text-xs font-bold text-status-danger truncate">Perlu Revisi ✕</span>
                                                    @elseif($pelengkapItem && $pelengkapItem['status'] === 'menunggu_verifikasi')
                                                        <span class="text-xs font-bold text-status-warning truncate">Menunggu ⏳</span>
                                                    @elseif($member->marriage_book_file || $member->birth_certificate_file)
                                                        <span class="text-xs font-bold text-status-success truncate">Sudah Ada ✓</span>
                                                    @else
                                                        <span class="text-xs font-semibold text-text-body truncate">-</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                {{-- 5. Riwayat Pembayaran & Bantuan --}}
                <div class="grid grid-cols-1 {{ $registration->payments->isNotEmpty() ? 'lg:grid-cols-12' : 'max-w-3xl mx-auto' }} gap-6 md:gap-8 items-start" style="animation: fadeSlideUp 0.4s ease 0.25s both">
                    @if($registration->payments->isNotEmpty())
                        {{-- Kolom Kiri: Riwayat Pembayaran (7 Kolom) --}}
                        <div class="lg:col-span-7">
                            <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs space-y-4">
                                <div class="flex items-center justify-between pb-3 border-b border-border">
                                    <h4 class="text-sm font-bold text-ink flex items-center gap-2">
                                        <svg class="w-4 h-4 text-primary" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        <span>Riwayat Pembayaran</span>
                                    </h4>
                                    <span class="text-[11px] font-semibold text-text-body">
                                        {{ $registration->payments->count() }} Transaksi
                                    </span>
                                </div>

                                <div class="space-y-3">
                                    @foreach($registration->payments->sortByDesc('id') as $p)
                                        <div class="p-3.5 rounded-2xl border {{ $p->status === 'disetujui' ? 'border-status-success-border bg-status-success-bg/40' : ($p->status === 'ditolak' ? 'border-status-danger-border bg-status-danger-bg/40' : 'border-border bg-white') }} text-xs space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <div>
                                                    <span class="font-bold text-ink">{{ $p->type_label }}</span>
                                                    <span class="text-[10px] text-text-body block">{{ $p->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                                </div>
                                                <div class="text-right">
                                                    <span class="font-bold text-sm text-primary block">{{ $p->amount_formatted }}</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-border/60">
                                                <div class="flex items-center gap-2">
                                                    @if($p->status === 'disetujui')
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success bg-status-success-bg px-2 py-0.5 rounded-md">
                                                            ✓ Disetujui
                                                        </span>
                                                    @elseif($p->status === 'ditolak')
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-danger bg-status-danger-bg px-2 py-0.5 rounded-md">
                                                            ✕ Ditolak
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-warning bg-status-warning-bg px-2 py-0.5 rounded-md">
                                                            ⏳ Menunggu Verifikasi
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="flex items-center gap-2">
                                                    @if($p->status === 'disetujui')
                                                        <a href="{{ route('documents.receipt', $p) }}" 
                                                           target="_blank" 
                                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10.5px] font-bold text-primary bg-white hover:bg-border border border-border-strong transition-all shadow-2xs">
                                                            <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                            <span>Lihat Kwitansi</span>
                                                        </a>
                                                        <a href="{{ route('documents.receipt.download', $p) }}" 
                                                           title="Unduh File Excel Kwitansi Resmi"
                                                           class="inline-flex items-center justify-center p-1.5 rounded-lg text-status-success bg-status-success-bg hover:bg-status-success-bg border border-status-success-border transition-all shadow-2xs">
                                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                                        </a>
                                                    @endif

                                                    @if($p->proof_url)
                                                        <a href="{{ $p->proof_url }}" target="_blank" class="text-[10.5px] text-text-body hover:text-ink hover:underline font-semibold flex items-center gap-1">
                                                            <span>Bukti</span>
                                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($p->status === 'ditolak' && $p->rejection_reason)
                                                <div class="p-2 rounded-xl bg-white border border-status-danger-border text-[11px] text-status-danger">
                                                    <span class="text-[9px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan:</span>
                                                    <p class="leading-snug mt-0.5">{{ $p->rejection_reason }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Kolom Kanan: Bantuan WhatsApp & Tautan Pembatalan --}}
                    <div class="{{ $registration->payments->isNotEmpty() ? 'lg:col-span-5' : 'w-full' }} space-y-4">
                        {{-- Bantuan WhatsApp --}}
                        <div class="bg-primary text-white rounded-2xl p-4 md:p-7 shadow-md shadow-md space-y-4">
                            <div>
                                <h4 class="text-base font-bold">Butuh Bantuan?</h4>
                                <p class="text-xs text-white/80 leading-relaxed mt-1">
                                    Tim pelayanan jamaah Zein Tour siap membantu Anda terkait berkas paspor, manasik, dan jadwal perjalanan.
                                </p>
                            </div>
                            <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum,%20saya%20ingin%20konsultasi%20status%20pendaftaran%20{{ $registration->registration_number }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-xs font-bold text-primary bg-white hover:bg-white active:scale-[0.98] transition-all shadow-sm">
                                <svg class="w-4 h-4 text-status-success" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/></svg>
                                <span>Hubungi CS via WhatsApp</span>
                            </a>
                        </div>

                        {{-- Tautan Pembatalan --}}
                        @if(!in_array($registration->status, ['berangkat', \App\Models\Registration::STATUS_SELESAI, 'dibatalkan']))
                            <div class="text-center pt-1">
                                <a href="{{ route('jamaah.registration.cancel') }}" class="text-[11.5px] font-semibold text-status-danger hover:text-status-danger hover:underline inline-flex items-center gap-1">
                                    <span>Ingin membatalkan pendaftaran? Cek simulasi biaya</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            @else
                {{-- Empty State --}}
                <div class="bg-white rounded-2xl border border-border p-4 md:p-12 text-center shadow-xs max-w-2xl mx-auto" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                    <div class="w-18 h-18 rounded-2xl bg-white text-primary flex items-center justify-center mx-auto mb-5 shadow-xs border border-border-strong">
                        <svg class="w-9 h-9" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-ink mb-2">Belum Ada Pendaftaran</h2>
                    <p class="text-xs sm:text-sm text-text-body max-w-md mx-auto mb-7 leading-relaxed">
                        Anda belum memiliki paket perjalanan ibadah aktif. Pilih paket umrah atau haji khusus untuk memulai proses pendaftaran bersama PT. Zein Internasional.
                    </p>
                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md shadow-md">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Daftar Paket Sekarang</span>
                    </a>
                </div>
            @endif

        </div>
    </section>

    @push('scripts')
    @vite(['resources/js/ocr.js'])
    @endpush

</x-layouts.jamaah>
