@extends('layouts.app')
@section('title', 'Add Fertilizer')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('admin.fertilizers.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">Add New Fertilizer</h2>
</div>
<div class="card shadow-sm" style="max-width:700px;" x-data="fertForm()">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.fertilizers.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Fertilizer Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="chemical" {{ old('type')=='chemical'?'selected':'' }}>Chemical</option>
                        <option value="organic" {{ old('type')=='organic'?'selected':'' }}>Organic</option>
                        <option value="bio" {{ old('type')=='bio'?'selected':'' }}>Bio</option>
                    </select>
                </div>
                <div class="col-12"><h6 class="text-muted">NPK Composition (%)</h6></div>
                <div class="col-md-4">
                    <label class="form-label">Nitrogen (N%)</label>
                    <input type="number" name="nitrogen_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('nitrogen_pct', 0) }}" x-model="n" @input="updateTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phosphorus (P%)</label>
                    <input type="number" name="phosphorus_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('phosphorus_pct', 0) }}" x-model="p" @input="updateTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Potassium (K%)</label>
                    <input type="number" name="potassium_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('potassium_pct', 0) }}" x-model="k" @input="updateTotal()">
                </div>
                <div class="col-12">
                    <div class="alert alert-info py-2 small">Total NPK: <strong x-text="total + '%'"></strong></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Price per kg (₹) *</label>
                    <input type="number" name="price_per_kg" class="form-control @error('price_per_kg') is-invalid @enderror" step="0.01" min="0" value="{{ old('price_per_kg') }}" required>
                    @error('price_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Application Method</label>
                    <input type="text" name="application_method" class="form-control" value="{{ old('application_method', 'Broadcast') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Suitable Crops (comma-separated or "all crops")</label>
                    <input type="text" name="suitable_crops_text" class="form-control" value="{{ old('suitable_crops_text', 'all crops') }}" placeholder="wheat, rice, corn or all crops">
                    <input type="hidden" name="suitable_crops[]" id="suitableCropsHidden">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_available" id="isAvailable" value="1" checked>
                        <label class="form-check-label" for="isAvailable">Available for recommendations</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Add Fertilizer</button>
                <a href="{{ route('admin.fertilizers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function fertForm() {
    return {
        n: {{ old('nitrogen_pct', 0) }},
        p: {{ old('phosphorus_pct', 0) }},
        k: {{ old('potassium_pct', 0) }},
        total: {{ old('nitrogen_pct', 0) + old('phosphorus_pct', 0) + old('potassium_pct', 0) }},
        updateTotal() { this.total = parseFloat(this.n||0) + parseFloat(this.p||0) + parseFloat(this.k||0); }
    }
}
document.querySelector('form').addEventListener('submit', function() {
    const text = document.querySelector('[name=suitable_crops_text]').value;
    const crops = text.split(',').map(s => s.trim()).filter(Boolean);
    const hidden = document.getElementById('suitableCropsHidden');
    hidden.name = '';
    crops.forEach((crop, i) => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'suitable_crops[]'; inp.value = crop;
        document.querySelector('form').appendChild(inp);
    });
});
</script>
@endpush
