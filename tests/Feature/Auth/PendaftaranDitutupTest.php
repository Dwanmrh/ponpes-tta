<?php

test('pendaftaran akun mandiri ditutup', function () {
    $this->withoutVite();

    $this->get('/register')->assertNotFound();
    $this->get(route('login'))->assertOk()->assertDontSee('Sign up');
});
