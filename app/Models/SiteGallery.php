<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteGallery extends Model
{
    protected $fillable = [
        'caption',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image_path, 'assets/')
            ? asset($this->image_path)
            : asset('storage/' . ltrim($this->image_path, '/'));
    }
}
