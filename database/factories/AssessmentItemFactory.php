<?php

namespace Database\Factories;

use App\Models\AssessmentItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentItem>
 */
class AssessmentItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'item_number' => fake()->unique()->numberBetween(1, 50),
            'statement' => '[BUTIR PLACEHOLDER] Pernyataan asesmen.',
            'scale_min' => 1,
            'scale_max' => 5,
            'scale_labels' => [
                'Sangat tidak yakin',
                'Tidak yakin',
                'Ragu-ragu',
                'Yakin',
                'Sangat yakin',
            ],
        ];
    }
}
