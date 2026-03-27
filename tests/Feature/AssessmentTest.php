<?php

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'AssessmentSeeder']);
    $this->user = User::factory()->create();
});

test('assessment index page is accessible', function () {
    $response = $this->actingAs($this->user)->get(route('assessments.index'));

    $response->assertStatus(200)
        ->assertSee('Patient Health Questionnaire')
        ->assertSee('GAD-7')
        ->assertSee('PSS-10');
});

test('take assessment page displays questions', function () {
    $assessment = Assessment::where('slug', 'phq-9')->first();

    $response = $this->actingAs($this->user)->get(route('assessments.take', $assessment));

    $response->assertStatus(200)
        ->assertSee('Little interest or pleasure');
});

test('submitting assessment stores results', function () {
    $assessment = Assessment::where('slug', 'phq-9')->first();
    $questions = $assessment->questions;
    
    $answers = [];
    foreach ($questions as $question) {
        $answers[$question->id] = 3; // 'Nearly every day'
    }

    $response = $this->actingAs($this->user)->post(route('assessments.store', $assessment), [
        'answers' => $answers,
    ]);

    // Total score for PHQ-9 with all 3s should be 27
    $response->assertRedirect(route('assessments.history'));
    $this->assertDatabaseHas('assessment_results', [
        'user_id' => $this->user->id,
        'assessment_id' => $assessment->id,
        'total_score' => 27,
        'severity_label' => 'Severe Depression',
    ]);
});

test('take pss assessment displays question with quotes', function () {
    $assessment = Assessment::where('slug', 'pss')->first();

    $response = $this->actingAs($this->user)->get(route('assessments.take', $assessment));

    $response->assertStatus(200)
        ->assertSee('In the last month');
});

test('history page shows results', function () {
    $assessment = Assessment::first();
    $this->user->assessmentResults()->create([
        'assessment_id' => $assessment->id,
        'total_score' => 10,
        'severity_label' => 'Moderate',
        'answers' => ['1' => 1],
    ]);

    $response = $this->actingAs($this->user)->get(route('assessments.history'));

    $response->assertStatus(200)
        ->assertSee($assessment->name)
        ->assertSee('Moderate');
});
