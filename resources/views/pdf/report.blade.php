<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pelayanan Administrasi Desa Gelam Jaya</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1.2cm 1.5cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #111;
        }

        /* Kop Surat Resmi */
        .kop-wrapper {
            width: 100%;
            border-bottom: 2.5px double #000;
            padding-bottom: 5px;
            margin-bottom: 12px;
            text-align: center;
        }

        .kop-header {
            text-align: center;
            line-height: 1.15;
        }

        .kop-header h4 {
            margin: 0;
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-header h3 {
            margin: 1px 0;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-header h2 {
            margin: 2px 0;
            font-size: 13.5pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-header p {
            margin: 1px 0 0 0;
            font-size: 8pt;
            color: #222;
        }

        /* Judul Laporan */
        .report-title {
            text-align: center;
            margin-bottom: 12px;
        }

        .report-title h1 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 3px 0;
        }

        .report-title p {
            font-size: 9pt;
            color: #333;
            margin: 0;
        }

        /* Summary Grid */
        .summary-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .summary-card {
            border: 1px solid #ccc;
            padding: 6px 10px;
            text-align: center;
            background-color: #fcfcfc;
        }

        .summary-card span {
            font-size: 7.5pt;
            text-transform: uppercase;
            color: #555;
            display: block;
        }

        .summary-card strong {
            font-size: 12pt;
            color: #047857;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 15px;
        }

        .data-table th, .data-table td {
            border: 1px solid #999;
            padding: 4px 6px;
            vertical-align: middle;
        }

        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 8pt;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Status Badge */
        .badge {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5pt;
            padding: 1px 4px;
            border-radius: 3px;
        }

        /* Tanda Tangan */
        .ttd-wrapper {
            width: 100%;
            margin-top: 15px;
            page-break-inside: avoid;
        }

        .ttd-box {
            float: right;
            width: 240px;
            text-align: center;
            font-size: 9.5pt;
            line-height: 1.3;
        }

        .ttd-space {
            height: 55px;
        }

        .clear { clear: both; }

        .footer {
            position: fixed;
            bottom: -0.8cm;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 7.5pt;
            color: #777;
            border-top: 0.5px solid #ccc;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    <div class="kop-wrapper">
        <div class="kop-header">
            <h4>PEMERINTAH {{ strtoupper($village->regency ?? 'KABUPATEN TANGERANG') }}</h4>
            <h3>KECAMATAN {{ strtoupper($village->district ?? 'PASAR KEMIS') }}</h3>
            <h2>DESA {{ strtoupper($village->name ?? 'GELAM JAYA') }}</h2>
            <p>{{ $village->address ?? 'Jl. Villa Regency Tangerang II No. 01 Desa Gelam Jaya' }} Kode Pos {{ $village->postal_code ?? '15560' }} | Email: {{ $village->email ?? 'kantor@gelamjaya.desa.id' }}</p>
        </div>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="report-title">
        <h1>LAPORAN PELAYANAN ADMINISTRASI SURAT DESA</h1>
        <p>Periode: {{ $periodText }} | Dicetak: {{ $printedAt }}</p>
    </div>

    <!-- RINGKASAN METRIK -->
    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <span>Total Pengajuan</span>
                <strong>{{ $summary['total'] }}</strong>
            </td>
            <td class="summary-card">
                <span>Selesai Dilayani</span>
                <strong style="color: #059669;">{{ $summary['selesai'] }}</strong>
            </td>
            <td class="summary-card">
                <span>Dalam Proses</span>
                <strong style="color: #d97706;">{{ $summary['diproses'] }}</strong>
            </td>
            <td class="summary-card">
                <span>Ditolak</span>
                <strong style="color: #dc2626;">{{ $summary['ditolak'] }}</strong>
            </td>
            <td class="summary-card">
                <span>Kanal Daring (Online)</span>
                <strong>{{ $summary['daring'] }} ({{ $summary['daring_percentage'] }}%)</strong>
            </td>
            <td class="summary-card">
                <span>Kanal Luring (Kantor)</span>
                <strong>{{ $summary['luring'] }} ({{ $summary['luring_percentage'] }}%)</strong>
            </td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No.</th>
                <th style="width: 105px;">No. Registrasi</th>
                <th style="width: 75px;">Tanggal</th>
                <th style="width: 100px;">NIK</th>
                <th>Nama Pemohon</th>
                <th>Jenis Layanan Surat</th>
                <th style="width: 55px;">Kanal</th>
                <th style="width: 75px;">Status</th>
                <th style="width: 110px;">No. Surat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $index => $req)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center" style="font-family: monospace;">{{ $req->registration_no }}</td>
                    <td class="text-center">{{ $req->created_at ? $req->created_at->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $req->resident?->nik ?? '-' }}</td>
                    <td><strong>{{ $req->resident?->name ?? '-' }}</strong></td>
                    <td>{{ $req->letterType?->name ?? '-' }}</td>
                    <td class="text-center uppercase" style="font-size: 7.5pt;">{{ $req->channel?->value ?? '-' }}</td>
                    <td class="text-center uppercase" style="font-size: 7.5pt; font-weight: bold;">{{ str_replace('_', ' ', $req->status?->value ?? '-') }}</td>
                    <td class="text-center" style="font-size: 8pt;">{{ $req->letter_number ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 15px; color: #777;">
                        Tidak ada data pengajuan dalam periode atau kriteria filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd-wrapper">
        <div class="ttd-box">
            <div>{{ $village->name ?? 'Gelam Jaya' }}, {{ $formattedCurrentDate }}</div>
            <div style="font-weight: bold; margin-top: 2px;">Petugas Pelayanan / Staf Administrasi</div>
            <div class="ttd-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">{{ $printedBy }}</div>
            <div style="font-size: 8pt; color: #555;">Pemerintah Desa {{ $village->name ?? 'Gelam Jaya' }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <!-- FOOTER LAPORAN -->
    <div class="footer">
        Dicetak otomatis oleh Sistem Informasi Pelayanan Administrasi Desa Gelam Jaya
    </div>

</body>
</html>
