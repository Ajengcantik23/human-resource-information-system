<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KenaikanGajiController;
use App\Http\Controllers\GajiPegawaiController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Redirect awal
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

/*
|--------------------------------------------------------------------------
| Semua halaman setelah login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    | Data Pegawai (CRUD + Search)
    */
    Route::get('/dashboard/pegawai', [PegawaiController::class, 'index'])
        ->name('pegawai.index');

    Route::get('/dashboard/pegawai/create', [PegawaiController::class, 'create'])
        ->name('pegawai.create');

    Route::post('/dashboard/pegawai', [PegawaiController::class, 'store'])
        ->name('pegawai.store');

    Route::get('/dashboard/pegawai/{id}/edit', [PegawaiController::class, 'edit'])
        ->name('pegawai.edit');

    Route::put('/dashboard/pegawai/{id}', [PegawaiController::class, 'update'])
        ->name('pegawai.update');

    Route::delete('/dashboard/pegawai/{id}', [PegawaiController::class, 'destroy'])
        ->name('pegawai.destroy');

    /*
    | Kenaikan Gaji
    */
    Route::resource('dashboard/kenaikan-gaji', KenaikanGajiController::class)
        ->names('kenaikan-gaji');

    /*
    | Gaji Pegawai
    */
    Route::any('dashboard/gaji-pegawai/{id}/print', [GajiPegawaiController::class, 'print'])
        ->name('gaji-pegawai.print');

    Route::resource('dashboard/gaji-pegawai', GajiPegawaiController::class)
        ->names('gaji-pegawai');

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth bawaan Laravel
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
