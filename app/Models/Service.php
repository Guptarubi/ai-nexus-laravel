<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_description', 'description',
        'icon', 'image', 'color', 'sort_order', 'is_active', 'is_featured'
    ];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean'];
}