<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran & Piutang — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 15mm; }
        body { font-family: sans-serif; font-size: 9.5px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 16px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 9px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 12px; font-size: 9.5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 6px 5px; font-size: 8.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 5px; font-size: 8.5px; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .badge-lunas { color: #047857; font-weight: bold; }
        .badge-belum { color: #B45309; font-weight: bold; }
        .footer { margin-top: 15px; font-size: 8px; color: #718096; text-align: right; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <h1 class="title">PT. ZEIN INTERNASIONAL</h1>
                <p class="subtitle">Izin Umrah PPIU Kemenag RI No. U.255/2020 &bull; Sistem Informasi Manajemen Travel</p>
            </td>
            <td class="text-right">
                <strong style="font-size: 13px; color: #1B3B2B;">LAPORAN PEMBAYARAN & PIUTANG</strong><br>
                <span style="font-size: 9px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    @php
        $totContract = $items->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
        $totPaid = $items->sum(fn($r) => (float)($r->invoice->total_paid ?? 0));
        $totOutstanding = $items->sum(fn($r) => (float)($r->invoice->remaining_balance ?? 0));
    @endphp

    <table class="meta-table">
        <tr>
            <td><strong>Total Transaksi:</strong> {{ $items->count() }} Booking</td>
            <td><strong>Total Nilai Kontrak:</strong> Rp {{ number_format($totContract, 0, ',', '.') }}</td>
            <td><strong>Total Pembayaran Masuk:</strong> Rp {{ number_format($totPaid, 0, ',', '.') }}</td>
            <td><strong>Total Piutang/Sisa:</strong> Rp {{ number_format($totOutstanding, 0, ',', '.') }}</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="9%">No. Registrasi</th>
                <th width="13%">Nama Pemesan</th>
                <th width="14%">Paket Ibadah</th>
                <th width="10%">Agen</th>
                <th width="11%" class="text-right">Total Biaya</th>
                <th width="11%" class="text-right">Total Dibayar</th>
                <th width="11%" class="text-right">Sisa Pembayaran</th>
                <th width="7%" class="text-center">Status</th>
                <th width="9%">Rincian Setoran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $r)
                @php
                    $inv = $r->invoice;
                    $totalPrice = (float)($inv->total_price ?? 0);
                    $totalPaid = (float)($inv->total_paid ?? 0);
                    $rem = max(0, $totalPrice - $totalPaid);
                    $isLunas = ($rem <= 0 && $totalPrice > 0);
                    $approvedPayments = $r->payments ? $r->payments->where('status', 'disetujui') : collect();
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-bold font-mono">{{ $r->registration_number }}</td>
                    <td>
                        <strong>{{ $r->user->name ?? '-' }}</strong><br>
                        <small style="color: #526057;">{{ $r->user->phone ?? '-' }}</small>
                    </td>
                    <td>
                        {{ $r->package->name ?? '-' }}<br>
                        <small style="color: #526057;">{{ $r->packageVariant->name ?? 'Standar' }} • {{ $r->members->count() }} Pax</small>
                    </td>
                    <td>
                        @php $agentInfo = $agentInfoFor($r); @endphp
                        <strong>{{ $agentInfo['name'] }}</strong>
                        @if($agentInfo['code'])
                            <br><small style="color: #526057;">{{ $agentInfo['code'] }}</small>
                        @endif
                    </td>
                    <td class="text-right font-bold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="color: #047857;">Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
                    <td class="text-right font-bold" style="color: {{ $rem > 0 ? '#B45309' : '#047857' }};">
                        Rp {{ number_format($rem, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        <span class="{{ $isLunas ? 'badge-lunas' : 'badge-belum' }}">
                            {{ $isLunas ? 'LUNAS' : 'BELUM LUNAS' }}
                        </span>
                    </td>
                    <td style="font-size: 7.5px;">
                        @if($approvedPayments->isNotEmpty())
                            @foreach($approvedPayments as $ap)
                                <div>• {{ strtoupper($ap->type) }}: Rp {{ number_format($ap->amount, 0, ',', '.') }}</div>
                            @endforeach
                        @else
                            <span style="color: #9CA3AF;">Belum ada</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 15px;">Tidak ada data pembayaran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional.
    </div>
</body>
</html>
