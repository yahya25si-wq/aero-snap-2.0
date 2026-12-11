<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


/** Studio catalog item. Tier decides which plans can use it. */
class PhotoFilter extends Model
{
    
    protected $table = 'photo_filters';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['config' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
