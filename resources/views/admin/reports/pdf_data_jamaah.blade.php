<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Jamaah — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 10mm 12mm; }
        body { font-family: sans-serif; font-size: 8px; color: #12271E; line-height: 1.25; }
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
        .badge { display: inline-block; padding: 1px 4px; border-radius: 3px; font-size: 7px; font-weight: bold; }
        .badge-self { background-color: #D1FAE5; color: #065F46; }
        .badge-agent { background-color: #DBEAFE; color: #1E40AF; }
        .badge-admin { background-color: #F3F4F6; color: #374151; }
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
                <strong style="font-size: 12px; color: #1B3B2B;">LAPORAN DATA JAMAAH LENGKAP</strong><br>
                <span style="font-size: 8.5px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    @php
        $totalMembers = $items->count();
        $totalMale = $items->where('gender', 'laki-laki')->count();
        $totalFemale = $items->where('gender', 'perempuan')->count();
        $totalSelf = $items->filter(fn($m) => $m->registration->registration_source === 'Daftar Sendiri')->count();
        $totalAgent = $items->filter(fn($m) => $m->registration->registration_source === 'Melalui Agen')->count();
        $totalBookings = $items->pluck('registration_id')->unique()->count();
    @endphp

    <table class="meta-table">
        <tr>
            <td><strong>Total Jamaah:</strong> {{ $totalMembers }} Orang</td>
            <td><strong>Laki-laki / Perempuan:</strong> {{ $totalMale }} L / {{ $totalFemale }} P</td>
            <td><strong>Daftar Sendiri:</strong> {{ $totalSelf }} Orang</td>
            <td><strong>Melalui Agen:</strong> {{ $totalAgent }} Orang</td>
            <td><strong>Total Booking:</strong> {{ $totalBookings }} Keluarga</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 2.5%;">No</th>
                <th style="width: 8%;">No. Registrasi</th>
                <th style="width: 10.5%;">Nama Jamaah</th>
                <th style="width: 11%;">NIK</th>
                <th style="width: 7.5%;" class="text-center">No. Paspor</th>
                <th style="width: 3.5%;" class="text-center">L/P</th>
                <th style="width: 9.5%;">Tempat, Tgl Lahir</th>
                <th style="width: 7.5%;">No. HP</th>
                <th style="width: 13%;">Alamat Tinggal</th>
                <th style="width: 9.5%;">Paket & Kamar</th>
                <th style="width: 6.5%;" class="text-center">Sumber</th>
                <th style="width: 6.5%;">Agen</th>
                <th style="width: 4.5%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $m)
                @php
                    $source = $m->registration->registration_source;
                    $agentName = $m->registration->agent_name;
                    $addressText = $m->address ?: ($m->registration->user->address ?? '-');
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono">
                        <strong>{{ $m->registration->registration_number ?? '-' }}</strong><br>
                        <small style="color: #526057;">{{ $m->registration->created_at ? $m->registration->created_at->format('d/m/Y') : '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <small style="color: #526057;">{{ $m->relationship_label }}</small>
                    </td>
                    <td class="font-mono font-bold">{{ $m->nik ?? '-' }}</td>
                    <td class="font-mono font-bold text-center">{{ $m->no_passport ?? '-' }}</td>
                    <td class="text-center font-bold">{{ $m->gender === 'laki-laki' ? 'L' : 'P' }}</td>
                    <td>
                        {{ $m->birth_place ?? '-' }}<br>
                        <small style="color: #526057;">{{ $m->birth_date ? $m->birth_date->format('d/m/Y') : '-' }}</small>
                    </td>
                    <td class="font-mono">{{ $m->registration->user->phone ?? '-' }}</td>
                    <td>{{ $addressText }}</td>
                    <td>
                        <strong>{{ $m->registration->package->name ?? '-' }}</strong><br>
                        <small style="color: #526057;">{{ $m->registration->packageVariant->name ?? 'Standar' }} ({{ ucfirst($m->registration->room_type ?? 'Quad') }})</small>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $source === 'Melalui Agen' ? 'badge-agent' : ($source === 'Admin / Kantor' ? 'badge-admin' : 'badge-self') }}">
                            {{ $source }}
                        </span>
                    </td>
                    <td>
                        @if($agentName !== '-')
                            <span style="color: #1E40AF; font-weight: bold;">{{ $agentName }}</span>
                        @else
                            <span style="color: #9CA3AF;">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <strong>{{ strtoupper($m->registration->status_label ?? '-') }}</strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center" style="padding: 15px;">Tidak ada data jamaah pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional &bull; Dokumen Rahasia Internal
    </div>
</body>
</html>
