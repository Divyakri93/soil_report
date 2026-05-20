<?php

namespace App\Services;

use App\Models\Crop;
use App\Models\SoilTest;

class CropService
{
    private array $nutrientRequirements = [
        'wheat'     => ['N' => 120, 'P' => 60,  'K' => 40],
        'rice'      => ['N' => 100, 'P' => 50,  'K' => 50],
        'corn'      => ['N' => 150, 'P' => 75,  'K' => 60],
        'cotton'    => ['N' => 120, 'P' => 60,  'K' => 60],
        'sugarcane' => ['N' => 250, 'P' => 85,  'K' => 125],
        'tomato'    => ['N' => 180, 'P' => 80,  'K' => 180],
        'potato'    => ['N' => 150, 'P' => 100, 'K' => 200],
        'mustard'   => ['N' => 80,  'P' => 40,  'K' => 30],
        'soybean'   => ['N' => 30,  'P' => 60,  'K' => 40],
        'onion'     => ['N' => 100, 'P' => 50,  'K' => 100],
    ];

    public function getCropNutrientRequirements(string $cropName): array
    {
        $key = strtolower(trim($cropName));
        return $this->nutrientRequirements[$key] ?? ['N' => 100, 'P' => 50, 'K' => 50];
    }

    public function calculateNutrientGap(SoilTest $soilTest, Crop $crop): array
    {
        $requirements = $this->getCropNutrientRequirements($crop->crop_name);

        return [
            'N' => max(0, $requirements['N'] - $soilTest->nitrogen),
            'P' => max(0, $requirements['P'] - $soilTest->phosphorus),
            'K' => max(0, $requirements['K'] - $soilTest->potassium),
            'requirements' => $requirements,
            'available' => [
                'N' => $soilTest->nitrogen,
                'P' => $soilTest->phosphorus,
                'K' => $soilTest->potassium,
            ],
        ];
    }

    public function getAllCropNames(): array
    {
        return array_keys($this->nutrientRequirements);
    }
}
