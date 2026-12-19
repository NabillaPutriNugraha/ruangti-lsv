<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'nim_nip', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    /** Pengajuan yang dibuat user ini. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Pengajuan yang diverifikasi admin ini. */
    public function verifiedBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'verified_by');
    }
}
