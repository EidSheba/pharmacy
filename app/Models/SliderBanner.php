<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SliderBanner extends Model
{
    protected $fillable = [
        'image_path', 'title', 'subtitle', 'badge_text',
        'badge_color', 'button_text', 'button_url', 'sort_order', 'active',
    ];

    protected $casts = [
        'active'     => 'boolean',
        'sort_order' => 'integer',
    ];
}
