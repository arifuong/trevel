<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kelengkapan Dokumen — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 15mm; }
        body { font-family: sans-serif; font-size: 9.5px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 16px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 9px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 12px; font-size: 9.5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 6px 4px; font-size: 8.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 5px 4px; font-size: 8.5px; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .font-mono { font-family: monospace; }
        .icon-ok { color: #047857; font-weight: bold; font-size: 11px; }
        .icon-no { color: #B45309; font-weight: bold; font-size: 11px; }
        .icon-rej { color: #DC2626; font-weight: bold; font-size: 11px; }
        .badge-lengkap { color: #047857; font-weight: bold; }
        .badge-belum { color: #B45309; font-weight: bold; }
        .badge-ditolak { color: #DC2626; font-weight: bold; }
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
                <strong style="font-size: 13px; color: #1B3B2B;">LAPORAN KELENGKAPAN DOKUMEN</strong><br>
                <span style="font-size: 9px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Total Jamaah:</strong> {{ $items->count() }} Orang</td>
            <td><strong>Dokumen Lengkap:</strong> {{ $items->where('doc_eval.overall_status', 'Lengkap')->count() }} Orang</td>
            <td><strong>Belum Lengkap:</strong> {{ $items->where('doc_eval.overall_status', 'Belum Lengkap')->count() }} Orang</td>
            <td><strong>Perlu Perbaikan (Ditolak):</strong> {{ $items->where('doc_eval.overall_status', 'Ditolak')->count() }} Orang</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Registrasi</th>
                <th width="18%">Nama Jamaah</th>
                <th width="8%" class="text-center">KTP / Akta</th>
                <th width="6%" class="text-center">KK</th>
                <th width="7%" class="text-center">Paspor</th>
                <th width="7%" class="text-center">Pas Foto</th>
                <th width="8%" class="text-center">Buku Nikah</th>
                <th width="9%" class="text-center">Visa & Vaksin</th>
                <th width="12%" class="text-center">Status Dokumen</th>
                <th width="12%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $m)
                @php
                    $eval = $m->doc_eval;
                    $stClass = match($eval['overall_status']) {
                        'Lengkap' => 'badge-lengkap',
                        'Ditolak' => 'badge-ditolak',
                        default => 'badge-belum',
                    };
                    $iconClass = fn($sym) => match($sym) {
                        '✓' => 'icon-ok',
                        '✕' => 'icon-rej',
                        default => 'icon-no',
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-bold font-mono">{{ $m->registration->registration_number ?? '-' }}</td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <small style="color: #526057;">{{ $m->registration->package->name ?? '-' }}</small>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['identity']['symbol']) }}">{{ $eval['identity']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['kk']['symbol']) }}">{{ $eval['kk']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['passport']['symbol']) }}">{{ $eval['passport']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['foto']['symbol']) }}">{{ $eval['foto']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['marriage_book']['symbol']) }}">{{ $eval['marriage_book']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $iconClass($eval['visa']['symbol']) }}">{{ $eval['visa']['symbol'] }}</span> /
                        <span class="{{ $iconClass($eval['vaksin']['symbol']) }}">{{ $eval['vaksin']['symbol'] }}</span>
                    </td>
                    <td class="text-center">
                        <span class="{{ $stClass }}">{{ strtoupper($eval['overall_status']) }}</span>
                    </td>
                    <td style="font-size: 7.5px; color: #526057;">
                        @if($eval['overall_status'] === 'Ditolak')
                            <span style="color: #DC2626;">{{ $m->rejection_reason ?? 'Ada dokumen yang ditolak' }}</span>
                        @elseif($eval['overall_status'] === 'Lengkap')
                            <span style="color: #047857;">Semua dokumen telah diverifikasi</span>
                        @else
                            <span>Menunggu kelengkapan dokumen</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 15px;">Tidak ada data dokumen jamaah pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional.
    </div>
</body>
</html>
