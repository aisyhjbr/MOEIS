<?php
use App\Http\Controllers\Moeis\DashboardController;
use App\Http\Middleware\LocalMoeisDemo;
use Illuminate\Support\Facades\Route;

Route::middleware(LocalMoeisDemo::class)->name('moeis.')->group(function () {
    Route::get('/', [DashboardController::class,'launcher'])->name('index');
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    require __DIR__.'/moeis/awam.php';
    require __DIR__.'/moeis/kemasukan.php';
    require __DIR__.'/moeis/profil-murid.php';
    require __DIR__.'/moeis/sistem.php';
    require __DIR__.'/moeis/integrasi.php';
    require __DIR__.'/moeis/bantuan.php';
});
