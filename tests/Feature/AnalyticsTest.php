<?php

use App\Models\Assessment;
use App\Models\MoodEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'AssessmentSeeder']);
    $this->user = User::factory()->create();
});

test('analytics index page is accessible and shows dynamic data', function () {
    // Create some mood entries with tags
    MoodEntry::factory()->count(5)->create([
        'user_id' => $this->user->id,
        'mood_score' => 9,
        'tags' => ['exercise', 'coding'],
    ]);

    MoodEntry::factory()->count(5)->create([
        'user_id' => $this->user->id,
        'mood_score' => 4,
        'tags' => ['work', 'stress'],
    ]);

    $response = $this->actingAs($this->user)->get(route('analytics.index'));

    $response->assertStatus(200)
        ->assertSee('Wellness Analytics')
        ->assertSee('exercise'); // Checking correlation insight
});

test('analytics history page shows paginated results', function () {
    $assessment = Assessment::first();
    
    foreach (range(1, 20) as $i) {
        $this->user->assessmentResults()->create([
            'assessment_id' => $assessment->id,
            'total_score' => 10,
            'severity_label' => 'Moderate',
            'answers' => ['1' => 1],
        ]);
    }

    $response = $this->actingAs($this->user)->get(route('analytics.history'));

    $response->assertStatus(200)
        ->assertSee($assessment->name);
});

test('analytics show page displays specific result details', function () {
    $assessment = Assessment::where('slug', 'phq-9')->first();
    $result = $this->user->assessmentResults()->create([
        'assessment_id' => $assessment->id,
        'total_score' => 5,
        'severity_label' => 'Mild',
        'answers' => [$assessment->questions->first()->id => 2],
    ]);

    $response = $this->actingAs($this->user)->get(route('analytics.show', $result));

    $response->assertStatus(200)
        ->assertSee('PHQ-9')
        ->assertSee('Mild')
        ->assertSee('Aggregate Wellness Score');
});

test('analytics export returns a csv file', function () {
    $assessment = Assessment::first();
    $this->user->assessmentResults()->create([
        'assessment_id' => $assessment->id,
        'total_score' => 10,
        'severity_label' => 'Moderate',
        'answers' => ['1' => 1],
    ]);

    $response = $this->actingAs($this->user)->get(route('analytics.export'));

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
        ->assertHeader('Content-Disposition', 'attachment; filename="wellness_report_' . now()->format('Y-m-d') . '.csv"');
});
