<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['client_name', 'role', 'location', 'image', 'quote', 'rating', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
