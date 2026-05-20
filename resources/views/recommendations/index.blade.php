@extends('layouts.app')
@section('title', 'Recommendations')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">Recommendations</h2><p class="text-muted mb-0">Your fertilizer recommendations</p></div>
    <a href="{{ route('recommendations.create') }}" class="btn btn-primary"><i class="bi bi-lightning me-1"></i>Generate New</a>
</div>
@if($recommendations->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-lightbulb" style="font-size:3rem;color:#ccc;"></i>
    <h5 class="mt-3 text-muted">No recommendations yet</h5>
    <a href="{{ route('recommendations.create') }}" class="btn btn-primary mt-2">Generate Your First Recommendation</a>
</div>
@else
<div class="row g-3">
    @foreach($recommendations as $rec)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm rec-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $rec->crop?->crop_name ?? 'Unknown Crop' }}</h6>
                        <small class="text-muted">{{ $rec->soilTest?->field_name ?? '—' }}</small>
                    </div>
                    <span class="badge bg-success">+{{ $rec->yield_improvement_estimate }}%</span>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Sustainability</span>
                        <span class="fw-medium">{{ $rec->sustainability_score }}/100</span>
                    </div>
                    <div class="progress" style="height:6px;">
                        <div class="progress-bar bg-success" style="width:{{ $rec->sustainability_score }}%"></div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="small"><i class="bi bi-currency-rupee"></i><strong>{{ number_format($rec->total_cost, 0) }}</strong> total cost</div>
                    <div class="small text-muted">{{ count($rec->fertilizers ?? []) }} fertilizers</div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">{{ $rec->created_at?->format('d M Y') }}</small>
                    <div class="d-flex gap-1">
                        <a href="{{ route('recommendations.show', $rec->_id) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <a href="{{ route('recommendations.pdf', $rec->_id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
