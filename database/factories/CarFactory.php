<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'mark' => $this->faker->randomElement(['Lada', 'Toyota', 'Kia', 'Hyundai', 'Ford']),
            'model' => strtoupper($this->faker->bothify('??###')),
        ];
    }
}