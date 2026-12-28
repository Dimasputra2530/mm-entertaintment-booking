<?php

namespace App\Models;

use App\Enums\BookingScheme;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'scheme',
        'description',
        'icon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'scheme' => BookingScheme::class,
            'is_active' => 'boolean',
        ];
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function getSchemeValue(): string
    {
        return $this->scheme instanceof BookingScheme ? $this->scheme->value : (string) $this->scheme;
    }

    public function isGuestHouse(): bool
    {
        return $this->getSchemeValue() === 'per_night' || in_array($this->slug, ['guesthouse', 'guest-house']);
    }

    public function isMeetingRoom(): bool
    {
        return $this->getSchemeValue() === 'per_hour_block' || in_array($this->slug, ['meeting', 'meeting-room']);
    }

    public function isEventHall(): bool
    {
        return $this->getSchemeValue() === 'per_event' || in_array($this->slug, ['hall', 'event-hall', 'function-hall']);
    }
}