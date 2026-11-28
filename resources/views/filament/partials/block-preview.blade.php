@php
    $dbBrandColor = '#ea580c';
    try {
        if (class_exists(\App\Models\Setting::class)) {
            $brandSetting = \App\Models\Setting::where('key', 'brand_primary_color')->value('value');
            if (!empty($brandSetting)) {
                $dbBrandColor = $brandSetting;
            } elseif (isset($settings['brand_primary_color'])) {
                $dbBrandColor = $settings['brand_primary_color'];
            }
        }
    } catch (\Throwable $e) {
        $dbBrandColor = '#ea580c';
    }
@endphp

<style>
    .bp-wrapper {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e7e5e4;
        overflow: hidden;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        width: 100%;
        padding: 24px;
        font-family: ui-sans-serif, system-ui, sans-serif;
        color: #0f172a;
    }
    .bp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f5f5f4;
        font-size: 11px;
        font-family: monospace;
        color: #78716c;
    }
    .bp-header-title {
        font-weight: 600;
        color: #1c1917;
    }
    .bp-badge-sync {
        background: #fef3c7;
        color: #92400e;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 9px;
        text-transform: uppercase;
        font-weight: bold;
    }
    
    /* Shared Section Styles */
    .bp-section-dark {
        position: relative;
        background: #09090b;
        color: #ffffff;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #292524;
    }
    .bp-section-light {
        background: #fafaf9;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e7e5e4;
    }
    .bp-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 12px;
        border-radius: 9999px;
        background: rgba(0,0,0,0.8);
        border: 1px solid rgba(251,191,36,0.3);
        color: #fde68a;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 12px;
    }
    .bp-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #fbbf24;
    }
    .bp-heading {
        font-size: 18px;
        font-family: Georgia, serif;
        line-height: 1.2;
        margin-bottom: 6px;
        font-weight: normal;
        color: #ffffff;
    }
    .bp-desc {
        color: #a8a29e;
        font-size: 11px;
        line-height: 1.4;
        margin-bottom: 12px;
        font-weight: 300;
    }
    
    /* Dynamic Button Style using DB Brand Color */
    .bp-btn-primary {
        background-color: {{ $dbBrandColor }} !important;
        background-image: none !important;
        color: #ffffff !important;
        font-weight: bold;
        padding: 8px 16px;
        border-radius: 9999px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
        text-decoration: none;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.2);
    }
    .bp-btn-primary:hover {
        opacity: 0.9;
    }
    .bp-btn-secondary {
        border: 1px solid #78716c;
        color: #e7e5e4;
        padding: 8px 16px;
        border-radius: 9999px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
        text-decoration: none;
    }
    .bp-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 16px;
        align-items: center;
    }
    .bp-img-box {
        height: 130px;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
    }
    .bp-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="bp-wrapper">
    <div class="bp-header">
        <span class="bp-header-title">Live Component Preview</span>
        <span class="bp-badge-sync">Active Sync</span>
    </div>

    @php
        $type = $get('block_type');
    @endphp

    <div style="width: 100%;">
        @if($type === 'hero_slider_widget')
            @php
                $badge = $get('hero_badge') ?: 'Chef Specials & Fine Dining';
                $title = $get('hero_title') ?: 'Handcrafted Pastas & Coastal Flavors';
                $subtitle = $get('hero_subtitle') ?: 'Immerse yourself in artisanal recipes crafted daily.';
                $btnText = $get('hero_primary_button_text') ?: 'Order Online';
                $secText = $get('hero_secondary_button_text') ?: 'Explore Full Menu';
                $img = $get('hero_image');
                $imgUrl = !empty($img) ? (is_array($img) ? asset('storage/' . reset($img)) : asset('storage/' . $img)) : 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=1920&q=80';
            @endphp
            <div class="bp-section-dark" style="min-height: 200px; display: flex; align-items: center; overflow-hidden; padding: 32px;">
                <div style="position: absolute; inset: 0; opacity: 0.5; overflow: hidden; border-radius: 12px;">
                    <img src="{{ $imgUrl }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="position: relative; z-index: 10; max-width: 450px;">
                    <div class="bp-badge">
                        <span class="bp-badge-dot"></span> {{ $badge }}
                    </div>
                    <h1 style="font-size: 24px; font-family: Georgia, serif; line-height: 1.2; margin-bottom: 8px; font-weight: normal; color: #ffffff;">{{ $title }}</h1>
                    <p style="color: #d6d3d1; font-size: 12px; line-height: 1.5; margin-bottom: 16px; font-weight: 300;">{{ $subtitle }}</p>
                    <div style="display: flex; gap: 8px;">
                        <a href="#" class="bp-btn-primary">{{ $btnText }}</a>
                        <a href="#" class="bp-btn-secondary">{{ $secText }}</a>
                    </div>
                </div>
            </div>

        @elseif($type === 'highlights_bar_widget')
            <div class="bp-section-dark" style="padding: 20px;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; text-align: center;">
                    @for($i = 1; $i <= 4; $i++)
                        @php $hlVal = $get('highlight_' . $i) ?: match($i) { 1 => 'Artisanal Ingredients', 2 => 'Handcrafted Daily', 3 => 'Authentic Recipes', 4 => 'Warm Hospitality', default => '' }; @endphp
                        <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                            <span class="bp-badge-dot"></span>
                            <span style="text-transform: uppercase; letter-spacing: 0.05em; font-size: 10px; font-weight: 500; color: #f5f5f4;">{{ $hlVal }}</span>
                        </div>
                    @endfor
                </div>
            </div>

        @elseif($type === 'culinary_tradition_widget')
            @php
                $role = $get('story_role') ?: 'Our Heritage';
                $title = $get('story_title') ?: 'Rooted in Tradition, Crafted with Passion';
                $desc = $get('story_description') ?: 'Every dish tells a story of heritage, blending time-honored techniques with fresh, local ingredients.';
                $linkLbl = $get('story_link_label') ?: 'Read Our Full Story';
                $img = $get('story_image');
                $imgUrl = !empty($img) ? (is_array($img) ? asset('storage/' . reset($img)) : asset('storage/' . $img)) : 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1000&q=80';
            @endphp
            <div class="bp-section-dark bp-grid-2">
                <div class="bp-img-box">
                    <img src="{{ $imgUrl }}">
                </div>
                <div>
                    <span style="color: #fbbf24; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $role }}</span>
                    <h3 class="bp-heading">{{ $title }}</h3>
                    <p class="bp-desc">{{ $desc }}</p>
                    <span style="color: #fbbf24; font-size: 10px; font-weight: bold; text-transform: uppercase;">{{ $linkLbl }} &rarr;</span>
                </div>
            </div>

        @elseif($type === 'about_heritage_widget')
            @php
                $badge = $get('about_badge') ?: 'Our Story';
                $heading = $get('about_heading') ?: 'A Legacy of Culinary Excellence';
                $p1 = $get('about_paragraph_1') ?: 'Founded with a deep appreciation for authentic coastal flavors, our kitchen has been serving unforgettable meals.';
                $img1 = $get('about_image_1');
                $img1Url = !empty($img1) ? (is_array($img1) ? asset('storage/' . reset($img1)) : asset('storage/' . $img1)) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80';
            @endphp
            <div class="bp-section-light bp-grid-2">
                <div class="bp-img-box" style="box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                    <img src="{{ $img1Url }}">
                </div>
                <div>
                    <span style="color: #d97706; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $badge }}</span>
                    <h2 style="font-size: 16px; font-family: Georgia, serif; color: #1c1917; margin-bottom: 6px; font-weight: normal;">{{ $heading }}</h2>
                    <p style="color: #57534e; font-size: 11px; line-height: 1.4; font-weight: 300;">{{ $p1 }}</p>
                </div>
            </div>

        @elseif($type === 'delivery_section_widget')
            @php
                $badge = $get('delivery_badge') ?: 'Convenient Dining';
                $heading = $get('delivery_heading') ?: 'Enjoy Our Flavors at Home';
                $desc = $get('delivery_desc') ?: 'Order directly online for pickup or delivery and experience restaurant quality in your home.';
                $btnTxt = $get('delivery_button_text') ?: 'Order Direct Online';
                $img = $get('delivery_image');
                $imgUrl = !empty($img) ? (is_array($img) ? asset('storage/' . reset($img)) : asset('storage/' . $img)) : 'https://images.unsplash.com/photo-1526367790999-0150786686a2?auto=format&fit=crop&w=1000&q=80';
            @endphp
            <div class="bp-section-dark bp-grid-2">
                <div class="bp-img-box">
                    <img src="{{ $imgUrl }}">
                </div>
                <div>
                    <span style="color: #34d399; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $badge }}</span>
                    <h2 class="bp-heading">{{ $heading }}</h2>
                    <p class="bp-desc">{{ $desc }}</p>
                    <a href="#" class="bp-btn-primary">{{ $btnTxt }}</a>
                </div>
            </div>

        @elseif($type === 'testimonials_widget')
            @php
                $badge = $get('testimonial_badge') ?: 'Testimonials';
                $heading = $get('testimonial_heading') ?: 'Loved by Our Guests';
            @endphp
            <div class="bp-section-dark" style="text-align: center;">
                <span style="color: #fbbf24; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $badge }}</span>
                <h2 class="bp-heading" style="margin-bottom: 12px;">{{ $heading }}</h2>
                <div style="background: #09090b; padding: 16px; border-radius: 8px; border: 1px solid #292524; text-align: left; max-width: 320px; margin: 0 auto;">
                    <div style="color: #fbbf24; font-size: 11px; margin-bottom: 4px;">★★★★★</div>
                    <p style="color: #d6d3d1; font-size: 11px; line-height: 1.4; margin-bottom: 8px; font-weight: 300;">"An absolute culinary masterpiece from start to finish. The handmade pasta melts in your mouth!"</p>
                    <div style="font-family: Georgia, serif; font-size: 11px; color: #e7e5e4;">— Sarah Jenkins</div>
                </div>
            </div>

        @elseif($type === 'hours_location_widget')
            @php
                $badge = $get('hours_location_badge') ?: 'Visit Us';
                $heading = $get('hours_location_heading') ?: 'Hours & Location';
                $weekday = $get('hours_weekday') ?: '11:30 AM – 10:00 PM';
                $weekend = $get('hours_weekend') ?: '11:30 AM – 11:00 PM';
            @endphp
            <div class="bp-section-light bp-grid-2" style="grid-template-columns: 1.2fr 1fr;">
                <div>
                    <span style="color: #d97706; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $badge }}</span>
                    <h3 style="font-size: 16px; font-family: Georgia, serif; color: #1c1917; margin-bottom: 10px; font-weight: normal;">{{ $heading }}</h3>
                    <div style="background: #ffffff; padding: 12px; border-radius: 8px; border: 1px solid #e7e5e4; font-size: 11px; color: #57534e;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px; border-bottom: 1px solid #f5f5f4; padding-bottom: 6px;"><strong style="color: #1c1917;">Mon – Thu:</strong> <span>{{ $weekday }}</span></div>
                        <div style="display: flex; justify-content: space-between;"><strong style="color: #1c1917;">Fri – Sat:</strong> <span style="color: #b45309; font-weight: 500;">{{ $weekend }}</span></div>
                    </div>
                </div>
                <div style="background: #d6d3d1; border-radius: 8px; height: 120px; display: flex; align-items: center; justify-content: center; color: #78716c; font-size: 11px; font-family: monospace;">
                    [ Google Map Embed ]
                </div>
            </div>

        @elseif($type === 'featured_menu_grid_widget')
            @php
                $badge = $get('menu_badge') ?: 'Chef Specials';
                $heading = $get('menu_heading') ?: 'Featured Culinary Creations';
                $sub = $get('menu_subheading') ?: 'Made fresh daily using traditional methods passed down through generations.';
            @endphp
            <div class="bp-section-light">
                <div style="margin-bottom: 12px;">
                    <span style="color: #d97706; font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 4px; font-weight: bold;">{{ $badge }}</span>
                    <h2 style="font-size: 16px; font-family: Georgia, serif; color: #1c1917; margin-bottom: 2px; font-weight: normal;">{{ $heading }}</h2>
                    <p style="color: #78716c; font-size: 10px; font-weight: 300;">{{ $sub }}</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                    <div style="background: #ffffff; padding: 10px; border-radius: 8px; border: 1px solid #e7e5e4;">
                        <div style="background: #f5f5f4; height: 70px; border-radius: 6px; margin-bottom: 6px;"></div>
                        <div style="font-family: Georgia, serif; font-size: 11px; color: #1c1917;">Truffle Tagliatelle</div>
                        <div style="font-size: 10px; color: #78716c; margin-top: 2px;">$28.00</div>
                    </div>
                    <div style="background: #ffffff; padding: 10px; border-radius: 8px; border: 1px solid #e7e5e4;">
                        <div style="background: #f5f5f4; height: 70px; border-radius: 6px; margin-bottom: 6px;"></div>
                        <div style="font-family: Georgia, serif; font-size: 11px; color: #1c1917;">Coastal Seafood Risotto</div>
                        <div style="font-size: 10px; color: #78716c; margin-top: 2px;">$32.00</div>
                    </div>
                </div>
            </div>

        @else
            <div style="padding: 40px; color: #a8a29e; text-align: center; font-size: 12px;">Select a section block above to render the live style preview.</div>
        @endif
    </div>
</div>