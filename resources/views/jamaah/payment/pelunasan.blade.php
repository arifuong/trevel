<x-layouts.jamaah :title="'Setor Pelunasan / Tabungan Umrah — PT. Zein Internasional'">

    <section class="py-6 md:py-10 min-h-[calc(100vh-140px)]">
        <div class="max-w-4xl mx-auto px-4 md:px-6 lg:px-8">

            {{-- Tombol Kembali Mengambang (Sticky Top-Left saat scroll) --}}
            <div class="sticky top-20 z-30 flex justify-start mb-4 pointer-events-none">
                <a href="{{ route('jamaah.my-registration') }}" class="pointer-events-auto inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-semibold text-ink bg-white/95 backdrop-blur-md border border-border hover:border-primary transition-all shadow-md">
                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    <span>Kembali ke Pendaftaran Saya</span>
                </a>
            </div>

            {{-- Breadcrumb / Header --}}
            <div class="mb-8" style="animation: fadeSlideUp 0.4s ease both">
                <h1 class="text-xl md:text-3xl font-bold text-ink tracking-tight">Setor Pelunasan / Tabungan Umrah</h1>
                <p class="text-sm text-text-body mt-1">Setor cicilan pelunasan secara bertahap dengan nominal bebas kapan saja sesuai kemampuan Anda.</p>
            </div>

            {{-- Flash Messages --}}
            @if($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs sm:text-sm text-status-danger shadow-xs">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        Terdapat kendala pada formulir:
                    </div>
                    <ul class="list-disc list-inside space-y-1 pl-1 text-[11px] sm:text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $totalPrice = (float) ($registration->invoice->total_price ?? 0);
                $totalPaid = (float) ($registration->invoice->total_paid ?? 0);
                $remainingBalance = (float) ($registration->invoice->remaining_balance ?? 0);
                $percentage = $totalPrice > 0 ? min(100, round(($totalPaid / $totalPrice) * 100)) : 0;
            @endphp

            {{-- Progress Card --}}
            <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs mb-6 md:mb-8" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                    <div>
                        <span class="text-[10px] uppercase font-bold tracking-wider text-text-muted block">Progres Pembayaran Paket</span>
                        <h2 class="text-base md:text-xl font-bold text-ink">{{ $registration->package->name }}</h2>
                    </div>
                    <div class="text-left md:text-right">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-text-muted block">Sisa Pembayaran</span>
                        <span class="text-xl md:text-2xl font-bold text-primary break-words">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="space-y-2">
                    <div class="w-full bg-sage h-3 rounded-full overflow-hidden">
                        <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="flex justify-between text-xs text-text-body">
                        <span>Sudah Dibayar: <strong class="text-status-success">Rp {{ number_format($totalPaid, 0, ',', '.') }} ({{ $percentage }}%)</strong></span>
                        <span>Total Biaya: <strong>Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" x-data="{ amount: '' }">
                
                {{-- Kolom Kiri: Form Setor Pelunasan (7 Kolom) --}}
                <div class="lg:col-span-7 space-y-6">

                    {{-- Card Alasan Penolakan Jika Ada --}}
                    @if(isset($lastRejectedPelunasan) && $lastRejectedPelunasan)
                        <div class="p-5 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger space-y-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                            <div class="flex items-center gap-2 text-status-danger font-bold text-sm">
                                <svg class="w-5 h-5 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                <span>⚠ Setoran Pelunasan Sebelumnya Ditolak</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-white border border-status-danger-border space-y-1 shadow-2xs">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan dari Admin:</span>
                                <p class="text-xs text-ink font-medium leading-relaxed">{{ $lastRejectedPelunasan->rejection_reason }}</p>
                                @if($lastRejectedPelunasan->rejected_at)
                                    <span class="text-[10px] text-status-danger/80 block mt-0.5">{{ $lastRejectedPelunasan->rejected_at->translatedFormat('d F Y, H:i') }} WIB</span>
                                @endif
                            </div>
                            <p class="text-status-danger font-medium leading-relaxed">
                                Silakan perbaiki nominal atau bukti transfer dan kirimkan kembali di bawah ini.
                            </p>
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                        <h3 class="text-base sm:text-lg font-bold text-ink mb-4 pb-3 border-b border-border">
                            Unggah Bukti Setoran Pelunasan
                        </h3>

                        <form method="POST" action="{{ route('jamaah.payment.pelunasan.store') }}" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            {{-- Nominal Transfer --}}
                            <div>
                                <label for="amount" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                    Nominal Transfer (Rp) <span class="text-status-danger">* (Nominal Bebas)</span>
                                </label>
                                <x-currency-input 
                                    id="amount"
                                    name="amount"
                                    :required="true"
                                    :min="100000"
                                    :max="$remainingBalance"
                                    placeholder="Contoh: 5.000.000"
                                    model="amount"
                                />
                                <p class="text-[11px] text-text-body mt-1">
                                    Minimal setoran Rp 100.000 &bull; Maksimal Rp {{ number_format($remainingBalance, 0, ',', '.') }}
                                </p>

                                {{-- Pilihan Cepat Nominal --}}
                                <div class="flex flex-wrap gap-2 mt-3">
                                    <button type="button" @click="amount = 2000000" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-sage text-primary hover:bg-border transition-colors cursor-pointer">
                                        + Rp 2 Jt
                                    </button>
                                    <button type="button" @click="amount = 5000000" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-sage text-primary hover:bg-border transition-colors cursor-pointer">
                                        + Rp 5 Jt
                                    </button>
                                    <button type="button" @click="amount = 10000000" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-sage text-primary hover:bg-border transition-colors cursor-pointer">
                                        + Rp 10 Jt
                                    </button>
                                    <button type="button" @click="amount = {{ $remainingBalance }}" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-status-success-bg text-status-success hover:bg-status-success transition-colors cursor-pointer">
                                        Lunasi Semua
                                    </button>
                                </div>
                            </div>

                            {{-- Upload Bukti Transfer --}}
                            <div>
                                <label for="proof_file" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                    Unggah Bukti Transfer Bank <span class="text-status-danger">*</span>
                                </label>
                                <x-file-input max-size-kb="10240" label="Pilih Bukti Pembayaran" input-label="Bukti Pembayaran" error-key="proof_file" id="proof_file" name="proof_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                <p class="text-[10px] text-text-body mt-1">Format: JPG, JPEG, PNG, WEBP, atau PDF (Maksimal 10 MB). Pastikan struk atau bukti transfer terbaca jelas.</p>
                            </div>

                            {{-- Submit Button --}}
                            <div class="pt-4 border-t border-border">
                                <button type="submit" 
                                        class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-semibold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-sm cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Kirim Bukti Pembayaran</span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- Kolom Kanan: Rekening Tujuan & Info (5 Kolom) --}}
                <div class="lg:col-span-5 space-y-6">
                    
                    {{-- Rekening Resmi --}}
                    <div class="bg-white rounded-2xl border border-border p-6 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.15s both">
                        <span class="text-[10px] uppercase font-bold tracking-wider text-text-muted block mb-1">Rekening Resmi Pembayaran</span>
                        <h3 class="text-base font-bold text-ink mb-4 pb-2 border-b border-border">
                            PT. Zein Internasional Travel
                        </h3>

                        <div class="space-y-3.5">
                            
                            {{-- Bank Mandiri --}}
