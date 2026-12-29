<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Facility extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NONAKTIF = 'nonaktif';

    protected $fillable = ['prodi_id', 'nama', 'lokasi', 'kapasitas', 'deskripsi', 'status'];

    protected function casts(): array
    {
        return ['kapasitas' => 'integer'];
    }

    /** Program studi (tenant) pemilik ruangan. */
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    /** Seluruh riwayat pengajuan untuk ruangan ini. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /**
     * FR-05: jadwal terpakai (status disetujui) yang beririsan dengan tanggal terpilih.
     * Pakai rumus bentrok yang sama: mulai < akhir_hari DAN selesai > awal_hari.
     */
    public function jadwalTerpakai(CarbonInterface $tanggal): Collection
    {
        $awal = $tanggal->copy()->startOfDay();
        $akhir = $awal->copy()->addDay();

        return $this->bookings()
            ->where('status', Booking::STATUS_DISETUJUI)
            ->where('waktu_mulai', '<', $akhir)
            ->where('waktu_selesai', '>', $awal)
            ->orderBy('waktu_mulai')
            ->get(['id', 'nama_kegiatan', 'jenis', 'waktu_mulai', 'waktu_selesai']);
    }
}
