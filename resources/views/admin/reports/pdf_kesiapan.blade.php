<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kesiapan Keberangkatan — PT. Zein Internasional</title>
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
        .badge-siap { color: #047857; font-weight: bold; }
        .badge-belum { color: #DC2626; font-weight: bold; }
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
                <strong style="font-size: 13px; color: #1B3B2B;">LAPORAN KESIAPAN KEBERANGKATAN</strong><br>
                <span style="font-size: 9px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Total Jamaah:</strong> {{ $items->count() }} Orang</td>
            <td><strong>Anggota Siap:</strong> {{ $items->where('readiness.is_ready', true)->where('readiness.is_completed', false)->count() }} Orang</td>
            <td><strong>Selesai:</strong> {{ $items->where('readiness.is_completed', true)->count() }} &bull; <strong>Belum Siap:</strong> {{ $items->where('readiness.is_ready', false)->count() }}</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="11%">No. Registrasi</th>
                <th width="17%">Nama Jamaah</th>
                <th width="18%">Paket Ibadah</th>
                <th width="11%" class="text-center">Tgl Berangkat</th>
                <th width="10%" class="text-center">Status Dokumen</th>
                <th width="11%" class="text-center">Status Pembayaran</th>
                <th width="12%">Status Persiapan</th>
                <th width="7%" class="text-center">Status Kesiapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $m)
                @php
                    $r = $m->readiness;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-bold font-mono">{{ $m->registration->registration_number ?? '-' }}</td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <small style="color: #526057;">{{ $m->gender === 'laki-laki' ? 'Laki-laki' : 'Perempuan' }} • {{ $m->relationship_label }}</small>
                    </td>
                    <td>
                        {{ $m->registration->package->name ?? '-' }}<br>
                        <small style="color: #526057;">{{ $m->registration->packageVariant->name ?? 'Standar' }}</small>
                    </td>
                    <td class="text-center">
                        {{ $m->registration->package?->departure_date ? $m->registration->package->departure_date->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-center">
                        <span style="color: {{ $r['doc_status_label'] === 'Lengkap' ? '#047857' : '#DC2626' }}; font-weight: bold;">
                            {{ $r['doc_status_label'] }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span style="color: {{ $r['payment_status_label'] === 'Lunas' ? '#047857' : '#DC2626' }}; font-weight: bold;">
                            {{ $r['payment_status_label'] }}
                        </span>
                    </td>
                    <td style="font-size: 8px;">
                        {{ $r['prep_summary'] }}
                    </td>
                    <td class="text-center">
                        <span class="{{ $r['is_ready'] ? 'badge-siap' : 'badge-belum' }}">
                            {{ $r['readiness_status'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px;">Tidak ada data kesiapan jamaah pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional.
    </div>
</body>
</html>
