<?php
use App\Http\Controllers\Moeis\PengurusanSistemController;
use Illuminate\Support\Facades\Route;

Route::prefix('sistem')->name('sistem.')->controller(PengurusanSistemController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/pengguna', 'show')->defaults('page','pengguna')->name('pengguna');
    Route::get('/pengguna/eksport', 'export')->defaults('page','pengguna')->name('pengguna.export');
    Route::post('/pengguna', 'store')->defaults('page','pengguna')->name('pengguna.store');
    Route::put('/pengguna/{record}', 'update')->defaults('page','pengguna')->name('pengguna.update');
    Route::delete('/pengguna/{record}', 'destroy')->defaults('page','pengguna')->name('pengguna.destroy');
    Route::get('/modul', 'show')->defaults('page','modul')->name('modul');
    Route::get('/modul/eksport', 'export')->defaults('page','modul')->name('modul.export');
    Route::post('/modul', 'store')->defaults('page','modul')->name('modul.store');
    Route::put('/modul/{record}', 'update')->defaults('page','modul')->name('modul.update');
    Route::delete('/modul/{record}', 'destroy')->defaults('page','modul')->name('modul.destroy');
    Route::get('/notifikasi', 'show')->defaults('page','notifikasi')->name('notifikasi');
    Route::get('/notifikasi/eksport', 'export')->defaults('page','notifikasi')->name('notifikasi.export');
    Route::post('/notifikasi', 'store')->defaults('page','notifikasi')->name('notifikasi.store');
    Route::put('/notifikasi/{record}', 'update')->defaults('page','notifikasi')->name('notifikasi.update');
    Route::delete('/notifikasi/{record}', 'destroy')->defaults('page','notifikasi')->name('notifikasi.destroy');
    Route::get('/hebahan', 'show')->defaults('page','hebahan')->name('hebahan');
    Route::get('/hebahan/eksport', 'export')->defaults('page','hebahan')->name('hebahan.export');
    Route::post('/hebahan', 'store')->defaults('page','hebahan')->name('hebahan.store');
    Route::put('/hebahan/{record}', 'update')->defaults('page','hebahan')->name('hebahan.update');
    Route::delete('/hebahan/{record}', 'destroy')->defaults('page','hebahan')->name('hebahan.destroy');
    Route::get('/takwim', 'show')->defaults('page','takwim')->name('takwim');
    Route::get('/takwim/eksport', 'export')->defaults('page','takwim')->name('takwim.export');
    Route::post('/takwim', 'store')->defaults('page','takwim')->name('takwim.store');
    Route::put('/takwim/{record}', 'update')->defaults('page','takwim')->name('takwim.update');
    Route::delete('/takwim/{record}', 'destroy')->defaults('page','takwim')->name('takwim.destroy');
    Route::get('/pengauditan', 'show')->defaults('page','pengauditan')->name('pengauditan');
    Route::get('/penyelarasan', 'show')->defaults('page','penyelarasan')->name('penyelarasan');
    Route::get('/penyelarasan/eksport', 'export')->defaults('page','penyelarasan')->name('penyelarasan.export');
    Route::post('/penyelarasan', 'store')->defaults('page','penyelarasan')->name('penyelarasan.store');
    Route::put('/penyelarasan/{record}', 'update')->defaults('page','penyelarasan')->name('penyelarasan.update');
    Route::delete('/penyelarasan/{record}', 'destroy')->defaults('page','penyelarasan')->name('penyelarasan.destroy');
});
