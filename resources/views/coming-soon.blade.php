<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'Restaurant' }} — Coming Soon</title>

    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ \Illuminate\Support\Str::startsWith($settings['favicon'], 'http') ? $settings['favicon'] : asset('storage/' . $settings['favicon']) }}">
    @endif

    @php
        $brandPrimary = $settings['brand_primary_color'] ?? '#ea580c';
        $siteName     = $settings['site_name'] ?? 'Our Restaurant';
        $headline     = !empty($settings['coming_soon_title']) ? $settings['coming_soon_title'] : 'Something Delicious is Coming Soon';
        $message      = !empty($settings['coming_soon_message']) ? $settings['coming_soon_message'] : 'We are putting the finishing touches on our new online dining experience. Stay tuned for our grand launch!';
        $launchDate   = !empty($settings['coming_soon_launch_date']) ? \Carbon\Carbon::parse($settings['coming_soon_launch_date'])->toIso8601String() : null;
        $logoUrl      = !empty($settings['logo_image'])
            ? (\Illuminate\Support\Str::startsWith($settings['logo_image'], 'http') ? $settings['logo_image'] : asset('storage/' . $settings['logo_image']))
            : null;
    @endphp

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-primary: {{ $brandPrimary }};
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            background-color: #0c0a09;
            color: #f5f5f4;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-image: radial-gradient(circle at 50% 20%, rgba(234, 88, 12, 0.08) 0%, rgba(12, 10, 9, 0) 60%);
        }

        .top-accent-bar {
            height: 4px;
            width: 100%;
            background-color: var(--brand-primary);
            flex-shrink: 0;
        }

        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
        }

        .content-card {
            width: 100%;
            max-width: 680px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .brand-logo-wrap {
            margin-bottom: 28px;
        }

        .brand-logo {
            height: 120px;
            width: auto;
            max-width: 300px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            filter: drop-shadow(0 10px 25px rgba(0, 0, 0, 0.5));
        }

        .brand-name-fallback {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: #a8a29e;
            margin-bottom: 24px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #e7e5e4;
            background-color: rgba(28, 25, 23, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 20px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--brand-primary);
            box-shadow: 0 0 8px var(--brand-primary);
            animation: pulseDot 2s infinite ease-in-out;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.85); }
        }

        .headline {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.1rem, 4.5vw, 3.25rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .sub-message {
            font-size: 16px;
            line-height: 1.65;
            color: #a8a29e;
            max-width: 540px;
            margin: 0 auto 36px auto;
        }

        /* Horizontal 4-Column Countdown Grid */
        .countdown-wrapper {
            width: 100%;
            max-width: 560px;
            margin: 0 auto;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .countdown-box {
            background: linear-gradient(180deg, rgba(28, 25, 23, 0.95) 0%, rgba(20, 18, 16, 0.95) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 20px 10px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .countdown-value {
            font-size: clamp(1.75rem, 3.5vw, 2.5rem);
            font-weight: 700;
            line-height: 1;
            color: #ffffff;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
        }

        .countdown-value.accent {
            color: var(--brand-primary);
        }

        .countdown-label {
            margin-top: 8px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #78716c;
        }

        .contact-links {
            margin-top: 36px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 20px;
            font-size: 14px;
        }

        .contact-links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #a8a29e;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .contact-links a:hover {
            color: #ffffff;
        }

        .contact-icon {
            width: 16px;
            height: 16px;
            color: var(--brand-primary);
            flex-shrink: 0;
        }

        /* Clean Borderless Footer */
        .site-footer {
            padding: 24px 20px;
            text-align: center;
            font-size: 12px;
            color: #57534e;
            border: none;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        @media (max-width: 480px) {
            .brand-logo {
                height: 96px;
            }
            .countdown-grid {
                gap: 8px;
            }
            .countdown-box {
                padding: 16px 6px;
                border-radius: 12px;
            }
            .countdown-label {
                font-size: 9px;
                letter-spacing: 0.1em;
            }
        }
    </style>
</head>
<body>

    <div class="top-accent-bar"></div>

    <main class="main-container">
        <div class="content-card">

            @if($logoUrl)
                <div class="brand-logo-wrap">
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="brand-logo">
                </div>
            @else
                <div class="brand-name-fallback">{{ $siteName }}</div>
            @endif

            <div class="status-badge">
                <span class="status-dot"></span>
                <span>Launching Soon</span>
            </div>

            <h1 class="headline">{{ $headline }}</h1>

            <p class="sub-message">{{ $message }}</p>

            @if($launchDate)
                <div id="countdown-wrapper" data-launch="{{ $launchDate }}" class="countdown-wrapper">
                    <div class="countdown-grid">
                        <div class="countdown-box">
                            <div id="cd-days" class="countdown-value">00</div>
                            <div class="countdown-label">Days</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cd-hours" class="countdown-value">00</div>
                            <div class="countdown-label">Hours</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cd-minutes" class="countdown-value">00</div>
                            <div class="countdown-label">Minutes</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cd-seconds" class="countdown-value accent">00</div>
                            <div class="countdown-label">Seconds</div>
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty($settings['contact_phone']) || !empty($settings['contact_email']))
                <div class="contact-links">
                    @if(!empty($settings['contact_phone']))
                        <a href="tel:{{ $settings['contact_phone'] }}">
                            <svg class="contact-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            <span>{{ $settings['contact_phone'] }}</span>
                        </a>
                    @endif
                    @if(!empty($settings['contact_email']))
                        <a href="mailto:{{ $settings['contact_email'] }}">
                            <svg class="contact-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <span>{{ $settings['contact_email'] }}</span>
                        </a>
                    @endif
                </div>
            @endif

        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
        </div>
    </footer>

    @if($launchDate)
        <script>
            (function () {
                const wrapper = document.getElementById('countdown-wrapper');
                if (!wrapper) return;

                const targetTime = new Date(wrapper.dataset.launch).getTime();
                const daysEl     = document.getElementById('cd-days');
                const hoursEl    = document.getElementById('cd-hours');
                const minutesEl  = document.getElementById('cd-minutes');
                const secondsEl  = document.getElementById('cd-seconds');

                function pad(num) {
                    return String(Math.max(0, num)).padStart(2, '0');
                }

                function updateCountdown() {
                    const now  = Date.now();
                    const diff = targetTime - now;

                    if (diff <= 0) {
                        daysEl.textContent    = '00';
                        hoursEl.textContent   = '00';
                        minutesEl.textContent = '00';
                        secondsEl.textContent = '00';
                        return;
                    }

                    const days    = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours   = Math.floor((diff / (1000 * 60 * 60)) % 24);
                    const minutes = Math.floor((diff / (1000 * 60)) % 60);
                    const seconds = Math.floor((diff / 1000) % 60);

                    daysEl.textContent    = pad(days);
                    hoursEl.textContent   = pad(hours);
                    minutesEl.textContent = pad(minutes);
                    secondsEl.textContent = pad(seconds);
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            })();
        </script>
    @endif
</body>
</html>