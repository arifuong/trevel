@php
    $invoice = $registration->invoice;
    $totalPrice = $invoice ? (float) $invoice->total_price : (float) $registration->calculateOfficialTotalPrice();
    $totalPaid = $invoice ? (float) $invoice->total_paid : (float) $registration->payments()->where('status', \App\Models\Payment::STATUS_DISETUJUI)->sum('amount');
    $remainingBalance = max(0, $totalPrice - $totalPaid);
    $hasActiveDp = \App\Models\Payment::hasActiveDp($registration->id);
    $dpPercentage = $registration->getDpPercentage();
    $calculatedDp = $registration->calculateDpAmount();
    $recommendedDp = min($calculatedDp, (int) $remainingBalance);
    $defaultType = !$hasActiveDp ? 'dp' : 'pelunasan';
    $defaultAmount = $defaultType === 'dp' ? $recommendedDp : (int) $remainingBalance;
@endphp

<template x-teleport="body">
    <div x-show="paymentModal" 
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
         @keydown.escape.window="paymentModal = false"
         role="dialog"
         aria-modal="true">
        
        {{-- Backdrop --}}
        <div x-show="paymentModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity"
             @click="paymentModal = false"></div>

        {{-- Modal Card --}}
        <div x-show="paymentModal"
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             class="relative bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-border z-10 my-auto overflow-hidden"
             @click.outside="paymentModal = false">
            
            {{-- Modal Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0 font-bold">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-ink">Catat Pembayaran Langsung</h3>
                        <p class="text-xs text-text-body">Pencatatan langsung terverifikasi oleh Admin kantor.</p>
                    </div>
                </div>
                <button type="button" @click="paymentModal = false" class="p-1 rounded-lg text-text-body hover:bg-sage cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Ringkasan Tagihan Singkat --}}
            <div class="grid grid-cols-3 gap-2.5 my-4 bg-paper p-3 rounded-xl border border-border text-center text-xs">
                <div>
                    <span class="text-[10px] text-text-body block font-medium">Total Biaya</span>
                    <strong class="text-ink block mt-0.5">Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span class="text-[10px] text-text-body block font-medium">Sudah Dibayar</span>
                    <strong class="text-status-success block mt-0.5">Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span class="text-[10px] text-text-body block font-medium">Sisa Tagihan</span>
                    <strong class="text-status-danger block mt-0.5">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong>
                </div>
            </div>

            <form action="{{ route('admin.registrations.payments.store', $registration) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  @submit="submitting = true"
                  x-data="{
                      submitting: false,
                      paymentType: '{{ $defaultType }}',
                      paymentMethod: 'transfer',
                      amount: '{{ $defaultAmount }}',
                      dpAmount: '{{ $recommendedDp }}',
                      remainingBalance: '{{ (int) $remainingBalance }}',
                      setPaymentType(type) {
                          this.paymentType = type;
                          if (type === 'dp') {
                              this.amount = this.dpAmount;
                          } else {
                              this.amount = this.remainingBalance;
                          }
                      }
                  }"
                  class="space-y-4 text-xs sm:text-sm">
                @csrf

                {{-- Jenis Pembayaran --}}
                <div>
                    <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                        Jenis Pembayaran <span class="text-status-danger">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        @if(!$hasActiveDp)
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-border cursor-pointer hover:bg-paper transition-all">
                            <input type="radio" name="type" value="dp" 
                                   x-model="paymentType"
                                   @change="setPaymentType('dp')"
                                   class="text-primary focus:ring-primary">
                            <span class="font-bold text-ink text-xs">Uang Muka (DP)</span>
                        </label>
                        @else
                        <div class="flex items-center gap-2 p-2.5 rounded-xl border border-border bg-paper/60">
                            <span class="font-bold text-text-body text-xs">DP sudah tercatat (menunggu verifikasi / disetujui)</span>
                        </div>
                        @endif
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-border cursor-pointer hover:bg-paper transition-all">
                            <input type="radio" name="type" value="pelunasan" 
                                   x-model="paymentType"
                                   @change="setPaymentType('pelunasan')"
                                   class="text-primary focus:ring-primary">
                            <span class="font-bold text-ink text-xs">Pelunasan / Cicilan</span>
                        </label>
                    </div>
                </div>

                {{-- Nominal Pembayaran --}}
                <div>
                    <label for="admin_payment_method" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-text-muted">Metode Pembayaran <span class="text-status-danger">*</span></label>
                    <select id="admin_payment_method" name="payment_method" x-model="paymentMethod" required class="w-full rounded-xl border border-border p-3 text-xs">
                        <option value="transfer">Transfer (unggah bukti)</option>
                        <option value="cash">Tunai (kwitansi sistem)</option>
                    </select>
                </div>

                {{-- Nominal Pembayaran --}}
                <div>
                    <x-currency-input 
                        id="admin_amount"
                        name="amount"
                        :label="'Nominal Pembayaran (Rp)'"
                        :required="true"
                        :min="1000"
                        :max="(int) $remainingBalance"
                        :value="$defaultAmount"
                        :model="'amount'"
                        placeholder="Contoh: 5.000.000"
                    />
                    <div class="mt-1">
                        <p x-show="paymentType === 'dp'" class="text-[10px] sm:text-[11px] text-text-body leading-relaxed">
                            Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Anda dapat mengubah nominal ini jika berbeda dengan jumlah yang dibayarkan.
                        </p>
                        <p x-show="paymentType !== 'dp'" x-cloak class="text-[10px] sm:text-[11px] text-text-body">
                            Maksimal: Rp {{ number_format($remainingBalance, 0, ',', '.') }} (Sisa Tagihan)
                        </p>
                    </div>
                </div>


                {{-- Bukti Pembayaran (File Struk / Nota Fisik) --}}
                <div x-show="paymentMethod === 'transfer'">
                    <label for="admin_proof_file" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                        Upload Bukti Transfer <span class="text-status-danger">*</span>
                    </label>
                    <x-file-input max-size-kb="10240" label="Pilih Bukti Pembayaran" input-label="Bukti Pembayaran" error-key="proof_file" id="admin_proof_file" 
                           name="proof_file" 
                           x-bind:required="paymentMethod === 'transfer'"
                           accept="image/jpeg,image/png,image/webp,application/pdf" />
                    <p class="text-[10px] text-text-body mt-1">Untuk pembayaran tunai, kwitansi dibuat otomatis oleh sistem. Transfer wajib menyertakan bukti (maks. 10MB).</p>
                </div>

                <div class="p-3 rounded-xl bg-status-success-bg border border-status-success-border text-status-success text-[11px] leading-relaxed">
                    <strong class="font-bold">Info:</strong> Pembayaran yang dicatat Admin akan otomatis berstatus <strong>Terverifikasi</strong>. Total terbayar dan kwitansi resmi akan otomatis terupdate.
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-border">
                    <button type="button" 
                            @click="paymentModal = false"
                            class="px-4 py-2.5 text-xs font-semibold rounded-xl border border-border-strong text-text-body hover:bg-paper transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            :disabled="submitting"
                            :class="submitting ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'"
                            class="inline-flex items-center gap-1.5 px-5 py-2.5 text-xs font-bold rounded-xl bg-status-success hover:bg-status-success text-white shadow-xs transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span x-show="!submitting">Simpan & Verifikasi Langsung</span>
                        <span x-show="submitting" x-cloak>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
