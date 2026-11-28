<style>
    .btn-special-unavailable {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background-color: #e7e5e4;
        border: 1px solid #d6d3d1;
        color: #78716c;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.25;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 12px 16px;
        border-radius: 12px;
        cursor: not-allowed;
        user-select: none;
        opacity: 0.85;
        box-shadow: none;
        transition: none;
    }

    .btn-special-unavailable-icon {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: #a8a29e;
    }
</style>

@php
    $itemsLimit = (int) ($data['items_limit'] ?? 8);
    $todayIso = now()->format('Y-m-d');
    $todayKey = strtolower(now()->format('l'));

    // Check if online ordering is closed today via Holiday Exceptions, Day Toggle, or Hours String
    $isStoreClosedToday = false;
    $closedTodayButtonLabel = 'Closed Today';

    $rawHolidays = $data['holiday_exceptions'] ?? (\App\Models\Setting::where('key', 'holiday_exceptions')->value('value') ?? '[]');
    $holidayExceptions = is_array($rawHolidays) ? $rawHolidays : (json_decode((string) $rawHolidays, true) ?? []);

    $matchedTodayHoliday = null;
    if (is_array($holidayExceptions)) {
        foreach ($holidayExceptions as $ex) {
            $start = $ex['start_date'] ?? null;
            $end   = $ex['end_date'] ?? $start;
            if ($start && $end && $todayIso >= $start && $todayIso <= $end) {
                $matchedTodayHoliday = $ex;
                break;
            }
        }
    }

    if ($matchedTodayHoliday) {
        $holidayTitle = trim((string) ($matchedTodayHoliday['title'] ?? 'Holiday'));
        $holidayStatus = $matchedTodayHoliday['status'] ?? 'closed';
        $holidayHours = trim((string) ($matchedTodayHoliday['custom_hours'] ?? ''));
        if ($holidayStatus === 'closed' || $holidayHours === '' || stripos($holidayHours, 'closed') !== false) {
            $isStoreClosedToday = true;
            $closedTodayButtonLabel = 'Closed (' . $holidayTitle . ')';
        }
    } else {
        $enabledSettingKey = 'hours_' . $todayKey . '_enabled';
        $hoursSettingKey   = 'hours_' . $todayKey;

        $rawDayHours = $data[$hoursSettingKey] ?? \App\Models\Setting::where('key', $hoursSettingKey)->value('value');
        $rawDayEnabled = array_key_exists($enabledSettingKey, $data)
            ? $data[$enabledSettingKey]
            : \App\Models\Setting::where('key', $enabledSettingKey)->value('value');

        $isDayEnabled = !is_null($rawDayEnabled)
            ? filter_var($rawDayEnabled, FILTER_VALIDATE_BOOLEAN)
            : (strtolower(trim((string) $rawDayHours)) !== 'closed');

        if (!$isDayEnabled || (is_string($rawDayHours) && stripos($rawDayHours, 'closed') !== false)) {
            $isStoreClosedToday = true;
            $closedTodayButtonLabel = 'Closed ' . ucfirst($todayKey) . 's';
        }
    }
    
    $categoriesList = \App\Models\Category::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->with(['menuItems' => function($query) {
            $query->where('is_available', true)
                ->orderBy('sort_order', 'asc')
                ->with(['sizes', 'modifiers', 'ingredients', 'sideOptions', 'toppingOptions']);
        }])->get();

    $uniqueAllMenuItems = collect();
    foreach ($categoriesList as $category) {
        if (isset($category->menuItems) && count($category->menuItems) > 0) {
            foreach ($category->menuItems as $item) {
                if (!$uniqueAllMenuItems->contains('id', $item->id)) {
                    $uniqueAllMenuItems->push($item);
                }
            }
        }
    }

    // Sort strictly by sort_order ascending for All Specialties
    $uniqueAllMenuItems = $uniqueAllMenuItems->sortBy('sort_order')->values();

    $initialAllMenuItems = $uniqueAllMenuItems->take($itemsLimit);

    $baseDaysMap = [
        'monday'    => 'Monday',
        'tuesday'   => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday'  => 'Thursday',
        'friday'    => 'Friday',
        'saturday'  => 'Saturday',
    ];

    $shortDaysMap = [
        'monday'    => 'Mon',
        'tuesday'   => 'Tues',
        'wednesday' => 'Weds',
        'thursday'  => 'Thurs',
        'friday'    => 'Fri',
        'saturday'  => 'Sat',
        'sunday'    => 'Sun',
    ];

    $weeklyDaysMap = [];
    if (array_key_exists($todayKey, $baseDaysMap)) {
        $weeklyDaysMap[$todayKey] = $baseDaysMap[$todayKey];
    }
    foreach ($baseDaysMap as $dSlug => $dTitle) {
        if ($dSlug !== $todayKey) {
            $weeklyDaysMap[$dSlug] = $dTitle;
        }
    }
