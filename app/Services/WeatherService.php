<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.openweathermap.org/data/2.5';

    public function __construct()
    {
        $this->apiKey = config('services.openweather.key', '');
    }

    public function getCurrentWeather(float $lat, float $lng): array
    {
        $cacheKey = "weather_{$lat}_{$lng}";

        return Cache::remember($cacheKey, 3600, function () use ($lat, $lng) {
            if (empty($this->apiKey) || $this->apiKey === 'your_openweathermap_api_key_here') {
                return $this->getMockWeather($lat, $lng);
            }

            try {
                $response = Http::timeout(10)->get("{$this->baseUrl}/weather", [
                    'lat' => $lat,
                    'lon' => $lng,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    return [
                        'temperature' => $data['main']['temp'],
                        'humidity' => $data['main']['humidity'],
                        'rainfall' => $data['rain']['1h'] ?? 0,
                        'wind_speed' => round($data['wind']['speed'] * 3.6, 1),
                        'description' => $data['weather'][0]['description'],
                        'icon' => $data['weather'][0]['icon'],
                        'city' => $data['name'],
                        'lat' => $lat,
                        'lng' => $lng,
                    ];
                }
            } catch (\Exception $e) {
                Log::warning('Weather API error: ' . $e->getMessage());
            }

            return $this->getMockWeather($lat, $lng);
        });
    }

    public function getForecast(float $lat, float $lng): array
    {
        $cacheKey = "forecast_{$lat}_{$lng}";

        return Cache::remember($cacheKey, 3600, function () use ($lat, $lng) {
            if (empty($this->apiKey) || $this->apiKey === 'your_openweathermap_api_key_here') {
                return $this->getMockForecast();
            }

            try {
                $response = Http::timeout(10)->get("{$this->baseUrl}/forecast", [
                    'lat' => $lat,
                    'lon' => $lng,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                    'cnt' => 40,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $grouped = [];

                    foreach ($data['list'] as $item) {
                        $date = date('Y-m-d', $item['dt']);
                        if (!isset($grouped[$date])) {
                            $grouped[$date] = [
                                'date' => $date,
                                'temps' => [],
                                'rainfall' => 0,
                                'description' => $item['weather'][0]['description'],
                                'icon' => $item['weather'][0]['icon'],
                            ];
                        }
                        $grouped[$date]['temps'][] = $item['main']['temp'];
                        $grouped[$date]['rainfall'] += $item['rain']['3h'] ?? 0;
                    }

                    $forecast = [];
                    foreach (array_slice($grouped, 0, 7) as $day) {
                        $forecast[] = [
                            'date' => $day['date'],
                            'min_temp' => round(min($day['temps']), 1),
                            'max_temp' => round(max($day['temps']), 1),
                            'rainfall' => round($day['rainfall'], 1),
                            'description' => $day['description'],
                            'icon' => $day['icon'],
                            'farming_advice' => $this->getFarmingAdvice([
                                'temperature' => max($day['temps']),
                                'rainfall' => $day['rainfall'],
                                'humidity' => 70,
                                'wind_speed' => 15,
                            ]),
                        ];
                    }

                    return $forecast;
                }
            } catch (\Exception $e) {
                Log::warning('Forecast API error: ' . $e->getMessage());
            }

            return $this->getMockForecast();
        });
    }

    public function getFarmingAdvice(array $weatherData): string
    {
        $temp = $weatherData['temperature'] ?? $weatherData['max_temp'] ?? 25;
        $rainfall = $weatherData['rainfall'] ?? 0;
        $humidity = $weatherData['humidity'] ?? 60;
        $wind = $weatherData['wind_speed'] ?? 10;

        if ($temp < 10) {
            return 'Frost risk: delay fertilizer application';
        }
        if ($rainfall > 20) {
            return 'Rain expected: avoid N fertilizer to prevent leaching';
        }
        if ($humidity > 85) {
            return 'High humidity: risk of fungal disease, consider fungicide';
        }
        if ($wind > 30) {
            return 'High wind: avoid foliar sprays';
        }

        return 'Conditions favorable for fertilizer application';
    }

    private function getMockWeather(float $lat, float $lng): array
    {
        return [
            'temperature' => 28.5,
            'humidity' => 65,
            'rainfall' => 0,
            'wind_speed' => 12.5,
            'description' => 'partly cloudy',
            'icon' => '02d',
            'city' => 'Punjab',
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    private function getMockForecast(): array
    {
        $forecast = [];
        $temps = [28, 30, 27, 32, 29, 26, 31];
        $descriptions = ['sunny', 'partly cloudy', 'cloudy', 'light rain', 'sunny', 'partly cloudy', 'sunny'];
        $rainfalls = [0, 0, 2, 8, 0, 0, 0];

        for ($i = 0; $i < 7; $i++) {
            $date = now()->addDays($i)->format('Y-m-d');
            $forecast[] = [
                'date' => $date,
                'min_temp' => $temps[$i] - 5,
                'max_temp' => $temps[$i],
                'rainfall' => $rainfalls[$i],
                'description' => $descriptions[$i],
                'icon' => $rainfalls[$i] > 0 ? '10d' : '01d',
                'farming_advice' => $this->getFarmingAdvice([
                    'temperature' => $temps[$i],
                    'rainfall' => $rainfalls[$i],
                    'humidity' => 65,
                    'wind_speed' => 12,
                ]),
            ];
        }

        return $forecast;
    }
}
