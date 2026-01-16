<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;

Route::get('/pasiens', [PasienController::class, 'index'])->name('pasiens.index');
Route::get('/pasiens/create', [PasienController::class, 'create'])->name('pasiens.create');
Route::post('/pasiens', [PasienController::class, 'store'])->name('pasiens.store');
Route::get('pasiens/{pasien}/edit', [PasienController::class, 'edit'])->name('pasiens.edit');
Route::put('pasiens/{pasien}', [PasienController::class, 'update'])->name('pasiens.update');
Route::delete('pasiens/{pasien}', [PasienController::class, 'destroy'])->name('pasiens.destroy');


Route::get('/pasiens/{pasien}/kunjungans', [KunjunganController::class, 'index'])->name('kunjungans.index');
Route::get('/pasiens/{pasien}/kunjungans/create', [KunjunganController::class, 'create'])->name('kunjungans.create');
Route::post('/pasiens/{pasien}/kunjungans', [KunjunganController::class, 'store'])->name('kunjungans.store');
Route::get('kunjungans/{pasien}/edit/{kunjungan}', [KunjunganController::class, 'edit'])->name('kunjungans.edit');
Route::put('kunjungans/{pasien}/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungans.update');
Route::delete('kunjungans/{pasien}/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungans.destroy');


Route::get('/', [PasienController::class, 'index'])->name('pasiens.index');