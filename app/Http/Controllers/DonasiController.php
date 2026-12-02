<?php

namespace App\Http\Controllers;

use App\Enums\JenisMutasi;
use App\Models\ProgramDonasi;
use Illuminate\Contracts\View\View;

class DonasiController extends Controller
{
    /**
     * Tampilkan rincian satu program donasi beserta laporan penggunaannya.
     */
    public function show(ProgramDonasi $program): View
    {
        abort_unless($program->aktif, 404);

        $program->loadSum(['mutasi as total_masuk' => fn ($q) => $q->where('jenis', JenisMutasi::Masuk)], 'jumlah')
            ->loadSum(['mutasi as total_keluar' => fn ($q) => $q->where('jenis', JenisMutasi::Keluar)], 'jumlah');

        return view('donasi.show', [
            'program' => $program,
            'pengeluaran' => $program->mutasi()
                ->where('jenis', JenisMutasi::Keluar)
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get(),
            'kabar' => $program->kabar()->orderByDesc('tanggal')->orderByDesc('id')->get(),
        ]);
    }
}
