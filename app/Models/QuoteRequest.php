<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'location', 'property_type', 'service_needed', 'budget_range', 'message', 'status', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
