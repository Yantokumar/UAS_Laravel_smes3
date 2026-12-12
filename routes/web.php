<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transactions/{id}/cetak', [TransactionController::class, 'cetakPdf'])->name('transaction.cetakPdf');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::view('/keranjang', 'keranjang')->name('keranjang');

    Route::view('/transaksi', 'transaksi')->name('transaksi');

    Route::get('/products', [ProductController::class, 'index'])->name('product');

    Route::get('/products/data', [ProductController::class, 'getData'])->name('products.data');

    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');

    Route::post('/products', [ProductController::class, 'store'])->name('product.store');

    Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');

    Route::put('/products/{id}', [ProductController::class, 'update'])->name('product.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::get('/product/cetak-pdf', [ProductController::class, 'cetakPdf'])->name('product.cetakPdf');



    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');

    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');

    Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');

    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');

    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';