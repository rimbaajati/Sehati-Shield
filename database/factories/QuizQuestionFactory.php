<?php

namespace Database\Factories;

use App\Models\Module;
use App\Models\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizQuestion>
 */
class QuizQuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'question_number' => 1,
            'question' => '[PLACEHOLDER] Pertanyaan kuis?',
            'options' => ['[PLACEHOLDER] A', '[PLACEHOLDER] B', '[PLACEHOLDER] C', '[PLACEHOLDER] D'],
            'correct_index' => 0,
            'explanation' => '[PLACEHOLDER] Penjelasan jawaban.',
        ];
    }
}
