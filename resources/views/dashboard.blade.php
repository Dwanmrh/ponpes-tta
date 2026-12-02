<x-layouts::app title="Dasbor">
    <div class="flex w-full flex-col gap-6">
        <div>
            <flux:heading size="xl" level="1">Assalamu'alaikum, {{ auth()->user()->name }}</flux:heading>
            <flux:text class="mt-1">Ringkasan semua program donasi {{ config('pesantren.nama_pendek') }}.</flux:text>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <flux:card class="space-y-1">
                <flux:text>Program tampil</flux:text>
                <flux:heading size="xl">{{ $jumlahAktif }}</flux:heading>
            </flux:card>
            <flux:card class="space-y-1">
                <flux:text>Total dana masuk</flux:text>
                <flux:heading size="xl">{{ \App\Models\ProgramDonasi::rupiah($totalMasuk) }}</flux:heading>
            </flux:card>
            <flux:card class="space-y-1">
                <flux:text>Total digunakan</flux:text>
                <flux:heading size="xl">{{ \App\Models\ProgramDonasi::rupiah($totalKeluar) }}</flux:heading>
            </flux:card>
            <flux:card class="space-y-1">
                <flux:text>Saldo</flux:text>
                <flux:heading size="xl">{{ \App\Models\ProgramDonasi::rupiah($totalMasuk - $totalKeluar) }}</flux:heading>
            </flux:card>
        </div>

        <div class="flex flex-wrap gap-2">
            <flux:button variant="primary" icon="heart" :href="route('pengurus.program')" wire:navigate>Kelola program donasi</flux:button>
            <flux:button icon="plus" :href="route('pengurus.program.buat')" wire:navigate>Program baru</flux:button>
        </div>
    </div>
</x-layouts::app>
