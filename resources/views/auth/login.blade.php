@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<h4 class="fw-bold mb-1" style="color:var(--green-dark);">Welcome Back</h4>
<p class="text-muted mb-4">Sign in to your FertilizerIQ account</p>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-medium">Email Address</label>
        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
               placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-medium">Password</label>
        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror"
               placeholder="••••••••" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-muted" for="remember">Remember me</label>
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Sign In</button>
    <p class="text-center text-muted">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none fw-medium" style="color:var(--green-dark);">Register here</a></p>
</form>
<div class="mt-4 p-3 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
    <p class="small text-muted mb-1"><strong>Demo Credentials:</strong></p>
    <p class="small mb-0">Admin: admin@example.com / password</p>
    <p class="small mb-0">Farmer: farmer1@example.com / password</p>
</div>
@endsection
