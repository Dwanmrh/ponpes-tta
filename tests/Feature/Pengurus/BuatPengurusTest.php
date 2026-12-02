<?php

use App\Models\User;

test('perintah pengurus:buat membuat akun yang langsung terverifikasi', function () {
    $this->artisan('pengurus:buat')
        ->expectsQuestion('Nama pengurus', 'Ustadz Contoh')
        ->expectsQuestion('Email', 'Pengurus@Contoh.test')
        ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'rahasia-panjang')
        ->assertSuccessful();

    $pengurus = User::query()->sole();

    expect($pengurus->email)->toBe('pengurus@contoh.test')
        ->and($pengurus->email_verified_at)->not->toBeNull();
});
