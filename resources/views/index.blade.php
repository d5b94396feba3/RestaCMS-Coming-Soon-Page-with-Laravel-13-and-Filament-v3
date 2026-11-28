@extends('layouts.app')

@section('content')
@php
    $today = strtolower(now()->format('l'));
    $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    $offDays  = ['saturday', 'sunday'];
    
    // Fetch active menu items configured as weekday specials
    $specialsMenuItems = \App\Models\MenuItem::activeSpecials()->get();

    $slides = [];

    // Helper closure to build a slide array for any day
    $buildSlide = function ($day) use ($settings, $specialsMenuItems, $today, $offDays) {
        $isOffDay = in_array($day, $offDays);

        // Saturday and Sunday: Default Main Branding Banner
        if ($isOffDay) {
            $defaultImg = !empty($settings['hero_image'])
                ? $settings['hero_image'] 
                : 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=1920&q=80';

            return [
                'day'       => $day,
                'is_today'  => ($day === $today),
                'is_offday' => true,
                'image'     => Str::startsWith($defaultImg, 'http') ? $defaultImg : asset('storage/' . $defaultImg),
                'title'     => $settings['hero_title'] ?? 'Handcrafted Pastas & Coastal Flavors',
                'desc'      => $settings['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily with wild-caught seafood, house-made pastas, and organic ingredients.',
                'price'     => null,
                'item'      => null,
            ];
        }

        // Monday through Friday: Weekday Special Items
        $enabledKey = 'special_' . $day . '_enabled';
        $isEnabled  = isset($settings[$enabledKey]) ? filter_var($settings[$enabledKey], FILTER_VALIDATE_BOOLEAN) : true;

        if (!$isEnabled) return null;

        // Monday through Friday: Weekday Special Items
        $imgKey   = 'special_' . $day . '_image';
        $titleKey = 'special_' . $day . '_title';
        $descKey  = 'special_' . $day . '_desc';

        $menuItem = $specialsMenuItems->firstWhere('special_day', $day);

        $image = !empty($settings[$imgKey]) 
            ? $settings[$imgKey] 
            : ($menuItem && !empty($menuItem->image) ? $menuItem->image : ($settings['hero_image'] ?? null));

        if (!$image) return null;

        $title = !empty($settings[$titleKey]) 
            ? $settings[$titleKey] 
            : ($menuItem ? $menuItem->name : ucfirst($day) . ' Special');

        $desc = !empty($settings[$descKey]) 
            ? $settings[$descKey] 
            : ($menuItem ? $menuItem->description : ($settings['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily.'));

        return [
            'day'       => $day,
            'is_today'  => ($day === $today),
            'is_offday' => false,
            'image'     => Str::startsWith($image, 'http') ? $image : asset('storage/' . $image),
            'title'     => ($day === $today ? "Today's Special: " : ucfirst($day) . " Special: ") . $title,
            'desc'      => $desc,
            'price'     => $menuItem ? (float)$menuItem->price : null,
            'item'      => $menuItem ? [
                'id'    => $menuItem->id,
                'name'  => addslashes($menuItem->name),
                'price' => (float)$menuItem->price,
            ] : null,
        ];
    };

    // 1. Build Today's Slide First (Lead Slide)
    $todaySlide = $buildSlide($today);
    if ($todaySlide) {
        $slides[] = $todaySlide;
    }

    // 2. Build and append all remaining days to form the complete rotation sequence
    foreach ($weekdays as $day) {
        if ($day === $today) continue;
        $slide = $buildSlide($day);
        if ($slide) {
            $slides[] = $slide;
        }
    }

    // Safety fallback
    if (empty($slides)) {
        $defaultImg = !empty($settings['hero_image']) 
            ? $settings['hero_image'] 
            : 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=1920&q=80';

        $slides[] = [
            'day'       => $today,
            'is_today'  => true,
            'is_offday' => true,
            'image'     => Str::startsWith($defaultImg, 'http') ? $defaultImg : asset('storage/' . $defaultImg),
            'title'     => $settings['hero_title'] ?? 'Handcrafted Pastas & Coastal Flavors',
            'desc'      => $settings['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily with wild-caught seafood, house-made pastas, and organic ingredients.',
            'price'     => null,
            'item'      => null,
        ];
    }
@endphp

    <!-- Dynamic Hero Banner Section -->
    <section id="home" class="relative bg-stone-950 dark-section text-white min-h-[720px] lg:min-h-[850px] flex items-center overflow-hidden border-b border-stone-800"
             x-data="{ activeSlide: 0, slides: {{ json_encode($slides) }} }"
             x-init="if (slides.length > 1) { setInterval(() => { activeSlide = (activeSlide + 1) % slides.length }, 5000) }">

        <!-- Banner Images Container -->
        <div class="absolute inset-y-0 right-0 w-full lg:w-3/5 z-0 overflow-hidden">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="activeSlide === index"
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-1000"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 w-full h-full overflow-hidden">
                    <img :src="slide.image"
                         alt="Promotional Special"
                         class="w-full h-full object-cover object-center transform transition-transform duration-[5500ms] ease-out"
                         :class="activeSlide === index ? 'scale-110' : 'scale-100'">
                </div>
            </template>
            <div class="absolute inset-0 bg-gradient-to-r from-stone-950 via-stone-950/80 via-40% to-transparent hidden lg:block z-10"></div>
            <div class="absolute inset-0 bg-stone-950/70 lg:hidden z-10"></div>
        </div>

        <!-- Banner Text & Interactive Controls -->
        <div class="relative z-20 max-w-7xl mx-auto px-6 py-28 w-full">
            <div class="max-w-2xl">
                
                <!-- Badge & Pricing Indicator -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-stone-900/90 border border-amber-400/20 text-amber-200 font-medium tracking-widest text-[11px] uppercase mb-8 backdrop-blur-md shadow-2xl">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    <span x-text="slides[activeSlide]?.is_offday ? ('{{ $settings['hero_badge'] ?? 'Chef Specials & Fine Dining' }}') : (slides[activeSlide]?.is_today ? 'Today\'s Special' : 'Upcoming Special')"></span>
                    <template x-if="slides[activeSlide]?.price && !slides[activeSlide]?.is_offday">
                        <span class="bg-amber-400 text-stone-950 font-black px-2 py-0.5 rounded-full text-[10px] ml-1"
                              x-text="'$' + parseFloat(slides[activeSlide].price).toFixed(2)"></span>
                    </template>
                </div>

                <!-- Text Transition Block -->
                <div class="min-h-[160px] relative">
                    <template x-for="(slide, index) in slides" :key="'text-' + index">
                        <div x-show="activeSlide === index"
                             x-transition:enter="transition ease-out duration-700 delay-200"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-300 absolute inset-x-0 top-0"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-4"
                             class="space-y-6">
                            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-serif text-stone-100 leading-[1.08] tracking-tight drop-shadow-sm font-normal"
                                x-text="slide.title">
                            </h1>

                            <p class="text-stone-300 text-base md:text-lg font-sans leading-relaxed text-stone-300/90 max-w-xl font-light"
                               x-text="slide.desc">
                            </p>
                        </div>
                    </template>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-5 mt-10">
                    <button @click="if (slides[activeSlide]?.item && typeof openCustomize === 'function') { openCustomize(slides[activeSlide].item) } else { window.location.href = '{{ !empty($settings['hero_primary_button_url']) ? $settings['hero_primary_button_url'] : '/#menu' }}' }"
                            class="bg-gradient-to-r from-brand-orange to-amber-600 hover:from-brand-orangeHover hover:to-amber-700 text-white font-bold px-9 py-4 rounded-full text-xs uppercase tracking-wider transition-all duration-300 shadow-lg flex items-center gap-2">
                        <span x-text="slides[activeSlide]?.is_offday ? '{{ !empty($settings['hero_primary_button_text']) ? e($settings['hero_primary_button_text']) : 'Order Online' }}' : 'Order Special Now'"></span>
                        <template x-if="slides[activeSlide]?.price && !slides[activeSlide]?.is_offday">
                            <span x-text="'– $' + parseFloat(slides[activeSlide].price).toFixed(2)"></span>
                        </template>
                    </button>
                    <a href="{{ !empty($settings['hero_secondary_button_url']) ? $settings['hero_secondary_button_url'] : '/#menu' }}" class="border border-stone-700 hover:border-stone-300 text-stone-200 hover:text-white font-medium px-9 py-4 rounded-full text-xs uppercase tracking-wider transition-all duration-300 bg-stone-900/50 backdrop-blur-md">
                        {{ !empty($settings['hero_secondary_button_text']) ? $settings['hero_secondary_button_text'] : 'Explore Full Menu' }}
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Highlights Bar -->
    <section class="bg-stone-900 dark-section border-b border-stone-800 text-stone-300 py-6 text-xs">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="flex items-center justify-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span class="uppercase tracking-widest text-[11px] font-medium text-stone-300">
                    {{ $settings['highlight_1'] ?? '100% Organic Produce' }}
                </span>
            </div>
            <div class="flex items-center justify-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span class="uppercase tracking-widest text-[11px] font-medium text-stone-300">
                    {{ $settings['highlight_2'] ?? 'Fresh Daily Dough' }}
                </span>
            </div>
            <div class="flex items-center justify-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span class="uppercase tracking-widest text-[11px] font-medium text-stone-300">
                    {{ $settings['highlight_3'] ?? 'Sommelier Selection' }}
                </span>
            </div>
            <div class="flex items-center justify-center gap-3">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span class="uppercase tracking-widest text-[11px] font-medium text-stone-300">
                    {{ $settings['highlight_4'] ?? 'Michelin Guide Recommended' }}
                </span>
            </div>
        </div>
    </section>

    <!-- Culinary Tradition Highlight Banner -->
    <section class="py-16 bg-stone-900 dark-section border-b border-stone-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-gradient-to-r from-stone-950 to-stone-900 rounded-3xl overflow-hidden border border-stone-800 grid lg:grid-cols-12 gap-8 items-center p-8 lg:p-12 hover:border-amber-400/40 transition duration-500">
                <div class="lg:col-span-5 h-72 lg:h-80 rounded-2xl overflow-hidden relative group">
                    <img src="{{ !empty($settings['story_image']) ? (Str::startsWith($settings['story_image'], 'http') ? $settings['story_image'] : asset('storage/' . $settings['story_image'])) : 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800&q=80' }}" 
                        alt="Executive Chef Preparing Artisanal Pasta" 
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-stone-950/20"></div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-amber-400 font-medium text-xs uppercase tracking-widest block">{{ $settings['story_role'] ?? 'Executive Chef' }}</span>
                    <h3 class="text-3xl lg:text-4xl font-serif text-white font-normal">{{ $settings['story_title'] ?? 'Artisanal Culinary Tradition' }}</h3>
                    <p class="text-stone-400 text-sm leading-relaxed font-light">{{ $settings['story_description'] ?? 'Every plate is curated with wild-caught seafood, heirloom produce, and house-rolled dough crafted fresh every morning by our master culinary team.' }}</p>
                    <div class="pt-2">
                        <a href="{{ $settings['story_link_url'] ?? '#about' }}" class="text-amber-400 hover:text-amber-300 text-xs font-semibold uppercase tracking-widest inline-flex items-center gap-2 group">
                            <span>{{ $settings['story_link_label'] ?? 'Read Our Full Story' }}</span>
                            <span class="transform group-hover:translate-x-1 transition duration-300">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Menu Section -->
    <div class="bg-brand-lightBg w-full">
        <section id="menu" class="py-24 max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">{{ $settings['menu_badge'] ?? 'Chef Specials' }}</span>
                    <h2 class="text-3xl sm:text-5xl font-serif text-stone-900 font-normal tracking-tight">{{ $settings['menu_heading'] ?? 'Featured Culinary Creations' }}</h2>
                </div>
                <p class="text-stone-500 text-sm max-w-md mt-4 md:mt-0 leading-relaxed font-light">{{ $settings['menu_subheading'] ?? 'Made fresh daily using traditional methods passed down through generations.' }}</p>
            </div>

            <!-- Filter Tabs -->
            <div class="flex flex-wrap gap-3 mb-12 border-b border-stone-200 pb-6">
                <button @click="activeTab = 'all'" 
                        :class="activeTab === 'all' ? 'bg-stone-900 text-white font-medium' : 'bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900'"
                        class="px-6 py-2.5 rounded-full text-xs uppercase tracking-widest transition duration-300">
                    All Specialties
                </button>
                @if(isset($categories) && count($categories) > 0)
                    @foreach($categories as $category)
                        <button @click="activeTab = 'cat-{{ $category->id }}'" 
                                :class="activeTab === 'cat-{{ $category->id }}' ? 'bg-stone-900 text-white font-medium' : 'bg-stone-100 text-stone-600 hover:bg-stone-200 hover:text-stone-900'"
                                class="px-6 py-2.5 rounded-full text-xs uppercase tracking-widest transition duration-300">
                            {{ $category->name }}
                        </button>
                    @endforeach
                @endif
            </div>

            <!-- Menu Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @if(isset($categories) && count($categories) > 0)
                    @foreach($categories as $category)
                        @if(isset($category->menuItems) && count($category->menuItems) > 0)
                            @foreach($category->menuItems as $item)
                                <div class="bg-white rounded-2xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group" 
                                     x-show="activeTab === 'all' || activeTab === 'cat-{{ $category->id }}'" x-transition>
                                    <div>
                                        <div class="h-56 bg-stone-100 overflow-hidden relative">
                                            @if(!empty($item->image))
                                                <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-stone-100 text-stone-400 text-xs font-medium uppercase tracking-wider">Image Coming Soon</div>
                                            @endif
                                            <div class="absolute top-3 right-3 bg-stone-950/90 backdrop-blur-md text-amber-200 font-medium text-xs px-3.5 py-1.5 rounded-full border border-stone-800 shadow-md">
                                                ${{ number_format($item->price, 2) }}
                                            </div>
                                        </div>
                                        <div class="p-6">
                                            <h3 class="font-serif text-stone-900 text-xl mb-2 font-normal group-hover:text-amber-700 transition duration-300">{{ $item->name }}</h3>
                                            <p class="text-xs text-stone-500 leading-relaxed font-light line-clamp-3">{{ $item->description }}</p>
                                        </div>
                                    </div>
                                    <div class="px-6 pb-6">
                                        <button @click="openCustomize({ id: {{ $item->id }}, name: '{{ addslashes($item->name) }}', price: {{ $item->price }} })"
                                                class="w-full bg-stone-900 hover:bg-stone-800 text-white font-medium py-3 rounded-xl text-xs uppercase tracking-widest transition duration-300">
                                           Add To Order
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endforeach
                @endif
            </div>
        </section>
    </div>

    <!-- Off-Premise & Delivery Section -->
    <section id="order" class="bg-stone-900 dark-section border-y border-stone-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 relative rounded-2xl overflow-hidden h-72 lg:h-90 bg-stone-950 border border-stone-800 group">
                <img src="{{ !empty($settings['delivery_image']) ? (Str::startsWith($settings['delivery_image'], 'http') ? $settings['delivery_image'] : asset('storage/' . $settings['delivery_image'])) : 'https://images.unsplash.com/photo-1544025162-d76694265947' }}" 
                     alt="In-Home Dining Experience" 
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/90 via-transparent to-transparent"></div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="text-amber-400 font-medium uppercase tracking-widest text-[11px] block">
                    {{ $settings['delivery_badge'] ?? 'CURATED AT HOME' }}
                </span>
                <h2 class="text-3xl lg:text-4xl font-serif text-stone-100 font-normal leading-tight">
                    {{ $settings['delivery_heading'] ?? 'Bring Fine Dining to Your Table' }}
                </h2>
                <p class="text-stone-400 text-sm font-light leading-relaxed max-w-xl">
                    {{ $settings['delivery_desc'] ?? 'Enjoy our full seasonal menu delivered in eco-friendly, temperature-controlled packaging designed to preserve quality and presentation.' }}
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ $settings['delivery_button_url'] ?? '#menu' }}" class="bg-gradient-to-r from-brand-orange to-amber-600 hover:from-brand-orangeHover hover:to-amber-700 text-white font-bold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300 shadow-lg">
                        {{ $settings['delivery_button_text'] ?? 'Order Direct Online' }}
                    </a>
                    <div class="flex items-center gap-4 border-l border-stone-800 pl-4 text-xs text-stone-400 font-light">
                        <span>{{ $settings['delivery_partners_label'] ?? 'Also available via partner platforms:' }}</span>

                        @if(!empty($settings['ubereats_url']))
                            <a href="{{ $settings['ubereats_url'] }}" target="_blank" class="hover:text-amber-400 underline decoration-stone-700 underline-offset-4">
                                {{ $settings['ubereats_label'] ?? 'UberEats' }}
                            </a>
                        @endif
                        @if(!empty($settings['doordash_url']))
                            <a href="{{ $settings['doordash_url'] }}" target="_blank" class="hover:text-amber-400 underline decoration-stone-700 underline-offset-4">
                                {{ $settings['doordash_label'] ?? 'DoorDash' }}
                            </a>
                        @endif
                        @if(!empty($settings['grubhub_url']))
                            <a href="{{ $settings['grubhub_url'] }}" target="_blank" class="hover:text-amber-400 underline decoration-stone-700 underline-offset-4">
                                {{ $settings['grubhub_label'] ?? 'GRUBHUB' }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic About & Story Section -->
    <div class="bg-brand-lightBg w-full">
        <section id="about" class="py-24 max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="grid grid-cols-2 gap-4 relative">
                    <img src="{{ !empty($settings['about_image_1']) ? (Str::startsWith($settings['about_image_1'], 'http') ? $settings['about_image_1'] : asset('storage/' . $settings['about_image_1'])) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="Fine Dining Room Layout" 
                         class="rounded-2xl shadow-lg h-80 w-full object-cover hover:scale-[1.02] transition duration-500">
                    
                    <img src="{{ !empty($settings['about_image_2']) ? (Str::startsWith($settings['about_image_2'], 'http') ? $settings['about_image_2'] : asset('storage/' . $settings['about_image_2'])) : 'https://images.unsplash.com/photo-1550966871-3ed3cdb5ed0c?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="Restaurant Ambient Lighting" 
                         class="rounded-2xl shadow-lg h-80 w-full object-cover mt-8 hover:scale-[1.02] transition duration-500">
                </div>
                <div>
                    <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">{{ $settings['about_badge'] ?? 'Our Heritage' }}</span>
                    <h2 class="text-3xl sm:text-5xl font-serif text-stone-900 font-normal mb-6 leading-tight">{{ $settings['about_heading'] ?? 'A Passion for Culinary Craftsmanship' }}</h2>
                    <p class="text-stone-600 text-sm leading-relaxed mb-4 font-light">
                        {{ $settings['about_paragraph_1'] ?? 'Founded in the heart of the city, FLAVOR HARBOR was built on a simple promise: bringing authentic Mediterranean techniques and coastal ingredients to your table.' }}
                    </p>
                    <p class="text-stone-600 text-sm leading-relaxed mb-8 font-light">
                        {{ $settings['about_paragraph_2'] ?? 'Every dish tells a story. From hand-crafted pasta prepared from scratch each morning to rare cuts of prime meats aged to perfection, our kitchen works in harmony with organic local farms to ensure uncompromised quality.' }}
                    </p>
                    <div class="grid grid-cols-3 gap-6 text-center border-t border-stone-200 pt-8">
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $settings['stat_1_val'] ?? '100%' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $settings['stat_1_lbl'] ?? 'Fresh Ingredients' }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $settings['stat_2_val'] ?? '15+' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $settings['stat_2_lbl'] ?? 'Years Excellence' }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $settings['stat_3_val'] ?? '4.9★' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $settings['stat_3_lbl'] ?? 'Customer Rating' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Social Proof & Customer Reviews Section -->
    <section class="py-24 bg-stone-900 dark-section text-white border-b border-stone-800">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <span class="text-amber-400 font-medium uppercase tracking-widest text-xs block mb-2">Guest Testimonials</span>
            <h2 class="text-3xl sm:text-4xl font-serif text-stone-100 font-normal mb-16">Unforgettable Dining Experiences</h2>
            
            <div class="grid md:grid-cols-3 gap-8 text-left">
                @php
                    $reviewsList = $testimonials ?? \App\Models\Testimonial::where('is_active', 1)->get();
                @endphp

                @if(count($reviewsList) > 0)
                    @foreach($reviewsList as $review)
                        <div class="bg-stone-950 p-8 rounded-2xl border border-stone-800 hover:border-amber-400/40 hover:-translate-y-1 transition-all duration-300">
                            <div class="text-amber-400 mb-4 text-xs tracking-widest">
                                {{ str_repeat('★', (int) $review->rating) }}
                            </div>
                            <p class="text-stone-300 text-xs leading-relaxed mb-6 font-light">"{{ $review->quote }}"</p>
                            <div class="font-serif text-sm text-stone-200">— {{ $review->author_name }}</div>
                            <div class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">{{ $review->author_title }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-3 text-center text-stone-500 text-xs">
                        No active testimonials available.
                    </div>
                @endif
            </div>
        </div>
    </section>  

    <!-- Hours & Location Section -->
    <div class="bg-stone-100 w-full" id="contact-hours">
        <section id="hours" class="py-24 max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">Visit Us</span>
                    <h3 class="text-3xl sm:text-4xl font-serif text-stone-900 font-normal mb-8">Hours & Location</h3>
                    <div class="space-y-4 text-xs text-stone-600 bg-white p-8 rounded-2xl border border-stone-200 shadow-sm hover:shadow-md transition duration-300">
                        <div class="flex justify-between border-b border-stone-100 pb-3">
                            <span class="font-semibold text-stone-900">Monday – Thursday:</span>
                            <span>{{ $settings['hours_weekday'] ?? '11:30 AM – 10:00 PM' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-stone-100 pb-3">
                            <span class="font-semibold text-stone-900">Friday – Saturday:</span>
                            <span class="text-amber-700 font-medium">{{ $settings['hours_weekend'] ?? '11:30 AM – 11:00 PM' }}</span>
                        </div>
                        <div class="flex justify-between pb-1">
                            <span class="font-semibold text-stone-900">Sunday:</span>
                            <span>{{ $settings['hours_sunday'] ?? '10:30 AM – 9:00 PM' }}</span>
                        </div>
                    </div>
                    <div class="mt-6 text-xs bg-stone-900 text-white p-8 rounded-2xl border border-stone-800 hover:border-amber-400/40 transition duration-300">
                        <p class="font-serif text-base text-stone-100 mb-1">{{ $settings['site_name'] ?? 'Flavor Harbor Restaurant' }}</p>
                        <p class="text-stone-300 leading-relaxed font-light">{{ $settings['address_line_1'] ?? '124 Harbor View Boulevard, Suite 100' }}</p>
                        <p class="text-stone-300 leading-relaxed font-light">{{ $settings['address_line_2'] ?? 'Coastal City, CA 90210' }}</p>
                    </div>
                </div>
                <div class="bg-stone-200 rounded-2xl h-96 overflow-hidden border border-stone-300 relative shadow-sm">
                    <iframe class="w-full h-full border-0 grayscale hover:grayscale-0 transition duration-500" 
                            src="{{ $settings['maps_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.83543450937!2d-122.4194155!3d37.774929!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus' }}" 
                            loading="lazy" 
                            aria-label="Restaurant Map Location">
                    </iframe>
                </div>
            </div>
        </section>
    </div>
@endsection