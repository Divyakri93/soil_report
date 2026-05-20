@extends('layouts.app')
@section('title', 'Fertilizers')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Fertilizer Database</h2>
    <a href="{{ route('admin.fertilizers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Fertilizer</a>
</div>
<div class="card shadow-sm">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search fertilizer..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="chemical" {{ request('type')=='chemical'?'selected':'' }}>Chemical</option>
                    <option value="organic" {{ request('type')=='organic'?'selected':'' }}>Organic</option>
                    <option value="bio" {{ request('type')=='bio'?'selected':'' }}>Bio</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Type</th><th>N%</th><th>P%</th><th>K%</th><th>Price/kg</th><th>Available</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($fertilizers as $f)
                <tr>
                    <td><strong>{{ $f->name }}</strong></td>
                    <td><span class="badge fert-type-{{ $f->type }}">{{ ucfirst($f->type) }}</span></td>
                    <td>{{ $f->composition['nitrogen_pct'] ?? 0 }}%</td>
                    <td>{{ $f->composition['phosphorus_pct'] ?? 0 }}%</td>
                    <td>{{ $f->composition['potassium_pct'] ?? 0 }}%</td>
                    <td>₹{{ number_format($f->price_per_kg, 0) }}</td>
                    <td><span class="badge {{ $f->is_available ? 'bg-success' : 'bg-secondary' }}">{{ $f->is_available ? 'Yes' : 'No' }}</span></td>
                    <td>
                        <a href="{{ route('admin.fertilizers.edit', $f->_id) }}" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.fertilizers.destroy', $f->_id) }}" class="d-inline" onsubmit="return confirm('Delete this fertilizer?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No fertilizers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $fertilizers->links() }}</div>
</div>
@endsection
