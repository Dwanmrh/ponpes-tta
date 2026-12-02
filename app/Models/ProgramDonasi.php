<?php

namespace App\Models;

use App\Enums\JenisMutasi;
use Database\Factories\ProgramDonasiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $judul
 * @property string $slug
 * @property string $ringkasan
 * @property string|null $cerita
 * @property int|null $target
 * @property string|null $gambar
 * @property bool $aktif
 * @property int $urutan
 * @property int|null $total_masuk
 * @property int|null $total_keluar
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('program_donasi')]
#[Fillable(['judul', 'slug', 'ringkasan', 'cerita', 'target', 'gambar', 'aktif', 'urutan'])]
class ProgramDonasi extends Model
{
    /** @use HasFactory<ProgramDonasiFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target' => 'integer',
            'aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<MutasiDonasi, $this>
     */
    public function mutasi(): HasMany
    {
        return $this->hasMany(MutasiDonasi::class);
    }

    /**
     * @return HasMany<KabarDonasi, $this>
     */
    public function kabar(): HasMany
    {
        return $this->hasMany(KabarDonasi::class);
    }

    /**
     * Program yang ditampilkan ke publik, urut sesuai pilihan pengurus.
     *
     * @param  Builder<ProgramDonasi>  $query
     */
    #[Scope]
    protected function tampil(Builder $query): void
    {
        $query->where('aktif', true)->orderBy('urutan')->latest('id');
    }

    /**
     * Tambahkan total dana masuk dan keluar dalam satu kueri.
     *
     * @param  Builder<ProgramDonasi>  $query
     */
    #[Scope]
    protected function denganTotal(Builder $query): void
    {
        $query->withSum(['mutasi as total_masuk' => fn (Builder $q) => $q->where('jenis', JenisMutasi::Masuk)], 'jumlah')
            ->withSum(['mutasi as total_keluar' => fn (Builder $q) => $q->where('jenis', JenisMutasi::Keluar)], 'jumlah');
    }

    public function terkumpul(): int
    {
        return (int) ($this->total_masuk ?? $this->mutasi()->where('jenis', JenisMutasi::Masuk)->sum('jumlah'));
    }

    public function terpakai(): int
    {
        return (int) ($this->total_keluar ?? $this->mutasi()->where('jenis', JenisMutasi::Keluar)->sum('jumlah'));
    }

    /**
     * Persentase dana terkumpul terhadap target, dibatasi 0 sampai 100.
     */
    public function persen(): ?int
    {
        if (! $this->target) {
            return null;
        }

        return (int) min(100, floor($this->terkumpul() / $this->target * 100));
    }

    public static function rupiah(int $jumlah): string
    {
        return 'Rp'.number_format($jumlah, 0, ',', '.');
    }
}
