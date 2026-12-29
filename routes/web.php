<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\PemeriksaanController as DokterPemeriksaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('role:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/antrean', [DokterPemeriksaanController::class, 'indexAntrean'])->name('antrean.index');
    Route::get('/hewan/{id_hewan}/riwayat', [DokterPemeriksaanController::class, 'riwayatHewan'])->name('riwayat.hewan');
    Route::get('/pemeriksaan/{id_antrean}/create', [DokterPemeriksaanController::class, 'create'])->name('pemeriksaan.create');
    Route::post('/pemeriksaan/{id_antrean}', [DokterPemeriksaanController::class, 'store'])->name('pemeriksaan.store');
});
