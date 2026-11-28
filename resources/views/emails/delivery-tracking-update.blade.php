<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Tracking Update</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #0f172a; margin: 0; padding: 30px 15px; color: #f8fafc;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <div style="max-width: 600px; width: 100%; background-color: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 32px; text-align: left;">
                    
                    <h2 style="color: #f8fafc; font-size: 20px; font-weight: 700; margin-top: 0; margin-bottom: 16px; border-bottom: 2px solid #f59e0b; padding-bottom: 12px;">
                        Delivery Tracking Update
                    </h2>

                    <p style="font-size: 15px; line-height: 1.6; color: #e2e8f0; margin-top: 0; margin-bottom: 12px;">
                        Hello <strong>{{ $order->customer_name }}</strong>,
                    </p>

                    <p style="font-size: 15px; line-height: 1.6; color: #cbd5e1; margin-bottom: 24px;">
                        There is a delivery tracking update available for your order <strong style="color: #f59e0b;">#{{ $order->order_number }}</strong>.
                    </p>

                    @if(!empty($order->tracking_url))
                        <div style="margin: 28px 0; text-align: center;">
                            <a href="{{ $order->tracking_url }}" target="_blank" style="background-color: #f59e0b; color: #0f172a; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 14px; display: inline-block;">
                                View Tracking Link
                            </a>
                        </div>
                    @endif

                    <hr style="border: 0; border-top: 1px solid #334155; margin: 28px 0 20px 0;">

                    <p style="font-size: 13px; color: #94a3b8; margin: 0; text-align: center;">
                        {{ $siteName }}
                    </p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>