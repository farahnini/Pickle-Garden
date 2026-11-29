<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SharingTest extends TestCase
{
    use RefreshDatabase;

    public function test_links_use_https_behind_a_local_tunnel(): void
    {
        $this->get('/join', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('action="https://', false);
    }

    public function test_forwarded_headers_from_other_computers_are_ignored(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->get('/join', ['X-Forwarded-Proto' => 'https'])
            ->assertDontSee('action="https://', false);
    }

    public function test_member_accounts_cannot_enter_the_admin(): void
    {
        $member = User::factory()->create(['role' => 'member']);

        $this->withSession(['captcha' => '12345'])
            ->post('/admin/login', ['username' => $member->email, 'password' => 'password', 'captcha' => '12345'])
            ->assertSessionHasErrors('login')
            ->assertSessionMissing('admin_id');

        $this->withSession(['admin_id' => $member->id])
            ->get('/admin/members')
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_password_command_changes_the_password(): void
    {
        $user = User::factory()->create();

        $this->artisan('admin:password', ['email' => $user->email])
            ->expectsQuestion('New password (at least 12 characters)', 'a-long-test-passphrase')
            ->expectsQuestion('Type it again', 'a-long-test-passphrase')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('a-long-test-passphrase', $user->refresh()->password));
    }

    public function test_admin_password_command_refuses_a_short_password(): void
    {
        $user = User::factory()->create();

        $this->artisan('admin:password', ['email' => $user->email])
            ->expectsQuestion('New password (at least 12 characters)', 'short')
            ->assertFailed();

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }
}
