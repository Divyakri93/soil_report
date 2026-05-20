@extends('layouts.app')
@section('title', 'Soil Health Report')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">Soil Health Report</h2><p class="text-muted mb-0">{{ $dateRange['from'] }} to {{ $dateRange['to'] }}</p></div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $report->data['total_tests'] }}</div><div class="stat-label">Total Tests</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $report->data['averages']['ph'] }}</div><div class="stat-label">Avg pH</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $report->data['averages']['nitrogen'] }}</div><div class="stat-label">Avg N (kg/ha)</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-value">{{ $report->data['averages']['phosphorus'] }}</div><div class="stat-label">Avg P (kg/ha)</div></div></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card shadow-sm"><div class="card-header"><h6 class="mb-0">Grade Distribution</h6></div>
        <div class="card-body"><canvas id="gradeChart" height="200"></canvas></div></div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm"><div class="card-header"><h6 class="mb-0">Test Details</h6></div>
        <div class="card-body p-0">
            <table class="table table-sm mb-0">
                <thead class="table-light"><tr><th>Field</th><th>pH</th><th>N</th><th>P</th><th>K</th><th>Grade</th><th>Date</th></tr></thead>
                <tbody>
                    @foreach($report->data['tests'] ?? [] as $test)
                    <tr>
                        <td>{{ $test['field_name'] }}</td>
                        <td>{{ $test['ph_level'] }}</td>
                        <td>{{ $test['nitrogen'] }}</td>
                        <td>{{ $test['phosphorus'] }}</td>
                        <td>{{ $test['potassium'] }}</td>
                        <td><span class="grade-badge grade-{{ strtolower($test['grade']) }}">{{ $test['grade'] }}</span></td>
                        <td class="small text-muted">{{ $test['test_date'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const grades = @json($report->data['grade_distribution'] ?? []);
new Chart(document.getElementById('gradeChart'), {
    type: 'doughnut',
    data: { labels: ['A','B','C','D'], datasets: [{ data: [grades.A||0,grades.B||0,grades.C||0,grades.D||0], backgroundColor: ['#16A34A','#2563EB','#F59E0B','#DC2626'] }] },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
