<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FertilizerIQ') — Sustainable Farming</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="guest-layout">
    <div class="guest-left d-none d-lg-flex">
        <div class="guest-left-content">
            <div class="guest-logo mb-4">
                <i class="bi bi-flower3 text-white" style="font-size:2.5rem;"></i>
                <span class="ms-2 text-white fw-bold fs-4">FertilizerIQ</span>
            </div>
            <h1 class="guest-tagline">Grow Smarter.<br>Farm Sustainably.</h1>
            <p class="guest-subtitle">AI-powered fertilizer recommendations based on your soil, crop & weather data.</p>
            <ul class="guest-features list-unstyled mt-4">
                <li><i class="bi bi-check-circle-fill me-2"></i> Soil health analysis & grading</li>
                <li><i class="bi bi-check-circle-fill me-2"></i> Smart fertilizer recommendations</li>
                <li><i class="bi bi-check-circle-fill me-2"></i> Weather-aware planning</li>
            </ul>
        </div>
    </div>
    <div class="guest-right">
        <div class="guest-form-wrap">
            <div class="text-center mb-4 d-lg-none">
                <i class="bi bi-flower3" style="font-size:2rem;color:var(--green-dark);"></i>
                <span class="ms-2 fw-bold fs-5" style="color:var(--green-dark);">FertilizerIQ</span>
            </div>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
            <div class="text-center mt-4 text-muted small">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted">← Back to Home</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
