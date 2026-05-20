<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Recommendation extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'recommendations';

    protected $fillable = [
        'user_id', 'soil_test_id', 'crop_id', 'fertilizers', 'total_cost',
        'yield_improvement_estimate', 'sustainability_score', 'nutrient_gap',
        'weather_adjustment_notes', 'status', 'notes',
    ];

    protected $casts = [
        'fertilizers' => 'array',
        'nutrient_gap' => 'array',
        'total_cost' => 'float',
        'yield_improvement_estimate' => 'float',
        'sustainability_score' => 'float',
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

    public function crop()
    {
        return $this->belongsTo(Crop::class, 'crop_id');
    }
}
