<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'branches.access.all',
            'master-data.type-accounts.view',
            'master-data.type-accounts.create',
            'master-data.type-accounts.update',
            'master-data.type-accounts.delete',
            'master-data.chart-accounts.view',
            'master-data.chart-accounts.create',
            'master-data.chart-accounts.update',
            'master-data.chart-accounts.delete',
            'master-data.customers.view',
            'master-data.customers.create',
            'master-data.customers.update',
            'master-data.customers.delete',
            'master-data.suppliers.view',
            'master-data.suppliers.create',
            'master-data.suppliers.update',
            'master-data.suppliers.delete',
            'master-data.head-offices.view',
            'master-data.head-offices.create',
            'master-data.head-offices.update',
            'master-data.head-offices.delete',
            'master-data.regions.view',
            'master-data.regions.create',
            'master-data.regions.update',
            'master-data.regions.delete',
            'master-data.branches.view',
            'master-data.branches.create',
            'master-data.branches.update',
            'master-data.branches.delete',
            'master-data.users.view',
            'master-data.users.create',
            'master-data.users.update',
            'master-data.users.delete',
            'journal-entries.view',
            'journal-entries.create',
            'journal-entries.update',
            'journal-entries.approve',
            'sales.view',
            'sales.create',
            'purchases.view',
            'purchases.create',
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $allPermissions = Permission::query()->pluck('name')->all();

        $adminRole = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($allPermissions);

        $accountantRole = Role::query()->firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $accountantRole->syncPermissions([
            'dashboard.view',
            'master-data.type-accounts.view',
            'master-data.chart-accounts.view',
            'master-data.customers.view',
            'master-data.suppliers.view',
            'master-data.head-offices.view',
            'master-data.regions.view',
            'master-data.branches.view',
            'journal-entries.view',
            'journal-entries.create',
            'journal-entries.update',
            'sales.view',
            'sales.create',
            'purchases.view',
            'purchases.create',
            'reports.view',
        ]);

        $branchManagerRole = Role::query()->firstOrCreate(['name' => 'branch-manager', 'guard_name' => 'web']);
        $branchManagerRole->syncPermissions([
            'dashboard.view',
            'master-data.customers.view',
            'master-data.suppliers.view',
            'master-data.branches.view',
            'sales.view',
            'sales.create',
            'purchases.view',
            'purchases.create',
            'reports.view',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
