<?php
use App\Http\Controllers\Moeis\PengurusanAwamController;
use Illuminate\Support\Facades\Route;

Route::prefix('awam')->name('awam.')->controller(PengurusanAwamController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/panduan', 'show')->defaults('page','panduan')->name('panduan');
    Route::get('/profil-penjaga', 'show')->defaults('page','profil-penjaga')->name('profil-penjaga');
    Route::get('/profil-penjaga/eksport', 'export')->defaults('page','profil-penjaga')->name('profil-penjaga.export');
    Route::post('/profil-penjaga', 'store')->defaults('page','profil-penjaga')->name('profil-penjaga.store');
    Route::put('/profil-penjaga/{record}', 'update')->defaults('page','profil-penjaga')->name('profil-penjaga.update');
    Route::delete('/profil-penjaga/{record}', 'destroy')->defaults('page','profil-penjaga')->name('profil-penjaga.destroy');
    Route::get('/anak-jagaan', 'show')->defaults('page','anak-jagaan')->name('anak-jagaan');
    Route::get('/anak-jagaan/eksport', 'export')->defaults('page','anak-jagaan')->name('anak-jagaan.export');
    Route::post('/anak-jagaan', 'store')->defaults('page','anak-jagaan')->name('anak-jagaan.store');
    Route::put('/anak-jagaan/{record}', 'update')->defaults('page','anak-jagaan')->name('anak-jagaan.update');
    Route::delete('/anak-jagaan/{record}', 'destroy')->defaults('page','anak-jagaan')->name('anak-jagaan.destroy');
    Route::get('/permohonan', 'show')->defaults('page','permohonan')->name('permohonan');
    Route::get('/permohonan/eksport', 'export')->defaults('page','permohonan')->name('permohonan.export');
    Route::get('/permohonan/{record}/surat', 'letter')->defaults('page','permohonan')->name('permohonan.letter');
    Route::post('/permohonan', 'store')->defaults('page','permohonan')->name('permohonan.store');
    Route::put('/permohonan/{record}', 'update')->defaults('page','permohonan')->name('permohonan.update');
    Route::delete('/permohonan/{record}', 'destroy')->defaults('page','permohonan')->name('permohonan.destroy');
    Route::get('/status-penawaran', 'show')->defaults('page','status-penawaran')->name('status-penawaran');
    Route::get('/status-penawaran/eksport', 'export')->defaults('page','status-penawaran')->name('status-penawaran.export');
    Route::get('/status-penawaran/{record}/surat', 'letter')->defaults('page','status-penawaran')->name('status-penawaran.letter');
    Route::put('/status-penawaran/{record}', 'update')->defaults('page','status-penawaran')->name('status-penawaran.update');
    Route::get('/kehadiran', 'show')->defaults('page','kehadiran')->name('kehadiran');
    Route::get('/kehadiran/eksport', 'export')->defaults('page','kehadiran')->name('kehadiran.export');
    Route::post('/kehadiran', 'store')->defaults('page','kehadiran')->name('kehadiran.store');
    Route::put('/kehadiran/{record}', 'update')->defaults('page','kehadiran')->name('kehadiran.update');
    Route::delete('/kehadiran/{record}', 'destroy')->defaults('page','kehadiran')->name('kehadiran.destroy');
    Route::get('/penyelarasan', 'show')->defaults('page','penyelarasan')->name('penyelarasan');
    Route::get('/penyelarasan/eksport', 'export')->defaults('page','penyelarasan')->name('penyelarasan.export');
    Route::post('/penyelarasan', 'store')->defaults('page','penyelarasan')->name('penyelarasan.store');
    Route::put('/penyelarasan/{record}', 'update')->defaults('page','penyelarasan')->name('penyelarasan.update');
    Route::delete('/penyelarasan/{record}', 'destroy')->defaults('page','penyelarasan')->name('penyelarasan.destroy');
});
