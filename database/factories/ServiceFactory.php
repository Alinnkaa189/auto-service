<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Замена масла', 'Диагностика ходовой', 'Развал-схождение', 'Замена тормозных колодок', 'ТО-1']) . ' #' . $this->faker->numberBetween(1, 999),
            'price' => $this->faker->numberBetween(1500, 25000),
            'duration_minutes' => $this->faker->randomElement([30, 45, 60, 90, 120]),
        ];
    }
}