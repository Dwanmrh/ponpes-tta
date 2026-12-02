<?php

use App\Models\MutasiDonasi;
use App\Models\ProgramDonasi;

beforeEach(function () {
    $this->withoutVite();
});

test('beranda menampilkan profil pesantren dan semua bagian menu', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(config('pesantren.nama'))
        ->assertSee(['id="profil"', 'id="program"', 'id="fasilitas"', 'id="kegiatan"', 'id="donasi"', 'id="kontak"'], false);
});

test('data yang belum diisi tampil sebagai penanda menunggu data', function () {
    config(['pesantren.pengasuh.nama' => null]);

    $this->get(route('home'))->assertSee('[nama pengasuh]');

    config(['pesantren.pengasuh.nama' => 'Nama Contoh Pengasuh']);

    $this->get(route('home'))
        ->assertSee('Nama Contoh Pengasuh')
        ->assertDontSee('[nama pengasuh]');
});

test('pita rancangan hanya muncul selama mode draf', function () {
    config(['pesantren.draf' => true]);
    $this->get(route('home'))->assertSee('Rancangan usulan')->assertSee('noindex', false);

    config(['pesantren.draf' => false]);
    $this->get(route('home'))->assertDontSee('Rancangan usulan')->assertDontSee('noindex', false);
});

test('tombol whatsapp memakai nomor pengurus bila sudah diisi', function () {
    config(['pesantren.kontak.whatsapp' => null]);
    $this->get(route('home'))->assertDontSee('wa.me', false)->assertSee('nomor WhatsApp menunggu data');

    config(['pesantren.kontak.whatsapp' => '+62 812-0000-0000']);
    $this->get(route('home'))->assertSee('https://wa.me/6281200000000', false);
});

test('beranda hanya menampilkan program donasi yang aktif beserta dana terkumpul', function () {
    $aktif = ProgramDonasi::factory()->create(['judul' => 'Karpet ruang mengaji', 'target' => 10_000_000]);
    ProgramDonasi::factory()->nonaktif()->create(['judul' => 'Program yang sudah ditutup']);
    MutasiDonasi::factory()->for($aktif, 'program')->create(['jumlah' => 2_500_000]);
    MutasiDonasi::factory()->for($aktif, 'program')->keluar()->create(['jumlah' => 1_000_000]);

    $this->get(route('home'))
        ->assertSee('Karpet ruang mengaji')
        ->assertSee('Rp2.500.000 terkumpul')
        ->assertSee('aria-valuenow="25"', false)
        ->assertSee(route('donasi.show', $aktif))
        ->assertDontSee('Program yang sudah ditutup');
});

test('beranda tetap tampil saat belum ada program donasi', function () {
    $this->get(route('home'))->assertOk()->assertSee('Belum ada program donasi');
});

test('peta dibuat otomatis dari alamat bila sematan peta belum diisi', function () {
    config(['pesantren.kontak.peta_embed' => null, 'pesantren.kontak.alamat' => 'Jl. Contoh No. 1']);
    $this->get(route('home'))->assertSee('https://maps.google.com/maps?output=embed', false);

    config(['pesantren.kontak.alamat' => null]);
    $this->get(route('home'))->assertDontSee('<iframe', false)->assertSee('[peta lokasi Google Maps]');
});

test('saluran whatsapp tampil bersama media sosial lain', function () {
    $this->get(route('home'))->assertSee('https://whatsapp.com/channel/', false)->assertSee('Saluran WhatsApp');
});
