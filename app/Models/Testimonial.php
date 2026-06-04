<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'organization',
        'message',
        'rating',
        'image_path',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
