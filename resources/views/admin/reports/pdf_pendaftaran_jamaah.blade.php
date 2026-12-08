<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendaftaran & Jamaah — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 10mm 12mm; }
        body { font-family: sans-serif; font-size: 8.5px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 6px; margin-bottom: 10px; }
        .title { font-size: 15px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 8.5px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 10px; font-size: 8.5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 5px; table-layout: fixed; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 5px 3px; font-size: 7.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 4.5px 3px; font-size: 7.5px; word-wrap: break-word; vertical-align: top; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; font-size: 8px; }
        .footer { margin-top: 12px; font-size: 7.5px; color: #718096; text-align: right; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <h1 class="title">PT. ZEIN INTERNASIONAL</h1>
                <p class="subtitle">Izin Umrah PPIU Kemenag RI No. U.255/2020 &bull; Sistem Informasi Manajemen Travel Umrah & Haji</p>
            </td>
            <td class="text-right">
                <strong style="font-size: 12px; color: #1B3B2B;">LAPORAN PENDAFTARAN &amp; JAMAAH</strong><br>
                <span style="font-size: 8.5px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Total Jamaah:</strong> {{ $items->count() }} Orang</td>
            <td><strong>Total Booking:</strong> {{ $items->pluck('registration_id')->unique()->count() }} Pendaftaran</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 10%;">No. Registrasi</th>
                <th style="width: 8%;" class="text-center">Tanggal Daftar</th>
                <th style="width: 15%;">Nama Jamaah</th>
                <th style="width: 9%;" class="text-center">No. Paspor</th>
                <th style="width: 11%;">Kontak</th>
                <th style="width: 16%;">Paket</th>
                <th style="width: 10%;" class="text-center">Status</th>
                <th style="width: 18%;">Agen</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $m)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono"><strong>{{ $m->registration->registration_number ?? '-' }}</strong></td>
                    <td class="text-center">{{ $m->registration->created_at ? $m->registration->created_at->format('d/m/Y') : '-' }}</td>
                    <td><strong>{{ $m->name }}</strong></td>
                    <td class="font-mono text-center">{{ $m->no_passport ?: '-' }}</td>
                    <td>
                        {{ $m->registration->user->phone ?? '-' }}<br>
                        <small style="color: #526057;">{{ $m->registration->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $m->registration->package->name ?? '-' }}</strong><br>
                        <small style="color: #526057;">{{ $m->registration->packageVariant->name ?? 'Standar' }} ({{ ucfirst($m->registration->room_type ?? 'Quad') }})</small>
                    </td>
                    <td class="text-center"><strong>{{ $statusLabelFor($m) }}</strong></td>
                    <td>
                        @php $agentInfo = $agentInfoFor($m); @endphp
                        <strong>{{ $agentInfo['name'] }}</strong>
                        @if($agentInfo['code'])
                            <br><small style="color: #526057;">{{ $agentInfo['code'] }}</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px;">Tidak ada data jamaah pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional &bull; Dokumen Rahasia Internal
    </div>
</body>
</html>
