<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();

        $links = [
            [
                'platform' => 'instagram',
                'url' => 'https://www.instagram.com/picklegarden_/',
                'display_name' => '@picklegarden_',
                'display_order' => 1,
                'is_visible' => true,
            ],
            [
                'platform' => 'whatsapp',
                'url' => 'https://wa.me/60128027222',
                'display_name' => '+60 12-802 7222',
                'display_order' => 2,
                'is_visible' => true,
            ],
            [
                'platform' => 'facebook',
                'url' => 'https://www.facebook.com/picklegardenmy',
                'display_name' => 'Pickle Garden Malaysia',
                'display_order' => 3,
                'is_visible' => false,
            ],
            [
                'platform' => 'tiktok',
                'url' => 'https://www.tiktok.com/@picklegarden',
                'display_name' => '@picklegarden',
                'display_order' => 4,
                'is_visible' => false,
            ],
        ];

        foreach ($links as $link) {
            SocialLink::updateOrCreate(
                ['platform' => $link['platform'], 'location_id' => $pjLocation?->id],
                $link
            );
        }
    }
}
