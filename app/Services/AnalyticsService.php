<?php

namespace App\Services;

use App\Models\AssessmentResult;
use App\Models\MoodEntry;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class AnalyticsService
{
    public function getMoodTrends(int $userId, int $days = 30): array
    {
        $entries = MoodEntry::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at')
            ->get();

        return $entries->groupBy(function ($entry) {
            return $entry->created_at->format('Y-m-d');
        })->map(function ($dayEntries) {
            return round($dayEntries->avg('mood_score'), 1);
        })->toArray();
    }

    public function getAssessmentHistory(int $userId): Collection
    {
        return AssessmentResult::with('assessment')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function calculateMoodStreak(int $userId): int
    {
        $dates = MoodEntry::where('user_id', $userId)
            ->selectRaw('DATE(created_at) as date')
            ->orderByDesc('date')
            ->distinct()
            ->pluck('date');

        if ($dates->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $currentDate = now()->startOfDay();

        // If the most recent log isn't today or yesterday, the streak is broken
        $lastLogDate = Carbon::parse($dates[0])->startOfDay();
        if ($lastLogDate->diffInDays($currentDate) > 1) {
            return 0;
        }

        // Start checking from the last log date
        $checkDate = $lastLogDate;

        foreach ($dates as $dateString) {
            $logDate = Carbon::parse($dateString)->startOfDay();

            if ($logDate->equalTo($checkDate)) {
                $streak++;
                $checkDate->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }

    public function getTodayMood(int $userId): ?int
    {
        return MoodEntry::where('user_id', $userId)
            ->whereDate('created_at', now())
            ->latest()
            ->value('mood_score');
    }
}
