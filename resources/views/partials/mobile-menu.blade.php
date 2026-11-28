@php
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

<div x-show="mobileOpen" 
    x-cloak
    class="fixed inset-0 z-50 bg-slate-950 flex flex-col md:hidden"
    style="display: none;"
    x-transition>
    
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 shrink-0">
        <span class="font-serif font-extrabold text-white text-lg">Menu & Navigation</span>
        <button @click="mobileOpen = false" class="text-slate-400 hover:text-white text-2xl">&times;</button>
    </div>

    <div class="flex-1 overflow-y-auto px-6 py-6 pb-28 space-y-6">
        <nav class="flex flex-col space-y-4 font-semibold text-sm uppercase tracking-wider text-slate-300">
            @foreach($headerNavItems as $navItem)
                @php
                    $targetUrl = $navItem['url'] ?? '/';
                    $normalizedLabel = strtolower(trim($navItem['label'] ?? ''));
                    $isOrderOnlineLink = ($targetUrl === '/#order' || in_array($normalizedLabel, ['order online', 'Online Order']));
                @endphp
                @if($isOrderOnlineLink)
                    <a href="{{ $targetUrl }}" @click.prevent="mobileOpen = false; startOnlineOrder();" class="hover:text-brand-orange transition">
                        {{ $navItem['label'] ?? 'Link' }}
                    </a>
                @else
                    <a href="{{ $targetUrl }}" @click="mobileOpen = false" class="hover:text-brand-orange transition">
                        {{ $navItem['label'] ?? 'Link' }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="pt-4 border-t border-slate-800">
            <button type="button" @click="mobileOpen = false; startOnlineOrder();" class="w-full custom-dynamic-btn text-white font-bold py-3.5 rounded-full shadow-lg text-xs uppercase tracking-wider transition">
                Online Order
            </button>
        </div>
    </div>
</div>