<?php

use App\Concerns\PesanValidasiIndonesia;
use App\Enums\JenisMutasi;
use App\Models\KabarDonasi;
use App\Models\MutasiDonasi;
use App\Models\ProgramDonasi;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Title('Kelola program donasi')] class extends Component {
    use PesanValidasiIndonesia, WithFileUploads;

    #[Locked]
    public int $programId;

    #[Locked]
    public ?int $mutasiId = null;

    public string $tanggal = '';

    public string $jenis = 'masuk';

    public string $keterangan = '';

    public ?string $jumlah = null;

    #[Locked]
    public ?int $kabarId = null;

    public string $kabarTanggal = '';

    public string $kabarJudul = '';

    public string $kabarIsi = '';

    /** @var TemporaryUploadedFile|null */
    public $kabarGambar = null;

    public function mount(ProgramDonasi $program): void
    {
        $this->programId = $program->id;
        $this->tanggal = today()->toDateString();
        $this->kabarTanggal = today()->toDateString();
    }

    #[Computed]
    public function program(): ProgramDonasi
    {
        return ProgramDonasi::query()->denganTotal()->findOrFail($this->programId);
    }

    /**
     * @return Collection<int, MutasiDonasi>
     */
    #[Computed]
    public function daftarMutasi(): Collection
    {
        return $this->program->mutasi()->orderByDesc('tanggal')->orderByDesc('id')->get();
    }

    /**
     * @return Collection<int, KabarDonasi>
     */
    #[Computed]
    public function daftarKabar(): Collection
    {
        return $this->program->kabar()->orderByDesc('tanggal')->orderByDesc('id')->get();
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'tanggal' => 'tanggal',
            'jenis' => 'jenis catatan',
            'keterangan' => 'keterangan',
            'jumlah' => 'jumlah',
            'kabarTanggal' => 'tanggal',
            'kabarJudul' => 'judul kabar',
            'kabarIsi' => 'isi kabar',
            'kabarGambar' => 'foto',
        ];
    }

    public function simpanMutasi(): void
    {
        $data = $this->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'jenis' => ['required', Rule::enum(JenisMutasi::class)],
            'keterangan' => ['required', 'string', 'max:200'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000000000'],
        ]);

        $data['jumlah'] = (int) $data['jumlah'];

        if ($this->mutasiId) {
            $this->program->mutasi()->findOrFail($this->mutasiId)->update($data);
            Flux::toast(variant: 'success', text: 'Catatan dana diperbarui.');
        } else {
            $this->program->mutasi()->create($data);
            Flux::toast(variant: 'success', text: 'Catatan dana ditambahkan.');
        }

        $this->batalMutasi();
        unset($this->program, $this->daftarMutasi);
    }

    public function ubahMutasi(int $id): void
    {
        $mutasi = $this->program->mutasi()->findOrFail($id);

        $this->mutasiId = $mutasi->id;
        $this->tanggal = $mutasi->tanggal->toDateString();
        $this->jenis = $mutasi->jenis->value;
        $this->keterangan = $mutasi->keterangan;
        $this->jumlah = (string) $mutasi->jumlah;
        $this->resetValidation();
    }

    public function batalMutasi(): void
    {
        $this->reset('mutasiId', 'keterangan', 'jumlah');
        $this->tanggal = today()->toDateString();
        $this->resetValidation(['tanggal', 'jenis', 'keterangan', 'jumlah']);
    }

    public function hapusMutasi(int $id): void
    {
        $this->program->mutasi()->findOrFail($id)->delete();

        if ($this->mutasiId === $id) {
            $this->batalMutasi();
        }

        unset($this->program, $this->daftarMutasi);
        Flux::toast(text: 'Catatan dana dihapus.');
    }

    public function simpanKabar(): void
    {
        $data = $this->validate([
            'kabarTanggal' => ['required', 'date', 'before_or_equal:today'],
            'kabarJudul' => ['required', 'string', 'max:150'],
            'kabarIsi' => ['nullable', 'string', 'max:2000'],
            'kabarGambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $kabar = $this->kabarId ? $this->program->kabar()->findOrFail($this->kabarId) : new KabarDonasi(['program_donasi_id' => $this->programId]);

        $kabar->fill([
            'tanggal' => $data['kabarTanggal'],
            'judul' => $data['kabarJudul'],
            'isi' => filled($data['kabarIsi']) ? $data['kabarIsi'] : null,
        ]);

        if ($this->kabarGambar) {
            if ($kabar->gambar) {
                Storage::disk('public')->delete($kabar->gambar);
            }

            $kabar->gambar = $this->kabarGambar->store('donasi/kabar', 'public');
        }

        $kabar->save();

        Flux::toast(variant: 'success', text: $this->kabarId ? 'Kabar diperbarui.' : 'Kabar ditambahkan.');

        $this->batalKabar();
        unset($this->daftarKabar);
    }

    public function ubahKabar(int $id): void
    {
        $kabar = $this->program->kabar()->findOrFail($id);

        $this->kabarId = $kabar->id;
        $this->kabarTanggal = $kabar->tanggal->toDateString();
        $this->kabarJudul = $kabar->judul;
        $this->kabarIsi = (string) $kabar->isi;
        $this->kabarGambar = null;
        $this->resetValidation();
    }

    public function batalKabar(): void
    {
        $this->reset('kabarId', 'kabarJudul', 'kabarIsi', 'kabarGambar');
        $this->kabarTanggal = today()->toDateString();
        $this->resetValidation(['kabarTanggal', 'kabarJudul', 'kabarIsi', 'kabarGambar']);
    }

    public function hapusKabar(int $id): void
    {
        $kabar = $this->program->kabar()->findOrFail($id);

        if ($kabar->gambar) {
            Storage::disk('public')->delete($kabar->gambar);
        }

        $kabar->delete();

        if ($this->kabarId === $id) {
            $this->batalKabar();
        }

        unset($this->daftarKabar);
        Flux::toast(text: 'Kabar dihapus.');
    }
}; ?>

<div class="flex w-full flex-col gap-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:link :href="route('pengurus.program')" wire:navigate variant="subtle" class="text-sm">&larr; Semua program</flux:link>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <flux:heading size="xl" level="1">{{ $this->program->judul }}</flux:heading>
                @if ($this->program->aktif)
                    <flux:badge color="green" size="sm">Tampil</flux:badge>
                @else
                    <flux:badge size="sm">Disembunyikan</flux:badge>
                @endif
            </div>
            <flux:text class="mt-1">{{ $this->program->ringkasan }}</flux:text>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($this->program->aktif)
                <flux:button icon="arrow-top-right-on-square" :href="route('donasi.show', $this->program)" target="_blank">Lihat halaman</flux:button>
            @endif
            <flux:button icon="pencil-square" :href="route('pengurus.program.ubah', $this->program)" wire:navigate>Ubah program</flux:button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <flux:card class="space-y-1">
            <flux:text>Dana masuk</flux:text>
            <flux:heading size="xl">{{ ProgramDonasi::rupiah($this->program->terkumpul()) }}</flux:heading>
            @if ($this->program->target)
                <flux:text size="sm">{{ $this->program->persen() }}% dari target {{ ProgramDonasi::rupiah($this->program->target) }}</flux:text>
            @endif
        </flux:card>
        <flux:card class="space-y-1">
            <flux:text>Dana digunakan</flux:text>
            <flux:heading size="xl">{{ ProgramDonasi::rupiah($this->program->terpakai()) }}</flux:heading>
        </flux:card>
        <flux:card class="space-y-1">
            <flux:text>Saldo</flux:text>
            <flux:heading size="xl">{{ ProgramDonasi::rupiah($this->program->terkumpul() - $this->program->terpakai()) }}</flux:heading>
        </flux:card>
    </div>

    {{-- Catatan dana --}}
    <section class="grid items-start gap-6 lg:grid-cols-[22rem_1fr]">
        <flux:card>
            <form wire:submit="simpanMutasi" class="flex flex-col gap-4">
                <flux:heading size="lg">{{ $mutasiId ? 'Ubah catatan dana' : 'Catat dana' }}</flux:heading>

                <flux:radio.group wire:model.live="jenis" label="Jenis" variant="segmented">
                    <flux:radio value="masuk" label="Dana masuk" />
                    <flux:radio value="keluar" label="Penggunaan" />
                </flux:radio.group>

                <flux:input wire:model="tanggal" type="date" label="Tanggal" :max="today()->toDateString()" required />

                <flux:input wire:model="keterangan" label="Keterangan" :placeholder="$jenis === 'keluar' ? 'Contoh: pembelian karpet 10 gulung' : 'Contoh: donasi hamba Allah'" :description="$jenis === 'keluar' ? 'Tampil di laporan penggunaan dana di website.' : 'Hanya terlihat oleh pengurus. Nama donatur tidak tampil di website.'" required />

                <flux:input wire:model.live.debounce.400ms="jumlah" type="number" min="1" label="Jumlah (Rp)" placeholder="Contoh: 500000" required />
                @if (filled($jumlah) && ctype_digit((string) $jumlah))
                    <flux:text size="sm" class="-mt-2">{{ ProgramDonasi::rupiah((int) $jumlah) }}</flux:text>
                @endif

                <div class="flex gap-2">
                    <flux:button variant="primary" type="submit">{{ $mutasiId ? 'Simpan perubahan' : 'Tambah' }}</flux:button>
                    @if ($mutasiId)
                        <flux:button variant="ghost" wire:click="batalMutasi">Batal</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <div class="min-w-0">
            <flux:heading size="lg" class="mb-3">Riwayat dana</flux:heading>
            @if ($this->daftarMutasi->isEmpty())
                <flux:text>Belum ada catatan dana.</flux:text>
            @else
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Tanggal</flux:table.column>
                        <flux:table.column>Keterangan</flux:table.column>
                        <flux:table.column align="end">Jumlah</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($this->daftarMutasi as $mutasi)
                            <flux:table.row :key="'mutasi-'.$mutasi->id">
                                <flux:table.cell>{{ $mutasi->tanggal->translatedFormat('j M Y') }}</flux:table.cell>
                                <flux:table.cell class="max-w-64 whitespace-normal">
                                    {{ $mutasi->keterangan }}
                                    <flux:badge size="sm" :color="$mutasi->jenis === JenisMutasi::Masuk ? 'green' : 'amber'" class="ms-1">{{ $mutasi->jenis === JenisMutasi::Masuk ? 'Masuk' : 'Digunakan' }}</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell align="end" variant="strong">{{ $mutasi->jenis === JenisMutasi::Keluar ? '-' : '' }}{{ ProgramDonasi::rupiah($mutasi->jumlah) }}</flux:table.cell>
                                <flux:table.cell align="end">
                                    <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="ubahMutasi({{ $mutasi->id }})" aria-label="Ubah catatan" />
                                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusMutasi({{ $mutasi->id }})" wire:confirm="Hapus catatan &quot;{{ $mutasi->keterangan }}&quot;?" aria-label="Hapus catatan" />
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            @endif
        </div>
    </section>

    <flux:separator />

    {{-- Kabar --}}
    <section class="grid items-start gap-6 lg:grid-cols-[22rem_1fr]">
        <flux:card>
            <form wire:submit="simpanKabar" class="flex flex-col gap-4">
                <flux:heading size="lg">{{ $kabarId ? 'Ubah kabar' : 'Tulis kabar' }}</flux:heading>

                <flux:input wire:model="kabarTanggal" type="date" label="Tanggal" :max="today()->toDateString()" required />
                <flux:input wire:model="kabarJudul" label="Judul" placeholder="Contoh: karpet sudah terpasang" required />
                <flux:textarea wire:model="kabarIsi" label="Isi (opsional)" rows="3" />

                <flux:field>
                    <flux:label>Foto (opsional)</flux:label>
                    @if ($kabarGambar)
                        <img src="{{ $kabarGambar->temporaryUrl() }}" alt="Pratinjau foto kabar" class="aspect-video w-full rounded-lg object-cover">
                    @endif
                    <flux:input type="file" wire:model="kabarGambar" accept="image/jpeg,image/png,image/webp" />
                    <flux:error name="kabarGambar" />
                </flux:field>

                <div class="flex gap-2">
                    <flux:button variant="primary" type="submit">{{ $kabarId ? 'Simpan perubahan' : 'Tambah kabar' }}</flux:button>
                    @if ($kabarId)
                        <flux:button variant="ghost" wire:click="batalKabar">Batal</flux:button>
                    @endif
                </div>
            </form>
        </flux:card>

        <div class="min-w-0">
            <flux:heading size="lg" class="mb-3">Kabar terbaru</flux:heading>
            @if ($this->daftarKabar->isEmpty())
                <flux:text>Belum ada kabar. Kabar membantu donatur melihat perkembangan programnya.</flux:text>
            @else
                <div class="flex flex-col gap-3">
                    @foreach ($this->daftarKabar as $kabar)
                        <div wire:key="kabar-{{ $kabar->id }}" class="flex gap-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                            @if ($kabar->gambar)
                                <img src="{{ asset('storage/'.$kabar->gambar) }}" alt="" class="size-20 shrink-0 rounded-lg object-cover">
                            @endif
                            <div class="min-w-0 flex-1">
                                <flux:text size="sm">{{ $kabar->tanggal->translatedFormat('j F Y') }}</flux:text>
                                <flux:heading>{{ $kabar->judul }}</flux:heading>
                                @if ($kabar->isi)
                                    <flux:text class="mt-1 line-clamp-2">{{ $kabar->isi }}</flux:text>
                                @endif
                            </div>
                            <div class="flex shrink-0 items-start">
                                <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="ubahKabar({{ $kabar->id }})" aria-label="Ubah kabar" />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="hapusKabar({{ $kabar->id }})" wire:confirm="Hapus kabar ini?" aria-label="Hapus kabar" />
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
