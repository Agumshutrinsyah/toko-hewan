<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    // Menambahkan produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk hewan berhasil ditambahkan!');
    }

    // Mengubah produk
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk hewan berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk hewan berhasil dihapus!');
    }

    // Download laporan PDF
    public function downloadPdf()
    {
        $products = Product::all();

        $pdf = Pdf::loadView(
            'products.product_pdf',
            compact('products')
        );

        return $pdf->download('laporan-produk-toko-hewan.pdf');
    }
}
