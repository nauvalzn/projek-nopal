<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tanah>
 */
class TanahFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_tanah'    => fake()->word(),
            'kode_tanah'    => fake()->word() . '-' . fake()->numberBetween(100, 999),
            'luas'          => fake()->word(),
            'no_sertifikat' => fake()->word(),
        ];
    }
}
