<?php

use App\Http\Controllers\OperasiController;
use App\Http\Controllers\RsiaSurgicalSafetyChecklistController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('operasi')->name('operasi.')->group(function () {
    Route::get('/', [OperasiController::class, 'index'])->middleware('erm.menu:operasi')->name('index');
    Route::get('/jadwal', [OperasiController::class, 'getJadwal'])->name('jadwal');
    Route::get('/paket-rsia', [OperasiController::class, 'getPaketRsia'])->name('paket.rsia');
    Route::get('/paket-detail', [OperasiController::class, 'getPaketDetail'])->name('paket.detail');
    Route::get('/booking/by-rawat', [OperasiController::class, 'getBookingByRawat'])->name('booking.by-rawat');
    Route::post('/booking/simpan', [OperasiController::class, 'simpanBooking'])->name('booking.simpan');
    Route::post('/booking/update', [OperasiController::class, 'updateBooking'])->name('booking.update');
    Route::post('/booking/status', [OperasiController::class, 'updateStatusBooking'])->name('booking.status');
    Route::delete('/booking/hapus', [OperasiController::class, 'hapusBooking'])->name('booking.hapus');
    Route::get('/laporan', [OperasiController::class, 'getLaporan'])->name('laporan.detail');
    Route::post('/laporan/simpan', [OperasiController::class, 'simpanLaporan'])->name('laporan.simpan');
    Route::delete('/laporan/hapus', [OperasiController::class, 'hapusLaporan'])->name('laporan.hapus');
    Route::get('/laporan/cetak/{no_rawat}', [OperasiController::class, 'cetakLaporan'])->name('laporan.cetak');
    Route::get('/pasien/cari', [OperasiController::class, 'cariPasien'])->name('pasien.cari');

    Route::prefix('surgical-safety-checklist')->name('ssc.')->group(function () {
        Route::get('/detail', [RsiaSurgicalSafetyChecklistController::class, 'show'])->name('detail');
        Route::post('/sign-in', [RsiaSurgicalSafetyChecklistController::class, 'saveSignIn'])->name('sign-in.simpan');
        Route::post('/time-out', [RsiaSurgicalSafetyChecklistController::class, 'saveTimeOut'])->name('time-out.simpan');
        Route::post('/sign-out', [RsiaSurgicalSafetyChecklistController::class, 'saveSignOut'])->name('sign-out.simpan');
        Route::delete('/hapus', [RsiaSurgicalSafetyChecklistController::class, 'destroy'])->name('hapus');
        Route::get('/cetak/{no_rawat}', [RsiaSurgicalSafetyChecklistController::class, 'cetak'])->name('cetak');
    });
});

