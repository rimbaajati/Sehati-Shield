<?php

namespace Database\Factories;

use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizAttempt>
 */
class QuizAttemptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'module_number' => 1,
            'score' => 2,
            'total_questions' => 3,
            'answers' => [1 => 0, 2 => 1, 3 => 0],
            'attempted_at' => now(),
        ];
    }
}
