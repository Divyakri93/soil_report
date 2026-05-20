<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class SoilTest extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'soil_tests';

    protected $fillable = [
        'user_id', 'field_name', 'location', 'ph_level', 'nitrogen',
        'phosphorus', 'potassium', 'organic_matter', 'moisture_content',
        'test_date', 'notes',
    ];

    protected $casts = [
        'ph_level' => 'float',
        'nitrogen' => 'float',
        'phosphorus' => 'float',
        'potassium' => 'float',
        'organic_matter' => 'float',
        'moisture_content' => 'float',
        'location' => 'array',
        'test_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'soil_test_id');
    }

    public function crops()
    {
        return $this->hasMany(Crop::class, 'soil_test_id');
    }
}
