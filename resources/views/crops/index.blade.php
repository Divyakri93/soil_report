@extends('layouts.app')
@section('title', 'My Crops')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">My Crops</h2><p class="text-muted mb-0">Track your active and past crops</p></div>
    <a href="{{ route('crops.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Crop</a>
</div>
@if($crops->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-flower1" style="font-size:3rem;color:#ccc;"></i>
    <h5 class="mt-3 text-muted">No crops added yet</h5>
    <a href="{{ route('crops.create') }}" class="btn btn-primary mt-2">Add Your First Crop</a>
</div>
@else
<div class="row g-3">
    @foreach($crops as $crop)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm crop-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="crop-icon mb-2">{{ substr($crop->crop_name, 0, 1) }}</div>
                        <h6 class="mb-1 fw-bold">{{ $crop->crop_name }}</h6>
                        <span class="badge crop-type-badge">{{ ucfirst($crop->crop_type) }}</span>
                    </div>
                    <span class="badge {{ $crop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($crop->status) }}</span>
                </div>
                <div class="row g-2 mb-3 text-center">
                    <div class="col-6">
                        <div class="small text-muted">Field Area</div>
                        <div class="fw-bold">{{ $crop->field_area }} acres</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Growth Stage</div>
                        <div class="fw-bold small">{{ $crop->growth_stage }}</div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span><i class="bi bi-calendar-check me-1"></i>{{ $crop->planting_date?->format('d M Y') }}</span>
                        <span><i class="bi bi-calendar-x me-1"></i>{{ $crop->expected_harvest?->format('d M Y') }}</span>
                    </div>
                    @php
                        $total = $crop->planting_date && $crop->expected_harvest ? $crop->planting_date->diffInDays($crop->expected_harvest) : 100;
                        $elapsed = $crop->planting_date ? min($total, $crop->planting_date->diffInDays(now())) : 0;
                        $progress = $total > 0 ? round(($elapsed / $total) * 100) : 0;
                    @endphp
                    <div class="progress" style="height:6px;">
                        <div class="progress-bar bg-success" style="width:{{ $progress }}%"></div>
                    </div>
                    <small class="text-muted">{{ $progress }}% complete</small>
                </div>
                @if($crop->soilTest)
                <div class="small text-muted mb-3"><i class="bi bi-clipboard-data me-1"></i>{{ $crop->soilTest->field_name }}</div>
                @endif
                <div class="d-flex gap-1">
                    <a href="{{ route('crops.show', $crop->_id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">View</a>
                    <a href="{{ route('crops.edit', $crop->_id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('crops.destroy', $crop->_id) }}" class="d-inline" onsubmit="return confirm('Delete this crop?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
