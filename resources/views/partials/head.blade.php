<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Dynamic SEO Meta Tags with Fallbacks -->
<title>{{ $page->meta_title ?? ($settings['site_name'] ?? 'RESTAURANT SITE') . (!empty($settings['site_tagline']) ? ' | ' . $settings['site_tagline'] : '') }}</title>
<meta name="description" content="{{ $page->meta_description ?? $settings['site_description'] ?? 'Experience chef-crafted artisanal pastas, seasonal ingredients, and fine dining.' }}">

@php
    // Normalize page keywords
    $pageKeywords = $page->meta_keywords ?? [];
    if (is_string($pageKeywords)) {
        $decoded = json_decode($pageKeywords, true);
        $pageKeywords = is_array($decoded) ? $decoded : array_map('trim', explode(',', $pageKeywords));
    }

    // Normalize global settings keywords
    $globalKeywordsSetting = $settings['seo_keywords'] ?? 'Italian Restaurant, Fine Dining, Artisanal Pasta, Fresh Seafood';
    if (is_string($globalKeywordsSetting)) {
        $decodedGlobal = json_decode($globalKeywordsSetting, true);
        $globalKeywords = is_array($decodedGlobal) ? $decodedGlobal : array_map('trim', explode(',', $globalKeywordsSetting));
    } else {
        $globalKeywords = is_array($globalKeywordsSetting) ? $globalKeywordsSetting : [];
    }

    // Merge, clean, and deduplicate keywords
    $allKeywords = array_merge((array) $pageKeywords, (array) $globalKeywords);
    $activeKeywords = array_unique(array_filter(array_map('trim', $allKeywords)));

    // Dynamic branding color fallbacks from settings
    $brandPrimary = $settings['brand_primary_color'] ?? '#ea580c';
    $announcementBg = $settings['announcement_bg_color'] ?? '#7f1d1d';

    // Logo Sizing Control Variables (Tied to the CMS Settings panel)
    $logoHeightDesktop = $settings['logo_height_desktop'] ?? '4.5';
    $logoHeightMobile  = $settings['logo_height_mobile'] ?? '3.5';

    // Dynamic Global Font Settings Resolution
    $selectedFont = $settings['global_font'] ?? 'Inter';
    
    // Web-safe font family fallback mapping
    $webSafeFonts = [
        'Arial' => 'Arial, Helvetica, sans-serif',
        'Helvetica' => 'Helvetica, Arial, sans-serif',
        'Verdana' => 'Verdana, Geneva, sans-serif',
        'Trebuchet MS' => '"Trebuchet MS", Helvetica, sans-serif',
        'Tahoma' => 'Tahoma, Geneva, sans-serif',
        'Gill Sans' => '"Gill Sans", "Gill Sans MT", Calibri, sans-serif',
        'Georgia' => 'Georgia, serif',
        'Times New Roman' => '"Times New Roman", Times, serif',
        'Garamond' => 'Garamond, Baskerville, serif',
        'Palatino' => '"Palatino Linotype", Palatino, serif',
        'Didot' => 'Didot, Bodoni MT, serif',
        'Courier New' => '"Courier New", Courier, monospace',
        'Impact' => 'Impact, Haettenschweiler, sans-serif',
    ];

    $isWebSafe = array_key_exists($selectedFont, $webSafeFonts);
    $fontFamilyCss = $isWebSafe ? $webSafeFonts[$selectedFont] : '"' . $selectedFont . '", sans-serif';

    // Stripe Gateway Settings Extraction
    $stripeEnabled = filter_var($settings['stripe_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $stripeMode = $settings['stripe_environment'] ?? 'test';
    $stripePubKey = $stripeMode === 'live' 
        ? ($settings['stripe_live_publishable_key'] ?? '') 
        : ($settings['stripe_test_publishable_key'] ?? '');

    // Square Gateway Settings Extraction
    $squareEnabled = filter_var($settings['square_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $squareMode = $settings['square_environment'] ?? 'sandbox';
    $squareAppId = $settings['square_application_id'] ?? '';
    $squareLocId = $settings['square_location_id'] ?? '';

    // Clover Gateway Settings Extraction
    $cloverEnabled = filter_var($settings['clover_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $cloverMode = $settings['clover_environment'] ?? 'sandbox';
    $cloverMerchantId = $settings['clover_merchant_id'] ?? '';
    $cloverPakmsKey = $settings['clover_pakms_api_key'] ?? '';

    // Authorize.Net Gateway Settings Extraction
    $authorizenetEnabled = filter_var($settings['authorizenet_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $authorizenetMode = $settings['authorizenet_environment'] ?? 'sandbox';
    $authorizenetApiLoginId = $settings['authorizenet_api_login_id'] ?? '';
    $authorizenetClientKey = $settings['authorizenet_public_client_key'] ?? '';

    // PayPal Gateway Settings Extraction
    $paypalEnabled = filter_var($settings['paypal_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $paypalClientId = $settings['paypal_client_id'] ?? '';

    // Cash on Delivery
    $codEnabled = filter_var($settings['cod_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

    // Delivery Courier Settings & Enabled Flags
    $selectedCourier = $settings['selected_delivery_courier'] ?? 'doordash';
    $doordashEnabled = filter_var($settings['doordash_enabled'] ?? ($settings['doordash_drive_enabled'] ?? true), FILTER_VALIDATE_BOOLEAN);
    $uberEnabled     = filter_var($settings['uber_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
    $selfEnabled     = filter_var($settings['self_delivery_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

    // Automatically set default active courier
    $defaultCourier = $doordashEnabled ? 'doordash' : ($uberEnabled ? 'uber' : ($selfEnabled ? 'self' : 'doordash'));
    
    $defaultDeliveryFee = filter_var($settings['self_delivery_flat_fee'] ?? '3.99', FILTER_VALIDATE_FLOAT);
@endphp
<meta name="keywords" content="{{ implode(', ', $activeKeywords) }}">

<!-- Open Graph / Social Sharing Meta Tags -->
<meta property="og:site_name" content="{{ $settings['site_name'] ?? 'RESTAURANT SITE' }}">
<meta property="og:title" content="{{ $page->meta_title ?? ($settings['site_name'] ?? 'RESTAURANT SITE') }}">
<meta property="og:description" content="{{ $page->meta_description ?? ($settings['site_description'] ?? 'Experience chef-crafted artisanal pastas, seasonal ingredients, and fine dining.') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">

@php
    // Root domain uses dedicated global og_image (never overridden by dynamic $page->og_image)
    $isRootDomain = request()->is('/') || request()->is('home');
    $ogImage = $isRootDomain
        ? (!empty($settings['og_image']) ? $settings['og_image'] : ($settings['logo_image'] ?? null))
        : (!empty($page->og_image) ? $page->og_image : (!empty($settings['og_image']) ? $settings['og_image'] : ($settings['logo_image'] ?? null)));
@endphp

@if(!empty($ogImage))
    @php
        $ogImageUrl = Str::startsWith($ogImage, 'http') ? $ogImage : asset('storage/' . $ogImage);
    @endphp
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:image:secure_url" content="{{ $ogImageUrl }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $page->meta_title ?? ($settings['site_name'] ?? 'RESTAURANT SITE') }}">
    <meta name="twitter:description" content="{{ $page->meta_description ?? ($settings['site_description'] ?? 'Experience chef-crafted artisanal pastas, seasonal ingredients, and fine dining.') }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">
    @if(!empty($settings['social_twitter']))
        @php
            $twitterHandle = '@' . basename(rtrim($settings['social_twitter'], '/'));
        @endphp
        <meta name="twitter:site" content="{{ $twitterHandle }}">
        <meta name="twitter:creator" content="{{ $twitterHandle }}">
    @endif
@endif

<!-- Favicon Loader -->
@if(!empty($settings['favicon']))
    <link rel="icon" href="{{ Str::startsWith($settings['favicon'], 'http') ? $settings['favicon'] : asset('storage/' . $settings['favicon']) }}">
@endif

<!-- Dynamic Google Fonts / Web Fonts Loader -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

@if(!$isWebSafe)
    <link href="https://fonts.googleapis.com/css2?family={{ urlencode($selectedFont) }}:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
@else
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
@endif

@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- Official Stripe Web Payments SDK -->
@if($stripeEnabled)
    <script defer src="https://js.stripe.com/v3/"></script>
@endif

<!-- Official Square Web Payments SDK -->
@if($squareEnabled)
    @if($squareMode === 'production')
        <script defer src="https://web.squarecdn.com/v1/square.js"></script>
    @else
        <script defer src="https://sandbox.web.squarecdn.com/v1/square.js"></script>
    @endif
@endif

<!-- Official Clover Hosted Checkout iframe SDK -->
@if($cloverEnabled)
    @if($cloverMode === 'production')
        <script defer src="https://checkout.clover.com/sdk.js"></script>
    @else
        <script defer src="https://checkout.sandbox.dev.clover.com/sdk.js"></script>
    @endif
@endif

<!-- Official Authorize.Net Accept.js SDK -->
@if($authorizenetEnabled)
    @if($authorizenetMode === 'production')
        <script defer src="https://js.authorize.net/v1/Accept.js" charset="utf-8"></script>
    @else
        <script defer src="https://jstest.authorize.net/v1/Accept.js" charset="utf-8"></script>
    @endif
@endif

<!-- Official PayPal JS SDK -->
@if($paypalEnabled && !empty($paypalClientId))
    <script defer src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency=USD"></script>
@endif

<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
<script defer src="{{ asset('js/custom.js') }}"></script>
<script defer src="{{ asset('js/payment-gateways.js') }}"></script>
<script defer src="{{ asset('js/store.js') }}"></script>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Category & Menu Item SEO Data Integration -->
@php
    $schemaSections = [];
    $categoryKeywordsList = [];

    if (isset($categories) && count($categories) > 0) {
        foreach ($categories as $category) {
            if (!empty($category->meta_keywords)) {
                $catKw = is_string($category->meta_keywords) ? (json_decode($category->meta_keywords, true) ?? [$category->meta_keywords]) : $category->meta_keywords;
                if (is_array($catKw)) {
                    $categoryKeywordsList = array_merge($categoryKeywordsList, $catKw);
                } else {
                    $categoryKeywordsList[] = $catKw;
                }
            }

            $items = [];
            if (isset($category->menuItems) && count($category->menuItems) > 0) {
                foreach ($category->menuItems as $item) {
                    if (!empty($item->meta_keywords)) {
                        $itemKw = is_string($item->meta_keywords) ? (json_decode($item->meta_keywords, true) ?? [$item->meta_keywords]) : $item->meta_keywords;
                        if (is_array($itemKw)) {
                            $categoryKeywordsList = array_merge($categoryKeywordsList, $itemKw);
                        } else {
                            $categoryKeywordsList[] = $itemKw;
                        }
                    }

                    $itemSchema = [
                        '@type' => 'MenuItem',
                        'name' => !empty($item->meta_title) ? $item->meta_title : $item->name,
                        'description' => !empty($item->meta_description) ? $item->meta_description : $item->description,
                        'offers' => [
                            '@type' => 'Offer',
                            'price' => number_format((float) $item->price, 2, '.', ''),
                            'priceCurrency' => 'USD'
                        ]
                    ];

                    $itemImg = !empty($item->og_image) ? $item->og_image : ($item->image ?? null);
                    if (!empty($itemImg)) {
                        $itemSchema['image'] = Str::startsWith($itemImg, 'http') ? $itemImg : asset('storage/' . $itemImg);
                    }

                    $items[] = $itemSchema;
                }
            }

            $schemaSections[] = [
                '@type' => 'MenuSection',
                'name' => !empty($category->meta_title) ? $category->meta_title : $category->name,
                'description' => !empty($category->meta_description) ? $category->meta_description : ($category->description ?? ''),
                'hasMenuItem' => $items
            ];
        }
    }

    $formattedCategoryKeywords = !empty($categoryKeywordsList) ? implode(', ', array_unique(array_filter(array_map('trim', $categoryKeywordsList)))) : null;

    $allKeywords = array_filter([
        is_array($page->meta_keywords ?? null) ? implode(', ', $page->meta_keywords) : ($page->meta_keywords ?? null),
        $formattedCategoryKeywords,
        is_array($settings['seo_keywords'] ?? null) ? implode(', ', $settings['seo_keywords']) : ($settings['seo_keywords'] ?? $settings['site_keywords'] ?? null),
    ]);
    $mergedKeywords = implode(', ', array_unique(array_filter(array_map('trim', explode(', ', implode(', ', $allKeywords))))));

    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'Restaurant',
        'name' => $settings['site_name'] ?? 'RESTAURANT SITE',
        'description' => $settings['site_description'] ?? 'Artisanal Dining & Kitchen',
        'telephone' => $settings['contact_phone'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings['address_line_1'] ?? ''
        ],
        'hasMenu' => [
            '@type' => 'Menu',
            'name' => 'Main Dining Menu',
            'hasMenuSection' => $schemaSections
        ]
    ];
@endphp

@if(!empty($mergedKeywords))
    <meta name="keywords" content="{{ $mergedKeywords }}">
@endif

<script type="application/ld+json">
    {!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<style>
[x-cloak] { display: none !important; }

:root {
    --brand-primary: {{ $brandPrimary }};
    --announcement-bg: {{ $announcementBg }};
    --global-font-family: {!! $fontFamilyCss !!};
    --logo-height-desktop: {{ $logoHeightDesktop }}rem;
    --logo-height-mobile: {{ $logoHeightMobile }}rem;
}

/* Apply Standard CMS Dynamic Font Override across Tailwind classes */
body, .font-sans {
    font-family: var(--global-font-family) !important;
}

/* Force header padding to be tight top and bottom to reduce height gap */
header {
    padding-top: 0.25rem !important;
    padding-bottom: 0.25rem !important;
}
header > div, header > nav {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

.custom-dynamic-btn {
    background-color: var(--brand-primary) !important;
    background-image: none !important;
}
.custom-dynamic-btn:hover {
    opacity: 0.9 !important;
}
.custom-dynamic-bg {
    background-color: var(--announcement-bg) !important;
}

.custom-header-logo {
    height: var(--logo-height-desktop) !important;
    max-height: none !important;
    width: auto !important;
    object-fit: contain !important;
    transition: transform 0.3s ease !important;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1)) !important;
}

.custom-header-logo:hover {
    transform: scale(1.05) !important;
}

.custom-footer-logo {
    height: var(--logo-height-desktop) !important;
    max-height: none !important;
    width: auto !important;
    object-fit: contain !important;
    transition: transform 0.3s ease !important;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1)) !important;
}

.custom-footer-logo:hover {
    transform: scale(1.05) !important;
}

@media (max-width: 768px) {
    .custom-header-logo,
    .custom-footer-logo {
        height: var(--logo-height-mobile) !important;
        max-height: none !important;
    }
}

.custom-hero-section {
    min-height: 220px !important;
}

@media (min-width: 1024px) {
    .custom-hero-section {
        min-height: 250px !important;
    }
}

/* CUSTOM CSS FOR EXACT HERO IMAGE HEIGHT FIT */
.custom-hero-img-fit {
    height: 100% !important;
    max-height: 100% !important;
    width: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
    display: block !important;
}

.custom-hero-gradient-desktop {
    display: none;
    position: absolute;
    inset: 0;
    z-index: 10;
    background: linear-gradient(
        to right, 
        rgba(12, 10, 9, 0.95) 0%, 
        rgba(12, 10, 9, 0.4) 30%, 
        rgba(12, 10, 9, 0) 100%
    );
}

.custom-hero-gradient-mobile {
    position: absolute;
    inset: 0;
    z-index: 10;
    background: linear-gradient(
        to bottom,
        rgba(12, 10, 9, 0.85) 0%,
        rgba(12, 10, 9, 0.65) 50%,
        rgba(12, 10, 9, 0.95) 100%
    );
}

@media (min-width: 1024px) {
    .custom-hero-gradient-desktop {
        display: block;
    }
    .custom-hero-gradient-mobile {
        display: none;
    }
}

.hero-text-container-fixed {
    height: 310px !important;
    min-height: 310px !important;
    max-height: 310px !important;
    position: relative !important;
    overflow: hidden !important;
}

@media (max-width: 640px) {
    .hero-text-container-fixed {
        height: 210px !important;
        min-height: 210px !important;
        max-height: 210px !important;
    }
}

@media (min-width: 1024px) {
    .hero-text-container-fixed {
        height: 270px !important;
        min-height: 270px !important;
        max-height: 270px !important;
    }
}

.hero-title-clamp {
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    line-height: 1.18 !important;
    padding-bottom: 0.25rem !important;
}

.hero-desc-clamp {
    display: -webkit-box !important;
    -webkit-line-clamp: 4 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
    line-height: 1.6 !important;
    padding-bottom: 0.25rem !important;
}

.btn-spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: #ffffff;
    border-radius: 50%;
    flex-shrink: 0;
    animation: custom-spin 0.8s linear infinite;
}

@keyframes custom-spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

</style>