<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\Location;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();

        // 1. Seed Gallery Albums
        $courtsAlbum = GalleryAlbum::updateOrCreate(
            ['slug' => 'the-competition-courts'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'The Competition Courts',
                'category' => 'courts',
                'description' => 'Tour of our 3 indoor pickleball courts in Seksyen 51A, Petaling Jaya.',
                'cover_image' => 'assets/paddles-and-balls-net.jpeg',
                'is_featured' => true,
                'display_order' => 1,
            ]
        );

        $cafeAlbum = GalleryAlbum::updateOrCreate(
            ['slug' => 'the-garden-cafe-courtyard'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'The Garden Café & Courtyard',
                'category' => 'cafe',
                'description' => 'Botanical relaxation, specialty espresso coffee, sourdough melts, and post-match recovery refreshers.',
                'cover_image' => 'assets/poster-garden-night.jpeg',
                'is_featured' => true,
                'display_order' => 2,
            ]
        );

        $socialAlbum = GalleryAlbum::updateOrCreate(
            ['slug' => 'community-rallies-socials'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Community Rallies & Socials',
                'category' => 'events',
                'description' => 'Friday night mixers, weekend round-robins, and grassroots community tournaments.',
                'cover_image' => 'assets/exterior-night.jpeg',
                'is_featured' => true,
                'display_order' => 3,
            ]
        );

        $facilitiesAlbum = GalleryAlbum::updateOrCreate(
            ['slug' => 'clubhouse-amenities'],
            [
                'location_id' => $pjLocation?->id,
                'title' => 'Clubhouse & Player Amenities',
                'category' => 'courts',
                'description' => 'Air-conditioned changing suites, hot water rain showers, surau prayer rooms, and gear kiosk.',
                'cover_image' => 'assets/poster-changing-lounge.jpeg',
                'is_featured' => false,
                'display_order' => 4,
            ]
        );

        // 2. Seed Gallery Items
        $items = [
            [
                'album_id' => $courtsAlbum->id,
                'image' => 'paddles-and-balls-net.jpeg',
                'caption' => 'Indoor Competition Courts & Regulation Net Fixture',
                'alt_text' => 'Indoor pickleball court with net and court lines',
                'category' => 'courts',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 1,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'exterior-night.jpeg',
                'caption' => 'Exterior Entrance at Night — Seksyen 51A, PJ',
                'alt_text' => 'Exterior illuminated entrance of Pickle Garden at night in Petaling Jaya',
                'category' => 'events',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 2,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'garden-path-night.jpeg',
                'caption' => 'Evening Garden Walkway & Botanical Courtyard',
                'alt_text' => 'Lush garden walkway with warm atmospheric night lighting outside the cafe',
                'category' => 'cafe',
                'is_featured_home' => true,
                'is_featured_cafe' => true,
                'display_order' => 3,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'lobby-paddles-cooler.jpeg',
                'caption' => 'Player Lobby & Paddle Rental Kiosk',
                'alt_text' => 'Pickle Garden pro shop counter with carbon paddles and chilled beverage cooler',
                'category' => 'courts',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 4,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'poster-changing-lounge.jpeg',
                'caption' => 'Air-Conditioned Changing Lounge & Showers',
                'alt_text' => 'Modern hotel-standard changing suites with hot rain showers and lockers',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 5,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'poster-surau.jpeg',
                'caption' => 'Dedicated Surau & Ablution Facilities',
                'alt_text' => 'Comfortable clean surau prayer facility with designated wudhu ablution area',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 6,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'orchids-close-up.jpeg',
                'caption' => 'Courtyard Botanical Orchids',
                'alt_text' => 'Vibrant close-up of lush tropical orchids in the outdoor seating courtyard',
                'category' => 'cafe',
                'is_featured_home' => false,
                'is_featured_cafe' => true,
                'display_order' => 7,
            ],
            [
                'album_id' => $courtsAlbum->id,
                'image' => 'gear-flatlay.jpeg',
                'caption' => 'Curated Carbon Paddles & Tournament Balls',
                'alt_text' => 'Flatlay of competition pickleball paddles and balls ready for play',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 8,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'exterior-daylight.jpeg',
                'caption' => 'Daylight Courtyard & Welcome Reception',
                'alt_text' => 'Daylight view of the Pickle Garden building exterior and landscaped entry',
                'category' => 'events',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 9,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'gallery/garden/garden-75.jpg',
                'caption' => 'Garden Stepping Stones & Lantern Walkway',
                'alt_text' => 'Lush tropical evening walkway with warm stepping stones leading to the lounge',
                'category' => 'cafe',
                'is_featured_home' => true,
                'is_featured_cafe' => true,
                'display_order' => 10,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'gallery/branding/branding-85.jpg',
                'caption' => 'Pickle Garden Architectural Entrance Sign',
                'alt_text' => 'Timber and brass entrance facade signage illuminated at night',
                'category' => 'events',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 11,
            ],
            [
                'album_id' => $courtsAlbum->id,
                'image' => 'gallery/courts/courts-02.jpg',
                'caption' => 'Indoor Championship Courts & High-Truss Roof',
                'alt_text' => 'Panoramic wide angle of tournament acrylic pickleball courts with indirect LED lighting',
                'category' => 'courts',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 12,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::updateOrCreate(
                ['image' => $item['image']],
                array_merge($item, [
                    'location_id' => $pjLocation?->id,
                    'is_private' => false,
                ])
            );
        }
    }
}
