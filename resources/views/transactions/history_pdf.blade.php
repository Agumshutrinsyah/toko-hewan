<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Transaksi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2, p {
            text-align: center;
            margin: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #888;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #e5e7eb;
        }

        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>TOKO HEWAN</h2>
    <p>LAPORAN RIWAYAT TRANSAKSI PENJUALAN</p>
    <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Transaksi</th>
                <th>Nomor Nota</th>
                <th>Daftar Barang</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>

        <tbody>
            @foreach($history as $index => $h)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $h->created_at->format('d-m-Y H:i') }}</td>

                    <td>{{ $h->nomor_nota }}</td>

                    <td>
                        @foreach($h->details as $detail)
                            {{ $detail->product->nama_barang ?? 'Produk Dihapus' }}
                            x{{ $detail->quantity }}<br>
                        @endforeach
                    </td>

                    <td>
                        Rp {{ number_format($h->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="4" class="total">
                    TOTAL PENDAPATAN
                </td>
                <td>
                    Rp {{ number_format($history->sum('total_harga'), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

</body>
</html>