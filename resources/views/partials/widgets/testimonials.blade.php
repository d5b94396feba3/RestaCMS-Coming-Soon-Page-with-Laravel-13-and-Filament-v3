@php
    $reviewsList = \App\Models\Testimonial::where('is_active', 1)
        ->orderBy('sort_order', 'asc')
        ->get(); 
@endphp

@if(count($reviewsList) > 0)
    @php $totalReviews = count($reviewsList); @endphp
    <section class="py-24 bg-stone-900 dark-section text-white border-b border-stone-800"
            @if($totalReviews > 3)
                x-data="{
                    page: 0, 
                    perPage: 3,
                    total: {{ $totalReviews }},
                    get totalPages() { return Math.ceil(this.total / this.perPage); },
                    next() { this.page = (this.page + 1) % this.totalPages; },
                    prev() { this.page = (this.page - 1 + this.totalPages) % this.totalPages; }
                }"
            @endif>
        <div class="max-w-7xl mx-auto px-6 text-center">
            <span class="text-amber-400 font-medium uppercase tracking-widest text-xs block mb-2">
                {!! htmlspecialchars_decode($data['testimonial_badge'] ?? ($data['badge'] ?? 'Testimonials')) !!}
            </span>
            
            <div class="flex flex-col sm:flex-row items-center justify-between mb-16 gap-4">
                <div class="w-full text-center @if($totalReviews > 3) sm:text-left @endif">
                    <h2 class="text-3xl sm:text-4xl font-serif text-stone-100 font-normal">
                        {!! htmlspecialchars_decode($data['testimonial_heading'] ?? ($data['heading'] ?? 'Loved by Our Guests')) !!}
                    </h2>
                </div>

                @if($totalReviews > 3)
                    <div class="flex items-center gap-3 shrink-0">
                        <button @click="prev()" 
                                class="w-10 h-10 rounded-full bg-stone-950 border border-stone-800 text-stone-300 hover:text-white hover:border-amber-400/50 flex items-center justify-center transition duration-300 shadow-md">
                            &#8592;
                        </button>
                        <button @click="next()" 
                                class="w-10 h-10 rounded-full bg-stone-950 border border-stone-800 text-stone-300 hover:text-white hover:border-amber-400/50 flex items-center justify-center transition duration-300 shadow-md">
                            &#8594;
                        </button>
                    </div>
                @endif
            </div>

            @if($totalReviews > 3)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    @foreach($reviewsList as $index => $review)
                        <div x-show="Math.floor({{ $index }} / perPage) === page"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="bg-stone-950 p-8 rounded-2xl border border-stone-800 hover:border-amber-400/40 transition-all duration-300 flex flex-col justify-between"
                             x-cloak>
                            <div>
                                <div class="text-amber-400 mb-4 text-xs tracking-widest">{{ str_repeat('★', (int) $review->rating) }}</div>
                                <p class="text-stone-300 text-xs leading-relaxed mb-6 font-light">"{!! htmlspecialchars_decode($review->quote) !!}"</p>
                            </div>
                            <div>
                                <div class="font-serif text-sm text-stone-200">— {!! htmlspecialchars_decode($review->author_name) !!}</div>
                                <div class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">{!! htmlspecialchars_decode($review->author_title) !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    @foreach($reviewsList as $review)
                        <div class="bg-stone-950 p-8 rounded-2xl border border-stone-800 hover:border-amber-400/40 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <div class="text-amber-400 mb-4 text-xs tracking-widest">{{ str_repeat('★', (int) $review->rating) }}</div>
                                <p class="text-stone-300 text-xs leading-relaxed mb-6 font-light">"{!! htmlspecialchars_decode($review->quote) !!}"</p>
                            </div>
                            <div>
                                <div class="font-serif text-sm text-stone-200">— {!! htmlspecialchars_decode($review->author_name) !!}</div>
                                <div class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">{!! htmlspecialchars_decode($review->author_title) !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif