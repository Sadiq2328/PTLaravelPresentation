<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController, TaskController, TaskBoardController,
    AnalyticsController, NotificationController, ProfileController
};

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Auth::routes(['verify' => true]);

// Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('tasks', TaskController::class);
    Route::get('/board', [TaskBoardController::class, 'index'])->name('board');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::view('/settings', 'settings.index')->name('settings');
// });