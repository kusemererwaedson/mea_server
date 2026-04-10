<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'hero', 'sections', 'elements', 'custom_css', 'is_active'];

    protected $casts = [
        'hero'      => 'array',
        'sections'  => 'array',
        'elements'  => 'array',
        'is_active' => 'boolean',
    ];
}
