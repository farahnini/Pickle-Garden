<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::updateOrCreate(
            ['slug' => 'petaling-jaya'],
            [
                'name' => 'Pickle Garden Petaling Jaya',
                'address' => '8233, Jalan 51A/225, Seksyen 51A',
                'city' => 'Petaling Jaya',
                'state' => 'Selangor',
                'postal_code' => '46100',
                'latitude' => 3.0984120,
                'longitude' => 101.6289450,
                'phone' => '+60 12-802 7222',
                'whatsapp_number' => '60128027222',
                'whatsapp_default_message' => 'Hi Pickle Garden PJ! I would like to enquire about court bookings and programmes.',
                'booking_url' => 'https://www.courtsite.my/centre/Pickle%20Garden/cmnvc2i570jub07fe2io2ibb1',
                'booking_button_label' => 'Book on Courtsite',
                'booking_enabled' => true,
                'google_maps_url' => 'https://maps.google.com/?q=Pickle+Garden+Petaling+Jaya',
                'court_count' => 3,
                'amenities' => [
                    '3 Indoor Courts',
                    'The Garden Café',
                    'Paddle Rental',
                    'Changing Rooms',
                    'Surau',
                    'Showers & Lockers',
                    'Parking Next Door',
                ],
                'status' => 'active',
                'is_primary' => true,
            ]
        );

        // Seed Facilities
        Facility::updateOrCreate(
            ['location_id' => $pjLocation->id, 'type' => 'courts'],
            [
                'name' => 'Competition Indoor Courts (Courts 1–3)',
                'description' => '3 indoor pickleball courts with permanent lines and nets.',
                'status' => 'active',
            ]
        );

        Facility::updateOrCreate(
            ['location_id' => $pjLocation->id, 'type' => 'cafe'],
            [
                'name' => 'The Garden Café',
                'description' => 'Artisanal espresso coffee, ceremonial matcha, signature sourdough melts, and post-match recovery smoothies in a calm botanical sanctuary.',
                'status' => 'active',
            ]
        );

        Facility::updateOrCreate(
            ['location_id' => $pjLocation->id, 'type' => 'pro_shop'],
            [
                'name' => 'Pro Gear & Demo Kiosk',
                'description' => 'Curated performance carbon-fibre paddles, official Franklin X-40 tournament balls, overgrips, and demo paddles available for trial on-court.',
                'status' => 'active',
            ]
        );
    }
}
