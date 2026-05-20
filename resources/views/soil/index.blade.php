@extends('layouts.app')
@section('title', 'Soil Tests')
@section('breadcrumb')<li class="breadcrumb-item active">Soil Tests</li>@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div><h2 class="page-title">Soil Tests</h2><p class="text-muted mb-0">Manage your field soil analysis records</p></div>
    <a href="{{ route('soil.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add New Test</a>
</div>
<div class="card shadow-sm mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search by field name..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="grade" class="form-select">
                    <option value="">All Grades</option>
                    <option value="A" {{ request('grade')=='A'?'selected':'' }}>A - Excellent</option>
                    <option value="B" {{ request('grade')=='B'?'selected':'' }}>B - Good</option>
                    <option value="C" {{ request('grade')=='C'?'selected':'' }}>C - Fair</option>
                    <option value="D" {{ request('grade')=='D'?'selected':'' }}>D - Poor</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
            @if(request()->hasAny(['search','grade']))<div class="col-auto"><a href="{{ route('soil.index') }}" class="btn btn-outline-secondary">Clear</a></div>@endif
        </form>
    </div>
</div>
@if($soilTests->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-clipboard-data" style="font-size:3rem;color:#ccc;"></i>
    <h5 class="mt-3 text-muted">No soil tests found</h5>
    <a href="{{ route('soil.create') }}" class="btn btn-primary mt-2">Add Your First Soil Test</a>
</div>
@else
<div class="row g-3">
    @foreach($soilTests as $test)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm soil-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $test->field_name }}</h6>
                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $test->location['address'] ?? 'Location not set' }}</small>
                    </div>
                    <span class="grade-badge grade-{{ strtolower($test->health_grade) }}">{{ $test->health_grade }}</span>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-3 text-center">
                        <div class="npk-mini-label">pH</div>
                        <div class="npk-mini-value">{{ $test->ph_level }}</div>
                    </div>
                    <div class="col-3 text-center">
                        <div class="npk-mini-label">N</div>
                        <div class="npk-mini-value">{{ $test->nitrogen }}</div>
                        <div class="npk-mini-unit">kg/ha</div>
                    </div>
                    <div class="col-3 text-center">
                        <div class="npk-mini-label">P</div>
                        <div class="npk-mini-value">{{ $test->phosphorus }}</div>
                        <div class="npk-mini-unit">kg/ha</div>
                    </div>
                    <div class="col-3 text-center">
                        <div class="npk-mini-label">K</div>
                        <div class="npk-mini-value">{{ $test->potassium }}</div>
                        <div class="npk-mini-unit">kg/ha</div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="bi bi-calendar me-1"></i>{{ $test->test_date?->format('d M Y') }}</small>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('soil.show', $test->_id) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('soil.edit', $test->_id) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('soil.destroy', $test->_id) }}" class="d-inline" onsubmit="return confirm('Delete this soil test?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
