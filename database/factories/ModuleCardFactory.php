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
            'title' => 'Kartu Materi SEHATI',
            'body' => 'Materi singkat edukasi pencegahan kanker serviks untuk remaja.',
            'key_points' => ['Pahami konsep utama materi', 'Terapkan kebiasaan sehat sehari-hari'],
        ];
    }
}
