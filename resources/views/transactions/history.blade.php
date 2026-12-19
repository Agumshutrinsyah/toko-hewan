<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi - Toko Hewan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
            }

            nav, .no-print {
                display: none !important;
            }

            .report-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th, td {
                border: 1px solid #999 !important;
                color: black !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }

            .print-header {
                display: block !important;
            }
        }

        .print-header {
            display: none;
        }
    </style>
</head>

<body class="bg-slate-100 font-sans text-slate-800">

    @include('navbar')

    <div class="report-container max-w-6xl mx-auto mt-8 mb-10
                bg-white p-6 md:p-8 rounded-xl shadow-sm border">

        <!-- HEADER LAPORAN CETAK -->
        <div class="print-header text-center mb-6">
            <h1 class="text-2xl font-bold">TOKO HEWAN</h1>
            <p class="text-sm">Laporan Riwayat Transaksi Penjualan</p>
            <hr class="my-4 border-gray-400">
        </div>

        <!-- JUDUL DAN TOMBOL -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Riwayat Transaksi Penjualan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Daftar seluruh transaksi penjualan Toko Hewan.
                </p>
            </div>

            <div class="no-print flex flex-wrap gap-2">

                <button onclick="window.print()"
                    class="bg-blue-600 hover:bg-blue-700 text-white
                           px-4 py-2.5 rounded-lg text-sm font-semibold">
                    Cetak
                </button>

                <a href="{{ route('transactions.pdf') }}"
                    class="bg-red-600 hover:bg-red-700 text-white
                    px-4 py-2.5 rounded-lg text-sm font-semibold">
                    Simpan PDF
                </a>

            </div>
        </div>

        <!-- INFORMASI JUMLAH TRANSAKSI -->
        <div class="mb-5 bg-blue-50 border border-blue-100
                    rounded-lg p-4">
            <p class="text-sm text-blue-800">
                Jumlah transaksi tercatat:
                <strong>{{ $history->count() }} transaksi</strong>
            </p>
        </div>

        @if ($history->isEmpty())

            <div class="text-center p-16 text-gray-400">
                <p class="text-lg font-semibold">
                    Belum Ada Transaksi
                </p>

                <p class="text-sm mt-2">
                    Belum ada riwayat transaksi yang tercatat.
                </p>
            </div>

        @else

            <!-- TABEL RIWAYAT -->
            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-700
                                   text-xs uppercase tracking-wider">

                            <th class="p-4 border-b">
                                No
                            </th>

                            <th class="p-4 border-b">
                                Waktu Transaksi
                            </th>

                            <th class="p-4 border-b">
                                Nomor Nota
                            </th>

                            <th class="p-4 border-b">
                                Daftar Barang
                            </th>

                            <th class="p-4 border-b text-right">
                                Total Pendapatan
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-sm">

                        @foreach ($history as $index => $h)

                            <tr class="hover:bg-slate-50">

                                <td class="p-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="p-4 whitespace-nowrap">
                                    {{ $h->created_at->format('d-m-Y H:i') }}
                                </td>

                                <td class="p-4 font-semibold text-blue-600">
                                    {{ $h->nomor_nota }}
                                </td>

                                <td class="p-4">
                                    @foreach ($h->details as $detail)

                                        <div class="mb-1">
                                            {{ $detail->product->nama_barang ?? 'Produk Dihapus' }}
                                            <strong>
                                                x{{ $detail->quantity }}
                                            </strong>
                                        </div>

                                    @endforeach
                                </td>

                                <td class="p-4 text-right font-semibold
                                           text-emerald-700 whitespace-nowrap">
                                    Rp {{ number_format($h->total_harga, 0, ',', '.') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr class="bg-gray-100 font-bold">
                            <td colspan="4" class="p-4 text-right">
                                TOTAL PENDAPATAN
                            </td>

                            <td class="p-4 text-right text-emerald-700">
                                Rp {{ number_format($history->sum('total_harga'), 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>

                </table>

            </div>

        @endif

        <!-- FOOTER CETAK -->
        <div class="print-header mt-10 text-right">
            <p class="text-sm">
                Dicetak pada: {{ now()->format('d-m-Y H:i') }}
            </p>

            <br><br><br>

            <p class="text-sm font-semibold">
                Admin Toko Hewan
            </p>
        </div>

    </div>

</body>
</html>