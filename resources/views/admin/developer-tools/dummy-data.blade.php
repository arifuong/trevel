<x-layouts.admin title="Generate Data Dummy — PT. Zein Internasional">
    <div class="space-y-6 max-w-5xl">
        {{-- Header --}}
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-text-muted mb-1">
                <span>Pengaturan</span>
                <span>/</span>
                <span>Developer Tools</span>
            </div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">Generate Data Dummy</h1>
            <p class="text-sm text-text-body">Buat data simulasi paket dan jamaah lengkap dengan relasi untuk pengujian. Seluruh data dummy ditandai khusus dan dapat dihapus kembali tanpa menyentuh data asli.</p>
        </div>

        @if($isProduction)
            <div class="rounded-2xl border border-status-danger-border bg-status-danger-bg px-5 py-4 text-sm text-status-danger">
                Fitur Generate Data Dummy dinonaktifkan pada lingkungan production.
            </div>
        @endif

        {{-- Ringkasan Hasil Aksi Terakhir --}}
        @if(session('dummy_result'))
            @php($result = session('dummy_result'))
            <div class="rounded-2xl border border-border-strong bg-sage/40 p-5 space-y-3">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-sm font-semibold text-ink">{{ $result['label'] }} — Ringkasan</p>
                    <span class="text-[11px] font-medium text-text-muted">{{ number_format((float) $result['duration_ms'], 1, ',', '.') }} ms</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="rounded-xl bg-white border border-border p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-text-muted">Berhasil</p>
                        <p class="text-lg font-bold text-ink">{{ $result['created'] }}</p>
                    </div>
                    <div class="rounded-xl bg-white border border-border p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-text-muted">Gagal</p>
                        <p class="text-lg font-bold {{ $result['failed'] > 0 ? 'text-status-danger' : 'text-ink' }}">{{ $result['failed'] }}</p>
                    </div>
                    <div class="rounded-xl bg-white border border-border p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-text-muted">Relasi Dibuat/Proses</p>
                        <p class="text-lg font-bold text-ink">{{ $result['relations'] }}</p>
                    </div>
                    <div class="rounded-xl bg-white border border-border p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-text-muted">Dilewati</p>
                        <p class="text-lg font-bold text-ink">{{ $result['skipped'] }}</p>
                    </div>
                </div>
                @if(!empty($result['errors']))
                    <ul class="text-xs text-status-danger space-y-1 list-disc pl-5">
                        @foreach($result['errors'] as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        {{-- Data Dummy Tersimpan --}}
        <div class="bg-white rounded-2xl border border-border p-6 shadow-xs">
            <div class="flex items-start gap-3 border-b border-border pb-4 mb-4">
                <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125'"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-ink">Data Dummy Tersimpan</h2>
                    <p class="text-xs text-text-body">Jumlah record dengan penanda <span class="font-mono text-[11px] bg-canvas px-1.5 py-0.5 rounded border border-border">is_dummy = true</span>.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach([
                    'packages' => 'Paket',
                    'variants' => 'Varian Paket',
                    'registrations' => 'Pendaftaran',
                    'jamaah' => 'Jamaah',
                    'users' => 'Akun Jamaah',
                    'invoices' => 'Invoice',
                    'payments' => 'Pembayaran',
                    'documents' => 'Dokumen',
                    'hotels' => 'Hotel',
                    'airlines' => 'Maskapai',
                ] as $key => $label)
                    <div class="rounded-xl border border-border bg-canvas/60 p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-text-muted">{{ $label }}</p>
                        <p class="text-lg font-bold text-ink">{{ number_format($stats[$key] ?? 0, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Dua Kartu Generator --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Dummy Paket --}}
            <div class="bg-white rounded-2xl border border-border p-6 shadow-xs space-y-5">
                <div class="flex items-start gap-3 border-b border-border pb-4">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.5l9.75-4.5 9.75 4.5m-19.5 0l9.75 4.5m-9.75-4.5v9l9.75 4.5m0-9l9.75-4.5m-9.75 4.5v9m9.75-13.5v9L12 21m0-13.5L2.25 7.5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-ink">Dummy Paket</h2>
                        <p class="text-xs text-text-body">Paket umrah (Reguler, VIP, Plus Turki, Plus Dubai, Ramadhan, Akhir Tahun, Promo, Keluarga) lengkap dengan varian, harga kamar, include/exclude, hotel, dan maskapai.</p>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-2">Pilih Jumlah</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($packageCounts as $count)
                            <form action="{{ route('admin.dummy-data.packages.generate') }}" method="POST" onsubmit="return confirm('Generate {{ $count }} paket dummy?');">
                                @csrf
                                <input type="hidden" name="count" value="{{ $count }}">
                                <button type="submit" @disabled($isProduction)
                                    class="w-full rounded-xl border border-border bg-canvas px-3 py-2.5 text-sm font-semibold text-ink hover:bg-sage hover:border-border-strong transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    {{ $count }} Paket
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-border pt-4">
                    <form action="{{ route('admin.dummy-data.packages.destroy') }}" method="POST" onsubmit="return confirm('Hapus semua data dummy PAKET? Paket yang masih direferensikan pendaftaran akan dilewati. Data asli tidak tersentuh.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" @disabled($isProduction)
                            class="w-full rounded-xl border border-status-danger-border bg-status-danger-bg px-4 py-2.5 text-sm font-semibold text-status-danger hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed">
                            Hapus Dummy Paket ({{ $stats['packages'] }})
                        </button>
                    </form>
                    <p class="text-[11px] text-text-muted mt-2">Hanya menghapus paket dengan penanda dummy. Paket yang masih dipakai pendaftaran dummy maupun asli akan dilewati.</p>
                </div>
            </div>

            {{-- Dummy Jamaah --}}
            <div class="bg-white rounded-2xl border border-border p-6 shadow-xs space-y-5">
                <div class="flex items-start gap-3 border-b border-border pb-4">
                    <div class="w-10 h-10 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-ink">Dummy Jamaah</h2>
                        <p class="text-xs text-text-body">Pendaftaran jamaah dummy (1–2 anggota) dengan akun, dokumen, invoice, pembayaran, verifikasi, dan pembatalan sesuai status resmi aplikasi.</p>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-semibold text-text-muted uppercase tracking-wider mb-2">Pilih Jumlah</p>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($jamaahCounts as $count)
                            <form action="{{ route('admin.dummy-data.jamaah.generate') }}" method="POST" onsubmit="return confirm('Generate {{ $count }} pendaftaran jamaah dummy?');">
                                @csrf
                                <input type="hidden" name="count" value="{{ $count }}">
                                <button type="submit" @disabled($isProduction)
                                    class="w-full rounded-xl border border-border bg-canvas px-3 py-2.5 text-sm font-semibold text-ink hover:bg-sage hover:border-border-strong transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    {{ $count }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-text-muted mt-2">Membutuhkan paket dummy yang sudah dibuat terlebih dahulu.</p>
                </div>

                <div class="border-t border-border pt-4">
                    <form action="{{ route('admin.dummy-data.jamaah.destroy') }}" method="POST" onsubmit="return confirm('Hapus semua data dummy JAMAAH (pendaftaran, anggota, dokumen, pembayaran, invoice, akun)? Data asli tidak tersentuh.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" @disabled($isProduction)
                            class="w-full rounded-xl border border-status-danger-border bg-status-danger-bg px-4 py-2.5 text-sm font-semibold text-status-danger hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed">
                            Hapus Dummy Jamaah ({{ $stats['registrations'] }} pendaftaran / {{ $stats['jamaah'] }} jamaah)
                        </button>
                    </form>
                    <p class="text-[11px] text-text-muted mt-2">Hanya menghapus pendaftaran, anggota, akun, dokumen, pembayaran, dan invoice bertanda dummy.</p>
                </div>
            </div>
        </div>

        {{-- Hapus Semua --}}
        <div class="bg-white rounded-2xl border border-status-danger-border p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-ink">Hapus Semua Data Dummy (Paket + Jamaah)</h2>
                <p class="text-xs text-text-body">Menghapus data dummy jamaah terlebih dahulu, lalu paket dummy yang tidak lagi direferensikan data asli. Aman untuk data produksi.</p>
            </div>
            <form action="{{ route('admin.dummy-data.all.destroy') }}" method="POST" onsubmit="return confirm('Hapus SEMUA data dummy (paket + jamaah)? Tindakan ini tidak dapat dibatalkan. Data asli tetap aman.');" class="shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" @disabled($isProduction)
                    class="w-full sm:w-auto rounded-xl bg-status-danger px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed">
                    Hapus Semua Data Dummy
                </button>
            </form>
        </div>
    </div>
</x-layouts.admin>
