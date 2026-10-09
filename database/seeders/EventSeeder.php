<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventPrice;
use App\Models\EventRegistration;
use App\Models\EventSession;
use App\Models\Location;
use App\Models\Member;
use App\Models\Participant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();
        $marcus = Member::where('email', 'marcus.lim@example.com')->first();
        $jason = Member::where('email', 'jason.tan@example.com')->first();

        // 1. Kids Clinic (Recurring Weekly)
        $kidsEvent = Event::updateOrCreate(
            ['slug' => 'saturday-junior-pickleball-clinic'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Saturday Junior Pickleball Clinic (Ages 6–12)',
                'description' => 'A high-energy, fun-focused development programme for aspiring young picklers. Covering grip foundations, dink control, court etiquette, and dynamic mini-matches under certified junior coaches.',
                'image' => 'assets/paddles-and-balls-net.jpeg',
                'gallery_images' => ['assets/paddles-and-balls-bucket.jpeg', 'assets/ball-close-up.jpeg'],
                'event_date' => Carbon::now()->next(Carbon::SATURDAY)->setTime(10, 0),
                'start_time' => Carbon::now()->next(Carbon::SATURDAY)->setTime(10, 0),
                'end_time' => Carbon::now()->next(Carbon::SATURDAY)->setTime(11, 30),
                'location' => 'Pickle Garden PJ — Courts 1 & 2',
                'is_recurring' => true,
                'recurrence_rule' => ['frequency' => 'weekly', 'byweekday' => ['saturday']],
                'recurrence_days' => ['Saturday'],
                'audience' => 'kids',
                'age_range' => '6–12 years',
                'skill_level' => 'beginner',
                'coach' => 'Coach Bryan & Coach Rachel',
                'venue_court' => 'Courts 1 & 2',
                'fee' => 45.00,
                'member_fee' => 38.00,
                'capacity' => 16,
                'registration_type' => 'whatsapp',
                'registration_link' => 'https://wa.me/60128027222?text=Hi%20Pickle%20Garden,%20I%20would%20like%20to%20register%20my%20child%20for%20the%20Saturday%20Junior%20Clinic',
                'status' => 'published',
                'active' => true,
            ]
        );

        // Prices for Kids Clinic
        EventPrice::updateOrCreate(
            ['event_id' => $kidsEvent->id, 'label' => 'Single Drop-in Session'],
            ['amount' => 45.00, 'applies_to' => 'public', 'sessions_count' => 1]
        );
        EventPrice::updateOrCreate(
            ['event_id' => $kidsEvent->id, 'label' => '4-Session Monthly Package (Public)'],
            ['amount' => 150.00, 'applies_to' => 'public', 'sessions_count' => 4]
        );
        EventPrice::updateOrCreate(
            ['event_id' => $kidsEvent->id, 'label' => '4-Session Monthly Package (Club Member)'],
            ['amount' => 130.00, 'applies_to' => 'member', 'sessions_count' => 4]
        );

        // Seed 4 upcoming sessions for the kids programme
        $nextSat = Carbon::now()->next(Carbon::SATURDAY);
        for ($i = 0; $i < 4; $i++) {
            $sessionDate = (clone $nextSat)->addWeeks($i);
            $session = EventSession::updateOrCreate(
                [
                    'event_id' => $kidsEvent->id,
                    'session_date' => $sessionDate->toDateString(),
                ],
                [
                    'start_time' => '10:00:00',
                    'end_time' => '11:30:00',
                    'coach' => 'Coach Bryan & Coach Rachel',
                    'court' => 'Courts 1 & 2',
                    'max_slots' => 16,
                    'booked_slots' => 6 + ($i * 2),
                    'status' => 'scheduled',
                    'notes' => 'Paddles and junior safety equipment provided.',
                ]
            );

            // Seed participants and registrations for the first session
            if ($i === 0 && $jason) {
                $participant = Participant::updateOrCreate(
                    [
                        'guardian_user_id' => $jason->user_id,
                        'child_name' => 'Lucas Tan',
                    ],
                    [
                        'child_age' => 8,
                        'emergency_contact_name' => 'Jason Tan',
                        'emergency_contact_phone' => '+60 16-221 8763',
                        'consent_waiver' => true,
                        'consent_pdpa' => true,
                        'medical_notes' => 'None',
                    ]
                );

                EventRegistration::updateOrCreate(
                    [
                        'event_id' => $kidsEvent->id,
                        'event_session_id' => $session->id,
                        'participant_id' => $participant->id,
                    ],
                    [
                        'name' => 'Jason Tan',
                        'email' => 'jason.tan@example.com',
                        'phone' => '+60 16-221 8763',
                        'member_id' => $jason->id,
                        'price_paid' => 38.00,
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                    ]
                );
            }
        }

        // 2. Friday Night Social Rally & Mixer (Recurring Weekly)
        $socialEvent = Event::updateOrCreate(
            ['slug' => 'friday-night-social-rally'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Friday Night Social Rally & Community Mixer',
                'description' => 'Unwind before the weekend with 3 hours of King of the Court rotations, uplifting house playlists, and complimentary café tastings. All paddles and skill levels welcome.',
                'image' => 'assets/poster-aesthetic-night.jpeg',
                'gallery_images' => ['assets/exterior-night.jpeg', 'assets/garden-path-night.jpeg'],
                'event_date' => Carbon::now()->next(Carbon::FRIDAY)->setTime(20, 0),
                'start_time' => Carbon::now()->next(Carbon::FRIDAY)->setTime(20, 0),
                'end_time' => Carbon::now()->next(Carbon::FRIDAY)->setTime(23, 0),
                'location' => 'Pickle Garden PJ — All Courts',
                'is_recurring' => true,
                'recurrence_rule' => ['frequency' => 'weekly', 'byweekday' => ['friday']],
                'recurrence_days' => ['Friday'],
                'audience' => 'adults',
                'age_range' => '16+ years',
                'skill_level' => 'all_levels',
                'coach' => 'Coach Rachel',
                'venue_court' => 'Courts 1–3',
                'fee' => 25.00,
                'member_fee' => 0.00,
                'capacity' => 24,
                'registration_type' => 'whatsapp',
                'registration_link' => 'https://wa.me/60128027222?text=Hi%20Pickle%20Garden,%20I%20would%20like%20to%20join%20this%20Friday%20Night%20Social%20Mixer',
                'status' => 'published',
                'active' => true,
            ]
        );

        EventPrice::updateOrCreate(
            ['event_id' => $socialEvent->id, 'label' => 'Standard Social Entry'],
            ['amount' => 25.00, 'applies_to' => 'public', 'sessions_count' => 1]
        );
        EventPrice::updateOrCreate(
            ['event_id' => $socialEvent->id, 'label' => 'VIP Member Free Pass'],
            ['amount' => 0.00, 'applies_to' => 'member', 'sessions_count' => 1]
        );

        $nextFri = Carbon::now()->next(Carbon::FRIDAY);
        for ($i = 0; $i < 2; $i++) {
            $sessionDate = (clone $nextFri)->addWeeks($i);
            EventSession::updateOrCreate(
                [
                    'event_id' => $socialEvent->id,
                    'session_date' => $sessionDate->toDateString(),
                ],
                [
                    'start_time' => '20:00:00',
                    'end_time' => '23:00:00',
                    'coach' => 'Coach Rachel',
                    'court' => 'Courts 1–3',
                    'max_slots' => 24,
                    'booked_slots' => 14,
                    'status' => 'scheduled',
                    'notes' => 'Social rotation format; beverage discounts active at the cafe.',
                ]
            );
        }

        // 3. Tournament Event (One-off)
        Event::updateOrCreate(
            ['slug' => 'pickle-garden-novice-open-2026'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Pickle Garden Novice Invitational 2026',
                'description' => 'Our signature doubles tournament for novice to lower-intermediate players. Includes player welcome kit, custom medal engraving, professional match photography, and podium prize pool.',
                'image' => 'assets/poster-court.jpeg',
                'gallery_images' => ['assets/paddles-and-balls-raw.jpeg'],
                'event_date' => Carbon::now()->addDays(28)->setTime(9, 0),
                'start_time' => Carbon::now()->addDays(28)->setTime(9, 0),
                'end_time' => Carbon::now()->addDays(28)->setTime(18, 0),
                'location' => 'Pickle Garden PJ — Courts 1–3',
                'is_recurring' => false,
                'audience' => 'all',
                'age_range' => 'All ages',
                'skill_level' => 'intermediate',
                'coach' => null,
                'venue_court' => 'Courts 1–3',
                'fee' => 80.00,
                'member_fee' => 65.00,
                'capacity' => 32,
                'registration_type' => 'whatsapp',
                'registration_link' => 'https://wa.me/60128027222?text=Hi%20Pickle%20Garden,%20I%20want%20to%20register%20a%20doubles%20team%20for%20the%20Novice%20Invitational',
                'status' => 'published',
                'active' => true,
            ]
        );
    }
}
