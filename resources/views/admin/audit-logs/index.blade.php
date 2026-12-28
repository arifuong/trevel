<x-layouts.admin title="Audit Log">
    <div class="space-y-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gold">Keamanan &amp; kepatuhan</p>
            <h1 class="mt-1 text-2xl font-bold text-ink">Audit Log</h1>
            <p class="mt-1 text-sm text-text-body">Riwayat tindakan penting oleh pengguna sistem.</p>
        </div>

        <form method="GET" class="flex flex-col gap-3 rounded-2xl border border-border bg-white p-4 sm:flex-row">
            <input name="search" value="{{ request('search') }}" placeholder="Cari pengguna atau keterangan" class="min-w-0 flex-1 rounded-xl border border-border-strong px-4 py-2.5 text-sm">
            <input name="action" value="{{ request('action') }}" placeholder="Filter jenis tindakan" class="min-w-0 flex-1 rounded-xl border border-border-strong px-4 py-2.5 text-sm">
            <button class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white">Cari</button>
        </form>

        <div class="overflow-x-auto rounded-2xl border border-border bg-white">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase text-text-body"><tr><th class="p-4 w-12 text-center">No</th><th class="p-4">Waktu</th><th class="p-4">Pelaku</th><th class="p-4">Tindakan</th><th class="p-4">Keterangan</th><th class="p-4">Alamat IP</th></tr></thead>
                <tbody class="divide-y divide-border">
                    @forelse($logs as $log)
                        <tr><td class="p-4 text-center text-text-body">{{ ($logs->firstItem() ?? 1) + $loop->index }}</td><td class="whitespace-nowrap p-4">{{ $log->created_at?->format('d M Y H:i:s') }}</td><td class="p-4">{{ $log->user?->name ?? 'Akun terhapus' }}</td><td class="p-4 font-mono text-xs">{{ $log->action }}</td><td class="p-4">{{ $log->description }}</td><td class="p-4 font-mono text-xs">{{ $log->ip_address ?? '-' }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-text-body">Belum ada catatan audit.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($logs->hasPages())<div class="border-t border-border p-4">{{ $logs->links() }}</div>@endif
        </div>
    </div>
</x-layouts.admin>
