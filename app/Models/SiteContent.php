<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillable = [
        'section',
        'title',
        'description',
        'image_path',
        'data',
    ];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function imageUrl(): ?string
    {
        return $this->image_path
            ? asset('storage/' . ltrim($this->image_path, '/'))
            : null;
    }
}
