<?php

namespace App\Services;

use App\Models\Crop;
use App\Models\Fertilizer;
use App\Models\Recommendation;
use App\Models\SoilTest;

class RecommendationService
{
    public function __construct(
        private CropService $cropService,
        private WeatherService $weatherService,
        private NotificationService $notificationService
    ) {}

    public function generateRecommendation(string $soilTestId, string $cropId): Recommendation
    {
        $soilTest = SoilTest::findOrFail($soilTestId);
        $crop = Crop::findOrFail($cropId);

        $location = $soilTest->location;
        $lat = $location['lat'] ?? 30.7333;
        $lng = $location['lng'] ?? 76.7794;

        $weather = $this->weatherService->getCurrentWeather($lat, $lng);
        $forecast = $this->weatherService->getForecast($lat, $lng);

        $gapData = $this->cropService->calculateNutrientGap($soilTest, $crop);
        $gaps = ['N' => $gapData['N'], 'P' => $gapData['P'], 'K' => $gapData['K']];

        // Weather adjustments
        $weatherNotes = [];
        $rainfallForecast = collect($forecast)->sum('rainfall');
        $maxTemp = collect($forecast)->max('max_temp') ?? $weather['temperature'] ?? 25;

        $nAdjustment = 1.0;
        $kAdjustment = 1.0;

        if ($rainfallForecast > 50) {
            $nAdjustment = 0.85;
            $weatherNotes[] = 'Rainfall >50mm forecast: Nitrogen reduced by 15% to prevent leaching.';
        }
        if ($maxTemp > 35) {
            $kAdjustment = 1.10;
            $weatherNotes[] = 'Temperature >35°C forecast: Potassium increased by 10% for heat stress tolerance.';
        }

        $gaps['N'] = $gaps['N'] * $nAdjustment;
        $gaps['K'] = $gaps['K'] * $kAdjustment;

        $fertilizerRecommendations = [];
        $totalCost = 0;
        $sustainabilityPoints = 0;
        $fertilizerCount = 0;

        $nutrientMap = [
            'N' => ['field' => 'nitrogen_pct', 'types' => ['bio', 'organic', 'chemical']],
            'P' => ['field' => 'phosphorus_pct', 'types' => ['bio', 'organic', 'chemical']],
            'K' => ['field' => 'potassium_pct', 'types' => ['bio', 'organic', 'chemical']],
        ];

        foreach ($gaps as $nutrient => $deficit) {
            if ($deficit <= 0) continue;

            $map = $nutrientMap[$nutrient];
            $field = $map['field'];
            $cropName = strtolower($crop->crop_name);

            $fertilizer = null;
            foreach ($map['types'] as $type) {
                $fertilizer = Fertilizer::where('type', $type)
                    ->where('is_available', true)
                    ->where(function ($q) use ($cropName) {
                        $q->where('suitable_crops', 'all crops')
                          ->orWhere('suitable_crops', $cropName);
                    })
                    ->whereRaw(['composition.' . $field => ['$gt' => 0]])
                    ->first();

                if ($fertilizer) break;
            }

            if (!$fertilizer) {
                $fertilizer = Fertilizer::where('is_available', true)
                    ->whereRaw(['composition.' . $field => ['$gt' => 0]])
                    ->first();
            }

            if (!$fertilizer) continue;

            $nutrientPct = $fertilizer->composition[$field] ?? 1;
            $quantityKgHa = ($deficit / ($nutrientPct / 100));
            $quantityKg = round($quantityKgHa * $crop->field_area, 2);
            $cost = round($quantityKg * $fertilizer->price_per_kg, 2);

            $schedule = $this->buildApplicationSchedule($nutrient, $quantityKg, $crop->planting_date);

            $fertilizerRecommendations[] = [
                'fertilizer_id' => (string) $fertilizer->_id,
                'name' => $fertilizer->name,
                'type' => $fertilizer->type,
                'nutrient' => $nutrient,
                'quantity_kg' => $quantityKg,
                'cost' => $cost,
                'application_schedule' => $schedule,
                'application_method' => $fertilizer->application_method,
            ];

            $totalCost += $cost;
            $sustainabilityPoints += match($fertilizer->type) {
                'bio' => 10,
                'organic' => 10,
                default => 3,
            };
            $fertilizerCount++;
        }

        $sustainabilityScore = min(100, $sustainabilityPoints + $this->calculateDeficitCorrectionScore($gapData));

        $requirements = $gapData['requirements'];
        $totalRequired = $requirements['N'] + $requirements['P'] + $requirements['K'];
        $totalDeficit = $gapData['N'] + $gapData['P'] + $gapData['K'];
        $correctionRatio = $totalRequired > 0 ? (($totalRequired - $totalDeficit) / $totalRequired) : 1;
        $yieldImprovement = round(min(40, $correctionRatio * 40), 1);

        $recommendation = Recommendation::create([
            'user_id' => (string) $crop->user_id,
            'soil_test_id' => $soilTestId,
            'crop_id' => $cropId,
            'fertilizers' => $fertilizerRecommendations,
            'total_cost' => round($totalCost, 2),
            'yield_improvement_estimate' => $yieldImprovement,
            'sustainability_score' => round($sustainabilityScore, 1),
            'nutrient_gap' => $gaps,
            'weather_adjustment_notes' => implode(' ', $weatherNotes),
            'status' => 'active',
            'notes' => '',
        ]);

        $this->notificationService->createNotification(
            (string) $crop->user_id,
            'recommendation',
            'Fertilizer Recommendation Ready',
            "Your fertilizer recommendation for {$crop->crop_name} is ready. Estimated yield boost: +{$yieldImprovement}%",
            ['recommendation_id' => (string) $recommendation->_id]
        );

        return $recommendation;
    }

