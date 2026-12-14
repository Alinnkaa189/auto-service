<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

class BranchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'АвтоМастер на ' . $this->faker->streetName(),
            'address' => $this->faker->city() . ', ул. ' . $this->faker->streetName() . ', ' . $this->faker->buildingNumber(),
            'phone' => '+7' . $this->faker->numerify('###') . $this->faker->numerify('#######'),
        ];
    }
}