<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_number' => fake()->unique()->numberBetween(1, 20),
            'title' => 'Modul Belajar SEHATI',
            'description' => 'Ringkasan materi edukasi pencegahan kanker serviks untuk remaja.',
            'estimated_minutes' => 5,
        ];
    }
}
