<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Address;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $contact)
    {
    }

    public function envelope(): Envelope
    {
        $name = trim(($this->contact['first_name'] ?? '').' '.($this->contact['last_name'] ?? ''));
        $replyTo = !empty($this->contact['email'])
            ? new Address($this->contact['email'], $name)
            : null;

        return new Envelope(
            subject: 'New portfolio message from '.$name,
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message-received',
            with: ['contact' => $this->contact],
        );
    }
}
