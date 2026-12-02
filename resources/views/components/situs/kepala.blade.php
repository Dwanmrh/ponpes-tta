@props(['beranda' => true])

<header class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur" data-kepala>
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if (filled(config('pesantren.logo')))
                <img src="{{ asset(config('pesantren.logo')) }}" alt="Logo {{ config('pesantren.nama_pendek') }}" class="size-11 rounded-xl object-contain">
            @else
                <span class="flex size-11 items-center justify-center rounded-xl bg-hijau text-sm font-extrabold text-white" aria-hidden="true">TA</span>
            @endif
            <span class="leading-tight">
                <span class="block font-extrabold text-gray-900">{{ config('pesantren.nama_pendek') }}</span>
                <span class="block text-sm text-gray-600">{{ config('pesantren.kota') }}</span>
            </span>
        </a>

        @if ($beranda)
            <button type="button" class="inline-flex size-11 items-center justify-center rounded-xl border border-gray-200 text-gray-800 lg:hidden" aria-controls="menu-utama" aria-expanded="false" data-tombol-menu>
                <span class="sr-only">Buka menu</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
            </button>

            <nav id="menu-utama" aria-label="Menu utama" class="absolute inset-x-0 top-full hidden border-b border-gray-200 bg-white px-4 pb-4 shadow-sm data-buka:block lg:static lg:block lg:border-0 lg:p-0 lg:shadow-none">
                <ul class="flex flex-col gap-1 text-[15px] font-semibold lg:flex-row">
                    @php
                        $adaGaleri = collect(config('pesantren.galeri', []))->contains(fn ($foto) => filled($foto['foto'] ?? null));
                    @endphp
                    @foreach (array_filter(['profil' => 'Profil', 'program' => 'Program', 'fasilitas' => 'Fasilitas', 'kegiatan' => 'Kegiatan', 'galeri' => $adaGaleri ? 'Galeri' : null, 'donasi' => 'Donasi', 'kontak' => 'Kontak']) as $id => $label)
                        <li>
                            <a href="#{{ $id }}" class="block rounded-lg px-3 py-3 text-hijau transition hover:bg-hijau-lembut aria-current:bg-hijau-lembut lg:py-2" data-menu="{{ $id }}">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @else
            <a href="{{ route('home') }}#donasi" class="inline-flex min-h-11 items-center gap-1 rounded-lg px-3 font-semibold text-hijau hover:bg-hijau-lembut">
                <span aria-hidden="true">&larr;</span> Kembali ke beranda
            </a>
        @endif
    </div>
</header>
