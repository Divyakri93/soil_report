<!DOCTYPE html>
<html lang="en" x-data="appData()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — FertilizerIQ</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar" :class="{ 'sidebar-collapsed': !sidebarOpen }">
    <div class="sidebar-header">
        <i class="bi bi-flower3 sidebar-logo-icon"></i>
        <span class="sidebar-logo-text">FertilizerIQ</span>
    </div>
    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Users</span>
            </a>
            <a href="{{ route('admin.fertilizers.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.fertilizers.*') ? 'active' : '' }}">
                <i class="bi bi-capsule"></i><span>Fertilizers</span>
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('soil.index') }}" class="sidebar-nav-item {{ request()->routeIs('soil.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i><span>Soil Tests</span>
            </a>
            <a href="{{ route('crops.index') }}" class="sidebar-nav-item {{ request()->routeIs('crops.*') ? 'active' : '' }}">
                <i class="bi bi-flower1"></i><span>Crops</span>
            </a>
            <a href="{{ route('recommendations.index') }}" class="sidebar-nav-item {{ request()->routeIs('recommendations.*') ? 'active' : '' }}">
                <i class="bi bi-lightbulb"></i><span>Recommendations</span>
            </a>
            <a href="{{ route('weather.index') }}" class="sidebar-nav-item {{ request()->routeIs('weather.*') ? 'active' : '' }}">
                <i class="bi bi-cloud-sun"></i><span>Weather</span>
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i><span>Reports</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="sidebar-nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i><span>Notifications</span>
                <span class="sidebar-badge" x-show="notifCount > 0" x-text="notifCount"></span>
            </a>
        @endif
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ auth()->user()->initials }}</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role badge bg-warning text-dark">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<div class="main-wrapper" :class="{ 'main-expanded': !sidebarOpen }">
    {{-- Top Header --}}
    <header class="top-header">
        <div class="header-left">
            <button class="hamburger-btn" @click="sidebarOpen = !sidebarOpen">
                <i class="bi bi-list fs-4"></i>
            </button>
            <nav aria-label="breadcrumb" class="ms-3 d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="header-right">
            <div class="header-weather d-none d-md-flex align-items-center me-3">
                <i class="bi bi-thermometer-half text-warning me-1"></i>
                <span class="small text-muted">28°C Punjab</span>
            </div>
            @if(!auth()->user()->isAdmin())
            <a href="{{ route('notifications.index') }}" class="header-notif-btn me-2 position-relative">
                <i class="bi bi-bell fs-5"></i>
                <span class="notif-badge position-absolute" x-show="notifCount > 0" x-text="notifCount"></span>
            </a>
            @endif
            <div class="dropdown">
                <button class="header-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="header-avatar">{{ auth()->user()->initials }}</div>
                    <span class="d-none d-md-inline ms-2">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @if(!auth()->user()->isAdmin())
                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flash-toast flash-success" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flash-toast flash-error" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
    </div>
    @endif

    {{-- Page Content --}}
    <main class="main-content">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
