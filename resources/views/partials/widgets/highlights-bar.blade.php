@if(!empty($data['highlight_1']) || !empty($data['highlight_2']) || !empty($data['highlight_3']) || !empty($data['highlight_4']) || empty($data))
    <section class="bg-stone-900 dark-section border-b border-stone-800 text-stone-300 py-6 text-xs">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @for($i = 1; $i <= 4; $i++)
                @php $hlVal = $data['highlight_' . $i] ?? match($i) { 1 => 'Artisanal Ingredients', 2 => 'Handcrafted Daily', 3 => 'Authentic Recipes', 4 => 'Warm Hospitality', default => '' }; @endphp
                @if(!empty($hlVal))
                    <div class="flex items-center justify-center gap-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                        <span class="uppercase tracking-widest text-[11px] font-medium text-stone-300">
                            {{ $hlVal }}
                        </span>
                    </div>
                @endif
            @endfor
        </div>
    </section>
@endif