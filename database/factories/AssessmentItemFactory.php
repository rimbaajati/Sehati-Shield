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
        $scale = AssessmentItem::defaultScale();

        return [
            'item_number' => fake()->unique()->numberBetween(1, 100),
            'statement' => '[BUTIR PLACEHOLDER] Pernyataan asesmen.',
            'is_reverse' => false,
            'scale_min' => $scale['min'],
            'scale_max' => $scale['max'],
            'scale_labels' => $scale['labels'],
        ];
    }
}
