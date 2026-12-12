<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Berkas & Kesiapan — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 9mm 10mm; }
        body { font-family: sans-serif; font-size: 8px; color: #12271E; line-height: 1.25; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 6px; margin-bottom: 9px; }
        .title { font-size: 15px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 8px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 8px; font-size: 8px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 4px; table-layout: fixed; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 4px 2px; font-size: 6.8px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 3.5px 2px; font-size: 6.8px; word-wrap: break-word; vertical-align: top; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .symbol { font-weight: bold; }
        .ready { color: #047857; font-weight: bold; }
        .not-ready { color: #B91C1C; font-weight: bold; }
        .reason { color: #B91C1C; font-size: 6.2px; }
        .footer { margin-top: 10px; font-size: 7px; color: #718096; text-align: right; }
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
                <strong style="font-size: 12px; color: #1B3B2B;">LAPORAN BERKAS &amp; KESIAPAN</strong><br>
                <span style="font-size: 8px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    @php
        $registrationMap = $items->pluck('registration_readiness', 'registration_id')->filter();
        $registrationIds = $registrationMap->keys();
        $registrationReady = $registrationMap
            ->filter(fn($r) => $r['is_ready'] && !$r['is_completed'])->count();
        $registrationCompleted = $registrationMap
            ->filter(fn($r) => $r['is_completed'])->count();
    @endphp
    <table class="meta-table">
        <tr>
            <td><strong>Total Jamaah:</strong> {{ $items->count() }} Orang &bull; {{ $registrationIds->count() }} Pendaftaran</td>
            <td><strong>Anggota Siap:</strong> {{ $items->filter(fn($m) => $m->readiness['is_ready'])->count() }}</td>
            <td><strong>Pendaftaran Siap:</strong> {{ $registrationReady }} &bull; <strong>Selesai:</strong> {{ $registrationCompleted }}</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 2.5%;">No</th>
                <th style="width: 13%;">Jamaah</th>
                <th style="width: 10%;">Paket</th>
                <th style="width: 10%;">Agen</th>
                <th style="width: 4%;" class="text-center">Identitas<br><span style="font-weight: normal;">KTP/Akta/Ijazah</span></th>
                <th style="width: 3%;" class="text-center">KK</th>
                <th style="width: 3.5%;" class="text-center">Paspor</th>
                <th style="width: 3.5%;" class="text-center">Foto</th>
                <th style="width: 4%;" class="text-center">Nikah</th>
                <th style="width: 4%;" class="text-center">Vaksin</th>
                <th style="width: 3.5%;" class="text-center">Visa</th>
                <th style="width: 5.5%;" class="text-center">Perlengkapan</th>
                <th style="width: 12%;">Status Kesiapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $m)
                @php
                    $eval = $m->doc_eval;
                    $ready = $m->readiness;
                    $agentInfo = $agentInfoFor($m);
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <span class="font-mono">{{ $m->no_passport ?: '-' }}</span><br>
                        <span style="color: #526057;">{{ $m->registration->registration_number ?? '-' }}</span>
                    </td>
                    <td>{{ $m->registration->package->name ?? '-' }}</td>
                    <td>
                        <strong>{{ $agentInfo['name'] }}</strong>
                        @if($agentInfo['code'])
                            <br><small style="color: #526057;">{{ $agentInfo['code'] }}</small>
                        @endif
                    </td>
                    @php $regReady = $m->registration_readiness; $regStatus = $regReady['display_status'] ?? ($ready['is_ready'] ? 'siap' : 'belum_siap'); @endphp
                    <td class="text-center symbol">{{ $eval['identity']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['kk']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['passport']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['foto']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['marriage_book']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['vaksin']['symbol'] }}</td>
                    <td class="text-center symbol">{{ $eval['visa']['symbol'] }}</td>
                    <td class="text-center">-<br><small style="color: #718096;">belum dicatat</small></td>
                    <td>
                        @if($regStatus === 'selesai')
                            <span style="color: #1B3B2B; font-weight: bold;">Selesai</span>
                        @elseif($regStatus === 'siap')
                            <span class="ready">Siap</span>
                        @else
                            <span class="not-ready">Belum siap</span><br>
                            <span class="reason">{{ $m->readiness_reasons ?: 'Berkas belum lengkap' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center" style="padding: 15px;">Tidak ada data berkas pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah &amp; Haji PT. Zein Internasional &bull; Dokumen Rahasia Internal
    </div>
</body>
</html>
