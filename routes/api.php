<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/soil-tests', [ApiController::class, 'soilTests']);
    Route::get('/crops', [ApiController::class, 'crops']);
    Route::get('/fertilizers', [ApiController::class, 'fertilizers']);
    Route::get('/recommendations/{id}', [ApiController::class, 'recommendation']);
    Route::post('/weather', [ApiController::class, 'weather']);
    Route::get('/dashboard/stats', [ApiController::class, 'dashboardStats']);
    Route::get('/notifications/unread-count', [ApiController::class, 'unreadNotificationsCount']);
});
