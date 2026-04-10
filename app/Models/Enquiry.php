<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email',
        'phone', 'subject', 'message', 'is_read', 'ip_address',
    ];

    protected $casts = ['is_read' => 'boolean'];
}
