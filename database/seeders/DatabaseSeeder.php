<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ProductSeeder::class,
            ServiceSeeder::class,
        ]);

        // Clients, témoignages, versions et articles fictifs : jamais en production.
        if (! app()->isProduction()) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
