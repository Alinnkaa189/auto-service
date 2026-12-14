<?php
namespace Database\Seeders;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['login' => 'Client1', 'full_name' => 'Смирнов Алексей', 'phone' => '+79555555555', 'email' => 'client1@autoservice.ru'],
            ['login' => 'Client2', 'full_name' => 'Козлова Мария', 'phone' => '+79666666666', 'email' => 'client2@autoservice.ru'],
        ];

        foreach ($clients as $data) {
            $client = User::updateOrCreate(
                ['login' => $data['login']],
                array_merge($data, ['password' => Hash::make('Client2027'), 'role' => 'client', 'is_active' => true])
            );
            Car::factory()->count(2)->create(['user_id' => $client->id]);
        }
    }
}