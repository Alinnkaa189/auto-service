<?php
namespace Database\Seeders;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $allServices = Service::pluck('id');
        $masters = [
            ['login' => 'Master1', 'full_name' => 'Иванов Иван Иванович', 'phone' => '+79111111111', 'email' => 'master1@autoservice.ru'],
            ['login' => 'Master2', 'full_name' => 'Петров Петр Петрович', 'phone' => '+79222222222', 'email' => 'master2@autoservice.ru'],
        ];

        foreach ($masters as $data) {
            $master = User::updateOrCreate(
                ['login' => $data['login']],
                array_merge($data, ['password' => Hash::make('Master2027'), 'role' => 'master', 'is_active' => true])
            );
            $master->services()->sync($allServices->random(min(2, $allServices->count()))->all());
        }
    }
}