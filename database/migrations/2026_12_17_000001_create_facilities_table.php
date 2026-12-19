<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel 8 proposal UTS
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('lokasi', 100);
            $table->unsignedSmallInteger('kapasitas'); // > 0 divalidasi di aplikasi
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
