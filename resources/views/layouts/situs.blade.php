@props(['title' => null, 'deskripsi' => null, 'beranda' => true, 'gambar' => null])

@php
    $logo = config('pesantren.logo');
    $gambarBagikan = $gambar ?? config('pesantren.hero.foto') ?? $logo;
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-20">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ filled($title) ? $title.' - '.config('pesantren.nama_pendek') : config('pesantren.nama') }}</title>
        <meta name="description" content="{{ $deskripsi ?? config('pesantren.hero.deskripsi') }}">
        <meta name="theme-color" content="#14532D">
        @if (config('pesantren.draf'))
            <meta name="robots" content="noindex">
        @endif
        <meta property="og:title" content="{{ $title ?? config('pesantren.nama') }}">
        <meta property="og:description" content="{{ $deskripsi ?? config('pesantren.hero.deskripsi') }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ config('pesantren.nama') }}">
        <meta property="og:locale" content="id_ID">
        @if (filled($gambarBagikan))
            <meta property="og:image" content="{{ asset($gambarBagikan) }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif

        @if (filled($logo))
            <link rel="icon" href="{{ asset($logo) }}">
            <link rel="apple-touch-icon" href="{{ asset($logo) }}">
        @else
            <link rel="icon" href="/favicon.ico" sizes="any">
            <link rel="icon" href="/favicon.svg" type="image/svg+xml">
            <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @endif

        <script>document.documentElement.classList.add('js')</script>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans leading-relaxed text-gray-800 antialiased">
        <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-bold focus:text-hijau focus:shadow">Lompat ke isi</a>

        @if (config('pesantren.draf'))
            <div class="bg-amber-100 px-4 py-2.5 text-center text-sm font-semibold text-amber-900">
                Rancangan usulan, bukan website resmi. Isi dalam [kurung] menunggu data dari pengurus pesantren.
            </div>
        @endif

        <x-situs.kepala :beranda="$beranda" />

        <main id="isi">
            {{ $slot }}
        </main>

        <x-situs.kaki />

        <button type="button" class="fixed right-5 bottom-5 z-40 inline-flex size-12 translate-y-4 items-center justify-center rounded-full bg-hijau text-white opacity-0 shadow-lg transition duration-300 pointer-events-none hover:bg-hijau-tua data-tampak:pointer-events-auto data-tampak:translate-y-0 data-tampak:opacity-100" aria-label="Kembali ke atas" data-tombol-atas>
            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="m6 14 6-6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </body>
</html>
