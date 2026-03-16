<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'badge_text', 'headline', 'headline_highlight', 'subheadline',
        'cta_primary_text', 'cta_primary_url', 'cta_secondary_text',
        'cta_secondary_url', 'image', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];
}