@extends('layouts.app')
@section('title', 'Edit Soil Test')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('soil.show', $soilTest->_id) }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">Edit: {{ $soilTest->field_name }}</h2>
</div>
<div class="row g-4" x-data="soilForm()">
<div class="col-lg-8">
<form method="POST" action="{{ route('soil.update', $soilTest->_id) }}">
    @csrf @method('PUT')
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0">Field Information</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Field Name *</label>
                    <input type="text" name="field_name" class="form-control" value="{{ old('field_name', $soilTest->field_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location Address</label>
                    <input type="text" name="location_address" class="form-control" value="{{ old('location_address', $soilTest->location['address'] ?? '') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Latitude</label>
                    <input type="number" name="lat" id="lat" class="form-control" step="any" value="{{ old('lat', $soilTest->location['lat'] ?? '') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Longitude</label>
                    <input type="number" name="lng" id="lng" class="form-control" step="any" value="{{ old('lng', $soilTest->location['lng'] ?? '') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-success w-100" onclick="getLocation()"><i class="bi bi-crosshair"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0">Soil Parameters</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">pH Level *</label>
                    <div class="d-flex gap-3 align-items-center">
                        <input type="range" class="form-range flex-grow-1" min="0" max="14" step="0.1" x-model="ph" @input="updatePh()">
                        <input type="number" class="form-control" style="width:80px;" min="0" max="14" step="0.1" x-model="ph">
                    </div>
                    <input type="hidden" name="ph_level" :value="ph">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nitrogen (kg/ha) *</label>
                    <input type="number" name="nitrogen" class="form-control" step="0.1" min="0" max="1000" value="{{ old('nitrogen', $soilTest->nitrogen) }}" x-model="n" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phosphorus (kg/ha) *</label>
                    <input type="number" name="phosphorus" class="form-control" step="0.1" min="0" max="500" value="{{ old('phosphorus', $soilTest->phosphorus) }}" x-model="p" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Potassium (kg/ha) *</label>
                    <input type="number" name="potassium" class="form-control" step="0.1" min="0" max="1000" value="{{ old('potassium', $soilTest->potassium) }}" x-model="k" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Organic Matter (%)</label>
                    <input type="number" name="organic_matter" class="form-control" step="0.1" min="0" max="100" value="{{ old('organic_matter', $soilTest->organic_matter) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Moisture Content (%)</label>
                    <input type="number" name="moisture_content" class="form-control" step="0.1" min="0" max="100" value="{{ old('moisture_content', $soilTest->moisture_content) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Test Date *</label>
                    <input type="date" name="test_date" class="form-control" value="{{ old('test_date', $soilTest->test_date?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $soilTest->notes) }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg">Update Soil Test</button>
        <a href="{{ route('soil.show', $soilTest->_id) }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
    </div>
</form>
</div>
<div class="col-lg-4">
    <div class="card shadow-sm sticky-top" style="top:80px;">
        <div class="card-header"><h6 class="mb-0">Live Health Preview</h6></div>
        <div class="card-body text-center">
            <div class="health-score-ring mx-auto mb-3" :style="'--score:' + liveScore">
                <div class="health-score-inner"><div class="health-score-value" x-text="liveScore"></div><div class="health-score-label">/ 100</div></div>
            </div>
            <div class="grade-badge" :class="'grade-' + liveGrade.toLowerCase()" x-text="liveGrade + ' — ' + liveGradeLabel"></div>
        </div>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
function soilForm() {
    return {
        ph: {{ old('ph_level', $soilTest->ph_level) }},
        n: {{ old('nitrogen', $soilTest->nitrogen) }},
        p: {{ old('phosphorus', $soilTest->phosphorus) }},
        k: {{ old('potassium', $soilTest->potassium) }},
        get phScore() { const v = parseFloat(this.ph); if(v>=6&&v<=7) return 25; if((v>=5.5&&v<6)||(v>7&&v<=7.5)) return 15; return 5; },
        get nScore() { const v = parseFloat(this.n); if(v>280) return 25; if(v>=140) return 15; return 5; },
        get pScore() { const v = parseFloat(this.p); if(v>56) return 25; if(v>=28) return 15; return 5; },
        get kScore() { const v = parseFloat(this.k); if(v>336) return 25; if(v>=168) return 15; return 5; },
        get liveScore() { return this.phScore + this.nScore + this.pScore + this.kScore; },
        get liveGrade() { const s = this.liveScore; if(s>=80) return 'A'; if(s>=60) return 'B'; if(s>=40) return 'C'; return 'D'; },
        get liveGradeLabel() { return {A:'Excellent',B:'Good',C:'Fair',D:'Poor'}[this.liveGrade]; },
        updatePh() {}
    }
}
function getLocation() {
    if(navigator.geolocation) navigator.geolocation.getCurrentPosition(pos => {
        document.getElementById('lat').value = pos.coords.latitude.toFixed(6);
        document.getElementById('lng').value = pos.coords.longitude.toFixed(6);
    });
}
</script>
@endpush
