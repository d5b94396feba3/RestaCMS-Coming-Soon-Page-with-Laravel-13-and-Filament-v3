<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #020617; color: #e2e8f0; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #0f172a; padding: 32px; border-radius: 16px; border: 1px solid #1e293b; }
        .header { text-align: center; border-bottom: 1px solid #1e293b; padding-bottom: 20px; margin-bottom: 24px; }
        .header h2 { margin: 0; color: #ffffff !important; font-size: 22px; font-weight: 700; }
        .order-code { color: #94a3b8 !important; font-size: 14px; margin-top: 4px; }
        p { color: #cbd5e1 !important; font-size: 15px; line-height: 1.6; }
        .status-badge { display: inline-block; padding: 10px 20px; background-color: #0284c7 !important; color: #ffffff !important; border-radius: 9999px; font-weight: bold; text-transform: uppercase; font-size: 13px; letter-spacing: 1px; }
        .btn-track { display: inline-block; padding: 12px 24px; background-color: #ea580c !important; color: #ffffff !important; text-decoration: none; border-radius: 9999px; font-weight: bold; font-size: 13px; text-transform: uppercase; margin-top: 16px; }
        .footer { margin-top: 32px; text-align: center; font-size: 12px; color: #64748b !important; }
        .status-card { background-color: #1e293b; padding: 16px; border-radius: 12px; margin-bottom: 12px; }
        .status-label { font-size: 11px; text-transform: uppercase; color: #94a3b8; font-weight: 700; letter-spacing: 1px; margin-bottom: 6px; }
    </style>
</head>
<body>
    @php
        $hasOrderStatus = $order->isDirty('status') || $order->wasChanged('status');
        $hasCourierStatus = $order->isDirty('delivery_status') || $order->wasChanged('delivery_status');

        $formatStatus = function($status) {
            return match(strtolower((string)$status)) {
                'created'    => 'Order Created',
                'pending'    => 'Pending Dispatch',
                'assigned'   => 'Driver Assigned',
                'en_route'   => 'En Route / Out for Delivery',
                'delivered'  => 'Delivered to Customer',
                'preparing'  => 'In Kitchen / Preparing',
                'ready'      => 'Ready for Pickup / Delivery',
                'completed'  => 'Completed',
                'cancelled'  => 'Cancelled',
                default      => ucfirst(str_replace('_', ' ', (string)$status)),
            };
        };
    @endphp

    <div class="container">
        <div class="header">
            <h2>
                @if($hasOrderStatus && $hasCourierStatus)
                    Order & Delivery Status Update
                @elseif($hasCourierStatus)
                    Delivery Status Update
                @else
                    Order Status Update
                @endif
            </h2>
            <div class="order-code">Order #{{ $order->order_number }}</div>
        </div>
        <p style="color: #ffffff !important; font-weight: 600; font-size: 16px;">Hi {{ $order->customer_name }},</p>
        <p>Your order details have been updated:</p>
        
        <div style="margin: 24px 0;">
            @if($hasOrderStatus)
                <div class="status-card" style="text-align: center;">
                    <div class="status-label">Fulfillment Status</div>
                    <span class="status-badge">{{ $formatStatus($order->status) }}</span>
                </div>
            @endif

            @if($hasCourierStatus)
                <div class="status-card" style="text-align: center;">
                    <div class="status-label">Courier / Delivery Status</div>
                    <span class="status-badge" style="background-color: #d97706 !important;">{{ $formatStatus($order->delivery_status) }}</span>
                </div>
            @endif
        </div>

        @if($order->tracking_url)
            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ $order->tracking_url }}" class="btn-track">Track Live Delivery Courier</a>
            </div>
        @endif

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>