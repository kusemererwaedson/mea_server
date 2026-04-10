<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'route_path', 'title', 'description',
        'keywords', 'og_image', 'og_type', 'canonical', 'schema_json',
    ];

    protected $casts = ['schema_json' => 'array'];
}
