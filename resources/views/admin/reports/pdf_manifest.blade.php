<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manifest Keberangkatan Jamaah — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 15mm; }
        body { font-family: sans-serif; font-size: 9.5px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 8px; margin-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 9px; color: #526057; margin: 2px 0 0 0; }
        .flight-info-box { width: 100%; background-color: #EFF3EB; border: 1px solid #CCD8C7; margin-bottom: 12px; font-size: 9px; border-collapse: collapse; }
        .flight-info-box td { padding: 5px 8px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 6px 5px; font-size: 8.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 5px; font-size: 8.5px; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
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
                <strong style="font-size: 13px; color: #1B3B2B;">MANIFEST KEBERANGKATAN JAMAAH</strong><br>
                <span style="font-size: 9.5px; color: #12271E; font-weight: bold;">{{ $selectedPackage->name ?? 'Semua Paket' }}</span>
            </td>
        </tr>
    </table>

    @php
        $departureDateStr = $selectedPackage?->departure_date ? $selectedPackage->departure_date->translatedFormat('l, d F Y') : '-';
        $airlinesDisplay = $selectedPackage?->variants ? $selectedPackage->variants->flatMap->airlines->pluck('name')->unique()->implode(', ') : '-';
        $hotelMakkah = $selectedPackage?->variants ? $selectedPackage->variants->map(fn($v) => $v->hotelMakkah?->name)->filter()->unique()->implode(', ') : '-';
        $hotelMadinah = $selectedPackage?->variants ? $selectedPackage->variants->map(fn($v) => $v->hotelMadinah?->name)->filter()->unique()->implode(', ') : '-';
    @endphp

    <table class="flight-info-box">
        <tr>
            <td width="25%"><strong>Tanggal Keberangkatan:</strong><br>{{ $departureDateStr }}</td>
            <td width="25%"><strong>Maskapai Penerbangan:</strong><br>{{ $airlinesDisplay ?: 'Saudia / Qatar Airways' }}</td>
            <td width="25%"><strong>Akomodasi Makkah:</strong><br>{{ $hotelMakkah ?: 'Hotel Bintang 5 Makkah' }}</td>
            <td width="25%"><strong>Akomodasi Madinah:</strong><br>{{ $hotelMadinah ?: 'Hotel Bintang 5 Madinah' }}</td>
        </tr>
        <tr>
            <td><strong>Durasi Program:</strong> {{ $selectedPackage->duration ?? 9 }} Hari</td>
            <td><strong>Total Manifest:</strong> {{ $members->count() }} Jamaah</td>
            <td><strong>Komposisi:</strong> {{ $members->where('gender', 'laki-laki')->count() }} Laki-laki / {{ $members->where('gender', 'perempuan')->count() }} Perempuan</td>
            <td class="text-right"><strong>Dicetak:</strong> {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="18%">Nama Jamaah (Sesuai Paspor)</th>
                <th width="10%" class="text-center">No. Paspor</th>
                <th width="9%" class="text-center">Telepon</th>
                <th width="6%" class="text-center">Seat</th>
                <th width="9%">Kamar Hotel</th>
                <th width="11%">Hubungan / Mahram</th>
                <th width="13%">Agen</th>
                <th width="8%" class="text-center">Gender</th>
                <th width="13%" class="text-center">Status Keberangkatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $idx => $m)
                @php $agent = $agentInfoFor($m); @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ strtoupper($m->name) }}</strong><br>
                        <small style="color: #526057;">{{ $m->registration->packageVariant->name ?? 'Standar' }}</small>
                    </td>
                    <td class="text-center font-mono font-bold">{{ $m->no_passport ?: '-' }}</td>
                    <td class="text-center">{{ $m->registration->user->phone ?? '-' }}</td>
                    <td class="text-center font-mono font-bold">{{ $m->seat_number ?: '-' }}</td>
                    <td>Kamar {{ ucfirst($m->registration->room_type ?? 'Quad') }}</td>
                    <td>{{ $m->relationship_label }}</td>
                    <td>
                        <strong>{{ $agent['name'] }}</strong>
                        @if($agent['code'])
                            <br><small style="color: #526057;">{{ $agent['code'] }}</small>
                        @endif
                    </td>
                    <td class="text-center">{{ $m->gender === 'laki-laki' ? 'L' : 'P' }}</td>
                    <td class="text-center">
                        <span style="color: #047857; font-weight: bold;">
                            {{ $m->registration->status === 'berangkat' ? 'SIAP BERANGKAT' : strtoupper($m->registration->status_label) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 15px;">Belum ada jamaah yang terdaftar untuk jadwal keberangkatan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional.
    </div>
</body>
</html>
