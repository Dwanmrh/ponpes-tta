<?php

use App\Enums\JenisMutasi;
use App\Models\KabarDonasi;
use App\Models\MutasiDonasi;
use App\Models\ProgramDonasi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

test('tamu diarahkan ke halaman masuk', function () {
    auth()->logout();
    $program = ProgramDonasi::factory()->create();

    $this->get(route('pengurus.program'))->assertRedirect(route('login'));
    $this->get(route('pengurus.program.kelola', $program))->assertRedirect(route('login'));
});

test('pengurus melihat daftar program termasuk yang disembunyikan', function () {
    ProgramDonasi::factory()->create(['judul' => 'Karpet masjid']);
    ProgramDonasi::factory()->nonaktif()->create(['judul' => 'Program lama']);

    $this->get(route('pengurus.program'))
        ->assertOk()
        ->assertSee('Karpet masjid')
        ->assertSee('Program lama')
        ->assertSee('Disembunyikan');
});

test('pengurus membuat program baru dengan slug otomatis dan foto', function () {
    Livewire::test('pages::pengurus.program-form')
        ->set('judul', 'Karpet Baru Ruang Mengaji')
        ->assertSet('slug', 'karpet-baru-ruang-mengaji')
        ->set('ringkasan', 'Mengganti karpet yang sudah usang.')
        ->set('target', '15000000')
        ->set('gambar', UploadedFile::fake()->image('karpet.jpg'))
        ->call('simpan')
        ->assertHasNoErrors()
        ->assertRedirect(route('pengurus.program.kelola', 'karpet-baru-ruang-mengaji'));

    $program = ProgramDonasi::query()->sole();

    expect($program->target)->toBe(15_000_000)
        ->and($program->aktif)->toBeTrue();
    Storage::disk('public')->assertExists($program->gambar);
});

test('form program menolak data yang tidak valid', function () {
    ProgramDonasi::factory()->create(['slug' => 'sudah-ada']);

    Livewire::test('pages::pengurus.program-form')
        ->set('judul', 'Program')
        ->set('slug', 'sudah-ada')
        ->set('ringkasan', '')
        ->set('target', '15.000.000')
        ->call('simpan')
        ->assertHasErrors(['slug' => 'unique', 'ringkasan' => 'required', 'target' => 'integer']);

    expect(ProgramDonasi::query()->count())->toBe(1);
});

test('mengganti foto program menghapus foto lama', function () {
    $lama = UploadedFile::fake()->image('lama.jpg')->store('donasi', 'public');
    $program = ProgramDonasi::factory()->create(['gambar' => $lama]);

    Livewire::test('pages::pengurus.program-form', ['program' => $program])
        ->assertSet('judul', $program->judul)
        ->set('gambar', UploadedFile::fake()->image('baru.jpg'))
        ->call('simpan')
        ->assertHasNoErrors();

    Storage::disk('public')->assertMissing($lama);
    Storage::disk('public')->assertExists($program->fresh()->gambar);
});

test('menghapus program ikut menghapus catatan, kabar, dan fotonya', function () {
    $foto = UploadedFile::fake()->image('kabar.jpg')->store('donasi/kabar', 'public');
    $program = ProgramDonasi::factory()->create();
    MutasiDonasi::factory()->for($program, 'program')->create();
    KabarDonasi::factory()->for($program, 'program')->create(['gambar' => $foto]);

    Livewire::test('pages::pengurus.program-form', ['program' => $program])
        ->call('hapus')
        ->assertRedirect(route('pengurus.program'));

    expect(ProgramDonasi::query()->count())->toBe(0)
        ->and(MutasiDonasi::query()->count())->toBe(0)
        ->and(KabarDonasi::query()->count())->toBe(0);
    Storage::disk('public')->assertMissing($foto);
});

test('pengurus mencatat, mengubah, dan menghapus catatan dana', function () {
    $program = ProgramDonasi::factory()->create();

    $komponen = Livewire::test('pages::pengurus.program-kelola', ['program' => $program])
        ->set('jenis', 'keluar')
        ->set('tanggal', today()->toDateString())
        ->set('keterangan', 'Pembelian karpet')
        ->set('jumlah', '2500000')
        ->call('simpanMutasi')
        ->assertHasNoErrors()
        ->assertSet('keterangan', '');

    $mutasi = $program->mutasi()->sole();
    expect($mutasi->jenis)->toBe(JenisMutasi::Keluar)
        ->and($mutasi->jumlah)->toBe(2_500_000);

    $komponen->call('ubahMutasi', $mutasi->id)
        ->assertSet('keterangan', 'Pembelian karpet')
        ->set('jumlah', '3000000')
        ->call('simpanMutasi')
        ->assertHasNoErrors();

    expect($mutasi->fresh()->jumlah)->toBe(3_000_000)
        ->and($program->mutasi()->count())->toBe(1);

    $komponen->call('hapusMutasi', $mutasi->id);

    expect($program->mutasi()->count())->toBe(0);
});

test('catatan dana menolak jumlah bertitik dan tanggal di masa depan', function () {
    $program = ProgramDonasi::factory()->create();

    Livewire::test('pages::pengurus.program-kelola', ['program' => $program])
        ->set('tanggal', today()->addDay()->toDateString())
        ->set('keterangan', 'Donasi')
        ->set('jumlah', '1.000.000')
        ->call('simpanMutasi')
        ->assertHasErrors(['tanggal' => 'before_or_equal', 'jumlah' => 'integer']);

    expect($program->mutasi()->count())->toBe(0);
});

test('catatan milik program lain tidak bisa diubah atau dihapus', function () {
    $program = ProgramDonasi::factory()->create();
    $milikLain = MutasiDonasi::factory()->create();

    Livewire::test('pages::pengurus.program-kelola', ['program' => $program])
        ->call('hapusMutasi', $milikLain->id)
        ->assertNotFound();

    expect($milikLain->fresh())->not->toBeNull();
});

test('pengurus menulis kabar dengan foto dan kabar tampil di halaman publik', function () {
    $program = ProgramDonasi::factory()->create();

    Livewire::test('pages::pengurus.program-kelola', ['program' => $program])
        ->set('kabarJudul', 'Karpet sudah terpasang')
        ->set('kabarIsi', 'Alhamdulillah.')
        ->set('kabarGambar', UploadedFile::fake()->image('terpasang.jpg'))
        ->call('simpanKabar')
        ->assertHasNoErrors()
        ->assertSet('kabarJudul', '');

    $kabar = $program->kabar()->sole();
    Storage::disk('public')->assertExists($kabar->gambar);

    $this->get(route('donasi.show', $program))->assertSee('Karpet sudah terpasang');
});
