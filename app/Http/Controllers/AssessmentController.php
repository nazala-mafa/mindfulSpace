<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssessmentResultRequest;
use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Services\AssessmentScoringService;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function __construct(
        protected AssessmentScoringService $scoringService
    ) {}

    public function index()
    {
        $assessments = Assessment::all();
        $recentResults = auth()->user()->assessmentResults()->with('assessment')->latest()->take(5)->get();

        return view('assessments.index', compact('assessments', 'recentResults'));
    }

    public function take(Assessment $assessment)
    {
        $assessment->load(['questions' => function ($query) {
            $query->orderBy('order_number');
        }]);

        // dd($assessment->questions);
        return view('assessments.take', compact('assessment'));
    }

    public function store(StoreAssessmentResultRequest $request, Assessment $assessment)
    {
        $scoring = $this->scoringService->calculateScore($assessment->slug, $request->validated('answers'));

        $result = AssessmentResult::create([
            'user_id' => auth()->id(),
            'assessment_id' => $assessment->id,
            'total_score' => $scoring['total_score'],
            'severity_label' => $scoring['severity_label'],
            'answers' => $request->validated('answers'),
        ]);

        return redirect()->route('assessments.history')
            ->with('message', "Assessment completed! Your result: {$scoring['severity_label']}");
    }

    public function history()
    {
        $results = auth()->user()->assessmentResults()->with('assessment')->latest()->paginate(10);

        return view('assessments.history', compact('results'));
    }
}
