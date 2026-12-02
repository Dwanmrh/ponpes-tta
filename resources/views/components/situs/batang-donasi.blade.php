@props(['persen' => null, 'tebal' => 'h-3'])

@if ($persen !== null)
    <div role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persen }}" aria-label="Dana terkumpul {{ $persen }} persen dari target" {{ $attributes->class(['overflow-hidden rounded-full bg-krem-batang', $tebal]) }}>
        <div class="h-full rounded-full bg-emas transition-[width] duration-1000 ease-out" style="width: {{ $persen }}%" data-batang></div>
    </div>
@endif
