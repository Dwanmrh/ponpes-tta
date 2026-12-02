<?php

use App\Concerns\PesanValidasiIndonesia;
use App\Models\ProfilPesantren;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Profil pesantren')] class extends Component {
    use PesanValidasiIndonesia {
        messages as pesanValidasiDasar;
    }
    use WithFileUploads;

    /** Batas jumlah baris untuk setiap daftar. */
    public const BATAS = ['program' => 6, 'fasilitas' => 8, 'jadwal' => 12, 'galeri' => 12, 'rekening' => 3];

    public string $sambutan = '';

    public ?string $fotoHero = null;

    public ?string $logo = null;

    public ?string $qris = null;

    /** @var list<array{nilai: ?string, label: string, petunjuk?: string}> */
    public array $angka = [];

    /** @var list<array{judul: ?string, isi: ?string, petunjuk?: string}> */
    public array $program = [];

    /** @var list<array{nama: ?string, foto: ?string, petunjuk?: string}> */
    public array $fasilitas = [];

    /** @var list<array{jam: ?string, kegiatan: ?string, petunjuk?: string}> */
    public array $jadwal = [];

    /** @var array{nama: ?string, jabatan: ?string, profil: ?string, foto: ?string} */
    public array $pengasuh = [];

    /** @var array{alamat: ?string, kode_pos: ?string, jam_layanan: ?string, whatsapp: ?string, email: ?string, peta_embed: ?string, peta_tautan: ?string} */
    public array $kontak = [];

    /** @var array{instagram: ?string, facebook: ?string, youtube: ?string, whatsapp_saluran: ?string} */
    public array $mediaSosial = [];

    /** @var list<array{bank: ?string, nomor: ?string, atas_nama: ?string}> */
    public array $rekening = [];

    /** Foto baru yang diunggah, dikelompokkan per tempat. */
    public $unggahHero = null;

    public $unggahLogo = null;

    public $unggahPengasuh = null;

    public $unggahQris = null;

    /** @var array<int, mixed> */
    public array $unggahFasilitas = [];

    /** @var list<array{foto: ?string, keterangan: ?string}> */
    public array $galeri = [];

    /** @var array<int, mixed> */
    public array $unggahGaleri = [];

    public function mount(): void
    {
        $profil = config('pesantren');

        $this->sambutan = (string) ($profil['hero']['sambutan'] ?? '');
        $this->fotoHero = $profil['hero']['foto'] ?? null;
        $this->logo = $profil['logo'] ?? null;
        $this->qris = $profil['qris'] ?? null;
        $this->angka = array_values($profil['angka'] ?? []);
        $this->program = array_values($profil['program'] ?? []);
        $this->fasilitas = array_values($profil['fasilitas'] ?? []);
        $this->jadwal = array_values($profil['jadwal'] ?? []);
        $this->galeri = array_values($profil['galeri'] ?? []);
        $this->pengasuh = array_merge(['nama' => null, 'jabatan' => null, 'profil' => null, 'foto' => null], $profil['pengasuh'] ?? []);
        $this->kontak = array_merge(['alamat' => null, 'kode_pos' => null, 'jam_layanan' => null, 'whatsapp' => null, 'email' => null, 'peta_embed' => null, 'peta_tautan' => null], $profil['kontak'] ?? []);
        $this->mediaSosial = array_merge(['instagram' => null, 'facebook' => null, 'youtube' => null, 'whatsapp_saluran' => null], $profil['media_sosial'] ?? []);
        $this->rekening = array_values($profil['rekening'] ?? []);
    }

    public function tambah(string $daftar): void
    {
        $kosong = [
            'program' => ['judul' => null, 'isi' => null],
            'fasilitas' => ['nama' => null, 'foto' => null],
            'jadwal' => ['jam' => null, 'kegiatan' => null],
            'galeri' => ['foto' => null, 'keterangan' => null],
            'rekening' => ['bank' => null, 'nomor' => null, 'atas_nama' => null],
        ];

        abort_unless(isset($kosong[$daftar]), 404);

        if (count($this->{$daftar}) < self::BATAS[$daftar]) {
            $this->{$daftar}[] = $kosong[$daftar];
        }
    }

    public function hapus(string $daftar, int $indeks): void
    {
        abort_unless(isset(self::BATAS[$daftar]), 404);

        unset($this->{$daftar}[$indeks]);
        $this->{$daftar} = array_values($this->{$daftar});

        if ($daftar === 'fasilitas') {
            unset($this->unggahFasilitas[$indeks]);
            $this->unggahFasilitas = array_values($this->unggahFasilitas);
        }

        if ($daftar === 'galeri') {
            unset($this->unggahGaleri[$indeks]);
            $this->unggahGaleri = array_values($this->unggahGaleri);
        }
    }

    public function hapusFoto(string $tempat, ?int $indeks = null): void
    {
        match ($tempat) {
            'hero' => [$this->fotoHero, $this->unggahHero] = [null, null],
            'logo' => [$this->logo, $this->unggahLogo] = [null, null],
            'qris' => [$this->qris, $this->unggahQris] = [null, null],
            'pengasuh' => [$this->pengasuh['foto'], $this->unggahPengasuh] = [null, null],
            'fasilitas' => [$this->fasilitas[$indeks]['foto'], $this->unggahFasilitas[$indeks]] = [null, null],
            default => abort(404),
        };
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $foto = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'];

        return [
            'sambutan' => ['nullable', 'string', 'max:300'],
            'angka.*.nilai' => ['nullable', 'string', 'max:20'],
            'angka.*.label' => ['required', 'string', 'max:40'],
            'program.*.judul' => ['nullable', 'string', 'max:80'],
            'program.*.isi' => ['nullable', 'string', 'max:400'],
            'fasilitas.*.nama' => ['nullable', 'string', 'max:60'],
            'jadwal.*.jam' => ['nullable', 'string', 'max:20'],
            'jadwal.*.kegiatan' => ['nullable', 'string', 'max:80'],
            'pengasuh.nama' => ['nullable', 'string', 'max:100'],
            'pengasuh.jabatan' => ['required', 'string', 'max:60'],
            'pengasuh.profil' => ['nullable', 'string', 'max:600'],
            'kontak.alamat' => ['nullable', 'string', 'max:250'],
            'kontak.kode_pos' => ['nullable', 'digits:5'],
            'kontak.jam_layanan' => ['nullable', 'string', 'max:120'],
            'kontak.email' => ['nullable', 'email', 'max:120'],
            'mediaSosial.instagram' => ['nullable', 'url:https', 'starts_with:https://www.instagram.com/,https://instagram.com/'],
            'mediaSosial.facebook' => ['nullable', 'url:https', 'starts_with:https://www.facebook.com/,https://facebook.com/,https://web.facebook.com/'],
            'mediaSosial.youtube' => ['nullable', 'url:https', 'starts_with:https://www.youtube.com/,https://youtube.com/'],
            'mediaSosial.whatsapp_saluran' => ['nullable', 'url:https', 'starts_with:https://whatsapp.com/channel/,https://www.whatsapp.com/channel/'],
            'kontak.whatsapp' => ['nullable', 'regex:/^62\d{8,13}$/'],
            'kontak.peta_embed' => ['nullable', 'url:https', 'starts_with:https://www.google.com/maps/embed'],
            'kontak.peta_tautan' => ['nullable', 'url:https', 'starts_with:https://maps.app.goo.gl/,https://www.google.com/maps,https://goo.gl/maps'],
            'rekening.*.bank' => ['required', 'string', 'max:40'],
            'rekening.*.nomor' => ['required', 'regex:/^[0-9][0-9 \-]{4,28}[0-9]$/'],
            'rekening.*.atas_nama' => ['required', 'string', 'max:80'],
            'unggahHero' => $foto,
            'unggahLogo' => $foto,
            'unggahPengasuh' => $foto,
            'unggahQris' => $foto,
            'unggahFasilitas.*' => $foto,
            'galeri.*.keterangan' => ['nullable', 'string', 'max:120'],
            'unggahGaleri.*' => $foto,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'sambutan' => 'kalimat sambutan',
            'angka.*.nilai' => 'angka',
            'angka.*.label' => 'keterangan angka',
            'program.*.judul' => 'judul program',
            'program.*.isi' => 'penjelasan program',
            'fasilitas.*.nama' => 'nama fasilitas',
            'jadwal.*.jam' => 'jam',
            'jadwal.*.kegiatan' => 'kegiatan',
            'pengasuh.nama' => 'nama pengasuh',
            'pengasuh.jabatan' => 'jabatan',
            'pengasuh.profil' => 'profil singkat',
            'kontak.alamat' => 'alamat',
            'kontak.kode_pos' => 'kode pos',
            'kontak.jam_layanan' => 'jam layanan',
            'kontak.email' => 'email',
            'mediaSosial.instagram' => 'tautan Instagram',
            'mediaSosial.facebook' => 'tautan Facebook',
            'mediaSosial.youtube' => 'tautan YouTube',
            'mediaSosial.whatsapp_saluran' => 'tautan saluran WhatsApp',
            'kontak.whatsapp' => 'nomor WhatsApp',
            'kontak.peta_embed' => 'tautan sematan peta',
            'kontak.peta_tautan' => 'tautan Google Maps',
            'rekening.*.bank' => 'nama bank',
            'rekening.*.nomor' => 'nomor rekening',
            'rekening.*.atas_nama' => 'atas nama',
            'unggahHero' => 'foto utama',
            'unggahLogo' => 'logo',
            'unggahPengasuh' => 'foto pengasuh',
            'unggahQris' => 'gambar QRIS',
            'unggahFasilitas.*' => 'foto fasilitas',
            'galeri.*.keterangan' => 'keterangan foto',
            'unggahGaleri.*' => 'foto galeri',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...$this->pesanValidasiDasar(),
            'kontak.whatsapp.regex' => 'Nomor WhatsApp harus diawali 62 atau 08, contoh 6281234567890.',
            'kontak.peta_embed.starts_with' => 'Tempel tautan dari menu "Sematkan peta" di Google Maps.',
            'kontak.peta_tautan.starts_with' => 'Tempel tautan dari tombol "Bagikan" di Google Maps.',
            'rekening.*.nomor.regex' => 'Nomor rekening hanya boleh berisi angka, spasi, atau tanda hubung.',
            'mediaSosial.*.starts_with' => 'Tempel alamat lengkap profil dari situs resminya, diawali https://www.',
        ];
    }

    /**
     * Rapikan isian sebelum divalidasi: nomor WA dan kode sematan peta.
     */
    protected function rapikan(): void
    {
        foreach ($this->mediaSosial as $nama => $tautan) {
            $tautan = trim((string) $tautan);

            if (str_starts_with($tautan, 'https://l.instagram.com/')) {
                parse_str((string) parse_url($tautan, PHP_URL_QUERY), $kueri);
                $tautan = (string) ($kueri['u'] ?? $tautan);
            }

            $this->mediaSosial[$nama] = $tautan;
        }

        $nomor = preg_replace('/\D/', '', (string) $this->kontak['whatsapp']);
        $this->kontak['whatsapp'] = $nomor === '' ? null : (str_starts_with($nomor, '0') ? '62'.substr($nomor, 1) : $nomor);

        $peta = trim((string) $this->kontak['peta_embed']);
        if (preg_match('/src="([^"]+)"/', $peta, $cocok)) {
            $peta = html_entity_decode($cocok[1]);
        }
        $this->kontak['peta_embed'] = $peta === '' ? null : $peta;
    }

    protected function simpanFoto($berkas, ?string $lama): ?string
    {
        return $berkas ? 'storage/'.$berkas->store('profil', 'public') : $lama;
    }

    public function simpan(): void
    {
        $this->rapikan();
        $this->validate();

        $kosongJadiNull = fn (array $baris) => array_map(fn ($nilai) => is_string($nilai) && trim($nilai) === '' ? null : $nilai, $baris);

        $fasilitas = [];
        foreach ($this->fasilitas as $i => $baris) {
            $baris['foto'] = $this->simpanFoto($this->unggahFasilitas[$i] ?? null, $baris['foto'] ?? null);
            $fasilitas[] = $kosongJadiNull($baris);
        }

        $galeri = [];
        foreach ($this->galeri as $i => $baris) {
            $baris['foto'] = $this->simpanFoto($this->unggahGaleri[$i] ?? null, $baris['foto'] ?? null);

            if ($baris['foto']) {
                $galeri[] = $kosongJadiNull($baris);
            }
        }

        $pengasuh = $kosongJadiNull($this->pengasuh);
        $pengasuh['foto'] = $this->simpanFoto($this->unggahPengasuh, $this->pengasuh['foto']);

        ProfilPesantren::simpan([
            'hero' => ['sambutan' => filled($this->sambutan) ? $this->sambutan : null, 'foto' => $this->simpanFoto($this->unggahHero, $this->fotoHero)],
            'logo' => $this->simpanFoto($this->unggahLogo, $this->logo),
            'qris' => $this->simpanFoto($this->unggahQris, $this->qris),
            'angka' => array_map($kosongJadiNull, $this->angka),
            'program' => array_map($kosongJadiNull, $this->program),
            'fasilitas' => $fasilitas,
            'jadwal' => array_map($kosongJadiNull, $this->jadwal),
            'galeri' => $galeri,
            'pengasuh' => $pengasuh,
            'kontak' => $kosongJadiNull($this->kontak),
            'media_sosial' => array_map(fn ($tautan) => trim((string) $tautan), $this->mediaSosial),
            'rekening' => array_map($kosongJadiNull, $this->rekening),
        ]);

        Flux::toast(variant: 'success', text: 'Profil pesantren tersimpan.');

        $this->redirectRoute('pengurus.profil', navigate: true);
    }
}; ?>

