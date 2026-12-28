<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'owner',
                'display_name' => 'System Owner',
                'description' => 'Full access to all pharmacy system modules and administration.',
                'is_system' => true,
            ],
            [
                'name' => 'pharmacy_manager',
                'display_name' => 'Pharmacy Manager',
                'description' => 'Responsible for overseeing daily pharmacy operations.',
                'is_system' => true,
            ],
            [
                'name' => 'pharmacist',
                'display_name' => 'Pharmacist',
                'description' => 'Responsible for pharmacy product information and authorized sales operations.',
                'is_system' => true,
            ],
            [
                'name' => 'inventory_manager',
                'display_name' => 'Inventory Manager',
                'description' => 'Responsible for stock management, suppliers and purchasing.',
                'is_system' => true,
            ],
            [
                'name' => 'cashier',
                'display_name' => 'Cashier',
                'description' => 'Responsible for customer sales and transactions.',
                'is_system' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}