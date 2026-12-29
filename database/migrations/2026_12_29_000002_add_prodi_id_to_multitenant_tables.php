<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('prodi_id')
                ->after('id')
                ->constrained('prodis')
                ->restrictOnDelete();
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->foreignId('prodi_id')
                ->after('id')
                ->constrained('prodis')
                ->restrictOnDelete();

            $table->dropUnique('facilities_nama_unique');
            $table->unique(['prodi_id', 'nama'], 'facilities_prodi_nama_unique');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('prodi_id')
                ->after('id')
                ->constrained('prodis')
                ->restrictOnDelete();

            $table->index(
                ['prodi_id', 'facility_id', 'waktu_mulai', 'waktu_selesai'],
                'bookings_prodi_jadwal_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('bookings_prodi_jadwal_index');
            $table->dropConstrainedForeignId('prodi_id');
        });

        Schema::table('facilities', function (Blueprint $table) {
            $table->dropUnique('facilities_prodi_nama_unique');
            $table->dropConstrainedForeignId('prodi_id');
            $table->unique('nama', 'facilities_nama_unique');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prodi_id');
        });
    }
};
