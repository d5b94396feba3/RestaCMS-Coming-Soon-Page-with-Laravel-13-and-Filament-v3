<?php

namespace App\Observers;

use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (($order->isDirty('status') || $order->isDirty('delivery_status')) && !empty($order->customer_email)) {
            try {
                $siteName = Setting::where('key', 'site_name')->value('value') ?? 'Our Restaurant';

                Mail::to($order->customer_email)->send(
                    new OrderStatusUpdated($order, $siteName)
                );
            } catch (\Exception $e) {
                Log::error("Order Status Change Email Notification Failed for Order #{$order->order_number}: " . $e->getMessage());
            }
        }
    }
}