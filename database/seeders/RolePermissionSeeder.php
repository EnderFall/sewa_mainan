<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Toys
            'view toys',
            'create toys',
            'edit toys',
            'delete toys',
            'restore toys',
            
            // Categories
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'restore categories',
            
            // Packages
            'view packages',
            'create packages',
            'edit packages',
            'delete packages',
            'restore packages',
            
            // Orders
            'view orders',
            'view own orders',
            'create orders',
            'edit orders',
            'update order status',
            'cancel orders',
            'restore orders',
            
            // Payments
            'view payments',
            'verify payments',
            'upload payment proof',
            'restore payments',
            
            // Shipments
            'view shipments',
            'update shipment status',
            'restore shipments',
            
            // Returns
            'view returns',
            'process returns',
            'restore returns',
            
            // Reports
            'view reports',
            'export reports',
            'import database',
            'export database',
            
            // Users
            'view users',
            'create users',
            'edit users',
            'delete users',
            'restore users',
            
            // Roles & Permissions
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            
            // FAQ
            'view faqs',
            'create faqs',
            'edit faqs',
            'delete faqs',
            'restore faqs',
            
            // Support
            'view support',
            'create support ticket',
            'respond support',
            'close support',
            'restore support',
            
            // Activity Logs
            'view activity logs',
            'view trash',
            'empty trash',
            
            // Notifications
            'view notifications',
            'send notifications',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Superadmin - all permissions
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superadmin->syncPermissions(Permission::all());
        
        // Admin - most permissions except role management
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'view toys', 'create toys', 'edit toys', 'delete toys', 'restore toys',
            'view categories', 'create categories', 'edit categories', 'delete categories', 'restore categories',
            'view packages', 'create packages', 'edit packages', 'delete packages', 'restore packages',
            'view orders', 'edit orders', 'update order status', 'restore orders',
            'view payments', 'verify payments', 'restore payments',
            'view shipments', 'update shipment status', 'restore shipments',
            'view returns', 'process returns', 'restore returns',
            'view reports', 'export reports', 'export database',
            'view users', 'edit users', 'restore users',
            'view faqs', 'create faqs', 'edit faqs', 'delete faqs', 'restore faqs',
            'view support', 'respond support', 'close support', 'restore support',
            'view activity logs', 'view trash',
            'view notifications', 'send notifications',
        ]);
        
        // Staff - operational permissions
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $staff->syncPermissions([
            'view toys',
            'view orders', 'update order status',
            'view payments', 'verify payments',
            'view shipments', 'update shipment status',
            'view returns', 'process returns',
            'view support', 'respond support',
        ]);
        
        // Customer - basic permissions
        $customer = Role::firstOrCreate(['name' => 'customer']);
        $customer->syncPermissions([
            'view toys',
            'view own orders',
            'create orders',
            'cancel orders',
            'upload payment proof',
            'create support ticket',
            'view notifications',
        ]);

        // Create default users
        $superadminUser = User::firstOrCreate(
            ['email' => 'superadmin@test.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );
        $superadminUser->syncRoles('superadmin');

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'phone' => '081234567891',
                'is_active' => true,
            ]
        );
        $adminUser->syncRoles('admin');

        $staffUser = User::firstOrCreate(
            ['email' => 'staff@test.com'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('password'),
                'phone' => '081234567892',
                'is_active' => true,
            ]
        );
        $staffUser->syncRoles('staff');

        $customerUser = User::firstOrCreate(
            ['email' => 'customer@test.com'],
            [
                'name' => 'Customer User',
                'password' => Hash::make('password'),
                'phone' => '081234567893',
                'address' => 'Jl. Customer No. 123, Jakarta',
                'is_active' => true,
            ]
        );
        $customerUser->syncRoles('customer');
    }
}
