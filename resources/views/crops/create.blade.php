@extends('layouts.app')
@section('title', 'Add Crop')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('crops.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">Add New Crop</h2>
</div>
<div class="row g-4" x-data="cropForm()">
<div class="col-lg-8">
<form method="POST" action="{{ route('crops.store') }}">
    @csrf
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0">Crop Details</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Crop Name *</label>
                    <select name="crop_name" class="form-select @error('crop_name') is-invalid @enderror" x-model="cropName" @change="updateCropType()" required>
                        <option value="">Select crop...</option>
                        @foreach($cropNames as $name)
                        <option value="{{ ucfirst($name) }}" {{ old('crop_name') == ucfirst($name) ? 'selected' : '' }}>{{ ucfirst($name) }}</option>
                        @endforeach
                    </select>
                    @error('crop_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Crop Type *</label>
                    <select name="crop_type" class="form-select @error('crop_type') is-invalid @enderror" x-model="cropType" required>
                        <option value="">Select type...</option>
                        <option value="cereal">Cereal</option>
                        <option value="vegetable">Vegetable</option>
                        <option value="fruit">Fruit</option>
                        <option value="legume">Legume</option>
                        <option value="oilseed">Oilseed</option>
                    </select>
                    @error('crop_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Field Area (acres) *</label>
                    <input type="number" name="field_area" class="form-control @error('field_area') is-invalid @enderror" step="0.1" min="0.1" value="{{ old('field_area') }}" required>
                    @error('field_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Growth Stage *</label>
                    <select name="growth_stage" class="form-select @error('growth_stage') is-invalid @enderror" required>
                        <option value="">Select stage...</option>
                        <option value="Germination">Germination</option>
                        <option value="Seedling">Seedling</option>
                        <option value="Vegetative">Vegetative</option>
                        <option value="Tillering">Tillering</option>
                        <option value="Transplanting">Transplanting</option>
                        <option value="Flowering">Flowering</option>
                        <option value="Boll Formation">Boll Formation</option>
                        <option value="Pod Filling">Pod Filling</option>
                        <option value="Tuber Initiation">Tuber Initiation</option>
                        <option value="Grand Growth">Grand Growth</option>
                        <option value="Grain Filling">Grain Filling</option>
                        <option value="Maturity">Maturity</option>
                    </select>
                    @error('growth_stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Planting Date *</label>
                    <input type="date" name="planting_date" class="form-control @error('planting_date') is-invalid @enderror" value="{{ old('planting_date') }}" required>
                    @error('planting_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Expected Harvest *</label>
                    <input type="date" name="expected_harvest" class="form-control @error('expected_harvest') is-invalid @enderror" value="{{ old('expected_harvest') }}" required>
                    @error('expected_harvest')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Linked Soil Test *</label>
                    <select name="soil_test_id" class="form-select @error('soil_test_id') is-invalid @enderror" required>
                        <option value="">Select soil test...</option>
                        @foreach($soilTests as $test)
                        <option value="{{ $test->_id }}" {{ old('soil_test_id') == $test->_id ? 'selected' : '' }}>
                            {{ $test->field_name }} — Grade {{ $test->health_grade }} ({{ $test->test_date?->format('d M Y') }})
                        </option>
                        @endforeach
                    </select>
                    @error('soil_test_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($soilTests->isEmpty())
                    <div class="form-text text-warning"><i class="bi bi-exclamation-triangle me-1"></i>No soil tests found. <a href="{{ route('soil.create') }}">Add a soil test first</a>.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg">Save Crop</button>
        <a href="{{ route('crops.index') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
    </div>
</form>
</div>
<div class="col-lg-4">
    <div class="card shadow-sm sticky-top" style="top:80px;" x-show="cropName">
        <div class="card-header"><h6 class="mb-0">Nutrient Requirements</h6></div>
        <div class="card-body">
            <p class="text-muted small mb-3">Typical requirements for <strong x-text="cropName"></strong>:</p>
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div class="p-2 rounded" style="background:#f0fdf4;">
                        <div class="small text-muted">Nitrogen</div>
                        <div class="fw-bold text-success" x-text="requirements.N + ' kg/ha'"></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded" style="background:#fffbeb;">
                        <div class="small text-muted">Phosphorus</div>
                        <div class="fw-bold text-warning" x-text="requirements.P + ' kg/ha'"></div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded" style="background:#eff6ff;">
                        <div class="small text-muted">Potassium</div>
                        <div class="fw-bold text-primary" x-text="requirements.K + ' kg/ha'"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
const cropRequirements = {
    'Wheat': {N:120,P:60,K:40,type:'cereal'}, 'Rice': {N:100,P:50,K:50,type:'cereal'},
    'Corn': {N:150,P:75,K:60,type:'cereal'}, 'Cotton': {N:120,P:60,K:60,type:'oilseed'},
    'Sugarcane': {N:250,P:85,K:125,type:'cereal'}, 'Tomato': {N:180,P:80,K:180,type:'vegetable'},
    'Potato': {N:150,P:100,K:200,type:'vegetable'}, 'Mustard': {N:80,P:40,K:30,type:'oilseed'},
    'Soybean': {N:30,P:60,K:40,type:'legume'}, 'Onion': {N:100,P:50,K:100,type:'vegetable'}
};
function cropForm() {
    return {
        cropName: '{{ old("crop_name", "") }}',
        cropType: '{{ old("crop_type", "") }}',
        requirements: {N:0,P:0,K:0},
        updateCropType() {
            const r = cropRequirements[this.cropName];
            if(r) { this.cropType = r.type; this.requirements = r; }
        }
    }
}
</script>
@endpush
