<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'category', 'image_path', 'is_featured', 'sort_order'];

    protected $casts = [
        'is_featured' => 'boolean',
    ];
}
