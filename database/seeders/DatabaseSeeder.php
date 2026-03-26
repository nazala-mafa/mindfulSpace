<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AssessmentSeeder::class,
        ]);

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create some sample data for the dashboard
        $user->moodEntries()->createMany([
            ['mood_score' => 4, 'created_at' => now()->subDays(2)],
            ['mood_score' => 3, 'created_at' => now()->subDays(1)],
            ['mood_score' => 5, 'created_at' => now()],
        ]);

        $user->journalEntries()->create([
            'title' => 'My First Sanctuary',
            'body' => 'Today was a productive day. I felt a sense of calm while working on my new project.',
            'created_at' => now()->subHours(5),
        ]);
    }
}
