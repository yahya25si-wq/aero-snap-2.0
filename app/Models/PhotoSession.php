<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotoSession extends Model
{
    protected $fillable = [
        'user_id', 'layout_slug', 'frame_slug', 'filter_slug', 'photo_count', 'format', 'quality',
        'file_path', 'file_size', 'width', 'height', 'meta',
    ];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
