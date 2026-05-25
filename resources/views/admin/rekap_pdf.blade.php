<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Permintaan Barang</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .subtitle {
            text-align: center;
            font-style: italic;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #e5e7eb;
            font-weight: bold;
            text-align: left;
        }

        .no-border td {
            border: none;
            padding: 4px 0;
        }

        .tim-header {
            background: #e5e7eb;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .subtotal {
            font-weight: bold;
            border-top: 2px solid #000;
        }

        .grand-total {
            font-weight: bold;
            border-top: 3px solid #000;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="title">Rekap Permintaan Barang Tim Kerja</div>
    <div class="subtitle">
        Periode:
        {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }}
        -
        {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}
    </div>

    @php $grandTotal = 0; @endphp

    @foreach ($data as $permintaans)
        <table>
            @php
                $timKerja = optional(
                    optional($permintaans->first()->pegawai)->timKerja
                )->nama_timker ?? '-';
            @endphp

            <tr class="tim-header">
                <td colspan="2">TIM KERJA: {{ strtoupper($timKerja) }}</td>
            </tr>
            @php $subtotalTim = 0; @endphp

            @foreach ($permintaans->groupBy('id_pegawai') as $userItems)
                @php
                    $pegawai = $userItems->first()->pegawai;
                    $namaUser = $pegawai->nama_lengkap ?? '-';
                @endphp

                <tr class="no-border">
                    <td colspan="2"><strong>Nama Pemohon: {{ $namaUser }}</strong></td>
                </tr>

                <tr>
                    <th>Nama Barang</th>
                    <th width="120">Jumlah</th>
                </tr>

                @php
                    $barang = collect();
                    foreach ($userItems as $permintaan) {
                        foreach ($permintaan->detail as $detail) {
                            $barang->push([
                                'nama' => $detail->barang->nama_barang ?? '-',
                                'jumlah' => $detail->jumlah
                            ]);
                        }
                    }

                    $subtotalUser = 0;
                @endphp

                @foreach ($barang->groupBy('nama') as $nama => $items)
                    @php $total = $items->sum('jumlah'); @endphp
                    <tr>
                        <td>{{ $nama }}</td>
                        <td class="text-right">{{ $total }}</td>
                    </tr>

                    @php
                        $subtotalUser += $total;
                        $grandTotal += $total;
                    @endphp
                @endforeach

                <tr class="subtotal">
                    <td>Subtotal {{ $namaUser }}</td>
                    <td class="text-right">{{ $subtotalUser }}</td>
                </tr>

                @php $subtotalTim += $subtotalUser; @endphp
            @endforeach

            <tr class="subtotal">
                <td>TOTAL {{ strtoupper($timKerja) }}</td>
                <td class="text-right">{{ $subtotalTim }}</td>
            </tr>
        </table>
    @endforeach

    <table>
        <tr class="grand-total">
            <td>TOTAL KESELURUHAN</td>
            <td class="text-right">{{ $grandTotal }}</td>
        </tr>
    </table>

</body>
</html>
