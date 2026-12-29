<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MultiTenantBookingAndPdfTest extends TestCase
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

    private Booking $bookingTi;

    private Booking $bookingIh;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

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
            'name' => 'Admin Prodi Ilmu Hukum',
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

        Storage::disk('local')->put('bookings/surat/surat-ti.pdf', '%PDF-1.4 TI dummy pdf');
        Storage::disk('local')->put('bookings/surat/surat-ih.pdf', '%PDF-1.4 IH dummy pdf');

        $this->bookingTi = Booking::create([
            'prodi_id' => $this->prodiTi->id,
            'user_id' => $this->mhsTi->id,
            'facility_id' => $this->facilityTi->id,
            'jenis' => 'acara',
            'nama_kegiatan' => 'Seminar TI',
            'waktu_mulai' => now()->addDays(2)->setTime(9, 0),
            'waktu_selesai' => now()->addDays(2)->setTime(11, 0),
            'jumlah_peserta' => 30,
            'surat_path' => 'bookings/surat/surat-ti.pdf',
            'status' => Booking::STATUS_DIAJUKAN,
        ]);

        $this->bookingIh = Booking::create([
            'prodi_id' => $this->prodiIh->id,
            'user_id' => $this->mhsIh->id,
            'facility_id' => $this->facilityIh->id,
            'jenis' => 'acara',
            'nama_kegiatan' => 'Sidang Semu FH',
            'waktu_mulai' => now()->addDays(2)->setTime(13, 0),
            'waktu_selesai' => now()->addDays(2)->setTime(15, 0),
            'jumlah_peserta' => 45,
            'surat_path' => 'bookings/surat/surat-ih.pdf',
            'status' => Booking::STATUS_DIAJUKAN,
        ]);
    }

    public function test_mahasiswa_only_sees_own_prodi_facilities_and_gets_403_cross_prodi(): void
    {
        $this->actingAs($this->mhsTi)
            ->get(route('mahasiswa.facilities.index'))
            ->assertOk()
            ->assertSee('Lab Pemrograman 1')
            ->assertDontSee('Ruang Sidang Semu');

        $this->actingAs($this->mhsTi)
            ->get(route('mahasiswa.facilities.show', $this->facilityIh))
            ->assertForbidden();

        $this->actingAs($this->mhsTi)
            ->get(route('mahasiswa.availability', ['facility_id' => $this->facilityIh->id]))
            ->assertForbidden();

        $this->actingAs($this->mhsTi)
            ->get(route('mahasiswa.availability'))
            ->assertOk()
            ->assertSee('Lab Pemrograman 1')
            ->assertDontSee('Ruang Sidang Semu');
    }

    public function test_mahasiswa_cannot_book_other_prodi_facility_and_auto_sets_own_prodi_id(): void
    {
        // Coba booking ruangan milik Ilmu Hukum -> ditolak validasi
        $this->actingAs($this->mhsTi)
            ->post(route('mahasiswa.bookings.store'), [
                'facility_id' => $this->facilityIh->id,
                'jenis' => 'kelas',
                'nama_kegiatan' => 'Kelas Ilegal Lintas Prodi',
                'waktu_mulai' => now()->addDays(3)->setTime(9, 0)->format('Y-m-d\TH:i'),
                'waktu_selesai' => now()->addDays(3)->setTime(11, 0)->format('Y-m-d\TH:i'),
                'jumlah_peserta' => 20,
            ])
            ->assertSessionHasErrors('facility_id');

        // Booking ruangan milik TI (meski disisipi prodi_id IH) -> tersimpan dengan prodi_id TI
        $this->actingAs($this->mhsTi)
            ->post(route('mahasiswa.bookings.store'), [
                'prodi_id' => $this->prodiIh->id,
                'facility_id' => $this->facilityTi->id,
                'jenis' => 'kelas',
                'nama_kegiatan' => 'Kelas Pengganti TI',
                'waktu_mulai' => now()->addDays(3)->setTime(9, 0)->format('Y-m-d\TH:i'),
                'waktu_selesai' => now()->addDays(3)->setTime(11, 0)->format('Y-m-d\TH:i'),
                'jumlah_peserta' => 25,
            ])
            ->assertRedirect(route('mahasiswa.bookings.index'));

        $this->assertDatabaseHas('bookings', [
            'prodi_id' => $this->prodiTi->id,
            'user_id' => $this->mhsTi->id,
            'facility_id' => $this->facilityTi->id,
            'nama_kegiatan' => 'Kelas Pengganti TI',
        ]);
    }

    public function test_admin_verification_queue_and_actions_are_isolated_per_prodi(): void
    {
        $this->actingAs($this->adminTi)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('Seminar TI')
            ->assertDontSee('Sidang Semu FH');

        $this->actingAs($this->adminTi)
            ->post(route('admin.bookings.approve', $this->bookingIh))
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->post(route('admin.bookings.reject', $this->bookingIh), [
                'alasan_penolakan' => 'Ditolak lintas prodi',
            ])
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->patch(route('admin.bookings.complete', $this->bookingIh))
            ->assertForbidden();

        $this->actingAs($this->adminTi)
            ->get(route('bookings.surat', $this->bookingIh))
            ->assertForbidden();
    }

    public function test_mahasiswa_gets_403_on_other_prodi_booking_actions_and_pdf(): void
    {
        $this->actingAs($this->mhsTi)
            ->get(route('mahasiswa.bookings.edit', $this->bookingIh))
            ->assertForbidden();

        $this->actingAs($this->mhsTi)
            ->patch(route('mahasiswa.bookings.cancel', $this->bookingIh))
            ->assertForbidden();

        $this->actingAs($this->mhsTi)
            ->delete(route('mahasiswa.bookings.destroy', $this->bookingIh))
            ->assertForbidden();

        $this->actingAs($this->mhsTi)
            ->get(route('bookings.surat', $this->bookingIh))
            ->assertForbidden();
    }

    public function test_authorized_prodi_owner_and_admin_can_download_pdf(): void
    {
        $this->actingAs($this->mhsIh)
            ->get(route('bookings.surat', $this->bookingIh))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($this->adminIh)
            ->get(route('bookings.surat', $this->bookingIh))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
