<?php

namespace Database\Factories;

use App\Models\KabarDonasi;
use App\Models\ProgramDonasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KabarDonasi>
 */
class KabarDonasiFactory extends Factory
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
            'tanggal' => fake()->dateTimeBetween('-1 month'),
            'judul' => fake()->sentence(4),
            'isi' => fake()->paragraph(),
            'gambar' => null,
        ];
    }
}
