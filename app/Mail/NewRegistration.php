<?php

namespace App\Mail;

use App\Models\Member;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the venue that someone registered on the website. */
class NewRegistration extends Mailable
{
    public function __construct(public Member $member) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New member registration: '.$this->member->name,
            replyTo: [new Address($this->member->email, $this->member->name)],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-registration');
    }
}
