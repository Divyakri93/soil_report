@extends('layouts.app')
@section('title', 'Add Soil Test')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('soil.index') }}">Soil Tests</a></li>
<li class="breadcrumb-item active">Add New</li>
@endsection
@section('content')
<div class="page-header mb-4">
    <h2 class="page-title">Add Soil Test</h2>
    <p class="text-muted">Record your field's soil analysis data</p>
</div>
<div class="row g-4" x-data="soilForm()">
<div class="col-lg-8">
<form method="POST" action="{{ route('soil.store') }}">
    @csrf
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Field Information</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Field Name *</label>
                    <input type="text" name="field_name" class="form-control @error('field_name') is-invalid @enderror" value="{{ old('field_name') }}" placeholder="e.g. North Field" required>
                    @error('field_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location Address</label>
                    <input type="text" name="location_address" class="form-control" value="{{ old('location_address') }}" placeholder="Village, District, State">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Latitude</label>
                    <input type="number" name="lat" id="lat" class="form-control" step="any" value="{{ old('lat') }}" placeholder="30.7333">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Longitude</label>
                    <input type="number" name="lng" id="lng" class="form-control" step="any" value="{{ old('lng') }}" placeholder="76.7794">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-success w-100" onclick="getLocation()"><i class="bi bi-crosshair"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-flask me-2"></i>Soil Parameters</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">pH Level * <span class="badge ms-2" :class="phBadgeClass" x-text="phLabel"></span></label>
                    <div class="d-flex gap-3 align-items-center">
                        <input type="range" name="ph_level" class="form-range flex-grow-1" min="0" max="14" step="0.1"
                               value="{{ old('ph_level', 7) }}" x-model="ph" @input="updatePh()">
                        <input type="number" class="form-control" style="width:80px;" min="0" max="14" step="0.1"
                               x-model="ph" @input="updatePh()" name="ph_display">
                    </div>
                    <input type="hidden" name="ph_level" :value="ph">
                    <div class="ph-indicator mt-2" :class="phColorClass">pH <span x-text="ph"></span> — <span x-text="phLabel"></span></div>
                    @error('ph_level')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nitrogen (kg/ha) * <span class="npk-status-badge" :class="nStatusClass" x-text="nStatus"></span></label>
                    <input type="number" name="nitrogen" class="form-control @error('nitrogen') is-invalid @enderror"
                           step="0.1" min="0" max="1000" value="{{ old('nitrogen') }}" x-model="n" @input="updateN()" required>
                    @error('nitrogen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phosphorus (kg/ha) * <span class="npk-status-badge" :class="pStatusClass" x-text="pStatus"></span></label>
                    <input type="number" name="phosphorus" class="form-control @error('phosphorus') is-invalid @enderror"
                           step="0.1" min="0" max="500" value="{{ old('phosphorus') }}" x-model="p" @input="updateP()" required>
                    @error('phosphorus')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Potassium (kg/ha) * <span class="npk-status-badge" :class="kStatusClass" x-text="kStatus"></span></label>
                    <input type="number" name="potassium" class="form-control @error('potassium') is-invalid @enderror"
                           step="0.1" min="0" max="1000" value="{{ old('potassium') }}" x-model="k" @input="updateK()" required>
                    @error('potassium')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-droplet me-2"></i>Additional Parameters</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Organic Matter (%)</label>
                    <input type="number" name="organic_matter" class="form-control" step="0.1" min="0" max="100" value="{{ old('organic_matter') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Moisture Content (%)</label>
                    <input type="number" name="moisture_content" class="form-control" step="0.1" min="0" max="100" value="{{ old('moisture_content') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Test Date *</label>
                    <input type="date" name="test_date" class="form-control @error('test_date') is-invalid @enderror"
                           value="{{ old('test_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                    @error('test_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Any additional observations...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg me-1"></i>Save Soil Test</button>
        <a href="{{ route('soil.index') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
    </div>
</form>
</div>

{{-- Live Preview Panel --}}
<div class="col-lg-4">
    <div class="card shadow-sm sticky-top" style="top:80px;">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-eye me-2"></i>Live Health Preview</h6></div>
        <div class="card-body text-center">
            <div class="health-score-ring mx-auto mb-3" :style="'--score:' + liveScore">
                <div class="health-score-inner">
                    <div class="health-score-value" x-text="liveScore"></div>
                    <div class="health-score-label">/ 100</div>
                </div>
            </div>
            <div class="grade-badge mb-3" :class="'grade-' + liveGrade.toLowerCase()" x-text="liveGrade + ' — ' + liveGradeLabel"></div>
            <div class="text-start">
                <div class="d-flex justify-content-between mb-1"><small>pH Score</small><small x-text="phScore + '/25'"></small></div>
                <div class="progress mb-2" style="height:4px;"><div class="progress-bar bg-success" :style="'width:' + (phScore/25*100) + '%'"></div></div>
                <div class="d-flex justify-content-between mb-1"><small>Nitrogen Score</small><small x-text="nScore + '/25'"></small></div>
                <div class="progress mb-2" style="height:4px;"><div class="progress-bar bg-primary" :style="'width:' + (nScore/25*100) + '%'"></div></div>
                <div class="d-flex justify-content-between mb-1"><small>Phosphorus Score</small><small x-text="pScore + '/25'"></small></div>
                <div class="progress mb-2" style="height:4px;"><div class="progress-bar bg-warning" :style="'width:' + (pScore/25*100) + '%'"></div></div>
                <div class="d-flex justify-content-between mb-1"><small>Potassium Score</small><small x-text="kScore + '/25'"></small></div>
                <div class="progress" style="height:4px;"><div class="progress-bar bg-info" :style="'width:' + (kScore/25*100) + '%'"></div></div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script>
function soilForm() {
    return {
        ph: {{ old('ph_level', 7) }},
        n: {{ old('nitrogen', 0) }},
        p: {{ old('phosphorus', 0) }},
        k: {{ old('potassium', 0) }},
        get phScore() { const v = parseFloat(this.ph); if(v>=6&&v<=7) return 25; if((v>=5.5&&v<6)||(v>7&&v<=7.5)) return 15; return 5; },
        get nScore() { const v = parseFloat(this.n); if(v>280) return 25; if(v>=140) return 15; return 5; },
        get pScore() { const v = parseFloat(this.p); if(v>56) return 25; if(v>=28) return 15; return 5; },
        get kScore() { const v = parseFloat(this.k); if(v>336) return 25; if(v>=168) return 15; return 5; },
        get liveScore() { return this.phScore + this.nScore + this.pScore + this.kScore; },
        get liveGrade() { const s = this.liveScore; if(s>=80) return 'A'; if(s>=60) return 'B'; if(s>=40) return 'C'; return 'D'; },
        get liveGradeLabel() { const g = this.liveGrade; return {A:'Excellent',B:'Good',C:'Fair',D:'Poor'}[g]; },
        get phBadgeClass() { const v = parseFloat(this.ph); if(v>=6&&v<=7) return 'bg-success text-white'; if((v>=5.5&&v<6)||(v>7&&v<=7.5)) return 'bg-warning text-dark'; return 'bg-danger text-white'; },
        get phLabel() { const v = parseFloat(this.ph); if(v<5.5) return 'Very Acidic'; if(v<6) return 'Acidic'; if(v<=7) return 'Optimal'; if(v<=7.5) return 'Slightly Alkaline'; if(v<=8.5) return 'Alkaline'; return 'Very Alkaline'; },
        get phColorClass() { const v = parseFloat(this.ph); if(v>=6&&v<=7) return 'ph-optimal'; if((v>=5.5&&v<6)||(v>7&&v<=7.5)) return 'ph-warning'; return 'ph-danger'; },
        get nStatus() { const v = parseFloat(this.n); if(v>280) return 'High'; if(v>=140) return 'Medium'; return 'Low'; },
        get pStatus() { const v = parseFloat(this.p); if(v>56) return 'High'; if(v>=28) return 'Medium'; return 'Low'; },
        get kStatus() { const v = parseFloat(this.k); if(v>336) return 'High'; if(v>=168) return 'Medium'; return 'Low'; },
        get nStatusClass() { return this.nStatus === 'High' ? 'status-high' : this.nStatus === 'Medium' ? 'status-medium' : 'status-low'; },
        get pStatusClass() { return this.pStatus === 'High' ? 'status-high' : this.pStatus === 'Medium' ? 'status-medium' : 'status-low'; },
        get kStatusClass() { return this.kStatus === 'High' ? 'status-high' : this.kStatus === 'Medium' ? 'status-medium' : 'status-low'; },
        updatePh() {}, updateN() {}, updateP() {}, updateK() {}
    }
}
function getLocation() {
    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            document.getElementById('lat').value = pos.coords.latitude.toFixed(6);
            document.getElementById('lng').value = pos.coords.longitude.toFixed(6);
        });
    }
}
</script>
@endpush
