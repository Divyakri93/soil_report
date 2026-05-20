@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('breadcrumb')<li class="breadcrumb-item active">Admin Dashboard</li>@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">Admin Dashboard</h2>
        <p class="text-muted mb-0">Platform overview and management</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-soft"><i class="bi bi-people text-primary"></i></div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total Farmers</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success-soft"><i class="bi bi-clipboard-data text-success"></i></div>
            <div class="stat-value">{{ $totalSoilTests }}</div>
            <div class="stat-label">Soil Tests</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning-soft"><i class="bi bi-lightbulb text-warning"></i></div>
            <div class="stat-value">{{ $totalRecommendations }}</div>
            <div class="stat-label">Recommendations</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-info-soft"><i class="bi bi-capsule text-info"></i></div>
            <div class="stat-value">{{ $totalFertilizers }}</div>
            <div class="stat-label">Fertilizers</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">User Registrations (Last 30 Days)</h6></div>
            <div class="card-body"><canvas id="userGrowthChart" height="100"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Top Fertilizers Used</h6></div>
            <div class="card-body"><canvas id="topFertilizersChart" height="200"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Users</h6>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Location</th><th>Joined</th></tr></thead>
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td><div class="d-flex align-items-center"><div class="avatar-sm me-2">{{ $user->initials }}</div>{{ $user->name }}</div></td>
                            <td class="small text-muted">{{ $user->email }}</td>
                            <td class="small">{{ $user->location ?? '—' }}</td>
                            <td class="small text-muted">{{ $user->created_at?->format('d M') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Top Farmers by Recommendations</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Farmer</th><th>Location</th><th>Recs</th></tr></thead>
                    <tbody>
                        @foreach($topFarmers as $i => $farmer)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $i+1 }}</span></td>
                            <td>{{ $farmer->name }}</td>
                            <td class="small text-muted">{{ $farmer->location ?? '—' }}</td>
                            <td><span class="badge bg-success">{{ $farmer->rec_count }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const userGrowthData = @json($userGrowth);
const topFertilizersData = @json($topFertilizers);
new Chart(document.getElementById('userGrowthChart'), {
    type: 'line',
    data: {
        labels: userGrowthData.labels,
        datasets: [{ label: 'New Users', data: userGrowthData.data, borderColor: '#1B4332', backgroundColor: 'rgba(27,67,50,0.1)', tension: 0.4, fill: true }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
new Chart(document.getElementById('topFertilizersChart'), {
    type: 'bar',
    data: {
        labels: Object.keys(topFertilizersData).map(k => k.length > 12 ? k.substring(0,12)+'...' : k),
        datasets: [{ label: 'Times Used', data: Object.values(topFertilizersData), backgroundColor: '#D97706' }]
    },
    options: { responsive: true, indexAxis: 'y', plugins: { legend: { display: false } } }
});
</script>
@endpush
