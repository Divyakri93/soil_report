@extends('layouts.app')
@section('title', 'Edit Crop')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('crops.show', $crop->_id) }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">Edit: {{ $crop->crop_name }}</h2>
</div>
<div class="card shadow-sm" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('crops.update', $crop->_id) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Crop Name *</label>
                    <select name="crop_name" class="form-select" required>
                        @foreach($cropNames as $name)
                        <option value="{{ ucfirst($name) }}" {{ $crop->crop_name == ucfirst($name) ? 'selected' : '' }}>{{ ucfirst($name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Crop Type *</label>
                    <select name="crop_type" class="form-select" required>
                        <option value="cereal" {{ $crop->crop_type=='cereal'?'selected':'' }}>Cereal</option>
                        <option value="vegetable" {{ $crop->crop_type=='vegetable'?'selected':'' }}>Vegetable</option>
                        <option value="fruit" {{ $crop->crop_type=='fruit'?'selected':'' }}>Fruit</option>
                        <option value="legume" {{ $crop->crop_type=='legume'?'selected':'' }}>Legume</option>
                        <option value="oilseed" {{ $crop->crop_type=='oilseed'?'selected':'' }}>Oilseed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Field Area (acres) *</label>
                    <input type="number" name="field_area" class="form-control" step="0.1" min="0.1" value="{{ old('field_area', $crop->field_area) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Growth Stage *</label>
                    <input type="text" name="growth_stage" class="form-control" value="{{ old('growth_stage', $crop->growth_stage) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ $crop->status=='active'?'selected':'' }}>Active</option>
                        <option value="completed" {{ $crop->status=='completed'?'selected':'' }}>Completed</option>
                        <option value="failed" {{ $crop->status=='failed'?'selected':'' }}>Failed</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Planting Date *</label>
                    <input type="date" name="planting_date" class="form-control" value="{{ old('planting_date', $crop->planting_date?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Expected Harvest *</label>
                    <input type="date" name="expected_harvest" class="form-control" value="{{ old('expected_harvest', $crop->expected_harvest?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Linked Soil Test *</label>
                    <select name="soil_test_id" class="form-select" required>
                        @foreach($soilTests as $test)
                        <option value="{{ $test->_id }}" {{ $crop->soil_test_id == $test->_id ? 'selected' : '' }}>
                            {{ $test->field_name }} — Grade {{ $test->health_grade }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Crop</button>
                <a href="{{ route('crops.show', $crop->_id) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
