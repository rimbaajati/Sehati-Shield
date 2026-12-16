<?php

namespace Database\Factories;

use App\Models\ModuleProgress;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ModuleProgress>
 */
class ModuleProgressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'module_number' => 1,
            'last_card' => 1,
            'furthest_card' => 1,
            'status' => 'in_progress',
            'completed_at' => null,
        ];
    }
}
