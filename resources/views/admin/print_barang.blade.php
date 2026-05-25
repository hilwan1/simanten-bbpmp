<!DOCTYPE html>
<html>
<head>
    <title>Data Barang Tersedia</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; font-weight: bold; text-align: center; }
        h2 { text-align: center; margin-bottom: 5px; }
        .center { text-align: center; }
    </style>
</head>
<body>

    <h2>DATA BARANG</h2>

    <table>
        <thead>
            <tr>
                <th colspan="2">Kode Barang</th>
                <th rowspan="2">Nama Barang</th>
                <th rowspan="2">Kategori</th>
                <th rowspan="2">Stock</th>
            </tr>
            <tr>
                <th>Kode 1</th>
                <th>Kode 2</th>
            </tr>
        </thead>

        <tbody>
            @foreach($barang as $b)
                @php
                    $kode = strval($b->kode_barang);
                    $kode1 = substr($kode, 0, 6);
                    $kode2 = substr($kode, 6);
                @endphp
                <tr>
                    <td class="center">{{ $kode1 }}</td>
                    <td class="center">{{ $kode2 }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td class="center">{{ $b->kategori->nama_kategori ?? '-' }}</td>
                    <td class="center">{{ $b->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
