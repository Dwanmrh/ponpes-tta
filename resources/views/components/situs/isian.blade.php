@props(['nilai' => null, 'petunjuk' => 'menunggu data'])

@if (filled($nilai))
    {{ $nilai }}
@else
    <span {{ $attributes->class('rounded-md border border-dashed border-amber-400 bg-amber-50 px-1.5 py-0.5 text-[0.85em] font-semibold text-amber-800') }}>[{{ $petunjuk }}]</span>
@endif
