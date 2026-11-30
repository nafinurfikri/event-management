<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Registration $registration,
        public string $qrCode,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'E-Tiket Anda: '.$this->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-approved',
            with: [
                'registration' => $this->registration,
                'event' => $this->registration->event,
                'qrCode' => $this->qrCode,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
