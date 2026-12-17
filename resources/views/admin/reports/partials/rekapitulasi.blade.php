{{-- 5 Executive Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Total Pendaftar</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalRegistrations'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">{{ $summary['totalPax'] }} pax terdaftar</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Jamaah Terkonfirmasi</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalConfirmedPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Pax sudah terkonfirmasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Total Pemasukan</span>
            <span class="text-lg sm:text-xl font-extrabold text-status-success mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalPaid'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Pembayaran masuk terverifikasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-warning uppercase tracking-wider block font-bold">Total Piutang</span>
            <span class="text-lg sm:text-xl font-extrabold text-status-warning mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalOutstanding'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Dari tagihan Rp {{ number_format($summary['totalContract'], 0, ',', '.') }}</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Jamaah Siap Berangkat</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalReadyPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Status sudah berangkat</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
        </div>
    </div>
</div>

{{-- Grafik Tren Pendaftaran & Pemasukan --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden mb-6" style="animation: fadeSlideUp 0.35s ease both">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-primary">Tren Pendaftaran &amp; Pemasukan</h3>
            <p class="text-xs text-text-body">Pergerakan jumlah pendaftaran dan kas masuk sepanjang periode aktif.</p>
        </div>
        <div class="flex items-center gap-3 text-[11px] font-semibold">
            <span class="inline-flex items-center gap-1.5 text-primary">
                <span class="w-2.5 h-2.5 rounded-full bg-primary"></span> Pendaftaran (booking)
            </span>
            <span class="inline-flex items-center gap-1.5 text-status-success">
                <span class="w-2.5 h-2.5 rounded-full bg-status-success"></span> Pemasukan (Rp)
            </span>
        </div>
    </div>
    <div class="p-3.5 sm:p-5">
        @if(empty($chartLabels))
            <div class="py-10 text-center text-text-body text-xs">
                Belum ada data tren pada periode yang dipilih.
            </div>
        @else
            <div class="relative h-64 sm:h-72">
                <canvas id="reportTrendChart"></canvas>
            </div>
        @endif
    </div>
</div>

{{-- Tabel 1: Rekapitulasi Berdasarkan Paket Ibadah --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden mb-6">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper flex items-center justify-between">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-primary">1. Rekapitulasi Berdasarkan Paket Ibadah</h3>
            <p class="text-xs text-text-body">Performa okupansi kuota dan penerimaan kas per paket perjalanan.</p>
        </div>
        <span class="text-xs font-bold text-primary bg-sage px-2.5 py-1 rounded-lg">
            {{ $packageBreakdown->count() }} Paket
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 sm:px-6 w-12 text-center">No</th>
                    <th class="py-3 px-4">Nama Paket & Jadwal</th>
                    <th class="py-3 px-4 text-center">Kuota & Keterisian</th>
                    <th class="py-3 px-4 text-center">Booking</th>
                    <th class="py-3 px-4 text-center">Pax</th>
                    <th class="py-3 px-4 text-right">Nilai Kontrak</th>
                    <th class="py-3 px-4 text-right">Kas Masuk</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Sisa Piutang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($packageBreakdown as $idx => $pb)
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 text-center text-text-body font-semibold">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-ink">{{ $pb['package']->name }}</div>
                            <div class="text-[11px] text-text-body">
                                Berangkat: {{ $pb['package']->departure_date ? $pb['package']->departure_date->format('d M Y') : '-' }} &bull; Program {{ $pb['package']->duration ?? 9 }} Hari
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center justify-between text-[11px] mb-1">
                                <span class="font-medium text-text-body">{{ $pb['pax_count'] }} / {{ $pb['package']->quota }} Kursi</span>
                                <span class="font-bold {{ $pb['fill_percentage'] >= 100 ? 'text-status-danger' : 'text-primary' }}">{{ $pb['fill_percentage'] }}%</span>
                            </div>
                            <div class="w-full bg-sage rounded-full h-1.5 overflow-hidden">
                                <div class="h-1.5 rounded-full {{ $pb['fill_percentage'] >= 100 ? 'bg-status-danger' : 'bg-primary' }}" style="width: {{ min(100, $pb['fill_percentage']) }}%"></div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center font-medium text-ink">
                            {{ $pb['booking_count'] }}
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-primary">
                            {{ $pb['pax_count'] }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-ink">
                            Rp {{ number_format($pb['contract_value'], 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-status-success">
                            Rp {{ number_format($pb['paid_value'], 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right font-bold {{ $pb['outstanding_value'] > 0 ? 'text-status-warning' : 'text-status-success' }}">
                            Rp {{ number_format($pb['outstanding_value'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-text-body">
                            Tidak ada data paket aktif pada periode yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel 2: Rekap per Agen --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden mb-6">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-primary">2. Rekap per Agen</h3>
            <p class="text-xs text-text-body">Kontribusi pendaftaran tiap agen. Klik nama agen untuk melihat daftar jamaahnya.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 sm:px-6 w-12 text-center">No</th>
                    <th class="py-3 px-4">Nama Agen</th>
                    <th class="py-3 px-4 text-center">Jumlah Pendaftar</th>
                    <th class="py-3 px-4 text-center">Jamaah Terkonfirmasi</th>
                    <th class="py-3 px-4 sm:px-6 text-right">Total Pembayaran Masuk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($agentRecap as $idx => $ar)
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 text-center text-text-body font-semibold">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($ar['is_direct'])
                                <span class="inline-flex items-center gap-1.5 font-bold text-text-body">
                                    <span class="w-2 h-2 rounded-full bg-text-muted"></span>
                                    {{ $ar['label'] }}
                                </span>
                            @else
                                <a href="{{ route('admin.reports.index', array_merge($filterParams, ['tab' => 'pendaftaran-jamaah', 'agent_id' => $ar['agent_id']])) }}"
                                   class="inline-flex items-center gap-1.5 font-bold text-primary hover:underline">
                                    <span class="w-6 h-6 rounded-full bg-sage text-primary flex items-center justify-center text-[10px] font-extrabold shrink-0">
                                        {{ strtoupper(mb_substr($ar['label'], 0, 1)) }}
                                    </span>
                                    <span>{{ $ar['label'] }}</span>
                                    @if($ar['agent'] && $ar['agent']->agent_code)
                                        <span class="font-mono text-[10px] text-text-body font-normal">{{ $ar['agent']->agent_code }}</span>
                                    @endif
                                </a>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-ink">
                            {{ $ar['registration_count'] }}
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-primary">
                            {{ $ar['confirmed_pax'] }}
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-right font-bold text-status-success">
                            Rp {{ number_format($ar['paid_value'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-text-body">
                            Tidak ada data agen pada periode yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel 3: Rekapitulasi Berdasarkan Status Alur Pendaftaran --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper flex items-center justify-between">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-primary">3. Rekapitulasi Berdasarkan Status Alur Pendaftaran</h3>
            <p class="text-xs text-text-body">Distribusi tahapan pendaftaran jamaah dalam siklus sistem.</p>
        </div>
        <span class="text-xs font-bold text-primary bg-sage px-2.5 py-1 rounded-lg">
            10 Tahapan
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-4 sm:px-6 w-12 text-center">No</th>
                    <th class="py-3 px-4">Tahapan / Status</th>
                    <th class="py-3 px-4 text-center">Jumlah Booking</th>
                    <th class="py-3 px-4 text-center">Jumlah Pax</th>
                    <th class="py-3 px-4 text-right">Nilai Kontrak</th>
                    <th class="py-3 px-4 sm:px-6 text-center">Proporsi Booking</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($statusBreakdown as $idx => $sb)
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3.5 px-4 sm:px-6 text-center text-text-body font-semibold">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-ink">{{ $sb['label'] }}</span>
                            <span class="font-mono text-[10px] text-text-body block">{{ $sb['code'] }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-ink">
                            {{ $sb['booking_count'] }}
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-primary">
                            {{ $sb['pax_count'] }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-ink">
                            Rp {{ number_format($sb['contract_value'], 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 sm:px-6 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $sb['percentage'] > 0 ? 'bg-sage text-primary' : 'text-text-muted' }}">
                                {{ $sb['percentage'] }}%
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('reportTrendChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const labels = @json($chartLabels ?? []);
        const regData = @json($registrationChartData ?? []);
        const payData = @json($paymentChartData ?? []);

        const compactRupiah = (value) => {
            const n = Number(value) || 0;
            if (Math.abs(n) >= 1_000_000_000) return 'Rp ' + (n / 1_000_000_000).toFixed(1).replace('.', ',') + ' M';
            if (Math.abs(n) >= 1_000_000) return 'Rp ' + (n / 1_000_000).toFixed(1).replace('.', ',') + ' jt';
            if (Math.abs(n) >= 1_000) return 'Rp ' + (n / 1_000).toFixed(0) + ' rb';
            return 'Rp ' + n;
        };

        new Chart(canvas.getContext('2d'), {
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Pendaftaran',
                        data: regData,
                        borderColor: '#1B3B2B',
                        backgroundColor: 'rgba(27, 59, 43, 0.08)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                        pointBackgroundColor: '#1B3B2B',
                        pointHoverRadius: 5,
                        yAxisID: 'y',
                    },
                    {
                        type: 'bar',
                        label: 'Pemasukan',
                        data: payData,
                        backgroundColor: 'rgba(34, 139, 94, 0.55)',
                        hoverBackgroundColor: 'rgba(34, 139, 94, 0.8)',
                        borderRadius: 6,
                        maxBarThickness: 34,
                        yAxisID: 'y1',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1B3B2B',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ctx.dataset.yAxisID === 'y1'
                                ? `Pemasukan: Rp ${new Intl.NumberFormat('id-ID').format(Number(ctx.parsed.y) || 0)}`
                                : `Pendaftaran: ${ctx.parsed.y} booking`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#6B7280', font: { size: 10, weight: '600' }, maxRotation: 45, minRotation: 0 },
                    },
                    y: {
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { color: '#6B7280', font: { size: 10 }, precision: 0 },
                        title: { display: true, text: 'Booking', color: '#6B7280', font: { size: 10, weight: '700' } },
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: {
                            color: '#228B5E',
                            font: { size: 10 },
                            callback: (value) => compactRupiah(value),
                        },
                        title: { display: true, text: 'Pemasukan', color: '#228B5E', font: { size: 10, weight: '700' } },
                    },
                },
            },
        });
    });
</script>
@endpush
