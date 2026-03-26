<?php

use App\Services\AssessmentScoringService;

it('calculates PHQ-9 severe depression score properly', function () {
    $service = new AssessmentScoringService;
    $answers = [3, 2, 3, 3, 3, 3, 3, 3, 3];

    $result = $service->calculateScore('phq-9', $answers);

    expect($result['total_score'])->toBe(26)
        ->and($result['severity_label'])->toBe('Severe Depression');
});

it('calculates GAD-7 mild anxiety score properly', function () {
    $service = new AssessmentScoringService;
    $answers = [1, 1, 1, 1, 1, 0, 0];

    $result = $service->calculateScore('gad-7', $answers);

    expect($result['total_score'])->toBe(5)
        ->and($result['severity_label'])->toBe('Mild Anxiety');
});
