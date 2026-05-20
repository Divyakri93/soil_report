<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FertilizerIQ — Sustainable Farming Starts Here</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="welcome-page">

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg fixed-top welcome-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <i class="bi bi-flower3 me-2" style="color:var(--amber);font-size:1.5rem;"></i>
            <span class="fw-bold text-white" style="font-family:'DM Serif Display',serif;">FertilizerIQ</span>
        </a>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Sign In</a>
            <a href="{{ route('register') }}" class="btn btn-warning btn-sm text-dark fw-bold">Get Started</a>
        </div>
    </div>
</nav>

{{-- Hero Section --}}
<section class="hero-section">
    <div class="hero-particles"></div>
    <div class="container text-center hero-content">
        <div class="hero-badge mb-4"><i class="bi bi-flower3 me-2"></i>Sustainable Farming Starts Here</div>
        <h1 class="hero-title">Grow Smarter.<br>Farm Sustainably.</h1>
        <p class="hero-subtitle">AI-powered fertilizer recommendations based on your soil, crop & weather data. Maximize yield while minimizing environmental impact.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 fw-bold text-dark">Get Started Free</a>
            <a href="#how-it-works" class="btn btn-outline-light btn-lg px-5">Learn How It Works</a>
        </div>
        <div class="hero-scroll mt-5"><i class="bi bi-chevron-down"></i></div>
    </div>
</section>

{{-- Stats Bar --}}
<section class="stats-bar">
    <div class="container">
        <div class="row g-0 text-center">
            <div class="col-6 col-md-3 stat-item"><div class="stat-number">10,000+</div><div class="stat-text">Farmers</div></div>
            <div class="col-6 col-md-3 stat-item"><div class="stat-number">95%</div><div class="stat-text">Report Yield Boost</div></div>
            <div class="col-6 col-md-3 stat-item"><div class="stat-number">40%</div><div class="stat-text">Less Fertilizer Waste</div></div>
            <div class="col-6 col-md-3 stat-item"><div class="stat-number">₹2.3Cr</div><div class="stat-text">Saved Monthly</div></div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="features-section py-5" id="features">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">Everything You Need to Farm Smarter</h2>
            <p class="text-muted">Comprehensive tools for modern, sustainable agriculture</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🧪</div>
                    <h5>Soil Health Analysis</h5>
                    <p class="text-muted">Radar charts, deficiency detection, and health grading (A-D) based on pH, N, P, K levels.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">💡</div>
                    <h5>Smart Recommendations</h5>
                    <p class="text-muted">AI-powered fertilizer selection prioritizing bio > organic > chemical for sustainability.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🌤</div>
                    <h5>Weather-Aware Planning</h5>
                    <p class="text-muted">7-day forecast integration with automatic fertilizer adjustments for rain and temperature.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- How It Works --}}
<section class="how-section py-5" id="how-it-works" style="background:var(--gray-50);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">How It Works</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 text-center">
                <div class="step-number">1</div>
                <h5 class="mt-3">Add Soil Data</h5>
                <p class="text-muted">Enter your field's pH, nitrogen, phosphorus, and potassium levels from a soil test.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="step-number">2</div>
                <h5 class="mt-3">Get Recommendations</h5>
                <p class="text-muted">Our algorithm calculates exact fertilizer quantities, costs, and application schedules.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="step-number">3</div>
                <h5 class="mt-3">Track Yield Improvement</h5>
                <p class="text-muted">Monitor your sustainability score and estimated yield improvements over time.</p>
            </div>
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="testimonials-section py-5">
    <div class="container py-4">
        <div class="text-center mb-5"><h2 class="section-title">What Farmers Say</h2></div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimonial-avatar">RS</div>
                        <div class="ms-3"><div class="fw-bold">Rajinder Singh</div><div class="small text-muted">Ludhiana, Punjab</div></div>
                    </div>
                    <div class="text-warning mb-2">★★★★★</div>
                    <p class="text-muted">"My wheat yield increased by 35% after following the recommendations. The weather alerts saved my crop from nitrogen leaching."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimonial-avatar">MD</div>
                        <div class="ms-3"><div class="fw-bold">Meena Devi</div><div class="small text-muted">Agra, Uttar Pradesh</div></div>
                    </div>
                    <div class="text-warning mb-2">★★★★★</div>
                    <p class="text-muted">"The soil health grading helped me understand exactly what my fields needed. Saved ₹15,000 on unnecessary fertilizers."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimonial-avatar">VY</div>
                        <div class="ms-3"><div class="fw-bold">Vikram Yadav</div><div class="small text-muted">Lucknow, UP</div></div>
                    </div>
                    <div class="text-warning mb-2">★★★★☆</div>
                    <p class="text-muted">"The bio-fertilizer recommendations reduced my chemical usage by 40%. My soil health grade improved from C to B in one season."</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="welcome-footer py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-flower3 me-2 text-warning fs-5"></i>
                    <span class="fw-bold text-white" style="font-family:'DM Serif Display',serif;">FertilizerIQ</span>
                </div>
                <p class="text-muted small mb-0">Sustainable farming for a better tomorrow.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('login') }}" class="text-muted small text-decoration-none">Login</a>
                    <a href="{{ route('register') }}" class="text-muted small text-decoration-none">Register</a>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <p class="text-muted small mb-0">© {{ date('Y') }} FertilizerIQ. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
