<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name', 'role', 'bio', 'photo',
        'linkedin', 'twitter', 'github', 'sort_order', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];
}