<?php
use App\Http\Controllers\Moeis\IntegrasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('integrasi')->name('integrasi.')->controller(IntegrasiController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/luaran', 'show')->defaults('page','luaran')->name('luaran');
    Route::post('/luaran/uji', 'sync')->defaults('page','luaran')->name('luaran.sync');
    Route::get('/dalaman', 'show')->defaults('page','dalaman')->name('dalaman');
    Route::post('/dalaman/uji', 'sync')->defaults('page','dalaman')->name('dalaman.sync');
    Route::get('/log', 'show')->defaults('page','log')->name('log');
});
