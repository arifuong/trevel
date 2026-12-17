<x-layouts.jamaah :title="'Riwayat Perjalanan Ibadah — PT. Zein Internasional'">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">

        {{-- Breadcrumb & Header --}}
        <div class="space-y-2">
            <div class="flex items-center gap-2 text-xs text-text-body">
                <a href="{{ route('jamaah.dashboard') }}" class="hover:text-primary transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-ink font-semibold">Riwayat Perjalanan</span>
            </div>
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
                        Riwayat Perjalanan Ibadah
                    </h1>
                    <p class="text-xs sm:text-sm text-text-body mt-1">
                        Daftar perjalanan Umrah & Haji Khusus yang telah Anda selesaikan bersama PT. Zein Internasional.
                    </p>
                </div>
                <a href="{{ route('jamaah.registration.create') }}" 
                   class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-ink transition-all shadow-xs shrink-0">
                    <svg class="w-4 h-4 text-gold-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span>Daftar Paket Baru</span>
                </a>
            </div>
        </div>

        {{-- Daftar Perjalanan Selesai --}}
        @if($completedRegistrations->count() > 0)
            <div class="space-y-4">
                @foreach($completedRegistrations as $reg)
                    <div class="bg-white rounded-2xl border border-border p-5 sm:p-6 shadow-xs hover:border-primary/30 transition-all flex flex-col md:flex-row md:items-center justify-between gap-5">
                        
                        {{-- Info Utama Paket --}}
                        <div class="space-y-3 min-w-0 flex-1">
                            {{-- Baris Status & Nomor Registrasi --}}
                            <div class="flex items-center flex-wrap gap-2">
                                <x-status-badge status="selesai" size="sm" />
                                
                                <span class="font-mono text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-white text-primary border border-border-strong">
                                    {{ $reg->registration_number }}
                                </span>

                                <span class="text-[11px] text-text-body">
                                    Diselesaikan pada {{ $reg->updated_at->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            {{-- Nama Paket & Varian --}}
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-ink leading-snug">
                                    {{ $reg->package->name ?? 'Paket Ibadah' }}
                                </h3>
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-text-body">
                                    @if($reg->packageVariant)
                                        <span class="font-semibold text-primary bg-white px-2 py-0.5 rounded-md border border-border">
                                            {{ $reg->packageVariant->name }}
                                        </span>
                                    @endif
                                    <span class="capitalize">Kamar {{ $reg->room_type ?? 'Quad' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $reg->members->count() }} Jamaah</span>
                                </div>
                            </div>

                            {{-- Grid Info Ringkas --}}
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-1 text-xs">
                                <div class="bg-white rounded-xl p-2.5 border border-border">
                                    <span class="text-[10px] uppercase font-bold text-text-body/70 block">Keberangkatan</span>
                                    <span class="font-bold text-ink mt-0.5 block">
                                        {{ $reg->package?->departure_date ? \Carbon\Carbon::parse($reg->package->departure_date)->translatedFormat('d M Y') : 'TBA' }}
                                    </span>
                                    <span class="text-[10px] text-text-body">{{ $reg->package?->duration ?? 9 }} Hari</span>
                                </div>

                                <div class="bg-white rounded-xl p-2.5 border border-border">
                                    <span class="text-[10px] uppercase font-bold text-text-body/70 block">Total Biaya</span>
                                    <span class="font-bold text-status-success mt-0.5 block">
                                        Rp {{ number_format($reg->invoice->total_price ?? 0, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-status-success font-medium">Lunas 100%</span>
                                </div>

                                <div class="col-span-2 sm:col-span-1 bg-white rounded-xl p-2.5 border border-border">
                                    <span class="text-[10px] uppercase font-bold text-text-body/70 block">Status Ibadah</span>
                                    <span class="font-bold text-primary mt-0.5 block flex items-center gap-1">
                                        <span class="text-gold">★</span>
                                        <span>Tuntas Berangkat & Pulang</span>
                                    </span>
                                    <span class="text-[10px] text-text-body">Tahap 9 Selesai</span>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-col sm:flex-row md:flex-col gap-2 shrink-0 border-t md:border-t-0 md:border-l border-border pt-3 md:pt-0 md:pl-5">
                            <a href="{{ route('jamaah.my-registration', ['id' => $reg->id]) }}" 
                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-ink transition-all shadow-xs">
                                <span>Lihat Detail</span>
                                <svg class="w-3.5 h-3.5 text-gold-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>

                            @if($reg->invoice)
                                <a href="{{ route('documents.invoice.download', $reg->id) }}" 
                                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-primary bg-white hover:bg-border border border-border-strong transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    <span>Unduh Invoice</span>
                                </a>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($completedRegistrations->hasPages())
                <div class="pt-4">
                    {{ $completedRegistrations->links() }}
                </div>
            @endif

        @else
            {{-- Empty State Riwayat --}}
            <div class="bg-white rounded-2xl border border-border p-8 sm:p-12 text-center shadow-xs space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-white text-primary flex items-center justify-center mx-auto border border-border-strong">
                    <svg class="w-8 h-8" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="space-y-1.5">
                    <h2 class="text-xl font-bold text-ink">Belum Ada Riwayat Perjalanan</h2>
                    <p class="text-xs sm:text-sm text-text-body max-w-md mx-auto leading-relaxed">
                        Anda belum memiliki perjalanan ibadah yang telah selesai. Pendaftaran aktif Anda dapat dipantau melalui menu Pendaftaran.
                    </p>
                </div>
                <div class="pt-2 flex items-center justify-center gap-3">
                    <a href="{{ route('jamaah.dashboard') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-ink bg-white hover:bg-border border border-border-strong transition-colors">
                        &larr; Kembali ke Beranda
                    </a>
                    <a href="{{ route('jamaah.registration.create') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-primary hover:bg-ink transition-all shadow-xs">
                        Lihat Pilihan Paket
                    </a>
                </div>
            </div>
        @endif

    </div>

</x-layouts.jamaah>
