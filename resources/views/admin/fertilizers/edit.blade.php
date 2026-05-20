@extends('layouts.app')
@section('title', 'Edit Fertilizer')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('admin.fertilizers.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">Edit: {{ $fertilizer->name }}</h2>
</div>
<div class="card shadow-sm" style="max-width:700px;" x-data="fertForm()">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.fertilizers.update', $fertilizer->_id) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Fertilizer Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $fertilizer->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="chemical" {{ $fertilizer->type=='chemical'?'selected':'' }}>Chemical</option>
                        <option value="organic" {{ $fertilizer->type=='organic'?'selected':'' }}>Organic</option>
                        <option value="bio" {{ $fertilizer->type=='bio'?'selected':'' }}>Bio</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nitrogen (N%)</label>
                    <input type="number" name="nitrogen_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('nitrogen_pct', $fertilizer->composition['nitrogen_pct'] ?? 0) }}" x-model="n" @input="updateTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phosphorus (P%)</label>
                    <input type="number" name="phosphorus_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('phosphorus_pct', $fertilizer->composition['phosphorus_pct'] ?? 0) }}" x-model="p" @input="updateTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Potassium (K%)</label>
                    <input type="number" name="potassium_pct" class="form-control" step="0.1" min="0" max="100" value="{{ old('potassium_pct', $fertilizer->composition['potassium_pct'] ?? 0) }}" x-model="k" @input="updateTotal()">
                </div>
                <div class="col-12"><div class="alert alert-info py-2 small">Total NPK: <strong x-text="total + '%'"></strong></div></div>
                <div class="col-md-6">
                    <label class="form-label">Price per kg (₹) *</label>
                    <input type="number" name="price_per_kg" class="form-control" step="0.01" min="0" value="{{ old('price_per_kg', $fertilizer->price_per_kg) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Application Method</label>
                    <input type="text" name="application_method" class="form-control" value="{{ old('application_method', $fertilizer->application_method) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Suitable Crops</label>
                    <input type="text" name="suitable_crops_text" class="form-control" value="{{ old('suitable_crops_text', implode(', ', $fertilizer->suitable_crops ?? [])) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $fertilizer->description) }}</textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_available" id="isAvailable" value="1" {{ $fertilizer->is_available ? 'checked' : '' }}>
                        <label class="form-check-label" for="isAvailable">Available</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Update Fertilizer</button>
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
        n: {{ $fertilizer->composition['nitrogen_pct'] ?? 0 }},
        p: {{ $fertilizer->composition['phosphorus_pct'] ?? 0 }},
        k: {{ $fertilizer->composition['potassium_pct'] ?? 0 }},
        get total() { return parseFloat(this.n||0) + parseFloat(this.p||0) + parseFloat(this.k||0); },
        updateTotal() {}
    }
}
document.querySelector('form').addEventListener('submit', function() {
    const text = document.querySelector('[name=suitable_crops_text]').value;
    const crops = text.split(',').map(s => s.trim()).filter(Boolean);
    crops.forEach(crop => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'suitable_crops[]'; inp.value = crop;
        this.appendChild(inp);
    });
});
</script>
@endpush
