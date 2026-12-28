<x-layouts.admin :title="'Validasi Pembatalan Jamaah — PT. Zein Internasional'">

    <div class="space-y-6" x-data="{ 
        detailModal: false, 
        rejectModal: false,
        selectedCancellation: null,
        rejectUrl: '',
        jamaahName: '',
        openDetail(cancellation) {
            this.selectedCancellation = cancellation;
            this.detailModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closeDetail() {
            this.detailModal = false;
            if (!this.rejectModal) {
                document.body.classList.remove('overflow-hidden');
            }
        },
        openReject(url, name) {
            this.rejectUrl = url;
            this.jamaahName = name;
            this.detailModal = false;
            this.rejectModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closeReject() {
            this.rejectModal = false;
            document.body.classList.remove('overflow-hidden');
        }
    }">

        {{-- Header & Title --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-ink tracking-tight">
                    Validasi Pembatalan Jamaah
                </h1>
                <p class="text-xs sm:text-sm text-text-body mt-0.5">
                    Tinjau permohonan pembatalan pendaftaran dan verifikasi pengembalian dana jamaah.
                </p>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                    <span class="w-2 h-2 rounded-full bg-status-warning animate-pulse"></span>
                    <span>{{ $pendingCount }} Menunggu Validasi</span>
                </span>
            </div>
        </div>

        {{-- Metric Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-border p-4 shadow-2xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-text-muted block">Total Pengajuan</span>
                <span class="text-2xl font-bold text-ink block mt-1">{{ $totalCancellations }}</span>
                <span class="text-[11px] text-text-body mt-0.5 block">Semua Status</span>
            </div>
            <div class="bg-white rounded-2xl border border-status-warning-border p-4 shadow-2xs bg-status-warning-bg/20">
                <span class="text-[10px] font-bold uppercase tracking-wider text-status-warning block">Menunggu Validasi</span>
                <span class="text-2xl font-bold text-status-warning block mt-1">{{ $pendingCount }}</span>
                <span class="text-[11px] text-status-warning mt-0.5 block">Perlu Diproses</span>
            </div>
            <div class="bg-white rounded-2xl border border-status-success-border p-4 shadow-2xs bg-status-success-bg/20">
                <span class="text-[10px] font-bold uppercase tracking-wider text-status-success block">Disetujui</span>
                <span class="text-2xl font-bold text-status-success block mt-1">{{ $approvedCount }}</span>
                <span class="text-[11px] text-status-success mt-0.5 block">Pendaftaran Dibatalkan</span>
            </div>
            <div class="bg-white rounded-2xl border border-status-danger-border p-4 shadow-2xs bg-status-danger-bg/20">
                <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Ditolak</span>
                <span class="text-2xl font-bold text-status-danger block mt-1">{{ $rejectedCount }}</span>
                <span class="text-[11px] text-status-danger mt-0.5 block">Tetap Aktif</span>
            </div>
        </div>

        {{-- Filter & Search --}}
        <div class="bg-white rounded-3xl border border-border p-4 sm:p-5 shadow-xs">
            <form method="GET" action="{{ route('admin.cancellations.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                
                {{-- Search Input --}}
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-text-body/60">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari nama jamaah, email, paket, atau alasan..."
                           class="w-full pl-9.5 pr-4 py-2.5 rounded-xl border border-border text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                </div>

                {{-- Status Filter --}}
                <div class="flex items-center gap-2">
                    <select name="status" onchange="this.form.submit()" 
                            class="px-3.5 py-2.5 rounded-xl border border-border text-xs font-semibold text-ink bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.cancellations.index') }}" 
                           class="p-2.5 rounded-xl border border-border text-xs font-semibold text-text-body hover:bg-sage transition-colors" title="Reset Filter">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>

            </form>
        </div>

        {{-- Cancellations Table --}}
        <div class="bg-white rounded-3xl border border-border shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-sage/50 border-b border-border text-text-muted uppercase text-[10px] font-bold tracking-wider">
                            <th class="py-4 px-4 w-12 text-center">No</th>
                            <th class="py-4 px-4 sm:px-6">Jamaah & Pendaftaran</th>
                            <th class="py-4 px-4">Paket Umrah</th>
                            <th class="py-4 px-4">Tanggal Pengajuan</th>
                            <th class="py-4 px-4 min-w-[200px]">Alasan Pembatalan</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-4 sm:px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($cancellations as $cancel)
                            @php
                                $requester = $cancel->user;
                                $jamaahUser = $cancel->registration->user;
                                $pkg = $cancel->registration->package;
                                $reg = $cancel->registration;
                                $member = $cancel->member;
                                $isFromAgen = $cancel->isFromAgen();
                                $isPartial = $cancel->isPartial();
                            @endphp
                            <tr class="hover:bg-sage/30 transition-colors">
                                <td class="py-4 px-4 text-center font-medium text-text-body align-top">{{ ($cancellations->firstItem() ?? 1) + $loop->index }}</td>
                                
                                {{-- Jamaah & Pengaju --}}
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="font-bold text-ink text-xs sm:text-sm">
                                        {{ $jamaahUser->name ?? 'Jamaah' }}
                                    </div>
                                    <div class="text-[11px] text-text-body mt-0.5">
                                        {{ $jamaahUser->phone_formatted ?? '-' }} &bull; {{ $reg->registration_number ?? '-' }}
                                    </div>

                                    {{-- Cakupan Pembatalan --}}
                                    <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                                        @if($isPartial && $member)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                                                <svg class="w-3 h-3 text-status-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                                <span>Pembatalan Jamaah: <strong>{{ $member->name }}</strong></span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-paper text-text-body border border-border">
                                                Seluruh Booking ({{ $reg->members->count() }} Jamaah)
                                            </span>
                                        @endif

                                        {{-- Badge Sumber: Agen vs Jamaah --}}
                                        @if($isFromAgen && $requester)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-sage text-primary border border-border">
                                                <svg class="w-3 h-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                Diajukan oleh: Agen {{ $requester->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-medium bg-paper text-text-body border border-border">
                                                <svg class="w-3 h-3 text-text-body" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                                                Diajukan oleh: Jamaah (Online)
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Paket --}}
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-ink">
                                        {{ $pkg->name ?? '-' }}
                                    </div>
                                    <div class="text-[10px] text-text-body mt-0.5">
                                        Keberangkatan: {{ $pkg->departure_date ? \Carbon\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y') : '-' }}
                                    </div>
                                </td>

                                {{-- Tanggal Pengajuan --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-medium text-ink">
                                        {{ $cancel->requested_at ? $cancel->requested_at->translatedFormat('d M Y, H:i') : $cancel->created_at->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </td>

                                {{-- Alasan Pembatalan (Tampil Jelas) --}}
                                <td class="py-4 px-4">
                                    <div class="p-2.5 rounded-xl bg-paper border border-border max-w-sm">
                                        <p class="text-xs text-ink font-medium leading-relaxed">
                                            {{ $cancel->reason }}
                                        </p>
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="py-4 px-4 text-center">
                                    @if($cancel->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-success-bg text-status-success border border-status-success-border">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            Disetujui
                                        </span>
                                        @if($cancel->processed_at)
                                            <div class="text-[10px] text-text-body mt-0.5">
                                                {{ $cancel->processed_at->translatedFormat('d M Y, H:i') }} WIB
                                            </div>
                                        @endif
                                    @elseif($cancel->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Ditolak
                                        </span>
                                        @if($cancel->rejection_reason)
                                            <div class="mt-1.5 p-2 rounded-lg bg-status-danger-bg border border-status-danger-border text-left max-w-xs mx-auto">
                                                <span class="text-[9px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan:</span>
                                                <p class="text-[11px] text-status-danger leading-snug font-medium">{{ $cancel->rejection_reason }}</p>
                                                @if($cancel->rejected_at)
                                                    <span class="text-[9px] text-status-danger/80 block mt-0.5">{{ $cancel->rejected_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                                @endif
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-status-warning-bg text-status-warning border border-status-warning-border">
                                            <svg class="w-3.5 h-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            Menunggu Validasi
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Tombol Detail --}}
                                        <button type="button" 
                                                @click="openDetail({
                                                    id: {{ $cancel->id }},
                                                    reg_id: '{{ $reg->registration_number ?? '-' }}',
                                                    name: '{{ addslashes($jamaahUser->name ?? '') }}',
                                                    requester_label: '{{ $isFromAgen ? 'Agen ' . addslashes($requester->name ?? '') : 'Jamaah Langsung' }}',
                                                    scope_label: '{{ $isPartial && $member ? 'Pembatalan Jamaah: ' . addslashes($member->name) : 'Seluruh Booking (' . $reg->members->count() . ' Jamaah)' }}',
                                                    package: '{{ addslashes($pkg->name ?? '') }}',
                                                    reason: '{{ addslashes($cancel->reason) }}',
                                                    status: '{{ $cancel->status }}',
                                                    status_label: '{{ $cancel->status_label }}',
                                                    requested_at: '{{ $cancel->requested_at ? $cancel->requested_at->translatedFormat('d F Y, H:i') : $cancel->created_at->translatedFormat('d F Y, H:i') }} WIB',
                                                    fee_category: '{{ addslashes($cancel->category ?? 'Dihitung saat persetujuan Admin') }}',
                                                    fee_amount: '{{ (float)$cancel->fee_amount > 0 ? $cancel->fee_amount_formatted : 'Sesuai kebijakan refund' }}',
                                                    refund_amount: '{{ (float)$cancel->refund_amount > 0 ? $cancel->refund_amount_formatted : 'Sesuai kebijakan refund' }}',
                                                    rejection_reason: '{{ addslashes($cancel->rejection_reason ?? '') }}',
                                                    verify_url: '{{ route('admin.cancellations.verify', $cancel) }}'
                                                })"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-primary bg-sage hover:bg-border transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Detail</span>
                                        </button>

                                        @if($cancel->status === 'pending')
                                            {{-- Approve Direct Button --}}
                                            <form method="POST" action="{{ route('admin.cancellations.verify', $cancel) }}" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" 
                                                        onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pembatalan ini? Status dan kuota kursi akan disesuaikan, dan notifikasi konfirmasi akan dikirim.')"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-status-success hover:bg-status-success active:scale-[0.98] transition-all shadow-xs cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>

                                            {{-- Reject Direct Button --}}
                                            <button type="button" 
                                                    @click="openReject('{{ route('admin.cancellations.verify', $cancel) }}', '{{ addslashes($jamaahUser->name ?? '') }}')"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold text-status-danger bg-status-danger-bg hover:bg-status-danger-bg border border-status-danger-border active:scale-[0.98] transition-all cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>Tolak</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-xs text-text-body">
                                    <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <p class="font-semibold text-sm text-ink">Tidak Ada Pengajuan Pembatalan</p>
                                    <p class="text-xs text-text-body mt-1">Belum ada jamaah yang mengajukan pembatalan pendaftaran.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($cancellations->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $cancellations->links() }}
                </div>
            @endif
        </div>

        {{-- Detail Modal (Fixed Viewport Overlay) --}}
        <template x-teleport="body">
            <div x-show="detailModal" 
                 x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                 @keydown.escape.window="closeDetail()"
                 style="display: none;"
                 role="dialog"
                 aria-modal="true">
                
                {{-- Backdrop --}}
                <div x-show="detailModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-dark/60 backdrop-blur-xs transition-opacity"
                     @click="closeDetail()"></div>

                {{-- Modal Card --}}
                <div x-show="detailModal"
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 space-y-5 shadow-2xl border border-border z-10 my-auto max-h-[90vh] overflow-y-auto"
                     @click.outside="closeDetail()">
                
                <div class="flex items-center justify-between pb-3 border-b border-border">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Detail Pembatalan</h3>
                            <p class="text-xs text-text-body" x-text="'Nomor Pendaftaran: ' + selectedCancellation?.reg_id"></p>
                        </div>
                    </div>
                    <button type="button" @click="detailModal = false" class="text-text-body hover:text-ink p-1 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-3.5 text-xs text-text-body">
                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Nama Jamaah:</span>
                        <strong class="text-ink font-bold" x-text="selectedCancellation?.name"></strong>
                    </div>

                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Diajukan Oleh:</span>
                        <strong class="text-ink font-bold" x-text="selectedCancellation?.requester_label"></strong>
                    </div>

                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Cakupan Pembatalan:</span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-sage text-primary border border-sage-dark"
                              x-text="selectedCancellation?.scope_label"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Paket Umrah:</span>
                        <strong class="text-ink font-bold" x-text="selectedCancellation?.package"></strong>
                    </div>

                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Tanggal Pengajuan:</span>
                        <span class="text-ink font-medium" x-text="selectedCancellation?.requested_at"></span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-border/60">
                        <span class="font-semibold text-text-muted">Status Pengajuan:</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                              :class="{
                                  'bg-status-warning-bg text-status-warning': selectedCancellation?.status === 'pending',
                                  'bg-status-success-bg text-status-success': selectedCancellation?.status === 'approved',
                                  'bg-status-danger-bg text-status-danger': selectedCancellation?.status === 'rejected'
                              }"
                              x-text="selectedCancellation?.status_label"></span>
                    </div>

                    <div class="space-y-1 pt-1">
                        <span class="font-semibold text-text-muted block">Alasan Pembatalan:</span>
                        <div class="p-3 rounded-xl bg-paper border border-border text-ink font-medium leading-relaxed"
                             x-text="selectedCancellation?.reason"></div>
                    </div>

                    {{-- Rincian Biaya & Refund --}}
                    <div class="p-3.5 rounded-xl bg-status-warning-bg/70 border border-status-warning-border space-y-2">
                        <div class="flex justify-between">
                            <span>Kategori:</span>
                            <strong class="text-ink" x-text="selectedCancellation?.fee_category"></strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Potongan Biaya:</span>
                            <strong class="text-status-danger" x-text="selectedCancellation?.fee_amount"></strong>
                        </div>
                        <div class="flex justify-between pt-1.5 border-t border-status-warning-border/80 font-bold text-sm">
                            <span class="text-primary">Estimasi Refund:</span>
                            <span class="text-status-success" x-text="selectedCancellation?.refund_amount"></span>
                        </div>
                    </div>

                    <template x-if="selectedCancellation?.status === 'rejected' && selectedCancellation?.rejection_reason">
                        <div class="p-3 rounded-xl bg-status-danger-bg border border-status-danger-border space-y-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-status-danger block">Alasan Penolakan Admin:</span>
                            <p class="text-status-danger font-medium leading-relaxed" x-text="selectedCancellation?.rejection_reason"></p>
                        </div>
                    </template>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-between pt-3 border-t border-border">
                    <button type="button" @click="detailModal = false" 
                            class="px-4 py-2.5 rounded-xl border border-border text-xs font-semibold text-text-body hover:bg-sage transition-colors cursor-pointer">
                        Tutup
                    </button>

                    <template x-if="selectedCancellation?.status === 'pending'">
                        <div class="flex items-center gap-2">
                            <button type="button" 
                                    @click="openReject(selectedCancellation?.verify_url, selectedCancellation?.name)"
                                    class="px-4 py-2.5 rounded-xl bg-status-danger-bg border border-status-danger-border text-status-danger hover:bg-status-danger-bg text-xs font-bold transition-colors cursor-pointer">
                                Tolak Pembatalan
                            </button>

                            <form :action="selectedCancellation?.verify_url" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pembatalan ini? Pendaftaran akan diubah menjadi dibatalkan dan kuota kursi dikembalikan.')"
                                        class="px-5 py-2.5 rounded-xl bg-status-success hover:bg-status-success text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                                    Setujui Pembatalan
                                </button>
                            </form>
                        </div>
                    </template>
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
                     class="relative bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-border z-10 my-auto"
                     @click.outside="closeReject()">
                    
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Tolak Pembatalan</h3>
                            <p class="text-xs text-text-body" x-text="'Jamaah: ' + jamaahName"></p>
                        </div>
                    </div>

                    <form :action="rejectUrl" method="POST" class="space-y-4"
                          @submit="if(!$refs.rejectReasonInput.value.trim()){ alert('Alasan penolakan pengajuan pembatalan wajib diisi.'); $event.preventDefault(); }">
                        @csrf
                        <input type="hidden" name="action" value="reject">

                        <div>
                            <label for="rejection_reason" class="block text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-1.5">
                                Alasan Penolakan <span class="text-status-danger">*</span>
                            </label>
                            <textarea id="rejection_reason" name="rejection_reason" x-ref="rejectReasonInput" rows="4" required minlength="5" maxlength="1000"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-border text-xs sm:text-sm text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-status-danger/30/20 focus:border-status-danger"
                                      placeholder="Contoh: Pembatalan tidak dapat diproses karena dokumen visa dan tiket penerbangan non-refundable sudah diterbitkan."></textarea>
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
