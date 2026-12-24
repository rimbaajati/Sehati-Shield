<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Kelas '.fake()->randomElement(['VII-A', 'VII-B', 'VIII-A', 'VIII-B', 'IX-A', 'IX-B']),
            'class_code' => strtoupper(Str::random(6)),
            'teacher_id' => User::factory()->guru(),
        ];
    }
}
