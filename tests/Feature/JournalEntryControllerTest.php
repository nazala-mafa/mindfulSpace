<?php

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('unauthenticated users cannot view journal index', function () {
    $this->get(route('journal.index'))->assertRedirect(route('login'));
});

test('unauthenticated users cannot view journal history', function () {
    $this->get(route('journal.history'))->assertRedirect(route('login'));
});

test('unauthenticated users cannot store journal entries', function () {
    $this->post(route('journal.store'), [
        'title' => 'My Title',
        'body' => 'My Body',
    ])->assertRedirect(route('login'));
});

test('authenticated users can view their journal index', function () {
    $user = User::factory()->create();
    JournalEntry::factory()->count(3)->create(['user_id' => $user->id]);

    // Another user's entries shouldn't be visible
    $otherUser = User::factory()->create();
    JournalEntry::factory()->count(2)->create(['user_id' => $otherUser->id]);

    $this->actingAs($user)
        ->get(route('journal.index'))
        ->assertOk()
        ->assertViewHas('recentEntries', function ($entries) {
            return $entries->count() === 3;
        });
});

test('authenticated users can view their history', function () {
    $user = User::factory()->create();
    JournalEntry::factory()->count(20)->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('journal.history'))
        ->assertOk()
        ->assertViewHas('entries', function ($entries) {
            return $entries->count() === 15; // paginated
        });
});

test('authenticated users can store a journal entry', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('journal.store'), [
            'title' => 'A great day',
            'body' => 'Today was a wonderful day.',
        ])
        ->assertRedirect(route('journal.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('journal_entries', [
        'user_id' => $user->id,
    ]);

    // Note: title and body are encrypted, so we shouldn't use assertDatabaseHas for them.
    $entry = JournalEntry::first();
    expect($entry->title)->toBe('A great day');
    expect($entry->body)->toBe('Today was a wonderful day.');
});

test('title and body are required to store a journal entry', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('journal.store'), [
            'title' => '',
            'body' => '',
        ])
        ->assertSessionHasErrors(['title', 'body']);
});
