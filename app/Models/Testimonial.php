<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['user_id', 'name', 'quote', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
