<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // The owner receives every registered permission.
        $owner = Role::where('name', 'owner')->firstOrFail();

        $owner->permissions()->sync(
            Permission::pluck('id')->all()
        );

        $assignments = [

            'pharmacy_manager' => [
                'dashboard.view',
                'users.view',
                'users.create',
                'users.update',
                'users.deactivate',
                'locations.view',
                'products.view',
                'products.create',
                'products.update',
                'products.deactivate',
                'categories.view',
                'categories.manage',
                'suppliers.view',
                'suppliers.manage',
                'inventory.view',
                'stock.receive',
                'stock.adjust',
                'stock.transfer',
                'stock.count',
                'purchases.view',
                'purchases.create',
                'purchases.approve',
                'purchases.receive',
                'sales.view',
                'sales.create',
                'sales.discount',
                'sales.void',
                'customers.view',
                'customers.manage',
                'reports.view',
                'reports.export',
                'batches.view',
                'batches.create',
            ],

            'pharmacist' => [
                'dashboard.view',
                'products.view',
                'categories.view',
                'inventory.view',
                'sales.view',
                'sales.create',
                'customers.view',
                'customers.manage',
                'batches.view',
            ],

            'inventory_manager' => [
                'dashboard.view',
                'products.view',
                'products.create',
                'products.update',
                'categories.view',
                'categories.manage',
                'suppliers.view',
                'suppliers.manage',
                'inventory.view',
                'stock.receive',
                'stock.adjust',
                'stock.transfer',
                'stock.count',
                'purchases.view',
                'purchases.create',
                'purchases.receive',
                'reports.view',
                'reports.export',
                'batches.view',
                'batches.create',
            ],

            'cashier' => [
                'dashboard.view',
                'products.view',
                'inventory.view',
                'sales.view',
                'sales.create',
                'customers.view',
                'customers.manage',
            ],
        ];

        foreach ($assignments as $roleName => $permissionNames) {

            $role = Role::where('name', $roleName)->firstOrFail();

            $permissionIds = Permission::whereIn(
                'name',
                $permissionNames
            )->pluck('id')->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}