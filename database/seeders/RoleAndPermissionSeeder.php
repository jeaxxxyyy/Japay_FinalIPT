<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create permissions for SOAs
        $soaPermissions = [
            'view_soa',
            'create_soa',
            'edit_soa',
            'delete_soa',
            'send_soa',
            'view_soa_reports',
            'download_soa_pdf',
        ];

        // Create permissions for Products
        $productPermissions = [
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',
            'upload_product_images',
        ];

        // Create permissions for Orders
        $orderPermissions = [
            'view_orders',
            'create_orders',
            'edit_orders',
            'delete_orders',
        ];

        // Create permissions for Users
        $userPermissions = [
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'assign_roles',
        ];

        // Create permissions for Reporting
        $reportingPermissions = [
            'view_reports',
            'export_reports',
            'view_audit_logs',
        ];

        // All permissions
        $allPermissions = array_merge(
            $soaPermissions,
            $productPermissions,
            $orderPermissions,
            $userPermissions,
            $reportingPermissions
        );

        // Create all permissions
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Admin role - has all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo($allPermissions);

        // Create Manager role - can manage SOAs, Products, Orders but limited reporting
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view_soa',
            'create_soa',
            'edit_soa',
            'send_soa',
            'view_soa_reports',
            'download_soa_pdf',
            'view_products',
            'create_products',
            'edit_products',
            'upload_product_images',
            'view_orders',
            'view_reports',
            'view_audit_logs',
        ]);

        // Create Staff role - limited read-only and creation
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $staffRole->givePermissionTo([
            'view_soa',
            'create_soa',
            'view_products',
            'view_orders',
            'view_reports',
        ]);

        // Create User role - view only
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->givePermissionTo([
            'view_soa',
            'download_soa_pdf',
        ]);
    }
}
