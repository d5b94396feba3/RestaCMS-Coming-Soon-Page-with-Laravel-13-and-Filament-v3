@php
    $storyImg = !empty($data['story_image']) ? (Str::startsWith($data['story_image'], 'http') ? $data['story_image'] : asset('storage/' . $data['story_image'])) : 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1000&q=80';
@endphp
<section class="py-16 bg-stone-900 dark-section border-b border-stone-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-r from-stone-950 to-stone-900 rounded-3xl overflow-hidden border border-stone-800 grid lg:grid-cols-12 gap-8 items-center p-8 lg:p-12 hover:border-amber-400/40 transition duration-500">
            @if($storyImg)
                <div class="lg:col-span-5 h-72 lg:h-80 rounded-2xl overflow-hidden relative group">
                    <img src="{{ $storyImg }}" alt="Executive Chef" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-stone-950/20"></div>
                </div>
            @endif
            <div class="{{ $storyImg ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-4">
                <span class="text-amber-400 font-medium text-xs uppercase tracking-widest block">{{ $data['story_role'] ?? 'Our Heritage' }}</span>
                <h3 class="text-3xl lg:text-4xl font-serif text-white font-normal">{{ $data['story_title'] ?? 'Rooted in Tradition, Crafted with Passion' }}</h3>
                <p class="text-stone-400 text-sm leading-relaxed font-light">{{ $data['story_description'] ?? 'Every dish tells a story of heritage, blending time-honored techniques with fresh, local ingredients.' }}</p>
                <div class="pt-2">
                    <a href="{{ $data['story_link_url'] ?? '#about' }}" class="text-amber-400 hover:text-amber-300 text-xs font-semibold uppercase tracking-widest inline-flex items-center gap-2 group">
                        <span>{{ $data['story_link_label'] ?? 'Read Our Full Story' }}</span>
                        <span class="transform group-hover:translate-x-1 transition duration-300">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>