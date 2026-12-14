<?php
namespace Database\Seeders;
use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $masters = User::where('role', 'master')->get();
        
        Application::factory()->count(5)->create();

        if ($masters->isNotEmpty()) {
            Application::factory()->count(2)->assignedTo($masters->random())->create();
            Application::factory()->count(2)->inProgress($masters->random())->create();
            Application::factory()->count(2)->completed($masters->random())->create();
        }
    }
}