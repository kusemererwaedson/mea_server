<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'author', 'excerpt',
        'content', 'featured_image', 'tags', 'status',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
