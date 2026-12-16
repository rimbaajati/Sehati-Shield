<?php

namespace Database\Factories;

use App\Models\CrosswordWord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CrosswordWord>
 */
class CrosswordWordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 50),
            'direction' => 'mendatar',
            'answer' => 'VIRUS',
            'clue' => 'Petunjuk contoh',
            'row' => null,
            'col' => null,
        ];
    }
}
