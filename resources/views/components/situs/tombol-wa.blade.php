@props(['pesan' => '', 'varian' => 'hijau'])

@php
    $nomor = preg_replace('/\D/', '', (string) config('pesantren.kontak.whatsapp'));
    $gaya = [
        'hijau' => 'bg-hijau text-white hover:bg-hijau-tua',
        'putih' => 'bg-white text-hijau hover:bg-hijau-lembut',
        'emas' => 'bg-emas text-white hover:bg-emas-tua',
    ][$varian];
@endphp

@if ($nomor !== '')
    <a href="https://wa.me/{{ $nomor }}?text={{ rawurlencode($pesan) }}" target="_blank" rel="noopener" {{ $attributes->class(['inline-flex min-h-12 items-center justify-center gap-2 rounded-xl px-6 font-bold transition', $gaya]) }}>
        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 fill-current"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .1-1.2c0-.1-.2-.2-.4-.3Z"/></svg>
        {{ $slot }}
    </a>
@else
    <span {{ $attributes->class(['inline-flex min-h-12 cursor-not-allowed flex-col items-center justify-center rounded-xl border-2 border-dashed border-current px-6 py-1.5 text-center leading-tight font-bold opacity-75']) }} title="Nomor WhatsApp pengurus belum diisi">
        {{ $slot }}
        <span class="text-xs font-semibold">[nomor WhatsApp menunggu data]</span>
    </span>
@endif
