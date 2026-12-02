<x-layouts::situs :title="$program->judul" :deskripsi="$program->ringkasan" :beranda="false" :gambar="$program->gambar ? 'storage/'.$program->gambar : null">
    <div class="mx-auto grid max-w-6xl items-start gap-10 px-6 pt-10 pb-16 md:pt-12 md:pb-20 lg:grid-cols-[1.5fr_1fr]">
        <div class="flex flex-col gap-10">
            <div data-muncul>
                <p class="text-sm font-bold tracking-wider text-emas-tua uppercase">Program donasi</p>
                <h1 class="mt-2 text-3xl leading-tight font-extrabold text-balance text-gray-900 md:text-4xl">{{ $program->judul }}</h1>
                <p class="mt-3 text-lg text-gray-700">{{ $program->ringkasan }}</p>
            </div>

            <x-situs.foto :src="$program->gambar ? 'storage/'.$program->gambar : null" :alt="$program->judul" petunjuk="foto kondisi saat ini" class="aspect-video w-full rounded-2xl" data-muncul />

            @if (filled($program->cerita))
                <section data-muncul>
                    <h2 class="text-2xl font-extrabold text-gray-900">Tentang program ini</h2>
                    <div class="mt-3 space-y-3 text-gray-700">
                        @foreach (preg_split('/\R{2,}/', trim($program->cerita)) as $paragraf)
                            <p>{!! nl2br(e($paragraf)) !!}</p>
                        @endforeach
                    </div>
                </section>
            @endif

            <section data-muncul>
                <h2 class="text-2xl font-extrabold text-gray-900">Laporan penggunaan dana</h2>
                @if ($pengeluaran->isEmpty())
                    <p class="mt-3 rounded-xl border border-dashed border-gray-300 p-5 text-gray-600">Belum ada dana yang digunakan. Laporan akan muncul di sini setelah pengurus mencatat pembelian atau pengeluaran.</p>
                @else
                    <div class="mt-4 overflow-x-auto rounded-xl border border-gray-200">
                        <table class="w-full min-w-120 border-collapse text-[15px]">
                            <thead class="bg-hijau-lembut text-left">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Tanggal</th>
                                    <th scope="col" class="px-4 py-3">Keterangan</th>
                                    <th scope="col" class="px-4 py-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengeluaran as $mutasi)
                                    <tr class="border-t border-gray-200">
                                        <td class="px-4 py-3 whitespace-nowrap">{{ $mutasi->tanggal->translatedFormat('j M Y') }}</td>
                                        <td class="px-4 py-3">{{ $mutasi->keterangan }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ \App\Models\ProgramDonasi::rupiah($mutasi->jumlah) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-gray-300 font-bold">
                                    <td class="px-4 py-3" colspan="2">Total digunakan</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">{{ \App\Models\ProgramDonasi::rupiah($program->terpakai()) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
                <p class="mt-3 text-sm text-gray-600">Dicatat oleh pengurus pesantren, supaya donatur bisa melihat ke mana dananya dipakai.</p>
            </section>

            @if ($kabar->isNotEmpty())
                <section data-muncul>
                    <h2 class="text-2xl font-extrabold text-gray-900">Kabar terbaru</h2>
                    <ol class="mt-4 flex flex-col gap-4">
                        @foreach ($kabar as $item)
                            <li class="overflow-hidden rounded-xl border border-gray-200">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}" loading="lazy" class="aspect-video w-full object-cover">
                                @endif
                                <div class="p-5">
                                    <p class="text-sm text-gray-600"><time datetime="{{ $item->tanggal->toDateString() }}">{{ $item->tanggal->translatedFormat('j F Y') }}</time></p>
                                    <h3 class="mt-1 font-bold text-gray-900">{{ $item->judul }}</h3>
                                    @if (filled($item->isi))
                                        <p class="mt-1 text-gray-700">{{ $item->isi }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif
        </div>

        <aside class="rounded-2xl border border-krem-garis bg-krem p-6 md:p-7 lg:sticky lg:top-24" data-muncul>
            <p class="text-[15px] text-gray-600">Terkumpul</p>
            <p class="text-3xl font-extrabold text-gray-900">{{ \App\Models\ProgramDonasi::rupiah($program->terkumpul()) }}</p>
            @if ($program->target)
                <p class="mb-3.5 text-[15px] text-gray-600">dari target {{ \App\Models\ProgramDonasi::rupiah($program->target) }} ({{ $program->persen() }}%)</p>
                <x-situs.batang-donasi :persen="$program->persen()" tebal="h-3.5" />
            @endif

            <h2 class="mt-7 mb-3 text-lg font-extrabold text-gray-900">Cara berdonasi</h2>

            @forelse (config('pesantren.rekening') as $rekening)
                <div class="mb-3 rounded-xl border border-krem-garis bg-white p-4">
                    <p class="text-sm text-gray-600">Transfer {{ $rekening['bank'] }}</p>
                    <p class="flex items-center justify-between gap-2 font-bold tracking-wide">
                        <span>{{ $rekening['nomor'] }}</span>
                        <button type="button" class="rounded-lg px-2 py-1 text-sm font-semibold text-hijau hover:bg-hijau-lembut" data-salin="{{ preg_replace('/\D/', '', $rekening['nomor']) }}">Salin</button>
                    </p>
                    <p class="text-sm text-gray-700">a.n. {{ $rekening['atas_nama'] }}</p>
                </div>
            @empty
                <div class="mb-3 rounded-xl border border-krem-garis bg-white p-4">
                    <p class="text-sm text-gray-600">Transfer bank</p>
                    <p class="font-bold"><x-situs.isian petunjuk="nama bank, nomor rekening resmi, atas nama" /></p>
                </div>
            @endforelse

            <div class="mb-5 rounded-xl border border-krem-garis bg-white p-4">
                <p class="text-sm text-gray-600">QRIS</p>
                @if (filled(config('pesantren.qris')))
                    <img src="{{ asset(config('pesantren.qris')) }}" alt="QRIS resmi {{ config('pesantren.nama') }}" class="mx-auto mt-2 w-full max-w-64">
                @else
                    <p class="font-bold"><x-situs.isian petunjuk="gambar QRIS resmi pesantren, bila ada" /></p>
                @endif
            </div>

            <x-situs.tombol-wa varian="emas" class="w-full" pesan="Assalamu'alaikum, saya sudah berdonasi untuk program “{{ $program->judul }}”. Berikut bukti transfernya:">Konfirmasi donasi via WhatsApp</x-situs.tombol-wa>

            <button type="button" class="mt-3 inline-flex min-h-12 w-full items-center justify-center rounded-xl border-2 border-hijau bg-white font-bold text-hijau transition hover:bg-hijau-lembut" data-bagikan data-judul="{{ $program->judul }}" data-teks="Yuk ikut berdonasi untuk program “{{ $program->judul }}” di {{ config('pesantren.nama_pendek') }}." data-tautan="{{ route('donasi.show', $program) }}">Bagikan tautan program</button>
            <p class="mt-2 hidden text-center text-sm font-semibold text-hijau" role="status" data-pesan-bagikan></p>
        </aside>
    </div>
</x-layouts::situs>
