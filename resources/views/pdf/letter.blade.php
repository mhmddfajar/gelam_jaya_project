<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $letterRequest->letterType->name }} - {{ $letterRequest->letter_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2cm 2.2cm 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }

        /* Kop Surat Header Resmi */
        .kop-wrapper {
            width: 100%;
            border-bottom: 2.5px double #000;
            padding-bottom: 6px;
            margin-bottom: 10px;
            text-align: center;
        }

        .kop-header {
            text-align: center;
            line-height: 1.2;
        }

        .kop-header h4 {
            margin: 0;
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-header h3 {
            margin: 1px 0;
            font-size: 12.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-header h2 {
            margin: 2px 0;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kop-header p {
            margin: 1px 0 0 0;
            font-size: 8.5pt;
            color: #222;
            line-height: 1.25;
        }

        /* Judul & Nomor Surat */
        .judul-surat {
            text-align: center;
            margin: 8px 0 10px 0;
        }

        .judul-surat h1 {
            font-size: 11.5pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0 0 2px 0;
            letter-spacing: 0.5px;
        }

        .judul-surat p {
            font-size: 10.5pt;
            margin: 0;
            font-weight: normal;
        }

        /* Isi Konten Surat */
        .content {
            text-align: justify;
            font-size: 11pt;
            line-height: 1.4;
        }

        .content p {
            margin: 0 0 12px 0;
            margin-left: 0 !important;
            text-indent: 0 !important;
            line-height: 1.4;
        }

        .content table.table-bio {
            width: 100%;
            margin: 20px 0 18px 20px;
            border-collapse: collapse;
            font-size: 11pt;
        }

        .content table.table-bio td {
            padding: 2px 4px;
            vertical-align: top;
            line-height: 1.35;
        }

        .content table.table-bio td:first-child {
            width: 185px;
        }

        .content table.table-bio td:nth-child(2) {
            width: 15px;
        }

        /* Blok Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 60px;
            page-break-inside: avoid;
        }

        .ttd-box {
            float: right;
            width: 250px;
            text-align: center;
            font-size: 11pt;
            line-height: 1.35;
            page-break-inside: avoid;
        }

        .ttd-date {
            margin-bottom: 2px;
        }

        .ttd-position {
            margin-bottom: 0;
        }

        .ttd-space {
            height: 65px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .clear {
            clear: both;
        }

        /* Footer Dokumen Anti-Tabrakan */
        .watermark {
            position: fixed;
            bottom: -1.4cm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #666;
            border-top: 0.8px solid #bbb;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI DESA GELAM JAYA -->
    <div class="kop-wrapper">
        <div class="kop-header">
            <h4>PEMERINTAH {{ strtoupper($village->regency ?? 'KABUPATEN TANGERANG') }}</h4>
            <h3>KECAMATAN {{ strtoupper($village->district ?? 'PASAR KEMIS') }}</h3>
            <h2>DESA {{ strtoupper($village->name ?? 'GELAM JAYA') }}</h2>
            <p>{{ $village->address ?? 'Jl. Villa Regency Tangerang II No. 01 Desa Gelam Jaya' }} Kode Pos {{ $village->postal_code ?? '15560' }}</p>
            <p>Email: {{ $village->email ?? 'kantor@gelamjaya.desa.id' }} | Telp: {{ $village->phone ?? '(021) 5900000' }}</p>
        </div>
    </div>

    <!-- JUDUL & NOMOR SURAT -->
    <div class="judul-surat">
        <h1>{{ $letterRequest->letterType->name }}</h1>
        <p>Nomor: {{ $letterRequest->letter_number }}</p>
    </div>

    <!-- ISI SURAT DARI TEMPLATE RENDER -->
    <div class="content">
        {!! $renderedContent !!}
    </div>

    <!-- TANDA TANGAN PEJABAT DESA -->
    <div class="ttd-container">
        <div class="ttd-box">
            <div class="ttd-date">
                {{ $village->name ?? 'Gelam Jaya' }}, {{ $formattedLetterDate }}
            </div>
            <div class="ttd-position">
                {{ $signer->position ?? 'Kepala Desa' }} {{ $village->name ?? 'Gelam Jaya' }}
            </div>
            <div class="ttd-space">
                <!-- Ruang tanda tangan basah & cap stempel dinas manual -->
            </div>
            <div class="ttd-name">
                {{ $signer->name ?? 'Moch. Sanusi, AR' }}
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <!-- CATATAN DOKUMEN SISTEM -->
    <div class="watermark">
        Dokumen ini dibuat otomatis melalui Sistem Informasi Pelayanan Administrasi Desa Gelam Jaya | Registrasi: {{ $letterRequest->registration_no }}
    </div>

</body>
</html>
