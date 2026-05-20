<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Crop extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'crops';

    protected $fillable = [
        'user_id', 'soil_test_id', 'crop_name', 'crop_type', 'growth_stage',
        'field_area', 'planting_date', 'expected_harvest', 'status',
    ];

    protected $casts = [
        'field_area' => 'float',
        'planting_date' => 'date',
        'expected_harvest' => 'date',
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function soilTest()
    {
        return $this->belongsTo(SoilTest::class, 'soil_test_id');
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'crop_id');
    }
}
