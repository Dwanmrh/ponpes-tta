<?php

namespace Database\Factories;

use App\Models\ProgramDonasi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProgramDonasi>
 */
class ProgramDonasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->unique()->sentence(3);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul),
            'ringkasan' => fake()->sentence(12),
            'cerita' => fake()->paragraph(),
            'target' => fake()->numberBetween(5, 100) * 1_000_000,
            'gambar' => null,
            'aktif' => true,
            'urutan' => 0,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => ['aktif' => false]);
    }

    public function tanpaTarget(): static
    {
        return $this->state(fn (array $attributes) => ['target' => null]);
    }
}
