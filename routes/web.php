<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/journal', function () {
    return view('journal.index');
})->name('journal.index');

Route::get('/assessments', function () {
    return view('assessments.index');
})->name('assessments.index');

Route::get('/assessments/take', function () {
    return view('assessments.take');
})->name('assessments.take');

Route::get('/analytics', function () {
    return view('analytics.index');
})->name('analytics.index');

Route::get('/analytics/history', function () {
    return view('analytics.history');
})->name('analytics.history');

Route::get('/analytics/history/{id}', function ($id) {
    return view('analytics.show');
})->name('analytics.show');

Route::get('/journal/history', function () {
    return view('journal.history');
})->name('journal.history');

Route::get('/help', function () {
    return redirect()->route('dashboard')->with('message', 'Help section coming soon.');
})->name('help');
