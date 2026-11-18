<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('dokters.index');
});

Route::middleware('auth')->group(function () {

    Route::get('/dokters', [DokterController::class, 'index'])
        ->name('dokters.index');

    Route::middleware('admin')->group(function () {

        Route::get('/dokters/create', [DokterController::class, 'create'])
            ->name('dokters.create');

        Route::post('/dokters', [DokterController::class, 'store'])
            ->name('dokters.store');

        Route::get('/dokters/{dokter}/edit', [DokterController::class, 'edit'])
            ->name('dokters.edit');

        Route::put('/dokters/{dokter}', [DokterController::class, 'update'])
            ->name('dokters.update');

        Route::delete('/dokters/{dokter}', [DokterController::class, 'destroy'])
            ->name('dokters.destroy');
    });
});