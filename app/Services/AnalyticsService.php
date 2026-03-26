<?php

namespace App\Services;

use App\Models\AssessmentResult;
use App\Models\MoodEntry;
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
}
