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
                'caption' => 'Paddles and balls, ready on court',
                'alt_text' => 'Pickle Garden paddles beside a basket and pickleballs on court',
                'category' => 'courts',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 1,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'exterior-night.jpeg',
                'caption' => 'Under the tree in the garden courtyard',
                'alt_text' => 'Three friends posing under a tree in the garden courtyard',
                'category' => 'events',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 2,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'garden-path-night.jpeg',
                'caption' => 'Selfie time at the café',
                'alt_text' => 'Two friends taking a selfie at a café table',
                'category' => 'cafe',
                'is_featured_home' => true,
                'is_featured_cafe' => true,
                'display_order' => 3,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'lobby-paddles-cooler.jpeg',
                'caption' => 'By the giant paddle wall',
                'alt_text' => 'Three friends beside the giant Pickle Garden paddle on a brick wall',
                'category' => 'courts',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 4,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'poster-changing-lounge.jpeg',
                'caption' => 'The changing room vanity',
                'alt_text' => 'Two friends at the changing room vanity with arched mirrors',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 5,
            ],
            [
                'album_id' => $facilitiesAlbum->id,
                'image' => 'poster-surau.jpeg',
                'caption' => 'Freshening up after a game',
                'alt_text' => 'Two friends hugging beside the changing room mirrors',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 6,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'orchids-close-up.jpeg',
                'caption' => 'Catching up beside the giant paddle',
                'alt_text' => 'Three friends chatting beside the giant paddle',
                'category' => 'cafe',
                'is_featured_home' => false,
                'is_featured_cafe' => true,
                'display_order' => 7,
            ],
            [
                'album_id' => $courtsAlbum->id,
                'image' => 'gear-flatlay.jpeg',
                'caption' => 'Cooling down in the player lounge',
                'alt_text' => 'Two players relaxing on the lounge sofa',
                'category' => 'courts',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 8,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'exterior-daylight.jpeg',
                'caption' => 'Coffee and laughs',
                'alt_text' => 'Two friends laughing over drinks at the café',
                'category' => 'events',
                'is_featured_home' => false,
                'is_featured_cafe' => false,
                'display_order' => 9,
            ],
            [
                'album_id' => $cafeAlbum->id,
                'image' => 'gallery/garden/garden-75.jpg',
                'caption' => 'A table for the whole rally',
                'alt_text' => 'Two friends at a long wooden café table',
                'category' => 'cafe',
                'is_featured_home' => true,
                'is_featured_cafe' => true,
                'display_order' => 10,
            ],
            [
                'album_id' => $socialAlbum->id,
                'image' => 'gallery/branding/branding-85.jpg',
                'caption' => 'A rally at the net',
                'alt_text' => 'Two players facing each other across the net',
                'category' => 'events',
                'is_featured_home' => true,
                'is_featured_cafe' => false,
                'display_order' => 11,
            ],
            [
                'album_id' => $courtsAlbum->id,
                'image' => 'gallery/courts/courts-02.jpg',
                'caption' => 'Our own Pickle Garden paddles',
                'alt_text' => 'Branded paddles leaning on a basket with pickleballs',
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
