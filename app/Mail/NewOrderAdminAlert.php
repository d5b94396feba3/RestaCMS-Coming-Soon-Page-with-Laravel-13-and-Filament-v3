<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderAdminAlert extends Mailable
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
        $customPrefix = Setting::where('key', 'admin_email_subject_prefix')->value('value');
        $prefix = !empty($customPrefix) ? trim($customPrefix) : '🚨 NEW ORDER ALERT';

        return new Envelope(
            subject: "{$prefix} #{$this->order->order_number} - {$this->siteName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-order-admin',
            with: [
                'order' => $this->order,
                'siteName' => $this->siteName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}