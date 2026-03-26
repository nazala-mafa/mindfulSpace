<?php

namespace App\Services;

class AssessmentScoringService
{
    public function calculateScore(string $assessmentSlug, array $answers): array
    {
        $totalScore = array_sum($answers);
        $severityLabel = $this->determineSeverity($assessmentSlug, $totalScore);

        return [
            'total_score' => $totalScore,
            'severity_label' => $severityLabel,
        ];
    }

    protected function determineSeverity(string $slug, int $score): string
    {
        if ($slug === 'phq-9') {
            return match (true) {
                $score >= 20 => 'Severe Depression',
                $score >= 15 => 'Moderately Severe Depression',
                $score >= 10 => 'Moderate Depression',
                $score >= 5 => 'Mild Depression',
                default => 'Minimal or No Depression',
            };
        }

        if ($slug === 'gad-7') {
            return match (true) {
                $score >= 15 => 'Severe Anxiety',
                $score >= 10 => 'Moderate Anxiety',
                $score >= 5 => 'Mild Anxiety',
                default => 'Minimal or No Anxiety',
            };
        }

        if ($slug === 'pss') {
            return match (true) {
                $score >= 27 => 'High Perceived Stress',
                $score >= 14 => 'Moderate Perceived Stress',
                default => 'Low Perceived Stress',
            };
        }

        return 'Unknown Severity';
    }
}
