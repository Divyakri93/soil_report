<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeatherController extends Controller
{
    public function __construct(private WeatherService $weatherService) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $lat = $request->get('lat', 30.7333);
        $lng = $request->get('lng', 76.7794);

        if ($request->filled('lat') && $request->filled('lng')) {
            $lat = (float) $request->lat;
            $lng = (float) $request->lng;
        }

        $weather = $this->weatherService->getCurrentWeather($lat, $lng);
        $forecast = $this->weatherService->getForecast($lat, $lng);
        $farmingAdvice = $this->weatherService->getFarmingAdvice($weather);

        $activeRecommendations = Recommendation::where('user_id', (string) Auth::id())
            ->where('status', 'active')
            ->with('crop')
            ->limit(3)
            ->get();

        return view('weather.index', compact('weather', 'forecast', 'farmingAdvice', 'activeRecommendations', 'lat', 'lng'));
    }
}
