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
            AdminUserSeeder::class,
            LocationSeeder::class,
            OperatingHoursSeeder::class,
            MembershipTierSeeder::class,
            MemberSeeder::class,
            EventSeeder::class,
            PromotionSeeder::class,
            GalleryItemSeeder::class,
            SocialLinkSeeder::class,
            SettingSeeder::class,
            MenuItemSeeder::class,
        ]);
    }
}
