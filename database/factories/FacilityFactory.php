<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => 'Ruang '.fake()->unique()->bothify('TI-##?'),
            'lokasi' => 'Gedung TI Lantai '.fake()->numberBetween(1, 3),
            'kapasitas' => fake()->numberBetween(20, 60),
            'deskripsi' => null,
            'status' => 'aktif',
        ];
    }
}
