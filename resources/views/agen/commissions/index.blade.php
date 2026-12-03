<x-layouts.admin title="Komisi Saya">
    <div class="space-y-5">
        <div><p class="text-xs font-bold uppercase tracking-widest text-gold">Kemitraan</p><h1 class="mt-1 text-2xl font-bold text-ink">Komisi Saya</h1><p class="mt-1 text-sm text-text-body">Komisi hanya menampilkan pendaftaran milik Anda.</p></div>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach(['estimated_total' => 'Diperkirakan', 'approved_total' => 'Disetujui', 'paid_total' => 'Dicairkan'] as $key => $label)
                <div class="rounded-2xl border border-border bg-white p-4"><p class="text-xs text-text-body">{{ $label }}</p><p class="mt-1 text-xl font-bold text-ink">Rp {{ number_format((float) ($totals->$key ?? 0), 0, ',', '.') }}</p></div>
            @endforeach
        </div>
        <div class="space-y-3 md:hidden">
            @forelse($commissions as $commission)
                <article class="rounded-xl border border-border bg-white p-4">
                    <div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs text-text-body">{{ $commission->registration->registration_number }}</p><h2 class="mt-1 text-base font-semibold text-ink break-words">{{ $commission->registration->user->name }}</h2><p class="mt-1 text-sm text-text-body break-words">{{ $commission->registration->package->name }}</p></div><span class="shrink-0 text-xs font-semibold text-primary">{{ ['estimated' => 'Diperkirakan', 'approved' => 'Disetujui', 'paid' => 'Dicairkan'][$commission->status] ?? $commission->status }}</span></div>
                    <p class="mt-3 border-t border-border pt-3 text-sm text-text-body">Komisi <strong class="ml-1 text-ink">Rp {{ number_format((float) $commission->amount, 0, ',', '.') }}</strong></p>
                </article>
            @empty
                <p class="rounded-xl border border-border bg-white p-4 text-sm text-text-body">Belum ada komisi.</p>
            @endforelse
            @if($commissions->hasPages())<div>{{ $commissions->links() }}</div>@endif
        </div>
        <div class="hidden overflow-x-auto rounded-2xl border border-border bg-white md:block">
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
