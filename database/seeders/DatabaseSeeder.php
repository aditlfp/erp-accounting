<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            TypeAccountSeeder::class,
            ChartAccountSeeder::class,
            CustomerSeeder::class,
            SupplierSeeder::class,
            HeadOfficeSeeder::class,
            RegionSeeder::class,
            BranchSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
