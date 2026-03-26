<?php

namespace Database\Seeders;

use App\Models\Assessment;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assessments = [
            [
                'slug' => 'phq-9',
                'name' => 'Patient Health Questionnaire (PHQ-9)',
                'description' => 'A multipurpose instrument for screening, diagnosing, monitoring and measuring the severity of depression.',
                'questions' => [
                    'Little interest or pleasure in doing things?',
                    'Feeling down, depressed, or hopeless?',
                    'Trouble falling or staying asleep, or sleeping too much?',
                    'Feeling tired or having little energy?',
                    'Poor appetite or overeating?',
                    'Feeling bad about yourself — or that you are a failure or have let yourself or your family down?',
                    'Trouble concentrating on things, such as reading the newspaper or watching television?',
                    'Moving or speaking so slowly that other people could have noticed? Or so fidgety or restless that you have been moving a lot more than usual?',
                    'Thoughts that you would be better off dead, or thoughts of hurting yourself in some way?',
                ],
                'options' => [
                    ['text' => 'Not at all', 'score' => 0],
                    ['text' => 'Several days', 'score' => 1],
                    ['text' => 'More than half the days', 'score' => 2],
                    ['text' => 'Nearly every day', 'score' => 3],
                ],
            ],
            [
                'slug' => 'gad-7',
                'name' => 'Generalized Anxiety Disorder (GAD-7)',
                'description' => 'A valid and efficient tool for screening generalized anxiety disorder and assessing its severity in clinical practice and research.',
                'questions' => [
                    'Feeling nervous, anxious, or on edge',
                    'Not being able to stop or control worrying',
                    'Worrying too much about different things',
                    'Trouble relaxing',
                    'Being so restless that it is hard to sit still',
                    'Becoming easily annoyed or irritable',
                    'Feeling afraid, as if something awful might happen',
                ],
                'options' => [
                    ['text' => 'Not at all', 'score' => 0],
                    ['text' => 'Several days', 'score' => 1],
                    ['text' => 'More than half the days', 'score' => 2],
                    ['text' => 'Nearly every day', 'score' => 3],
                ],
            ],
        ];

        foreach ($assessments as $assessmentData) {
            $questions = $assessmentData['questions'] ?? [];
            $options = $assessmentData['options'] ?? [];
            unset($assessmentData['questions'], $assessmentData['options']);

            $assessment = Assessment::firstOrCreate(['slug' => $assessmentData['slug']], $assessmentData);

            foreach ($questions as $index => $qText) {
                $assessment->questions()->firstOrCreate(['question_text' => $qText], [
                    'order_number' => $index + 1,
                    'options' => $options,
                ]);
            }
        }
    }
}
