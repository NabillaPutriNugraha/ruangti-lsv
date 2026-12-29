<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Prodi 1 (Pilot): Program Studi Teknologi Informasi
        $prodiTi = Prodi::create([
            'nama' => 'Program Studi Teknologi Informasi',
            'fakultas' => 'Fakultas Teknik ULM',
            'kode' => 'TI',
        ]);

        // Prodi 2 (Pembanding Multi-Tenant lintas fakultas): Program Studi Ilmu Hukum
        $prodiIh = Prodi::create([
            'nama' => 'Program Studi Ilmu Hukum',
            'fakultas' => 'Fakultas Hukum ULM',
            'kode' => 'IH',
        ]);

        // Akun DUMMY untuk pengembangan dan demo. Kata sandi semua akun: "password"
        $usersTi = [
            ['name' => 'Admin Prodi TI', 'nim_nip' => '1000000001', 'email' => 'admin@ti.ulm.ac.id', 'role' => 'admin_prodi'],
            ['name' => 'Mahasiswa Satu', 'nim_nip' => '2000000001', 'email' => 'mahasiswa1@mhs.ulm.ac.id', 'role' => 'mahasiswa'],
            ['name' => 'Mahasiswa Dua', 'nim_nip' => '2000000002', 'email' => 'mahasiswa2@mhs.ulm.ac.id', 'role' => 'mahasiswa'],
        ];

        foreach ($usersTi as $user) {
            User::create($user + [
                'prodi_id' => $prodiTi->id,
                'password' => Hash::make('password'),
            ]);
        }

        $usersIh = [
            ['name' => 'Admin Prodi Ilmu Hukum', 'nim_nip' => '1000000002', 'email' => 'admin.hukum@ulm.ac.id', 'role' => 'admin_prodi'],
            ['name' => 'Mahasiswa Hukum', 'nim_nip' => '2000000003', 'email' => 'mhs.hukum@ulm.ac.id', 'role' => 'mahasiswa'],
        ];

        foreach ($usersIh as $user) {
            User::create($user + [
                'prodi_id' => $prodiIh->id,
                'password' => Hash::make('password'),
            ]);
        }

        // Ruangan Prodi 1: Teknologi Informasi
        $facilitiesTi = [
            ['nama' => 'Lab Pemrograman 1', 'lokasi' => 'Gedung Kuliah 2, Lantai 2', 'kapasitas' => 40, 'deskripsi' => 'Komputer, proyektor, dan AC.', 'status' => 'aktif'],
            ['nama' => 'Lab Jaringan & Sistem Virtual', 'lokasi' => 'Gedung Kuliah 2, Lantai 3', 'kapasitas' => 35, 'deskripsi' => 'Perangkat jaringan dan papan tulis.', 'status' => 'aktif'],
            ['nama' => 'Ruang Seminar TI', 'lokasi' => 'Gedung Dekanat FT, Lantai 1', 'kapasitas' => 80, 'deskripsi' => 'Ruang seminar dan kegiatan himpunan.', 'status' => 'aktif'],
            // Ruangan nonaktif, dipakai untuk menguji bahwa ruangan ini tidak bisa diajukan
            ['nama' => 'Ruang Diskusi Prodi TI', 'lokasi' => 'Gedung Prodi TI, Lantai 1', 'kapasitas' => 20, 'deskripsi' => null, 'status' => 'nonaktif'],
        ];

        foreach ($facilitiesTi as $facility) {
            Facility::create($facility + ['prodi_id' => $prodiTi->id]);
        }

        // Ruangan Prodi 2: Ilmu Hukum
        $facilitiesIh = [
            ['nama' => 'Ruang Sidang Semu', 'lokasi' => 'Gedung Fakultas Hukum, Lantai 1', 'kapasitas' => 60, 'deskripsi' => 'Ruang simulasi persidangan, proyektor, dan AC.', 'status' => 'aktif'],
            ['nama' => 'Ruang Diskusi', 'lokasi' => 'Gedung Fakultas Hukum, Lantai 2', 'kapasitas' => 25, 'deskripsi' => 'Ruang diskusi kelompok mahasiswa dan dosen.', 'status' => 'aktif'],
        ];

        foreach ($facilitiesIh as $facility) {
            Facility::create($facility + ['prodi_id' => $prodiIh->id]);
        }
    }
}
