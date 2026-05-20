<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Fertilizer;
use App\Models\Recommendation;
use App\Models\SoilTest;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'farmer')->count();
        $totalSoilTests = SoilTest::count();
        $totalRecommendations = Recommendation::count();
        $totalFertilizers = Fertilizer::count();

        // User growth last 30 days
        $userGrowth = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $userGrowth['labels'][] = Carbon::now()->subDays($i)->format('M d');
            $userGrowth['data'][] = User::whereDate('created_at', $date)->count();
        }

        // Top fertilizers by recommendation count
        $allRecs = Recommendation::all();
        $fertilizerCounts = [];
        foreach ($allRecs as $rec) {
            foreach ($rec->fertilizers ?? [] as $f) {
                $name = $f['name'];
                $fertilizerCounts[$name] = ($fertilizerCounts[$name] ?? 0) + 1;
            }
        }
        arsort($fertilizerCounts);
        $topFertilizers = array_slice($fertilizerCounts, 0, 8, true);

        $recentUsers = User::where('role', 'farmer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentRecommendations = Recommendation::orderBy('created_at', 'desc')
            ->limit(5)
            ->with(['user', 'crop'])
            ->get();

        // Top farmers by recommendation count
        $topFarmers = User::where('role', 'farmer')->get()->map(function ($user) {
            $user->rec_count = Recommendation::where('user_id', (string) $user->_id)->count();
            return $user;
        })->sortByDesc('rec_count')->take(5)->values();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSoilTests', 'totalRecommendations', 'totalFertilizers',
            'userGrowth', 'topFertilizers', 'recentUsers', 'recentRecommendations', 'topFarmers'
        ));
    }
}
