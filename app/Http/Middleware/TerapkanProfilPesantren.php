<?php

namespace App\Http\Middleware;

use App\Models\ProfilPesantren;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TerapkanProfilPesantren
{
    /**
     * Timpa isi bawaan config/pesantren.php dengan isi yang diubah pengurus.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        config(['pesantren' => ProfilPesantren::gabung(config('pesantren'), ProfilPesantren::tersimpan())]);

        return $next($request);
    }
}
