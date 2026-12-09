<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        // Example content is for development only and never runs in production.
        if (! app()->isProduction()) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
