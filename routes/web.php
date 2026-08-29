<?php

use Illuminate\Support\Facades\Route;

// Import Controller Berdasarkan Namespace Modul
use App\Http\Controllers\Taxonomy\TaksonomiController;
use App\Http\Controllers\Taxonomy\TingkatBisaController;
use App\Http\Controllers\Taxonomy\CaraBerkembangBiakController;

use App\Http\Controllers\Management\UlarController;
use App\Http\Controllers\Management\CiriFisikController;
use App\Http\Controllers\Management\HabitatController;
use App\Http\Controllers\Management\GaleriController;

use App\Http\Controllers\Rescue\AlatRescueController;
use App\Http\Controllers\Rescue\UlarAlatRescueController;

use App\Http\Controllers\Education\PenangananGigitanController;

Route::get('/', function () {
    return redirect()->route('management.ular.index');
});

/*
|--------------------------------------------------------------------------
| 1. Modul Taxonomy (Master Data Taksonomi)
|--------------------------------------------------------------------------
*/
Route::prefix('taxonomy')->name('taxonomy.')->group(function () {
    Route::resource('taksonomi', TaksonomiController::class);
    Route::resource('tingkat-bisa', TingkatBisaController::class);
    Route::resource('cara-berkembang-biak', CaraBerkembangBiakController::class);
});

/*
|--------------------------------------------------------------------------
| 2. Modul Management (Data Utama Ular & Attributes)
|--------------------------------------------------------------------------
*/
Route::prefix('management')->name('management.')->group(function () {
    Route::resource('ular', UlarController::class);
    Route::resource('ciri-fisik', CiriFisikController::class);
    Route::resource('habitat', HabitatController::class);
    Route::resource('galeri', GaleriController::class);
});

/*
|--------------------------------------------------------------------------
| 3. Modul Rescue (Peralatan & Relasi Rescue)
|--------------------------------------------------------------------------
*/
Route::prefix('rescue')->name('rescue.')->group(function () {
    Route::resource('alat-rescue', AlatRescueController::class);
    Route::resource('ular-alat-rescue', UlarAlatRescueController::class);
});

/*
|--------------------------------------------------------------------------
| 4. Modul Education (Penanganan Medis & Gigitan)
|--------------------------------------------------------------------------
*/
Route::prefix('education')->name('education.')->group(function () {
    Route::resource('penanganan-gigitan', PenangananGigitanController::class);
});