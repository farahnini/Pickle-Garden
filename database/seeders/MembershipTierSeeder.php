<?php

namespace Database\Seeders;

use App\Models\MembershipTier;
use Illuminate\Database\Seeder;

class MembershipTierSeeder extends Seeder
{
    public function run(): void
    {
        $tiers = [
            [
                'name' => 'Standard Member',
                'slug' => 'standard',
                'price' => 180.00,
                'court_discount_percent' => 10,
                'duration_type' => 'annual',
                'benefits' => [
                    '10% discount on all court bookings',
                    'Priority 7-day advance booking window',
                    '10% discount at The Garden Café',
                    '1 complimentary premium paddle rental per month',
                    'Free entry to monthly community social mixers',
                ],
                'max_members' => null,
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'VIP Founding Member',
                'slug' => 'founding-vip',
                'price' => 450.00,
                'court_discount_percent' => 20,
                'duration_type' => 'annual',
                'benefits' => [
                    '20% discount on all court bookings',
                    'VIP 14-day advance booking window',
                    '15% discount at The Garden Café & Pro Kiosk',
                    'Exclusive Pickle Garden Founding Member dry-fit tournament jersey',
                    'Free guest paddle rentals for all your games',
                    'Guaranteed entry slot in club tournaments and clinics',
                    'Founding member brass plaque recognition in club lounge',
                ],
                'max_members' => 100,
                'is_active' => true,
                'display_order' => 2,
            ],
        ];

        foreach ($tiers as $tier) {
            MembershipTier::updateOrCreate(
                ['slug' => $tier['slug']],
                $tier
            );
        }
    }
}
