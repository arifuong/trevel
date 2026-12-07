<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Eksekutif — PT. Zein Internasional</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 15mm; }
        body { font-family: sans-serif; font-size: 9.5px; color: #12271E; line-height: 1.3; }
        .header-table { width: 100%; border-bottom: 2px solid #1B3B2B; padding-bottom: 8px; margin-bottom: 12px; }
        .title { font-size: 16px; font-weight: bold; color: #1B3B2B; margin: 0; }
        .subtitle { font-size: 9px; color: #526057; margin: 2px 0 0 0; }
        .meta-table { width: 100%; margin-bottom: 12px; font-size: 9.5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 6px; margin-bottom: 14px; }
        .data-table th { background-color: #EFF3EB; color: #1B3B2B; border: 1px solid #CCD8C7; padding: 5px 5px; font-size: 8.5px; text-transform: uppercase; }
        .data-table td { border: 1px solid #E0E7DC; padding: 4.5px 5px; font-size: 8.5px; }
        .data-table tr:nth-child(even) { background-color: #FBFDFB; }
        .section-heading { font-size: 11px; font-weight: bold; color: #1B3B2B; margin: 10px 0 4px 0; text-transform: uppercase; border-left: 3px solid #1B3B2B; padding-left: 6px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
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
                <strong style="font-size: 13px; color: #1B3B2B;">LAPORAN REKAPITULASI EKSEKUTIF</strong><br>
                <span style="font-size: 9px; color: #526057;">Periode: {{ $periodData['label'] }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Total Pendaftaran:</strong> {{ $summary['totalRegistrations'] }} Booking</td>
            <td><strong>Total Jamaah:</strong> {{ $summary['totalPax'] }} Pax</td>
            <td><strong>Terkonfirmasi:</strong> {{ $summary['totalConfirmedPax'] }} Pax</td>
            <td><strong>Siap Berangkat:</strong> {{ $summary['totalReadyPax'] }} Pax</td>
            <td><strong>Nilai Kontrak:</strong> Rp {{ number_format($summary['totalContract'], 0, ',', '.') }}</td>
            <td><strong>Kas Masuk:</strong> Rp {{ number_format($summary['totalPaid'], 0, ',', '.') }}</td>
            <td><strong>Sisa Piutang:</strong> Rp {{ number_format($summary['totalOutstanding'], 0, ',', '.') }}</td>
            <td class="text-right">Dicetak: {{ $generatedAt->translatedFormat('d M Y, H:i') }} WIB</td>
        </tr>
    </table>

    {{-- Tabel 1: Rekapitulasi Berdasarkan Paket --}}
    <div class="section-heading">1. Rekapitulasi Berdasarkan Paket Ibadah</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="24%">Nama Paket</th>
                <th width="12%" class="text-center">Tgl Berangkat</th>
                <th width="8%" class="text-center">Kuota</th>
                <th width="8%" class="text-center">Booking</th>
                <th width="8%" class="text-center">Pax</th>
                <th width="13%" class="text-right">Nilai Kontrak</th>
                <th width="12%" class="text-right">Kas Masuk</th>
                <th width="11%" class="text-right">Sisa Piutang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($packageBreakdown as $idx => $pb)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $pb['package']->name }}</strong></td>
                    <td class="text-center">{{ $pb['package']->departure_date ? $pb['package']->departure_date->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $pb['package']->quota }} Kursi</td>
                    <td class="text-center">{{ $pb['booking_count'] }}</td>
                    <td class="text-center font-bold">{{ $pb['pax_count'] }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($pb['contract_value'], 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #047857;">Rp {{ number_format($pb['paid_value'], 0, ',', '.') }}</td>
                    <td class="text-right" style="color: {{ $pb['outstanding_value'] > 0 ? '#B45309' : '#047857' }};">Rp {{ number_format($pb['outstanding_value'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 10px;">Tidak ada paket aktif pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tabel 2: Rekap per Agen --}}
    <div class="section-heading">2. Rekap per Agen</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="30%">Nama Agen</th>
                <th width="12%" class="text-center">Kode Agen</th>
                <th width="14%" class="text-center">Jumlah Pendaftar</th>
                <th width="16%" class="text-center">Jamaah Terkonfirmasi</th>
                <th width="24%" class="text-right">Total Pembayaran Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agentRecap as $idx => $ar)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $ar['label'] }}</strong>{{ $ar['is_direct'] ? ' (tanpa agen)' : '' }}</td>
                    <td class="text-center">{{ $ar['agent']->agent_code ?? '-' }}</td>
                    <td class="text-center">{{ $ar['registration_count'] }}</td>
                    <td class="text-center font-bold">{{ $ar['confirmed_pax'] }}</td>
                    <td class="text-right" style="color: #047857;">Rp {{ number_format($ar['paid_value'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 10px;">Tidak ada data agen pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tabel 3: Rekapitulasi Berdasarkan Status Pendaftaran --}}
    <div class="section-heading">3. Rekapitulasi Berdasarkan Status Alur Pendaftaran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="40%">Status Pendaftaran</th>
                <th width="14%" class="text-center">Jumlah Booking</th>
                <th width="14%" class="text-center">Jumlah Pax</th>
                <th width="18%" class="text-right">Total Nilai Kontrak</th>
                <th width="10%" class="text-center">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statusBreakdown as $idx => $sb)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td><strong>{{ $sb['label'] }}</strong></td>
                    <td class="text-center">{{ $sb['booking_count'] }} Booking</td>
                    <td class="text-center font-bold">{{ $sb['pax_count'] }} Orang</td>
                    <td class="text-right font-bold">Rp {{ number_format($sb['contract_value'], 0, ',', '.') }}</td>
                    <td class="text-center">{{ $sb['percentage'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak secara otomatis dari Sistem Informasi Manajemen Travel Umrah & Haji PT. Zein Internasional.
    </div>
</body>
</html>
