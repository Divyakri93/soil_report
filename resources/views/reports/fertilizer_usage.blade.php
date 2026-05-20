@extends('layouts.app')
@section('title', 'Fertilizer Usage Report')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">Fertilizer Usage Report</h2><p class="text-muted mb-0">{{ $dateRange['from'] }} to {{ $dateRange['to'] }}</p></div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-value">{{ $report->data['total_recommendations'] }}</div><div class="stat-label">Recommendations</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-value">₹{{ number_format($report->data['total_cost'], 0) }}</div><div class="stat-label">Total Cost</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-value">{{ $report->data['avg_sustainability_score'] }}</div><div class="stat-label">Avg Sustainability</div></div></div>
</div>
<div class="card shadow-sm">
    <div class="card-header"><h6 class="mb-0">Fertilizer Usage Breakdown</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Fertilizer</th><th>Type</th><th>Total Qty (kg)</th><th>Total Cost (₹)</th></tr></thead>
            <tbody>
                @forelse($report->data['fertilizer_usage'] ?? [] as $f)
                <tr>
                    <td><strong>{{ $f['name'] }}</strong></td>
                    <td><span class="badge fert-type-{{ $f['type'] }}">{{ ucfirst($f['type']) }}</span></td>
                    <td>{{ number_format($f['total_qty'], 2) }}</td>
                    <td>₹{{ number_format($f['total_cost'], 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-3">No data available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
