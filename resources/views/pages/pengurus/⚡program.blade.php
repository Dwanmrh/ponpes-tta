<?php

use App\Models\ProgramDonasi;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Program donasi')] class extends Component {
    /**
     * @return Collection<int, ProgramDonasi>
     */
    #[Computed]
    public function daftarProgram(): Collection
    {
        return ProgramDonasi::query()
            ->denganTotal()
            ->orderByDesc('aktif')
            ->orderBy('urutan')
            ->latest('id')
            ->get();
    }
}; ?>

<div class="flex w-full flex-col gap-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">Program donasi</flux:heading>
            <flux:text class="mt-1">Buat program, catat dana masuk dan penggunaannya, lalu bagikan tautannya.</flux:text>
        </div>
        <flux:button variant="primary" icon="plus" :href="route('pengurus.program.buat')" wire:navigate>Program baru</flux:button>
    </div>

    @if ($this->daftarProgram->isEmpty())
        <flux:callout icon="information-circle">
            <flux:callout.heading>Belum ada program donasi</flux:callout.heading>
            <flux:callout.text>Klik "Program baru" untuk membuat program pertama, misalnya pengadaan karpet atau pembangunan.</flux:callout.text>
        </flux:callout>
    @else
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Program</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column align="end">Terkumpul</flux:table.column>
                <flux:table.column align="end">Digunakan</flux:table.column>
                <flux:table.column align="end">Saldo</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($this->daftarProgram as $program)
                    <flux:table.row :key="$program->id">
                        <flux:table.cell class="max-w-72 whitespace-normal">
                            <a href="{{ route('pengurus.program.kelola', $program) }}" wire:navigate class="font-medium text-zinc-900 hover:underline dark:text-white">{{ $program->judul }}</a>
                            @if ($program->target)
                                <flux:text size="sm">Target {{ ProgramDonasi::rupiah($program->target) }} ({{ $program->persen() }}%)</flux:text>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($program->aktif)
                                <flux:badge color="green" size="sm">Tampil</flux:badge>
                            @else
                                <flux:badge size="sm">Disembunyikan</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell align="end">{{ ProgramDonasi::rupiah($program->terkumpul()) }}</flux:table.cell>
                        <flux:table.cell align="end">{{ ProgramDonasi::rupiah($program->terpakai()) }}</flux:table.cell>
                        <flux:table.cell align="end" variant="strong">{{ ProgramDonasi::rupiah($program->terkumpul() - $program->terpakai()) }}</flux:table.cell>
                        <flux:table.cell align="end">
                            <flux:button size="sm" :href="route('pengurus.program.kelola', $program)" wire:navigate>Kelola</flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</div>
