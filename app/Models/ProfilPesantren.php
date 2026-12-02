<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Isi profil pesantren yang diubah pengurus lewat panel.
 * Hanya ada satu baris; nilainya menimpa bawaan di config/pesantren.php.
 *
 * @property int $id
 * @property array<string, mixed> $isi
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('profil_pesantren')]
#[Fillable(['isi'])]
class ProfilPesantren extends Model
{
    public const KUNCI_CACHE = 'profil-pesantren';

    /** Bagian berupa kumpulan isian yang digabung per kunci dengan bawaan. */
    public const BAGIAN_GABUNG = ['hero', 'pengasuh', 'kontak', 'media_sosial'];

    /** Bagian berupa daftar yang diganti utuh. */
    public const BAGIAN_DAFTAR = ['angka', 'program', 'fasilitas', 'jadwal', 'galeri', 'rekening'];

    /** Bagian berupa satu nilai. */
    public const BAGIAN_TUNGGAL = ['logo', 'qris'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'isi' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::KUNCI_CACHE));
    }

    /**
     * Isi tersimpan, diambil dari cache.
     *
     * @return array<string, mixed>
     */
    public static function tersimpan(): array
    {
        return Cache::rememberForever(self::KUNCI_CACHE, fn () => static::query()->first()?->isi ?? []);
    }

    /**
     * Gabungkan isi tersimpan ke konfigurasi bawaan.
     *
     * @param  array<string, mixed>  $bawaan
     * @param  array<string, mixed>  $tersimpan
     * @return array<string, mixed>
     */
    public static function gabung(array $bawaan, array $tersimpan): array
    {
        foreach (self::BAGIAN_GABUNG as $bagian) {
            if (is_array($tersimpan[$bagian] ?? null)) {
                $bawaan[$bagian] = array_merge($bawaan[$bagian] ?? [], Arr::whereNotNull($tersimpan[$bagian]));
            }
        }

        foreach ([...self::BAGIAN_DAFTAR, ...self::BAGIAN_TUNGGAL] as $bagian) {
            if (array_key_exists($bagian, $tersimpan)) {
                $bawaan[$bagian] = $tersimpan[$bagian];
            }
        }

        return $bawaan;
    }

    /**
     * Simpan isi baru dan hapus foto lama yang tidak dipakai lagi.
     *
     * @param  array<string, mixed>  $isi
     */
    public static function simpan(array $isi): void
    {
        $profil = static::query()->firstOrNew();
        $fotoLama = self::daftarFoto($profil->isi ?? []);

        $profil->isi = $isi;
        $profil->save();

        $terbuang = array_diff($fotoLama, self::daftarFoto($isi));

        foreach ($terbuang as $path) {
            Storage::disk('public')->delete(substr($path, strlen('storage/')));
        }
    }

    /**
     * Semua path foto unggahan pengurus di dalam isi profil.
     *
     * @param  array<string, mixed>  $isi
     * @return list<string>
     */
    public static function daftarFoto(array $isi): array
    {
        return collect(Arr::dot($isi))
            ->filter(fn ($nilai) => is_string($nilai) && str_starts_with($nilai, 'storage/profil/'))
            ->values()
            ->all();
    }
}
