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

<div class="bg-white rounded-3xl border border-border p-6 sm:p-8 shadow-xs space-y-6" id="catat-pembayaran-section">

    {{-- ═══════ HEADER ═══════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-border">
        <div class="space-y-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-primary text-white">
                    <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                    </svg>
                    Pembayaran & Keuangan
                </span>
                @if($remainingBalance <= 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-status-success-bg text-status-success border border-status-success-border flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span>Tagihan Lunas</span>
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                        Sisa: Rp {{ number_format($remainingBalance, 0, ',', '.') }}
                    </span>
                @endif
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-ink">Pencatatan & Riwayat Pembayaran</h3>
            <p class="text-xs sm:text-sm text-text-body">
                Admin dapat mencatat pembayaran tunai atau transfer langsung kapan saja. Pembayaran oleh Admin langsung terverifikasi.
            </p>
        </div>
    </div>

    {{-- ═══════ RINGKASAN TAGIHAN ═══════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-paper border border-border">
            <span class="text-[11px] font-semibold text-text-body uppercase tracking-wider block">Total Biaya Paket</span>
            <strong class="text-lg sm:text-xl text-ink block font-mono font-bold mt-1">
                Rp {{ number_format($totalPrice, 0, ',', '.') }}
            </strong>
        </div>
        <div class="p-4 rounded-2xl bg-status-success-bg/60 border border-status-success-border">
            <span class="text-[11px] font-semibold text-status-success uppercase tracking-wider block">Total Terbayar (Valid)</span>
            <strong class="text-lg sm:text-xl text-status-success block font-mono font-bold mt-1">
                Rp {{ number_format($totalPaid, 0, ',', '.') }}
            </strong>
        </div>
        <div class="p-4 rounded-2xl {{ $remainingBalance > 0 ? 'bg-status-danger-bg/60 border border-status-danger-border' : 'bg-status-success-bg/60 border border-status-success-border' }}">
            <span class="text-[11px] font-semibold {{ $remainingBalance > 0 ? 'text-status-danger' : 'text-status-success' }} uppercase tracking-wider block">Sisa Tagihan</span>
            <strong class="text-lg sm:text-xl {{ $remainingBalance > 0 ? 'text-status-danger' : 'text-status-success' }} block font-mono font-bold mt-1">
                Rp {{ number_format($remainingBalance, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    {{-- ═══════ GRID 2 KOLOM: FORM CATAT PEMBAYARAN & RIWAYAT ═══════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Kolom Kiri: Form Catat Pembayaran Langsung (Admin) --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="bg-paper rounded-2xl border border-border p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-border">
                    <div class="w-9 h-9 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0 font-bold">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-ink">Form Catat Pembayaran Baru</h4>
                        <p class="text-xs text-text-body">Input setoran fisik / mutasi bank langsung terverifikasi.</p>
                    </div>
                </div>

                @if($remainingBalance > 0 && !in_array($registration->status, [\App\Models\Registration::STATUS_DIBATALKAN, \App\Models\Registration::STATUS_SELESAI]))
                    <form action="{{ route('admin.registrations.payments.store', $registration) }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          @submit="submitting = true"
                          x-data="{
                              submitting: false,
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
                            <label class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                Jenis Pembayaran <span class="text-status-danger">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                @if(!$hasActiveDp)
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-border bg-white cursor-pointer hover:bg-status-success-bg/40 transition-all">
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
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-border bg-white cursor-pointer hover:bg-status-success-bg/40 transition-all">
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
                                <p x-show="paymentType === 'dp'" class="text-[10.5px] text-text-body leading-relaxed">
                                    Estimasi DP {{ $dpPercentage }}% dari total Rp {{ number_format($totalPrice, 0, ',', '.') }}. Nominal dapat disesuaikan dengan setoran riil.
                                </p>
                                <p x-show="paymentType !== 'dp'" x-cloak class="text-[10.5px] text-text-body">
                                    Maksimal: Rp {{ number_format($remainingBalance, 0, ',', '.') }} (Sisa Tagihan)
                                </p>
                            </div>
                        </div>

                        {{-- Bukti Pembayaran (File Struk / Nota Fisik) --}}
                        <div>
                            <label for="admin_sec_proof_file" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                Bukti Pembayaran / Struk Fisik <span class="text-status-danger">*</span>
                            </label>
                            <x-file-input max-size-kb="10240" label="Pilih Bukti Pembayaran" input-label="Bukti Pembayaran" error-key="proof_file" id="admin_sec_proof_file" 
                                   name="proof_file" 
                                   required 
                                   accept=".jpg,.jpeg,.png,.webp,.pdf" />
                            <p class="text-[10px] text-text-body mt-1">Format JPG, JPEG, PNG, WEBP, atau PDF. Maksimal 10 MB.</p>
                        </div>

                        {{-- Submit Button --}}
                        <div class="pt-2">
                            <button type="submit" 
                                    :disabled="submitting"
                                    :class="submitting ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'"
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs font-bold text-white bg-status-success hover:bg-status-success transition-all shadow-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span x-show="!submitting">Simpan & Verifikasi Pembayaran</span>
                                <span x-show="submitting" x-cloak>Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                @elseif($remainingBalance <= 0)
                    <div class="p-5 rounded-xl bg-status-success-bg border border-status-success-border text-center space-y-2">
                        <div class="w-10 h-10 rounded-full bg-status-success-bg text-status-success flex items-center justify-center mx-auto">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </div>
                        <h5 class="text-sm font-bold text-status-success">Tagihan Sudah Lunas Sepenuhnya</h5>
                        <p class="text-xs text-status-success">Seluruh biaya pendaftaran jamaah ini telah selesai dibayarkan.</p>
                    </div>
                @else
                    <div class="p-5 rounded-xl bg-paper border border-border text-center text-xs text-text-body">
                        Pendaftaran telah berstatus {{ $registration->status_label }} dan pencatatan pembayaran baru dinonaktifkan.
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Riwayat Transaksi Pembayaran --}}
        <div class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-border">
                <h4 class="text-sm font-bold text-ink">Riwayat Transaksi ({{ $registration->payments->count() }})</h4>
                <span class="text-xs text-text-body">Urutan transaksi terbaru</span>
            </div>

            @if($registration->payments->isNotEmpty())
                <div class="space-y-3">
                    @foreach($registration->payments->sortByDesc('id') as $p)
                        <div class="p-4 rounded-2xl border border-border bg-paper space-y-3 transition-all hover:bg-white hover:shadow-2xs">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs uppercase px-2 py-0.5 rounded-md {{ $p->type === 'dp' ? 'bg-primary-light text-primary' : 'bg-status-success-bg text-status-success' }}">
                                        {{ $p->type_label }}
                                    </span>
                                    @if($p->receipt_number)
                                        <span class="font-mono text-xs font-bold text-primary bg-white px-2 py-0.5 rounded border border-border-strong">
                                            {{ $p->receipt_number }}
                                        </span>
                                    @endif
                                </div>
                                <span class="font-mono font-bold text-sm text-ink">
                                    {{ $p->amount_formatted }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs text-text-body pt-2 border-t border-border/60 flex-wrap">
                                <div>
                                    <span>Dicatat: {{ $p->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                    @if($p->verifiedBy)
                                        <span class="block text-[11px] text-status-success font-medium mt-0.5">
                                            ✓ Diverifikasi oleh: {{ $p->verifiedBy->name }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($p->proof_url)
                                        <a href="{{ $p->proof_url }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-primary bg-white hover:bg-sage border border-border-strong transition-all">
                                            <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Lihat Bukti</span>
                                        </a>
                                    @endif
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $p->status === 'disetujui' ? 'bg-status-success-bg text-status-success' : ($p->status === 'ditolak' ? 'bg-status-danger-bg text-status-danger' : 'bg-status-warning-bg text-status-warning') }}">
                                        {{ $p->status_label }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-xs text-text-body bg-paper rounded-2xl border border-dashed border-border-strong space-y-1">
                    <p class="font-medium text-ink">Belum ada riwayat pembayaran.</p>
                    <p>Gunakan formulir di sebelah kiri untuk mencatat pembayaran pertama.</p>
                </div>
            @endif
        </div>
    </div>
</div>
