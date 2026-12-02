<x-layouts::situs>
    {{-- Hero --}}
    <section class="bg-hijau text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 md:py-20 lg:grid-cols-[1.15fr_1fr]">
            <div data-muncul>
                <p class="text-sm font-bold tracking-widest text-amber-200 uppercase">{{ config('pesantren.hero.label') }}</p>
                <h1 class="mt-3 text-4xl leading-tight font-extrabold text-balance md:text-5xl">{{ config('pesantren.hero.judul') }}</h1>
                <p class="mt-4 max-w-xl text-lg text-hijau-pudar">
                    {{ config('pesantren.hero.deskripsi') }}
                    <x-situs.isian :nilai="config('pesantren.hero.sambutan')" petunjuk="kalimat sambutan singkat dari pengasuh" />
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-situs.tombol-wa varian="putih" pesan="Assalamu'alaikum, saya ingin bertanya tentang {{ config('pesantren.nama') }}.">Hubungi via WhatsApp</x-situs.tombol-wa>
                    <a href="#donasi" class="inline-flex min-h-12 items-center rounded-xl border-2 border-white px-6 font-bold transition hover:bg-white/10">Lihat program donasi</a>
                </div>
            </div>
            <div data-muncul>
                <x-situs.foto :src="config('pesantren.hero.foto')" alt="Suasana {{ config('pesantren.nama') }}" petunjuk="foto gedung atau suasana pesantren" class="aspect-4/3 w-full rounded-2xl border-hijau-pudar/50 bg-hijau-tua text-hijau-pudar" />
            </div>
        </div>
    </section>

    {{-- Angka --}}
    <section id="profil" class="bg-hijau-lembut">
        <h2 class="sr-only">Profil singkat</h2>
        <div class="mx-auto grid max-w-6xl grid-cols-2 gap-4 px-6 py-10 lg:grid-cols-4">
            @foreach (config('pesantren.angka') as $angka)
                <div class="rounded-xl border border-hijau-garis bg-white p-5" data-muncul>
                    <p class="text-3xl font-extrabold text-hijau"><x-situs.isian :nilai="$angka['nilai']" :petunjuk="$angka['petunjuk'] ?? 'angka'" /></p>
                    <p class="mt-1 text-[15px] text-gray-700">{{ $angka['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Program pendidikan --}}
    <section id="program" class="mx-auto max-w-6xl px-6 py-16 md:py-20">
        <div data-muncul>
            <h2 class="text-3xl font-extrabold text-gray-900">Program pendidikan</h2>
            <p class="mt-2 max-w-2xl text-lg text-gray-600">Program yang dijalankan di pesantren untuk membimbing santri menghafal dan memahami Al-Qur'an.</p>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach (config('pesantren.program') as $program)
                <article class="rounded-2xl border border-gray-200 p-6 transition hover:-translate-y-1 hover:shadow-md" data-muncul>
                    <h3 class="text-xl font-bold text-hijau"><x-situs.isian :nilai="$program['judul']" :petunjuk="$program['petunjuk'] ?? 'judul program'" /></h3>
                    <p class="mt-2 text-gray-700"><x-situs.isian :nilai="$program['isi']" :petunjuk="'penjelasan: '.($program['petunjuk'] ?? 'program')" /></p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="bg-hijau-lembut">
        <div class="mx-auto max-w-6xl px-6 py-16 md:py-20">
            <h2 class="text-3xl font-extrabold text-gray-900" data-muncul>Fasilitas</h2>
            <div class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach (config('pesantren.fasilitas') as $fasilitas)
                    <figure class="overflow-hidden rounded-2xl border border-hijau-garis bg-white" data-muncul>
                        <x-situs.foto :src="$fasilitas['foto']" :alt="$fasilitas['nama'] ?? 'Fasilitas pesantren'" :petunjuk="'foto '.($fasilitas['petunjuk'] ?? 'fasilitas')" class="aspect-4/3 w-full border-0" />
                        <figcaption class="px-4 py-3 text-sm font-bold text-gray-900 sm:px-5 sm:py-4 sm:text-base"><x-situs.isian :nilai="$fasilitas['nama']" :petunjuk="$fasilitas['petunjuk'] ?? 'nama fasilitas'" /></figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Kegiatan dan pengasuh --}}
    <section id="kegiatan" class="mx-auto grid max-w-6xl gap-12 px-6 py-16 md:py-20 lg:grid-cols-[1.15fr_1fr]">
        <div data-muncul>
            <h2 class="text-3xl font-extrabold text-gray-900">Kegiatan harian santri</h2>
            <ol class="mt-6 flex flex-col gap-3">
                @foreach (config('pesantren.jadwal') as $jadwal)
                    <li class="flex gap-4 rounded-xl border border-gray-200 px-4 py-3.5">
                        <span class="min-w-24 font-bold text-hijau"><x-situs.isian :nilai="$jadwal['jam']" petunjuk="jam" /></span>
                        <span><x-situs.isian :nilai="$jadwal['kegiatan']" :petunjuk="$jadwal['petunjuk'] ?? 'kegiatan'" /></span>
                    </li>
                @endforeach
            </ol>
        </div>

        <div data-muncul>
            <h2 class="text-3xl font-extrabold text-gray-900">Pengasuh</h2>
            <div class="mt-6 flex flex-wrap items-center gap-5 rounded-2xl border border-gray-200 p-6">
                <x-situs.foto :src="config('pesantren.pengasuh.foto')" :alt="config('pesantren.pengasuh.nama') ?? 'Pengasuh pesantren'" petunjuk="foto" class="size-28 shrink-0 rounded-full p-2 text-xs" />
                <div class="min-w-48 flex-1">
                    <p class="text-xl font-extrabold text-gray-900"><x-situs.isian :nilai="config('pesantren.pengasuh.nama')" petunjuk="nama pengasuh" /></p>
                    <p class="font-semibold text-hijau">{{ config('pesantren.pengasuh.jabatan') }}</p>
                    <p class="mt-2 text-gray-700"><x-situs.isian :nilai="config('pesantren.pengasuh.profil')" petunjuk="profil singkat, bila beliau berkenan" /></p>
                </div>
            </div>
        </div>
    </section>

    {{-- Galeri --}}
    @php
        $galeri = array_values(array_filter(config('pesantren.galeri', []), fn ($foto) => filled($foto['foto'] ?? null)));
    @endphp
    @if ($galeri)
        <section id="galeri" class="bg-hijau-lembut">
            <div class="mx-auto max-w-6xl px-6 py-16 md:py-20">
                <div data-muncul>
                    <h2 class="text-3xl font-extrabold text-gray-900">Galeri kegiatan</h2>
                    <p class="mt-2 max-w-2xl text-lg text-gray-600">Sekilas suasana belajar dan kegiatan santri. Ketuk foto untuk memperbesar.</p>
                </div>
                <ul class="mt-8 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4" data-galeri>
                    @foreach ($galeri as $i => $foto)
                        <li data-muncul>
                            <button type="button" class="group block w-full overflow-hidden rounded-xl bg-hijau-pudar text-left focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-hijau" data-buka-foto="{{ $i }}" data-src="{{ asset($foto['foto']) }}" data-keterangan="{{ $foto['keterangan'] ?? '' }}">
                                <img src="{{ asset($foto['foto']) }}" alt="{{ $foto['keterangan'] ?? 'Kegiatan santri '.config('pesantren.nama_pendek') }}" loading="lazy" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105">
                            </button>
                            @if (filled($foto['keterangan'] ?? null))
                                <p class="mt-2 text-sm text-gray-700">{{ $foto['keterangan'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <dialog class="fixed inset-0 m-0 h-dvh max-h-none w-dvw max-w-none bg-zinc-950 p-0 text-white backdrop:bg-zinc-950" aria-label="Foto galeri" data-kotak-foto>
            <div class="grid h-full grid-rows-[auto_1fr_auto]">
                {{-- Baris atas: penghitung dan tombol tutup selalu di pojok yang sama --}}
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <p class="text-sm font-semibold text-white/80 tabular-nums" data-penghitung-foto></p>
                    <button type="button" class="inline-flex size-11 items-center justify-center rounded-full bg-white/10 transition select-none hover:bg-white/20" aria-label="Tutup" data-foto-tutup>
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"/></svg>
                    </button>
                </div>

                {{-- Area foto berukuran tetap; tombol geser menempel di sisi kiri dan kanan layar --}}
                <div class="relative min-h-0 px-4 sm:px-20" data-latar-foto>
                    <img src="" alt="" class="absolute inset-0 m-auto max-h-full max-w-[calc(100%-2rem)] rounded-lg object-contain select-none sm:max-w-[calc(100%-10rem)]" draggable="false" data-foto-besar>
                    <button type="button" class="absolute top-1/2 left-3 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 transition select-none hover:bg-white/20 sm:inline-flex" aria-label="Foto sebelumnya" data-foto-geser="-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="m15 6-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" class="absolute top-1/2 right-3 hidden size-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 transition select-none hover:bg-white/20 sm:inline-flex" aria-label="Foto berikutnya" data-foto-geser="1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                {{-- Baris bawah: keterangan; di ponsel tombol geser ada di kiri dan kanannya --}}
                <div class="flex items-center gap-3 px-4 py-4 sm:px-6">
                    <button type="button" class="inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-white/10 select-none sm:hidden" aria-label="Foto sebelumnya" data-foto-geser="-1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="m15 6-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <p class="min-h-6 flex-1 text-center text-sm sm:text-base" data-keterangan-besar></p>
                    <button type="button" class="inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-white/10 select-none sm:hidden" aria-label="Foto berikutnya" data-foto-geser="1">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6 fill-none stroke-current stroke-2"><path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>
        </dialog>
    @endif

    {{-- Donasi --}}
    <section id="donasi" class="bg-krem">
        <div class="mx-auto max-w-6xl px-6 py-16 md:py-20">
            <div data-muncul>
                <h2 class="text-3xl font-extrabold text-gray-900">Program donasi</h2>
                <p class="mt-2 max-w-2xl text-lg text-gray-600">Setiap program punya halaman sendiri berisi target, dana terkumpul, dan laporan penggunaan dana. Tautannya bisa langsung dibagikan di status WhatsApp.</p>
            </div>

            @if ($programDonasi->isEmpty())
                <p class="mt-8 rounded-2xl border border-dashed border-krem-garis bg-white p-6 text-gray-600" data-muncul>Belum ada program donasi yang dibuka saat ini.</p>
            @else
                <div class="mt-8 grid gap-5 md:grid-cols-2">
                    @foreach ($programDonasi as $program)
                        <article class="flex flex-col rounded-2xl border border-krem-garis bg-white p-6 transition hover:-translate-y-1 hover:shadow-md" data-muncul>
                            <h3 class="text-xl font-bold text-gray-900">{{ $program->judul }}</h3>
                            <p class="mt-1 text-gray-600">{{ $program->ringkasan }}</p>

                            <div class="mt-auto pt-5">
                                <x-situs.batang-donasi :persen="$program->persen()" />
                                <p class="mt-2.5 flex flex-wrap justify-between gap-2 text-[15px]">
                                    <span class="font-bold">{{ \App\Models\ProgramDonasi::rupiah($program->terkumpul()) }} terkumpul</span>
                                    @if ($program->target)
                                        <span class="text-gray-600">dari {{ \App\Models\ProgramDonasi::rupiah($program->target) }}</span>
                                    @endif
                                </p>
                                <a href="{{ route('donasi.show', $program) }}" class="mt-5 inline-flex min-h-11 items-center rounded-xl bg-emas px-5 font-bold text-white transition hover:bg-emas-tua">Lihat rincian</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Kontak --}}
    <section id="kontak" class="mx-auto grid max-w-6xl gap-12 px-6 py-16 md:py-20 lg:grid-cols-[1fr_1.2fr]">
        <div data-muncul>
            <h2 class="text-3xl font-extrabold text-gray-900">Lokasi dan kontak</h2>
            <dl class="mt-6 flex flex-col gap-4">
                <div>
                    <dt class="font-bold text-hijau">Alamat</dt>
                    <dd><x-situs.isian :nilai="config('pesantren.kontak.alamat')" petunjuk="alamat lengkap" />{{ ', ' }}{{ config('pesantren.kota') }} {{ config('pesantren.kontak.kode_pos') }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-hijau">Jam layanan / kunjungan</dt>
                    <dd><x-situs.isian :nilai="config('pesantren.kontak.jam_layanan')" petunjuk="hari dan jam" /></dd>
                </div>
                @if (filled(config('pesantren.kontak.email')))
                    <div>
                        <dt class="font-bold text-hijau">Email</dt>
                        <dd><a href="mailto:{{ config('pesantren.kontak.email') }}" class="underline-offset-4 hover:underline">{{ config('pesantren.kontak.email') }}</a></dd>
                    </div>
                @endif
            </dl>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-situs.tombol-wa pesan="Assalamu'alaikum, saya ingin bertanya tentang {{ config('pesantren.nama') }}.">Chat WhatsApp pengurus</x-situs.tombol-wa>
                @if (filled(config('pesantren.kontak.peta_tautan')))
                    <a href="{{ config('pesantren.kontak.peta_tautan') }}" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center rounded-xl border-2 border-hijau px-6 font-bold text-hijau transition hover:bg-hijau-lembut">Buka di Google Maps</a>
                @endif
            </div>
            @if (array_filter(config('pesantren.media_sosial', [])))
                <p class="mt-8 font-bold text-hijau">Ikuti kegiatan santri</p>
                <x-situs.media-sosial class="mt-3" />
            @endif
        </div>

        <div data-muncul>
            @php
                $peta = config('pesantren.kontak.peta_embed');

                if (blank($peta) && filled(config('pesantren.kontak.alamat'))) {
                    $peta = 'https://maps.google.com/maps?output=embed&z=16&q='.rawurlencode(config('pesantren.nama').', '.config('pesantren.kontak.alamat').', '.config('pesantren.kota'));
                }
            @endphp
            @if (filled($peta))
                <iframe src="{{ $peta }}" title="Peta lokasi {{ config('pesantren.nama') }}" class="aspect-4/3 w-full rounded-2xl border border-gray-200" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            @else
                <x-situs.foto petunjuk="peta lokasi Google Maps" class="aspect-4/3 w-full rounded-2xl" />
            @endif
        </div>
    </section>
</x-layouts::situs>
