<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'login' => 'user_' . $this->faker->unique()->numberBetween(1000, 999999),
            'full_name' => $this->faker->name(),
            'phone' => '+7' . $this->faker->numerify('###') . $this->faker->numerify('#######'),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'client',
            'is_active' => true,
        ];
    }

    public function client(): static { return $this->state(fn () => ['role' => 'client']); }
    public function master(): static { return $this->state(fn () => ['role' => 'master', 'is_active' => true]); }
    public function admin(): static { return $this->state(fn () => ['role' => 'admin']); }
}