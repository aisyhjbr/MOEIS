<?php
use App\Http\Controllers\Moeis\BantuanController;
use Illuminate\Support\Facades\Route;

Route::prefix('bantuan')->name('bantuan.')->controller(BantuanController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/panduan', 'show')->defaults('page','panduan')->name('panduan');
    Route::get('/soalan-lazim', 'show')->defaults('page','soalan-lazim')->name('soalan-lazim');
});
