<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; background-color: #020617; color: #e2e8f0; margin: 0; padding: 20px; -webkit-font-smoothing: antialiased; }
        .container { max-width: 600px; margin: 0 auto; background-color: #0f172a; padding: 32px; border-radius: 16px; border: 1px solid #1e293b; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5); }
        .header { text-align: center; border-bottom: 1px solid #1e293b; padding-bottom: 24px; margin-bottom: 24px; }
        .header h1 { margin: 0; color: #ffffff !important; font-size: 24px; font-weight: 700; }
        p { color: #cbd5e1 !important; font-size: 15px; line-height: 1.6; margin: 12px 0; }
        .btn { display: inline-block; padding: 14px 28px; background-color: #ea580c !important; color: #ffffff !important; text-decoration: none; border-radius: 9999px; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 20px; }
        .footer { margin-top: 32px; text-align: center; font-size: 12px; color: #64748b !important; border-t: 1px solid #1e293b; pt: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{ $siteName }}</h1>
        </div>
        <p style="color: #ffffff !important; font-weight: 600; font-size: 16px;">Hello {{ $user->name }},</p>
        <p>Thank you for creating an account with {{ $siteName }}! You can now log in to manage your profile, view order history, and enjoy seamless fast checkout.</p>
        
        <div style="text-align: center; margin: 28px 0;">
            <a href="{{ route('login') }}" class="btn">Sign In to Your Account</a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>