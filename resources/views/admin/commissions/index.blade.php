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
        <div class="overflow-x-auto rounded-2xl border border-border bg-white">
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
