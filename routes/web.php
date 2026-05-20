<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SoilTestController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminFertilizerController;
use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', fn() => view('welcome'))->name('home');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Farmer routes
Route::middleware(['auth', 'role:farmer'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'farmer'])->name('dashboard');

    // Soil Tests
    Route::get('/soil-tests', [SoilTestController::class, 'index'])->name('soil.index');
    Route::get('/soil-tests/create', [SoilTestController::class, 'create'])->name('soil.create');
    Route::post('/soil-tests', [SoilTestController::class, 'store'])->name('soil.store');
    Route::get('/soil-tests/{id}', [SoilTestController::class, 'show'])->name('soil.show');
    Route::get('/soil-tests/{id}/edit', [SoilTestController::class, 'edit'])->name('soil.edit');
    Route::put('/soil-tests/{id}', [SoilTestController::class, 'update'])->name('soil.update');
    Route::delete('/soil-tests/{id}', [SoilTestController::class, 'destroy'])->name('soil.destroy');

    // Crops
    Route::get('/crops', [CropController::class, 'index'])->name('crops.index');
    Route::get('/crops/create', [CropController::class, 'create'])->name('crops.create');
    Route::post('/crops', [CropController::class, 'store'])->name('crops.store');
    Route::get('/crops/{id}', [CropController::class, 'show'])->name('crops.show');
    Route::get('/crops/{id}/edit', [CropController::class, 'edit'])->name('crops.edit');
    Route::put('/crops/{id}', [CropController::class, 'update'])->name('crops.update');
    Route::delete('/crops/{id}', [CropController::class, 'destroy'])->name('crops.destroy');

    // Recommendations
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::get('/recommendations/create', [RecommendationController::class, 'create'])->name('recommendations.create');
    Route::post('/recommendations/generate', [RecommendationController::class, 'generate'])->name('recommendations.generate');
    Route::get('/recommendations/{id}', [RecommendationController::class, 'show'])->name('recommendations.show');
    Route::get('/recommendations/{id}/pdf', [RecommendationController::class, 'pdf'])->name('recommendations.pdf');

    // Weather
    Route::get('/weather', [WeatherController::class, 'index'])->name('weather.index');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/soil-health', [ReportController::class, 'soilHealth'])->name('reports.soil-health');
    Route::get('/reports/fertilizer-usage', [ReportController::class, 'fertilizerUsage'])->name('reports.fertilizer-usage');
    Route::get('/reports/yield-improvement', [ReportController::class, 'yieldImprovement'])->name('reports.yield-improvement');
    Route::get('/reports/export/{id}/{format}', [ReportController::class, 'export'])->name('reports.export');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/fertilizers', [AdminFertilizerController::class, 'index'])->name('fertilizers.index');
    Route::get('/fertilizers/create', [AdminFertilizerController::class, 'create'])->name('fertilizers.create');
    Route::post('/fertilizers', [AdminFertilizerController::class, 'store'])->name('fertilizers.store');
    Route::get('/fertilizers/{id}/edit', [AdminFertilizerController::class, 'edit'])->name('fertilizers.edit');
    Route::put('/fertilizers/{id}', [AdminFertilizerController::class, 'update'])->name('fertilizers.update');
    Route::delete('/fertilizers/{id}', [AdminFertilizerController::class, 'destroy'])->name('fertilizers.destroy');
});
