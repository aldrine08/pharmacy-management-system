<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Main Warehouse',
                'code' => 'MAIN-WH',
                'type' => 'warehouse',
                'is_system' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Main Shop',
                'code' => 'MAIN-SHOP',
                'type' => 'shop',
                'is_system' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Transfer in Transit',
                'code' => 'TRANSIT',
                'type' => 'transit',
                'is_system' => true,
                'is_active' => true,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                $location
            );
        }
    }
}