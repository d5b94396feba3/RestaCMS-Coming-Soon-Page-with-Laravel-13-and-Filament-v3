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

    $rawFooterMenu = $settings['footer_menu_json'] ?? null;
    $footerNavItems = $rawFooterMenu ? json_decode($rawFooterMenu, true) : null;
    if (empty($footerNavItems)) {
        $footerNavItems = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Chef Specials', 'url' => '/#menu'],
            ['label' => 'Our Story', 'url' => '/our-story'],
            ['label' => 'Contact & Hours', 'url' => '/contact-hours'],
            ['label' => 'Online Delivery', 'url' => '/#order'],
        ];
    }
    $footerNavItems = $filterActiveNav($footerNavItems);

    $rawFooterBottom = $settings['footer_bottom_menu_json'] ?? null;
    $footerBottomItems = $rawFooterBottom ? json_decode($rawFooterBottom, true) : null;
    if (empty($footerBottomItems)) {
        $footerBottomItems = [
            ['label' => 'Our Story', 'url' => '/our-story'],
            ['label' => 'Contact & Hours', 'url' => '/contact-hours'],
            ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
            ['label' => 'Terms of Service', 'url' => '/terms-of-service'],
        ];
    }
    $footerBottomItems = $filterActiveNav($footerBottomItems);

    $isNewsletterEnabled = filter_var($settings['footer_newsletter_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
@endphp

<footer class="bg-slate-950 text-slate-400 py-20 text-xs border-slate-800">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 {{ $isNewsletterEnabled ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-10 mb-16">
        
        <div class="space-y-4">
            <a href="/" class="flex items-center group py-1" aria-label="Restaurant Home">
                @if(!empty($settings['footer_logo_image']))
                    <img src="{{ Str::startsWith($settings['footer_logo_image'], 'http') ? $settings['footer_logo_image'] : asset('storage/' . $settings['footer_logo_image']) }}" 
                        alt="Logo" 
                        class="custom-footer-logo">
                @elseif(!empty($settings['logo_image']))
                    <img src="{{ Str::startsWith($settings['logo_image'], 'http') ? $settings['logo_image'] : asset('storage/' . $settings['logo_image']) }}" 
                        alt="Logo" 
                        class="custom-footer-logo">
                @else
                    <img src="{{ asset('images/default-logo.svg') }}" 
                        alt="Default Logo" 
                        class="custom-footer-logo">
                @endif
            </a>
            <p class="text-slate-400 text-xs leading-relaxed">
                {{ $settings['site_description'] ?? 'Experience chef-crafted artisanal pastas and Mediterranean fine dining.' }}
            </p>

            <div class="flex items-center gap-2.5 pt-2 flex-wrap">
                @if(!empty($settings['social_facebook']))
                    <a href="{{ $settings['social_facebook'] }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-brand-orange hover:text-white transition" aria-label="Facebook">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                @endif

                @if(!empty($settings['social_instagram']))
                    <a href="{{ $settings['social_instagram'] }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-brand-orange hover:text-white transition" aria-label="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                @endif

                @if(!empty($settings['social_twitter']))
                    <a href="{{ $settings['social_twitter'] }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-brand-orange hover:text-white transition" aria-label="Twitter">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                @endif

                @if(!empty($settings['social_youtube']))
                    <a href="{{ $settings['social_youtube'] }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-brand-orange hover:text-white transition" aria-label="YouTube">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                @endif

                @if(!empty($settings['social_linkedin']))
                    <a href="{{ $settings['social_linkedin'] }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-300 hover:bg-brand-orange hover:text-white transition" aria-label="LinkedIn">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.25V10.9H6.46M7.86 6.72a1.64 1.64 0 1 0 0 3.28 1.64 1.64 0 0 0 0-3.28z"/></svg>
                    </a>
                @endif
            </div>
        </div>

        <div>
            <h5 class="font-bold text-white text-xs uppercase tracking-wider mb-4 border-l-2 border-brand-orange pl-3"> About</h5>
            <ul class="space-y-2.5">
                @foreach($footerNavItems as $footItem)
                    <li>
                        <a href="{{ $footItem['url'] ?? '/' }}" class="hover:text-white transition">
                            {{ $footItem['label'] ?? 'Link' }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h5 class="font-bold text-white text-xs uppercase tracking-wider mb-4 border-l-2 border-brand-orange pl-3">Dining Hours</h5>
            @php
                $getHour = function($key) use ($settings) {
                    return (isset($settings[$key]) && trim((string)$settings[$key]) !== '') ? trim((string)$settings[$key]) : null;
                };

                $mon = $getHour('hours_monday') ?? $settings['hours_weekday'] ?? '11:30 AM – 10:00 PM';
                $tue = $getHour('hours_tuesday') ?? $settings['hours_weekday'] ?? '11:30 AM – 10:00 PM';
                $wed = $getHour('hours_wednesday') ?? $settings['hours_weekday'] ?? '11:30 AM – 10:00 PM';
                $thu = $getHour('hours_thursday') ?? $settings['hours_weekday'] ?? '11:30 AM – 10:00 PM';
                $fri = $getHour('hours_friday') ?? $settings['hours_weekend'] ?? '11:30 AM – 11:00 PM';
                $sat = $getHour('hours_saturday') ?? $settings['hours_weekend'] ?? '11:30 AM – 11:00 PM';
                $sun = $getHour('hours_sunday') ?? '10:30 AM – 9:00 PM';
            @endphp
            <ul class="space-y-2 text-slate-400">
                <li class="flex justify-between border-b border-slate-900 pb-1">
                    <span>Mon – Thu:</span>
                    <span class="text-slate-300 font-medium">
                        {{ ($mon === $tue && $tue === $wed && $wed === $thu) ? $mon : "$mon | $tue | $wed | $thu" }}
                    </span>
                </li>
                <li class="flex justify-between border-b border-slate-900 pb-1">
                    <span>Fri – Sat:</span>
                    <span class="text-amber-400 font-semibold">
                        {{ ($fri === $sat) ? $fri : "$fri | $sat" }}
                    </span>
                </li>
                <li class="flex justify-between pb-1">
                    <span>Sunday:</span>
                    <span class="text-slate-300 font-medium">{{ $sun }}</span>
                </li>
            </ul>
        </div>

        <div>
            <h5 class="font-bold text-white text-xs uppercase tracking-wider mb-4 border-l-2 border-brand-orange pl-3">Contact Info</h5>
            <ul class="space-y-2.5 text-slate-400">
                <li class="flex items-start gap-2">
                    <span class="text-brand-orange font-bold">📍</span>
                    <span>
                        {{ $settings['address_line_1'] ?? '124 Harbor View Blvd, Suite 100' }}
                        @if(!empty($settings['address_line_2'] ?? null))
                            <br>
                            {{ $settings['address_line_2'] }}
                        @endif
                    </span>
                </li>
           
                <li class="flex items-center gap-2">
                    <span class="text-brand-orange font-bold">📞</span>
                    <span>{{ $settings['contact_phone'] ?? '(555) 382-9011' }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-brand-orange font-bold">✉️</span>
                    <span>{{ $settings['contact_email'] ?? 'concierge@flavorharbor.com' }}</span>
                </li>
            </ul>
        </div>

        @if($isNewsletterEnabled)
            <div x-data="{ 
                email: '', 
                loading: false, 
                message: '', 
                isError: false, 
                submit() {
                    this.loading = true;
                    this.message = '';
                    
                    fetch('/newsletter-subscribe', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ email: this.email })
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(res => {
                        this.loading = false;
                        if (res.status === 200) {
                            this.message = res.body.message;
                            this.isError = false;
                            this.email = '';
                        } else {
                            this.message = res.body.message || 'Something went wrong.';
                            this.isError = true;
                        }
                        
                        setTimeout(() => {
                            this.message = '';
                        }, 4000);
                    })
                    .catch(error => {
                        this.loading = false;
                        this.message = 'An unexpected error occurred.';
                        this.isError = true;
                        setTimeout(() => { this.message = ''; }, 4000);
                    });
                }
            }">
                <h5 class="font-bold text-white text-xs uppercase tracking-wider mb-4 border-l-2 border-brand-orange pl-3">Newsletter</h5>
                <p class="text-slate-400 text-xs mb-3 leading-relaxed">
                    {{ $settings['footer_newsletter_text'] ?? 'Get seasonal menu updates and special discount codes.' }}
                </p>
                
                <form @submit.prevent="submit" class="space-y-2">
                    <input type="email" x-model="email" required placeholder="Your email address" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-brand-orange">
                    
                    <button type="submit" :disabled="loading" class="w-full custom-dynamic-btn text-white font-bold py-2.5 rounded-full uppercase text-[10px] tracking-wider transition-all duration-300 shadow-md disabled:opacity-50">
                        <span x-text="loading ? 'Subscribing...' : 'Subscribe'"></span>
                    </button>

                    <template x-if="message">
                        <p class="text-[11px] font-medium mt-2 text-center transition-all duration-300"
                        :class="isError ? 'text-rose-400' : 'text-emerald-400'"
                        x-text="message">
                        </p>
                    </template>
                </form>
            </div>
        @endif

    </div>

    <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-slate-500 text-[11px]">
        <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Restaurant Site' }}. All Rights Reserved.</p>
        <div class="flex items-center space-x-6 text-slate-400">
            @foreach($footerBottomItems as $bItem)
                <a href="{{ $bItem['url'] ?? '/' }}" class="hover:text-white transition">
                    {{ $bItem['label'] ?? 'Link' }}
                </a>
            @endforeach
        </div>
    </div>
</footer>