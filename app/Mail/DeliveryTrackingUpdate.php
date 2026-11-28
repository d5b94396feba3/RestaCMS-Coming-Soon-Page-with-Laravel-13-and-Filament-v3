<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeliveryTrackingUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $siteName;

    public function __construct(Order $order, string $siteName = 'Our Restaurant')
    {
        $this->order = $order;
        $this->siteName = $siteName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->siteName}] Out for Delivery - Order #{$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.delivery-tracking-update',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}