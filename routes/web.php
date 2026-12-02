<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DonasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('home');
Route::get('donasi/{program}', [DonasiController::class, 'show'])->name('donasi.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
