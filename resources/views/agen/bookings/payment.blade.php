<x-layouts.admin :title="'Unggah Bukti Pembayaran ' . $registration->registration_number . ' — Agen'">

    <div class="max-w-[900px] mx-auto w-full space-y-6 pb-12">
        
        {{-- Header & Back --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('agen.bookings.show', $registration) }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-text-body hover:text-ink transition-colors mb-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali ke Detail Booking</span>
                </a>
                <h1 class="text-2xl font-bold text-ink tracking-tight">
                    Catat Pembayaran Jamaah
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-1">
                    Unggah bukti pembayaran (DP / Pelunasan) atas nama jamaah yang Anda daftarkan.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-xs font-bold bg-sage text-primary border border-sage-dark">
                    {{ $registration->registration_number }}
                </span>
            </div>
        </div>

        {{-- Ringkasan Booking & Tagihan --}}
        <div class="bg-white rounded-2xl border border-border p-5 sm:p-6 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-text-body">Informasi Pendaftaran</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="bg-paper p-3 rounded-xl border border-border">
                    <span class="text-[10px] text-text-body block font-medium uppercase">Penanggung Jawab</span>
                    <strong class="text-ink text-xs sm:text-sm block mt-0.5 truncate">{{ $registration->members->first()?->name ?? $registration->user?->name ?? 'Jamaah' }}</strong>
                    <span class="text-[11px] text-text-body font-mono">{{ $registration->contact_phone ?? $registration->user?->phone ?? '-' }}</span>
                </div>
                <div class="bg-paper p-3 rounded-xl border border-border">
                    <span class="text-[10px] text-text-body block font-medium uppercase">Paket</span>
                    <strong class="text-ink text-xs sm:text-sm block mt-0.5 truncate">{{ $registration->package->name }}</strong>
                    <span class="text-[11px] text-text-body">{{ $registration->members->count() }} Orang Jamaah</span>
                </div>
                <div class="bg-paper p-3 rounded-xl border border-border">
                    <span class="text-[10px] text-text-body block font-medium uppercase">Sudah Dibayar</span>
                    <strong class="text-status-success text-xs sm:text-sm block mt-0.5">Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                    <span class="text-[11px] text-text-body">dari Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
                <div class="bg-status-danger-bg/60 p-3 rounded-xl border border-status-danger-border">
                    <span class="text-[10px] text-status-danger block font-bold uppercase">Sisa Tagihan</span>
                    <strong class="text-status-danger text-xs sm:text-sm block mt-0.5">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong>
                    <span class="text-[11px] text-status-danger">Batas Maksimal</span>
                </div>
            </div>
        </div>

        @php
            $dpPercentage = $registration->getDpPercentage();
            $defaultType = old('type', !$hasActiveDp ? 'dp' : 'pelunasan');
            $defaultAmount = old('amount', $defaultType === 'dp' ? min($recommendedDp, (int) $remainingBalance) : (int) $remainingBalance);
        @endphp

        {{-- Form Upload Pembayaran --}}
        <div class="bg-white rounded-2xl border border-border p-5 sm:p-6 shadow-xs">
            <form action="{{ route('agen.bookings.payment.store', $registration) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  @submit="submitting = true"
                  x-data="{
                      submitting: false,
                      paymentType: '{{ $defaultType }}',
                      amount: '{{ $defaultAmount }}',
                      dpAmount: '{{ min($recommendedDp, (int) $remainingBalance) }}',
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
                  class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-status-danger-bg border border-status-danger-border text-status-danger text-xs space-y-1">
                        <strong class="font-bold block">Mohon perbaiki kesalahan berikut:</strong>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Pilihan Jenis Pembayaran --}}
                <div>
                    <label class="block text-xs font-bold text-ink uppercase tracking-wider mb-2">
                        Jenis Pembayaran <span class="text-status-danger">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if(!$hasActiveDp)
                        <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-border cursor-pointer hover:bg-paper transition-all has-checked:border-primary has-checked:bg-sage/40">
                            <input type="radio" 
                                   name="type" 
                                   value="dp" 
                                   x-model="paymentType"
                                   @change="setPaymentType('dp')"
                                   {{ $defaultType === 'dp' ? 'checked' : '' }}
                                   class="mt-0.5 text-primary focus:ring-primary">
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-ink block">Uang Muka (DP)</span>
                                <span class="text-[11px] text-text-body block mt-0.5">
                                    Tahap awal pendaftaran (Rekomendasi: Rp {{ number_format($recommendedDp, 0, ',', '.') }})
                                </span>
                            </div>
                        </label>
                        @else
                        <div class="relative flex items-start gap-3 p-3.5 rounded-xl border border-border bg-paper/60">
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-text-body block">Uang Muka (DP)</span>
                                <span class="text-[11px] text-text-body block mt-0.5">
                                    DP sudah tercatat dan sedang menunggu verifikasi atau telah disetujui.
                                </span>
                            </div>
                        </div>
                        @endif
                        <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-border cursor-pointer hover:bg-paper transition-all has-checked:border-primary has-checked:bg-sage/40">
                            <input type="radio" 
                                   name="type" 
                                   value="pelunasan" 
                                   x-model="paymentType"
                                   @change="setPaymentType('pelunasan')"
                                   {{ $defaultType === 'pelunasan' ? 'checked' : '' }}
                                   class="mt-0.5 text-primary focus:ring-primary">
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-ink block">Pelunasan / Cicilan</span>
                                <span class="text-[11px] text-text-body block mt-0.5">
                                    Setoran cicilan berkala atau pelunasan sisa tagihan
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Nominal Pembayaran --}}
                <div>
                    <x-currency-input 
                        id="amount"
                        name="amount"
                        :label="'Nominal Transfer / Setoran (Rp)'"
                        :required="true"
                        :min="1000"
                        :max="(int) $remainingBalance"
                        :value="$defaultAmount"
                        :model="'amount'"
                        placeholder="Contoh: 5.000.000"
                        inputClass="py-3 text-sm sm:text-base"
                    />
                    <div class="mt-1">
                        <p x-show="paymentType === 'dp'" class="text-[10px] sm:text-[11px] text-text-body leading-relaxed">
                            Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Anda dapat mengubah nominal ini jika berbeda dengan jumlah yang dibayarkan.
                        </p>
                        <p x-show="paymentType !== 'dp'" x-cloak class="text-[10px] sm:text-[11px] text-text-body">
                            Minimal transfer: Rp 1.000 • Maksimal: Rp {{ number_format($remainingBalance, 0, ',', '.') }} (Sisa Tagihan)
                        </p>
                    </div>
                </div>


                {{-- Unggah Bukti Transfer --}}
                <div>
                    <label for="proof_file" class="block text-xs font-bold text-ink uppercase tracking-wider mb-2">
                        Foto / Scan Bukti Transfer / Struk <span class="text-status-danger">*</span>
                    </label>
                    <div class="border border-dashed border-border-strong rounded-2xl p-5 bg-paper text-center hover:bg-sage/30 transition-all">
                        <x-file-input max-size-kb="10240" label="Pilih Bukti Pembayaran" input-label="Bukti Pembayaran" error-key="proof_file" id="proof_file" 
                               name="proof_file" 
                               required 
                               accept="image/jpeg,image/png,image/webp,application/pdf" />
                        <p class="text-[11px] text-text-body mt-2">
                            Pastikan foto struk terlihat jelas (nominal, tanggal, rekening tujuan). Format: JPG, PNG, WEBP, PDF (Maks. 10MB).
                        </p>
                    </div>
                </div>

                {{-- Info Box Kebijakan Otorisasi --}}
                <div class="p-4 rounded-xl bg-status-warning-bg border border-status-warning-border text-status-warning text-xs space-y-1 leading-relaxed">
                    <div class="flex items-center gap-2 font-bold text-status-warning">
                        <svg class="w-4 h-4 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                        <span>Informasi Verifikasi Agen</span>
                    </div>
                    <p>
                        Pembayaran yang Anda unggah akan berstatus <strong>Menunggu Verifikasi</strong>. Tim keuangan Admin kantor akan memeriksa kesesuaian dana di rekening sebelum menyetujui kuitansi resmi.
                    </p>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-border">
                    <a href="{{ route('agen.bookings.show', $registration) }}" 
                       class="px-5 py-2.5 rounded-xl border border-border-strong text-xs font-semibold text-text-body hover:bg-paper transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            :disabled="submitting"
                            :class="submitting ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary hover:bg-ink text-white text-xs sm:text-sm font-bold shadow-xs transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        <span x-show="!submitting">Kirim Bukti Pembayaran</span>
                        <span x-show="submitting" x-cloak>Mengirim...</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-layouts.admin>
