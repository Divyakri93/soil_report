<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Fertilizer extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'fertilizers';

    protected $fillable = [
        'name', 'type', 'composition', 'suitable_crops', 'application_method',
        'price_per_kg', 'description', 'is_available',
    ];

    protected $casts = [
        'composition' => 'array',
        'suitable_crops' => 'array',
        'price_per_kg' => 'float',
        'is_available' => 'boolean',
    ];

    protected $attributes = [
        'is_available' => true,
    ];
}
