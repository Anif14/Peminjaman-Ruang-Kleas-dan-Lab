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

    public const ROLE_AKADEMIK = 'akademik';
    public const ROLE_SARPRAS = 'sarpras';
    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_DOSEN = 'dosen';

    protected $fillable = [
        'name',
        'username',
        'email',
        'nim',
        'nidn_nip',
        'role',
        'department',
        'phone',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isAdminPanel(): bool
    {
        return in_array($this->role, [self::ROLE_AKADEMIK, self::ROLE_SARPRAS], true);
    }

    public function isBorrower(): bool
    {
        return in_array($this->role, [self::ROLE_MAHASISWA, self::ROLE_DOSEN], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_AKADEMIK => 'Bagian Akademik',
            self::ROLE_SARPRAS => 'Admin Sarpras',
            self::ROLE_MAHASISWA => 'Mahasiswa',
            self::ROLE_DOSEN => 'Dosen',
            default => ucfirst((string) $this->role),
        };
    }

    public function identityLabel(): string
    {
        return match ($this->role) {
            self::ROLE_MAHASISWA => 'NIM',
            self::ROLE_DOSEN => 'NIDN / NIP',
            default => 'NIP / Username',
        };
    }

    public function identityValue(): string
    {
        if ($this->role === self::ROLE_MAHASISWA) {
            return $this->nim ?: $this->username;
        }

        return $this->nidn_nip ?: $this->username;
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest();
    }
}
