@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand :name="config('pesantren.nama_pendek')" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <span class="text-xs font-extrabold text-white dark:text-black">TA</span>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="config('pesantren.nama_pendek')" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <span class="text-xs font-extrabold text-white dark:text-black">TA</span>
        </x-slot>
    </flux:brand>
@endif
