<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated extends Mailable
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
        $hasOrderStatus = $this->order->isDirty('status') || $this->order->wasChanged('status');
        $hasCourierStatus = $this->order->isDirty('delivery_status') || $this->order->wasChanged('delivery_status');

        $formatStatus = fn($status) => match(strtolower((string)$status)) {
            'created'    => 'Created',
            'pending'    => 'Pending',
            'assigned'   => 'Driver Assigned',
            'en_route'   => 'Out for Delivery',
            'delivered'  => 'Delivered',
            'preparing'  => 'Preparing',
            'ready'      => 'Ready',
            'completed'  => 'Completed',
            'cancelled'  => 'Cancelled',
            default      => ucfirst(str_replace('_', ' ', (string)$status)),
        };

        if ($hasOrderStatus && $hasCourierStatus) {
            $orderFormatted = $formatStatus($this->order->status);
            $courierFormatted = $formatStatus($this->order->delivery_status);
            
            // If both are updated to completed/delivered
            if (strtolower($this->order->status) === 'completed' && strtolower($this->order->delivery_status) === 'delivered') {
                $subject = "Order #{$this->order->order_number} Delivered - {$this->siteName}";
            } else {
                $subject = "Update on Order #{$this->order->order_number}: {$orderFormatted} / {$courierFormatted} - {$this->siteName}";
            }
        } elseif ($hasCourierStatus) {
            $courierFormatted = $formatStatus($this->order->delivery_status);
            $subject = "Delivery Update on Order #{$this->order->order_number}: {$courierFormatted} - {$this->siteName}";
        } else {
            $orderFormatted = $formatStatus($this->order->status);
            $subject = "Order #{$this->order->order_number} Update: {$orderFormatted} - {$this->siteName}";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-updated',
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