<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'category', 'image', 'gallery', 'excerpt', 'description', 'meta_title', 'meta_description', 'is_featured', 'is_active', 'sort_order'];

    protected $casts = ['gallery' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
}
