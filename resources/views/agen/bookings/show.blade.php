<x-layouts.admin title="Detail Booking - Agen">
    <div class="max-w-[1600px] mx-auto w-full space-y-6 pb-12" x-data="{
        cancelModal: false,
        cancellationType: 'full',
        selectedMember: ''
    }">
        {{-- ═══════ HEADER NAV & STATUS ═══════ --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-4 sm:p-5 rounded-2xl border border-[#E0E7DC] shadow-xs">
            <div class="flex items-center gap-3">
                <a href="{{ route('agen.bookings.index') }}" 
                   class="inline-flex items-center justify-center gap-2 h-10 px-4 rounded-xl text-xs sm:text-sm font-semibold text-[#1B3B2B] bg-[#EFF3EB] hover:bg-[#E0E7DC] border border-[#CCD8C7] transition-all shadow-2xs shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    <span>Kembali</span>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-[#EFF3EB] text-[#1B3B2B] border border-[#D5DFD1]">
                            {{ $registration->registration_number }}
                        </span>
                        <span class="text-xs text-[#526057] hidden sm:inline">
                            Dibuat: {{ $registration->created_at->translatedFormat('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2.5 pt-2 sm:pt-0 border-t sm:border-t-0 border-[#E0E7DC] flex-wrap justify-between sm:justify-end">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-[#526057] font-medium shrink-0">Status:</span>
                    <x-status-badge :status="$registration->status" size="sm" />
                </div>

                {{-- Tombol Ajukan Pembatalan --}}
                @if(!in_array($registration->status, [\App\Models\Registration::STATUS_DIBATALKAN, \App\Models\Registration::STATUS_SELESAI]))
                    @if($registration->hasPendingFullCancellation())
                        <span class="inline-flex items-center gap-1.5 h-10 px-3.5 rounded-xl text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                            <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                            <span>Menunggu Validasi Batal</span>
                        </span>
                    @else
                        <button type="button" @click="cancelModal = true" 
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-xl text-xs sm:text-sm font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition-all shadow-2xs cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span>Ajukan Pembatalan</span>
                        </button>
                    @endif
                @endif
            </div>
        </div>

        {{-- ═══════ BANNER PENGAJUAN PEMBATALAN (JIKA PENDING) ═══════ --}}
        @if($registration->hasPendingFullCancellation())
            @php
                $pendingFull = $registration->cancellations->where('registration_member_id', null)->where('status', 'pending')->first();
            @endphp
            <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-amber-900 shadow-xs">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 border border-amber-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    </div>
                    <div class="space-y-1">
                        <h4 class="font-bold text-sm sm:text-base text-amber-950">Pengajuan Pembatalan Seluruh Booking: Menunggu Persetujuan Admin</h4>
                        <p class="text-xs sm:text-sm text-amber-800 leading-relaxed">
                            Anda telah mengajukan pembatalan untuk <strong>seluruh booking</strong> ini pada {{ $pendingFull && $pendingFull->requested_at ? $pendingFull->requested_at->translatedFormat('d M Y, H:i') : '' }} WIB. Pengajuan bersifat <em>read-only</em> dan estimasi pengembalian dana akan diputuskan oleh Admin PT. Zein Internasional.
                        </p>
                        @if($pendingFull && $pendingFull->reason)
                            <div class="mt-2 p-2.5 rounded-xl bg-amber-100/70 border border-amber-300 text-xs text-amber-950">
                                <strong>Alasan yang Diajukan:</strong> {{ $pendingFull->reason }}
                            </div>
                        @endif
                    </div>
                </div>
                <span class="self-start sm:self-center px-3 py-1.5 rounded-full text-xs font-bold bg-amber-200/90 text-amber-900 shrink-0 border border-amber-300">
                    Menunggu Validasi
                </span>
            </div>
        @elseif($registration->cancellations->whereNotNull('registration_member_id')->where('status', 'pending')->count() > 0)
            <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-3.5 text-amber-900 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 border border-amber-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
                <div class="space-y-0.5">
                    <h4 class="font-bold text-sm sm:text-base text-amber-950">Pengajuan Pembatalan Sebagian Jamaah Sedang Diproses</h4>
                    <p class="text-xs sm:text-sm text-amber-800 leading-relaxed">
                        Terdapat pengajuan pembatalan untuk anggota jamaah: 
                        <strong>{{ $registration->cancellations->whereNotNull('registration_member_id')->where('status', 'pending')->map(fn($c) => $c->member?->name)->filter()->join(', ') }}</strong>.
                        Status booking tetap aktif untuk anggota jamaah lainnya.
                    </p>
                </div>
            </div>
        @endif

        {{-- ═══════ STEPPER / PROGRES PENDAFTARAN ═══════ --}}
        @php
            $currentStep = (int) $registration->step_number;
            $progressPercent = (int) $registration->progress_percentage;
            $steps = [
                1 => ['title' => 'Verifikasi Berkas', 'desc' => 'Pemeriksaan KTP & KK'],
                2 => ['title' => 'Pembayaran DP', 'desc' => 'Unggah bukti transfer DP'],
                3 => ['title' => 'Verifikasi DP', 'desc' => 'Admin mengecek mutasi'],
                4 => ['title' => 'Jamaah Resmi', 'desc' => 'Nomor porsi diterbitkan'],
                5 => ['title' => 'Cicilan & Pelunasan', 'desc' => 'Pembayaran bertahap'],
                6 => ['title' => 'Lunas', 'desc' => 'Seluruh tagihan terbayar'],
                7 => ['title' => 'Dokumen Akhir', 'desc' => 'Paspor, Vaksin, Foto Visa'],
                8 => ['title' => 'Siap Berangkat', 'desc' => 'Manasik & pembagian koper'],
                9 => ['title' => 'Ibadah Selesai', 'desc' => 'Kepulangan ke tanah air'],
            ];
        @endphp
        <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E0E7DC]">
                <div class="space-y-0.5">
                    <h3 class="text-base sm:text-lg font-bold text-[#12271E]">Progres Persiapan Ibadah</h3>
                    <p class="text-xs text-[#526057]">
                        Tahap saat ini: <strong class="text-[#1B3B2B]">Langkah {{ $currentStep }} dari {{ \App\Models\Registration::TOTAL_STEPS }} — {{ $registration->status_label }}</strong>
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <div class="w-32 bg-[#EFF3EB] h-2.5 rounded-full overflow-hidden border border-[#D5DFD1]">
                        <div class="bg-[#1B3B2B] h-full rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <span class="font-mono text-xs font-bold text-[#1B3B2B]">{{ $progressPercent }}%</span>
                </div>
            </div>

            {{-- Stepper Horizontal (Desktop lg+) --}}
            <div class="hidden lg:grid grid-cols-9 gap-2 relative pt-2">
                <div class="absolute top-6 left-6 right-6 h-0.5 bg-[#E0E7DC] z-0"></div>
                @foreach($steps as $stepIdx => $stepInfo)
                    @php
                        $isPassed = $currentStep > $stepIdx;
                        $isCurrent = $currentStep === $stepIdx;
                        $isDone = $isPassed || ($stepIdx === 9 && $currentStep === 9);
                    @endphp
                    <div class="flex flex-col items-center text-center relative z-10 min-w-0">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all mb-1.5 shrink-0
                                    {{ $isDone ? 'bg-emerald-600 text-white shadow-xs ring-2 ring-white' : ($isCurrent ? 'bg-[#1B3B2B] text-white ring-4 ring-[#EFF3EB] shadow-xs' : 'bg-[#EFF3EB] text-[#526057] border border-[#CCD8C7] ring-2 ring-white') }}">
                            @if($isDone)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            @else
                                {{ $stepIdx }}
                            @endif
                        </div>
                        <span class="text-[11px] font-semibold leading-tight line-clamp-2 px-0.5 {{ $isDone ? 'text-emerald-800 font-bold' : ($isCurrent ? 'text-[#1B3B2B] font-bold' : 'text-[#526057]') }}">
                            {{ $stepInfo['title'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Stepper Compact Horizontal Scroll (Mobile & Tablet) --}}
            <div class="lg:hidden flex items-center gap-2 overflow-x-auto pb-2 pt-1 -mx-4 px-4 sm:mx-0 sm:px-0">
                @foreach($steps as $stepIdx => $stepInfo)
                    @php
                        $isPassed = $currentStep > $stepIdx;
                        $isCurrent = $currentStep === $stepIdx;
                        $isDone = $isPassed || ($stepIdx === 9 && $currentStep === 9);
                    @endphp
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border shrink-0 text-xs {{ $isCurrent ? 'bg-[#1B3B2B] text-white border-[#1B3B2B] shadow-xs font-bold' : ($isDone ? 'bg-emerald-50 text-emerald-800 border-emerald-200 font-medium' : 'bg-[#F8FAF7] text-[#526057] border-[#E0E7DC]') }}">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold {{ $isCurrent ? 'bg-white text-[#1B3B2B]' : ($isDone ? 'bg-emerald-600 text-white' : 'bg-[#EFF3EB] text-[#526057]') }}">
                            @if($isDone)
                                ✓
                            @else
                                {{ $stepIdx }}
                            @endif
                        </span>
                        <span class="whitespace-nowrap">{{ $stepInfo['title'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ═══════ INFORMASI PENANGGUNG JAWAB & PAKET ═══════ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            {{-- Kartu Penanggung Jawab --}}
            <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 sm:p-6 shadow-xs space-y-3.5">
                <div class="flex items-center gap-2 pb-2.5 border-b border-[#E0E7DC]">
                    <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-[#12271E]">Penanggung Jawab (Akun Jamaah)</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                    <div>
                        <span class="text-[#526057] block text-[11px]">Nama Lengkap</span>
                        <strong class="text-[#12271E] block font-semibold text-sm mt-0.5">{{ $registration->user->name }}</strong>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">Email</span>
                        <span class="text-[#12271E] block font-medium mt-0.5 break-all">{{ $registration->user->email }}</span>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">No. WhatsApp</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $registration->user->phone) }}" target="_blank" class="text-emerald-700 font-semibold inline-flex items-center gap-1 mt-0.5 hover:underline">
                            {{ $registration->user->phone }}
                        </a>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">Jumlah Jamaah Terdaftar</span>
                        <strong class="text-[#12271E] block font-semibold mt-0.5">{{ $totalMembers }} Orang</strong>
                    </div>
                </div>
            </div>

            {{-- Kartu Paket Ibadah --}}
            <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 sm:p-6 shadow-xs space-y-3.5">
                <div class="flex items-center gap-2 pb-2.5 border-b border-[#E0E7DC]">
                    <div class="w-8 h-8 rounded-xl bg-[#EFF3EB] text-[#1B3B2B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.333A48.357 48.357 0 0012 9.75c-2.551 0-5.056.2-7.5.583V21"/></svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-[#12271E]">Paket & Keberangkatan</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                    <div>
                        <span class="text-[#526057] block text-[11px]">Paket Umrah/Haji</span>
                        <strong class="text-[#12271E] block font-semibold text-sm mt-0.5">{{ $registration->package->name }}</strong>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">Sub-Paket / Varian</span>
                        <span class="text-[#12271E] block font-semibold mt-0.5">{{ $registration->packageVariant ? $registration->packageVariant->name : 'Reguler (Tanpa Varian)' }}</span>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">Tipe Kamar</span>
                        <span class="text-[#12271E] block font-semibold mt-0.5 capitalize">{{ $registration->room_type }}</span>
                    </div>
                    <div>
                        <span class="text-[#526057] block text-[11px]">Jadwal Keberangkatan</span>
                        <strong class="text-[#12271E] block font-semibold mt-0.5">
                            {{ $registration->package->departure_date ? $registration->package->departure_date->translatedFormat('d M Y') : 'Menunggu Jadwal' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════ CHECKLIST DOKUMEN JAMAAH (LENGKAP & RE-UPLOADABLE) ═══════ --}}
        @if(isset($documentsSummary))
            @include('jamaah.partials.dokumen-saya', [
                'registration' => $registration,
                'documentsSummary' => $documentsSummary
            ])
        @endif

        {{-- ═══════ RINGKASAN PEMBAYARAN ═══════ --}}
        <div class="bg-white rounded-2xl border border-[#E0E7DC] p-4 sm:p-6 shadow-xs space-y-4">
            @php
                $agenInvoice = $registration->invoice;
                $agenRemaining = $agenInvoice ? (float) $agenInvoice->remaining_balance : (float) $registration->calculateOfficialTotalPrice();
            @endphp
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#E0E7DC]">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-[#12271E]">Ringkasan Pembayaran</h3>
                    <p class="text-xs text-[#526057]">Status tagihan dan riwayat transaksi pendaftaran ini.</p>
                </div>
                @if($agenRemaining > 0 && !in_array($registration->status, [\App\Models\Registration::STATUS_DIBATALKAN, \App\Models\Registration::STATUS_SELESAI]))
                    <a href="{{ route('agen.bookings.payment.create', $registration) }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#1B3B2B] hover:bg-[#12271E] transition-all shadow-2xs w-full sm:w-auto cursor-pointer">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
                        <span>Catat Pembayaran (Unggah Bukti)</span>
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                <div class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E0E7DC]">
                    <span class="text-xs text-[#526057] block font-medium">Total Biaya Paket</span>
                    <strong class="text-base sm:text-lg text-[#12271E] block font-mono font-bold mt-1">
                        Rp {{ number_format($registration->invoice->total_price ?? 0, 0, ',', '.') }}
                    </strong>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200">
                    <span class="text-xs text-emerald-800 block font-medium">Total Terbayar</span>
                    <strong class="text-base sm:text-lg text-emerald-700 block font-mono font-bold mt-1">
                        Rp {{ number_format($registration->invoice->total_paid ?? 0, 0, ',', '.') }}
                    </strong>
                </div>
                <div class="p-4 rounded-xl bg-red-50/50 border border-red-200">
                    <span class="text-xs text-red-800 block font-medium">Sisa Tagihan</span>
                    <strong class="text-base sm:text-lg text-red-700 block font-mono font-bold mt-1">
                        Rp {{ number_format($registration->invoice->remaining_balance ?? 0, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
            
            <div class="pt-3 border-t border-[#E0E7DC]">
                <h4 class="font-bold text-xs sm:text-sm mb-3 text-[#12271E]">Riwayat Pembayaran</h4>
                @if($registration->payments && $registration->payments->count() > 0)
                    <div class="space-y-2.5">
                        @foreach($registration->payments as $payment)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs p-3.5 bg-[#F8FAF7] rounded-xl border border-[#E0E7DC] gap-2.5">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-[#12271E] text-xs sm:text-sm">{{ $payment->type_label }}</span>
                                        @if($payment->receipt_number)
                                            <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-white text-[#1B3B2B] border border-[#CCD8C7]">
                                                {{ $payment->receipt_number }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-[#526057] block text-[11px] mt-0.5">
                                        {{ $payment->created_at->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-3 pt-2 sm:pt-0 border-t sm:border-t-0 border-[#E0E7DC]/60">
                                    <span class="font-mono font-bold text-sm sm:text-base text-[#1B3B2B]">{{ $payment->amount_formatted }}</span>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $payment->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($payment->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $payment->status_label }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-[#526057] bg-[#F8FAF7] rounded-xl border border-dashed border-[#CCD8C7]">
                        Belum ada riwayat pembayaran yang tercatat untuk booking ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- ═══════ MODAL AJUKAN PEMBATALAN (FIXED VIEWPORT OVERLAY) ═══════ --}}
        <template x-teleport="body">
            <div x-show="cancelModal" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                 @keydown.escape.window="cancelModal = false"
                 style="display: none;"
                 role="dialog"
                 aria-modal="true">
                
                {{-- Backdrop --}}
                <div x-show="cancelModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-[#122B1F]/60 backdrop-blur-xs transition-opacity"
                     @click="cancelModal = false"></div>

                {{-- Modal Dialog --}}
                <div x-show="cancelModal"
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-5 shadow-2xl border border-[#E0E7DC] z-10 my-auto max-h-[90vh] overflow-y-auto"
                     @click.outside="cancelModal = false">

                    <div class="flex items-center justify-between pb-3 border-b border-[#E0E7DC]">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-[#12271E]">Ajukan Pembatalan Booking</h3>
                                <p class="text-xs text-[#526057]">Nomor Booking: {{ $registration->registration_number }}</p>
                            </div>
                        </div>
                        <button type="button" @click="cancelModal = false" class="text-[#526057] hover:text-[#12271E] p-1 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                        <span class="font-bold">Ketentuan Pengajuan:</span>
                        Pengajuan pembatalan akan diverifikasi oleh Admin. Estimasi potongan biaya dan nominal pengembalian dana (refund) akan dihitung otomatis oleh tim Admin sesuai kebijakan <em>refund policies</em> yang berlaku saat persetujuan.
                    </div>

                    <form action="{{ route('agen.bookings.cancel', $registration) }}" method="POST" class="space-y-4"
                          @submit="if(cancellationType === 'partial' && !selectedMember){ alert('Silakan pilih salah satu anggota jamaah yang ingin dibatalkan.'); $event.preventDefault(); return false; } if(!confirm('Apakah Anda yakin ingin mengajukan pembatalan ini? Pengajuan yang sudah dikirim tidak dapat diubah kembali sampai diputuskan oleh Admin.')){ $event.preventDefault(); return false; }">
                        @csrf

                        {{-- Pilihan Cakupan Pembatalan --}}
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-[#12271E] uppercase tracking-wider">
                                Pilihan Cakupan Pembatalan <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <label class="relative flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition-all"
                                       :class="cancellationType === 'full' ? 'bg-[#EFF3EB] border-[#1B3B2B] ring-2 ring-[#1B3B2B]/20 text-[#1B3B2B]' : 'bg-white border-[#E0E7DC] hover:bg-[#F8FAF7] text-[#526057]'">
                                    <input type="radio" name="cancellation_type" value="full" x-model="cancellationType" class="mt-0.5 text-[#1B3B2B] focus:ring-[#1B3B2B]">
                                    <div class="text-xs">
                                        <span class="font-bold block text-[#12271E]">Seluruh Booking</span>
                                        <span class="text-[11px] leading-snug mt-0.5 block text-[#526057]">Batalkan pendaftaran beserta semua jamaah ({{ $registration->members->count() }} orang)</span>
                                    </div>
                                </label>

                                <label class="relative flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition-all"
                                       :class="cancellationType === 'partial' ? 'bg-[#EFF3EB] border-[#1B3B2B] ring-2 ring-[#1B3B2B]/20 text-[#1B3B2B]' : 'bg-white border-[#E0E7DC] hover:bg-[#F8FAF7] text-[#526057]'">
                                    <input type="radio" name="cancellation_type" value="partial" x-model="cancellationType" class="mt-0.5 text-[#1B3B2B] focus:ring-[#1B3B2B]">
                                    <div class="text-xs">
                                        <span class="font-bold block text-[#12271E]">Jamaah Tertentu</span>
                                        <span class="text-[11px] leading-snug mt-0.5 block text-[#526057]">Hanya batalkan 1 (satu) jamaah spesifik dalam booking</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Dropdown Pilih Jamaah (hanya tampil jika partial) --}}
                        <div x-show="cancellationType === 'partial'" x-transition class="space-y-1.5">
                            <label for="registration_member_id" class="block text-xs font-bold text-[#12271E] uppercase tracking-wider">
                                Pilih Anggota Jamaah <span class="text-red-500">*</span>
                            </label>
                            <select id="registration_member_id" name="registration_member_id" x-model="selectedMember"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-[#E0E7DC] text-xs sm:text-sm text-[#12271E] bg-white focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B]">
                                <option value="">-- Pilih Jamaah yang Dibatalkan --</option>
                                @foreach($registration->members as $m)
                                    @php
                                        $isPendingCancel = $m->hasPendingCancellation();
                                        $isAlreadyCancelled = $m->isCancelled();
                                    @endphp
                                    <option value="{{ $m->id }}" {{ ($isPendingCancel || $isAlreadyCancelled) ? 'disabled' : '' }}>
                                        {{ $m->name }} (NIK: {{ $m->nik }})
                                        @if($isPendingCancel)
                                            — [Sedang Menunggu Verifikasi Pembatalan]
                                        @elseif($isAlreadyCancelled)
                                            — [Sudah Dibatalkan]
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Alasan Pembatalan --}}
                        <div class="space-y-1.5">
                            <label for="cancellation_reason" class="block text-xs font-bold text-[#12271E] uppercase tracking-wider">
                                Alasan Pembatalan <span class="text-red-500">*</span>
                            </label>
                            <textarea id="cancellation_reason" name="reason" rows="3" required minlength="5" maxlength="1000"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-[#E0E7DC] text-xs sm:text-sm text-[#12271E] placeholder-[#526057]/50 focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B]"
                                      placeholder="Tuliskan alasan pembatalan secara jelas (minimal 5 karakter)..."></textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E0E7DC]">
                            <button type="button" @click="cancelModal = false"
                                    class="px-4 py-2.5 rounded-xl border border-[#E0E7DC] text-xs font-semibold text-[#526057] hover:bg-[#EFF3EB] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 active:scale-[0.98] text-white text-xs font-bold shadow-xs transition-all cursor-pointer">
                                Kirim Pengajuan Pembatalan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
</x-layouts.admin>
