<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Real venue data that the live site needs to render: location, facilities,
 * opening hours, social links and settings.
 *
 * Leaves out the demo seeders (members, events, promotions, gallery, membership
 * tiers) and AdminUserSeeder, whose default password must never reach live.
 * Run once by deploy/cpanel-deploy.sh; afterwards edit the data in the admin panel.
 */
class LiveReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            OperatingHoursSeeder::class,
            SocialLinkSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
