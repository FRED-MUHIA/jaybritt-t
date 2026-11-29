<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'slug', 'icon', 'image', 'excerpt', 'description', 'meta_title', 'meta_description', 'is_featured', 'is_active', 'sort_order'];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];
}
