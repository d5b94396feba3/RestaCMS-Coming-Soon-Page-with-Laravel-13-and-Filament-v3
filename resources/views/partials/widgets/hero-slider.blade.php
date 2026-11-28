@php
    $today = strtolower(now()->format('l'));
    $todayIso = now()->format('Y-m-d');
    $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    $offDays  = ['sunday'];
    $heroAutoplaySpeed = (int) ($data['hero_autoplay_speed'] ?? 6000);

    // Resolve Today's Store Operating Status (Holiday Exceptions + Per-Day Toggle)
    $isStoreClosedToday = false;
    $todayClosedLabel = 'Closed Today';

    $rawHolidays = $data['holiday_exceptions'] ?? '[]';
    $holidayExceptions = is_array($rawHolidays) ? $rawHolidays : (json_decode((string) $rawHolidays, true) ?? []);
    $matchedHoliday = null;

    if (is_array($holidayExceptions)) {
        foreach ($holidayExceptions as $ex) {
            $start = $ex['start_date'] ?? null;
            $end   = $ex['end_date'] ?? $start;
            if ($start && $todayIso >= $start && $todayIso <= $end) {
                $matchedHoliday = $ex;
                break;
            }
        }
    }

    if ($matchedHoliday) {
        if (($matchedHoliday['status'] ?? 'closed') === 'closed') {
            $isStoreClosedToday = true;
            $todayClosedLabel = !empty($matchedHoliday['title'])
                ? 'Closed (' . $matchedHoliday['title'] . ')'
                : 'Closed Today';
        }
    } else {
        $dayEnabledKey = "hours_{$today}_enabled";
        $dayHoursVal = strtolower(trim((string) ($data["hours_{$today}"] ?? '')));
        $isDayEnabled = array_key_exists($dayEnabledKey, $data)
            ? filter_var($data[$dayEnabledKey], FILTER_VALIDATE_BOOLEAN)
            : ($dayHoursVal !== 'closed');

        if (!$isDayEnabled || str_contains($dayHoursVal, 'closed')) {
            $isStoreClosedToday = true;
            $todayClosedLabel = 'Closed ' . ucfirst($today) . 's';
        }
    }

    $specialsMenuItems = \App\Models\MenuItem::activeSpecials()
        ->with(['sizes', 'modifiers', 'ingredients', 'sideOptions', 'toppingOptions'])
        ->get();
    $slides = [];

    $buildSlidesForDay = function ($day) use ($data, $specialsMenuItems, $today, $offDays) {
        $isOffDay = in_array($day, $offDays);

        if ($isOffDay) {
            $defaultImg = !empty($data['hero_image']) 
                ? $data['hero_image'] 
                : 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=1920&q=80';

            return [[
                'day'       => $day,
                'is_today'  => ($day === $today),
                'is_offday' => true,
                'image'     => Str::startsWith($defaultImg, 'http') ? $defaultImg : asset('storage/' . $defaultImg),
                'title'     => $data['hero_title'] ?? 'Handcrafted Pastas & Coastal Flavors',
                'desc'      => $data['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily.',
                'price'     => null,
                'item'      => null,
            ]];
        }

        $matchingItems = $specialsMenuItems->filter(function ($item) use ($day, $today) {
            if (empty($item->is_weekday_special)) return false;

            if (!empty($item->is_day_exclusive) && $day !== $today) {
                return false;
            }

            $sDays = $item->special_day;
            if (is_array($sDays)) {
                return in_array($day, array_map('strtolower', $sDays));
            } elseif (is_string($sDays)) {
                $decoded = json_decode($sDays, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return in_array($day, array_map('strtolower', $decoded));
                }
                return strtolower($sDays) === $day;
            }

            return false;
        });

        if ($matchingItems->isEmpty()) return [];

        $daySlides = [];
        foreach ($matchingItems as $menuItem) {
            $image = !empty($menuItem->special_banner_image)
                ? $menuItem->special_banner_image
                : (!empty($menuItem->image) ? $menuItem->image : ($data['hero_image'] ?? null));

            if (!$image) continue;

            $itemTitle = !empty($menuItem->special_title) ? $menuItem->special_title : $menuItem->name;
            $title = ($day === $today ? ucfirst($day) . "'s Special: " : ucfirst($day) . " Special: ") . $itemTitle;

            $desc = !empty($menuItem->special_description)
                ? $menuItem->special_description
                : ($menuItem->description ?? ($data['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily.'));

            $effectiveHeroPrice = (float)$menuItem->price;
            if ($effectiveHeroPrice <= 0) {
                $lunchP = (float)($menuItem->lunch_price ?? 0);
                $dinnerP = (float)($menuItem->dinner_price ?? 0);
                if ($lunchP > 0) {
                    $effectiveHeroPrice = $lunchP;
                } elseif ($dinnerP > 0) {
                    $effectiveHeroPrice = $dinnerP;
                }
            }

            $itemPayload = [
                'id'                         => $menuItem->id,
                'name'                       => $menuItem->name,
                'description'                => $menuItem->description,
                'image'                      => $menuItem->image ? (Str::startsWith($menuItem->image, 'http') ? $menuItem->image : asset('storage/' . $menuItem->image)) : null,
                'price'                      => (float)$menuItem->price,
                'lunch_price'                => (float)($menuItem->lunch_price ?? 0),
                'dinner_price'               => (float)($menuItem->dinner_price ?? 0),
                'max_sides'                  => (int)($menuItem->max_sides ?? 0),
                'has_soup_or_salad'          => (bool)($menuItem->has_soup_or_salad ?? false),
                'allowed_soup_salad_options' => $menuItem->allowed_soup_salad_options ?? [],
                'sizes'                      => $menuItem->sizes ?? [],
                'modifiers'                  => $menuItem->modifiers ?? [],
                'ingredients'                => $menuItem->ingredients ?? [],
                'side_options'               => $menuItem->sideOptions ?? [],
                'topping_options'            => $menuItem->toppingOptions ?? [],
            ];

            $daySlides[] = [
                'day'       => $day,
                'is_today'  => ($day === $today),
                'is_offday' => false,
                'image'     => Str::startsWith($image, 'http') ? $image : asset('storage/' . $image),
                'title'     => $title,
                'desc'      => $desc,
                'price'     => $effectiveHeroPrice > 0 ? $effectiveHeroPrice : null,
                'item'      => $itemPayload,
            ];
        }

        return $daySlides;
    };

    $todaySlides = $buildSlidesForDay($today);
    if (!empty($todaySlides)) {
        foreach ($todaySlides as $s) {
            $slides[] = $s;
        }
    }

    foreach ($weekdays as $day) {
        if ($day === $today) continue;
        $upcomingSlides = $buildSlidesForDay($day);
        if (!empty($upcomingSlides)) {
            foreach ($upcomingSlides as $s) {
                $slides[] = $s;
            }
        }
    }

    if (empty($slides)) {
        $defaultImg = !empty($data['hero_image']) 
            ? $data['hero_image'] 
            : 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=1920&q=80';

        $slides[] = [
            'day'       => $today,
            'is_today'  => true,
            'is_offday' => true,
            'image'     => Str::startsWith($defaultImg, 'http') ? $defaultImg : asset('storage/' . $defaultImg),
            'title'     => $data['hero_title'] ?? 'Handcrafted Pastas & Coastal Flavors',
            'desc'      => $data['hero_subtitle'] ?? 'Immerse yourself in artisanal recipes crafted daily.',
            'price'     => null,
            'item'      => null,
        ];
    }

    $uniqueSlides = [];
    $seen = [];
    foreach ($slides as $slide) {
        $hashKey = md5($slide['title'] . $slide['desc'] . $slide['image']);
        if (!in_array($hashKey, $seen)) {
            $uniqueSlides[] = $slide;
            $seen[] = $hashKey;
        }
    }
    $slides = $uniqueSlides;
@endphp

@if(!empty($slides))
<section
        x-data="{ 
            slides: @js($slides),
            activeSlide: 0, 
            totalSlides: {{ count($slides) }},
            autoplayInterval: null,
            isStoreClosedToday: @js($isStoreClosedToday),
            todayClosedLabel: @js($todayClosedLabel),
            
            initAutoplay() {
                const speed = {{ $heroAutoplaySpeed }};
                if (speed > 0 && this.totalSlides > 1) {
                    this.autoplayInterval = setInterval(() => {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    }, speed);
                }
            }
        }" 
        x-init="initAutoplay()"
        @mouseleave="initAutoplay()"
        @mouseenter="clearInterval(autoplayInterval)"
        class="relative w-full overflow-hidden bg-stone-950 text-white min-h-[480px] md:min-h-[580px]"
        >

        <div class="absolute inset-0 w-full z-0 overflow-hidden">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="activeSlide === index"
                    x-transition:enter="transition ease-out duration-1000"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-1000"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="absolute inset-0 w-full h-full overflow-hidden">
                    <img :src="slide.image" alt="Promotional Special" loading="lazy"
                        class="w-full h-full object-cover object-center custom-hero-img-fit">
                </div>
            </template>
            <div class="absolute inset-0 bg-gradient-to-r from-stone-950 via-stone-950/80 via-45% to-transparent hidden lg:block z-10"></div>
            <div class="absolute inset-0 bg-stone-950/15 lg:hidden z-10 custom-hero-gradient-mobile"></div>
        </div>

        <div class="relative z-20 max-w-7xl mx-auto px-6 py-20 w-full">
            <div class="max-w-2xl">
                <div class="min-h-[160px] relative hero-text-container-fixed">
                    <template x-for="(slide, index) in slides" :key="'text-' + index">
                        <div x-show="activeSlide === index"
                            x-transition:enter="transition ease-out duration-700 delay-200"
                            x-transition:enter-start="opacity-0 translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-300 absolute inset-x-0 top-0"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-4"
                            class="space-y-4 absolute inset-x-0 top-0">
                            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-serif text-stone-100 leading-[1.08] tracking-tight drop-shadow-sm font-normal hero-title-clamp" x-text="slide.title"></h1>
                            <p class="text-stone-300 text-sm md:text-base font-sans leading-relaxed text-stone-300/90 max-w-xl font-light hero-desc-clamp" x-text="slide.desc"></p>
                        </div>
                    </template>
                </div>

                <div class="flex flex-wrap items-center gap-5 mt-0">
                    <template x-if="isStoreClosedToday">
                        <span class="border border-stone-700 hero-cta-btn bg-stone-900/90 text-stone-400 font-bold px-9 py-4 rounded-full text-xs uppercase tracking-wider cursor-not-allowed select-none inline-flex items-center"
                              x-text="todayClosedLabel"></span>
                    </template>

                    <template x-if="!isStoreClosedToday">
                        <button @click="if (slides[activeSlide]?.item) { openCustomize(slides[activeSlide].item); } else { startOnlineOrder(); }"
                        class="btn-dynamic-primary hero-cta-btn text-white font-bold px-9 py-4 rounded-full text-xs uppercase tracking-wider transition-all duration-300 shadow-lg flex items-center gap-2">
                            <span x-text="slides[activeSlide]?.is_offday ? '{{ !empty($data['hero_primary_button_text']) ? e($data['hero_primary_button_text']) : 'Order Online' }}' : 'Order Special Now'"></span>
                            <template x-if="slides[activeSlide]?.price && !slides[activeSlide]?.is_offday">
                                <span x-text="'– $' + parseFloat(slides[activeSlide].price).toFixed(2)"></span>
                            </template>
                        </button>
                    </template>

                    <a href="{{ !empty($data['hero_secondary_button_url']) ? $data['hero_secondary_button_url'] : '/#menu' }}" 
                    class="border border-stone-700 hero-ex-btn hover:border-stone-300 text-stone-200 hover:text-white font-medium px-9 py-4 rounded-full text-xs uppercase tracking-wider transition-all duration-300 bg-stone-900/50 backdrop-blur-md">
                        {{ !empty($data['hero_secondary_button_text']) ? $data['hero_secondary_button_text'] : 'Explore Full Menu' }}
                    </a>
                </div>
            </div>
        </div>
</section>
@endif