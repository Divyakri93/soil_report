<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Recommendation;
use App\Models\SoilTest;
use App\Services\SoilTestService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private SoilTestService $soilTestService) {}

    public function farmer()
    {
        $userId = (string) Auth::id();

        $soilTestCount = SoilTest::where('user_id', $userId)->count();
        $cropCount = Crop::where('user_id', $userId)->where('status', 'active')->count();
        $recommendationCount = Recommendation::where('user_id', $userId)->count();

        $recommendations = Recommendation::where('user_id', $userId)->get();
        $avgYieldBoost = $recommendations->count() > 0
            ? round($recommendations->avg('yield_improvement_estimate'), 1) : 0;

        // Soil health distribution
        $soilTests = SoilTest::where('user_id', $userId)->get();
        $gradeDistribution = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];
        foreach ($soilTests as $test) {
            $analysis = $this->soilTestService->analyzeSoilHealth($test);
            $gradeDistribution[$analysis['grade']]++;
        }

        // NPK trends (last 6 months)
        $npkTrends = $this->getNpkTrends($userId);

        $recentSoilTests = SoilTest::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($test) {
                $analysis = $this->soilTestService->analyzeSoilHealth($test);
                $test->health_grade = $analysis['grade'];
                return $test;
            });

        $recentRecommendations = Recommendation::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->with(['crop', 'soilTest'])
            ->get();

        return view('dashboard.farmer', compact(
            'soilTestCount', 'cropCount', 'recommendationCount', 'avgYieldBoost',
            'gradeDistribution', 'npkTrends', 'recentSoilTests', 'recentRecommendations'
        ));
    }

    private function getNpkTrends(string $userId): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = Carbon::now()->subMonths($i)->format('Y-m');
        }

        $trends = ['labels' => [], 'N' => [], 'P' => [], 'K' => []];

        foreach ($months as $month) {
            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $end = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

            $tests = SoilTest::where('user_id', $userId)
                ->whereBetween('test_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->get();

            $trends['labels'][] = Carbon::createFromFormat('Y-m', $month)->format('M Y');
            $trends['N'][] = $tests->count() > 0 ? round($tests->avg('nitrogen'), 1) : null;
            $trends['P'][] = $tests->count() > 0 ? round($tests->avg('phosphorus'), 1) : null;
            $trends['K'][] = $tests->count() > 0 ? round($tests->avg('potassium'), 1) : null;
        }

        return $trends;
    }
}
