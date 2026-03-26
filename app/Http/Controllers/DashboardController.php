<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index()
    {
        $user = Auth::user();

        $streak = $this->analyticsService->calculateMoodStreak($user->id);
        $todayMoodScore = $this->analyticsService->getTodayMood($user->id);

        $latestJournal = $user->journalEntries()
            ->latest()
            ->first();

        return view('dashboard', compact(
            'user',
            'streak',
            'todayMoodScore',
            'latestJournal'
        ));
    }
}
