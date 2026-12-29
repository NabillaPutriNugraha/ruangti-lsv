<?php

namespace Database\Factories;

use App\Models\Prodi;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'prodi_id' => fn () => Prodi::firstOrCreate(
                ['kode' => 'TI'],
                ['nama' => 'Program Studi Teknologi Informasi', 'fakultas' => 'Fakultas Teknik ULM']
            )->id,
            'nama' => 'Ruang '.fake()->unique()->bothify('TI-##?'),
            'lokasi' => 'Gedung TI Lantai '.fake()->numberBetween(1, 3),
            'kapasitas' => fake()->numberBetween(20, 60),
            'deskripsi' => null,
            'status' => 'aktif',
        ];
    }
}
