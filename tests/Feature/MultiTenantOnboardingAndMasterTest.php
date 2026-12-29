<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenantOnboardingAndMasterTest extends TestCase
{
    use RefreshDatabase;

    private Prodi $prodiTi;

    private Prodi $prodiIh;

    private User $adminTi;

    private User $adminIh;

    private User $mhsTi;

    private User $mhsIh;

    private Facility $facilityTi;

    private Facility $facilityIh;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prodiTi = Prodi::create([
            'nama' => 'Program Studi Teknologi Informasi',
            'fakultas' => 'Fakultas Teknik ULM',
            'kode' => 'TI',
        ]);

        $this->prodiIh = Prodi::create([
            'nama' => 'Program Studi Ilmu Hukum',
            'fakultas' => 'Fakultas Hukum ULM',
            'kode' => 'IH',
        ]);

        $this->adminTi = User::create([
            'prodi_id' => $this->prodiTi->id,
            'name' => 'Admin Prodi TI',
            'nim_nip' => '1000000001',
            'email' => 'admin@ti.ulm.ac.id',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->mhsTi = User::create([
            'prodi_id' => $this->prodiTi->id,
            'name' => 'Mahasiswa TI',
            'nim_nip' => '2000000001',
            'email' => 'mhs@ti.ulm.ac.id',
            'password' => 'password',
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->adminIh = User::create([
            'prodi_id' => $this->prodiIh->id,
            'name' => 'Admin Prodi Hukum',
            'nim_nip' => '1000000002',
            'email' => 'admin.hukum@ulm.ac.id',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->mhsIh = User::create([
            'prodi_id' => $this->prodiIh->id,
            'name' => 'Mahasiswa Hukum',
            'nim_nip' => '2000000003',
            'email' => 'mhs.hukum@ulm.ac.id',
            'password' => 'password',
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->facilityTi = Facility::create([
            'prodi_id' => $this->prodiTi->id,
            'nama' => 'Lab Pemrograman 1',
            'lokasi' => 'Gedung Kuliah 2',
            'kapasitas' => 40,
            'status' => Facility::STATUS_AKTIF,
        ]);

        $this->facilityIh = Facility::create([
            'prodi_id' => $this->prodiIh->id,
            'nama' => 'Ruang Sidang Semu',
            'lokasi' => 'Gedung FH',
            'kapasitas' => 60,
            'status' => Facility::STATUS_AKTIF,
        ]);
    }

    public function test_onboarding_prodi_creates_prodi_admin_and_auto_logins(): void
    {
        $this->get('/register-prodi')->assertOk();

        // Tolak kode duplikat case-insensitive ('ti' vs 'TI')
        $this->post('/register-prodi', [
            'nama_prodi' => 'Teknik Informatika Duplikat',
            'fakultas' => 'Fakultas Teknik',
            'kode_prodi' => ' ti ',
            'name' => 'Admin Duplikat',
            'nim_nip' => '1000000099',
            'email' => 'dup@ulm.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('kode_prodi');

        // Registrasi prodi baru berhasil & auto-login
        $response = $this->post('/register-prodi', [
            'nama_prodi' => 'Program Studi Teknik Sipil',
            'fakultas' => 'Fakultas Teknik ULM',
            'kode_prodi' => ' ts ',
            'name' => 'Admin Teknik Sipil',
            'nim_nip' => '1000000003',
            'email' => 'admin.ts@ulm.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success', 'Program studi dan akun admin berhasil didaftarkan. Selamat datang di RuangKampus!');
        $this->assertAuthenticated();

        // Pastikan banner flash sukses benar-benar tampil di HTML halaman tujuan
        $this->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Program studi dan akun admin berhasil didaftarkan. Selamat datang di RuangKampus!');

        $prodi = Prodi::where('kode', 'TS')->first();
        $this->assertNotNull($prodi);
        $this->assertSame('Program Studi Teknik Sipil', $prodi->nama);

        $admin = User::where('email', 'admin.ts@ulm.ac.id')->first();
        $this->assertNotNull($admin);
        $this->assertSame($prodi->id, $admin->prodi_id);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
    }

    public function test_student_register_shows_prodis_and_forces_mahasiswa_role(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Program Studi Teknologi Informasi')
            ->assertSee('Program Studi Ilmu Hukum');

        $response = $this->post('/register', [
            'prodi_id' => $this->prodiIh->id,
            'name' => 'Mahasiswa Baru Hukum',
            'nim_nip' => '2000000099',
            'email' => 'mhsbaru.hukum@ulm.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => User::ROLE_ADMIN, // percobaan role injection
        ]);

        $response->assertRedirect(route('mahasiswa.facilities.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'mhsbaru.hukum@ulm.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertSame($this->prodiIh->id, $user->prodi_id);
        $this->assertSame(User::ROLE_MAHASISWA, $user->role);
    }

    public function test_admin_index_is_isolated_per_prodi(): void
    {
        $this->actingAs($this->adminTi)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Lab Pemrograman 1')
            ->assertDontSee('Ruang Sidang Semu');

        $this->actingAs($this->adminIh)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Ruang Sidang Semu')
            ->assertDontSee('Lab Pemrograman 1');

        $this->actingAs($this->adminTi)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Mahasiswa TI')
            ->assertDontSee('Mahasiswa Hukum');

        $this->actingAs($this->adminIh)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Mahasiswa Hukum')
            ->assertDontSee('Mahasiswa TI');
    }

    public function test_facility_name_is_unique_per_prodi_not_globally(): void
    {
        // Admin TI membuat "Ruang Rapat" -> sukses
        $this->actingAs($this->adminTi)
            ->post(route('admin.facilities.store'), [
                'nama' => 'Ruang Rapat',
                'lokasi' => 'Gedung TI Lt 1',
                'kapasitas' => 20,
                'status' => Facility::STATUS_AKTIF,
                'prodi_id' => $this->prodiIh->id, // harus diabaikan
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', [
            'prodi_id' => $this->prodiTi->id,
            'nama' => 'Ruang Rapat',
        ]);

        // Admin TI membuat duplikat "Ruang Rapat" di prodi sama -> ditolak
        $this->actingAs($this->adminTi)
            ->post(route('admin.facilities.store'), [
                'nama' => 'Ruang Rapat',
                'lokasi' => 'Gedung TI Lt 2',
                'kapasitas' => 25,
                'status' => Facility::STATUS_AKTIF,
            ])
            ->assertSessionHasErrors('nama');

        // Admin IH membuat "Ruang Rapat" di prodi berbeda -> diterima
        $this->actingAs($this->adminIh)
            ->post(route('admin.facilities.store'), [
                'nama' => 'Ruang Rapat',
                'lokasi' => 'Gedung FH Lt 2',
                'kapasitas' => 25,
                'status' => Facility::STATUS_AKTIF,
            ])
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', [
            'prodi_id' => $this->prodiIh->id,
            'nama' => 'Ruang Rapat',
        ]);
    }

    public function test_cross_prodi_access_to_facilities_and_users_returns_403(): void
    {
        // Admin TI mencoba mengakses ruangan milik IH -> 403
        $this->actingAs($this->adminTi)
            ->get(route('admin.facilities.edit', $this->facilityIh))
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->put(route('admin.facilities.update', $this->facilityIh), [
                'nama' => 'Diubah Ilegal',
                'lokasi' => 'Lokasi',
                'kapasitas' => 30,
                'status' => Facility::STATUS_AKTIF,
            ])
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->patch(route('admin.facilities.toggle-status', $this->facilityIh), [
                'status' => Facility::STATUS_NONAKTIF,
            ])
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->delete(route('admin.facilities.destroy', $this->facilityIh))
            ->assertForbidden();

        // Admin TI mencoba mengakses pengguna milik IH -> 403
        $this->actingAs($this->adminTi)
            ->get(route('admin.users.edit', $this->mhsIh))
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->put(route('admin.users.update', $this->mhsIh), [
                'name' => 'Diubah Ilegal',
                'nim_nip' => $this->mhsIh->nim_nip,
                'email' => $this->mhsIh->email,
                'role' => User::ROLE_MAHASISWA,
            ])
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->delete(route('admin.users.destroy', $this->mhsIh))
            ->assertForbidden();
    }
}
