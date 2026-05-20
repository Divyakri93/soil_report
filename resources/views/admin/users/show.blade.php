@extends('layouts.app')
@section('title', 'User Details')
@section('content')
<div class="page-header mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h2 class="page-title">{{ $user->name }}</h2>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            <div class="avatar-lg mx-auto mb-3">{{ $user->initials }}</div>
            <h5>{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-success' }} mb-2">{{ ucfirst($user->role) }}</span>
            <p class="small text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $user->location ?? 'Not set' }}</p>
            <p class="small text-muted"><i class="bi bi-phone me-1"></i>{{ $user->phone ?? 'Not set' }}</p>
            <a href="{{ route('admin.users.edit', $user->_id) }}" class="btn btn-primary btn-sm mt-2">Edit User</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><h6 class="mb-0">Recent Soil Tests</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Field</th><th>pH</th><th>N</th><th>P</th><th>K</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($soilTests as $test)
                        <tr>
                            <td>{{ $test->field_name }}</td>
                            <td>{{ $test->ph_level }}</td>
                            <td>{{ $test->nitrogen }}</td>
                            <td>{{ $test->phosphorus }}</td>
                            <td>{{ $test->potassium }}</td>
                            <td class="small text-muted">{{ $test->test_date?->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted">No soil tests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Recent Recommendations</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Crop</th><th>Yield Est.</th><th>Sustainability</th><th>Cost</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($recommendations as $rec)
                        <tr>
                            <td>{{ $rec->crop?->crop_name ?? '—' }}</td>
                            <td><span class="badge bg-success">+{{ $rec->yield_improvement_estimate }}%</span></td>
                            <td>{{ $rec->sustainability_score }}/100</td>
                            <td>₹{{ number_format($rec->total_cost, 0) }}</td>
                            <td class="small text-muted">{{ $rec->created_at?->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">No recommendations.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
