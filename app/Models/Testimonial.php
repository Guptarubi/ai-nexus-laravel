<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'company', 'role', 'content',
        'avatar', 'rating', 'sort_order', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];
}