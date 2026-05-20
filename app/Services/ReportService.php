<?php

namespace App\Services;

use App\Models\Recommendation;
use App\Models\Report;
use App\Models\SoilTest;
use Illuminate\Support\Facades\Auth;

class ReportService
{
    public function __construct(private SoilTestService $soilTestService) {}

    public function generateSoilHealthReport(string $userId, array $dateRange): Report
    {
        $query = SoilTest::where('user_id', $userId);
        if (!empty($dateRange['from'])) {
            $query->where('test_date', '>=', $dateRange['from']);
        }
        if (!empty($dateRange['to'])) {
            $query->where('test_date', '<=', $dateRange['to']);
        }

        $soilTests = $query->get();
        $grades = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];
        $avgPh = 0;
        $avgN = 0;
        $avgP = 0;
        $avgK = 0;

        foreach ($soilTests as $test) {
            $analysis = $this->soilTestService->analyzeSoilHealth($test);
            $grades[$analysis['grade']]++;
            $avgPh += $test->ph_level;
            $avgN += $test->nitrogen;
            $avgP += $test->phosphorus;
            $avgK += $test->potassium;
        }

        $count = $soilTests->count();
        $data = [
            'total_tests' => $count,
            'grade_distribution' => $grades,
            'averages' => $count > 0 ? [
                'ph' => round($avgPh / $count, 2),
                'nitrogen' => round($avgN / $count, 2),
                'phosphorus' => round($avgP / $count, 2),
                'potassium' => round($avgK / $count, 2),
            ] : ['ph' => 0, 'nitrogen' => 0, 'phosphorus' => 0, 'potassium' => 0],
            'tests' => $soilTests->map(fn($t) => [
                'field_name' => $t->field_name,
                'test_date' => $t->test_date?->format('Y-m-d'),
                'ph_level' => $t->ph_level,
                'nitrogen' => $t->nitrogen,
                'phosphorus' => $t->phosphorus,
                'potassium' => $t->potassium,
                'grade' => $this->soilTestService->analyzeSoilHealth($t)['grade'],
            ])->toArray(),
        ];

        return Report::create([
            'user_id' => $userId,
            'type' => 'soil_health',
            'date_range' => $dateRange,
            'data' => $data,
            'generated_at' => now(),
        ]);
    }

    public function generateFertilizerUsageReport(string $userId, array $dateRange): Report
    {
        $query = Recommendation::where('user_id', $userId);
        if (!empty($dateRange['from'])) {
            $query->where('created_at', '>=', $dateRange['from']);
        }
        if (!empty($dateRange['to'])) {
            $query->where('created_at', '<=', $dateRange['to']);
        }

        $recommendations = $query->get();
        $fertilizerUsage = [];
        $totalCost = 0;

        foreach ($recommendations as $rec) {
            $totalCost += $rec->total_cost;
            foreach ($rec->fertilizers ?? [] as $f) {
                $name = $f['name'];
                if (!isset($fertilizerUsage[$name])) {
                    $fertilizerUsage[$name] = ['name' => $name, 'type' => $f['type'], 'total_qty' => 0, 'total_cost' => 0];
                }
                $fertilizerUsage[$name]['total_qty'] += $f['quantity_kg'];
                $fertilizerUsage[$name]['total_cost'] += $f['cost'];
            }
        }

        $data = [
            'total_recommendations' => $recommendations->count(),
            'total_cost' => round($totalCost, 2),
            'fertilizer_usage' => array_values($fertilizerUsage),
            'avg_sustainability_score' => $recommendations->count() > 0
                ? round($recommendations->avg('sustainability_score'), 1) : 0,
        ];

        return Report::create([
            'user_id' => $userId,
            'type' => 'fertilizer_usage',
            'date_range' => $dateRange,
            'data' => $data,
            'generated_at' => now(),
        ]);
    }

    public function generateYieldImprovementReport(string $userId, array $dateRange): Report
    {
        $query = Recommendation::where('user_id', $userId);
        if (!empty($dateRange['from'])) {
            $query->where('created_at', '>=', $dateRange['from']);
        }
        if (!empty($dateRange['to'])) {
            $query->where('created_at', '<=', $dateRange['to']);
        }

        $recommendations = $query->with('crop')->get();
        $cropYields = [];

        foreach ($recommendations as $rec) {
            $cropName = $rec->crop?->crop_name ?? 'Unknown';
            if (!isset($cropYields[$cropName])) {
                $cropYields[$cropName] = ['crop' => $cropName, 'estimates' => [], 'count' => 0];
            }
            $cropYields[$cropName]['estimates'][] = $rec->yield_improvement_estimate;
            $cropYields[$cropName]['count']++;
        }

        foreach ($cropYields as &$cy) {
            $cy['avg_yield_improvement'] = round(array_sum($cy['estimates']) / count($cy['estimates']), 1);
        }

        $data = [
            'total_recommendations' => $recommendations->count(),
            'avg_yield_improvement' => $recommendations->count() > 0
                ? round($recommendations->avg('yield_improvement_estimate'), 1) : 0,
            'crop_yields' => array_values($cropYields),
        ];

        return Report::create([
            'user_id' => $userId,
            'type' => 'yield_improvement',
            'date_range' => $dateRange,
            'data' => $data,
            'generated_at' => now(),
        ]);
    }
}
