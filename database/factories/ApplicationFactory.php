<?php
namespace Database\Factories;
use App\Enums\ApplicationStatus;
use App\Models\Branch;
use App\Models\Car;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        $user = User::factory()->client()->create();
        $car = Car::factory()->for($user)->create();

        return [
            'user_id' => $user->id,
            'branch_id' => Branch::factory(),
            'service_id' => Service::factory(),
            'master_id' => null,
            'car_id' => $car->id,
            'starts_at' => $this->faker->dateTimeBetween('+1 day', '+1 month'),
            'payment_method' => $this->faker->randomElement(['cash', 'sbp']),
            'status' => ApplicationStatus::New->value,
            'comment' => null,
        ];
    }

    public function assignedTo(User $master): static { return $this->state(fn () => ['master_id' => $master->id, 'status' => ApplicationStatus::Assigned->value]); }
    public function inProgress(User $master): static { return $this->state(fn () => ['master_id' => $master->id, 'status' => ApplicationStatus::InProgress->value]); }
    public function completed(User $master): static { return $this->state(fn () => ['master_id' => $master->id, 'status' => ApplicationStatus::Completed->value]); }
}