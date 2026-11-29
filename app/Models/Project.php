<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title', 'slug', 'location', 'property_type', 'image', 'gallery', 'excerpt', 'description', 'meta_title', 'meta_description', 'is_featured', 'is_active', 'completed_at'];

    protected $casts = ['gallery' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'completed_at' => 'date'];
}
