<?php

use App\Http\Controllers\DataUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RenbutController;
use App\Http\Controllers\RoController;
use App\Http\Controllers\UnitBludController;
use App\Http\Controllers\AkunController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('index');

    Route::middleware('superuser')->group(function () {
        Route::post('data-blud', [UnitBludController::class, 'store'])->name('data-blud.store');
        Route::put('data-blud/{data_blud}', [UnitBludController::class, 'update'])->name('data-blud.update');
        Route::delete('data-blud/{data_blud}', [UnitBludController::class, 'destroy'])->name('data-blud.destroy');
    });

    Route::get('/api/akun', [AkunController::class, 'select2']);
    Route::get('/renbut-per-unit',[RenbutController::class, 'indexPerUnit'])->name('renbut-per-unit');
    Route::get('/rba',[RoController::class, 'index'])->name('rba');

    // Route::post('/rencana-kebutuhan/update-akun', [RenbutController::class, 'updateAkun']);
    Route::put('/rencana-kebutuhan/{id}', [RenbutController::class, 'update'])->name('rencana-kebutuhan.update');
    Route::get('/rencana-kebutuhan-input',[RenbutController::class, 'input'])->name('rencana-kebutuhan.input');
    Route::get('/rencana-kebutuhan/data', [RenbutController::class, 'data']);
    // Route::post('/rencana-kebutuhan/update-sumber-dana', [RenbutController::class, 'updateSumberDana']);

    Route::resource('rencana-kebutuhan', RenbutController::class);
    Route::get('/rincian-objek/pdf', [RenbutController::class, 'downloadPdf'])->name('rincian.pdf');
    Route::get('/rba/pdf', [RoController::class, 'downloadPdf'])->name('rba.pdf');

    Route::resource('rincian-objek', RoController::class);
    Route::resource('data-user', DataUserController::class);
    Route::resource('data-blud', UnitBludController::class)->only(['index', 'show']);

    Route::middleware('kapusktu')->group(function () {
        Route::post('/rencana-kebutuhan/update-sumber-dana', [RenbutController::class, 'updateSumberDana']);
        Route::post('/rencana-kebutuhan/update-akun', [RenbutController::class, 'updateAkun']);
        Route::delete('/rencana-kebutuhan/{id}', [RenbutController::class, 'destroy'])
        ->name('rencana-kebutuhan.destroy');
    });

    Route::resource('akun', AkunController::class);

    Route::get('{any}', [HomeController::class, 'index'])->where('any', '.*');
});
