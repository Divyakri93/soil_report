@extends('layouts.app')
@section('title', 'Manage Users')
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Manage Users</h2>
</div>
<div class="card shadow-sm">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search name or email..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="farmer" {{ request('role')=='farmer'?'selected':'' }}>Farmer</option>
                    <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>User</th><th>Email</th><th>Role</th><th>Location</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td><div class="d-flex align-items-center"><div class="avatar-sm me-2">{{ $user->initials }}</div><strong>{{ $user->name }}</strong></div></td>
                    <td class="text-muted small">{{ $user->email }}</td>
                    <td><span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-success' }}">{{ ucfirst($user->role) }}</span></td>
                    <td class="small">{{ $user->location ?? '—' }}</td>
                    <td><span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="small text-muted">{{ $user->created_at?->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user->_id) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.users.edit', $user->_id) }}" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->_id) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@endsection
