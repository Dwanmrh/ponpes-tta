<?php

namespace App\Http\Controllers;

use App\Models\ProgramDonasi;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    /**
     * Tampilkan halaman utama profil pesantren.
     */
    public function __invoke(): View
    {
        return view('welcome', [
            'programDonasi' => ProgramDonasi::query()->tampil()->denganTotal()->get(),
        ]);
    }
}
