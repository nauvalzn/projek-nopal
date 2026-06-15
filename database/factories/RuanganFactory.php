<?php

namespace Database\Factories;

use App\Models\Bangunan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Ruangan>
 */
class RuanganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_ruangan' => strtoupper(fake()->bothify('R###')), 
            'nama_ruangan' => fake()->randomElement([
                'Ruang Kelas',
                'Laboratorium',
                'Ruang Guru',
                'Perpustakaan'
            ]),
            'bangunan_id' => Bangunan::factory(),
        ];
    }
}
