<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\KasirController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PemeriksaanController as AdminPemeriksaanController;
use App\Http\Controllers\Admin\PermintaanJadwalController as AdminPermintaanJadwalController;
use App\Http\Controllers\Admin\ResepsionisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\PemeriksaanController as DokterPemeriksaanController;
use App\Http\Controllers\Kasir\PembayaranController as KasirPembayaranController;
use App\Http\Controllers\Resepsionis\AntreanController as ResepsionisAntreanController;
use App\Http\Controllers\Resepsionis\HewanController as ResepsionisHewanController;
use App\Http\Controllers\Resepsionis\PemilikController as ResepsionisPemilikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('role:admin,resepsionis')->prefix('resepsionis')->name('resepsionis.')->group(function () {
    Route::resource('pemiliks', ResepsionisPemilikController::class)->except(['show']);
    Route::resource('hewans', ResepsionisHewanController::class)->except(['show']);
    Route::resource('antreans', ResepsionisAntreanController::class)->except(['show', 'edit', 'update']);
    Route::patch('antreans/{antrean}/status', [ResepsionisAntreanController::class, 'updateStatus'])
        ->name('antreans.status');
    Route::get('history', [ResepsionisAntreanController::class, 'history'])->name('history.index');
});

Route::middleware('role:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/antrean', [DokterPemeriksaanController::class, 'indexAntrean'])->name('antrean.index');
    Route::get('/riwayat', [DokterPemeriksaanController::class, 'indexRiwayat'])->name('riwayat.index');
    Route::get('/pasien', [DokterPemeriksaanController::class, 'indexPasien'])->name('pasien.index');
    Route::get('/jadwal', [DokterPemeriksaanController::class, 'showJadwal'])->name('jadwal.index');
    Route::put('/jadwal', [DokterPemeriksaanController::class, 'updateJadwal'])->name('jadwal.update');
    Route::get('/hewan/{id_hewan}/riwayat', [DokterPemeriksaanController::class, 'riwayatHewan'])->name('riwayat.hewan');
    Route::get('/pemeriksaan/{id_antrean}/create', [DokterPemeriksaanController::class, 'create'])->name('pemeriksaan.create');
    Route::post('/pemeriksaan/{id_antrean}', [DokterPemeriksaanController::class, 'store'])->name('pemeriksaan.store');
});

Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pembayaran', [KasirPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/riwayat', [KasirPembayaranController::class, 'riwayat'])->name('riwayat.index');
    Route::get('/rekap', [KasirPembayaranController::class, 'rekap'])->name('rekap.index');
    Route::get('/pembayaran/{id_pemeriksaan}/proses', [KasirPembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran/{id_pemeriksaan}', [KasirPembayaranController::class, 'proses'])->name('pembayaran.proses');
    Route::get('/pembayaran/{id_pembayaran}/nota', [KasirPembayaranController::class, 'showNota'])->name('pembayaran.nota');
    Route::get('/pembayaran/{id_pembayaran}/nota/pdf', [KasirPembayaranController::class, 'cetakNota'])->name('pembayaran.nota.pdf');
});

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('admins', AdminController::class)->except(['show']);
    Route::resource('dokters', DokterController::class)->except(['show']);
    Route::resource('resepsionis', ResepsionisController::class)
        ->except(['show'])
        ->parameters(['resepsionis' => 'resepsionis']);
    Route::resource('kasirs', KasirController::class)->except(['show']);
    Route::get('/pemeriksaan', [AdminPemeriksaanController::class, 'index'])->name('pemeriksaan.index');
    Route::delete('/pemeriksaan/{pemeriksaan}', [AdminPemeriksaanController::class, 'destroy'])->name('pemeriksaan.destroy');
    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::delete('/pembayaran/{pembayaran}', [AdminPembayaranController::class, 'destroy'])->name('pembayaran.destroy');
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [AdminLaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/permintaan-jadwal', [AdminPermintaanJadwalController::class, 'index'])->name('permintaan-jadwal.index');
    Route::patch('/permintaan-jadwal/{permintaan}/setujui', [AdminPermintaanJadwalController::class, 'setujui'])->name('permintaan-jadwal.setujui');
    Route::patch('/permintaan-jadwal/{permintaan}/tolak', [AdminPermintaanJadwalController::class, 'tolak'])->name('permintaan-jadwal.tolak');
});
