<?php

use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\FacilityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Backend Core (Dhea) — KAN-15, KAN-16, KAN-19
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

// FR-01: Registrasi & Login (hanya untuk tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// FR-02 + FR-04 + FR-05: Area mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
    Route::get('/ketersediaan', [FacilityController::class, 'availability'])->name('availability');

    // Route pengajuan (mahasiswa.bookings.*) ditambahkan Nazla di feat/backend-booking.
});

// FR-02 + FR-03 + FR-12: Area admin_prodi
Route::middleware(['auth', 'role:admin_prodi'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.facilities.index'))->name('dashboard');

    Route::patch('/facilities/{facility}/status', [AdminFacilityController::class, 'toggleStatus'])
        ->name('facilities.toggle-status');
    Route::resource('facilities', AdminFacilityController::class)->except('show');

    Route::resource('users', AdminUserController::class)->except('show');

    // Route verifikasi (admin.bookings.*) ditambahkan Nazla di feat/backend-booking.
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

/*
|--------------------------------------------------------------------------
| Preview Sementara UI Admin Antrean Verifikasi Peminjaman
|--------------------------------------------------------------------------
*/
Route::get('/preview-admin/verifikasi', function (\Illuminate\Http\Request $request) {
    $facilities = collect([
        (object) ['id' => 1, 'nama' => 'Lab Pemrograman 1', 'lokasi' => 'Gedung Kuliah 2, Lantai 2'],
        (object) ['id' => 2, 'nama' => 'Lab Jaringan & Sistem Virtual', 'lokasi' => 'Gedung Kuliah 2, Lantai 3'],
        (object) ['id' => 3, 'nama' => 'Ruang Seminar TI', 'lokasi' => 'Gedung Dekanat FT, Lantai 1'],
        (object) ['id' => 4, 'nama' => 'Ruang Diskusi Prodi TI', 'lokasi' => 'Gedung Prodi TI, Lantai 1'],
    ]);

    $allBookings = collect([
        (object) [
            'id' => 101,
            'facility_id' => 3,
            'user' => (object) ['name' => 'Nabilla Putri Nugraha', 'nim_nip' => '2310817220001'],
            'facility' => $facilities[2],
            'jenis' => 'acara',
            'nama_kegiatan' => 'Seminar Nasional Teknologi Informasi HMTI',
            'waktu_mulai' => '2026-12-21 08:30:00',
            'waktu_selesai' => '2026-12-21 12:00:00',
            'jumlah_peserta' => 75,
            'status' => 'diajukan',
            'surat_path' => '#contoh-surat-acara.pdf',
            'alasan_penolakan' => null,
            'verifier' => null,
            'verified_at' => null,
        ],
        (object) [
            'id' => 102,
            'facility_id' => 1,
            'user' => (object) ['name' => 'Reni Amelia', 'nim_nip' => '2310817220002'],
            'facility' => $facilities[0],
            'jenis' => 'kelas',
            'nama_kegiatan' => 'Kelas Pengganti Layanan dan Sistem Virtual',
            'waktu_mulai' => '2026-12-21 13:30:00',
            'waktu_selesai' => '2026-12-21 15:30:00',
            'jumlah_peserta' => 36,
            'status' => 'diajukan',
            'surat_path' => null,
            'alasan_penolakan' => null,
            'verifier' => null,
            'verified_at' => null,
        ],
        (object) [
            'id' => 103,
            'facility_id' => 2,
            'user' => (object) ['name' => 'Rika Nurhaliza', 'nim_nip' => '2310817220003'],
            'facility' => $facilities[1],
            'jenis' => 'acara',
            'nama_kegiatan' => 'Workshop Docker & Virtualisasi Mahasiswa TI',
            'waktu_mulai' => '2026-12-20 09:00:00',
            'waktu_selesai' => '2026-12-20 12:00:00',
            'jumlah_peserta' => 30,
            'status' => 'disetujui',
            'surat_path' => '#contoh-surat-workshop.pdf',
            'alasan_penolakan' => null,
            'verifier' => (object) ['name' => 'Admin Prodi TI'],
            'verified_at' => '2026-12-18 09:15:00',
        ],
        (object) [
            'id' => 104,
            'facility_id' => 3,
            'user' => (object) ['name' => 'Dhea Amanda', 'nim_nip' => '2310817220004'],
            'facility' => $facilities[2],
            'jenis' => 'acara',
            'nama_kegiatan' => 'Rapat Kerja Kepanitiaan Dies Natalis',
            'waktu_mulai' => '2026-12-19 14:00:00',
            'waktu_selesai' => '2026-12-19 17:00:00',
            'jumlah_peserta' => 45,
            'status' => 'ditolak',
            'surat_path' => '#contoh-surat-raker.pdf',
            'alasan_penolakan' => 'Bentrok dengan jadwal kegiatan prodi',
            'verifier' => (object) ['name' => 'Admin Prodi TI'],
            'verified_at' => '2026-12-18 10:05:00',
        ],
        (object) [
            'id' => 105,
            'facility_id' => 4,
            'user' => (object) ['name' => 'Nazla Rahmawati', 'nim_nip' => '2310817220005'],
            'facility' => $facilities[3],
            'jenis' => 'kelas',
            'nama_kegiatan' => 'Diskusi Kelompok Proyek UAS LSV',
            'waktu_mulai' => '2026-12-17 10:00:00',
            'waktu_selesai' => '2026-12-17 12:00:00',
            'jumlah_peserta' => 12,
            'status' => 'selesai',
            'surat_path' => null,
            'alasan_penolakan' => null,
            'verifier' => (object) ['name' => 'Admin Prodi TI'],
            'verified_at' => '2026-12-16 14:20:00',
        ],
    ]);

    $counts = [
        'diajukan' => $allBookings->where('status', 'diajukan')->count(),
        'disetujui' => $allBookings->where('status', 'disetujui')->count(),
        'ditolak' => $allBookings->where('status', 'ditolak')->count(),
        'selesai' => $allBookings->where('status', 'selesai')->count(),
    ];

    $bookings = $allBookings;

    if ($request->filled('search')) {
        $keyword = mb_strtolower($request->string('search'));
        $bookings = $bookings->filter(function ($item) use ($keyword) {
            return str_contains(mb_strtolower($item->user->name), $keyword)
                || str_contains(mb_strtolower($item->user->nim_nip), $keyword)
                || str_contains(mb_strtolower($item->nama_kegiatan), $keyword);
        })->values();
    }

    if ($request->filled('status')) {
        $bookings = $bookings->where('status', $request->string('status')->toString())->values();
    }

    if ($request->filled('facility_id')) {
        $bookings = $bookings->where('facility_id', (int) $request->input('facility_id'))->values();
    }

    if ($request->filled('tanggal')) {
        $tanggal = $request->string('tanggal')->toString();
        $bookings = $bookings->filter(function ($item) use ($tanggal) {
            return str_starts_with($item->waktu_mulai, $tanggal);
        })->values();
    }

    return view('admin.bookings.index', compact('bookings', 'facilities', 'counts'));
});
