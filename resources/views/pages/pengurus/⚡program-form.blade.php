<?php

use App\Concerns\PesanValidasiIndonesia;
use App\Models\ProgramDonasi;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new #[Title('Program donasi')] class extends Component {
    use PesanValidasiIndonesia, WithFileUploads;

    #[Locked]
    public ?int $programId = null;

    #[Locked]
    public ?string $slugAsli = null;

    public string $judul = '';

    public string $slug = '';

    public string $ringkasan = '';

    public string $cerita = '';

    public ?string $target = null;

    public int $urutan = 0;

    public bool $aktif = true;

    public ?string $gambarLama = null;

    /** @var TemporaryUploadedFile|null */
    public $gambar = null;

    public bool $hapusGambar = false;

    public function mount(?ProgramDonasi $program = null): void
    {
        if ($program?->exists) {
            $this->programId = $program->id;
            $this->judul = $program->judul;
            $this->slug = $program->slug;
            $this->slugAsli = $program->slug;
            $this->ringkasan = $program->ringkasan;
            $this->cerita = (string) $program->cerita;
            $this->target = $program->target ? (string) $program->target : null;
            $this->urutan = $program->urutan;
            $this->aktif = $program->aktif;
            $this->gambarLama = $program->gambar;
        }
    }

    /**
     * Isi slug otomatis dari judul selama program masih baru.
     */
    public function updatedJudul(string $nilai): void
    {
        if ($this->programId === null) {
            $this->slug = Str::slug($nilai);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('program_donasi', 'slug')->ignore($this->programId)],
            'ringkasan' => ['required', 'string', 'max:300'],
            'cerita' => ['nullable', 'string', 'max:5000'],
            'target' => ['nullable', 'integer', 'min:1', 'max:100000000000'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'aktif' => ['boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'judul' => 'judul program',
            'slug' => 'alamat tautan',
            'ringkasan' => 'ringkasan',
            'cerita' => 'cerita program',
            'target' => 'target dana',
            'urutan' => 'urutan',
            'gambar' => 'foto',
        ];
    }

    public function simpan(): void
    {
        $data = $this->validate();
        $program = $this->programId ? ProgramDonasi::query()->findOrFail($this->programId) : new ProgramDonasi;

        $data['target'] = filled($data['target']) ? (int) $data['target'] : null;
        $data['cerita'] = filled($data['cerita']) ? $data['cerita'] : null;
        unset($data['gambar']);

        if ($this->gambar || $this->hapusGambar) {
            if ($program->gambar) {
                Storage::disk('public')->delete($program->gambar);
            }

            $data['gambar'] = $this->gambar?->store('donasi', 'public');
        }

        $program->fill($data)->save();

        Flux::toast(variant: 'success', text: 'Program donasi tersimpan.');

        $this->redirectRoute('pengurus.program.kelola', $program, navigate: true);
    }

    public function hapus(): void
    {
        $program = ProgramDonasi::query()->with('kabar')->findOrFail($this->programId);

        $berkas = $program->kabar->pluck('gambar')->push($program->gambar)->filter()->all();
        Storage::disk('public')->delete($berkas);

        $program->delete();

        Flux::toast(variant: 'success', text: 'Program donasi dihapus.');

        $this->redirectRoute('pengurus.program', navigate: true);
    }

}; ?>

<div class="flex w-full max-w-2xl flex-col gap-6">
    <div>
        <flux:link :href="$programId ? route('pengurus.program.kelola', $slugAsli) : route('pengurus.program')" wire:navigate variant="subtle" class="text-sm">&larr; Kembali</flux:link>
        <flux:heading size="xl" level="1" class="mt-2">{{ $programId ? 'Ubah program donasi' : 'Program donasi baru' }}</flux:heading>
    </div>

    <form wire:submit="simpan" class="flex flex-col gap-6">
        <flux:input wire:model.live.debounce.400ms="judul" label="Judul program" placeholder="Contoh: Karpet baru untuk ruang mengaji" required />

        <flux:input wire:model="slug" label="Alamat tautan" :description="'Akan menjadi '.url('donasi').'/'.($slug ?: '...')" required />

        <flux:textarea wire:model="ringkasan" label="Ringkasan" description="Satu atau dua kalimat yang tampil di kartu program." rows="2" required />

        <flux:textarea wire:model="cerita" label="Cerita program (opsional)" description="Kenapa program ini dibutuhkan dan untuk apa dananya. Pisahkan paragraf dengan baris kosong." rows="6" />

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model.live.debounce.400ms="target" type="number" min="1" label="Target dana (opsional)" description="Tulis angka saja, contoh 15000000." />
            <flux:input wire:model="urutan" type="number" min="0" label="Urutan tampil" description="Angka kecil tampil lebih dulu." />
        </div>
        @if (filled($target) && ctype_digit((string) $target))
            <flux:text class="-mt-4">Target: <strong>{{ ProgramDonasi::rupiah((int) $target) }}</strong></flux:text>
        @endif

        <flux:field>
            <flux:label>Foto program (opsional)</flux:label>
            <flux:description>JPG, PNG, atau WEBP, maksimal 3 MB.</flux:description>

            @if ($gambar)
                <img src="{{ $gambar->temporaryUrl() }}" alt="Pratinjau foto" class="aspect-video w-full max-w-sm rounded-lg object-cover">
            @elseif ($gambarLama && ! $hapusGambar)
                <img src="{{ asset('storage/'.$gambarLama) }}" alt="Foto program saat ini" class="aspect-video w-full max-w-sm rounded-lg object-cover">
            @endif

            <flux:input type="file" wire:model="gambar" accept="image/jpeg,image/png,image/webp" />
            <flux:error name="gambar" />

            @if ($gambarLama && ! $gambar)
                <flux:checkbox wire:model.live="hapusGambar" label="Hapus foto saat ini" />
            @endif
        </flux:field>

        <flux:switch wire:model="aktif" label="Tampilkan di website" description="Matikan untuk menyembunyikan program tanpa menghapus datanya." />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <flux:button variant="primary" type="submit">Simpan</flux:button>

            @if ($programId)
                <flux:modal.trigger name="hapus-program">
                    <flux:button variant="danger" icon="trash">Hapus program</flux:button>
                </flux:modal.trigger>
            @endif
        </div>
    </form>

    @if ($programId)
        <flux:modal name="hapus-program" class="max-w-md">
            <div class="flex flex-col gap-4">
                <flux:heading size="lg">Hapus program ini?</flux:heading>
                <flux:text>Semua catatan dana dan kabar di program "{{ $judul }}" ikut terhapus dan tidak bisa dikembalikan. Kalau hanya ingin menutup program, matikan "Tampilkan di website".</flux:text>
                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button variant="danger" wire:click="hapus">Ya, hapus</flux:button>
                </div>
            </div>
        </flux:modal>
    @endif
</div>
