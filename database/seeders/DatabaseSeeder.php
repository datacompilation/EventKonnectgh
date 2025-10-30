<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // add your seeders here
        $this->call([
            ServiceProviderLevelsSeeders::class,
        ]);
    }
}
