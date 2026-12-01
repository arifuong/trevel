{{-- 5 Executive Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Total Booking</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['totalRegistrations'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Semua status pendaftaran</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Jamaah</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalPax'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jiwa/Pax terdaftar</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Nilai Kontrak</span>
            <span class="text-lg sm:text-xl font-extrabold text-status-success mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalContract'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Akumulasi tagihan</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Kas Masuk</span>
            <span class="text-lg sm:text-xl font-extrabold text-ink mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalPaid'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Penerimaan kas bersih</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-warning uppercase tracking-wider block font-bold">Sisa Piutang</span>
            <span class="text-lg sm:text-xl font-extrabold text-status-warning mt-0.5 block leading-tight">
                Rp {{ number_format($summary['totalOutstanding'], 0, ',', '.') }}
            </span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Outstanding balance</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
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

{{-- Tabel 2: Rekapitulasi Berdasarkan Status Alur Pendaftaran --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper flex items-center justify-between">
        <div>
            <h3 class="text-sm sm:text-base font-bold text-primary">2. Rekapitulasi Berdasarkan Status Alur Pendaftaran</h3>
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
