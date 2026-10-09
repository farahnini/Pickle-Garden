<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();

        $promotions = [
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Weekday Off-Peak Play',
                'slug' => 'weekday-off-peak-play',
                'caption' => 'Mondays to Fridays, 8:00 AM – 4:00 PM',
                'description' => 'Escape the crowds and elevate your game. Enjoy our indoor courts at off-peak rates during weekday slots. Ideal for technical drilling, cardio sessions, and morning rallies.',
                'terms_and_conditions' => 'Valid for sessions between 8:00 AM and 4:00 PM on weekdays. Excludes public holidays. Bookings via Courtsite.',
                'audience' => 'public',
                'badge_text' => 'Best Value',
                'image' => 'assets/poster-six-reasons.jpeg',
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 'published',
                'active' => true,
                'display_order' => 1,
            ],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Student Rally Pass — 20% Off',
                'slug' => 'student-rally-pass',
                'caption' => 'Valid daily before 5:00 PM with student ID',
                'description' => 'Pickleball made accessible for collegiate players. Flash your valid Malaysian student matriculation card to receive an instant 20% discount on court rates before 5:00 PM, plus complimentary ball bucket access.',
                'terms_and_conditions' => 'Must present valid physical or digital student matriculation card at counter check-in. Valid for secondary and tertiary students.',
                'audience' => 'public',
                'badge_text' => 'Student Special',
                'image' => 'assets/poster-experience-lounge.jpeg',
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 'published',
                'active' => true,
                'display_order' => 2,
            ],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Coffee & Court Combo',
                'slug' => 'coffee-and-court-combo',
                'caption' => 'Book 2 hours, get 2 complimentary signature drinks',
                'description' => 'Celebrate post-rally camaraderie in our garden courtyard. Every consecutive 2-hour court booking comes with two handcrafted espresso coffees, cold brews, or matcha lattes on the house at The Garden Café.',
                'terms_and_conditions' => 'Redeemable on the same calendar day as the booked court session. Valid for all hot or iced espresso drinks and iced ceremonial matcha.',
                'audience' => 'public',
                'badge_text' => 'Café Perk',
                'image' => 'assets/poster-garden-night.jpeg',
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 'published',
                'active' => true,
                'display_order' => 3,
            ],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'VIP Founding Member Welcome Pack',
                'slug' => 'founding-member-kit',
                'caption' => 'Strictly limited to the first 100 Annual Members',
                'description' => 'Join the cornerstone community of Pickle Garden. Founding VIP members receive an exclusive dry-fit tournament jersey, custom etched carbon paddle dampeners, priority 14-day booking window, and guest rental passes.',
                'terms_and_conditions' => 'Strictly capped at first 100 paid VIP registrations. Non-transferable.',
                'audience' => 'members',
                'badge_text' => 'VIP Exclusive',
                'image' => 'assets/gear-flatlay.jpeg',
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => 'published',
                'active' => true,
                'display_order' => 4,
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['slug' => $promo['slug']],
                $promo
            );
        }
    }
}
