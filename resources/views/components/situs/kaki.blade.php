<footer class="bg-hijau-tua text-hijau-pudar">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-8 text-sm">
        <div class="flex flex-col gap-1">
            <p>&copy; {{ now()->year }} {{ config('pesantren.nama') }}, {{ config('pesantren.kota') }}</p>
            <p>Dibuat oleh <a href="https://dwanmrh.id" class="font-semibold text-white underline-offset-4 hover:underline">Ridwan Hidayatullah</a></p>
        </div>
        <x-situs.media-sosial varian="gelap" />
    </div>
</footer>
