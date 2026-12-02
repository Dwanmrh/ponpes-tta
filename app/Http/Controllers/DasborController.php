<?php

namespace App\Http\Controllers;

use App\Models\ProgramDonasi;
use Illuminate\Contracts\View\View;

class DasborController extends Controller
{
    /**
     * Ringkasan dana semua program donasi untuk pengurus.
     */
    public function __invoke(): View
    {
        $daftarProgram = ProgramDonasi::query()->denganTotal()->get();

        return view('dashboard', [
            'jumlahAktif' => $daftarProgram->where('aktif', true)->count(),
            'totalMasuk' => (int) $daftarProgram->sum('total_masuk'),
            'totalKeluar' => (int) $daftarProgram->sum('total_keluar'),
        ]);
    }
}