<div class="p-3.5 rounded-xl border border-status-success-border bg-status-success-bg/50">
    <div class="flex items-center justify-between mb-1">
        <span class="text-xs font-bold text-status-success">Bank Mandiri</span>
        <span class="text-[10px] font-semibold bg-status-success-bg text-status-success px-2 py-0.5 rounded-full">
            Mandiri
        </span>
    </div>

    <div class="flex items-center justify-between mt-2 gap-3">
        <div class="flex items-center gap-2">
            <span
                id="mandiri-account"
                class="font-mono text-sm md:text-base font-bold text-ink"
            >
                1320025416463
            </span>

            <button
                type="button"
                onclick="copyBankAccount('1320025416463', this)"
                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white border border-status-success-border text-status-success hover:bg-status-success-bg transition text-xs font-semibold"
                title="Salin nomor rekening"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-3.5 h-3.5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Copy</span>
            </button>
        </div>

        <span class="text-[11px] text-text-body text-right">
            a.n. PT Zein Internasional
        </span>
    </div>
</div>

<script>
    function copyBankAccount(accountNumber, button) {
        navigator.clipboard.writeText(accountNumber).then(() => {
            const originalHTML = button.innerHTML;

            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-3.5 h-3.5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 13l4 4L19 7" />
                </svg>
                <span>Tersalin</span>
            `;

            button.classList.add('bg-status-success-bg');

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.classList.remove('bg-status-success-bg');
            }, 2000);
        });
    }
</script>


                        </div>

                        <div class="mt-4 p-3 rounded-xl bg-sage border border-border text-[11px] text-text-body space-y-1">
                            <p class="font-bold text-ink">💡 Fitur Tabungan Umrah Bebas:</p>
                            <p>Anda dapat melakukan setoran berulang kali tanpa batas frekuensi hingga saldo mencapai lunas sebelum batas waktu keberangkatan.</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

</x-layouts.jamaah>
