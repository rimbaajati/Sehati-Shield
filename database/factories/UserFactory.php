<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nickname = Str::of(fake()->firstName())
            ->ascii()
            ->replaceMatches('/[^A-Za-z0-9]/', '')
            ->substr(0, 12)
            ->value() ?: 'Peserta';

        $suffix = str_pad((string) fake()->unique()->numberBetween(100, 999), 3, '0', STR_PAD_LEFT);

        return [
            'name' => $nickname,
            'username' => $nickname.$suffix,
            'role' => User::ROLE_PESERTA,
            'class_id' => null,
            'email' => null,
            'email_verified_at' => null,
            'password' => static::$password ??= Hash::make('password123'),
            'remember_token' => Str::random(10),
        ];
    }

    public function guru(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_GURU,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN,
        ]);
    }
}
