<?php

use App\Models\User;
use App\Models\MoodEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('a user can log a mood and then update it on the same day', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post(route('mood-entries.store'), [
            'mood_score' => 4,
            'tags' => ['happy', 'productive'],
            'notes' => 'Feeling good.',
        ])
        ->assertRedirect()
        ->assertSessionHas('message', 'Mood logged successfully.');

    expect($user->moodEntries()->count())->toBe(1);

    actingAs($user)
        ->post(route('mood-entries.store'), [
            'mood_score' => 5,
            'tags' => ['energetic'],
            'notes' => 'Feeling even better now!',
        ])
        ->assertRedirect()
        ->assertSessionHas('message', 'Mood updated successfully.');

    expect($user->moodEntries()->count())->toBe(1);
    expect($user->moodEntries()->first()->mood_score)->toBe(5);
});

test('different users can log moods on the same day', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    actingAs($user1)
        ->post(route('mood-entries.store'), [
            'mood_score' => 3,
        ]);

    actingAs($user2)
        ->post(route('mood-entries.store'), [
            'mood_score' => 4,
        ]);

    expect(MoodEntry::count())->toBe(2);
});
