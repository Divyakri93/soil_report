@extends('layouts.app')
@section('title', 'Recommendation Details')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <a href="{{ route('recommendations.index') }}" class="btn btn-outline-secondary btn-sm mb-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <h2 class="page-title">Fertilizer Recommendation</h2>
        <p class="text-muted mb-0">For {{ $recommendation->crop?->crop_name ?? 'Unknown Crop' }} | {{ $recommendation->created_at?->format('d M Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('recommendations.pdf', $recommendation->_id) }}" class="btn btn-outline-secondary"><i class="bi bi-download me-1"></i>Download PDF</a>
        <a href="{{ route('recommendations.create') }}" class="btn btn-primary"><i class="bi bi-plus me-1"></i>New Recommendation</a>
    </div>
</div>

{{-- Yield Banner --}}
<div class="alert alert-success d-flex align-items-center mb-4" style="background:linear-gradient(135deg,#16A34A,#15803d);border:none;color:white;">
    <i class="bi bi-graph-up-arrow fs-3 me-3"></i>
    <div>
        <div class="fw-bold fs-5">Estimated Yield Improvement: +{{ $recommendation->yield_improvement_estimate }}%</div>
        <div class="small opacity-75">Based on nutrient gap correction and optimal fertilizer application</div>
    </div>
    <div class="ms-auto text-center">
        <div class="sustainability-ring" style="--score:{{ $recommendation->sustainability_score }}">
            <div class="sustainability-inner">
                <div class="fw-bold">{{ $recommendation->sustainability_score }}</div>
                <div class="small">Sustainability</div>
            </div>
        </div>
    </div>
</div>

{{-- Fertilizer Table --}}
<div class="card shadow-sm mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-table me-2"></i>Fertilizer Recommendations</h6></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Fertilizer</th><th>Type</th><th>Nutrient</th><th>Quantity (kg)</th><th>Cost (₹)</th><th>Application Method</th></tr>
                </thead>
                <tbody>
                    @foreach($recommendation->fertilizers ?? [] as $f)
                    <tr>
                        <td><strong>{{ $f['name'] }}</strong></td>
                        <td><span class="badge fert-type-{{ $f['type'] }}">{{ ucfirst($f['type']) }}</span></td>
                        <td><span class="badge bg-secondary">{{ $f['nutrient'] }}</span></td>
                        <td>{{ number_format($f['quantity_kg'], 2) }} kg</td>
                        <td>₹{{ number_format($f['cost'], 0) }}</td>
                        <td class="small text-muted">{{ $f['application_method'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr><td colspan="4" class="text-end fw-bold">Total Cost:</td><td colspan="2" class="fw-bold text-success">₹{{ number_format($recommendation->total_cost, 0) }}</td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

{{-- Application Schedule --}}
<div class="card shadow-sm mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-calendar-week me-2"></i>Application Schedule</h6></div>
    <div class="card-body">
        <div class="timeline">
            @php
                $allSchedules = [];
                foreach($recommendation->fertilizers ?? [] as $f) {
                    foreach($f['application_schedule'] ?? [] as $s) {
                        $allSchedules[$s['stage']][] = ['name' => $f['name'], 'qty' => $s['quantity_kg'], 'timing' => $s['timing'], 'notes' => $s['notes']];
                    }
                }
                $stages = ['Pre-Sowing', 'Top-Dressing 1', 'Top-Dressing 2'];
            @endphp
            @foreach($stages as $stage)
            @if(isset($allSchedules[$stage]))
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-stage">{{ $stage }}</div>
                    <div class="timeline-date">{{ $allSchedules[$stage][0]['timing'] }}</div>
                    @foreach($allSchedules[$stage] as $item)
                    <div class="timeline-fert">{{ $item['name'] }}: {{ number_format($item['qty'], 2) }} kg</div>
                    @endforeach
                    <div class="timeline-notes small text-muted">{{ $allSchedules[$stage][0]['notes'] }}</div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Nutrient Gap Chart --}}
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Nutrient Gap Analysis</h6></div>
            <div class="card-body"><canvas id="nutrientGapChart" height="150"></canvas></div>
        </div>
    </div>
    {{-- Weather Notes --}}
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-cloud-sun me-2"></i>Weather Adjustments</h6></div>
            <div class="card-body">
                @if($recommendation->weather_adjustment_notes)
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle me-2"></i>{{ $recommendation->weather_adjustment_notes }}
                </div>
                @else
                <p class="text-muted mb-0">No weather adjustments were applied. Conditions were favorable.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const gapData = @json($recommendation->nutrient_gap ?? []);
new Chart(document.getElementById('nutrientGapChart'), {
    type: 'bar',
    data: {
        labels: ['Nitrogen (N)', 'Phosphorus (P)', 'Potassium (K)'],
        datasets: [
            { label: 'Deficit (kg/ha)', data: [gapData.N||0, gapData.P||0, gapData.K||0], backgroundColor: '#DC2626' },
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { position: 'top' } } }
});
</script>
@endpush
