<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Education\PenangananGigitanController;
use App\Http\Controllers\EncyclopediaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Management\UlarController;
use App\Http\Controllers\Taxonomy\CategoriesFamiliesController;
use App\Http\Controllers\Taxonomy\TaksonomiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Route
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ensiklopedia', [EncyclopediaController::class, 'index'])->name('encyclopedia.index');
Route::get('/ensiklopedia/{ular:slug}', [EncyclopediaController::class, 'show'])->name('encyclopedia.show');
Route::post('/language', [LanguageController::class, 'update'])->name('language.update');

// Guest Only Route
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated Route
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route Manajemen User
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Route Manajemen Taksonomi
    Route::prefix('taxonomy')->name('taxonomy.')->group(function () {
        Route::get('/categories-families', [CategoriesFamiliesController::class, 'index'])
            ->name('categories-families.index');

        Route::prefix('taksonomi')->name('taksonomi.')->group(function () {
            // Semua user authenticated bisa melihat
            Route::get('/', [TaksonomiController::class, 'index'])->name('index');
            Route::get('/{taksonomi}', [TaksonomiController::class, 'show'])->name('show');

            // Hanya Admin & Editor yang bisa create, edit, update
            Route::middleware('role:admin,editor')->group(function () {
                Route::post('/', [TaksonomiController::class, 'store'])->name('store');
                Route::put('/{taksonomi}', [TaksonomiController::class, 'update'])->name('update');
            });

            // Hanya Admin yang bisa delete
            Route::middleware('role:admin')->group(function () {
                Route::delete('/{taksonomi}', [TaksonomiController::class, 'destroy'])->name('destroy');
            });
        });
    });

    Route::get('/education/first-aid', [PenangananGigitanController::class, 'index'])
        ->name('education.penanganan-gigitan.index');

    // Manajemen Ular
    Route::prefix('management')->name('management.')->group(function () {
        // Semua user terautentikasi (admin, editor, contributor) bisa lihat & tambah
        Route::get('/ular', [UlarController::class, 'index'])->name('ular.index');
        Route::get('/ular/create', [UlarController::class, 'create'])->name('ular.create');
        Route::post('/ular', [UlarController::class, 'store'])->name('ular.store');
        Route::get('/ular/{ular}', [UlarController::class, 'show'])->name('ular.show');

        // Hanya Admin & Editor yang bisa Edit dan Hapus
        Route::middleware('role:admin,editor')->group(function () {
            Route::get('/ular/{ular}/form-data', [UlarController::class, 'formData'])->name('ular.form-data');
            Route::get('/ular/{ular}/edit', [UlarController::class, 'edit'])->name('ular.edit');
            Route::put('/ular/{ular}', [UlarController::class, 'update'])->name('ular.update');
        });

        // Hanya Admin yang bisa Hapus Permanen
        Route::middleware('role:admin')->group(function () {
            Route::delete('/ular/{ular}', [UlarController::class, 'destroy'])->name('ular.destroy');
        });
    });
});
