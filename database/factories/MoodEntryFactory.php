<?php

namespace Database\Factories;

use App\Models\MoodEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MoodEntry>
 */
class MoodEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'mood_score' => $this->faker->numberBetween(1, 5),
            'tags' => $this->faker->words(3),
            'notes' => $this->faker->sentence(),
        ];
    }
}
