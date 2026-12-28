<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GeographicalAreaSeeder::class,
            OrganizationTypeSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }
}
