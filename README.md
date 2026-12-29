# RuangKampus

**RuangKampus** adalah aplikasi web **SaaS Multi-Tenant Layanan Peminjaman Ruangan Kampus** skala universitas lintas program studi untuk proyek UAS mata kuliah Layanan dan Sistem Virtual (LSV), dengan **Program Studi Teknologi Informasi, Fakultas Teknik Universitas Lambung Mangkurat (FT ULM)** sebagai studi kasus dan lokasi uji coba awal (*pilot*).

## Tech Stack
- **Backend & Templating:** Laravel 12 & Blade
- **Frontend UI:** Bootstrap 5.3 & Bootstrap Icons (CDN) + tema Soft Pastel Pink (`public/css/ruangti.css`)
- **Database:** MySQL / MariaDB (Zona Waktu WITA / `Asia/Makassar`)

## Arsitektur Multi-Tenant
RuangKampus menerapkan arsitektur **shared database dengan pemisah tenant `prodi_id`**:
- Tabel master `prodis` (`id`, `nama`, `fakultas`, `kode` unik) menyimpan identitas tiap Program Studi.
- Seluruh tabel operasional (`users`, `facilities`, dan `bookings`) terhubung dengan foreign key `prodi_id` (`RESTRICT` on delete).
- Nama ruangan memakai aturan **composite unique `(prodi_id, nama)`** sehingga dua program studi berbeda dapat memiliki nama ruangan yang sama (mis. *"Ruang Rapat"* atau *"Ruang Diskusi"*), sementara duplikat pada prodi yang sama tetap ditolak.
- Seluruh query, validasi, otorisasi CRUD, deteksi bentrok jadwal, verifikasi admin, hingga pengunduhan surat PDF disaring ketat berdasarkan `prodi_id` pengguna yang login dan menolak akses lintas prodi dengan **HTTP 403 Forbidden**.

## Fitur Utama
- **Self-Service Onboarding Program Studi (`/register-prodi`):** Admin program studi baru dapat mendaftarkan prodinya beserta akun `admin_prodi` secara mandiri dalam satu transaksi atomik.
- **Registrasi Mahasiswa per Program Studi (`/register`):** Mahasiswa memilih Program Studi dari daftar prodi terdaftar dengan proteksi role server-side (`mahasiswa`).
- **Isolasi Data Penuh Antar-Prodi:** Daftar ruangan, cek ketersediaan, pengajuan peminjaman, antrean verifikasi, manajemen pengguna, dan unduh surat PDF terisolasi sepenuhnya untuk masing-masing Program Studi.
- **Alur Peminjaman & Deteksi Bentrok:** Pengajuan kelas maupun acara (wajib unggah surat permohonan PDF maks. 2 MB), validasi kapasitas & tanggal lampau, deteksi bentrok jadwal (*overlap*) dengan `lockForUpdate()`, ubah/batalkan pengajuan, serta verifikasi Admin (Setujui, Tolak dengan alasan, Tandai Selesai setelah jadwal berakhir).
- **Manajemen Master & Integritas Data:** CRUD Ruangan (ruangan berriwayat hanya dapat dinonaktifkan, bukan dihapus permanen) dan CRUD Pengguna oleh Admin Prodi.

## Prasyarat
- PHP >= 8.2
- Composer
- Git
- MySQL / MariaDB (misal melalui XAMPP / Laragon / Ubuntu VM)

## Langkah Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/NabillaPutriNugraha/ruangti-lsv.git
   cd ruangti-lsv
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin file environment**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan konfigurasi database (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=ruangkampus`, `DB_USERNAME=root`, `DB_PASSWORD=`) dan pastikan `APP_TIMEZONE=Asia/Makassar`.

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder database**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

## Akun Demo Seeder (2 Program Studi)
Kata sandi untuk seluruh akun demo bawaan `DatabaseSeeder` adalah **`password`**:

| Program Studi (Kode) | Fakultas | Peran | Email |
| :--- | :--- | :--- | :--- |
| **Program Studi Teknologi Informasi (`TI`)** *(Pilot)* | Fakultas Teknik ULM | `admin_prodi` | `admin@ti.ulm.ac.id` |
| **Program Studi Teknologi Informasi (`TI`)** *(Pilot)* | Fakultas Teknik ULM | `mahasiswa` | `mahasiswa1@mhs.ulm.ac.id` |
| **Program Studi Teknologi Informasi (`TI`)** *(Pilot)* | Fakultas Teknik ULM | `mahasiswa` | `mahasiswa2@mhs.ulm.ac.id` |
| **Program Studi Ilmu Hukum (`IH`)** | Fakultas Hukum ULM | `admin_prodi` | `admin.hukum@ulm.ac.id` |
| **Program Studi Ilmu Hukum (`IH`)** | Fakultas Hukum ULM | `mahasiswa` | `mhs.hukum@ulm.ac.id` |

## Pengujian Otomatis
Untuk memverifikasi seluruh alur inti dan isolasi multi-tenant (**25 test suite / 166 assertions** menggunakan SQLite in-memory tanpa mengubah database lokal):
```bash
php artisan test
```

## Alur Branching Tim
- `main`: branch stabil / rilis utama yang siap dideploy ke Ubuntu VM.
- `dev`: branch pengembangan utama untuk integrasi fitur tim.
