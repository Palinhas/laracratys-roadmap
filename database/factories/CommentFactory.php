<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'body' => $this->faker->paragraph(),
            'user_id' => \App\Models\User::factory(),
            'feature_id' => \App\Models\Feature::factory(),
            'is_approved' => $this->faker->boolean(80), // 80% chance of being approved
        ];
    }
}
