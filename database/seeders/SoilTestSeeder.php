<?php

namespace Database\Seeders;

use App\Models\SoilTest;
use App\Models\User;
use Illuminate\Database\Seeder;

class SoilTestSeeder extends Seeder
{
    public function run(): void
    {
        SoilTest::truncate();

        $farmers = User::where('role', 'farmer')->get();

        $soilData = [
            ['field_name' => 'North Field', 'ph' => 6.5, 'n' => 180, 'p' => 45, 'k' => 200, 'om' => 2.5, 'mc' => 35, 'lat' => 30.9010, 'lng' => 75.8573, 'address' => 'Ludhiana, Punjab'],
            ['field_name' => 'South Field', 'ph' => 5.8, 'n' => 120, 'p' => 22, 'k' => 150, 'om' => 1.8, 'mc' => 28, 'lat' => 31.6340, 'lng' => 74.8723, 'address' => 'Amritsar, Punjab'],
            ['field_name' => 'East Plot',   'ph' => 7.2, 'n' => 300, 'p' => 65, 'k' => 380, 'om' => 3.2, 'mc' => 42, 'lat' => 29.6857, 'lng' => 76.9905, 'address' => 'Karnal, Haryana'],
            ['field_name' => 'West Farm',   'ph' => 6.8, 'n' => 95,  'p' => 18, 'k' => 130, 'om' => 1.2, 'mc' => 22, 'lat' => 27.1767, 'lng' => 78.0081, 'address' => 'Agra, UP'],
            ['field_name' => 'Main Field',  'ph' => 7.5, 'n' => 250, 'p' => 55, 'k' => 290, 'om' => 2.8, 'mc' => 38, 'lat' => 26.8467, 'lng' => 80.9462, 'address' => 'Lucknow, UP'],
            ['field_name' => 'Paddy Field', 'ph' => 6.2, 'n' => 140, 'p' => 30, 'k' => 170, 'om' => 2.0, 'mc' => 55, 'lat' => 30.9010, 'lng' => 75.8573, 'address' => 'Ludhiana, Punjab'],
            ['field_name' => 'Wheat Block', 'ph' => 7.0, 'n' => 200, 'p' => 50, 'k' => 220, 'om' => 2.3, 'mc' => 32, 'lat' => 31.6340, 'lng' => 74.8723, 'address' => 'Amritsar, Punjab'],
            ['field_name' => 'Cotton Farm', 'ph' => 5.5, 'n' => 80,  'p' => 15, 'k' => 100, 'om' => 0.9, 'mc' => 18, 'lat' => 29.6857, 'lng' => 76.9905, 'address' => 'Karnal, Haryana'],
            ['field_name' => 'Vegetable Plot', 'ph' => 6.7, 'n' => 160, 'p' => 40, 'k' => 180, 'om' => 3.5, 'mc' => 45, 'lat' => 27.1767, 'lng' => 78.0081, 'address' => 'Agra, UP'],
            ['field_name' => 'Sugarcane Field', 'ph' => 7.3, 'n' => 220, 'p' => 60, 'k' => 310, 'om' => 2.1, 'mc' => 40, 'lat' => 26.8467, 'lng' => 80.9462, 'address' => 'Lucknow, UP'],
        ];

        foreach ($soilData as $i => $data) {
            $farmer = $farmers[$i % $farmers->count()];
            SoilTest::create([
                'user_id'          => (string) $farmer->_id,
                'field_name'       => $data['field_name'],
                'location'         => ['lat' => $data['lat'], 'lng' => $data['lng'], 'address' => $data['address']],
                'ph_level'         => $data['ph'],
                'nitrogen'         => $data['n'],
                'phosphorus'       => $data['p'],
                'potassium'        => $data['k'],
                'organic_matter'   => $data['om'],
                'moisture_content' => $data['mc'],
                'test_date'        => now()->subDays(rand(1, 60))->format('Y-m-d'),
                'notes'            => 'Seeded test data for ' . $data['field_name'],
            ]);
        }
    }
}
