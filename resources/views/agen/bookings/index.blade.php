<x-layouts.admin title="Booking Saya — Agen PT. Zein Internasional">
    @php 
        $totalActionCount = ($pendingDocsCount ?? 0) + ($pendingPaymentCount ?? 0); 
    @endphp

    @if(auth()->user()->agent_code)
        @php
            $agentCode = auth()->user()->agent_code;
            $referralUrl = rtrim(config('app.url'), '/') . route('register', ['ref' => $agentCode], false);
            $shareInvitation = 'Yuk, daftar paket umrah bersama PT. Zein Internasional (Zeintour)!';
            $shareMessage = $shareInvitation . ' ' . $referralUrl;
        @endphp
        @push('scripts')
        <script>
            (() => {
                const initReferralShare = () => {
                    const shareBox = document.querySelector('[data-referral-share]');
                    if (!shareBox) return;

                    const shareButton = shareBox.querySelector('[data-share-button]');
                    const menu = shareBox.querySelector('[data-share-menu]');
                    const feedback = shareBox.querySelector('[data-share-feedback]');
                    const shareTitle = 'Undangan PT. Zein Internasional';
                    const shareText = @json($shareInvitation);
                    const shareUrl = @json($referralUrl);
                    let feedbackTimer;

                    const showFeedback = (message) => {
                        if (!feedback) return;
                        feedback.textContent = message;
                        window.clearTimeout(feedbackTimer);
                        feedbackTimer = window.setTimeout(() => feedback.textContent = '', 2500);
                    };

                    const fallbackCopy = (value) => {
                        const field = document.createElement('textarea');
                        field.value = value;
                        field.setAttribute('readonly', '');
                        field.style.position = 'fixed';
                        field.style.opacity = '0';
                        document.body.appendChild(field);
                        field.select();
                        let copied = false;
                        try { copied = document.execCommand('copy'); } catch (_) { copied = false; }
                        field.remove();
                        return copied;
                    };

                    const copyText = async (value, successMessage) => {
                        try {
                            if (navigator.clipboard && window.isSecureContext) {
                                await navigator.clipboard.writeText(value);
                                showFeedback(successMessage);
                            } else if (fallbackCopy(value)) {
                                showFeedback(successMessage);
                            } else {
                                showFeedback('Gagal menyalin. Silakan salin manual.');
                            }
                        } catch (_) {
                            showFeedback(fallbackCopy(value) ? successMessage : 'Gagal menyalin. Silakan salin manual.');
                        }
                    };

                    const setShareLinks = () => {
                        const encodedMessage = encodeURIComponent(`${shareText} ${shareUrl}`);
                        const encodedUrl = encodeURIComponent(shareUrl);
                        const links = {
                            whatsapp: `https://wa.me/?text=${encodedMessage}`,
                            telegram: `https://t.me/share/url?url=${encodedUrl}&text=${encodeURIComponent('Yuk, daftar paket umrah bersama PT. Zein Internasional (Zeintour)!')}`,
                            facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
                            x: `https://twitter.com/intent/tweet?text=${encodeURIComponent('Yuk, daftar paket umrah bersama PT. Zein Internasional (Zeintour)!')}&url=${encodedUrl}`,
                        };
                        Object.entries(links).forEach(([service, href]) => {
                            const linkEl = shareBox.querySelector(`[data-share-link="${service}"]`);
                            if (linkEl) linkEl.href = href;
                        });
                    };

                    setShareLinks();

                    if (shareButton && menu) {
                        shareButton.addEventListener('click', async () => {
                            if (navigator.share) {
                                try {
                                    await navigator.share({ title: shareTitle, text: shareText, url: shareUrl });
                                    return;
                                } catch (error) {
                                    if (error.name === 'AbortError') return;
                                }
                            }
                            menu.classList.toggle('hidden');
                        });
                    }

                    document.querySelectorAll('[data-copy-value]').forEach((button) => {
                        button.addEventListener('click', async () => {
                            await copyText(button.dataset.copyValue, button.dataset.copySuccess || 'Berhasil disalin');
                            if (menu) menu.classList.add('hidden');
                        });
                    });

                    document.addEventListener('click', (event) => {
                        if (menu && !shareBox.contains(event.target)) menu.classList.add('hidden');
                    });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initReferralShare);
                } else {
                    initReferralShare();
                }
            })();
        </script>
        @endpush
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         1. KHUSUS TAMPILAN MOBILE (< 1024px) — MOBILE APP DASHBOARD
         Struktur: Header → Greeting → Summary → Perlu Tindakan → Daftar Jamaah
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="hidden">

        {{-- Mobile Header: Greeting & Quick Action --}}
        <div class="flex items-center justify-between gap-3 pt-1">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-jade bg-sage px-2.5 py-0.5 rounded-full border border-border-strong inline-flex items-center gap-1 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
                    {{ now()->translatedFormat('l, d M Y') }}
                </span>
                <h1 class="text-lg sm:text-xl font-extrabold text-ink tracking-tight truncate">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}
                </h1>
                <p class="text-[11px] text-text-body truncate">Konsultan &amp; Mitra Keagenan</p>
            </div>

            <a href="{{ route('agen.manual-registration.create') }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-white bg-jade hover:bg-primary-hover active:scale-95 transition-all shadow-xs border border-jade">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>+ Jamaah</span>
            </a>
        </div>

        {{-- Mobile Card Utama: Ringkasan Keagenan --}}
        <div class="bg-primary text-white rounded-2xl p-4 sm:p-5 shadow-sm relative overflow-hidden border border-white/10">
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-gold/15 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-8 -bottom-8 w-36 h-36 bg-accent/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 space-y-3.5">
                {{-- Card Header --}}
                <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-gold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-accent/80 block">Ringkasan Keagenan</span>
                            <span class="text-xs font-bold text-white block">Statistik Jamaah Binaan</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-accent bg-white/10 px-2.5 py-0.5 rounded-full border border-white/10">
                        Agen Resmi
                    </span>
                </div>

                {{-- 2x2 Grid --}}
                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Jamaah Binaan</span>
                        <div class="text-lg sm:text-xl font-extrabold text-white truncate">
                            {{ $totalMembersCount ?? $totalCount }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">{{ $totalCount }} Booking Terdaftar</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Booking Aktif</span>
                        <div class="text-lg sm:text-xl font-extrabold text-accent truncate">
                            {{ $activeCount ?? 0 }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Sedang Berjalan</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Riwayat Selesai</span>
                        <div class="text-lg sm:text-xl font-extrabold text-gold-light truncate">
                            {{ $historyCount ?? 0 }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Tuntas Ibadah</span>
                    </div>

                    <div class="bg-white/5 rounded-2xl p-3 border border-white/10 min-w-0">
                        <span class="text-[10px] font-bold text-accent/70 uppercase tracking-wider block mb-0.5">Perlu Tindakan</span>
                        <div class="text-lg sm:text-xl font-extrabold {{ $totalActionCount > 0 ? 'text-gold' : 'text-accent' }} truncate">
                            {{ $totalActionCount }}
                        </div>
                        <span class="text-[9px] text-white/50 block mt-0.5">Dokumen &amp; Tagihan</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Perlu Tindakan --}}
        @if($totalActionCount > 0)
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-text-muted flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-status-warning animate-pulse"></span>
                        <span>PERLU TINDAKAN</span>
                    </h2>
                    <span class="text-xs font-semibold text-text-body">
                        {{ $totalActionCount }} Antrean
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-2">
                    @if(($pendingDocsCount ?? 0) > 0)
                        <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                           class="bg-white border border-status-warning-border rounded-2xl p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center font-bold text-xs shrink-0">
                                    !
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-bold text-text-main truncate">Dokumen Menunggu Verifikasi</h3>
                                    <p class="text-[10px] text-text-body truncate">{{ $pendingDocsCount }} berkas jamaah sedang diverifikasi</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold bg-status-warning-bg text-status-warning px-2 py-0.5 rounded-full border border-status-warning-border shrink-0">
                                {{ $pendingDocsCount }} Berkas
                            </span>
                        </a>
                    @endif

                    @if(($pendingPaymentCount ?? 0) > 0)
                        <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                           class="bg-white border border-border rounded-2xl p-3 shadow-2xs flex items-center justify-between gap-3 active:scale-[0.99] transition-all">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-primary-light text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                    !
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-bold text-text-main truncate">Menunggu Pembayaran / DP</h3>
                                    <p class="text-[10px] text-text-body truncate">{{ $pendingPaymentCount }} pendaftaran belum lunas</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold bg-primary-light text-primary px-2 py-0.5 rounded-full border border-border-strong shrink-0">
                                {{ $pendingPaymentCount }} Booking
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- Mobile Section: Daftar Jamaah --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-bold uppercase tracking-wider text-text-muted">Daftar Jamaah Binaan</h2>
                <span class="text-[10px] text-text-muted">{{ $registrations->total() }} Total</span>
            </div>

            {{-- Tabs Switcher Mobile --}}
            <div class="grid grid-cols-2 gap-2 p-1 bg-sage rounded-2xl border border-border-strong">
                <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}" 
                   class="py-2 px-3 text-center rounded-xl text-xs font-bold transition-all {{ $currentTab === 'aktif' ? 'bg-jade text-white shadow-xs' : 'text-text-body hover:text-text-main' }}">
                    <span>Booking Aktif</span>
                    <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ $currentTab === 'aktif' ? 'bg-white/20 text-white' : 'bg-white text-text-body' }}">{{ $activeCount ?? 0 }}</span>
                </a>
                <a href="{{ route('agen.bookings.index', ['tab' => 'riwayat']) }}" 
                   class="py-2 px-3 text-center rounded-xl text-xs font-bold transition-all {{ $currentTab === 'riwayat' ? 'bg-jade text-white shadow-xs' : 'text-text-body hover:text-text-main' }}">
                    <span>Riwayat Selesai</span>
                    <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ $currentTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-white text-text-body' }}">{{ $historyCount ?? 0 }}</span>
                </a>
            </div>

            {{-- Mobile Search Form --}}
            <form method="GET" action="{{ route('agen.bookings.index') }}" class="flex gap-2">
                <input type="hidden" name="tab" value="{{ $currentTab }}">
                <div class="relative flex-grow">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari jamaah atau nomor registrasi..."
                           class="w-full h-10 pl-9 pr-3 rounded-xl border border-sand bg-white text-xs text-text-main placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-jade/20 focus:border-jade transition-all">
                    <svg class="w-3.5 h-3.5 text-text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <button type="submit" class="h-10 px-4 rounded-xl text-xs font-bold text-white bg-jade hover:bg-primary-hover active:scale-95 transition-all shadow-xs cursor-pointer">
                    Cari
                </button>
            </form>

            {{-- Mobile Cards List --}}
            <div class="space-y-2.5">
                @forelse($registrations as $reg)
                    <div class="bg-white rounded-2xl border border-sand p-3.5 shadow-2xs space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono font-bold text-[11px] bg-sage text-jade px-2.5 py-0.5 rounded-lg border border-sage-dark">
                                {{ $reg->registration_number }}
                            </span>
                            <x-status-badge :status="$reg->status" size="xs" />
                        </div>

                        <div class="min-w-0">
                            <h3 class="font-bold text-text-main text-sm truncate leading-snug">
                                {{ $reg->members->first()?->name ?? $reg->user?->name ?? 'Jamaah' }}
                            </h3>
                            <p class="text-xs text-text-body font-medium truncate mt-0.5">
                                {{ $reg->package->name }}
                                @if($reg->packageVariant)
                                    <span class="text-jade font-semibold">({{ $reg->packageVariant->name }})</span>
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center justify-between text-[11px] text-text-body pt-1 border-t border-border">
                            <span>{{ $reg->members->count() }} Anggota Jamaah</span>
                            <span>{{ $reg->created_at->translatedFormat('d M Y') }}</span>
                        </div>

                        <a href="{{ route('agen.bookings.show', $reg) }}" 
                           class="w-full inline-flex items-center justify-center gap-1.5 min-h-[40px] py-2 px-3 rounded-xl text-xs font-bold text-jade bg-sage hover:bg-border border border-border-strong transition-all shadow-2xs active:scale-95">
                            <span>Lihat Detail Booking</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-sand p-8 text-center text-text-body space-y-2">
                        <p class="font-bold text-text-main text-xs">Belum Ada Data Booking</p>
                        <p class="text-[11px]">Tidak ada booking yang ditemukan pada filter ini.</p>
                    </div>
                @endforelse

                @if($registrations->hasPages())
                    <div class="pt-2">
                        {{ $registrations->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. KHUSUS TAMPILAN DESKTOP & TABLET LEBAR (>= 1024px)
         Mempertahankan Desain Desktop yang Sudah Ada Tanpa Perubahan
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="agent-dashboard-surface max-w-[1600px] mx-auto w-full space-y-6 pb-12">
        
        {{-- Header Desktop Khusus Agen --}}
        <div class="agent-dashboard-hero">
            <div class="agent-hero-content">
                <span class="agent-hero-role">Konsultan &amp; Mitra Keagenan</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Selamat datang, {{ explode(' ', auth()->user()->name)[0] }}!
                </h1>
                <p class="text-xs sm:text-sm leading-relaxed">Pantau pendaftaran dan perjalanan jamaah binaan Anda dalam satu halaman.</p>

                <div class="w-full">
                    <div class="agent-hero-metrics grid grid-cols-2 sm:grid-cols-4 gap-3 w-full" aria-label="Ringkasan jamaah binaan">
                        <div><span>Jamaah Binaan</span><strong>{{ $totalMembersCount ?? $totalCount }}</strong></div>
                        <div><span>Booking Aktif</span><strong>{{ $activeCount ?? 0 }}</strong></div>
                        <div><span>Riwayat Selesai</span><strong>{{ $historyCount ?? 0 }}</strong></div>
                        <div><span>Perlu Tindakan</span><strong>{{ $totalActionCount }}</strong></div>
                    </div>
                    @if(!empty($agentCode))
                    <div class="agent-referral-strip mt-3 flex w-full flex-col gap-2.5 rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 text-xs sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2 text-white/85">
                        <span>Kode referral Anda: <strong class="font-mono text-white" id="agent-referral-code">{{ $agentCode }}</strong></span>
                        <button type="button" data-copy-value="{{ $agentCode }}" data-copy-success="Kode disalin" class="rounded-lg border border-white/20 bg-white/10 px-2.5 py-1 font-semibold text-white hover:bg-white/20 transition-colors cursor-pointer">Salin kode</button>
                    </div>
                    <div class="relative flex flex-wrap items-center gap-2" data-referral-share>
                        <button type="button" data-share-button class="rounded-lg bg-white px-3.5 py-1.5 font-semibold text-primary hover:bg-sage transition-colors cursor-pointer">Bagikan</button>
                        <div data-share-menu class="absolute right-0 top-full z-20 mt-2 hidden w-52 rounded-xl border border-border bg-white p-2 text-ink shadow-lg" role="menu" aria-label="Pilihan berbagi">
                            <a data-share-link="whatsapp" class="block rounded-lg px-3 py-2 hover:bg-sage" target="_blank" rel="noopener">WhatsApp</a>
                            <a data-share-link="telegram" class="block rounded-lg px-3 py-2 hover:bg-sage" target="_blank" rel="noopener">Telegram</a>
                            <a data-share-link="facebook" class="block rounded-lg px-3 py-2 hover:bg-sage" target="_blank" rel="noopener">Facebook</a>
                            <a data-share-link="x" class="block rounded-lg px-3 py-2 hover:bg-sage" target="_blank" rel="noopener">X</a>
                            <button type="button" data-copy-value="{{ $referralUrl }}" data-copy-success="Link disalin" class="block w-full rounded-lg px-3 py-2 text-left hover:bg-sage">Salin link</button>
                            <button type="button" data-copy-value="{{ $shareMessage }}" data-copy-success="Pesan disalin" class="block w-full rounded-lg px-3 py-2 text-left hover:bg-sage">Salin pesan untuk TikTok / Instagram</button>
                        </div>
                        <span data-share-feedback class="w-full text-right text-[11px] font-semibold text-white/90 sm:absolute sm:right-0 sm:top-full sm:mt-1" role="status" aria-live="polite"></span>
                    </div>
                    </div>
                    @endif
                </div>

                <a href="{{ route('agen.manual-registration.create') }}" class="agent-hero-action">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Daftarkan Jamaah Baru</span>
                </a>
            </div>

            <div class="agent-hero-art" aria-hidden="true">
                <div class="agent-hero-art-card">
                    <svg viewBox="0 0 220 190" fill="none">
                        <path d="M48 82h124v82H48z" fill="#F4FAF6"/>
                        <path d="M40 78h140v18H40z" fill="#C7EFDA"/>
                        <path d="M55 98h110v66H55z" fill="#E7F4EC"/>
                        <path d="M100 112h20v52h-20z" fill="#176447"/>
                        <path d="M52 116h35v30H52zm81 0h35v30h-35z" fill="#B9E5CF"/>
                        <path d="M110 29c-11 12-17 24-17 36h34c0-12-6-24-17-36Z" fill="#C7EFDA"/>
                        <path d="M81 64h58v13H81z" fill="#D9F2E6"/>
                        <circle cx="44" cy="50" r="4" fill="#D9F2E6"/><circle cx="174" cy="46" r="5" fill="#D9F2E6"/>
                        <path d="M30 170h160" stroke="#B7D7C6" stroke-width="6" stroke-linecap="round"/>
                        <path d="M55 108h29m49 0h29" stroke="#176447" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="agent-hero-art-caption">Perjalanan menuju Baitullah</span>
            </div>
        </div>

        {{-- Desktop Tab Navigasi & Pencarian --}}
        <div class="agent-dashboard-list bg-white rounded-3xl border border-sand shadow-xs overflow-hidden">
            
            {{-- Header Tab & Search Bar --}}
            <div class="p-4 sm:p-6 border-b border-sand bg-paper/60 space-y-4">
                
                {{-- Baris Tab --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('agen.bookings.index', ['tab' => 'aktif']) }}"
                       class="inline-flex items-center gap-2.5 min-h-[44px] px-4 py-2 rounded-xl font-bold text-xs sm:text-sm transition-all shrink-0 cursor-pointer {{ $currentTab === 'aktif' ? 'bg-jade text-white shadow-xs' : 'bg-white text-text-body border border-sand hover:text-text-main hover:border-border-strong' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                        </svg>
                        <span>Booking Aktif</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'aktif' ? 'bg-white/20 text-white' : 'bg-sage text-jade' }}">
                            {{ $activeCount ?? 0 }}
                        </span>
                    </a>

                    <a href="{{ route('agen.bookings.index', ['tab' => 'riwayat']) }}"
                       class="inline-flex items-center gap-2.5 min-h-[44px] px-4 py-2 rounded-xl font-bold text-xs sm:text-sm transition-all shrink-0 cursor-pointer {{ $currentTab === 'riwayat' ? 'bg-jade text-white shadow-xs' : 'bg-white text-text-body border border-sand hover:text-text-main hover:border-border-strong' }}">
                        <svg class="w-4 h-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Riwayat Selesai</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-mono font-semibold {{ $currentTab === 'riwayat' ? 'bg-white/20 text-white' : 'bg-sage text-text-body' }}">
                            {{ $historyCount ?? 0 }}
                        </span>
                    </a>
                </div>

                {{-- Form Pencarian --}}
                <form method="GET" action="{{ route('agen.bookings.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <input type="hidden" name="tab" value="{{ $currentTab }}">
                    <div class="relative flex-grow">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari nama jamaah, paket perjalanan, atau nomor registrasi..."
                               class="w-full h-11 pl-10 pr-4 rounded-xl border border-sand bg-white text-xs sm:text-sm text-text-main placeholder:text-text-muted focus:outline-none focus:ring-2 focus:ring-jade/20 focus:border-jade transition-all">
                        <svg class="w-4 h-4 text-text-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit" class="h-11 px-5 rounded-xl text-xs sm:text-sm font-bold text-white bg-jade hover:bg-primary-hover transition-all inline-flex items-center justify-center gap-1.5 shadow-xs w-full sm:w-auto cursor-pointer">
                            <span>Cari</span>
                        </button>
                        @if(request('search'))
                            <a href="{{ route('agen.bookings.index', ['tab' => $currentTab]) }}" class="h-11 px-3.5 rounded-xl text-xs font-semibold text-text-body bg-sage hover:bg-border transition-colors inline-flex items-center justify-center cursor-pointer">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Desktop --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm border-collapse">
                    <thead class="bg-paper text-text-main uppercase text-[11px] font-bold tracking-wider border-b border-sand">
                        <tr>
                            <th class="py-3.5 px-4 w-12 text-center whitespace-nowrap">No</th>
                            <th class="py-3.5 px-5 whitespace-nowrap">No. Registrasi</th>
                            <th class="py-3.5 px-4">Nama Jamaah</th>
                            <th class="py-3.5 px-4">Paket Pilihan</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Anggota</th>
                            <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Tanggal Booking</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand/80 bg-white">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-paper transition-colors group">
                                <td class="py-4 px-4 text-center text-text-body align-middle">{{ ($registrations->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs bg-sage text-jade px-2.5 py-1 rounded-lg border border-sage-dark inline-flex items-center gap-1.5">
                                        {{ $reg->registration_number }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-bold text-text-main">{{ $reg->members->first()?->name ?? $reg->user?->name ?? 'Jamaah' }}</td>
                                <td class="py-4 px-4 font-semibold text-text-main">
                                    {{ $reg->package->name }}
                                    @if($reg->packageVariant)
                                        <span class="text-xs text-text-body block font-normal">{{ $reg->packageVariant->name }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <span class="font-bold text-jade">{{ $reg->members->count() }}</span> Orang
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <x-status-badge :status="$reg->status" size="xs" />
                                </td>
                                <td class="py-4 px-4 text-text-body whitespace-nowrap">
                                    {{ $reg->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('agen.bookings.show', $reg) }}" 
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-jade bg-sage hover:bg-border border border-border-strong transition-all shadow-2xs">
                                        <span>Lihat Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 px-4 text-center text-text-body">
                                    Belum ada booking yang ditemukan pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($registrations->hasPages())
                <div class="p-4 border-t border-sand bg-paper">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>

    </div>
    @push('styles')
    <style>
        body:has(.agent-dashboard-surface),
        main:has(.agent-dashboard-surface) { background: #fff !important; }
        .agent-referral-strip {
            max-width: 800px;
            border-color: #dfe6dc !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 14px rgb(15 45 32 / .04);
        }
        .agent-dashboard-hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            align-items: center;
            gap: 1.5rem;
            position: relative;
            isolation: isolate;
            padding: 1.6rem 1.8rem;
            border: 0 !important;
            border-radius: 26px !important;
            background: #104a36 !important;
            box-shadow: 0 14px 30px rgb(9 42 31 / .14) !important;
        }
        .agent-hero-content { position: relative; z-index: 1; min-width: 0; }
        .agent-hero-role { display: inline-flex; align-items: center; margin-bottom: .75rem; padding: .38rem .8rem; border: 1px solid rgb(255 255 255 / .2); border-radius: 999px; background: rgb(255 255 255 / .1); color: #d8f1e3; font-size: .68rem; font-weight: 750; letter-spacing: .08em; text-transform: uppercase; }
        .agent-hero-metrics { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .6rem; max-width: 800px; margin-top: 1.1rem; }
        .agent-hero-metrics > div { min-width: 0; padding: .7rem .75rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .09); }
        .agent-hero-metrics span, .agent-hero-metrics strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .agent-hero-metrics span { color: #c6ded1; font-size: .64rem; font-weight: 600; }
        .agent-hero-metrics strong { margin-top: .18rem; color: #fff; font-size: 1.05rem; font-weight: 800; }
        .agent-hero-note { display: flex; align-items: flex-start; gap: .65rem; max-width: 800px; margin-top: .65rem; padding: .68rem .85rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 15px; background: rgb(255 255 255 / .08); }
        .agent-hero-note > span { color: #c7efda; font-family: Georgia, serif; font-size: 1.6rem; font-weight: 700; line-height: 1; }
        .agent-hero-note p { color: #d9e8df !important; font-size: .72rem; line-height: 1.45; }
        .agent-hero-action { display: inline-flex; align-items: center; justify-content: center; gap: .55rem; margin-top: .9rem; padding: .72rem 1rem; border: 1px solid #c7efda; border-radius: 13px; background: #c7efda; color: #173a2b !important; font-size: .78rem; font-weight: 750; box-shadow: 0 8px 18px rgb(0 0 0 / .12); transition: background .18s, transform .18s; }
        .agent-hero-action:hover { background: #aee2c8 !important; transform: translateY(-1px); }
        .agent-hero-art { position: relative; z-index: 1; display: grid; justify-items: center; gap: .55rem; }
        .agent-hero-art-card { width: min(100%, 250px); padding: .65rem; border: 1px solid rgb(255 255 255 / .12); border-radius: 24px; background: rgb(255 255 255 / .08); }
        .agent-hero-art svg { display: block; width: 100%; height: auto; }
        .agent-hero-art-caption { color: #c6ded1; font-size: .68rem; font-weight: 650; letter-spacing: .02em; }
        .agent-dashboard-hero::before {
            content: "";
            position: absolute;
            z-index: 0;
            top: -300px;
            right: -12%;
            width: 500px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: transparent;
            border: 1px solid rgb(255 255 255 / .06);
            outline: 1px solid rgb(255 255 255 / .05);
            outline-offset: 40px;
            pointer-events: none;
        }
        .agent-dashboard-hero > :not(.absolute) { position: relative; z-index: 1; }
        .agent-dashboard-hero > .absolute { display: none !important; }
        .agent-dashboard-hero p { color: #d6e4da !important; }
        .agent-dashboard-hero h1 { color: #fff !important; font-family: var(--font-display); letter-spacing: -.025em; }
        .agent-dashboard-hero .text-accent { color: #e3efcf !important; }
        .agent-dashboard-hero .bg-white\/10 { background: rgb(255 255 255 / .08) !important; }
        .agent-dashboard-hero .border-white\/15 { border-color: rgb(233 245 221 / .24) !important; }
        .agent-dashboard-list {
            border-color: #e1e7df !important;
            border-radius: 18px !important;
            box-shadow: 0 6px 20px rgb(15 45 32 / .05) !important;
        }
        .agent-dashboard-list .bg-paper { background: #fff !important; }
        @media (max-width: 639px) {
            .agent-dashboard-hero { grid-template-columns: minmax(0, 1fr); gap: 1rem; padding: 1.2rem !important; border-radius: 20px !important; }
            .agent-dashboard-hero::before { right: -48%; top: -330px; width: 420px; }
            .agent-hero-metrics { grid-template-columns: minmax(0, 1fr); gap: .45rem; margin-top: .9rem; }
            .agent-hero-metrics > div { padding: .6rem .65rem; }
            .agent-hero-metrics strong { font-size: .95rem; }
            .agent-hero-art { display: none; }
            .agent-dashboard-list { border-radius: 15px !important; }
        }
        @media (min-width: 640px) and (max-width: 1199px) { .agent-hero-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 640px) and (max-width: 899px) { .agent-dashboard-hero { grid-template-columns: minmax(0, 1fr) 190px; } .agent-hero-art-card { width: 190px; } }
    </style>
    @endpush
</x-layouts.admin>
