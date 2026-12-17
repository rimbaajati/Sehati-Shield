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
            'question' => 'Apakah virus penyebab utama kanker serviks?',
            'options' => ['Virus HPV', 'Virus influenza', 'Bakteri biasa', 'Jamur kulit'],
            'correct_index' => 0,
            'explanation' => 'Infeksi HPV tipe risiko tinggi merupakan penyebab utama kanker serviks.',
        ];
    }
}
