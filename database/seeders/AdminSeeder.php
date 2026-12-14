<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'AutoAdmin'],
            [
                'full_name' => 'Главный мастер',
                'phone' => '+79000000001',
                'email' => 'admin@autoservice.ru',
                'password' => Hash::make('Demo2027'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}