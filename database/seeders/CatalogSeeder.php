<?php
namespace Database\Seeders;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Branch::insert([
            ['name' => 'АвтоМастер на Лесной', 'address' => 'Москва, ул. Лесная, 12', 'phone' => '+74951001010', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'АвтоМастер на Южной', 'address' => 'Москва, ул. Южная, 45', 'phone' => '+74951002020', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'АвтоМастер в Химках', 'address' => 'Химки, ул. Победы, 8', 'phone' => '+74951003030', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Service::insert([
            ['name' => 'Замена масла', 'price' => 3500.00, 'duration_minutes' => 45, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Диагностика ходовой', 'price' => 2500.00, 'duration_minutes' => 60, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Развал-схождение', 'price' => 4500.00, 'duration_minutes' => 90, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Замена тормозных колодок', 'price' => 6000.00, 'duration_minutes' => 120, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ТО-1', 'price' => 12000.00, 'duration_minutes' => 180, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}