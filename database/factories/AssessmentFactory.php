<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'pre',
            'instrument_version' => (string) config('sehati.instrument_version', 'placeholder-0'),
            'status' => 'draft',
            'total_score' => null,
            'average_score' => null,
            'submitted_at' => null,
        ];
    }
}
