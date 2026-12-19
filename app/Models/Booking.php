<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'facility_id', 'jenis', 'nama_kegiatan',
        'waktu_mulai', 'waktu_selesai', 'jumlah_peserta', 'surat_path',
        'status', 'verified_by', 'verified_at', 'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /** Pemohon. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /** Admin yang memverifikasi (null jika belum diverifikasi). */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
