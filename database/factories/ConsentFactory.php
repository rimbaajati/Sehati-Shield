<?php

namespace Database\Factories;

use App\Models\Consent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Consent>
 */
class ConsentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'text_version' => Consent::CURRENT_TEXT_VERSION,
            'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
            'consented_at' => now(),
        ];
    }
}
