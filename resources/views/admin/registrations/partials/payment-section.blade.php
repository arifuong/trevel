@php
    $invoice = $registration->invoice;
    $totalPrice = $invoice ? (float) $invoice->total_price : (float) $registration->calculateOfficialTotalPrice();
    $totalPaid = $invoice ? (float) $invoice->total_paid : (float) $registration->payments()->where('status', \App\Models\Payment::STATUS_DISETUJUI)->sum('amount');
    $remainingBalance = max(0, $totalPrice - $totalPaid);
    $hasApprovedDp = $registration->payments()
        ->where('type', \App\Models\Payment::TYPE_DP)
        ->where('status', \App\Models\Payment::STATUS_DISETUJUI)
        ->exists();
    $dpPercentage = $registration->getDpPercentage();
    $calculatedDp = $registration->calculateDpAmount();
    $recommendedDp = min($calculatedDp, (int) $remainingBalance);
    $defaultType = !$hasApprovedDp ? 'dp' : 'pelunasan';
    $defaultAmount = $defaultType === 'dp' ? $recommendedDp : (int) $remainingBalance;
@endphp

<div class="bg-white rounded-3xl border border-[#E0E7DC] p-6 sm:p-8 shadow-xs space-y-6" id="catat-pembayaran-section">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E0E7DC]">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#1B3B2B] text-white">
                    <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                    </svg>
                    Pembayaran & Keuangan
                </span>
                @if($remainingBalance <= 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span>Tagihan Lunas</span>
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        Sisa: Rp {{ number_format($remainingBalance, 0, ',', '.') }}
                    </span>
                @endif
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-[#12271E]">Pencatatan & Riwayat Pembayaran</h3>
            <p class="text-xs sm:text-sm text-[#526057]">
                Admin dapat mencatat pembayaran tunai atau transfer langsung kapan saja. Pembayaran oleh Admin langsung terverifikasi.
            </p>
        </div>
    </div>

    {{-- ═══════ RINGKASAN TAGIHAN ═══════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E0E7DC]">
            <span class="text-[11px] font-semibold text-[#526057] uppercase tracking-wider block">Total Biaya Paket</span>
            <strong class="text-lg sm:text-xl text-[#12271E] block font-mono font-bold mt-1">
                Rp {{ number_format($totalPrice, 0, ',', '.') }}
            </strong>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200">
            <span class="text-[11px] font-semibold text-emerald-800 uppercase tracking-wider block">Total Terbayar (Valid)</span>
            <strong class="text-lg sm:text-xl text-emerald-700 block font-mono font-bold mt-1">
                Rp {{ number_format($totalPaid, 0, ',', '.') }}
            </strong>
        </div>
        <div class="p-4 rounded-2xl {{ $remainingBalance > 0 ? 'bg-red-50/60 border border-red-200' : 'bg-emerald-50/60 border border-emerald-200' }}">
            <span class="text-[11px] font-semibold {{ $remainingBalance > 0 ? 'text-red-800' : 'text-emerald-800' }} uppercase tracking-wider block">Sisa Tagihan</span>
            <strong class="text-lg sm:text-xl {{ $remainingBalance > 0 ? 'text-red-700' : 'text-emerald-700' }} block font-mono font-bold mt-1">
                Rp {{ number_format($remainingBalance, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    {{-- ═══════ GRID 2 KOLOM: FORM CATAT PEMBAYARAN & RIWAYAT ═══════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Kolom Kiri: Form Catat Pembayaran Langsung (Admin) --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="bg-[#F8FAF7] rounded-2xl border border-[#E0E7DC] p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-[#E0E7DC]">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 font-bold">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-[#12271E]">Form Catat Pembayaran Baru</h4>
                        <p class="text-xs text-[#526057]">Input setoran fisik / mutasi bank langsung terverifikasi.</p>
                    </div>
                </div>

                @if($remainingBalance > 0 && !in_array($registration->status, [\App\Models\Registration::STATUS_DIBATALKAN, \App\Models\Registration::STATUS_SELESAI]))
                    <form action="{{ route('admin.registrations.payments.store', $registration) }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          x-data="{
                              paymentType: '{{ $defaultType }}',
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
                            <label class="block text-[11px] font-semibold text-[#4D5E54] uppercase tracking-wider mb-1.5">
                                Jenis Pembayaran <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-[#E0E7DC] bg-white cursor-pointer hover:bg-emerald-50/40 transition-all">
                                    <input type="radio" name="type" value="dp" 
                                           x-model="paymentType"
                                           @change="setPaymentType('dp')"
                                           class="text-[#1B3B2B] focus:ring-[#1B3B2B]">
                                    <span class="font-bold text-[#12271E] text-xs">Uang Muka (DP)</span>
                                </label>
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-[#E0E7DC] bg-white cursor-pointer hover:bg-emerald-50/40 transition-all">
                                    <input type="radio" name="type" value="pelunasan" 
                                           x-model="paymentType"
                                           @change="setPaymentType('pelunasan')"
                                           class="text-[#1B3B2B] focus:ring-[#1B3B2B]">
                                    <span class="font-bold text-[#12271E] text-xs">Pelunasan / Cicilan</span>
                                </label>
                            </div>
                        </div>

                        {{-- Nominal Pembayaran --}}
                        <div>
                            <x-currency-input 
                                id="admin_sec_amount"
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
                                <p x-show="paymentType === 'dp'" class="text-[10.5px] text-[#526057] leading-relaxed">
                                    Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Nominal dapat disesuaikan dengan setoran riil.
                                </p>
                                <p x-show="paymentType !== 'dp'" x-cloak class="text-[10.5px] text-[#526057]">
                                    Maksimal: Rp {{ number_format($remainingBalance, 0, ',', '.') }} (Sisa Tagihan)
                                </p>
                            </div>
                        </div>

                        {{-- Bukti Pembayaran (File Struk / Nota Fisik) --}}
                        <div>
                            <label for="admin_sec_proof_file" class="block text-[11px] font-semibold text-[#4D5E54] uppercase tracking-wider mb-1.5">
                                Bukti Pembayaran / Struk Fisik <span class="text-red-500">*</span>
                            </label>
                            <input type="file" 
                                   id="admin_sec_proof_file" 
                                   name="proof_file" 
                                   required 
                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                   class="block w-full text-xs text-[#526057] file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EFF3EB] file:text-[#1B3B2B] hover:file:bg-[#E0E7DC] border border-[#CCD8C7] rounded-xl p-1 bg-white cursor-pointer">
                            <p class="text-[10px] text-[#526057] mt-1">Format JPG, JPEG, PNG, WEBP, atau PDF. Maksimal 10 MB.</p>
                        </div>

                        {{-- Submit Button --}}
                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 transition-all shadow-xs cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span>Simpan & Verifikasi Pembayaran</span>
                            </button>
                        </div>
                    </form>
                @elseif($remainingBalance <= 0)
                    <div class="p-5 rounded-xl bg-emerald-50 border border-emerald-200 text-center space-y-2">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </div>
                        <h5 class="text-sm font-bold text-emerald-900">Tagihan Sudah Lunas Sepenuhnya</h5>
                        <p class="text-xs text-emerald-800">Seluruh biaya pendaftaran jamaah ini telah selesai dibayarkan.</p>
                    </div>
                @else
                    <div class="p-5 rounded-xl bg-gray-50 border border-gray-200 text-center text-xs text-[#526057]">
                        Pendaftaran telah berstatus {{ $registration->status_label }} dan pencatatan pembayaran baru dinonaktifkan.
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Riwayat Transaksi Pembayaran --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-[#E0E7DC]">
                <h4 class="text-sm font-bold text-[#12271E]">Riwayat Transaksi ({{ $registration->payments->count() }})</h4>
                <span class="text-xs text-[#526057]">Urutan transaksi terbaru</span>
            </div>

            @if($registration->payments->isNotEmpty())
                <div class="space-y-3">
                    @foreach($registration->payments->sortByDesc('id') as $p)
                        <div class="p-4 rounded-2xl border border-[#E0E7DC] bg-[#F8FAF7] space-y-3 transition-all hover:bg-white hover:shadow-2xs">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs uppercase px-2 py-0.5 rounded-md {{ $p->type === 'dp' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $p->type_label }}
                                    </span>
                                    @if($p->receipt_number)
                                        <span class="font-mono text-xs font-bold text-[#1B3B2B] bg-white px-2 py-0.5 rounded border border-[#CCD8C7]">
                                            {{ $p->receipt_number }}
                                        </span>
                                    @endif
                                </div>
                                <span class="font-mono font-bold text-sm text-[#12271E]">
                                    {{ $p->amount_formatted }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs text-[#526057] pt-2 border-t border-[#E0E7DC]/60 flex-wrap">
                                <div>
                                    <span>Dicatat: {{ $p->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                    @if($p->verifiedBy)
                                        <span class="block text-[11px] text-emerald-700 font-medium mt-0.5">
                                            ✓ Diverifikasi oleh: {{ $p->verifiedBy->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($p->proof_url)
                                        <a href="{{ $p->proof_url }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-[#1B3B2B] bg-white hover:bg-[#EFF3EB] border border-[#CCD8C7] transition-all">
                                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Lihat Bukti</span>
                                        </a>
                                    @endif
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $p->status === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $p->status_label }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-xs text-[#526057] bg-[#F8FAF7] rounded-2xl border border-dashed border-[#CCD8C7] space-y-1">
                    <p class="font-medium text-[#12271E]">Belum ada riwayat pembayaran.</p>
                    <p>Gunakan formulir di sebelah kiri untuk mencatat pembayaran pertama.</p>
                </div>
            @endif
        </div>
    </div>
</div>
