<x-filament::section class="col-span-full w-full bg-gradient-to-r from-stone-900 via-stone-850 to-amber-950 text-white rounded-xl border border-stone-800 shadow-lg px-6 py-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-amber-400 font-semibold text-[11px] tracking-widest uppercase">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                Kitchen Operations Live
            </div>
            <h1 class="text-xl sm:text-2xl font-serif text-stone-100 font-normal leading-tight">
                Welcome back, <span class="text-amber-400 font-medium">{{ auth()->user()->name ?? 'Chef Admin' }}</span> 👋
            </h1>
            <p class="text-xs text-stone-400 font-light">
                Monitor live incoming customer orders, manage daily menu inventory, and keep SEO descriptions up-to-date.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0 pt-1 sm:pt-0">
            <a href="{{ route('filament.admin.resources.orders.index') }}" 
               class="inline-flex items-center justify-center bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition shadow-md whitespace-nowrap">
                View Kitchen Orders
            </a>
            <a href="/" 
               target="_blank" 
               class="inline-flex items-center justify-center bg-stone-800 hover:bg-stone-700 text-stone-200 font-medium px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition border border-stone-700 whitespace-nowrap">
                Live Website ↗
            </a>
        </div>
    </div>
</x-filament::section>