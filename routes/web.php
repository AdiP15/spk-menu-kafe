<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/ringkasan', DashboardController::class)->name('dashboard');

    Route::resource('menu', MenuController::class)->except('show')->parameters(['menu' => 'menu']);
    Route::resource('kriteria', CriterionController::class)->except('show')->parameters(['kriteria' => 'criterion']);

    Route::get('/nilai', [ScoreController::class, 'index'])->name('nilai.index');
    Route::get('/nilai/{menu}', [ScoreController::class, 'edit'])->name('nilai.edit');
    Route::put('/nilai/{menu}', [ScoreController::class, 'update'])->name('nilai.update');

    Route::get('/perhitungan', [CalculationController::class, 'index'])->name('perhitungan');
    Route::get('/laporan', [CalculationController::class, 'report'])->name('laporan');
});
