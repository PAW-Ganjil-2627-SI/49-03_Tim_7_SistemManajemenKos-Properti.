<?php

use App\Http\Controllers\KamarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/kamar/detail', [KamarController::class, 'detail'])->name('kamar.detail');
Route::get('/kamar/kelola', [KamarController::class, 'admin'])->name('kamar.admin');
Route::resource('kamar', KamarController::class)->except(['index', 'show']);
});