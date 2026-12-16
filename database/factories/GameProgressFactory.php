<?php

namespace Database\Factories;

use App\Models\GameProgress;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameProgress>
 */
class GameProgressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_type' => 'crossword',
            'saved_entries' => [],
            'hints_used' => 0,
            'revealed' => false,
            'is_completed' => false,
            'completed_at' => null,
        ];
    }
}
