<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function downloadPdf()
{
    $history = Transaction::with('details.product')
        ->latest()
        ->get();

    $pdf = Pdf::loadView(
        'transactions.history_pdf',
        compact('history')
    );

    $pdf->setPaper('A4', 'landscape');

    return $pdf->download('laporan-riwayat-transaksi.pdf');
}
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.index', compact('products'));
    }

    // Menyimpan beberapa barang dalam satu transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|integer|min:1',
        ]);

        $productIds = $validated['product_id'];
        $quantities = $validated['quantity'];

        // Gabungkan jika barang yang sama dipilih lebih dari sekali
        $items = [];

        foreach ($productIds as $index => $id) {
            $items[$id] = ($items[$id] ?? 0) + $quantities[$index];
        }

        DB::transaction(function () use ($items) {

            $products = Product::whereIn('id', array_keys($items))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalHarga = 0;

            // Periksa stok dan hitung total
            foreach ($items as $id => $quantity) {

                $product = $products->get($id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'quantity_error' => 'Barang tidak ditemukan.',
                    ]);
                }

                if ($product->stok < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity_error' =>
                            'Stok ' . $product->nama_barang .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $product->stok,
                    ]);
                }

                $totalHarga += $product->harga * $quantity;
            }

            // Buat satu nomor nota
            $transaction = Transaction::create([
                'nomor_nota' => 'TRX' . strtoupper(uniqid()),
                'total_harga' => $totalHarga,
            ]);

            // Simpan seluruh barang ke detail transaksi
            foreach ($items as $id => $quantity) {

                $product = $products->get($id);

                $subtotal = $product->harga * $quantity;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'harga_satuan' => $product->harga,
                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok
                $product->decrement('stok', $quantity);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Semua barang berhasil disimpan dalam satu transaksi!');
    }

    // Tambah barang baru langsung dari halaman transaksi
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
        ]);

        Product::create($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function history()
    {
        $history = Transaction::with('details.product')
            ->latest()
            ->get();

        return view('transactions.history', compact('history'));
    }
}