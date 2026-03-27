<?php

namespace App\Http\Controllers;

use App\Models\AssessmentResult;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function __construct(protected AnalyticsService $analyticsService) {}

    public function index()
    {
        $userId = auth()->id();
        
        $moodTrends = $this->analyticsService->getMoodTrends($userId, 14);
        $moodStats = $this->analyticsService->getMoodStats($userId);
        $correlations = $this->analyticsService->getCorrelations($userId);
        $assessmentHistory = $this->analyticsService->getAssessmentHistory($userId)->take(5);

        return view('analytics.index', compact(
            'moodTrends', 
            'moodStats', 
            'correlations', 
            'assessmentHistory'
        ));
    }

    public function history()
    {
        $results = AssessmentResult::with('assessment')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('analytics.history', compact('results'));
    }

    public function show(AssessmentResult $result)
    {
        $result->load(['assessment.questions' => function ($query) {
            $query->orderBy('order_number');
        }]);

        return view('analytics.show', compact('result'));
    }

    public function export(): StreamedResponse
    {
        $results = AssessmentResult::with('assessment')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        $response = new StreamedResponse(function () use ($results) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Assessment', 'Score', 'Severity']);

            foreach ($results as $result) {
                fputcsv($handle, [
                    $result->created_at->toDateTimeString(),
                    $result->assessment->name,
                    $result->total_score,
                    $result->severity_label,
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="wellness_report_' . now()->format('Y-m-d') . '.csv"');

        return $response;
    }
}
