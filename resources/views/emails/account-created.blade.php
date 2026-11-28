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
        p { color: #cbd5e1 !important; font-size: 15px; line-height: 1.6; margin: 10px 0; }
        .credentials-box { background-color: #020617; border: 1px solid #334155; border-radius: 12px; padding: 20px; margin: 20px 0; }
        .cred-label { color: #94a3b8 !important; font-size: 12px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
        .cred-value { color: #ffffff !important; font-size: 16px; font-weight: bold; font-family: monospace; margin-top: 4px; }
        .btn { display: inline-block; padding: 14px 28px; background-color: #ea580c !important; color: #ffffff !important; text-decoration: none; border-radius: 9999px; font-weight: bold; font-size: 14px; text-transform: uppercase; margin-top: 16px; }
        .footer { margin-top: 32px; text-align: center; font-size: 12px; color: #64748b !important; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Your Account Details</h2>
        </div>
        <p style="color: #ffffff !important; font-weight: 600; font-size: 16px;">Hello {{ $user->name }},</p>
        <p>An express customer account was created for you during checkout at {{ $siteName }}. You can use these credentials to log in and track your orders:</p>
        
        <div class="credentials-box">
            <div style="margin-bottom: 12px;">
                <div class="cred-label">Email Address</div>
                <div class="cred-value">{{ $user->email }}</div>
            </div>
            <div>
                <div class="cred-label">Temporary Password</div>
                <div class="cred-value" style="color: #f59e0b !important;">{{ $plainPassword }}</div>
            </div>
        </div>

        <div style="text-align: center; margin: 24px 0;">
            <a href="{{ route('login') }}" class="btn">Sign In to Your Dashboard</a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>