<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'image_url',
        'caption',
        'order_no',
    ];

    protected function casts(): array
    {
        return [
            'order_no' => 'integer',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function imageUrl(): string
    {
        $imageUrl = trim($this->image_url);

        if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return $imageUrl;
        }

        return str_starts_with($imageUrl, 'assets/') || str_starts_with($imageUrl, 'storage/')
            ? asset($imageUrl)
            : asset('storage/' . ltrim($imageUrl, '/'));
    }
}