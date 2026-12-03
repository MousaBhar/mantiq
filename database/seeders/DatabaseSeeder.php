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
            CategorySeeder::class,
            RoleSeeder::class,
        ]);

        if (config('mantiq.seed_catalog', true)) {
            $this->call(CatalogSeeder::class);
        }

        if (config('mantiq.seed_demo')) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
