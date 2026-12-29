<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';

    public const ROLE_ADMIN = 'admin_prodi';

    public const ROLES = [self::ROLE_MAHASISWA, self::ROLE_ADMIN];

    protected $fillable = ['prodi_id', 'name', 'nim_nip', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    /** Program studi (tenant) tempat user terdaftar. */
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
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

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Akun yang punya riwayat pengajuan/verifikasi tidak boleh dihapus (FK RESTRICT). */
    public function hasHistory(): bool
    {
        return $this->bookings()->exists() || $this->verifiedBookings()->exists();
    }
}
