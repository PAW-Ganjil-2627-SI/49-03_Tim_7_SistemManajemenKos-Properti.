<?php


use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('penghuni.index'));

// Penghuni
Route::resource('penghuni', PenghuniController::class)->except('show');

// Kamar
Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/kamar/detail', [KamarController::class, 'detail'])->name('kamar.detail');
Route::get('/kamar/kelola', [KamarController::class, 'admin'])->name('kamar.admin');
Route::resource('kamar', KamarController::class)->except(['index', 'show']);