@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Reports</h2>
    <p class="text-muted">Generate and download farm analytics reports</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3"><i class="bi bi-clipboard-data text-success fs-1"></i></div>
                <h5>Soil Health Report</h5>
                <p class="text-muted small">Analysis of soil test grades, NPK averages, and deficiency trends.</p>
                <form method="GET" action="{{ route('reports.soil-health') }}" class="row g-2 mb-3">
                    <div class="col-6"><input type="date" name="from" class="form-control form-control-sm" value="{{ now()->subMonths(3)->format('Y-m-d') }}"></div>
                    <div class="col-6"><input type="date" name="to" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}"></div>
                    <div class="col-12"><button class="btn btn-success w-100">Generate Report</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3"><i class="bi bi-capsule text-warning fs-1"></i></div>
                <h5>Fertilizer Usage Report</h5>
                <p class="text-muted small">Summary of fertilizers used, quantities, costs, and sustainability scores.</p>
                <form method="GET" action="{{ route('reports.fertilizer-usage') }}" class="row g-2 mb-3">
                    <div class="col-6"><input type="date" name="from" class="form-control form-control-sm" value="{{ now()->subMonths(3)->format('Y-m-d') }}"></div>
                    <div class="col-6"><input type="date" name="to" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}"></div>
                    <div class="col-12"><button class="btn btn-warning w-100">Generate Report</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3"><i class="bi bi-graph-up-arrow text-primary fs-1"></i></div>
                <h5>Yield Improvement Report</h5>
                <p class="text-muted small">Estimated yield improvements by crop type and recommendation history.</p>
                <form method="GET" action="{{ route('reports.yield-improvement') }}" class="row g-2 mb-3">
                    <div class="col-6"><input type="date" name="from" class="form-control form-control-sm" value="{{ now()->subMonths(3)->format('Y-m-d') }}"></div>
                    <div class="col-6"><input type="date" name="to" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}"></div>
                    <div class="col-12"><button class="btn btn-primary w-100">Generate Report</button></div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($reports->count() > 0)
<div class="card shadow-sm">
    <div class="card-header"><h6 class="mb-0">Previously Generated Reports</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Type</th><th>Date Range</th><th>Generated</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($reports as $report)
                <tr>
                    <td><span class="badge {{ $report->type === 'soil_health' ? 'bg-success' : ($report->type === 'fertilizer_usage' ? 'bg-warning text-dark' : 'bg-primary') }}">{{ str_replace('_', ' ', ucfirst($report->type)) }}</span></td>
                    <td class="small text-muted">{{ $report->date_range['from'] ?? '—' }} to {{ $report->date_range['to'] ?? '—' }}</td>
                    <td class="small text-muted">{{ $report->generated_at?->format('d M Y H:i') }}</td>
                    <td><a href="{{ route('reports.export', [$report->_id, 'json']) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download me-1"></i>Export</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
