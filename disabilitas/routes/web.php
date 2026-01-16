<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DisabilitasController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [DisabilitasController::class, 'index'])->name('disabilitas.index');
Route::get('/daftar', [DisabilitasController::class, 'create'])->name('disabilitas.create');
Route::post('/daftar', [DisabilitasController::class, 'store'])->name('disabilitas.store');
Route::get('/admin/disabilitas/{id}', [DisabilitasController::class, 'show'])->name('admin.show');

// Dashboard (hanya untuk admin login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DisabilitasController::class, 'admin'])->name('admin.index');
    Route::get('/admin/disabilitas/{id}/edit', [DisabilitasController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/disabilitas/{id}', [DisabilitasController::class, 'update'])->name('admin.update');
    Route::delete('/admin/disabilitas/{id}', [DisabilitasController::class, 'destroy'])->name('admin.destroy');


    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
