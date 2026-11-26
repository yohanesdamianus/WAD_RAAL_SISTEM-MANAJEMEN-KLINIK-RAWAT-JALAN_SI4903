<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangPoliController;


Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


Route::middleware('auth')->group(function () {

    
    Route::get('/', [RuangPoliController::class, 'index'])
        ->name('ruang.index');

    
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    
    Route::middleware('role:admin')->group(function () {

        Route::get('/ruang-poli/tambah',
            [RuangPoliController::class, 'create'])
            ->name('ruang.create');

        Route::post('/ruang-poli',
            [RuangPoliController::class, 'store'])
            ->name('ruang.store');

        Route::get('/ruang-poli/{id}/edit',
            [RuangPoliController::class, 'edit'])
            ->name('ruang.edit');

        Route::put('/ruang-poli/{id}',
            [RuangPoliController::class, 'update'])
            ->name('ruang.update');

        Route::delete('/ruang-poli/{id}',
            [RuangPoliController::class, 'destroy'])
            ->name('ruang.destroy');
    });
});