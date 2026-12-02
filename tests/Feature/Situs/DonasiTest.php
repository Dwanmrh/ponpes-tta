<?php

use App\Models\KabarDonasi;
use App\Models\MutasiDonasi;
use App\Models\ProgramDonasi;

beforeEach(function () {
    $this->withoutVite();
});

test('halaman program menampilkan total dan laporan penggunaan dana', function () {
    $program = ProgramDonasi::factory()->create(['judul' => 'Karpet baru', 'slug' => 'karpet-baru', 'target' => 20_000_000]);
    MutasiDonasi::factory()->for($program, 'program')->create(['jumlah' => 6_000_000, 'keterangan' => 'Donasi dari Budi']);
    MutasiDonasi::factory()->for($program, 'program')->keluar()->create(['jumlah' => 1_500_000, 'keterangan' => 'Uang muka karpet']);
    KabarDonasi::factory()->for($program, 'program')->create(['judul' => 'Karpet sudah dipesan']);

    $this->get('/donasi/karpet-baru')
        ->assertOk()
        ->assertSee('Karpet baru')
        ->assertSee('Rp6.000.000')
        ->assertSee('dari target Rp20.000.000 (30%)')
        ->assertSee('Uang muka karpet')
        ->assertSee('Rp1.500.000')
        ->assertSee('Karpet sudah dipesan');
});

test('rincian dana masuk tidak ditampilkan agar nama donatur terjaga', function () {
    $program = ProgramDonasi::factory()->create();
    MutasiDonasi::factory()->for($program, 'program')->create(['keterangan' => 'Donasi dari Budi Santoso']);

    $this->get(route('donasi.show', $program))
        ->assertOk()
        ->assertDontSee('Budi Santoso')
        ->assertSee('Belum ada dana yang digunakan');
});

test('persentase dibatasi 100 bila dana melebihi target', function () {
    $program = ProgramDonasi::factory()->create(['target' => 1_000_000]);
    MutasiDonasi::factory()->for($program, 'program')->create(['jumlah' => 3_000_000]);

    expect($program->persen())->toBe(100);
});

test('program tanpa target tidak menampilkan batang kemajuan', function () {
    $program = ProgramDonasi::factory()->tanpaTarget()->create();

    $this->get(route('donasi.show', $program))
        ->assertOk()
        ->assertDontSee('role="progressbar"', false)
        ->assertDontSee('dari target');
});

test('program nonaktif atau tidak dikenal mengembalikan 404', function () {
    $program = ProgramDonasi::factory()->nonaktif()->create();

    $this->get(route('donasi.show', $program))->assertNotFound();
    $this->get('/donasi/tidak-ada')->assertNotFound();
});

test('rekening resmi ditampilkan bila sudah diisi', function () {
    $program = ProgramDonasi::factory()->create();

    $this->get(route('donasi.show', $program))->assertSee('[nama bank, nomor rekening resmi, atas nama]');

    config(['pesantren.rekening' => [['bank' => 'Bank Contoh', 'nomor' => '123 456 789', 'atas_nama' => 'Yayasan Contoh']]]);

    $this->get(route('donasi.show', $program))
        ->assertSee('Bank Contoh')
        ->assertSee('data-salin="123456789"', false)
        ->assertSee('Yayasan Contoh');
});
