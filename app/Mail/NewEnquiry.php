<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** A question sent from the website. Replying answers the visitor directly. */
class NewEnquiry extends Mailable
{
    /** @param array{name: string, email: string, phone: ?string, question: string} $enquiry */
    public function __construct(public array $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Website question from '.$this->enquiry['name'],
            replyTo: [new Address($this->enquiry['email'], $this->enquiry['name'])],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-enquiry');
    }
}
