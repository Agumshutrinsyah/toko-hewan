<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk My Florist</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #f97316;
            padding-bottom: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
            color: #0f172a;
        }
        .subtitle {
            margin: 0;
            font-size: 11px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
        }
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
        }
        .text-center {
            text-align: center;
        }
        .col-no {
            width: 5%;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">Laporan Data Produk Toko Hewan</div>
        <p class="subtitle">Dicetak secara otomatis oleh sistem</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $p)
            <tr>
                <td class="col-no">{{ $index + 1 }}</td>
                <td>{{ $p->nama_barang }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>{{ $p->stok }} pcs</td>
                <td>{{ $p->deskripsi }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>