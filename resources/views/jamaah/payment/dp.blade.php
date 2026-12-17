<x-layouts.jamaah :title="'Pembayaran Uang Muka (DP) — PT. Zein Internasional'">

    <section class="py-6 md:py-10 min-h-[calc(100vh-140px)]">
        <div class="max-w-6xl mx-auto px-4 md:px-6 lg:px-8 space-y-6 md:space-y-8">

            {{-- Breadcrumb / Header --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-2 border-b border-border/60" style="animation: fadeSlideUp 0.4s ease both">
                <div class="min-w-0">
                    <h1 class="text-xl md:text-3xl font-bold text-ink tracking-tight">Pembayaran Uang Muka (DP)</h1>
                    <p class="text-sm md:text-sm text-text-body mt-1">Lakukan transfer ke rekening resmi PT. Zein Internasional dan unggah bukti transfer Anda.</p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('jamaah.my-registration') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-ink bg-white border border-border hover:border-primary hover:bg-sage/50 transition-all shadow-2xs">
                        <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        <span>Pendaftaran Saya</span>
                    </a>
                </div>
            </div>

            {{-- Flash Errors --}}
            @if($errors->any())
                <div class="p-4 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs sm:text-sm text-status-danger shadow-2xs">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <span>Terdapat kendala pada formulir:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 pl-1 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-start">
                
                {{-- Kolom Kiri: Form Upload Bukti (7 Kolom) --}}
                <div class="lg:col-span-7 space-y-6 min-w-0">

                    {{-- Card Alasan Penolakan Jika Ada --}}
                    @if(isset($lastRejectedDp) && $lastRejectedDp)
                        <div class="p-5 rounded-2xl bg-status-danger-bg border border-status-danger-border text-xs text-status-danger space-y-3 shadow-2xs" style="animation: fadeSlideUp 0.4s ease 0.05s both">
                            <div class="flex items-center gap-2 text-status-danger font-bold text-sm">
                                <svg class="w-5 h-5 text-status-danger shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                <span>⚠ Pembayaran DP Sebelumnya Ditolak</span>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-white border border-status-danger-border space-y-1 shadow-2xs">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan dari Admin:</span>
                                <p class="text-xs text-ink font-medium leading-relaxed">{{ $lastRejectedDp->rejection_reason }}</p>
                                @if($lastRejectedDp->rejected_at)
                                    <span class="text-[10px] text-status-danger/80 block mt-0.5">{{ $lastRejectedDp->rejected_at->translatedFormat('d F Y, H:i') }} WIB</span>
                                @endif
                            </div>
                            <p class="text-status-danger font-medium leading-relaxed">
                                Silakan perbaiki pembayaran Anda dan unggah bukti transfer yang baru dan valid di bawah ini.
                            </p>
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.1s both">
                        <h2 class="text-base md:text-lg font-bold text-ink mb-4 pb-3 border-b border-border">
                            Unggah Bukti Pembayaran DP
                        </h2>

                        <form method="POST" action="{{ route('jamaah.payment.dp.store') }}" enctype="multipart/form-data" class="space-y-5"
                              x-data="{ submitting: false }"
                              @submit="submitting = true">
                            @csrf

                            {{-- Nominal Pembayaran --}}
                            @php
                                $dpPercentage = $registration->getDpPercentage();
                                $totalPrice = $totalPrice ?? ($registration->invoice && (float)$registration->invoice->total_price > 0 ? (float)$registration->invoice->total_price : (float)$registration->calculateOfficialTotalPrice());
                            @endphp
                            <div>
                                <x-currency-input 
                                    id="amount"
                                    name="amount"
                                    :label="'Nominal Pembayaran DP (Rp)'"
                                    :required="true"
                                    :min="1000"
                                    :value="old('amount', $recommendedDp)"
                                    placeholder="Contoh: 5.000.000"
                                />
                                <p class="text-[11px] text-text-body mt-1.5 leading-relaxed">
                                    Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Anda dapat mengubah nominal ini jika berbeda dengan jumlah yang dibayarkan.
                                </p>
                            </div>

                            {{-- Upload Bukti Transfer --}}
                            <div>
                                <label for="proof_file" class="block text-[11px] font-bold text-text-muted uppercase tracking-wider mb-1.5">
                                    Unggah Bukti Transfer Bank <span class="text-status-danger">*</span>
                                </label>
                                <x-file-input max-size-kb="10240" label="Pilih Bukti Pembayaran" input-label="Bukti Pembayaran" error-key="proof_file" id="proof_file" name="proof_file" required accept=".jpg,.jpeg,.png,.webp,.pdf" />
                                <p class="text-[10px] text-text-body mt-1">Format: JPG, JPEG, PNG, WEBP, atau PDF (Maksimal 10 MB). Pastikan tanggal transfer, nomor rekening tujuan, dan nominal terlihat jelas.</p>
                            </div>

                            {{-- Submit Button --}}
                            <div class="pt-3 border-t border-border">
                                <button type="submit" 
                                        :disabled="submitting"
                                        :class="submitting ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'"
                                        class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm font-bold text-white bg-primary hover:bg-primary-hover active:scale-[0.98] transition-all shadow-md">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
                                    <span x-show="!submitting">Kirim Bukti Pembayaran DP</span>
                                    <span x-show="submitting" x-cloak>Mengirim...</span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- Kolom Kanan: Rekening Tujuan & Ringkasan (5 Kolom) --}}
                <div class="lg:col-span-5 space-y-6 min-w-0">
                    
                    {{-- Rekening Resmi --}}
                    <div class="bg-white rounded-2xl border border-border p-4 md:p-7 shadow-xs" style="animation: fadeSlideUp 0.4s ease 0.15s both">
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

                        <div class="mt-4 p-3.5 rounded-2xl bg-sage border border-border-strong text-xs text-text-body space-y-1">
                            <p class="font-bold text-ink">💡 Petunjuk Pembayaran:</p>
                            <p class="leading-relaxed text-[11.5px]">Tuliskan nama pemesan akun pada berita transfer untuk mempercepat proses verifikasi oleh tim kami.</p>
                        </div>
                    </div>

                    {{-- Bantuan WhatsApp --}}
                    <div class="bg-white rounded-2xl border border-border p-4 md:p-6 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div class="min-w-0">
                            <span class="text-xs font-bold text-ink block">Mengalami Kendala Transfer?</span>
                            <span class="text-[11px] text-text-body">Konsultasikan bersama tim kami</span>
                        </div>
                        <a href="https://wa.me/6281222222562?text=Assalamu%27alaikum,%20saya%20butuh%20panduan%20transfer%20DP" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-primary hover:bg-primary-hover transition-colors shrink-0 shadow-2xs">
                            Chat CS
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

</x-layouts.jamaah>
