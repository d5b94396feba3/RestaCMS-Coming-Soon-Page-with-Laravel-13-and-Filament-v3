<x-filament-panels::page>
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        {{-- LEFT COLUMN: FORM INPUTS --}}
        <div class="xl:col-span-6 space-y-6">
            <form wire:submit="save">
                {{ $this->form }}

                <div class="mt-6">
                    <x-filament::button type="submit" color="primary" class="w-full py-3 text-base">
                        Save Widget Settings to Database
                    </x-filament::button>
                </div>
            </form>
        </div>

        {{-- RIGHT COLUMN: REAL-TIME INTERACTIVE HTML PREVIEW CANVAS --}}
        <div class="xl:col-span-6 sticky top-6">
            <div class="bg-white rounded-2xl shadow-2xl border border-stone-200 overflow-hidden">
                
                {{-- Preview Header Bar --}}
                <div class="bg-stone-900 text-stone-300 px-4 py-3 text-xs font-mono flex items-center justify-between border-b border-stone-800">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="font-semibold text-white">Live HTML Component Preview</span>
                    </div>
                    <span class="bg-stone-800 text-amber-400 px-2.5 py-1 rounded text-[10px] uppercase tracking-wider font-bold">
                        Active: {{ str_replace('_', ' ', $data['active_preview_widget'] ?? 'Hero') }}
                    </span>
                </div>

                {{-- Live Rendered Canvas Body --}}
                <div class="p-8 transition-colors duration-200 min-h-[420px] flex items-center justify-center" 
                     style="background-color: {{ $data['preview_bg_color'] ?? '#09090b' }};">

                    <div class="w-full max-w-lg space-y-4">
                        
                        {{-- 1. HERO SLIDER WIDGET PREVIEW --}}
                        @if(($data['active_preview_widget'] ?? '') === 'hero_slider_widget')
                            <div class="space-y-3">
                                @if(!empty($data['hero_badge']))
                                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest border"
                                          style="background-color: rgba(251, 191, 36, 0.1); color: {{ $data['preview_accent_color'] ?? '#fbbf24' }}; border-color: rgba(251, 191, 36, 0.2);">
                                        {{ $data['hero_badge'] }}
                                    </span>
                                @endif
                                <h1 class="text-3xl font-serif font-normal leading-tight text-white">
                                    {{ $data['hero_title'] ?: 'Enter your title...' }}
                                </h1>
                                <p class="text-stone-300 text-sm font-light leading-relaxed">
                                    {{ $data['hero_subtitle'] ?: 'Enter your description/subtitle here...' }}
                                </p>
                                @if(!empty($data['hero_primary_button_text']))
                                    <div class="pt-2">
                                        <span class="inline-flex items-center px-5 py-2.5 rounded-lg text-xs font-semibold tracking-wide text-stone-900 shadow-md"
                                              style="background-color: {{ $data['preview_accent_color'] ?? '#fbbf24' }};">
                                            {{ $data['hero_primary_button_text'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                        {{-- 2. HIGHLIGHTS BAR WIDGET PREVIEW --}}
                        @elseif(($data['active_preview_widget'] ?? '') === 'highlights_bar_widget')
                            <div class="grid grid-cols-2 gap-3">
                                @foreach(['highlight_1', 'highlight_2', 'highlight_3', 'highlight_4'] as $hlKey)
                                    @if(!empty($data[$hlKey]))
                                        <div class="bg-stone-800/80 border border-stone-700/60 p-3 rounded-xl text-center text-xs font-medium text-white shadow-sm">
                                            ✨ {{ $data[$hlKey] }}
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                        {{-- 3. CULINARY TRADITION WIDGET PREVIEW --}}
                        @elseif(($data['active_preview_widget'] ?? '') === 'culinary_tradition_widget')
                            <div class="space-y-3 border-l-2 pl-4" style="border-color: {{ $data['preview_accent_color'] ?? '#fbbf24' }};">
                                <span class="text-xs uppercase tracking-widest font-bold" style="color: {{ $data['preview_accent_color'] ?? '#fbbf24' }};">
                                    {{ $data['story_role'] }}
                                </span>
                                <h3 class="text-2xl font-serif text-white">
                                    {{ $data['story_title'] }}
                                </h3>
                                <p class="text-stone-300 text-xs leading-relaxed">
                                    {{ $data['story_description'] }}
                                </p>
                            </div>

                        {{-- 4. DELIVERY SECTION WIDGET PREVIEW --}}
                        @elseif(($data['active_preview_widget'] ?? '') === 'delivery_section_widget')
                            <div class="bg-stone-800/50 p-6 rounded-2xl border border-stone-700 space-y-3 shadow-lg">
                                <span class="text-[10px] uppercase font-bold tracking-wider text-emerald-400 bg-emerald-950/50 px-2.5 py-1 rounded-full">
                                    {{ $data['delivery_badge'] }}
                                </span>
                                <h3 class="text-xl font-serif text-white">{{ $data['delivery_heading'] }}</h3>
                                <p class="text-stone-300 text-xs">{{ $data['delivery_desc'] }}</p>
                                <span class="inline-block px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg">
                                    {{ $data['delivery_button_text'] }}
                                </span>
                            </div>

                        {{-- 5. HOURS & LOCATION WIDGET PREVIEW --}}
                        @elseif(($data['active_preview_widget'] ?? '') === 'hours_location_widget')
                            <div class="bg-stone-900 border border-stone-800 p-5 rounded-xl space-y-3 text-stone-300 text-xs shadow-md">
                                <div class="font-bold text-amber-400 uppercase text-[10px] tracking-widest">{{ $data['hours_location_badge'] }}</div>
                                <div class="text-lg font-serif text-white font-medium">{{ $data['hours_location_heading'] }}</div>
                                <div class="flex justify-between border-b border-stone-800 pb-2">
                                    <span>Mon – Thu:</span> <span class="text-white font-mono">{{ $data['hours_weekday'] }}</span>
                                </div>
                                <div class="flex justify-between border-b border-stone-800 pb-2">
                                    <span>Fri – Sat:</span> <span class="text-white font-mono">{{ $data['hours_weekend'] }}</span>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Preview Footer --}}
                <div class="bg-stone-50 px-4 py-2.5 border-t border-stone-200 text-[11px] text-stone-500 flex items-center justify-between">
                    <span>Updates instantly via Livewire DOM binding</span>
                    <span class="font-mono text-stone-600">Live Preview Canvas</span>
                </div>

            </div>
        </div>

    </div>
</x-filament-panels::page>