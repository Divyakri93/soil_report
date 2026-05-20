@extends('layouts.app')
@section('title', $soilTest->field_name)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('soil.index') }}">Soil Tests</a></li>
<li class="breadcrumb-item active">{{ $soilTest->field_name }}</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="page-title">{{ $soilTest->field_name }}</h2>
        <p class="text-muted mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $soilTest->location['address'] ?? 'Location not set' }} &nbsp;|&nbsp; <i class="bi bi-calendar me-1"></i>{{ $soilTest->test_date?->format('d M Y') }}</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="grade-badge grade-{{ strtolower($analysis['grade']) }} grade-lg">{{ $analysis['grade'] }}</span>
        <a href="{{ route('soil.edit', $soilTest->_id) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('recommendations.create') }}?soil_test_id={{ $soilTest->_id }}" class="btn btn-primary"><i class="bi bi-lightbulb me-1"></i>Get Recommendation</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="metric-card">
            <div class="metric-label">pH Level</div>
            <div class="metric-value">{{ $soilTest->ph_level }}</div>
            <div class="metric-status {{ $soilTest->ph_level >= 6 && $soilTest->ph_level <= 7 ? 'text-success' : 'text-warning' }}">
                {{ $soilTest->ph_level >= 6 && $soilTest->ph_level <= 7 ? 'Optimal' : ($soilTest->ph_level < 6 ? 'Acidic' : 'Alkaline') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="metric-card">
            <div class="metric-label">Nitrogen</div>
            <div class="metric-value">{{ $soilTest->nitrogen }} <small>kg/ha</small></div>
            <div class="metric-status {{ $soilTest->nitrogen > 280 ? 'text-success' : ($soilTest->nitrogen >= 140 ? 'text-warning' : 'text-danger') }}">
                {{ $soilTest->nitrogen > 280 ? 'High' : ($soilTest->nitrogen >= 140 ? 'Medium' : 'Low') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="metric-card">
            <div class="metric-label">Phosphorus</div>
            <div class="metric-value">{{ $soilTest->phosphorus }} <small>kg/ha</small></div>
            <div class="metric-status {{ $soilTest->phosphorus > 56 ? 'text-success' : ($soilTest->phosphorus >= 28 ? 'text-warning' : 'text-danger') }}">
                {{ $soilTest->phosphorus > 56 ? 'High' : ($soilTest->phosphorus >= 28 ? 'Medium' : 'Low') }}
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="metric-card">
            <div class="metric-label">Potassium</div>
            <div class="metric-value">{{ $soilTest->potassium }} <small>kg/ha</small></div>
            <div class="metric-status {{ $soilTest->potassium > 336 ? 'text-success' : ($soilTest->potassium >= 168 ? 'text-warning' : 'text-danger') }}">
                {{ $soilTest->potassium > 336 ? 'High' : ($soilTest->potassium >= 168 ? 'Medium' : 'Low') }}
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h6 class="mb-0">Soil Health Radar</h6></div>
            <div class="card-body"><canvas id="radarChart" height="250"></canvas></div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h6 class="mb-0">Actual vs Optimal NPK (kg/ha)</h6></div>
            <div class="card-body"><canvas id="npkBarChart" height="200"></canvas></div>
        </div>
    </div>
</div>

@if(!empty($analysis['deficiencies']))
<div class="card shadow-sm mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Deficiency Analysis</h6></div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($analysis['deficiencies'] as $def)
            <div class="col-md-6">
                <div class="deficiency-card severity-{{ $def['severity'] }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>{{ $def['nutrient'] }}</strong>
                        <span class="badge {{ $def['severity'] === 'high' ? 'bg-danger' : 'bg-warning text-dark' }}">{{ ucfirst($def['severity']) }}</span>
                    </div>
                    <div class="small text-muted mt-1">Current: {{ $def['value'] }} | Optimal: {{ $def['optimal'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="alert alert-info mt-3 mb-0">
            <i class="bi bi-lightbulb me-2"></i>{{ $analysis['recommendations'] }}
        </div>
    </div>
</div>
@endif

@if($recommendations->count() > 0)
<div class="card shadow-sm mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-lightbulb me-2 text-warning"></i>Related Recommendations</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Crop</th><th>Yield Est.</th><th>Sustainability</th><th>Total Cost</th><th>Date</th><th></th></tr></thead>
            <tbody>
                @foreach($recommendations as $rec)
                <tr>
                    <td>{{ $rec->crop?->crop_name ?? '—' }}</td>
                    <td><span class="badge bg-success">+{{ $rec->yield_improvement_estimate }}%</span></td>
                    <td>{{ $rec->sustainability_score }}/100</td>
                    <td>₹{{ number_format($rec->total_cost, 0) }}</td>
                    <td class="small text-muted">{{ $rec->created_at?->format('d M Y') }}</td>
                    <td><a href="{{ route('recommendations.show', $rec->_id) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
@push('scripts')
<script>
new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: ['pH (norm)', 'Nitrogen', 'Phosphorus', 'Potassium', 'Organic Matter', 'Moisture'],
        datasets: [{
            label: 'Your Soil',
            data: [
                {{ ($soilTest->ph_level / 14) * 100 }},
                {{ min(100, ($soilTest->nitrogen / 400) * 100) }},
                {{ min(100, ($soilTest->phosphorus / 100) * 100) }},
                {{ min(100, ($soilTest->potassium / 500) * 100) }},
                {{ min(100, ($soilTest->organic_matter ?? 0) / 5 * 100) }},
                {{ min(100, $soilTest->moisture_content ?? 0) }}
            ],
            backgroundColor: 'rgba(27,67,50,0.2)', borderColor: '#1B4332', pointBackgroundColor: '#D97706'
        }]
    },
    options: { responsive: true, scales: { r: { beginAtZero: true, max: 100 } } }
});
new Chart(document.getElementById('npkBarChart'), {
    type: 'bar',
    data: {
        labels: ['Nitrogen', 'Phosphorus', 'Potassium'],
        datasets: [
            { label: 'Actual', data: [{{ $soilTest->nitrogen }}, {{ $soilTest->phosphorus }}, {{ $soilTest->potassium }}], backgroundColor: '#1B4332' },
            { label: 'Optimal Min', data: [140, 28, 168], backgroundColor: '#D97706' }
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
