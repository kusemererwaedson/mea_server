<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image', 'sort_order', 'active'];

    protected $casts = ['active' => 'boolean'];
}
