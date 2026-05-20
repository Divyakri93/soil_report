@extends('layouts.app')
@section('title', $crop->crop_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <a href="{{ route('crops.index') }}" class="btn btn-outline-secondary btn-sm mb-2"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <h2 class="page-title">{{ $crop->crop_name }}</h2>
        <span class="badge crop-type-badge me-2">{{ ucfirst($crop->crop_type) }}</span>
        <span class="badge {{ $crop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($crop->status) }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('crops.edit', $crop->_id) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('recommendations.create') }}?crop_id={{ $crop->_id }}" class="btn btn-primary"><i class="bi bi-lightbulb me-1"></i>Get Recommendation</a>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="metric-card"><div class="metric-label">Field Area</div><div class="metric-value">{{ $crop->field_area }}<small> acres</small></div></div></div>
    <div class="col-md-3"><div class="metric-card"><div class="metric-label">Growth Stage</div><div class="metric-value small">{{ $crop->growth_stage }}</div></div></div>
    <div class="col-md-3"><div class="metric-card"><div class="metric-label">Planting Date</div><div class="metric-value small">{{ $crop->planting_date?->format('d M Y') }}</div></div></div>
    <div class="col-md-3"><div class="metric-card"><div class="metric-label">Expected Harvest</div><div class="metric-value small">{{ $crop->expected_harvest?->format('d M Y') }}</div></div></div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Nutrient Requirements</h6></div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-4"><div class="p-3 rounded" style="background:#f0fdf4;"><div class="small text-muted">Nitrogen</div><div class="fw-bold fs-5 text-success">{{ $nutrientRequirements['N'] }}</div><div class="small text-muted">kg/ha</div></div></div>
                    <div class="col-4"><div class="p-3 rounded" style="background:#fffbeb;"><div class="small text-muted">Phosphorus</div><div class="fw-bold fs-5 text-warning">{{ $nutrientRequirements['P'] }}</div><div class="small text-muted">kg/ha</div></div></div>
                    <div class="col-4"><div class="p-3 rounded" style="background:#eff6ff;"><div class="small text-muted">Potassium</div><div class="fw-bold fs-5 text-primary">{{ $nutrientRequirements['K'] }}</div><div class="small text-muted">kg/ha</div></div></div>
                </div>
            </div>
        </div>
    </div>
    @if($crop->soilTest)
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Linked Soil Test</h6></div>
            <div class="card-body">
                <h6>{{ $crop->soilTest->field_name }}</h6>
                <div class="row g-2 text-center">
                    <div class="col-3"><div class="small text-muted">pH</div><div class="fw-bold">{{ $crop->soilTest->ph_level }}</div></div>
                    <div class="col-3"><div class="small text-muted">N</div><div class="fw-bold">{{ $crop->soilTest->nitrogen }}</div></div>
                    <div class="col-3"><div class="small text-muted">P</div><div class="fw-bold">{{ $crop->soilTest->phosphorus }}</div></div>
                    <div class="col-3"><div class="small text-muted">K</div><div class="fw-bold">{{ $crop->soilTest->potassium }}</div></div>
                </div>
                <a href="{{ route('soil.show', $crop->soilTest->_id) }}" class="btn btn-sm btn-outline-primary mt-2">View Soil Test</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
