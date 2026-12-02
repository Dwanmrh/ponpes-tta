<?php

namespace App\Models;

use Database\Factories\KabarDonasiFactory;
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
 * @property string $judul
 * @property string|null $isi
 * @property string|null $gambar
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('kabar_donasi')]
#[Fillable(['program_donasi_id', 'tanggal', 'judul', 'isi', 'gambar'])]
class KabarDonasi extends Model
{
    /** @use HasFactory<KabarDonasiFactory> */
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
