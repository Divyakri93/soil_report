<?php

namespace Database\Seeders;

use App\Models\Crop;
use App\Models\SoilTest;
use App\Models\User;
use Illuminate\Database\Seeder;

class CropSeeder extends Seeder
{
    public function run(): void
    {
        Crop::truncate();

        $cropData = [
            ['name' => 'Wheat',     'type' => 'cereal',    'area' => 5.0,  'stage' => 'Tillering',    'days' => 120],
            ['name' => 'Rice',      'type' => 'cereal',    'area' => 3.5,  'stage' => 'Transplanting','days' => 150],
            ['name' => 'Cotton',    'type' => 'oilseed',   'area' => 4.0,  'stage' => 'Boll Formation','days' => 180],
            ['name' => 'Sugarcane', 'type' => 'cereal',    'area' => 2.5,  'stage' => 'Grand Growth', 'days' => 365],
            ['name' => 'Tomato',    'type' => 'vegetable', 'area' => 1.0,  'stage' => 'Flowering',    'days' => 90],
            ['name' => 'Potato',    'type' => 'vegetable', 'area' => 2.0,  'stage' => 'Tuber Initiation','days' => 100],
            ['name' => 'Mustard',   'type' => 'oilseed',   'area' => 3.0,  'stage' => 'Flowering',    'days' => 110],
            ['name' => 'Soybean',   'type' => 'legume',    'area' => 4.5,  'stage' => 'Pod Filling',  'days' => 100],
        ];

        $soilTests = SoilTest::all();
        $farmers = User::where('role', 'farmer')->get();

        foreach ($cropData as $i => $data) {
            $farmer = $farmers[$i % $farmers->count()];
            $soilTest = $soilTests->where('user_id', (string) $farmer->_id)->first();

            if (!$soilTest) continue;

            $plantingDate = now()->subDays(rand(10, 60));

            Crop::create([
                'user_id'         => (string) $farmer->_id,
                'soil_test_id'    => (string) $soilTest->_id,
                'crop_name'       => $data['name'],
                'crop_type'       => $data['type'],
                'field_area'      => $data['area'],
                'planting_date'   => $plantingDate->format('Y-m-d'),
                'expected_harvest'=> $plantingDate->copy()->addDays($data['days'])->format('Y-m-d'),
                'growth_stage'    => $data['stage'],
                'status'          => 'active',
            ]);
        }
    }
}
