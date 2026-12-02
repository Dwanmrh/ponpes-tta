@props(['src' => null, 'alt' => '', 'petunjuk' => 'foto'])

@if (filled($src))
    <img src="{{ str_starts_with($src, 'http') ? $src : asset($src) }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('object-cover') }}>
@else
    <div role="img" aria-label="Foto belum tersedia" {{ $attributes->class('flex items-center justify-center border-2 border-dashed border-hijau-garis bg-hijau-pudar p-6 text-center text-sm font-semibold text-gray-600') }}>
        [{{ $petunjuk }}]
    </div>
@endif