@endphp

<div class="bg-brand-lightBg w-full overflow-hidden" 
    x-data="{ 
        activeTab: 'all', 
        searchQuery: '',
        stepSize: 10,
        initialLimit: {{ $itemsLimit }},
        visibleCounts: {},
        isLoading: {},
        hoverState: {},

        init() {
            const baseLimit = this.initialLimit > 0 ? this.initialLimit : 8;
            this.visibleCounts['all'] = baseLimit;
            @foreach($categoriesList as $category)
                this.visibleCounts['cat-{{ $category->id }}'] = baseLimit;
            @endforeach
        },

        getLimit(key) {
            return this.visibleCounts[key] || (this.initialLimit > 0 ? this.initialLimit : 8);
        },

        loadMore(key) {
            this.isLoading[key] = true;
            setTimeout(() => {
                this.visibleCounts[key] = this.getLimit(key) + this.stepSize;
                this.isLoading[key] = false;
            }, 300);
        },

        showAll(key, total) {
            this.isLoading[key] = true;
            setTimeout(() => {
                this.visibleCounts[key] = total;
                this.isLoading[key] = false;
            }, 300);
        },

        showLess(key) {
            this.isLoading[key] = true;
            setTimeout(() => {
                this.visibleCounts[key] = this.initialLimit > 0 ? this.initialLimit : 8;
                this.isLoading[key] = false;
            }, 300);
        },

        fuzzyTokenMatch(token, text) {
            if (!text) return false;
            if (text.includes(token)) return true;
            if (token.length < 3) return false;

            const words = text.split(/[^a-z0-9]+/).filter(Boolean);
            for (let w = 0; w < words.length; w++) {
                const word = words[w];
                if (word.startsWith(token) || word.includes(token)) return true;
                if (Math.abs(word.length - token.length) <= 2) {
                    const maxDist = token.length <= 4 ? 1 : 2;
                    let dp = Array.from({ length: word.length + 1 }, (_, j) => j);
                    for (let i = 1; i <= token.length; i++) {
                        let prev = dp[0];
                        dp[0] = i;
                        for (let j = 1; j <= word.length; j++) {
                            const temp = dp[j];
                            const cost = token[i - 1] === word[j - 1] ? 0 : 1;
                            dp[j] = Math.min(dp[j] + 1, dp[j - 1] + 1, prev + cost);
                            prev = temp;
                        }
                    }
                    if (dp[word.length] <= maxDist) return true;
                }
            }

            let ti = 0;
            for (let ci = 0; ci < text.length && ti < token.length; ci++) {
                if (text[ci] === token[ti]) ti++;
            }
            return ti === token.length && token.length >= 4 && (text.length / token.length) <= 2.5;
        },

        matchesSearch(name, desc, extra = '') {
            if (!this.searchQuery || this.searchQuery.trim() === '') return true;
            const tokens = this.searchQuery.toLowerCase().trim().split(/\s+/).filter(Boolean);
            if (tokens.length === 0) return true;
            const haystack = [name || '', desc || '', extra || ''].join(' ').toLowerCase();
            return tokens.every(token => this.fuzzyTokenMatch(token, haystack));
        },
        getFilteredItems(items) {
            if (!this.searchQuery || this.searchQuery.trim() === '') return items;
            return items.filter(item => this.matchesSearch(item.name, item.description));
        },
        dayHasMatches(items) {
            if (!this.searchQuery || this.searchQuery.trim() === '') return true;
            return items.some(item => this.matchesSearch(item.name, item.description));
        },
        tabHasMatches(items) {
            if (!this.searchQuery || this.searchQuery.trim() === '') return true;
            return items.some(item => this.matchesSearch(item.name, item.description));
        }
    }">
    <section id="menu" class="py-24 max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">
                    {{ !empty($data['menu_badge']) ? $data['menu_badge'] : 'Chef Specials' }}
                </span>
                <h2 class="text-3xl sm:text-5xl font-serif text-stone-900 font-normal tracking-tight">
                    {{ !empty($data['menu_heading']) ? $data['menu_heading'] : 'Featured Culinary Creations' }}
                </h2>
            </div>
            <p class="text-stone-500 text-sm max-w-md mt-4 md:mt-0 leading-relaxed font-light">
                {{ !empty($data['menu_subheading']) ? $data['menu_subheading'] : 'Made fresh daily using traditional methods passed down through generations.' }}
            </p>
        </div>

        <div class="custom-category-nav-wrapper">
            <div class="custom-category-nav-container">
                <div class="category-tabs-group">
                    <button @click="activeTab = 'all'; searchQuery = ''" 
                            :class="activeTab === 'all' && searchQuery.trim() === '' ? 'bg-stone-900 text-white shadow-md border-stone-900' : 'bg-white text-stone-600 hover:bg-stone-100'"
                            class="category-tab-btn">
                        All Specialties
                    </button>

                    @foreach($categoriesList as $category)
                        <button @click="activeTab = 'cat-{{ $category->id }}'; searchQuery = ''" 
                                :class="activeTab === 'cat-{{ $category->id }}' && searchQuery.trim() === '' ? 'bg-stone-900 text-white shadow-md border-stone-900' : 'bg-white text-stone-600 hover:bg-stone-100'"
                                class="category-tab-btn">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <div class="menu-search-wrapper">
                    <div class="menu-search-icon-container">
                        <svg class="menu-search-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                        x-model="searchQuery" 
                        placeholder="Search dishes..." 
                        class="menu-search-input">
                    <button x-show="searchQuery.length > 0" 
                            @click="searchQuery = ''" 
                            class="menu-search-clear-btn" 
                            x-cloak>
                        <svg class="menu-search-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        @foreach($categoriesList as $category)
            <div x-show="activeTab === 'cat-{{ $category->id }}' && searchQuery.trim() === ''" class="mb-10 bg-white p-8 rounded-2xl border border-stone-200/80 shadow-sm" x-transition x-cloak>
                @if(!empty($category->subtitle))
                    <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-1">{{ $category->subtitle }}</span>
                @endif
                <h3 class="text-2xl sm:text-3xl font-serif text-stone-900 font-normal mb-2">{{ $category->name }}</h3>
                <p class="text-stone-500 text-xs sm:text-sm font-light leading-relaxed max-w-2xl">{{ $category->description }}</p>
            </div>
        @endforeach

        <div>
            {{-- ALL SPECIALTIES TAB (ALSO USED FOR GLOBAL FUZZY SEARCH ACROSS ALL CATEGORIES) --}}
            <div x-show="(activeTab === 'all' || searchQuery.trim() !== '') && tabHasMatches(@js($uniqueAllMenuItems->map(fn($i) => ['name' => $i->name, 'description' => $i->description])->values()->toArray()))">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @if(count($uniqueAllMenuItems) > 0)
                        @foreach($uniqueAllMenuItems as $index => $item)
                            @php
                                $baseP = (float) $item->price;
                                $lunchP = (float) ($item->lunch_price ?? 0);
                                $dinnerP = (float) ($item->dinner_price ?? 0);

                                if ($baseP > 0) {
                                    $displayPrice = '$' . number_format($baseP, 2);
                                } else {
                                    if ($lunchP > 0 && $dinnerP > 0) {
                                        $displayPrice = ($lunchP === $dinnerP) 
                                            ? '$' . number_format($lunchP, 2)
                                            : '$' . number_format(min($lunchP, $dinnerP), 2) . '+';
                                    } elseif ($lunchP > 0) {
                                        $displayPrice = '$' . number_format($lunchP, 2);
                                    } elseif ($dinnerP > 0) {
                                        $displayPrice = '$' . number_format($dinnerP, 2);
                                    } else {
                                        $displayPrice = '$0.00';
                                    }
                                }

                                $specialDaysList = [];
                                if (!empty($item->special_day)) {
                                    $rawDays = is_array($item->special_day) ? $item->special_day : json_decode($item->special_day, true);
                                    if (is_array($rawDays)) {
                                        $specialDaysList = array_values(array_filter(array_map(fn($d) => strtolower(trim((string) $d)), $rawDays)));
                                    } elseif (is_string($item->special_day) && trim($item->special_day) !== '') {
                                        $specialDaysList = [strtolower(trim($item->special_day))];
                                    }
                                }

                                $isRestrictedSpecialDay = !empty($specialDaysList) && !in_array($todayKey, $specialDaysList, true);
                                $shortSpecialDaysText = implode(', ', array_map(fn($d) => $shortDaysMap[$d] ?? ucfirst($d), $specialDaysList));

                                $badgeLabel = null;
                                if (!empty($item->is_featured)) {
                                    $badgeLabel = 'Featured';
                                } elseif (!empty($specialDaysList)) {
                                    $badgeLabel = implode(', ', array_map('ucfirst', $specialDaysList));
                                }

                                $sidesText = $parseSidesText($item);
                            @endphp
                            <div x-show="matchesSearch(@js($item->name), @js($item->description), @js($sidesText)) && (searchQuery.trim() !== '' || {{ $index }} < getLimit('all'))"
                                x-cloak
                                class="bg-white rounded-2xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                                <div>
                                    <div class="h-56 bg-stone-100 overflow-hidden relative">
                                        @if(!empty($item->image))
                                            <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-stone-100 text-stone-400 text-xs font-medium uppercase tracking-wider">Image Coming Soon</div>
                                        @endif

                                        @if($badgeLabel)
                                            <div class="specials-card-day-badge">
                                                {{ $badgeLabel }}
                                            </div>
                                        @endif

                                        <div class="specials-card-price-badge">
                                            {{ $displayPrice }}
                                        </div>
                                    </div>
                                    <div class="p-6">
                                        <h3 class="font-serif text-stone-900 text-lg sm:text-xl mb-1.5 font-normal group-hover:text-amber-700 transition duration-300">{{ $item->name }}</h3>
                                        @if(!empty($sidesText))
                                            <p class="text-[11px] text-amber-700 font-medium italic mb-2">Includes: {{ $sidesText }}</p>
                                        @endif
                                        <p class="text-xs text-stone-500 leading-relaxed font-light line-clamp-3">{{ $item->description }}</p>
                                    </div>
                                </div>
                                <div class="px-6 pb-6">
                                    @if($isRestrictedSpecialDay)
                                        <button type="button"
                                                disabled
                                                aria-disabled="true"
                                                class="btn-special-unavailable">
                                            <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>Only Available {{ $shortSpecialDaysText }}</span>
                                        </button>
                                    @elseif($isStoreClosedToday)
                                        <button type="button"
                                                disabled
                                                aria-disabled="true"
                                                class="btn-special-unavailable">
                                            <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $closedTodayButtonLabel }}</span>
                                        </button>
                                    @else
                                        <button @click="openCustomize(@js($item))"
                                                class="w-full bg-stone-900 hover:bg-stone-800 text-white font-medium py-3 rounded-xl text-xs uppercase tracking-widest transition duration-300">
                                            Customize & Add
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                @php $totalAllItems = count($uniqueAllMenuItems); @endphp
                <div x-show="searchQuery.trim() === '' && {{ $totalAllItems }} > initialLimit" class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    <button x-show="getLimit('all') < {{ $totalAllItems }}" 
                            @click="loadMore('all')" 
                            :disabled="isLoading['all']"
                            class="btn-dynamic-primary text-white font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider shadow-md transition duration-300 inline-flex items-center gap-2">
                        <template x-if="isLoading['all']">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <span>Show More Dishes</span>
                    </button>

                    <button x-show="getLimit('all') < {{ $totalAllItems }}" 
                            @click="showAll('all', {{ $totalAllItems }})" 
                            @mouseenter="hoverState['all_viewall'] = true" 
                            @mouseleave="hoverState['all_viewall'] = false" 
                            :disabled="isLoading['all']"
                            :class="hoverState['all_viewall'] ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-900 border-stone-800'"
                            class="border font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300">
                        View Full Menu
                    </button>

                    <button x-show="getLimit('all') >= {{ $totalAllItems }}" 
                            @click="showLess('all')" 
                            @mouseenter="hoverState['all_viewless'] = true" 
                            @mouseleave="hoverState['all_viewless'] = false" 
                            :disabled="isLoading['all']"
                            :class="hoverState['all_viewless'] ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-900 border-stone-800'"
                            class="border font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300">
                        Show Less
                    </button>
                </div>
            </div>

            {{-- CATEGORY-SPECIFIC TABS --}}
            @if(isset($categoriesList) && count($categoriesList) > 0)
                @foreach($categoriesList as $category)
                    @php
                        $isSpecialsCategory = (bool) ($category->is_special ?? false);
                        $categoryItems = $category->menuItems ?? collect();
                        $totalCategoryItems = count($categoryItems);
                    @endphp

                    <div x-show="searchQuery.trim() === '' && activeTab === 'cat-{{ $category->id }}' && tabHasMatches(@js($categoryItems->map(fn($i) => ['name' => $i->name, 'description' => $i->description])->values()->toArray()))" x-cloak>
                        @if($isSpecialsCategory)
                            <div>
                                @php $isFirstDaySection = true; @endphp
                                @foreach($weeklyDaysMap as $daySlug => $dayTitle)
                                    @php
                                        $dayItems = $categoryItems->filter(function($sItem) use ($daySlug) {
                                            $sDays = $sItem->special_day;
                                            if (is_array($sDays)) {
                                                return in_array($daySlug, array_map('strtolower', $sDays));
                                            } elseif (is_string($sDays)) {
                                                $dec = json_decode($sDays, true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($dec)) {
                                                    return in_array($daySlug, array_map('strtolower', $dec));
                                                }
                                                return strtolower($sDays) === $daySlug;
                                            }
                                            return false;
                                        })->sortBy('sort_order')->values();
                                        $isToday = ($daySlug === $todayKey);
                                        $shortDayName = $shortDaysMap[$daySlug] ?? $dayTitle;
                                    @endphp

                                    @if($dayItems->isNotEmpty())
                                        <div class="specials-day-group-section {{ $isFirstDaySection ? 'is-first-section' : '' }}"
                                            x-show="dayHasMatches(@js($dayItems->map(fn($i) => ['name' => $i->name, 'description' => $i->description])->values()->toArray()))">
                                            <div class="specials-day-banner {{ $isToday ? 'bg-amber-500 text-stone-950 border-amber-400' : 'bg-stone-900 text-stone-100 border-stone-800' }}">
                                                <div class="specials-day-banner-left">
                                                    <h4 class="text-sm sm:text-base font-bold uppercase tracking-wider" style="margin: 0; padding: 0;">{{ $dayTitle }} Special</h4>
                                                    @if($isToday)
                                                        <span class="specials-today-badge">
                                                            Today's Special
                                                        </span>
                                                    @endif
                                                </div>
                                                <span class="specials-day-banner-right">
                                                    {{ $dayItems->count() }} {{ Str::plural('Dish', $dayItems->count()) }}
                                                </span>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                                @foreach($dayItems as $item)
                                                    @php
                                                        $baseP = (float) $item->price;
                                                        $lunchP = (float) ($item->lunch_price ?? 0);
                                                        $dinnerP = (float) ($item->dinner_price ?? 0);

                                                        if ($baseP > 0) {
                                                            $displayPrice = '$' . number_format($baseP, 2);
                                                        } else {
                                                            if ($lunchP > 0 && $dinnerP > 0) {
                                                                $displayPrice = ($lunchP === $dinnerP) 
                                                                    ? '$' . number_format($lunchP, 2)
                                                                    : '$' . number_format(min($lunchP, $dinnerP), 2) . '+';
                                                            } elseif ($lunchP > 0) {
                                                                $displayPrice = '$' . number_format($lunchP, 2);
                                                            } elseif ($dinnerP > 0) {
                                                                $displayPrice = '$' . number_format($dinnerP, 2);
                                                            } else {
                                                                $displayPrice = '$0.00';
                                                            }
                                                        }

                                                        $sidesText = $parseSidesText($item);
                                                    @endphp
                                                    <div x-show="matchesSearch(@js($item->name), @js($item->description), @js($sidesText))"
                                                        class="bg-white rounded-2xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                                                        <div>
                                                            <div class="h-56 bg-stone-100 overflow-hidden relative">
                                                                @if(!empty($item->image))
                                                                    <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                                                @else
                                                                    <div class="w-full h-full flex items-center justify-center bg-stone-100 text-stone-400 text-xs font-medium uppercase tracking-wider">Image Coming Soon</div>
                                                                @endif

                                                                <div class="specials-card-day-badge">
                                                                    {{ !empty($item->is_featured) ? 'Featured' : $dayTitle }}
                                                                </div>

                                                                <div class="specials-card-price-badge">
                                                                    {{ $displayPrice }}
                                                                </div>
                                                            </div>
                                                            <div class="p-6">
                                                                <h3 class="font-serif text-stone-900 text-lg sm:text-xl mb-1.5 font-normal group-hover:text-amber-700 transition duration-300">{{ $item->name }}</h3>
                                                                @if(!empty($sidesText))
                                                                    <p class="text-[11px] text-amber-700 font-medium italic mb-2">Includes: {{ $sidesText }}</p>
                                                                @endif
                                                                <p class="text-xs text-stone-500 leading-relaxed font-light line-clamp-3">{{ $item->description }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="px-6 pb-6">
                                                            @if(!$isToday)
                                                                <button type="button"
                                                                        disabled
                                                                        aria-disabled="true"
                                                                        class="btn-special-unavailable">
                                                                    <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                                    </svg>
                                                                    <span>Only Available {{ $shortDayName }}</span>
                                                                </button>
                                                            @elseif($isStoreClosedToday)
                                                                <button type="button"
                                                                        disabled
                                                                        aria-disabled="true"
                                                                        class="btn-special-unavailable">
                                                                    <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                                    </svg>
                                                                    <span>{{ $closedTodayButtonLabel }}</span>
                                                                </button>
                                                            @else
                                                                <button @click="openCustomize(@js($item))"
                                                                        class="w-full bg-stone-900 hover:bg-stone-800 text-white font-medium py-3 rounded-xl text-xs uppercase tracking-widest transition duration-300">
                                                                    Customize & Add
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @php $isFirstDaySection = false; @endphp
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                @if($totalCategoryItems > 0)
                                    @foreach($categoryItems as $index => $item)
                                        @php
                                            $baseP = (float) $item->price;
                                            $lunchP = (float) ($item->lunch_price ?? 0);
                                            $dinnerP = (float) ($item->dinner_price ?? 0);

                                            if ($baseP > 0) {
                                                $displayPrice = '$' . number_format($baseP, 2);
                                            } else {
                                                if ($lunchP > 0 && $dinnerP > 0) {
                                                    $displayPrice = ($lunchP === $dinnerP) 
                                                        ? '$' . number_format($lunchP, 2)
                                                        : '$' . number_format(min($lunchP, $dinnerP), 2) . '+';
                                                } elseif ($lunchP > 0) {
                                                    $displayPrice = '$' . number_format($lunchP, 2);
                                                } elseif ($dinnerP > 0) {
                                                    $displayPrice = '$' . number_format($dinnerP, 2);
                                                } else {
                                                    $displayPrice = '$0.00';
                                                }
                                            }

                                            $specialDaysList = [];
                                            if (!empty($item->special_day)) {
                                                $rawDays = is_array($item->special_day) ? $item->special_day : json_decode($item->special_day, true);
                                                if (is_array($rawDays)) {
                                                    $specialDaysList = array_values(array_filter(array_map(fn($d) => strtolower(trim((string) $d)), $rawDays)));
                                                } elseif (is_string($item->special_day) && trim($item->special_day) !== '') {
                                                    $specialDaysList = [strtolower(trim($item->special_day))];
                                                }
                                            }

                                            $isRestrictedSpecialDay = !empty($specialDaysList) && !in_array($todayKey, $specialDaysList, true);
                                            $shortSpecialDaysText = implode(', ', array_map(fn($d) => $shortDaysMap[$d] ?? ucfirst($d), $specialDaysList));

                                            $sidesText = $parseSidesText($item);
                                        @endphp
                                        <div x-show="matchesSearch(@js($item->name), @js($item->description), @js($sidesText)) && (searchQuery.trim() !== '' || {{ $index }} < getLimit('cat-{{ $category->id }}'))"
                                            x-cloak
                                            class="bg-white rounded-2xl overflow-hidden border border-stone-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                                            <div>
                                                <div class="h-56 bg-stone-100 overflow-hidden relative">
                                                    @if(!empty($item->image))
                                                        <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center bg-stone-100 text-stone-400 text-xs font-medium uppercase tracking-wider">Image Coming Soon</div>
                                                    @endif

                                                    @if(!empty($item->is_featured))
                                                        <div class="specials-card-day-badge">
                                                            Featured
                                                        </div>
                                                    @endif

                                                    <div class="specials-card-price-badge">
                                                        {{ $displayPrice }}
                                                    </div>
                                                </div>
                                                <div class="p-6">
                                                    <h3 class="font-serif text-stone-900 text-lg sm:text-xl mb-1.5 font-normal group-hover:text-amber-700 transition duration-300">{{ $item->name }}</h3>
                                                    @if(!empty($sidesText))
                                                        <p class="text-[11px] text-amber-700 font-medium italic mb-2">Includes: {{ $sidesText }}</p>
                                                    @endif
                                                    <p class="text-xs text-stone-500 leading-relaxed font-light line-clamp-3">{{ $item->description }}</p>
                                                </div>
                                            </div>
                                            <div class="px-6 pb-6">
                                                @if($isRestrictedSpecialDay)
                                                    <button type="button"
                                                            disabled
                                                            aria-disabled="true"
                                                            class="btn-special-unavailable">
                                                        <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        <span>Only Available {{ $shortSpecialDaysText }}</span>
                                                    </button>
                                                @elseif($isStoreClosedToday)
                                                    <button type="button"
                                                            disabled
                                                            aria-disabled="true"
                                                            class="btn-special-unavailable">
                                                        <svg class="btn-special-unavailable-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        <span>{{ $closedTodayButtonLabel }}</span>
                                                    </button>
                                                @else
                                                    <button @click="openCustomize(@js($item))"
                                                            class="w-full bg-stone-900 hover:bg-stone-800 text-white font-medium py-3 rounded-xl text-xs uppercase tracking-widest transition duration-300">
                                                        Customize & Add
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div x-show="searchQuery.trim() === '' && {{ $totalCategoryItems }} > initialLimit" class="mt-10 flex flex-wrap items-center justify-center gap-4">
                                <button x-show="getLimit('cat-{{ $category->id }}') < {{ $totalCategoryItems }}" 
                                        @click="loadMore('cat-{{ $category->id }}')" 
                                        :disabled="isLoading['cat-{{ $category->id }}']"
                                        class="btn-dynamic-primary text-white font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider shadow-md transition duration-300 inline-flex items-center gap-2">
                                    <template x-if="isLoading['cat-{{ $category->id }}']">
                                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <span>Show More Dishes</span>
                                </button>

                                <button x-show="getLimit('cat-{{ $category->id }}') < {{ $totalCategoryItems }}" 
                                        @click="showAll('cat-{{ $category->id }}', {{ $totalCategoryItems }})" 
                                        @mouseenter="hoverState['cat_{{ $category->id }}_viewall'] = true" 
                                        @mouseleave="hoverState['cat_{{ $category->id }}_viewall'] = false" 
                                        :disabled="isLoading['cat-{{ $category->id }}']"
                                        :class="hoverState['cat_{{ $category->id }}_viewall'] ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-900 border-stone-800'"
                                        class="border font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300">
                                    View Full Menu
                                </button>

                                <button x-show="getLimit('cat-{{ $category->id }}') >= {{ $totalCategoryItems }}" 
                                        @click="showLess('cat-{{ $category->id }}')" 
                                        @mouseenter="hoverState['cat_{{ $category->id }}_viewless'] = true" 
                                        @mouseleave="hoverState['cat_{{ $category->id }}_viewless'] = false" 
                                        :disabled="isLoading['cat-{{ $category->id }}']"
                                        :class="hoverState['cat_{{ $category->id }}_viewless'] ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-900 border-stone-800'"
                                        class="border font-semibold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300">
                                    Show Less
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif

            <div x-show="searchQuery.trim() !== '' && !tabHasMatches(@js($uniqueAllMenuItems->map(fn($i) => ['name' => $i->name, 'description' => $i->description])->values()->toArray()))" 
                class="menu-search-empty-state" x-cloak>
                <p class="menu-search-empty-text">No dishes found matching "<span x-text="searchQuery" class="menu-search-empty-query"></span>"</p>
                <button @click="searchQuery = ''" class="menu-search-clear-link">
                    Clear search filter
                </button>
            </div>
        </div>
    </section>
</div>