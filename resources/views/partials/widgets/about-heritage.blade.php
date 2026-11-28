@php
    $img1 = !empty($data['about_image_1']) 
        ? (Str::startsWith($data['about_image_1'], 'http') ? $data['about_image_1'] : asset('storage/' . $data['about_image_1']))
        : (!empty($data['image_1']) ? (Str::startsWith($data['image_1'], 'http') ? $data['image_1'] : asset('storage/' . $data['image_1'])) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80');

    $img2 = !empty($data['about_image_2']) 
        ? (Str::startsWith($data['about_image_2'], 'http') ? $data['about_image_2'] : asset('storage/' . $data['about_image_2']))
        : (!empty($data['image_2']) ? (Str::startsWith($data['image_2'], 'http') ? $data['image_2'] : asset('storage/' . $data['image_2'])) : 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80');

    $badge = $data['about_badge'] ?? ($data['badge'] ?? 'Our Story');
    $heading = $data['about_heading'] ?? ($data['heading'] ?? 'A Legacy of Culinary Excellence');
    $p1 = $data['about_paragraph_1'] ?? ($data['paragraph_1'] ?? 'Founded with a deep appreciation for authentic coastal flavors, our kitchen has been serving unforgettable meals for years.');
    $p2 = $data['about_paragraph_2'] ?? ($data['paragraph_2'] ?? 'We source the finest ingredients locally and import special items directly to preserve original tastes.');
@endphp

<div class="bg-brand-lightBg w-full" id="about">
    <section class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid {{ ($img1 || $img2) ? 'lg:grid-cols-2' : 'grid-cols-1' }} gap-16 items-center">
            @if($img1 || $img2)
                <div class="grid grid-cols-2 gap-4 relative">
                    @if($img1)
                        <img src="{{ $img1 }}" alt="About Photo 1" loading="lazy" class="rounded-2xl shadow-lg h-80 w-full object-cover hover:scale-[1.02] transition duration-500">
                    @endif
                    @if($img2)
                        <img src="{{ $img2 }}" alt="About Photo 2" loading="lazy" class="rounded-2xl shadow-lg h-80 w-full object-cover mt-8 hover:scale-[1.02] transition duration-500">
                    @endif
                </div>
            @endif
            <div>
                @if($badge)
                    <span class="text-amber-600 font-semibold uppercase tracking-widest text-xs block mb-2">{{ $badge }}</span>
                @endif
                @if($heading)
                    <h2 class="text-3xl sm:text-5xl font-serif text-stone-900 font-normal mb-6 leading-tight">{{ $heading }}</h2>
                @endif
                @if($p1)
                    <p class="text-stone-600 text-sm leading-relaxed mb-4 font-light">{{ $p1 }}</p>
                @endif
                @if($p2)
                    <p class="text-stone-600 text-sm leading-relaxed mb-8 font-light">{{ $p2 }}</p>
                @endif

                @if(!empty($data['stat_1_val']) || !empty($data['stat_2_val']) || !empty($data['stat_3_val']) || empty($data))
                    <div class="grid grid-cols-3 gap-6 text-center border-t border-stone-200 pt-8">
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $data['stat_1_val'] ?? '25+' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $data['stat_1_lbl'] ?? 'Years Legacy' }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $data['stat_2_val'] ?? '100%' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $data['stat_2_lbl'] ?? 'Fresh Pasta' }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-serif text-stone-900">{{ $data['stat_3_val'] ?? '50k+' }}</div>
                            <div class="text-[10px] text-stone-500 font-medium uppercase tracking-widest mt-1">{{ $data['stat_3_lbl'] ?? 'Happy Guests' }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>