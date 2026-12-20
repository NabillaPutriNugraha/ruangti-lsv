<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel 9 proposal UTS
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->restrictOnDelete();
            $table->enum('jenis', ['kelas', 'acara']);
            $table->string('nama_kegiatan', 150);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->unsignedSmallInteger('jumlah_peserta')->nullable();
            $table->string('surat_path')->nullable(); // wajib untuk acara, divalidasi di aplikasi
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'dibatalkan', 'selesai'])
                ->default('diajukan');
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('verified_at')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();

            // Mempercepat cek ketersediaan dan bentrok
            $table->index(['facility_id', 'waktu_mulai', 'waktu_selesai'], 'bookings_jadwal_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
