<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * El seeder de demostración solo corre si GMC_SEED_DEMO_ENABLED=true (y nunca en production).
     * Desarrollo local: `php artisan db:seed` o `php artisan gmc:refresh`.
     */
    public function run(): void
    {
        $this->call(GmcMotorsSeeder::class);
    }
}
