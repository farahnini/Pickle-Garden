<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminTest extends TestCase
{
    public function test_admin_login_page_renders_successfully(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Admin Portal');
    }

    public function test_admin_dashboard_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Total Members');
    }

    public function test_admin_members_tab_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/members');

        $response->assertStatus(200);
        $response->assertSee('Members & VIP Management');
    }

    public function test_admin_events_tab_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/events');

        $response->assertStatus(200);
        $response->assertSee('Events & Socials Management');
    }

    public function test_admin_promotions_tab_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/promotions');

        $response->assertStatus(200);
        $response->assertSee('Promotions & Special Offers');
    }

    public function test_admin_gallery_tab_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/gallery');

        $response->assertStatus(200);
        $response->assertSee('Venue Gallery Media Studio');
    }

    public function test_admin_hours_tab_renders_successfully(): void
    {
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create();

        $response = $this->withSession(['admin_id' => $user->id])
            ->get('/admin/hours');

        $response->assertStatus(200);
        $response->assertSee('Operating Hours & Access');
    }
}
