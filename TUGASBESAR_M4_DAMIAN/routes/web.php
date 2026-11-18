<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PoliController;
use Illuminate\Support\Facades\Route;

// ---------- Autentikasi ----------
// Nama route 'login' sengaja dipakai: middleware bawaan 'auth' otomatis
// mengarahkan pengguna yang belum login ke route bernama 'login'.
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
// ---------- Halaman aplikasi (wajib login) ----------
Route::middleware('cek.login')->group(function () {

    // Beranda (view statis)
    Route::view('/', 'beranda')->name('beranda');

    // Manajemen Pasien (CRUD: index, store, edit, update, destroy)
    Route::middleware('role:admin')->group(function () {
        Route::resource('pasien', PasienController::class)->except(['create', 'show']);
    });
    // Ruang Poliklinik (menampilkan data)
    Route::get('/poli-klinik', [PoliController::class, 'index'])->name('poli.index');

});