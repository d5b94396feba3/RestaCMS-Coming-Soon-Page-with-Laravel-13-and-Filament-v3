<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $siteName;

    public function __construct(User $user, string $siteName = 'Our Restaurant')
    {
        $this->user = $user;
        $this->siteName = $siteName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Welcome to {$this->siteName}!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: [
                'user' => $this->user,
                'siteName' => $this->siteName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}