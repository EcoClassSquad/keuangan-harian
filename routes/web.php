<?php 
use App\Http\Controllers\TransaksiController; // Pastikan path ini benar
use Illuminate\Support\Facades\Route;

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/create', [TransaksiController::class, 'create']);
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');