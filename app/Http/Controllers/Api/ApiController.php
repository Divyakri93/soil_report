<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Crop;
use App\Models\Fertilizer;
use App\Models\Notification;
use App\Models\Recommendation;
use App\Models\SoilTest;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    public function __construct(private WeatherService $weatherService) {}

    public function soilTests()
    {
        $tests = SoilTest::where('user_id', (string) Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tests);
    }

    public function crops()
    {
        $crops = Crop::where('user_id', (string) Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($crops);
    }

    public function fertilizers()
    {
        return response()->json(Fertilizer::where('is_available', true)->get());
    }

    public function recommendation(string $id)
    {
        $rec = Recommendation::where('_id', $id)
            ->where('user_id', (string) Auth::id())
            ->with(['crop', 'soilTest'])
            ->firstOrFail();

        return response()->json($rec);
    }

    public function weather(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $weather = $this->weatherService->getCurrentWeather($request->lat, $request->lng);
        $forecast = $this->weatherService->getForecast($request->lat, $request->lng);

        return response()->json(['current' => $weather, 'forecast' => $forecast]);
    }

    public function dashboardStats()
    {
        $userId = (string) Auth::id();

        return response()->json([
            'soil_tests'      => SoilTest::where('user_id', $userId)->count(),
            'crops'           => Crop::where('user_id', $userId)->count(),
            'recommendations' => Recommendation::where('user_id', $userId)->count(),
        ]);
    }

    public function unreadNotificationsCount()
    {
        $count = Notification::where('user_id', (string) Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
