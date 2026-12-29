<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BackendCoreTest extends TestCase
{
    use RefreshDatabase;

    // ---------- FR-01 ----------
    public function test_halaman_login_dan_register_tampil(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_register_selalu_mahasiswa_dan_password_di_hash(): void
    {
        $prodi = \App\Models\Prodi::create([
            'nama' => 'Program Studi Teknologi Informasi',
            'fakultas' => 'Fakultas Teknik ULM',
            'kode' => 'TI',
        ]);

        $this->post('/register', [
            'prodi_id' => $prodi->id,
            'name' => 'Budi', 'nim_nip' => '2410817220099', 'email' => 'budi@mhs.ulm.ac.id',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'role' => 'admin_prodi', // dicoba disusupkan, harus diabaikan
        ])->assertRedirect(route('mahasiswa.facilities.index'));

        $u = User::where('email', 'budi@mhs.ulm.ac.id')->first();
        $this->assertSame('mahasiswa', $u->role);
        $this->assertNotSame('rahasia123', $u->password);
        $this->assertTrue(Hash::check('rahasia123', $u->password));
        $this->assertAuthenticatedAs($u);
    }

    public function test_register_tolak_nim_dan_email_duplikat(): void
    {
        $existing = User::factory()->create(['nim_nip' => '111', 'email' => 'a@x.id']);
        $this->post('/register', [
            'prodi_id' => $existing->prodi_id,
            'name' => 'X', 'nim_nip' => '111', 'email' => 'a@x.id',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors(['nim_nip', 'email']);
    }

    public function test_login_benar_redirect_sesuai_role_dan_salah_ditolak(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'rahasia123']);
        $mhs = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', ['email' => $mhs->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('mahasiswa.facilities.index'));
        $this->post('/logout');

        $this->post('/login', ['email' => $mhs->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ---------- FR-02 ----------
    public function test_tamu_dan_mahasiswa_tidak_bisa_buka_halaman_admin(): void
    {
        $this->get('/admin/facilities')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/admin/facilities')->assertForbidden();
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/facilities')->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get('/mahasiswa/facilities')->assertForbidden();
        $this->get('/login')->assertRedirect(route('admin.dashboard'));
    }

    // ---------- FR-03 ----------
    public function test_admin_crud_ruangan_dan_validasi(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post('/admin/facilities', ['nama' => 'Lab A', 'lokasi' => 'Lt 2', 'kapasitas' => 0, 'status' => 'aktif'])
            ->assertSessionHasErrors('kapasitas');

        $this->post('/admin/facilities', ['nama' => 'Lab A', 'lokasi' => 'Lt 2', 'kapasitas' => 40, 'status' => 'aktif'])
            ->assertRedirect(route('admin.facilities.index'));
        $f = Facility::where('nama', 'Lab A')->firstOrFail();

        $this->post('/admin/facilities', ['nama' => 'Lab A', 'lokasi' => 'Lt 3', 'kapasitas' => 10, 'status' => 'aktif'])
            ->assertSessionHasErrors('nama');

        $this->put("/admin/facilities/{$f->id}", ['nama' => 'Lab A', 'lokasi' => 'Lt 3', 'kapasitas' => 45, 'status' => 'aktif'])
            ->assertRedirect();
        $this->assertSame(45, $f->fresh()->kapasitas);

        $this->delete("/admin/facilities/{$f->id}")->assertRedirect();
        $this->assertModelMissing($f);
    }

    public function test_ruangan_berriwayat_dinonaktifkan_bukan_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)->delete("/admin/facilities/{$booking->facility_id}")
            ->assertSessionHas('success');

        $this->assertSame('nonaktif', Facility::find($booking->facility_id)->status);
    }

    // ---------- FR-04 & FR-05 ----------
    public function test_mahasiswa_lihat_daftar_dan_detail_ruangan(): void
    {
        $mhs = User::factory()->create();
        $lab = Facility::factory()->create(['nama' => 'Lab Jaringan', 'lokasi' => 'Gedung TI Lt 3']);
        $kelas = Facility::factory()->create(['nama' => 'Ruang Kelas 1', 'status' => 'nonaktif']);

        $this->actingAs($mhs);

        $list = $this->get('/mahasiswa/facilities')->assertOk()->viewData('facilities');
        $this->assertCount(2, $list);

        $list = $this->get('/mahasiswa/facilities?search=jaringan')->assertOk()->viewData('facilities');
        $this->assertTrue($list->contains($lab));
        $this->assertFalse($list->contains($kelas));

        $list = $this->get('/mahasiswa/facilities?status=nonaktif')->viewData('facilities');
        $this->assertTrue($list->contains($kelas));
        $this->assertFalse($list->contains($lab));

        $this->get("/mahasiswa/facilities/{$lab->id}")->assertOk()->assertSee('Lab Jaringan');
    }

    public function test_cek_ketersediaan_hanya_tampilkan_jadwal_disetujui_di_tanggal_itu(): void
    {
        // Tombol "+ Ajukan Peminjaman" di view butuh route milik Nazla; buat sementara di tes ini saja.
        if (! Route::has('mahasiswa.bookings.create')) {
            Route::get('/_tes/ajukan', fn () => 'ok')->name('mahasiswa.bookings.create');
            Route::getRoutes()->refreshNameLookups();
        }

        $mhs = User::factory()->create();
        $aktif = Facility::factory()->create();
        $lain = Facility::factory()->create();

        Booking::factory()->create(['facility_id' => $aktif->id, 'status' => 'disetujui',
            'waktu_mulai' => '2026-12-28 08:00', 'waktu_selesai' => '2026-12-28 10:00', 'nama_kegiatan' => 'Seminar']);
        Booking::factory()->create(['facility_id' => $aktif->id, 'status' => 'diajukan',
            'waktu_mulai' => '2026-12-28 13:00', 'waktu_selesai' => '2026-12-28 15:00']);
        Booking::factory()->create(['facility_id' => $aktif->id, 'status' => 'disetujui',
            'waktu_mulai' => '2026-12-29 08:00', 'waktu_selesai' => '2026-12-29 10:00']);
        Booking::factory()->create(['facility_id' => $lain->id, 'status' => 'disetujui',
            'waktu_mulai' => '2026-12-28 09:00', 'waktu_selesai' => '2026-12-28 11:00']);

        $this->actingAs($mhs);

        $jadwal = $this->get('/mahasiswa/ketersediaan?tanggal=2026-12-28')->assertOk()->viewData('schedules');
        $this->assertCount(2, $jadwal);

        $res = $this->get("/mahasiswa/ketersediaan?tanggal=2026-12-28&facility_id={$aktif->id}")
            ->assertOk()->assertSee('Seminar')->assertSee('08:00');
        $this->assertCount(1, $res->viewData('schedules'));

        $this->get('/mahasiswa/ketersediaan?tanggal=28-12-2026')->assertSessionHasErrors('tanggal');
    }

    public function test_admin_nonaktifkan_dan_aktifkan_kembali_ruangan(): void
    {
        $admin = User::factory()->admin()->create();
        $f = Facility::factory()->create();

        $this->actingAs($admin)->patch("/admin/facilities/{$f->id}/status", ['status' => 'nonaktif'])
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertSame('nonaktif', $f->fresh()->status);

        $this->patch("/admin/facilities/{$f->id}/status", ['status' => 'aktif']);
        $this->assertSame('aktif', $f->fresh()->status);

        $this->actingAs(User::factory()->create())
            ->patch("/admin/facilities/{$f->id}/status", ['status' => 'nonaktif'])->assertForbidden();
    }

    public function test_halaman_admin_tampil_dengan_data_asli(): void
    {
        $admin = User::factory()->admin()->create();
        Facility::factory()->create(['nama' => 'Ruang Seminar TI']);

        $this->actingAs($admin);
        $this->get('/admin/facilities')->assertOk()->assertSee('Ruang Seminar TI');
        $this->get('/admin/facilities/create')->assertOk();
        $this->get('/admin/users')->assertOk()->assertSee($admin->email);
        $this->get('/admin/users/create')->assertOk();
        $this->get("/admin/users/{$admin->id}/edit")->assertOk();
    }

    // ---------- FR-12 ----------
    public function test_admin_crud_user(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post('/admin/users', ['name' => 'Dosen', 'nim_nip' => '1987001', 'email' => 'd@ulm.ac.id',
            'role' => 'admin_prodi', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect(route('admin.users.index'));
        $u = User::where('email', 'd@ulm.ac.id')->firstOrFail();
        $this->assertSame('admin_prodi', $u->role);

        $oldHash = $u->password;
        $this->put("/admin/users/{$u->id}", ['name' => 'Dosen B', 'nim_nip' => '1987001', 'email' => 'd@ulm.ac.id',
            'role' => 'mahasiswa', 'password' => '', 'password_confirmation' => ''])->assertRedirect();
        $u->refresh();
        $this->assertSame('mahasiswa', $u->role);
        $this->assertSame($oldHash, $u->password);

        $this->delete("/admin/users/{$u->id}")->assertRedirect();
        $this->assertModelMissing($u);
    }

    public function test_admin_tidak_bisa_hapus_diri_sendiri_atau_user_berriwayat(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create();
        $this->actingAs($admin);

        $this->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertModelExists($admin);

        $this->delete("/admin/users/{$booking->user_id}")->assertSessionHas('error');
        $this->assertModelExists($booking->user);

        $this->put("/admin/users/{$admin->id}", ['name' => $admin->name, 'nim_nip' => $admin->nim_nip,
            'email' => $admin->email, 'role' => 'mahasiswa'])->assertSessionHasErrors('role');
    }
}
