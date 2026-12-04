<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomPostImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_post_id',
        'image_path',
        'is_primary',
        'caption',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function roomPost(): BelongsTo
    {
        return $this->belongsTo(RoomPost::class, 'room_post_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
