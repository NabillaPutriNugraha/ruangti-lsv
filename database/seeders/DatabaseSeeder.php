<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun DUMMY untuk pengembangan dan demo. Kata sandi semua akun: "password"
        $users = [
            ['name' => 'Admin Prodi TI', 'nim_nip' => '1000000001', 'email' => 'admin@ti.ulm.ac.id', 'role' => 'admin_prodi'],
            ['name' => 'Mahasiswa Satu', 'nim_nip' => '2000000001', 'email' => 'mahasiswa1@mhs.ulm.ac.id', 'role' => 'mahasiswa'],
            ['name' => 'Mahasiswa Dua', 'nim_nip' => '2000000002', 'email' => 'mahasiswa2@mhs.ulm.ac.id', 'role' => 'mahasiswa'],
        ];

        foreach ($users as $user) {
            User::create($user + ['password' => Hash::make('password')]);
        }

        // Sama dengan data preview di routes/web.php. Cocokkan lokasi dan kapasitas dengan ruangan asli.
        $facilities = [
            ['nama' => 'Lab Pemrograman 1', 'lokasi' => 'Gedung Kuliah 2, Lantai 2', 'kapasitas' => 40, 'deskripsi' => 'Komputer, proyektor, dan AC.', 'status' => 'aktif'],
            ['nama' => 'Lab Jaringan & Sistem Virtual', 'lokasi' => 'Gedung Kuliah 2, Lantai 3', 'kapasitas' => 35, 'deskripsi' => 'Perangkat jaringan dan papan tulis.', 'status' => 'aktif'],
            ['nama' => 'Ruang Seminar TI', 'lokasi' => 'Gedung Dekanat FT, Lantai 1', 'kapasitas' => 80, 'deskripsi' => 'Ruang seminar dan kegiatan himpunan.', 'status' => 'aktif'],
            // Ruangan nonaktif, dipakai untuk menguji bahwa ruangan ini tidak bisa diajukan
            ['nama' => 'Ruang Diskusi Prodi TI', 'lokasi' => 'Gedung Prodi TI, Lantai 1', 'kapasitas' => 20, 'deskripsi' => null, 'status' => 'nonaktif'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}