<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_category_id',
        'name',
        'code',
        'capacity_min',
        'capacity_max',
        'base_price',
        'size_sqm',
        'description',
        'thumbnail',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity_min' => 'integer',
            'capacity_max' => 'integer',
            'base_price' => 'integer',
            'size_sqm' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(RoomCategory::class, 'room_category_id');
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'facility_room');
    }

    public function packages(): HasManyThrough
    {
        // Packages belong to a room category, so resolve them through that relationship.
        return $this->hasManyThrough(
            Package::class,
            RoomCategory::class,
            'id',               // Foreign key on RoomCategory table
            'room_category_id', // Foreign key on Package table
            'room_category_id', // Local key on Room table
            'id'                // Local key on RoomCategory table
        )->where('packages.is_active', 1);
    }

    public function scheduleBlocks(): HasMany
    {
        return $this->hasMany(ScheduleBlock::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('order_no');
    }

    public function publishedReviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Booking::class)
            ->where('reviews.is_published', true);
    }

    public function thumbnailUrl(): string
    {
        $thumbnail = trim((string) $this->thumbnail);

        if ($thumbnail && filter_var($thumbnail, FILTER_VALIDATE_URL)) {
            return $thumbnail;
        }

        if ($thumbnail && $thumbnail !== 'assets/hero.jpeg') {
            return str_starts_with($thumbnail, 'assets/') || str_starts_with($thumbnail, 'storage/')
                ? asset($thumbnail)
                : asset('storage/' . ltrim($thumbnail, '/'));
        }

        return $this->defaultGalleryImages()[0];
    }

    public function galleryImageUrls(): array
    {
        $storedImages = $this->galleries
            ->map(fn (Gallery $gallery) => $gallery->imageUrl())
            ->filter()
            ->all();

        return array_slice(array_values(array_unique(array_merge(
            $storedImages,
            $this->defaultGalleryImages()
        ))), 0, 4);
    }

    private function defaultGalleryImages(): array
    {
        return match ($this->category?->slug) {
            'guest-house' => [
                'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1200&q=85',
            ],
            'meeting-room' => [
                'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85',
            ],
            default => [
                'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1759477274116-e3cb02d2b9d8?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
            ],
        };
    }

    public function getSchemeValue(): string
    {
        return $this->category ? $this->category->getSchemeValue() : 'per_event';
    }

    public function isGuestHouse(): bool
    {
        return $this->category ? $this->category->isGuestHouse() : false;
    }

    public function isMeetingRoom(): bool
    {
        return $this->category ? $this->category->isMeetingRoom() : false;
    }

    public function isEventHall(): bool
    {
        return $this->category ? $this->category->isEventHall() : false;
    }
}