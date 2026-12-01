<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed baseline access accounts and master travel data without clearing user records.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            AdminSeeder::class,
            JamaahDemoSeeder::class,
            MasterTravelSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
