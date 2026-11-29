<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SignupTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function registration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Aina Rahman',
            'email' => 'aina@gmail.com',
            'phone' => '012-345 6789',
            'skill_level' => 'beginner',
            'preferred_times' => ['Weekend morning'],
            'consent' => '1',
            'captcha' => '12345',
        ], $overrides);
    }

    public function test_registration_creates_a_pending_member(): void
    {
        $response = $this->withSession(['captcha' => '12345'])->post('/join', $this->registration());

        $response->assertRedirect(route('join'));
        $member = Member::sole();
        $this->assertSame('pending', $member->status);
        $this->assertSame(['Weekend morning'], $member->preferred_times);
        $this->assertNotNull($member->member_no);
    }

    public function test_registration_rejects_a_wrong_security_code(): void
    {
        $this->withSession(['captcha' => '12345'])
            ->post('/join', $this->registration(['captcha' => '00000']))
            ->assertSessionHasErrors('captcha');

        $this->assertDatabaseCount('members', 0);
    }

    public function test_admin_login_requires_the_security_code(): void
    {
        $user = User::factory()->create();

        $this->withSession(['captcha' => '12345'])
            ->post('/admin/login', ['username' => $user->email, 'password' => 'password', 'captcha' => '99999'])
            ->assertSessionHasErrors('captcha')
            ->assertSessionMissing('admin_id');

        $this->withSession(['captcha' => '12345'])
            ->post('/admin/login', ['username' => $user->email, 'password' => 'password', 'captcha' => '12345'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_id', $user->id);
    }

    public function test_the_security_code_is_never_written_as_text_in_the_page(): void
    {
        $response = $this->get('/admin/login')->assertOk();

        $response->assertDontSee(session('captcha'));
    }

    public function test_google_sign_up_prefills_the_verified_email_and_does_not_log_in_to_admin(): void
    {
        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'token']),
            'openidconnect.googleapis.com/*' => Http::response(['name' => 'Aina', 'email' => 'aina@gmail.com', 'email_verified' => true]),
        ]);

        $this->withSession(['google_state' => 'abc'])
            ->get('/auth/google/callback?state=abc&code=xyz')
            ->assertRedirect(route('join'))
            ->assertSessionHas('google_signup.email', 'aina@gmail.com')
            ->assertSessionMissing('admin_id');

        $this->withSession(['captcha' => '12345', 'google_signup' => ['name' => 'Aina', 'email' => 'aina@gmail.com']])
            ->post('/join', $this->registration(['email' => 'someone-else@gmail.com']));

        $this->assertSame('aina@gmail.com', Member::sole()->email);
    }

    public function test_google_callback_rejects_a_forged_state(): void
    {
        config(['services.google.client_id' => 'test-id']);
        Http::fake();

        $this->withSession(['google_state' => 'abc'])
            ->get('/auth/google/callback?state=forged&code=xyz')
            ->assertSessionHasErrors('google')
            ->assertSessionMissing('google_signup');

        Http::assertNothingSent();
    }

    public function test_member_export_needs_a_login_and_neutralises_formulas(): void
    {
        $this->get('/admin/members/export')->assertRedirect(route('admin.login'));

        Member::create(['name' => '=HYPERLINK("x")', 'email' => 'x@example.com', 'phone' => '012', 'preferred_times' => []]);

        $csv = $this->withSession(['admin_id' => User::factory()->create()->id])
            ->get('/admin/members/export')
            ->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }
}
