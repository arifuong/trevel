<x-layouts.admin title="Komisi Saya">
    <div class="space-y-5">
        <div><p class="text-xs font-bold uppercase tracking-widest text-gold">Kemitraan</p><h1 class="mt-1 text-2xl font-bold text-ink">Komisi Saya</h1><p class="mt-1 text-sm text-text-body">Komisi hanya menampilkan pendaftaran milik Anda.</p></div>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach(['estimated_total' => 'Diperkirakan', 'approved_total' => 'Disetujui', 'paid_total' => 'Dicairkan'] as $key => $label)
                <div class="rounded-2xl border border-border bg-white p-4"><p class="text-xs text-text-body">{{ $label }}</p><p class="mt-1 text-xl font-bold text-ink">Rp {{ number_format((float) ($totals->$key ?? 0), 0, ',', '.') }}</p></div>
            @endforeach
        </div>
        <div class="overflow-x-auto rounded-2xl border border-border bg-white">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase text-text-body"><tr><th class="p-4">Pendaftaran</th><th class="p-4">Jamaah</th><th class="p-4">Paket</th><th class="p-4">Komisi</th><th class="p-4">Status</th></tr></thead>
                <tbody class="divide-y divide-border">
                    @forelse($commissions as $commission)
                        <tr><td class="p-4">{{ $commission->registration->registration_number }}</td><td class="p-4">{{ $commission->registration->user->name }}</td><td class="p-4">{{ $commission->registration->package->name }}</td><td class="p-4 font-bold">Rp {{ number_format((float) $commission->amount, 0, ',', '.') }}</td><td class="p-4">{{ ['estimated' => 'Diperkirakan', 'approved' => 'Disetujui', 'paid' => 'Dicairkan'][$commission->status] ?? $commission->status }}</td></tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-text-body">Belum ada komisi. Komisi akan muncul jika Admin mengatur aturan untuk paket yang Anda daftarkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($commissions->hasPages())<div class="border-t border-border p-4">{{ $commissions->links() }}</div>@endif
        </div>
    </div>
</x-layouts.admin>
