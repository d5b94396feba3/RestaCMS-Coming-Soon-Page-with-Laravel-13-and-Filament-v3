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
        .order-code { color: #f59e0b !important; font-family: monospace; font-weight: bold; font-size: 16px; margin-top: 6px; }
        p { color: #cbd5e1 !important; font-size: 14px; line-height: 1.5; margin: 0 0 12px 0; }
        
        .info-card { background-color: #020617; border: 1px solid #1e293b; border-radius: 12px; padding: 16px; margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #0f172a; font-size: 13px; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #94a3b8 !important; }
        .info-value { color: #ffffff !important; font-weight: 600; text-align: right; }

        .tracking-box { background-color: #020617; border: 1px dashed #f59e0b; border-radius: 12px; padding: 16px; text-align: center; margin-bottom: 24px; }
        .tracking-btn { display: inline-block; background-color: #f59e0b; color: #020617 !important; font-weight: bold; padding: 10px 20px; border-radius: 9999px; text-decoration: none; font-size: 13px; text-transform: uppercase; margin-top: 10px; }

        .order-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .order-table th { color: #94a3b8 !important; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; border-bottom: 1px solid #1e293b; padding: 10px; text-align: left; }
        .order-table td { padding: 12px 10px; border-bottom: 1px solid #1e293b; color: #f1f5f9 !important; font-size: 14px; vertical-align: top; }
        .item-options { font-size: 11px; color: #94a3b8 !important; margin-top: 4px; line-height: 1.4; }
        .total-row td { font-weight: bold; color: #ffffff !important; font-size: 16px; border-top: 2px solid #334155; }
        .footer { margin-top: 32px; text-align: center; font-size: 12px; color: #64748b !important; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h2>Order Confirmation</h2>
            <div class="order-code">Order #{{ $order->order_number }}</div>
        </div>

        <p style="color: #ffffff !important; font-weight: 600; font-size: 15px;">Hi {{ $order->customer_name }},</p>
        <p>Thank you for your order! We have received your request and our kitchen is preparing it right now.</p>
        
        <!-- Fulfillment & Order Summary Info -->
        <div class="info-card">
            <div class="info-row">
                <span class="info-label">Fulfillment Type:</span>
                <span class="info-value" style="color: #f59e0b !important; text-transform: uppercase;">
                    @if($order->order_type === 'takeout')
                        Takeout / Pickup
                    @elseif($order->order_type === 'dine_in')
                        Dine-In
                    @else
                        Delivery
                    @endif
                </span>
            </div>
            @if(!empty($order->customer_phone))
                <div class="info-row">
                    <span class="info-label">Contact Phone:</span>
                    <span class="info-value">{{ $order->customer_phone }}</span>
                </div>
            @endif
            @if(!empty($order->delivery_address) && $order->order_type === 'delivery')
                <div class="info-row">
                    <span class="info-label">Delivery Address:</span>
                    <span class="info-value">{{ $order->delivery_address }}</span>
                </div>
            @endif
            @if(!empty($order->payment_method))
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value" style="text-transform: uppercase;">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                </div>
            @endif
        </div>

        <!-- Live Courier / Kitchen Tracking Section -->
        <div class="tracking-box">
            <div style="color: #f59e0b; font-weight: bold; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                Order Status & Tracking
            </div>
            <div style="color: #ffffff; font-size: 14px; font-weight: 600; margin-top: 6px;">
                @if(!empty($order->tracking_url))
                    Driver En Route / Dispatched
                @else
                    @if($order->order_type === 'takeout')
                        Order Sent to Kitchen (Preparing for Pickup)
                    @elseif($order->order_type === 'dine_in')
                        Order Received (Preparing Table)
                    @else
                        Order Received (In Kitchen)
                    @endif
                @endif
            </div>

            @if(!empty($order->tracking_url))
                <a href="{{ $order->tracking_url }}" target="_blank" class="tracking-btn">
                    Track Live Courier &rarr;
                </a>
            @endif
        </div>

        <!-- Ordered Items Table with Options, Ingredients & Sides -->
        <table class="order-table">
            <thead>
                <tr>
                    <th>Item Details</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div style="color: #ffffff !important; font-weight: 600;">{{ $item->item_name }}</div>
                            
                            {{-- Customizations Parsing (handles both 'customizations' and 'options') --}}
                            @php
                                $custData = [];
                                if (!empty($item->customizations)) {
                                    $custData = is_array($item->customizations) ? $item->customizations : json_decode($item->customizations, true);
                                } elseif (!empty($item->options)) {
                                    $custData = is_array($item->options) ? $item->options : json_decode($item->options, true);
                                }
                            @endphp

                            @if(!empty($custData) && is_array($custData))
                                <div class="item-options">
                                    {{-- Included Master Dish Ingredients --}}
                                    @if(!empty($custData['includedIngredients']) && is_array($custData['includedIngredients']))
                                        <div>
                                            <strong>Ingredients:</strong> {{ implode(', ', $custData['includedIngredients']) }}
                                        </div>
                                    @endif

                                    {{-- Selected Meal Portion / Size --}}
                                    @if(!empty($custData['selectedMealType']))
                                        <div>
                                            <strong>Meal Portion:</strong> {{ strtoupper($custData['selectedMealType']) }}
                                        </div>
                                    @elseif(!empty($custData['selectedSize']))
                                        <div>
                                            <strong>Portion Size:</strong> {{ $custData['selectedSize'] }}
                                        </div>
                                    @endif

                                    {{-- Side Option --}}
                                    @if(!empty($custData['side']))
                                        <div>
                                            <strong>Side Option:</strong> {{ $custData['side'] }}
                                        </div>
                                    @endif

                                    {{-- Item-Level Substitutions / Modifiers --}}
                                    @if(!empty($custData['substitutions']) && is_array($custData['substitutions']))
                                        @foreach($custData['substitutions'] as $groupKey => $subVal)
                                            @if(!empty($subVal))
                                                <div>
                                                    <strong>{{ ucfirst($groupKey) }}:</strong> {{ $subVal }}
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif

                                    {{-- Add-ons --}}
                                    @if(!empty($custData['addons']) && is_array($custData['addons']))
                                        <div>
                                            <strong>Item Add-ons:</strong> {{ implode(', ', $custData['addons']) }}
                                        </div>
                                    @endif

                                    {{-- Toppings & Extras --}}
                                    @if(!empty($custData['toppings']) && is_array($custData['toppings']))
                                        <div>
                                            <strong>Toppings & Extras:</strong> {{ implode(', ', $custData['toppings']) }}
                                        </div>
                                    @endif

                                    {{-- Generic options fallback for key-value array structures --}}
                                    @if(empty($custData['includedIngredients']) && empty($custData['substitutions']) && empty($custData['side']))
                                        @foreach($custData as $optionName => $optionValue)
                                            @if(!in_array($optionName, ['selectedMealType', 'selectedSize', 'sizePrice', 'addons', 'toppings', 'instructions']))
                                                <div>
                                                    <strong>{{ is_numeric($optionName) ? 'Side/Option' : ucfirst($optionName) }}:</strong> 
                                                    {{ is_array($optionValue) ? implode(', ', $optionValue) : $optionValue }}
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif

                                    {{-- Kitchen Notes inside customizations --}}
                                    @if(!empty($custData['instructions']))
                                        <div style="color: #f59e0b !important;">
                                            <strong>Note:</strong> {{ $custData['instructions'] }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if(!empty($item->special_instructions))
                                <div class="item-options" style="color: #f59e0b !important;">
                                    <strong>Note:</strong> {{ $item->special_instructions }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: center; color: #cbd5e1 !important; font-weight: 600;">{{ $item->quantity }}</td>
                        <td style="text-align: right; color: #ffffff !important; font-weight: 600;">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach

                {{-- Delivery Fee --}}
                @if(isset($order->delivery_fee) && $order->delivery_fee > 0)
                    <tr>
                        <td colspan="2" style="color: #cbd5e1 !important;">Delivery Fee</td>
                        <td style="text-align: right; color: #ffffff !important;">${{ number_format($order->delivery_fee, 2) }}</td>
                    </tr>
                @endif

                {{-- Tax Amount --}}
                @if(isset($order->tax_amount) && $order->tax_amount > 0)
                    <tr>
                        <td colspan="2" style="color: #cbd5e1 !important;">Tax</td>
                        <td style="text-align: right; color: #ffffff !important;">${{ number_format($order->tax_amount, 2) }}</td>
                    </tr>
                @endif

                {{-- Tip Amount --}}
                @if(isset($order->tip_amount) && $order->tip_amount > 0)
                    <tr>
                        <td colspan="2" style="color: #cbd5e1 !important;">Tip</td>
                        <td style="text-align: right; color: #ffffff !important;">${{ number_format($order->tip_amount, 2) }}</td>
                    </tr>
                @endif

                {{-- Total Paid --}}
                <tr class="total-row">
                    <td colspan="2" style="color: #ffffff !important;">Total Paid</td>
                    <td style="text-align: right; color: #f59e0b !important;">${{ number_format($order->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Footer Section -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $siteName ?? config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>