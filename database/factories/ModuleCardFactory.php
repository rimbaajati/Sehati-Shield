<?php

namespace Database\Factories;

use App\Models\Module;
use App\Models\ModuleCard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ModuleCard>
 */
class ModuleCardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'card_number' => 1,
            'title' => '[PLACEHOLDER] Kartu Materi',
            'body' => '[PLACEHOLDER] Konten kartu menunggu tinjauan.',
            'key_points' => ['[PLACEHOLDER] Poin 1'],
        ];
    }
}
