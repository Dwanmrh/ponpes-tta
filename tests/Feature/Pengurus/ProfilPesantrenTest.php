<?php

use App\Models\ProfilPesantren;
use App\Models\ProgramDonasi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    config(['pesantren.kontak.whatsapp' => null]);
});

test('tamu tidak bisa membuka halaman profil pesantren', function () {
    $this->get(route('pengurus.profil'))->assertRedirect(route('login'));
});

test('isian profil yang disimpan pengurus tampil di website', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->set('pengasuh.nama', 'KH. Nama Contoh')
        ->set('kontak.alamat', 'Jl. Contoh No. 1')
        ->set('kontak.whatsapp', '0812-3456-7890')
        ->set('angka.0.nilai', '120')
        ->set('program.0.isi', 'Target 30 juz dalam 3 tahun.')
        ->call('simpan')
        ->assertHasNoErrors();

    expect(ProfilPesantren::query()->sole()->isi['kontak']['whatsapp'])->toBe('6281234567890');

    $this->get(route('home'))
        ->assertSee('KH. Nama Contoh')
        ->assertSee('Jl. Contoh No. 1')
        ->assertSee('https://wa.me/6281234567890', false)
        ->assertSee('120')
        ->assertSee('Target 30 juz dalam 3 tahun.')
        ->assertDontSee('[nama pengasuh]')
        ->assertSee('[hari dan jam]');
});

test('kode sematan peta diambil alamatnya dan hanya menerima google maps', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->set('kontak.peta_embed', '<iframe src="https://www.google.com/maps/embed?pb=abc&amp;x=1" width="600"></iframe>')
        ->call('simpan')
        ->assertHasNoErrors();

    expect(ProfilPesantren::query()->sole()->isi['kontak']['peta_embed'])->toBe('https://www.google.com/maps/embed?pb=abc&x=1');

    Livewire::test('pages::pengurus.profil')
        ->set('kontak.peta_embed', 'https://situs-lain.test/peta')
        ->set('kontak.whatsapp', '12345')
        ->call('simpan')
        ->assertHasErrors(['kontak.peta_embed', 'kontak.whatsapp']);
});

test('rekening yang disimpan tampil di halaman donasi', function () {
    $this->actingAs(User::factory()->create());
    $program = ProgramDonasi::factory()->create();

    Livewire::test('pages::pengurus.profil')
        ->call('tambah', 'rekening')
        ->set('rekening.0.bank', 'BSI')
        ->set('rekening.0.nomor', '7123 4567 89')
        ->set('rekening.0.atas_nama', 'Yayasan Contoh')
        ->call('simpan')
        ->assertHasNoErrors();

    $this->get(route('donasi.show', $program))
        ->assertSee('Transfer BSI')
        ->assertSee('data-salin="7123456789"', false)
        ->assertDontSee('[nama bank, nomor rekening resmi, atas nama]');
});

test('rekening yang belum lengkap ditolak', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->call('tambah', 'rekening')
        ->set('rekening.0.bank', 'BSI')
        ->set('rekening.0.nomor', 'abc')
        ->call('simpan')
        ->assertHasErrors(['rekening.0.nomor', 'rekening.0.atas_nama']);

    expect(ProfilPesantren::query()->count())->toBe(0);
});

test('foto fasilitas tersimpan dan ikut terhapus saat fasilitasnya dihapus', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->set('fasilitas.0.nama', 'Asrama putra')
        ->set('unggahFasilitas.0', UploadedFile::fake()->image('asrama.jpg'))
        ->call('simpan')
        ->assertHasNoErrors();

    $path = ProfilPesantren::query()->sole()->isi['fasilitas'][0]['foto'];
    Storage::disk('public')->assertExists(substr($path, strlen('storage/')));
    $this->get(route('home'))->assertSee($path);

    Livewire::test('pages::pengurus.profil')
        ->assertSet('fasilitas.0.nama', 'Asrama putra')
        ->call('hapus', 'fasilitas', 0)
        ->call('simpan')
        ->assertHasNoErrors();

    Storage::disk('public')->assertMissing(substr($path, strlen('storage/')));
});

test('daftar tidak bisa ditambah melebihi batas', function () {
    $this->actingAs(User::factory()->create());

    $komponen = Livewire::test('pages::pengurus.profil');

    foreach (range(1, 10) as $ulang) {
        $komponen->call('tambah', 'rekening');
    }

    expect($komponen->get('rekening'))->toHaveCount(3);
});

test('media sosial tampil di website dan bisa disembunyikan', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('home'))->assertSee('https://www.instagram.com/tahfidztaqribulaqsho/', false);

    Livewire::test('pages::pengurus.profil')
        ->set('mediaSosial.instagram', '')
        ->set('mediaSosial.youtube', 'https://www.youtube.com/@contoh')
        ->call('simpan')
        ->assertHasNoErrors();

    $this->get(route('home'))
        ->assertDontSee('instagram.com', false)
        ->assertSee('https://www.youtube.com/@contoh', false)
        ->assertSee('https://www.facebook.com/tahfidztaqribulaqsho/', false);
});

test('tautan media sosial harus dari situs resminya', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->set('mediaSosial.instagram', 'https://situs-palsu.test/instagram')
        ->set('kontak.email', 'bukan-email')
        ->call('simpan')
        ->assertHasErrors(['mediaSosial.instagram', 'kontak.email']);
});

test('tautan saluran whatsapp dari pengalih instagram dirapikan otomatis', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::pengurus.profil')
        ->set('mediaSosial.whatsapp_saluran', 'https://l.instagram.com/?u=https%3A%2F%2Fwhatsapp.com%2Fchannel%2FABC123&e=xyz')
        ->call('simpan')
        ->assertHasNoErrors();

    $this->get(route('home'))->assertSee('https://whatsapp.com/channel/ABC123', false);
});

test('foto galeri tampil di website dan baris tanpa foto tidak disimpan', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('home'))->assertDontSee('id="galeri"', false);

    Livewire::test('pages::pengurus.profil')
        ->call('tambah', 'galeri')
        ->call('tambah', 'galeri')
        ->set('unggahGaleri.0', UploadedFile::fake()->image('wisuda.jpg'))
        ->set('galeri.0.keterangan', 'Wisuda tahfidz 30 juz')
        ->set('galeri.1.keterangan', 'Tanpa foto')
        ->call('simpan')
        ->assertHasNoErrors();

    $galeri = ProfilPesantren::query()->sole()->isi['galeri'];
    expect($galeri)->toHaveCount(1);

    $this->get(route('home'))
        ->assertSee('id="galeri"', false)
        ->assertSee('href="#galeri"', false)
        ->assertSee($galeri[0]['foto'])
        ->assertSee('Wisuda tahfidz 30 juz')
        ->assertDontSee('Tanpa foto');
});

test('logo dipakai sebagai ikon dan gambar pratinjau saat dibagikan', function () {
    config(['pesantren.logo' => 'storage/profil/logo.jpg', 'pesantren.hero.foto' => null]);

    $this->get(route('home'))
        ->assertSee('<link rel="icon" href="'.asset('storage/profil/logo.jpg').'">', false)
        ->assertSee('<meta property="og:image" content="'.asset('storage/profil/logo.jpg').'">', false);

    $program = ProgramDonasi::factory()->create(['gambar' => 'donasi/karpet.jpg']);

    $this->get(route('donasi.show', $program))
        ->assertSee('<meta property="og:image" content="'.asset('storage/donasi/karpet.jpg').'">', false);
});
