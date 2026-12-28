<x-layouts.admin :title="'Verifikasi Pembayaran — Admin PT. Zein Internasional'">

    <div x-data="{
        previewModal: false,
        previewUrl: '',
        previewTitle: '',
        isPdf: false,
        rejectModal: false,
        rejectUrl: '',
        paymentDesc: '',
        openPreview(url, title) {
            this.previewUrl = url;
            this.previewTitle = title;
            this.isPdf = url.toLowerCase().endsWith('.pdf');
            this.previewModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closePreview() {
            this.previewModal = false;
            if (!this.rejectModal) {
                document.body.classList.remove('overflow-hidden');
            }
        },
        openReject(url, desc) {
            this.rejectUrl = url;
            this.paymentDesc = desc;
            this.rejectModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closeReject() {
            this.rejectModal = false;
            document.body.classList.remove('overflow-hidden');
        }
    }">

        {{-- Header --}}
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4" style="animation: fadeSlideUp 0.4s ease both">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">Verifikasi Pembayaran</h1>
                <p class="text-xs sm:text-sm text-text-body mt-1">Periksa dan verifikasi bukti transfer pembayaran uang muka (DP) dan pelunasan jamaah.</p>
            </div>
        </div>

        {{-- Ringkasan Metrik --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6" style="animation: fadeSlideUp 0.4s ease 0.05s both">
            <div class="bg-white rounded-xl border border-border p-4 flex items-center justify-between shadow-2xs">
                <div>
                    <span class="text-[11px] text-text-body block font-medium">Total Pembayaran Masuk</span>
                    <span class="text-xl font-bold text-ink mt-0.5 block">{{ $totalPayments }}</span>
                </div>
                <div class="w-9 h-9 rounded-lg bg-sage text-primary flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
                <div>
                    <span class="text-[11px] text-status-warning block font-semibold">Menunggu Verifikasi</span>
                    <span class="text-xl font-bold text-status-warning mt-0.5 block">{{ $pendingPaymentsCount }}</span>
                </div>
                <div class="w-9 h-9 rounded-lg bg-status-warning-bg text-status-warning flex items-center justify-center">
                    <svg class="w-5 h-5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
                <div>
                    <span class="text-[11px] text-status-success block font-semibold">Sudah Diverifikasi</span>
                    <span class="text-xl font-bold text-status-success mt-0.5 block">{{ $approvedPaymentsCount }}</span>
                </div>
                <div class="w-9 h-9 rounded-lg bg-status-success-bg text-status-success flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white rounded-2xl border border-border shadow-xs mb-6 overflow-hidden" style="animation: fadeSlideUp 0.4s ease 0.1s both">
            <div class="p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.payments.index') }}" class="flex flex-wrap items-center gap-3">
                    
                    <div class="w-full sm:w-48">
                        <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-border text-xs text-ink bg-white focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Status</option>
                            <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Sudah Diverifikasi</option>
                            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="w-full sm:w-44">
                        <select name="type" class="w-full px-3.5 py-2 rounded-xl border border-border text-xs text-ink bg-white focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Jenis</option>
                            <option value="dp" {{ request('type') === 'dp' ? 'selected' : '' }}>Uang Muka (DP)</option>
                            <option value="pelunasan" {{ request('type') === 'pelunasan' ? 'selected' : '' }}>Pelunasan / Tabungan</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="py-2 px-4 rounded-xl text-xs font-semibold text-white bg-primary hover:bg-primary-hover transition-colors cursor-pointer">
                            Cari
                        </button>
                        @if(request('status') || request('type'))
                            <a href="{{ route('admin.payments.index') }}" class="p-2 rounded-xl border border-border text-xs text-text-body hover:bg-sage">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto border-t border-border">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                        <tr>
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4 sm:px-6">No. Pendaftaran & Jamaah</th>
                            <th class="py-3.5 px-4">Paket & Jenis</th>
                            <th class="py-3.5 px-4">Nominal</th>
                            <th class="py-3.5 px-4">Bukti Transfer</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($payments as $payment)
                            @php
                                $reg = $payment->registration;
                            @endphp
                            <tr class="hover:bg-paper transition-colors">
                                <td class="py-4 px-4 text-center text-text-body align-top">{{ ($payments->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="py-4 px-4 sm:px-6">
                                    <span class="font-mono font-bold text-ink">{{ $reg->registration_number ?? '-' }}</span>
                                    <div class="font-semibold text-ink mt-0.5">{{ $reg->user->name ?? 'Jamaah' }}</div>
                                    <div class="text-[11px] text-text-body font-mono">{{ $reg->user->phone ?? '-' }}</div>
                                    @if($payment->uploadedBy)
                                        <div class="mt-1.5">
                                            @if($payment->uploadedBy->role === 'agen')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-primary bg-sage border border-border px-2 py-0.5 rounded-md" title="Diunggah oleh Agen">
                                                    <svg class="w-3 h-3 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                    Diunggah oleh Agen: {{ $payment->uploadedBy->name }}
                                                </span>
                                            @elseif($payment->uploadedBy->role === 'admin')
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-status-success bg-status-success-bg border border-status-success-border px-2 py-0.5 rounded-md" title="Dicatat oleh Admin">
                                                    <svg class="w-3 h-3 text-status-success shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Dicatat oleh Admin: {{ $payment->uploadedBy->name }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="mt-1.5">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-medium text-text-body bg-paper border border-border px-2 py-0.5 rounded-md" title="Diunggah langsung oleh Jamaah via Portal">
                                                <svg class="w-3 h-3 text-text-body shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                                                Upload Mandiri (Portal Jamaah)
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-ink">{{ $reg->package->name ?? '-' }}</div>
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-sage text-primary mt-1">
                                        {{ $payment->type_label }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-bold text-sm text-primary">{{ $payment->amount_formatted }}</span>
                                    <div class="text-[10px] text-text-body mt-0.5">
                                        {{ $payment->created_at->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    @if($payment->proof_url)
                                        <button type="button" @click="openPreview('{{ $payment->proof_url }}', 'Bukti {{ $payment->type_label }} — {{ addslashes($reg->user->name ?? '') }}')"
                                                class="inline-flex items-center gap-1 py-1.5 px-2.5 rounded-lg text-xs font-semibold text-primary bg-white border border-border hover:bg-sage transition-colors shadow-2xs cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Lihat Struk</span>
                                        </button>
                                    @else
                                        <span class="text-xs text-status-danger font-semibold">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if($payment->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-success-bg text-status-success">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            Sudah Diverifikasi
                                        </span>
                                        @if($payment->verified_at)
                                            <div class="text-[10px] text-text-body mt-0.5">
                                                {{ $payment->verified_at->translatedFormat('d M Y, H:i') }} WIB
                                            </div>
                                        @endif
                                    @elseif($payment->status === 'ditolak')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-danger-bg text-status-danger">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Ditolak
                                        </span>
                                        @if($payment->rejection_reason)
                                            <div class="mt-1.5 p-2 rounded-lg bg-status-danger-bg border border-status-danger-border text-left max-w-xs mx-auto">
                                                <span class="text-[9px] font-bold uppercase tracking-wider text-status-danger block">Alasan:</span>
                                                <p class="text-[11px] text-status-danger leading-snug font-medium">{{ $payment->rejection_reason }}</p>
                                                @if($payment->rejected_at)
                                                    <span class="text-[9px] text-status-danger/80 block mt-0.5">{{ $payment->rejected_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-warning-bg text-status-warning">
                                            <svg class="w-3.5 h-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                                    @if($payment->status === 'menunggu_verifikasi')
                                        <div class="flex items-center justify-end gap-2">
                                            {{-- Approve Button --}}
                                            <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" 
                                                        onclick="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini? Status pendaftaran akan diperbarui.')"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-status-success hover:bg-status-success active:scale-[0.98] transition-all shadow-xs cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            {{-- Reject Button --}}
                                            <button type="button" @click="openReject('{{ route('admin.payments.verify', $payment) }}', 'Pembayaran {{ $payment->amount_formatted }} an. {{ addslashes($reg->user->name ?? '') }}')"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border active:scale-[0.98] transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        </div>
                                    @elseif($payment->status === 'disetujui')
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('documents.receipt', $payment) }}" 
                                               target="_blank" 
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-primary bg-sage hover:bg-border border border-border-strong transition-all shadow-2xs">
                                                <svg class="w-3.5 h-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span>Lihat Kwitansi</span>
                                            </a>
                                            <a href="{{ route('documents.receipt.pdf', $payment) }}" 
                                               title="Unduh File PDF Kwitansi Resmi"
                                               class="inline-flex items-center justify-center p-1.5 rounded-xl text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border transition-all shadow-2xs">
                                                <svg class="w-3.5 h-3.5 text-status-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                            </a>
                                            <a href="{{ route('documents.receipt.download', $payment) }}" 
                                               title="Unduh File Excel Kwitansi Resmi"
                                               class="inline-flex items-center justify-center p-1.5 rounded-xl text-status-success bg-status-success-bg hover:bg-status-success-bg border border-status-success-border transition-all shadow-2xs">
                                                <svg class="w-3.5 h-3.5 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs text-status-danger font-medium italic">Pembayaran Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-xs text-text-body">
                                    <p class="font-semibold text-sm text-ink">Tidak Ada Data Pembayaran</p>
                                    <p class="text-xs text-text-body mt-1">Belum ada bukti transfer yang dikirim oleh jamaah.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>

        {{-- Preview Modal (Fixed Viewport Overlay) --}}
        <template x-teleport="body">
            <div x-show="previewModal" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                 @keydown.escape.window="closePreview()"
                 style="display: none;"
                 role="dialog"
                 aria-modal="true">
                
                {{-- Backdrop --}}
                <div x-show="previewModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/70 backdrop-blur-xs transition-opacity"
                     @click="closePreview()"></div>

                {{-- Modal Card --}}
                <div x-show="previewModal"
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden z-10 my-auto"
                     @click.outside="closePreview()">
                    
                    <div class="px-6 py-4 bg-primary text-white flex items-center justify-between">
                        <h3 class="text-sm sm:text-base font-bold truncate" x-text="previewTitle"></h3>
                        <div class="flex items-center gap-3">
                            <a :href="previewUrl" target="_blank" class="text-xs text-white/80 hover:text-white underline flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                <span>Buka di Tab Baru</span>
                            </a>
                            <a :href="previewUrl + (previewUrl.includes('?') ? '&download=1' : '?download=1')" download class="text-xs text-accent hover:text-white underline flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                <span>Unduh</span>
                            </a>
                            <button type="button" @click="closePreview()" class="text-white/80 hover:text-white p-1 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-4 flex-1 overflow-auto flex items-center justify-center bg-ink min-h-[400px]">
                        <template x-if="!isPdf">
                            <img :src="previewUrl" :alt="previewTitle" class="max-h-[70vh] max-w-full object-contain rounded-lg shadow-md">
                        </template>
                        <template x-if="isPdf">
                            <object :data="previewUrl + '#toolbar=1&navpanes=1&scrollbar=1'" type="application/pdf" class="w-full h-[70vh] rounded-lg bg-white shadow-md">
                                <iframe :src="previewUrl + '#toolbar=1&navpanes=1&scrollbar=1'" class="w-full h-[70vh] rounded-lg bg-white border-0">
                                    <div class="p-6 text-center text-white">
                                        <p class="text-xs mb-2">Browser tidak mendukung preview PDF langsung.</p>
                                        <a :href="previewUrl" target="_blank" class="px-3 py-1 bg-status-success text-white rounded text-xs font-bold">Buka PDF di Tab Baru</a>
                                    </div>
                                </iframe>
                            </object>
                        </template>
                    </div>

                    <div class="px-6 py-3 bg-white border-t border-border flex justify-end">
                        <button type="button" @click="closePreview()" 
                                class="px-5 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-hover transition-colors cursor-pointer">
                            Tutup Pratinjau
                        </button>
                    </div>

                </div>
            </div>
        </template>

        {{-- Reject Modal (Fixed Viewport Overlay) --}}
        <template x-teleport="body">
            <div x-show="rejectModal" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                 @keydown.escape.window="closeReject()"
                 style="display: none;"
                 role="dialog"
                 aria-modal="true">
                
                {{-- Backdrop --}}
                <div x-show="rejectModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity"
                     @click="closeReject()"></div>

                {{-- Modal Card --}}
                <div x-show="rejectModal"
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-border z-10 my-auto"
                     @click.outside="closeReject()">
                    
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Tolak Bukti Pembayaran</h3>
                            <p class="text-xs text-text-body" x-text="paymentDesc"></p>
                        </div>
                    </div>

                    <form :action="rejectUrl" method="POST" class="space-y-4"
                          @submit="if(!$refs.reasonInput.value.trim()){ alert('Alasan penolakan bukti pembayaran wajib diisi.'); $event.preventDefault(); }">
                        @csrf
                        <input type="hidden" name="action" value="reject">

                        <div>
                            <label for="rejection_reason" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                Alasan Penolakan <span class="text-status-danger">*</span>
                            </label>
                            <textarea id="rejection_reason" name="rejection_reason" x-ref="reasonInput" rows="4" required
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-status-danger/30/20 focus:border-status-danger"
                                      placeholder="Contoh: Nominal transfer pada struk tidak sesuai dengan jumlah tagihan. Silakan kirimkan bukti transfer yang valid."></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-border">
                            <button type="button" @click="closeReject()" 
                                    class="px-4 py-2.5 rounded-xl border border-border text-xs font-semibold text-text-body hover:bg-sage transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="px-5 py-2.5 rounded-xl bg-status-danger hover:bg-status-danger text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer">
                                Kirim Penolakan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </template>

    </div>

</x-layouts.admin>
