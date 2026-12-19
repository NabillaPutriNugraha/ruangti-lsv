<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = ['nama', 'lokasi', 'kapasitas', 'deskripsi', 'status'];

    /** Seluruh riwayat pengajuan untuk ruangan ini. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
