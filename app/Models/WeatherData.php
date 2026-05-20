<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class WeatherData extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'weather_data';

    protected $fillable = [
        'location', 'temperature', 'humidity', 'rainfall', 'wind_speed',
        'forecast', 'recorded_at',
    ];

    protected $casts = [
        'location' => 'array',
        'forecast' => 'array',
        'temperature' => 'float',
        'humidity' => 'float',
        'rainfall' => 'float',
        'wind_speed' => 'float',
        'recorded_at' => 'datetime',
    ];
}
