<?php

namespace Database\Factories;

use App\Enums\JenisMutasi;
use App\Models\MutasiDonasi;
use App\Models\ProgramDonasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MutasiDonasi>
 */
class MutasiDonasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_donasi_id' => ProgramDonasi::factory(),
            'tanggal' => fake()->dateTimeBetween('-2 months'),
            'jenis' => JenisMutasi::Masuk,
            'keterangan' => 'Donasi hamba Allah',
            'jumlah' => fake()->numberBetween(1, 50) * 50_000,
        ];
    }

    public function keluar(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => JenisMutasi::Keluar,
            'keterangan' => 'Pembelian '.fake()->words(2, true),
        ]);
    }
}
