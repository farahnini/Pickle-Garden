<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Promotion;
use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_active_promotions_published_events_and_gallery_items(): void
    {
        // Create active promotion
        $activePromo = Promotion::create([
            'title' => 'Active Promotion Title',
            'description' => 'Save 20% on cafe items.',
            'active' => true,
        ]);

        // Create active event
        $activeEvent = Event::create([
            'title' => 'Published Event Title',
            'description' => 'Social match play night.',
            'active' => true,
            'status' => 'published',
            'event_date' => now()->addDays(2),
        ]);

        // Create gallery item
        $galleryItem = GalleryItem::create([
            'image' => 'custom-photo.jpg',
            'caption' => 'Dynamic Courtyard Entrance Caption',
            'display_order' => 1,
        ]);

        // Create operating hours
        \App\Models\OperatingHour::create([
            'day_of_week' => 'Monday',
            'open_time' => '08:00:00',
            'close_time' => '01:00:00',
            'is_closed' => false,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Verify active items are visible
        $response->assertSee('Active Promotion Title');
        $response->assertSee('Save 20% on cafe items.');
        $response->assertSee('Published Event Title');
        $response->assertSee('Social match play night.');
        $response->assertSee('Dynamic Courtyard Entrance Caption');
        $response->assertSee('Monday');
        $response->assertSee('8:00 AM');
        $response->assertSee('1:00 AM');
    }
}
