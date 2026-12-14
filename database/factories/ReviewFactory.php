<?php
namespace Database\Factories;
use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $client = User::factory()->client()->create();
        $master = User::factory()->master()->create();
        
        return [
            'application_id' => Application::factory()->completed($master)->create(['user_id' => $client->id]),
            'user_id' => $client->id,
            'rating' => $this->faker->numberBetween(3, 5),
            'text' => $this->faker->sentence(12),
        ];
    }
}