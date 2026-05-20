@extends('layouts.guest')
@section('title', 'Register')
@section('content')
<h4 class="fw-bold mb-1" style="color:var(--green-dark);">Create Account</h4>
<p class="text-muted mb-4">Join thousands of farmers growing smarter</p>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-medium">Full Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Rajinder Singh" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Email Address</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <label class="form-label fw-medium">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+91-9876543210">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-medium">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="Ludhiana, Punjab">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
        <label class="form-label fw-medium">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Create Account</button>
    <p class="text-center text-muted">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-medium" style="color:var(--green-dark);">Sign in</a></p>
</form>
@endsection