@php
    $pratinjau = function ($unggahan, ?string $path): ?string {
        if ($unggahan) {
            return $unggahan->temporaryUrl();
        }

        return $path ? asset($path) : null;
    };
@endphp

<form wire:submit="simpan" class="flex w-full max-w-3xl flex-col gap-10">
    <div>
        <flux:heading size="xl" level="1">Profil pesantren</flux:heading>
        <flux:text class="mt-1">Isian yang dikosongkan tampil sebagai kotak kuning "[menunggu data]" di website. Isi hanya dengan data yang sudah pasti.</flux:text>
    </div>

    {{-- Umum --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Halaman depan</flux:heading>
        <flux:textarea wire:model="sambutan" label="Kalimat sambutan dari pengasuh" rows="2" description="Tampil di bawah judul utama." />

        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ([['hero', 'Foto utama', 'unggahHero', $fotoHero, 'Foto gedung atau suasana pesantren.'], ['logo', 'Logo pesantren', 'unggahLogo', $logo, 'Sebaiknya persegi dengan latar transparan.']] as [$tempat, $label, $model, $path, $keterangan])
                <flux:field wire:key="foto-{{ $tempat }}">
                    <flux:label>{{ $label }}</flux:label>
                    <flux:description>{{ $keterangan }}</flux:description>
                    @if ($url = $pratinjau($this->{$model}, $path))
                        <div class="flex items-end gap-3">
                            <img src="{{ $url }}" alt="" class="h-28 rounded-lg object-cover {{ $tempat === 'logo' ? 'w-28 object-contain' : 'w-44' }}">
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusFoto('{{ $tempat }}')">Hapus</flux:button>
                        </div>
                    @endif
                    <flux:input type="file" wire:model="{{ $model }}" accept="image/jpeg,image/png,image/webp" />
                    <flux:error name="{{ $model }}" />
                </flux:field>
            @endforeach
        </div>
    </section>

    {{-- Angka --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Angka singkat</flux:heading>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($angka as $i => $baris)
                <div wire:key="angka-{{ $i }}" class="grid grid-cols-[7rem_1fr] gap-3">
                    <flux:input wire:model="angka.{{ $i }}.nilai" label="Angka" :placeholder="$baris['petunjuk'] ?? ''" />
                    <flux:input wire:model="angka.{{ $i }}.label" label="Keterangan" />
                </div>
            @endforeach
        </div>
    </section>

    {{-- Program --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Program pendidikan</flux:heading>
        @foreach ($program as $i => $baris)
            <div wire:key="program-{{ $i }}" class="flex flex-col gap-3 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                <div class="flex items-end gap-2">
                    <div class="min-w-0 flex-1"><flux:input wire:model="program.{{ $i }}.judul" label="Judul program" :placeholder="$baris['petunjuk'] ?? ''" /></div>
                    <flux:button variant="ghost" icon="trash" wire:click="hapus('program', {{ $i }})" aria-label="Hapus program" />
                </div>
                <flux:textarea wire:model="program.{{ $i }}.isi" label="Penjelasan" rows="2" />
            </div>
        @endforeach
        @if (count($program) < self::BATAS['program'])
            <div><flux:button size="sm" icon="plus" wire:click="tambah('program')">Tambah program</flux:button></div>
        @endif
    </section>

    {{-- Fasilitas --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Fasilitas</flux:heading>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($fasilitas as $i => $baris)
                <div wire:key="fasilitas-{{ $i }}" class="flex flex-col gap-3 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                    <div class="flex items-end gap-2">
                        <div class="min-w-0 flex-1"><flux:input wire:model="fasilitas.{{ $i }}.nama" label="Nama fasilitas" :placeholder="$baris['petunjuk'] ?? ''" /></div>
                        <flux:button variant="ghost" icon="trash" wire:click="hapus('fasilitas', {{ $i }})" aria-label="Hapus fasilitas" />
                    </div>
                    @if ($url = $pratinjau($unggahFasilitas[$i] ?? null, $baris['foto'] ?? null))
                        <div class="flex items-end gap-3">
                            <img src="{{ $url }}" alt="" class="aspect-4/3 w-36 rounded-lg object-cover">
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusFoto('fasilitas', {{ $i }})">Hapus foto</flux:button>
                        </div>
                    @endif
                    <flux:input type="file" wire:model="unggahFasilitas.{{ $i }}" accept="image/jpeg,image/png,image/webp" />
                    <flux:error name="unggahFasilitas.{{ $i }}" />
                </div>
            @endforeach
        </div>
        @if (count($fasilitas) < self::BATAS['fasilitas'])
            <div><flux:button size="sm" icon="plus" wire:click="tambah('fasilitas')">Tambah fasilitas</flux:button></div>
        @endif
    </section>

    {{-- Jadwal --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Kegiatan harian santri</flux:heading>
        @foreach ($jadwal as $i => $baris)
            <div wire:key="jadwal-{{ $i }}" class="flex items-end gap-2">
                <div class="w-28 shrink-0"><flux:input wire:model="jadwal.{{ $i }}.jam" label="Jam" placeholder="04.30" /></div>
                <div class="min-w-0 flex-1"><flux:input wire:model="jadwal.{{ $i }}.kegiatan" label="Kegiatan" :placeholder="$baris['petunjuk'] ?? ''" /></div>
                <flux:button variant="ghost" icon="trash" wire:click="hapus('jadwal', {{ $i }})" aria-label="Hapus kegiatan" />
            </div>
        @endforeach
        @if (count($jadwal) < self::BATAS['jadwal'])
            <div><flux:button size="sm" icon="plus" wire:click="tambah('jadwal')">Tambah kegiatan</flux:button></div>
        @endif
    </section>

    {{-- Galeri --}}
    <section class="flex flex-col gap-5">
        <div>
            <flux:heading size="lg">Galeri kegiatan</flux:heading>
            <flux:text class="mt-1">Foto kegiatan santri, maksimal 12. Baris tanpa foto tidak disimpan. Hindari foto yang menampilkan data pribadi santri.</flux:text>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($galeri as $i => $baris)
                <div wire:key="galeri-{{ $i }}" class="flex flex-col gap-3 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                    @if ($url = $pratinjau($unggahGaleri[$i] ?? null, $baris['foto'] ?? null))
                        <img src="{{ $url }}" alt="" class="aspect-4/3 w-full rounded-lg object-cover">
                    @endif
                    <flux:input type="file" wire:model="unggahGaleri.{{ $i }}" accept="image/jpeg,image/png,image/webp" />
                    <flux:error name="unggahGaleri.{{ $i }}" />
                    <div class="flex items-end gap-2">
                        <div class="min-w-0 flex-1"><flux:input wire:model="galeri.{{ $i }}.keterangan" label="Keterangan (opsional)" placeholder="Contoh: Wisuda tahfidz 30 juz angkatan 3" /></div>
                        <flux:button variant="ghost" icon="trash" wire:click="hapus('galeri', {{ $i }})" aria-label="Hapus foto galeri" />
                    </div>
                </div>
            @endforeach
        </div>
        @if (count($galeri) < self::BATAS['galeri'])
            <div><flux:button size="sm" icon="plus" wire:click="tambah('galeri')">Tambah foto</flux:button></div>
        @endif
    </section>

    {{-- Pengasuh --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Pengasuh</flux:heading>
        <div class="grid gap-4 sm:grid-cols-2">
            <flux:input wire:model="pengasuh.nama" label="Nama pengasuh" />
            <flux:input wire:model="pengasuh.jabatan" label="Jabatan" />
        </div>
        <flux:textarea wire:model="pengasuh.profil" label="Profil singkat" rows="3" description="Isi hanya bila beliau berkenan ditampilkan." />
        <flux:field>
            <flux:label>Foto pengasuh</flux:label>
            @if ($url = $pratinjau($unggahPengasuh, $pengasuh['foto']))
                <div class="flex items-end gap-3">
                    <img src="{{ $url }}" alt="" class="size-24 rounded-full object-cover">
                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusFoto('pengasuh')">Hapus</flux:button>
                </div>
            @endif
            <flux:input type="file" wire:model="unggahPengasuh" accept="image/jpeg,image/png,image/webp" />
            <flux:error name="unggahPengasuh" />
        </flux:field>
    </section>

    {{-- Kontak --}}
    <section class="flex flex-col gap-5">
        <flux:heading size="lg">Lokasi dan kontak</flux:heading>
        <flux:textarea wire:model="kontak.alamat" label="Alamat lengkap" rows="2" description="Tanpa &quot;Kota Sukabumi&quot;, karena sudah ditambahkan otomatis." />
        <div class="grid gap-4 sm:grid-cols-2">
            <flux:input wire:model="kontak.kode_pos" label="Kode pos" placeholder="43142" />
            <flux:input wire:model="kontak.jam_layanan" label="Jam layanan / kunjungan" placeholder="Senin–Sabtu, 08.00–16.00" />
            <flux:input wire:model="kontak.whatsapp" label="Nomor WhatsApp pengurus" placeholder="081234567890" description="Boleh diawali 08, nanti diubah otomatis ke 62." />
            <flux:input wire:model="kontak.email" type="email" label="Email (opsional)" />
        </div>
        <flux:textarea wire:model="kontak.peta_embed" label="Sematan peta (opsional)" rows="2" description="Kalau kosong, peta dibuat otomatis dari alamat. Untuk titik yang lebih tepat: di Google Maps pilih Bagikan → Sematkan peta → Salin HTML, lalu tempel di sini." />
        <flux:input wire:model="kontak.peta_tautan" label="Tautan Google Maps (opsional)" placeholder="https://maps.app.goo.gl/..." description="Di Google Maps: Bagikan → Salin link." />
    </section>

    {{-- Media sosial --}}
    <section class="flex flex-col gap-5">
        <div>
            <flux:heading size="lg">Media sosial</flux:heading>
            <flux:text class="mt-1">Tampil sebagai tombol di bagian kontak dan di bawah setiap halaman. Kosongkan yang tidak dipakai.</flux:text>
        </div>
        <flux:input wire:model="mediaSosial.instagram" label="Instagram" placeholder="https://www.instagram.com/..." />
        <flux:input wire:model="mediaSosial.facebook" label="Facebook" placeholder="https://www.facebook.com/..." />
        <flux:input wire:model="mediaSosial.youtube" label="YouTube" placeholder="https://www.youtube.com/@..." />
        <flux:input wire:model="mediaSosial.whatsapp_saluran" label="Saluran WhatsApp" placeholder="https://whatsapp.com/channel/..." description="Tautan yang disalin dari Instagram (l.instagram.com/...) juga boleh, nanti dirapikan otomatis." />
    </section>

    {{-- Donasi --}}
    <section class="flex flex-col gap-5">
        <div>
            <flux:heading size="lg">Rekening dan QRIS donasi</flux:heading>
            <flux:text class="mt-1">Pastikan nomor rekening benar dan atas nama pesantren atau yayasan. Tampil di setiap halaman program donasi.</flux:text>
        </div>
        @foreach ($rekening as $i => $baris)
            <div wire:key="rekening-{{ $i }}" class="grid items-end gap-3 sm:grid-cols-[8rem_1fr_1fr_auto]">
                <flux:input wire:model="rekening.{{ $i }}.bank" label="Bank" placeholder="BSI" />
                <flux:input wire:model="rekening.{{ $i }}.nomor" label="Nomor rekening" />
                <flux:input wire:model="rekening.{{ $i }}.atas_nama" label="Atas nama" />
                <flux:button variant="ghost" icon="trash" wire:click="hapus('rekening', {{ $i }})" aria-label="Hapus rekening" />
            </div>
        @endforeach
        @if (count($rekening) < self::BATAS['rekening'])
            <div><flux:button size="sm" icon="plus" wire:click="tambah('rekening')">Tambah rekening</flux:button></div>
        @endif

        <flux:field>
            <flux:label>Gambar QRIS (opsional)</flux:label>
            @if ($url = $pratinjau($unggahQris, $qris))
                <div class="flex items-end gap-3">
                    <img src="{{ $url }}" alt="" class="w-36 rounded-lg">
                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusFoto('qris')">Hapus</flux:button>
                </div>
            @endif
            <flux:input type="file" wire:model="unggahQris" accept="image/jpeg,image/png,image/webp" />
            <flux:error name="unggahQris" />
        </flux:field>
    </section>

    <div class="sticky bottom-0 -mx-2 flex items-center gap-3 border-t border-zinc-200 bg-white/95 px-2 py-4 backdrop-blur dark:border-zinc-700 dark:bg-zinc-800/95">
        <flux:button variant="primary" type="submit">Simpan profil</flux:button>
        <flux:button :href="route('home')" target="_blank" icon="arrow-top-right-on-square" variant="ghost">Lihat website</flux:button>
        <flux:text wire:dirty class="text-sm">Ada perubahan yang belum disimpan.</flux:text>
    </div>
</form>
