<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'location',
        'starts_at',
        'capacity',
        'image_url',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
    ];
}