    private function buildApplicationSchedule(string $nutrient, float $totalQty, $plantingDate): array
    {
        $planting = $plantingDate instanceof \Carbon\Carbon ? $plantingDate : \Carbon\Carbon::parse($plantingDate);

        $schedule = [];

        if ($nutrient === 'N') {
            $schedule[] = [
                'stage' => 'Pre-Sowing',
                'timing' => $planting->copy()->subWeeks(2)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.30, 2),
                'notes' => '30% N as basal dose',
            ];
            $schedule[] = [
                'stage' => 'Top-Dressing 1',
                'timing' => $planting->copy()->addWeeks(4)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.50, 2),
                'notes' => '50% N at tillering/vegetative stage',
            ];
            $schedule[] = [
                'stage' => 'Top-Dressing 2',
                'timing' => $planting->copy()->addWeeks(8)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.20, 2),
                'notes' => '20% N at flowering stage',
            ];
        } elseif ($nutrient === 'P') {
            $schedule[] = [
                'stage' => 'Pre-Sowing',
                'timing' => $planting->copy()->subWeeks(2)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.50, 2),
                'notes' => '50% P as basal dose',
            ];
            $schedule[] = [
                'stage' => 'Top-Dressing 2',
                'timing' => $planting->copy()->addWeeks(8)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.50, 2),
                'notes' => '50% P at grain filling stage',
            ];
        } else {
            $schedule[] = [
                'stage' => 'Pre-Sowing',
                'timing' => $planting->copy()->subWeeks(2)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.50, 2),
                'notes' => '50% K as basal dose',
            ];
            $schedule[] = [
                'stage' => 'Top-Dressing 2',
                'timing' => $planting->copy()->addWeeks(8)->format('Y-m-d'),
                'quantity_kg' => round($totalQty * 0.50, 2),
                'notes' => '50% K at grain filling stage',
            ];
        }

        return $schedule;
    }

    private function calculateDeficitCorrectionScore(array $gapData): float
    {
        $req = $gapData['requirements'];
        $total = $req['N'] + $req['P'] + $req['K'];
        if ($total === 0) return 30;

        $available = $gapData['available'];
        $covered = min($available['N'], $req['N']) + min($available['P'], $req['P']) + min($available['K'], $req['K']);

        return round(($covered / $total) * 30, 1);
    }
}
