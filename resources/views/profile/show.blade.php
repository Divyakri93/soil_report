@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="page-header mb-4"><h2 class="page-title">My Profile</h2></div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm text-center p-4">
            @if($user->profile_photo)
            <img src="{{ asset('storage/avatars/' . $user->profile_photo) }}" class="rounded-circle mx-auto mb-3" style="width:80px;height:80px;object-fit:cover;">
            @else
            <div class="avatar-lg mx-auto mb-3">{{ $user->initials }}</div>
            @endif
            <h5>{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="badge bg-success">{{ ucfirst($user->role) }}</span>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header"><h6 class="mb-0">Edit Profile</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $user->location) }}" placeholder="Village, District, State">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12"><hr><h6 class="text-muted">Change Password (leave blank to keep current)</h6></div>
                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
