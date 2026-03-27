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

    public function getMoodStats(int $userId): array
    {
        $currentWeekAvg = MoodEntry::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(7))
            ->avg('mood_score') ?? 0;

        $previousWeekAvg = MoodEntry::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(14))
            ->where('created_at', '<', now()->subDays(7))
            ->avg('mood_score') ?? 0;

        $diff = $currentWeekAvg - $previousWeekAvg;
        $trend = $diff > 0 ? 'improving' : ($diff < 0 ? 'declining' : 'stable');

        return [
            'average' => round($currentWeekAvg, 1),
            'trend' => $trend,
            'diff' => abs(round($diff, 1)),
        ];
    }

    public function getCorrelations(int $userId): array
    {
        $entries = MoodEntry::where('user_id', $userId)
            ->whereNotNull('tags')
            ->get();

        if ($entries->isEmpty()) {
            return [];
        }

        $overallAvg = $entries->avg('mood_score');
        $tagStats = [];

        foreach ($entries as $entry) {
            foreach ($entry->tags as $tag) {
                if (! isset($tagStats[$tag])) {
                    $tagStats[$tag] = ['scores' => [], 'count' => 0];
                }
                $tagStats[$tag]['scores'][] = $entry->mood_score;
                $tagStats[$tag]['count']++;
            }
        }

        $correlations = [];
        foreach ($tagStats as $tag => $data) {
            $avg = array_sum($data['scores']) / $data['count'];
            $diff = $avg - $overallAvg;
            
            // Only consider tags with at least 2 entries for meaningful correlation
            if ($data['count'] >= 2) {
                $correlations[] = [
                    'tag' => $tag,
                    'avg_mood' => round($avg, 1),
                    'diff' => round($diff, 1),
                    'impact' => $diff > 0 ? 'positive' : 'negative',
                    'percentage' => round(($diff / ($overallAvg ?: 1)) * 100, 0),
                ];
            }
        }

        // Sort by impact magnitude
        usort($correlations, fn($a, $b) => abs($b['diff']) <=> abs($a['diff']));

        return $correlations;
    }
}
