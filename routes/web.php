<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HargaPanganController;

/* FRONT */
Route::get('/', [HargaPanganController::class, 'index']);
Route::get('/komoditas/{id}', [HargaPanganController::class, 'detail']);
Route::get('/tabel-harga', [HargaPanganController::class, 'tabel']);

/* EXPORT */
Route::get('/export-excel', [HargaPanganController::class, 'exportExcel']);

/* ADMIN INPUT HARGA */
Route::get('/admin/harga/create', [HargaPanganController::class, 'create']);
Route::post('/admin/harga', [HargaPanganController::class, 'store']);
