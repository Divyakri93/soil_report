@extends('layouts.app')
@section('title', 'Generate Recommendation')
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Generate Recommendation</h2>
    <p class="text-muted">Select your soil test and crop to get a smart fertilizer recommendation</p>
</div>
<form method="POST" action="{{ route('recommendations.generate') }}" x-data="recForm()">
    @csrf
    <div class="row g-4">
        {{-- Step 1: Soil Test --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header"><h6 class="mb-0"><span class="step-badge">1</span> Select Soil Test</h6></div>
                <div class="card-body">
                    @if($soilTests->isEmpty())
                    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>No soil tests found. <a href="{{ route('soil.create') }}">Add a soil test first</a>.</div>
                    @else
                    <div class="row g-3">
                        @foreach($soilTests as $test)
                        <div class="col-md-4">
                            <label class="selection-card {{ old('soil_test_id') == $test->_id ? 'selected' : '' }}" :class="{ 'selected': selectedSoilTest === '{{ $test->_id }}' }">
                                <input type="radio" name="soil_test_id" value="{{ $test->_id }}" class="d-none" x-model="selectedSoilTest" {{ old('soil_test_id') == $test->_id ? 'checked' : '' }}>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <strong>{{ $test->field_name }}</strong>
                                    <span class="grade-badge grade-{{ strtolower($test->health_grade) }}">{{ $test->health_grade }}</span>
                                </div>
                                <div class="small text-muted mb-1">{{ $test->location['address'] ?? '' }}</div>
                                <div class="row g-1 text-center">
                                    <div class="col-4"><div class="small text-muted">pH</div><div class="fw-bold small">{{ $test->ph_level }}</div></div>
                                    <div class="col-4"><div class="small text-muted">N</div><div class="fw-bold small">{{ $test->nitrogen }}</div></div>
                                    <div class="col-4"><div class="small text-muted">Score</div><div class="fw-bold small">{{ $test->health_score }}</div></div>
                                </div>
                                <div class="small text-muted mt-1">{{ $test->test_date?->format('d M Y') }}</div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('soil_test_id')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    @endif
                </div>
            </div>
        </div>

        {{-- Step 2: Crop --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header"><h6 class="mb-0"><span class="step-badge">2</span> Select Crop</h6></div>
                <div class="card-body">
                    @if($crops->isEmpty())
                    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>No active crops found. <a href="{{ route('crops.create') }}">Add a crop first</a>.</div>
                    @else
                    <div class="row g-3">
                        @foreach($crops as $crop)
                        <div class="col-md-4">
                            <label class="selection-card" :class="{ 'selected': selectedCrop === '{{ $crop->_id }}' }">
                                <input type="radio" name="crop_id" value="{{ $crop->_id }}" class="d-none" x-model="selectedCrop">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <strong>{{ $crop->crop_name }}</strong>
                                    <span class="badge crop-type-badge">{{ ucfirst($crop->crop_type) }}</span>
                                </div>
                                <div class="small text-muted">{{ $crop->field_area }} acres | {{ $crop->growth_stage }}</div>
                                <div class="small text-muted">Planted: {{ $crop->planting_date?->format('d M Y') }}</div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('crop_id')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    @endif
                </div>
            </div>
        </div>

        {{-- Step 3: Generate --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header"><h6 class="mb-0"><span class="step-badge">3</span> Generate Recommendation</h6></div>
                <div class="card-body text-center py-4">
                    <p class="text-muted mb-4">Our algorithm will analyze your soil data, crop requirements, and current weather to generate an optimized fertilizer plan.</p>
                    <button type="submit" class="btn btn-warning btn-lg px-5 text-white" :disabled="!selectedSoilTest || !selectedCrop">
                        <i class="bi bi-lightning-fill me-2"></i>Generate Smart Recommendation
                    </button>
                    <div class="mt-3 small text-muted" x-show="!selectedSoilTest || !selectedCrop">Please select both a soil test and a crop above.</div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
function recForm() {
    return {
        selectedSoilTest: '{{ old("soil_test_id", request("soil_test_id", "")) }}',
        selectedCrop: '{{ old("crop_id", request("crop_id", "")) }}'
    }
}
</script>
@endpush
