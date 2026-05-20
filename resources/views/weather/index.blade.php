@extends('layouts.app')
@section('title', 'Weather')
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Weather Dashboard</h2>
    <p class="text-muted">Real-time weather data for your farm location</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm weather-main-card">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="weather-temp">{{ $weather['temperature'] }}°C</div>
                        <div class="weather-desc text-capitalize">{{ $weather['description'] }}</div>
                        <div class="weather-location mt-1"><i class="bi bi-geo-alt me-1"></i>{{ $weather['city'] ?? 'Punjab' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="row g-2">
                            <div class="col-6"><div class="weather-stat"><i class="bi bi-droplet text-primary"></i><div class="small text-muted">Humidity</div><div class="fw-bold">{{ $weather['humidity'] }}%</div></div></div>
                            <div class="col-6"><div class="weather-stat"><i class="bi bi-cloud-rain text-info"></i><div class="small text-muted">Rainfall</div><div class="fw-bold">{{ $weather['rainfall'] }} mm</div></div></div>
                            <div class="col-6"><div class="weather-stat"><i class="bi bi-wind text-secondary"></i><div class="small text-muted">Wind</div><div class="fw-bold">{{ $weather['wind_speed'] }} km/h</div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100" style="background:linear-gradient(135deg,#D97706,#F59E0B);color:white;">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="fw-bold mb-2"><i class="bi bi-lightbulb me-2"></i>Farming Advice</div>
                <p class="mb-0">{{ $farmingAdvice }}</p>
            </div>
        </div>
    </div>
</div>

{{-- 7-Day Forecast --}}
<div class="card shadow-sm mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-calendar-week me-2"></i>7-Day Forecast</h6></div>
    <div class="card-body">
        <div class="row g-2">
            @foreach($forecast as $day)
            <div class="col">
                <div class="forecast-day-card text-center">
                    <div class="forecast-date small fw-bold">{{ \Carbon\Carbon::parse($day['date'])->format('D') }}</div>
                    <div class="forecast-date small text-muted">{{ \Carbon\Carbon::parse($day['date'])->format('d M') }}</div>
                    <div class="forecast-icon my-2">
                        @if($day['rainfall'] > 5)<i class="bi bi-cloud-rain text-info fs-4"></i>
                        @elseif($day['rainfall'] > 0)<i class="bi bi-cloud-drizzle text-secondary fs-4"></i>
                        @else<i class="bi bi-sun text-warning fs-4"></i>@endif
                    </div>
                    <div class="forecast-temp"><span class="fw-bold">{{ $day['max_temp'] }}°</span> / <span class="text-muted small">{{ $day['min_temp'] }}°</span></div>
                    <div class="small text-info">{{ $day['rainfall'] }}mm</div>
                    <div class="forecast-advice small text-muted mt-1" style="font-size:0.65rem;">{{ Str::limit($day['farming_advice'], 30) }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Location Picker Map --}}
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-map me-2"></i>Check Weather for Any Location</h6>
    </div>
    <div class="card-body p-0">
        <div id="weatherMap" style="height:300px;"></div>
    </div>
    <div class="card-footer">
        <form method="GET" action="{{ route('weather.index') }}" class="row g-2">
            <div class="col-md-3"><input type="number" name="lat" id="mapLat" class="form-control" placeholder="Latitude" step="any" value="{{ $lat }}"></div>
            <div class="col-md-3"><input type="number" name="lng" id="mapLng" class="form-control" placeholder="Longitude" step="any" value="{{ $lng }}"></div>
            <div class="col-auto"><button class="btn btn-primary">Get Weather</button></div>
        </form>
    </div>
</div>

@if($activeRecommendations->count() > 0)
<div class="card shadow-sm">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Weather Impact on Active Recommendations</h6></div>
    <div class="card-body">
        @foreach($activeRecommendations as $rec)
        <div class="d-flex justify-content-between align-items-center p-2 border rounded mb-2">
            <div><strong>{{ $rec->crop?->crop_name }}</strong> <span class="text-muted small ms-2">{{ $rec->created_at?->format('d M Y') }}</span></div>
            <div class="small text-warning"><i class="bi bi-exclamation-triangle me-1"></i>{{ $farmingAdvice }}</div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
@push('scripts')
<script>
const map = L.map('weatherMap').setView([{{ $lat }}, {{ $lng }}], 8);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
L.marker([{{ $lat }}, {{ $lng }}]).addTo(map).bindPopup('Current Location').openPopup();
map.on('click', function(e) {
    document.getElementById('mapLat').value = e.latlng.lat.toFixed(6);
    document.getElementById('mapLng').value = e.latlng.lng.toFixed(6);
});
</script>
@endpush
