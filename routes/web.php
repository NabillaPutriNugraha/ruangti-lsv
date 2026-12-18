<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/preview-mahasiswa', 'preview.mahasiswa');
Route::view('/preview-admin', 'preview.admin');

/*
|--------------------------------------------------------------------------
| Preview Sementara UI Admin Master (Facilities & Users)
|--------------------------------------------------------------------------
*/
Route::get('/preview-admin/facilities', function (\Illuminate\Http\Request $request) {
    $facilities = collect([
        (object) [
            'id' => 1,
            'nama' => 'Lab Pemrograman 1',
            'lokasi' => 'Gedung Kuliah 2, Lantai 2',
            'kapasitas' => 40,
            'deskripsi' => 'Laboratorium komputer dengan 40 unit PC, proyektor LCD, dan AC sentral.',
            'status' => 'aktif',
            'bookings_count' => 6,
        ],
        (object) [
            'id' => 2,
            'nama' => 'Lab Jaringan & Sistem Virtual',
            'lokasi' => 'Gedung Kuliah 2, Lantai 3',
            'kapasitas' => 35,
            'deskripsi' => 'Dilengkapi perangkat jaringan, switch manageable, dan papan tulis kaca.',
            'status' => 'aktif',
            'bookings_count' => 0,
        ],
        (object) [
            'id' => 3,
            'nama' => 'Ruang Seminar TI',
            'lokasi' => 'Gedung Dekanat FT, Lantai 1',
            'kapasitas' => 80,
            'deskripsi' => 'Ruang seminar untuk sidang tugas akhir, kuliah tamu, dan kegiatan himpunan.',
            'status' => 'nonaktif',
            'bookings_count' => 12,
        ],
        (object) [
            'id' => 4,
            'nama' => 'Ruang Diskusi Prodi TI',
            'lokasi' => 'Gedung Prodi TI, Lantai 1',
            'kapasitas' => 20,
            'deskripsi' => 'Ruang rapat kecil untuk koordinasi mahasiswa dan dosen pembimbing.',
            'status' => 'aktif',
            'bookings_count' => 0,
        ],
    ]);

    if ($request->filled('search')) {
        $keyword = mb_strtolower($request->string('search'));
        $facilities = $facilities->filter(function ($item) use ($keyword) {
            return str_contains(mb_strtolower($item->nama), $keyword)
                || str_contains(mb_strtolower($item->lokasi), $keyword);
        })->values();
    }

    if ($request->filled('status')) {
        $facilities = $facilities->where('status', $request->string('status')->toString())->values();
    }

    return view('admin.facilities.index', compact('facilities'));
});

Route::view('/preview-admin/facilities/create', 'admin.facilities.create');

Route::get('/preview-admin/facilities/edit', function () {
    $facility = (object) [
        'id' => 1,
        'nama' => 'Lab Pemrograman 1',
        'lokasi' => 'Gedung Kuliah 2, Lantai 2',
        'kapasitas' => 40,
        'deskripsi' => 'Laboratorium komputer dengan 40 unit PC, proyektor LCD, dan AC sentral.',
        'status' => 'aktif',
    ];

    return view('admin.facilities.edit', compact('facility'));
});

Route::get('/preview-admin/users', function (\Illuminate\Http\Request $request) {
    $users = collect([
        (object) [
            'id' => 1,
            'name' => 'Admin Prodi TI',
            'nim_nip' => '198805122015041001',
            'email' => 'admin.ti@ulm.ac.id',
            'role' => 'admin_prodi',
            'bookings_count' => 0,
            'is_current_user' => true,
        ],
        (object) [
            'id' => 2,
            'name' => 'Nabilla Putri Nugraha',
            'nim_nip' => '2310817220001',
            'email' => 'nabilla@mhs.ulm.ac.id',
            'role' => 'mahasiswa',
            'bookings_count' => 3,
            'is_current_user' => false,
        ],
        (object) [
            'id' => 3,
            'name' => 'Reni Amelia',
            'nim_nip' => '2310817220002',
            'email' => 'reni@mhs.ulm.ac.id',
            'role' => 'mahasiswa',
            'bookings_count' => 0,
            'is_current_user' => false,
        ],
    ]);

    if ($request->filled('search')) {
        $keyword = mb_strtolower($request->string('search'));
        $users = $users->filter(function ($item) use ($keyword) {
            return str_contains(mb_strtolower($item->name), $keyword)
                || str_contains(mb_strtolower($item->nim_nip), $keyword)
                || str_contains(mb_strtolower($item->email), $keyword);
        })->values();
    }

    if ($request->filled('role')) {
        $users = $users->where('role', $request->string('role')->toString())->values();
    }

    return view('admin.users.index', compact('users'));
});

Route::view('/preview-admin/users/create', 'admin.users.create');

Route::get('/preview-admin/users/edit', function () {
    $user = (object) [
        'id' => 2,
        'name' => 'Nabilla Putri Nugraha',
        'nim_nip' => '2310817220001',
        'email' => 'nabilla@mhs.ulm.ac.id',
        'role' => 'mahasiswa',
    ];

    return view('admin.users.edit', compact('user'));
});
