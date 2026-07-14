<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JemaatController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\JadwalIbadahController;
use App\Http\Controllers\InventarisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jadwal', [JadwalIbadahController::class, 'publik'])->name('jadwal.publik');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Semua resource hanya untuk Sekretaris
Route::middleware(['auth', 'role:sekretaris'])->group(function () {
    Route::resource('jemaat', JemaatController::class);
    Route::resource('keuangan', KeuanganController::class)->except(['show']);
    Route::post('keuangan/{keuangan}/batal', [KeuanganController::class, 'batal'])->name('keuangan.batal');
    Route::get('laporan-keuangan', [KeuanganController::class, 'laporan'])->name('keuangan.laporan');
    Route::post('laporan-keuangan/export-excel', [App\Http\Controllers\ExportKeuanganController::class, 'exportExcel'])->name('keuangan.export-excel');
    Route::resource('jadwal-ibadah', JadwalIbadahController::class);
    Route::resource('inventaris', InventarisController::class);
});

require __DIR__.'/auth.php';