@extends('layouts.app')

@section('content')
@php
    $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
    $primaryColor = $settings['brand_primary_color'] ?? $settings['site_primary_color'] ?? '#ea580c';
@endphp

<style>
    .btn-404-primary {
        background-color: {{ $primaryColor }} !important;
        background-image: none !important;
    }
    .btn-404-primary:hover {
        opacity: 0.9 !important;
    }
</style>

<div class="min-h-[70vh] bg-stone-950 text-white flex items-center justify-center py-20 px-6 border-b border-stone-800 relative overflow-hidden">
    <!-- Ambient Background Glow -->
    <div class="absolute inset-0 bg-gradient-to-b from-stone-900/40 via-stone-950 to-stone-950 pointer-events-none"></div>

    <div class="max-w-2xl mx-auto text-center relative z-10 space-y-6">
        <!-- 404 Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-stone-900 border border-amber-400/20 text-amber-400 text-xs font-semibold uppercase tracking-widest shadow-lg">
            <span>Error 404</span>
        </div>

        <!-- Big Display Title -->
        <h1 class="text-6xl sm:text-8xl font-serif font-bold text-stone-100 tracking-tight leading-none">
            Page Not Found
        </h1>

        <!-- Subtitle -->
        <p class="text-stone-400 text-base sm:text-lg font-sans font-light leading-relaxed max-w-lg mx-auto">
            The page you are looking for doesn't exist, has been moved, or is temporarily unavailable.
        </p>

        <!-- Action Buttons -->
        <div class="pt-6 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ url('/') }}" 
               class="btn-404-primary text-white font-bold px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300 shadow-xl inline-flex items-center gap-2">
                &larr; Back To Home
            </a>

            <a href="{{ url('/#menu') }}" 
               class="border border-stone-800 hover:border-stone-600 text-stone-300 hover:text-white font-medium px-8 py-3.5 rounded-full text-xs uppercase tracking-wider transition-all duration-300 bg-stone-900/60">
                Explore Menu
            </a>
        </div>
    </div>
</div>
@endsection