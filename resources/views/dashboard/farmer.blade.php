@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')<li class="breadcrumb-item active">Dashboard</li>@endsection
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h2>
    <p class="text-muted">Here's your farm overview for today.</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-soft"><i class="bi bi-clipboard-data text-primary"></i></div>
            <div class="stat-value">{{ $soilTestCount }}</div>
            <div class="stat-label">Soil Tests</div>
            <div class="stat-sub">tests conducted</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success-soft"><i class="bi bi-flower1 text-success"></i></div>
            <div class="stat-value">{{ $cropCount }}</div>
            <div class="stat-label">Active Crops</div>
            <div class="stat-sub">currently growing</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning-soft"><i class="bi bi-lightbulb text-warning"></i></div>
            <div class="stat-value">{{ $recommendationCount }}</div>
            <div class="stat-label">Recommendations</div>
            <div class="stat-sub">generated</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-purple-soft"><i class="bi bi-graph-up-arrow text-purple"></i></div>
            <div class="stat-value">+{{ $avgYieldBoost }}%</div>
            <div class="stat-label">Avg Yield Boost</div>
            <div class="stat-sub">improvement</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Recent Soil Tests --}}
    <div class="col-md-8">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clipboard-data me-2 text-success"></i>Recent Soil Tests</h6>
                <a href="{{ route('soil.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Field Name</th><th>pH</th><th>Health</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($recentSoilTests as $test)
                        <tr>
                            <td><strong>{{ $test->field_name }}</strong><br><small class="text-muted">{{ $test->location['address'] ?? '' }}</small></td>
                            <td><span class="ph-badge" style="background:{{ $test->ph_level < 5.5 || $test->ph_level > 8.5 ? '#fee2e2' : ($test->ph_level >= 6.0 && $test->ph_level <= 7.0 ? '#dcfce7' : '#fef9c3') }}">{{ $test->ph_level }}</span></td>
                            <td><span class="grade-badge grade-{{ strtolower($test->health_grade) }}">{{ $test->health_grade }}</span></td>
                            <td class="small text-muted">{{ $test->test_date?->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('soil.show', $test->_id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No soil tests yet. <a href="{{ route('soil.create') }}">Add your first test</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- Soil Health Distribution --}}
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pie-chart me-2 text-success"></i>Soil Health Distribution</h6></div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="soilHealthChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- NPK Trends --}}
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>NPK Trends (Last 6 Months)</h6></div>
            <div class="card-body"><canvas id="npkTrendChart" height="120"></canvas></div>
        </div>
    </div>
    {{-- Quick Actions --}}
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-lightning me-2 text-warning"></i>Quick Actions</h6></div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('soil.create') }}" class="btn btn-outline-success"><i class="bi bi-plus-circle me-2"></i>Add Soil Test</a>
                <a href="{{ route('crops.create') }}" class="btn btn-outline-primary"><i class="bi bi-flower1 me-2"></i>Add Crop</a>
                <a href="{{ route('recommendations.create') }}" class="btn btn-warning text-white"><i class="bi bi-lightning me-2"></i>Get Recommendation</a>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-bar-chart me-2"></i>View Reports</a>
            </div>
        </div>
    </div>
</div>

{{-- Recent Recommendations --}}
@if($recentRecommendations->count() > 0)
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-lightbulb me-2 text-warning"></i>Recent Recommendations</h6>
        <a href="{{ route('recommendations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($recentRecommendations as $rec)
            <div class="col-md-4">
                <div class="rec-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="mb-0">{{ $rec->crop?->crop_name ?? 'Unknown Crop' }}</h6>
                        <span class="badge bg-success">+{{ $rec->yield_improvement_estimate }}%</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Sustainability Score</small>
                        <div class="progress mt-1" style="height:6px;">
                            <div class="progress-bar bg-success" style="width:{{ $rec->sustainability_score }}%"></div>
                        </div>
                        <small class="text-muted">{{ $rec->sustainability_score }}/100</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $rec->created_at?->format('d M Y') }}</small>
                        <a href="{{ route('recommendations.show', $rec->_id) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
@push('scripts')
<script>
const gradeData = @json($gradeDistribution);
const npkData = @json($npkTrends);

new Chart(document.getElementById('soilHealthChart'), {
    type: 'doughnut',
    data: {
        labels: ['A (Excellent)', 'B (Good)', 'C (Fair)', 'D (Poor)'],
        datasets: [{ data: [gradeData.A, gradeData.B, gradeData.C, gradeData.D], backgroundColor: ['#16A34A','#2563EB','#F59E0B','#DC2626'], borderWidth: 2 }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } } }
});

new Chart(document.getElementById('npkTrendChart'), {
    type: 'line',
    data: {
        labels: npkData.labels,
        datasets: [
            { label: 'Nitrogen (kg/ha)', data: npkData.N, borderColor: '#1B4332', backgroundColor: 'rgba(27,67,50,0.1)', tension: 0.4, spanGaps: true },
            { label: 'Phosphorus (kg/ha)', data: npkData.P, borderColor: '#D97706', backgroundColor: 'rgba(217,119,6,0.1)', tension: 0.4, spanGaps: true },
            { label: 'Potassium (kg/ha)', data: npkData.K, borderColor: '#7C3AED', backgroundColor: 'rgba(124,58,237,0.1)', tension: 0.4, spanGaps: true }
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
