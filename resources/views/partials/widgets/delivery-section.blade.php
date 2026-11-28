@php
    $deliveryImg = !empty($data['delivery_image']) ? (Str::startsWith($data['delivery_image'], 'http') ? $data['delivery_image'] : asset('storage/' . $data['delivery_image'])) : 'https://images.unsplash.com/photo-1526367790999-0150786686a2?auto=format&fit=crop&w=1000&q=80';
@endphp
<section class="bg-stone-900 dark-section border-y border-stone-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        @if($deliveryImg)
            <div class="lg:col-span-5 relative rounded-2xl overflow-hidden h-72 lg:h-90 bg-stone-950 border border-stone-800 group">
                <img src="{{ $deliveryImg }}" alt="In-Home Dining" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/90 via-transparent to-transparent"></div>
            </div>
        @endif
        <div class="{{ $deliveryImg ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
            <span class="text-amber-400 font-medium uppercase tracking-widest text-[11px] block">{{ $data['delivery_badge'] ?? 'Convenient Dining' }}</span>
            <h2 class="text-3xl lg:text-4xl font-serif text-stone-100 font-normal leading-tight">{{ $data['delivery_heading'] ?? 'Enjoy Our Flavors at Home' }}</h2>
            <p class="text-stone-400 text-sm font-light leading-relaxed max-w-xl">{{ $data['delivery_desc'] ?? 'Order directly online for pickup or delivery and experience restaurant quality in your home.' }}</p>
            <div class="pt-2 flex flex-wrap items-center gap-4">
                <a href="{{ $data['delivery_button_url'] ?? '/#menu' }}" class="btn-dynamic-primary text-white font-bold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300 shadow-lg">
                    {{ $data['delivery_button_text'] ?? 'Order Direct Online' }}
                </a>
                <div class="flex items-center gap-4 border-l border-stone-800 pl-4 text-xs text-stone-400 font-light">
                    <span>{{ $data['delivery_partners_label'] ?? 'Also available via partner platforms:' }}</span>
                    <a href="#" target="_blank" class="hover:text-amber-400 underline decoration-stone-700 underline-offset-4">UberEats</a>
                    <a href="#" target="_blank" class="hover:text-amber-400 underline decoration-stone-700 underline-offset-4">DoorDash</a>
                </div>
            </div>
        </div>
    </div>
</section>