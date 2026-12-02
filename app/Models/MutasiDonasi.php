<?php

namespace App\Models;

use App\Enums\JenisMutasi;
use Database\Factories\MutasiDonasiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $program_donasi_id
 * @property Carbon $tanggal
 * @property JenisMutasi $jenis
 * @property string $keterangan
 * @property int $jumlah
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('mutasi_donasi')]
#[Fillable(['program_donasi_id', 'tanggal', 'jenis', 'keterangan', 'jumlah'])]
class MutasiDonasi extends Model
{
    /** @use HasFactory<MutasiDonasiFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jenis' => JenisMutasi::class,
            'jumlah' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<ProgramDonasi, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(ProgramDonasi::class, 'program_donasi_id');
    }
}
