@php
    $isAnnouncementEnabled = filter_var($settings['announcement_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

    $activePageSlugs = \App\Models\Page::published()->pluck('slug')->toArray();

    $filterActiveNav = function ($navItems) use ($activePageSlugs) {
        if (empty($navItems) || !is_array($navItems)) return [];
        return array_values(array_filter($navItems, function ($item) use ($activePageSlugs) {
            $url = $item['url'] ?? '/';
            if ($url === '/' || Str::startsWith($url, '/#') || Str::startsWith($url, 'http')) {
                return true;
            }
            $slug = ltrim(parse_url($url, PHP_URL_PATH), '/');
            return in_array($slug, $activePageSlugs);
        }));
    };

    $rawHeaderMenu = $settings['header_menu_json'] ?? null;
    $headerNavItems = $rawHeaderMenu ? json_decode($rawHeaderMenu, true) : null;
    if (empty($headerNavItems)) {
        $headerNavItems = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Menu', 'url' => '/#menu'],
            ['label' => 'Our Story', 'url' => '/our-story'],
            ['label' => 'Contact & Hours', 'url' => '/contact-hours'],
            ['label' => 'Online Order', 'url' => '/#order'],
        ];
    }
    $headerNavItems = $filterActiveNav($headerNavItems);
@endphp

<!-- Top Announcement Bar -->
@if($isAnnouncementEnabled && !empty($settings['announcement_text']))
    <div class="custom-dynamic-bg text-white text-xs font-bold py-2.5 px-4 text-center tracking-wider shadow-inner uppercase flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-white animate-pulse"></span>
        {{ $settings['announcement_text'] }}
    </div>
@endif

<header class="bg-slate-950/90 backdrop-blur-md text-white sticky top-0 z-40 border-b border-slate-800/80 shadow-2xl transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
        <a href="/" class="flex items-center group py-1" aria-label="Restaurant Home">
            @if(!empty($settings['logo_image']))
                <img src="{{ Str::startsWith($settings['logo_image'], 'http') ? $settings['logo_image'] : asset('storage/' . $settings['logo_image']) }}" 
                    alt="Restaurant Logo" 
                    class="custom-header-logo">
            @else
                <img src="{{ asset('images/default-logo.svg') }}" 
                    alt="Default Logo" 
                    class="custom-header-logo">
            @endif
        </a>
        
        <nav class="hidden md:flex items-center space-x-8 font-semibold text-xs uppercase tracking-wider text-slate-300">
            @foreach($headerNavItems as $navItem)
                @php
                    $targetUrl = $navItem['url'] ?? '/';
                    $isActive = ($targetUrl === '/' && Request::is('/')) || ($targetUrl !== '/' && Request::is(ltrim($targetUrl, '/')));
                    $normalizedLabel = strtolower(trim($navItem['label'] ?? ''));
                    $isOrderOnlineLink = ($targetUrl === '/#order' || in_array($normalizedLabel, ['order online', 'Online Order']));
                @endphp
                @if($isOrderOnlineLink)
                    <a href="{{ $targetUrl }}" @click.prevent="startOnlineOrder()" class="hover:text-brand-orange transition {{ $isActive ? 'text-brand-orange font-bold' : '' }}">
                        {{ $navItem['label'] ?? 'Link' }}
                    </a>
                @else
                    <a href="{{ $targetUrl }}" class="hover:text-brand-orange transition {{ $isActive ? 'text-brand-orange font-bold' : '' }}">
                        {{ $navItem['label'] ?? 'Link' }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('account.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs uppercase font-bold text-amber-400 hover:text-white transition py-2 px-3 rounded-xl bg-slate-900 border border-slate-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>My Account</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1 text-xs uppercase font-bold text-slate-300 hover:text-white transition">
                    <span>Sign In</span>
                </a>
            @endauth

            <button @click="cartOpen = true" class="relative p-2.5 text-slate-300 hover:text-white transition rounded-full hover:bg-slate-800/60" aria-label="Shopping Cart">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span x-show="cartCount > 0" x-text="cartCount" class="absolute top-0 right-0 bg-brand-orange text-white text-[10px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow-lg border-2 border-slate-950"></span>
            </button>
            <button type="button" @click="startOnlineOrder()" class="hidden sm:inline-flex items-center gap-2 custom-dynamic-btn text-white font-bold px-6 py-2.5 rounded-full shadow-lg text-xs uppercase tracking-wider transition">
                <span>Online Order</span>
            </button>
            
            <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 text-slate-300 hover:text-white" aria-label="Toggle Mobile Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
</header>