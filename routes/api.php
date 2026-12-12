<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/check',function(){
    return response()->json(['message' => 'API route works']);
});

//route mahasiswa sederhana
Route::get('/mahasiswa',[MahasiswaController::class,'index']);
Route::get('/mahasiswa/{id}',[MahasiswaController::class,'show']);
Route::post('/mahasiswa',[MahasiswaController::class,'store']);
Route::put('/mahasiswa/{id}',[MahasiswaController::class,'update']);
Route::delete('/mahasiswa/{id}',[MahasiswaController::class,'destroy']);

// API Produk, Keranjang & Transaksi
Route::apiResource('products', ProductController::class);
Route::apiResource('cart', CartController::class)->only(['index', 'store', 'update', 'destroy']);
Route::apiResource('transactions', TransactionController::class)->only(['index', 'store', 'show', 'update', 'destroy']);