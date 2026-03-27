<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\MoodEntryController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/mood', [MoodEntryController::class, 'store'])->name('mood-entries.store');

    Route::get('/journal', [JournalEntryController::class, 'index'])->name('journal.index');
    Route::post('/journal', [JournalEntryController::class, 'store'])->name('journal.store');
    Route::get('/journal/history', [JournalEntryController::class, 'history'])->name('journal.history');

    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/history', [AssessmentController::class, 'history'])->name('assessments.history');
    Route::get('/assessments/{assessment}/take', [AssessmentController::class, 'take'])->name('assessments.take');
    Route::post('/assessments/{assessment}/results', [AssessmentController::class, 'store'])->name('assessments.store');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/history', [AnalyticsController::class, 'history'])->name('analytics.history');
    Route::get('/analytics/history/{result}', [AnalyticsController::class, 'show'])->name('analytics.show');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
});

Route::get('/help', function () {
    return redirect()->route('dashboard')->with('message', 'Help section coming soon.');
})->name('help');
