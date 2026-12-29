<?php

namespace Database\Factories;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'prodi_id' => fn () => Prodi::firstOrCreate(
                ['kode' => 'TI'],
                ['nama' => 'Program Studi Teknologi Informasi', 'fakultas' => 'Fakultas Teknik ULM']
            )->id,
            'name' => fake()->name(),
            'nim_nip' => fake()->unique()->numerify('##########'),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'mahasiswa',
            'remember_token' => Str::random(10),
        ];
    }

    /** Akun admin prodi. */
    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin_prodi']);
    }
}
