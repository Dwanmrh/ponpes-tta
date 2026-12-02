<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DasborController;
use App\Http\Controllers\DonasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('home');
Route::get('donasi/{program}', [DonasiController::class, 'show'])->name('donasi.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DasborController::class)->name('dashboard');

    Route::prefix('pengurus')->name('pengurus.')->group(function () {
        Route::livewire('profil', 'pages::pengurus.profil')->name('profil');
        Route::livewire('program', 'pages::pengurus.program')->name('program');
        Route::livewire('program/buat', 'pages::pengurus.program-form')->name('program.buat');
        Route::livewire('program/{program}', 'pages::pengurus.program-kelola')->name('program.kelola');
        Route::livewire('program/{program}/ubah', 'pages::pengurus.program-form')->name('program.ubah');
    });
});

require __DIR__.'/settings.php';
