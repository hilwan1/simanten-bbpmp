<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="
    margin:0;
    padding:20px;
    background-color:#f3f4f6;
    font-family:Arial, Helvetica, sans-serif;
">

@php
    $isApproved = $permintaan->status === 'diterima';

    $mainColor   = $isApproved ? '#16a34a' : '#dc2626'; // green / red
    $softBg      = $isApproved ? '#ecfdf5' : '#fef2f2';
    $badgeBg     = $isApproved ? '#bbf7d0' : '#fecaca';
    $badgeText   = $isApproved ? '#166534' : '#991b1b';
@endphp

<div style="
    max-width:600px;
    margin:0 auto;
    background:#ffffff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
">

    <!-- HEADER -->
    <div style="
        background:{{ $mainColor }};
        color:#ffffff;
        padding:20px;
    ">
        <h2 style="margin:0;font-size:20px;">
            Status Permintaan Barang
        </h2>
        <p style="margin:6px 0 0;font-size:13px;opacity:0.9;">
            Kode Permintaan: {{ $permintaan->kode_referensi }}
        </p>
    </div>

    <!-- CONTENT -->
    <div style="padding:20px">

        <p style="margin-top:0">
            Halo <strong>{{ $permintaan->nama_pemohon }}</strong>,
        </p>

        <p>
            Permintaan barang Anda telah
            <strong style="color:{{ $mainColor }}">
                {{ strtoupper($permintaan->status) }}
            </strong>.
        </p>

        <!-- STATUS BADGE -->
        <div style="
            display:inline-block;
            padding:6px 14px;
            border-radius:999px;
            background:{{ $badgeBg }};
            color:{{ $badgeText }};
            font-size:12px;
            font-weight:bold;
            margin:8px 0 16px;
        ">
            {{ strtoupper($permintaan->status) }}
        </div>

        @if($permintaan->keterangan)
            <div style="
                background:{{ $softBg }};
                border-left:4px solid {{ $mainColor }};
                padding:12px;
                border-radius:6px;
                margin-bottom:16px;
            ">
                <strong>Catatan Admin:</strong><br>
                {{ $permintaan->keterangan }}
            </div>
        @endif

        <h4 style="margin-bottom:8px">
            Daftar Barang
        </h4>

        <table width="100%" cellpadding="0" cellspacing="0" style="
            border-collapse:collapse;
            font-size:14px;
        ">
            <thead>
                <tr style="background:#f9fafb">
                    <th align="left" style="padding:8px;border-bottom:1px solid #e5e7eb">Barang</th>
                    <th align="center" style="padding:8px;border-bottom:1px solid #e5e7eb">Jumlah</th>
                    <th align="center" style="padding:8px;border-bottom:1px solid #e5e7eb">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($permintaan->detail as $item)
                    <tr>
                        <td style="padding:8px;border-bottom:1px solid #e5e7eb">
                            {{ $item->barang->nama_barang }}
                        </td>
                        <td align="center" style="padding:8px;border-bottom:1px solid #e5e7eb">
                            {{ $item->jumlah }}
                        </td>
                        <td align="center" style="padding:8px;border-bottom:1px solid #e5e7eb">
                            {{ $item->barang->satuan }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="
            font-size:12px;
            color:#6b7280;
            margin-top:20px;
        ">
            Email ini dikirim otomatis oleh sistem.  
            Mohon tidak membalas email ini.
        </p>

    </div>
</div>

</body>
</html>
