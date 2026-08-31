<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Management\UlarController;

// Public Route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Guest Only Route
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated Route
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Ular dengan Pembatasan Role
    Route::prefix('management')->name('management.')->group(function () {
        // Semua user terautentikasi (admin, editor, contributor) bisa lihat & tambah
        Route::get('/ular', [UlarController::class, 'index'])->name('ular.index');
        Route::get('/ular/create', [UlarController::class, 'create'])->name('ular.create');
        Route::post('/ular', [UlarController::class, 'store'])->name('ular.store');
        Route::get('/ular/{ular}', [UlarController::class, 'show'])->name('ular.show');

        // Hanya Admin & Editor yang bisa Edit dan Hapus
        Route::middleware('role:admin,editor')->group(function () {
            Route::get('/ular/{ular}/edit', [UlarController::class, 'edit'])->name('ular.edit');
            Route::put('/ular/{ular}', [UlarController::class, 'update'])->name('ular.update');
        });

        // Hanya Admin yang bisa Hapus Permanen
        Route::middleware('role:admin')->group(function () {
            Route::delete('/ular/{ular}', [UlarController::class, 'destroy'])->name('ular.destroy');
        });
    });
});