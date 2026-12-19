<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $mulai = now()->addDay()->setTime(8, 0);

        return [
            'user_id' => User::factory(),
            'facility_id' => Facility::factory(),
            'jenis' => 'kelas',
            'nama_kegiatan' => 'Kuliah Pengganti',
            'waktu_mulai' => $mulai,
            'waktu_selesai' => $mulai->copy()->addHours(2),
            'jumlah_peserta' => 30,
            'status' => 'diajukan',
        ];
    }
}
