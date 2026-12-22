<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    public const TYPE_LAB = 'lab';
    public const TYPE_KELAS = 'kelas';

    protected $fillable = [
        'code',
        'name',
        'type',
        'building',
        'capacity',
        'facilities',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_LAB ? 'Ruang Lab' : 'Ruang Kelas';
    }

    public function courseSchedules(): HasMany
    {
        return $this->hasMany(CourseSchedule::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
