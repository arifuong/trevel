<x-layouts.admin title="Komisi Agen">
    <div class="space-y-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-gold">Kemitraan</p>
            <h1 class="mt-1 text-2xl font-bold text-ink">Komisi Agen</h1>
            <p class="mt-1 text-sm text-text-body">Komisi dari aturan paket. Status disetujui otomatis setelah tagihan pendaftaran lunas.</p>
        </div>
        <form method="GET" class="flex flex-wrap gap-2 rounded-xl border border-border bg-white p-4">
            <select name="status" class="rounded-lg border border-border-strong px-3 py-2 text-sm"><option value="">Semua status</option>@foreach(['estimated' => 'Diperkirakan', 'approved' => 'Disetujui', 'paid' => 'Dicairkan'] as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select>
            <button class="rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white">Filter</button>
        </form>
        <div class="space-y-3 md:hidden">
            @forelse($commissions as $commission)
                <article class="rounded-xl border border-border bg-white p-4">
                    <div class="flex items-start justify-between gap-3"><div class="min-w-0"><h2 class="text-base font-semibold text-ink break-words">{{ $commission->registration->user->name }}</h2><p class="mt-1 text-xs text-text-body">{{ $commission->agent->name }} · {{ $commission->agent->agent_code }}</p><p class="mt-2 text-sm text-text-body break-words">{{ $commission->registration->package->name }}</p></div><span class="shrink-0 text-xs font-semibold text-primary">{{ ['estimated' => 'Diperkirakan', 'approved' => 'Disetujui', 'paid' => 'Dicairkan'][$commission->status] ?? $commission->status }}</span></div>
                    <div class="mt-3 flex items-center justify-between gap-3 border-t border-border pt-3"><strong class="text-sm text-ink">Rp {{ number_format((float) $commission->amount, 0, ',', '.') }}</strong>@if($commission->status === 'approved')<form method="POST" action="{{ route('admin.commissions.paid', $commission) }}">@csrf<button class="min-h-11 rounded-lg bg-status-success px-3 text-xs font-bold text-white">Tandai dicairkan</button></form>@elseif($commission->status === 'paid')<span class="text-xs text-text-body">{{ $commission->paid_at?->format('d M Y') }}</span>@else<span class="text-xs text-text-body">Menunggu pelunasan</span>@endif</div>
                </article>
            @empty
                <p class="rounded-xl border border-border bg-white p-4 text-sm text-text-body">Belum ada komisi.</p>
            @endforelse
            @if($commissions->hasPages())<div>{{ $commissions->links() }}</div>@endif
        </div>
        <div class="hidden overflow-x-auto rounded-2xl border border-border bg-white md:block">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase text-text-body"><tr><th class="p-4">Agen</th><th class="p-4">Pendaftaran</th><th class="p-4">Jamaah</th><th class="p-4">Komisi</th><th class="p-4">Status</th><th class="p-4">Tindakan</th></tr></thead>
                <tbody class="divide-y divide-border">
                    @forelse($commissions as $commission)
                        <tr>
                            <td class="p-4">{{ $commission->agent->name }}<span class="block text-xs text-text-body">{{ $commission->agent->agent_code }}</span></td>
                            <td class="p-4">{{ $commission->registration->registration_number }}<span class="block text-xs text-text-body">{{ $commission->registration->package->name }}</span></td>
                            <td class="p-4">{{ $commission->registration->user->name }}</td>
                            <td class="p-4 font-bold">Rp {{ number_format((float) $commission->amount, 0, ',', '.') }}</td>
                            <td class="p-4">{{ ['estimated' => 'Diperkirakan', 'approved' => 'Disetujui', 'paid' => 'Dicairkan'][$commission->status] ?? $commission->status }}</td>
                            <td class="p-4">@if($commission->status === 'approved')<form method="POST" action="{{ route('admin.commissions.paid', $commission) }}">@csrf<button class="rounded-lg bg-status-success px-3 py-2 text-xs font-bold text-white">Tandai Dicairkan</button></form>@elseif($commission->status === 'paid')<span class="text-xs text-text-body">{{ $commission->paid_at?->format('d M Y') }}</span>@else<span class="text-xs text-text-body">Menunggu jamaah lunas</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-text-body">Belum ada komisi. Aktifkan aturan komisi pada Pengaturan Sistem untuk pendaftaran berikutnya.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($commissions->hasPages())<div class="border-t border-border p-4">{{ $commissions->links() }}</div>@endif
        </div>
    </div>
</x-layouts.admin>
