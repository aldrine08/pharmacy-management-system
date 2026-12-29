<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Dashboard
            ['name' => 'dashboard.view', 'display_name' => 'View Dashboard', 'module' => 'dashboard'],

            // Users
            ['name' => 'users.view', 'display_name' => 'View Users', 'module' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'module' => 'users'],
            ['name' => 'users.update', 'display_name' => 'Update Users', 'module' => 'users'],
            ['name' => 'users.deactivate', 'display_name' => 'Deactivate Users', 'module' => 'users'],
            ['name' => 'users.reset_password', 'display_name' => 'Send Password Reset Links', 'module' => 'users'],
            ['name' => 'users.assign_roles', 'display_name' => 'Assign User Roles', 'module' => 'users'],
            

            // Locations
            ['name' => 'locations.view', 'display_name' => 'View Locations', 'module' => 'locations'],
            ['name' => 'locations.manage', 'display_name' => 'Manage Locations', 'module' => 'locations'],

            // Roles and permissions
            ['name' => 'roles.view', 'display_name' => 'View Roles', 'module' => 'access_control'],
            ['name' => 'roles.manage', 'display_name' => 'Manage Roles', 'module' => 'access_control'],
            ['name' => 'permissions.view', 'display_name' => 'View Permissions', 'module' => 'access_control'],
            ['name' => 'permissions.manage', 'display_name' => 'Manage Permissions', 'module' => 'access_control'],

            // Products
            ['name' => 'products.view', 'display_name' => 'View Products', 'module' => 'products'],
            ['name' => 'products.create', 'display_name' => 'Create Products', 'module' => 'products'],
            ['name' => 'products.update', 'display_name' => 'Update Products', 'module' => 'products'],
            ['name' => 'products.deactivate', 'display_name' => 'Deactivate Products', 'module' => 'products'],

            // Categories
            ['name' => 'categories.view', 'display_name' => 'View Categories', 'module' => 'categories'],
            ['name' => 'categories.manage', 'display_name' => 'Manage Categories', 'module' => 'categories'],

            // Suppliers
            ['name' => 'suppliers.view', 'display_name' => 'View Suppliers', 'module' => 'suppliers'],
            ['name' => 'suppliers.manage', 'display_name' => 'Manage Suppliers', 'module' => 'suppliers'],

            // Inventory
            ['name' => 'inventory.view', 'display_name' => 'View Inventory', 'module' => 'inventory'],
            ['name' => 'stock.receive', 'display_name' => 'Receive Stock', 'module' => 'inventory'],
            ['name' => 'stock.adjust', 'display_name' => 'Adjust Stock', 'module' => 'inventory'],
            ['name' => 'stock.transfer', 'display_name' => 'Transfer Stock', 'module' => 'inventory'],
            ['name' => 'stock.count', 'display_name' => 'Perform Stock Counts', 'module' => 'inventory'],

            // Purchasing
            ['name' => 'purchases.view', 'display_name' => 'View Purchases', 'module' => 'purchases'],
            ['name' => 'purchases.create', 'display_name' => 'Create Purchases', 'module' => 'purchases'],
            ['name' => 'purchases.approve', 'display_name' => 'Approve Purchases', 'module' => 'purchases'],
            ['name' => 'purchases.receive', 'display_name' => 'Receive Purchases', 'module' => 'purchases'],

            // Sales
            ['name' => 'sales.view', 'display_name' => 'View Sales', 'module' => 'sales'],
            ['name' => 'sales.create', 'display_name' => 'Process Sales', 'module' => 'sales'],
            ['name' => 'sales.discount', 'display_name' => 'Apply Sales Discounts', 'module' => 'sales'],
            ['name' => 'sales.void', 'display_name' => 'Void Sales', 'module' => 'sales'],

            // Customers
            ['name' => 'customers.view', 'display_name' => 'View Customers', 'module' => 'customers'],
            ['name' => 'customers.manage', 'display_name' => 'Manage Customers', 'module' => 'customers'],

            // Reports
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'module' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'reports'],

            // Settings
            ['name' => 'settings.manage', 'display_name' => 'Manage Settings', 'module' => 'settings'],

            // Batch and Expiry Management
            ['name' => 'batches.view','display_name' => 'View Product Batches','module' => 'inventory',],
            ['name' => 'batches.create','display_name' => 'Register Product Batches','module' => 'inventory',],

        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}