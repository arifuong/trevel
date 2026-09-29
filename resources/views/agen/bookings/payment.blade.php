<x-layouts.admin :title="'Unggah Bukti Pembayaran ' . $registration->registration_number . ' — Agen'">

    <div class="max-w-[900px] mx-auto w-full space-y-6 pb-12">
        
        {{-- Header & Back --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('agen.bookings.show', $registration) }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-[#526057] hover:text-[#12271E] transition-colors mb-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali ke Detail Booking</span>
                </a>
                <h1 class="text-2xl font-bold text-[#12271E] tracking-tight">
                    Catat Pembayaran Jamaah
                </h1>
                <p class="text-xs sm:text-sm text-[#526057] mt-1">
                    Unggah bukti pembayaran (DP / Pelunasan) atas nama jamaah yang Anda daftarkan.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-xs font-bold bg-[#EFF3EB] text-[#1B3B2B] border border-[#D5DFD1]">
                    {{ $registration->registration_number }}
                </span>
            </div>
        </div>

        {{-- Ringkasan Booking & Tagihan --}}
        <div class="bg-white rounded-2xl border border-[#E0E7DC] p-5 sm:p-6 shadow-xs space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#526057]">Informasi Pendaftaran</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="bg-[#F8FAF7] p-3 rounded-xl border border-[#E0E7DC]">
                    <span class="text-[10px] text-[#526057] block font-medium uppercase">Penanggung Jawab</span>
                    <strong class="text-[#12271E] text-xs sm:text-sm block mt-0.5 truncate">{{ $registration->user->name }}</strong>
                    <span class="text-[11px] text-[#526057] font-mono">{{ $registration->user->phone }}</span>
                </div>
                <div class="bg-[#F8FAF7] p-3 rounded-xl border border-[#E0E7DC]">
                    <span class="text-[10px] text-[#526057] block font-medium uppercase">Paket</span>
                    <strong class="text-[#12271E] text-xs sm:text-sm block mt-0.5 truncate">{{ $registration->package->name }}</strong>
                    <span class="text-[11px] text-[#526057]">{{ $registration->members->count() }} Orang Jamaah</span>
                </div>
                <div class="bg-[#F8FAF7] p-3 rounded-xl border border-[#E0E7DC]">
                    <span class="text-[10px] text-[#526057] block font-medium uppercase">Sudah Dibayar</span>
                    <strong class="text-emerald-700 text-xs sm:text-sm block mt-0.5">Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                    <span class="text-[11px] text-[#526057]">dari Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
                <div class="bg-red-50/60 p-3 rounded-xl border border-red-200">
                    <span class="text-[10px] text-red-800 block font-bold uppercase">Sisa Tagihan</span>
                    <strong class="text-red-700 text-xs sm:text-sm block mt-0.5">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong>
                    <span class="text-[11px] text-red-600">Batas Maksimal</span>
                </div>
            </div>
        </div>

        @php
            $dpPercentage = $registration->getDpPercentage();
            $defaultType = old('type', !$hasApprovedDp ? 'dp' : 'pelunasan');
            $defaultAmount = old('amount', $defaultType === 'dp' ? min($recommendedDp, (int) $remainingBalance) : (int) $remainingBalance);
        @endphp

        {{-- Form Upload Pembayaran --}}
        <div class="bg-white rounded-2xl border border-[#E0E7DC] p-5 sm:p-6 shadow-xs">
            <form action="{{ route('agen.bookings.payment.store', $registration) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  x-data="{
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
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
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
                    <label class="block text-xs font-bold text-[#12271E] uppercase tracking-wider mb-2">
                        Jenis Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-[#E0E7DC] cursor-pointer hover:bg-[#F8FAF7] transition-all has-checked:border-[#1B3B2B] has-checked:bg-[#EFF3EB]/40">
                            <input type="radio" 
                                   name="type" 
                                   value="dp" 
                                   x-model="paymentType"
                                   @change="setPaymentType('dp')"
                                   {{ $defaultType === 'dp' ? 'checked' : '' }}
                                   class="mt-0.5 text-[#1B3B2B] focus:ring-[#1B3B2B]">
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-[#12271E] block">Uang Muka (DP)</span>
                                <span class="text-[11px] text-[#526057] block mt-0.5">
                                    Tahap awal pendaftaran (Rekomendasi: Rp {{ number_format($recommendedDp, 0, ',', '.') }})
                                </span>
                            </div>
                        </label>
                        <label class="relative flex items-start gap-3 p-3.5 rounded-xl border border-[#E0E7DC] cursor-pointer hover:bg-[#F8FAF7] transition-all has-checked:border-[#1B3B2B] has-checked:bg-[#EFF3EB]/40">
                            <input type="radio" 
                                   name="type" 
                                   value="pelunasan" 
                                   x-model="paymentType"
                                   @change="setPaymentType('pelunasan')"
                                   {{ $defaultType === 'pelunasan' ? 'checked' : '' }}
                                   class="mt-0.5 text-[#1B3B2B] focus:ring-[#1B3B2B]">
                            <div>
                                <span class="font-bold text-xs sm:text-sm text-[#12271E] block">Pelunasan / Cicilan</span>
                                <span class="text-[11px] text-[#526057] block mt-0.5">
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
                        <p x-show="paymentType === 'dp'" class="text-[10px] sm:text-[11px] text-[#526057] leading-relaxed">
                            Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Anda dapat mengubah nominal ini jika berbeda dengan jumlah yang dibayarkan.
                        </p>
                        <p x-show="paymentType !== 'dp'" x-cloak class="text-[10px] sm:text-[11px] text-[#526057]">
                            Minimal transfer: Rp 1.000 • Maksimal: Rp {{ number_format($remainingBalance, 0, ',', '.') }} (Sisa Tagihan)
                        </p>
                    </div>
                </div>


                {{-- Unggah Bukti Transfer --}}
                <div>
                    <label for="proof_file" class="block text-xs font-bold text-[#12271E] uppercase tracking-wider mb-2">
                        Foto / Scan Bukti Transfer / Struk <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-dashed border-[#CCD8C7] rounded-2xl p-5 bg-[#F8FAF7] text-center hover:bg-[#EFF3EB]/30 transition-all">
                        <input type="file" 
                               id="proof_file" 
                               name="proof_file" 
                               required 
                               accept="image/jpeg,image/png,image/webp,application/pdf"
                               class="w-full text-xs text-[#526057] file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1B3B2B] file:text-white hover:file:bg-[#12271E] file:cursor-pointer cursor-pointer">
                        <p class="text-[11px] text-[#526057] mt-2">
                            Pastikan foto struk terlihat jelas (nominal, tanggal, rekening tujuan). Format: JPG, PNG, WEBP, PDF (Maks. 10MB).
                        </p>
                    </div>
                </div>

                {{-- Info Box Kebijakan Otorisasi --}}
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1 leading-relaxed">
                    <div class="flex items-center gap-2 font-bold text-amber-950">
                        <svg class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                        <span>Informasi Verifikasi Agen</span>
                    </div>
                    <p>
                        Pembayaran yang Anda unggah akan berstatus <strong>Menunggu Verifikasi</strong>. Tim keuangan Admin kantor akan memeriksa kesesuaian dana di rekening sebelum menyetujui kuitansi resmi.
                    </p>
                </div>

                {{-- Tombol Submit --}}
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E0E7DC]">
                    <a href="{{ route('agen.bookings.show', $registration) }}" 
                       class="px-5 py-2.5 rounded-xl border border-[#CCD8C7] text-xs font-semibold text-[#526057] hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#1B3B2B] hover:bg-[#12271E] text-white text-xs sm:text-sm font-bold shadow-xs transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        <span>Kirim Bukti Pembayaran</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-layouts.admin>
