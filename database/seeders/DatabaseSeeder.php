<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Note: model events are intentionally NOT muted here so the
     * AppListingObserver can generate slugs during seeding.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingsSeeder::class,
            AppListingSeeder::class,
            NavigationSeeder::class,
        ]);
    }
}
