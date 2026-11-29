<?php

namespace Tests\Feature;

use App\Mail\NewEnquiry;
use App\Mail\NewRegistration;
use App\Models\Location;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function question(array $overrides = []): array
    {
        return array_merge([
            'name' => "Aina O'Brien",
            'email' => 'aina@example.com',
            'question' => 'Can I book for a group of eight?',
            'consent' => '1',
            'captcha' => '12345',
        ], $overrides);
    }

    public function test_a_question_is_emailed_to_the_venue_with_reply_to_the_visitor(): void
    {
        Mail::fake();

        $this->withSession(['captcha' => '12345'])->post('/contact', $this->question())->assertRedirect(route('contact'));

        Mail::assertSent(NewEnquiry::class, function (NewEnquiry $mail) {
            $mail->assertSeeInText('group of eight');
            $mail->assertSeeInText("Aina O'Brien");

            return $mail->hasTo('hello@picklegarden.my') && $mail->hasReplyTo('aina@example.com');
        });
    }

    public function test_the_question_page_offers_whatsapp_or_email(): void
    {
        Location::create(['name' => 'Pickle Garden', 'slug' => 'pickle-garden', 'is_primary' => true, 'address' => '8233, Jalan 51A/225', 'city' => 'Petaling Jaya', 'state' => 'Selangor', 'postal_code' => '46100', 'whatsapp_number' => '+60 12-802 7222']);

        $this->get('/contact')
            ->assertSee('https://wa.me/60128027222', false)
            ->assertSee('Send by email');
    }

    public function test_a_wrong_security_code_sends_nothing(): void
    {
        Mail::fake();

        $this->withSession(['captcha' => '12345'])
            ->post('/contact', $this->question(['captcha' => '00000']))
            ->assertSessionHasErrors('captcha');

        Mail::assertNothingSent();
    }

    public function test_the_visitor_is_told_when_the_mail_server_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('mail server down'));

        $this->withSession(['captcha' => '12345'])->post('/contact', $this->question())->assertSessionHasErrors('mail');
    }

    public function test_a_new_registration_is_emailed_to_the_venue(): void
    {
        Mail::fake();
        $this->register();

        Mail::assertSent(NewRegistration::class, function (NewRegistration $mail) {
            $mail->assertSeeInText('aina@example.com');

            return $mail->hasTo('hello@picklegarden.my');
        });
    }

    public function test_a_registration_is_kept_when_the_mail_server_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('mail server down'));
        $this->register();

        $this->assertSame(1, Member::count());
    }

    private function register(): void
    {
        $this->withSession(['captcha' => '12345'])->post('/join', [
            'name' => 'Aina',
            'email' => 'aina@example.com',
            'phone' => '012-345 6789',
            'skill_level' => 'beginner',
            'preferred_times' => ['Weekend morning'],
            'consent' => '1',
            'captcha' => '12345',
        ])->assertRedirect(route('join'));
    }
}
