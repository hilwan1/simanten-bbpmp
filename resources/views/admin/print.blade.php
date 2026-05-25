<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Permintaan Barang</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
        width: 100%;
        display: table;
        }

        .header img {
        width: 70px;
        display: table-cell;
        vertical-align: top;
        }

        .header-title {
            display: table-cell;
            vertical-align: middle;
            padding-left: 15px;
            font-size: 16px;
            font-weight: bold;
            line-height: 1.3;
        }

        .title-box {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-top: 8px;
        }

        .info-box {
            margin-top: 15px;
            width: 100%;
        }

        .info-left {
            float: left;
            width: 50%;
        }

        .info-right {
            float: right;
            width: 50%;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        .note-section {
            margin-top: 25px;
            padding: 10px;
            border: 1px dashed #000;
        }

        .clearfix {
            clear: both;
        }
        
        /* Gaya untuk bagian tanda tangan */
        .signature-section {
            margin-top: 60px;
            width: 100%;
        }
        
        .signature-left {
            float: left;
            width: 40%;
            text-align: center;
        }
        
        .signature-right {
            float: right;
            width: 40%;
            text-align: center;
        }
        
        .signature-line {
            width: 250px;
            border-top: 1px solid #000;
            margin: 60px auto 5px auto;
        }
        
        .signature-name {
            font-weight: bold;
            margin-top: 5px;
        }
        
        .signature-title {
            font-size: 11px;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <img src="{{ public_path('images/icon.png') }}" alt="Logo">
        <div class="header-title">
            BALAI BESAR PENJAMINAN MUTU JAWA BARAT
        </div>
    </div>

    <div class="title-box">
        FORMULIR PENERIMAAN BARANG
    </div>

    {{-- INFORMASI UTAMA --}}
    <div class="info-box">
        <div class="info-left">
            <p><strong>Unit Kerja:</strong> {{ $permintaan->pegawai->unitKerja ?? '-' }}</p>
            <p><strong>Nama Pegawai:</strong> {{ $permintaan->pegawai->nama_lengkap ?? '-' }}</p>
        </div>

        <div class="info-right">
            <p><strong>No Dokumen:</strong> {{ $permintaan->riwayat->nomor_dokumen ?? '-' }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($permintaan->tanggal)->translatedFormat('d F Y') }}</p>
        </div>

        <div class="clearfix"></div>
    </div>

    {{-- TABEL BARANG --}}
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th>Nama Barang</th>
                <th style="width: 15%">Jumlah</th>
                <th style="width: 15%">Satuan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($permintaan->detail as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $d->barang->nama_barang }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ $d->barang->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- NOTE --}}
    @if (!empty($permintaan->keterangan))
    <div class="note-section">
        <strong>Catatan:</strong><br>
        {{ $permintaan->keterangan }}
    </div>
    @endif

    {{-- BAGIAN TANDA TANGAN --}}
    <div class="signature-section">
        <div class="signature-left">
            <div class="signature-line"></div>
            <div class="signature-name">Pemohon,</div>
            <div class="signature-title">{{ $permintaan->pegawai->nama_lengkap ?? '-' }}</div>
        </div>
        
        <div class="signature-right">
            <div class="signature-line"></div>
            <div class="signature-name">Mengetahui,</div>
            <div class="signature-title">Admin BMN</div>
            <div class="signature-title">Timker Paud</div>
        </div>
        
        <div class="clearfix"></div>
    </div>

</body>
</html>