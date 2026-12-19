<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama mengarah ke form login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

// Route logout untuk navbar
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

// Route yang dilindungi autentikasi (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/products/download-pdf', [ProductController::class, 'downloadPdf'])->name('products.pdf');
    Route::resource('products', ProductController::class);
    Route::post('/transaction', [TransactionController::class, 'store'])
    ->name('transactions.store');
    Route::post('/transaction/products', [TransactionController::class, 'storeProduct'])
    ->name('transactions.products.store');
    Route::get('/history/pdf', [TransactionController::class, 'downloadPdf'])
    ->name('transactions.pdf');

    Route::get('/transaction', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/history', [TransactionController::class, 'history'])->name('transactions.history');
});