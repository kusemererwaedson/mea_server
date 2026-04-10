<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'original_name', 'filename', 'path',
        'url', 'mime_type', 'size', 'collection',
    ];
}
