<?php

test('halaman masuk tampil dalam bahasa indonesia', function () {
    $this->withoutVite();
    app()->setLocale('id');

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Masuk ke akun pengurus')
        ->assertSee('Lupa kata sandi?');
});

test('pesan gagal masuk dalam bahasa indonesia', function () {
    app()->setLocale('id');

    $this->post(route('login.store'), ['email' => 'salah@contoh.test', 'password' => 'salah'])
        ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
});
