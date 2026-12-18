# RuangTI

**RuangTI** adalah aplikasi web **Layanan Peminjaman Ruangan Program Studi Teknologi Informasi, Fakultas Teknik Universitas Lambung Mangkurat (FT ULM)** untuk proyek UAS mata kuliah Layanan dan Sistem Virtual (LSV).

## Tech Stack
- **Backend & Templating:** Laravel & Blade
- **Frontend UI:** Bootstrap 5 (CDN)
- **Database:** MySQL / MariaDB

## Prasyarat
- PHP >= 8.2
- Composer
- Git
- MySQL / MariaDB (misal melalui XAMPP / Laragon)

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
   Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env` sesuai lingkungan lokal masing-masing.

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder database**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

## Alur Branching Tim
- `main`: branch stabil / rilis utama.
- `dev`: branch pengembangan utama untuk integrasi fitur tim.
