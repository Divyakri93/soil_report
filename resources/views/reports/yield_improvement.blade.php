@extends('layouts.app')
@section('title', 'Yield Improvement Report')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">Yield Improvement Report</h2><p class="text-muted mb-0">{{ $dateRange['from'] }} to {{ $dateRange['to'] }}</p></div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="stat-card"><div class="stat-value">{{ $report->data['total_recommendations'] }}</div><div class="stat-label">Recommendations</div></div></div>
    <div class="col-md-6"><div class="stat-card"><div class="stat-value">+{{ $report->data['avg_yield_improvement'] }}%</div><div class="stat-label">Avg Yield Improvement</div></div></div>
</div>
<div class="card shadow-sm">
    <div class="card-header"><h6 class="mb-0">Yield Improvement by Crop</h6></div>
    <div class="card-body">
        @forelse($report->data['crop_yields'] ?? [] as $cy)
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="fw-medium" style="width:120px;">{{ $cy['crop'] }}</div>
            <div class="flex-grow-1 mx-3">
                <div class="progress" style="height:20px;">
                    <div class="progress-bar bg-success" style="width:{{ min(100, $cy['avg_yield_improvement'] * 2.5) }}%">+{{ $cy['avg_yield_improvement'] }}%</div>
                </div>
            </div>
            <div class="small text-muted">{{ $cy['count'] }} recs</div>
        </div>
        @empty
        <p class="text-muted text-center">No yield data available.</p>
        @endforelse
    </div>
</div>
@endsection
