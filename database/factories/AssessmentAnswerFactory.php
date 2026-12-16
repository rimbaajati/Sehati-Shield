<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentAnswer>
 */
class AssessmentAnswerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'assessment_id' => Assessment::factory(),
            'item_number' => fake()->unique()->numberBetween(1, 50),
            'value' => fake()->numberBetween(1, 5),
        ];
    }
}
