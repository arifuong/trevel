<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manifest {{ ucfirst($category) }} — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 10mm 12mm; }
        body { font-family: sans-serif; font-size: 9px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 7px; margin-bottom: 9px; }
        .title { font-size: 15px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 8.5px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 8px; font-size: 8.5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 4px; table-layout: fixed; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 5px 4px; font-size: 7.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 4.5px 4px; font-size: 7.8px; word-wrap: break-word; vertical-align: top; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .footer { margin-top: 12px; font-size: 7.5px; color: #718096; text-align: right; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <h1 class="title">PT. ZEIN INTERNASIONAL</h1>
                <p class="subtitle">Izin Umrah PPIU Kemenag RI No. U.255/2020 &bull; Sistem Informasi Manajemen Travel Umrah &amp; Haji</p>
            </td>
            <td class="text-right">
                <strong style="font-size: 12px; color: #1B3B2B;">MANIFEST {{ strtoupper($category) }}</strong><br>
                <span style="font-size: 8.5px; color: #526057;">{{ $selectedPackage->name ?? 'Semua Paket' }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Keberangkatan:</strong> {{ $selectedPackage?->departure_date ? $selectedPackage->departure_date->translatedFormat('d M Y') : '-' }}</td>
            <td><strong>Total Jamaah:</strong> {{ $members->count() }} Orang</td>
            <td><strong>Periode Laporan:</strong> {{ $periodData['label'] }}</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            @if($category === 'maskapai')
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 34%;">Nama Jamaah (Sesuai Paspor)</th>
                    <th style="width: 18%;" class="text-center">No. Paspor</th>
                    <th style="width: 12%;" class="text-center">Seat</th>
                    <th style="width: 32%;">Paket Keberangkatan</th>
                </tr>
            @elseif($category === 'hotel')
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 38%;">Nama Jamaah</th>
                    <th style="width: 26%;">Hubungan / Mahram</th>
                    <th style="width: 14%;" class="text-center">Kamar Hotel</th>
                    <th style="width: 18%;">Paket Keberangkatan</th>
                </tr>
            @else
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 28%;">Nama Jamaah (Sesuai Paspor)</th>
                    <th style="width: 16%;" class="text-center">No. Paspor</th>
                    <th style="width: 12%;" class="text-center">Status Visa</th>
                    <th style="width: 16%;" class="text-center">Verifikasi Visa</th>
                    <th style="width: 10%;" class="text-center">Berkas Visa</th>
                    <th style="width: 14%;">Agen</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse($members as $idx => $m)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>

                    @if($category === 'maskapai')
                        <td><strong>{{ $m->name }}</strong></td>
                        <td class="text-center font-mono font-bold">{{ $m->no_passport ?: '-' }}</td>
                        <td class="text-center font-mono font-bold">{{ $m->seat_number ?: '-' }}</td>
                        <td>{{ $selectedPackage->name ?? '-' }}</td>
                    @elseif($category === 'hotel')
                        <td><strong>{{ $m->name }}</strong></td>
                        <td>{{ $m->relationship_label }}</td>
                        <td class="text-center">Kamar {{ ucfirst($m->registration->room_type ?? 'Quad') }}</td>
                        <td>{{ $selectedPackage->name ?? '-' }}</td>
                    @else
                        @php
                            $visa = $visaInfoFor($m);
                            $agent = $agentInfoFor($m);
                        @endphp
                        <td><strong>{{ $m->name }}</strong></td>
                        <td class="text-center font-mono font-bold">{{ $m->no_passport ?: '-' }}</td>
                        <td class="text-center">{{ $visa['status'] }}</td>
                        <td class="text-center">{{ $visa['verified_at'] }}</td>
                        <td class="text-center">{{ $visa['file'] }}</td>
                        <td>
                            <strong>{{ $agent['name'] }}</strong>
                            @if($agent['code'])
                                <br><small style="color: #526057;">{{ $agent['code'] }}</small>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px;">Belum ada jamaah pada manifest untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah &amp; Haji PT. Zein Internasional &bull; Dokumen Rahasia Internal
    </div>
</body>
</html>
