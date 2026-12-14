<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Branch;
use App\Models\Car;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_application()
    {
        $client = User::factory()->client()->create();
        $car = Car::factory()->for($client)->create();
        $branch = Branch::factory()->create();
        $service = Service::factory()->create();

        $response = $this->actingAs($client)->post(route('applications.store'), [
            'branch_id' => $branch->id,
            'service_id' => $service->id,
            'car_id' => $car->id,
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('applications.index'));
        $this->assertDatabaseHas('applications', ['user_id' => $client->id, 'status' => 'New']);
    }

    public function test_master_can_start_application()
    {
        $master = User::factory()->master()->create();
        $client = User::factory()->client()->create();
        $car = Car::factory()->for($client)->create();
        $application = Application::factory()->assignedTo($master)->create(['user_id' => $client->id, 'car_id' => $car->id]);

        $response = $this->actingAs($master)->patch(route('master.applications.start', $application));

        $response->assertRedirect();
        $this->assertDatabaseHas('applications', ['id' => $application->id, 'status' => 'InProgress']);
    }
}