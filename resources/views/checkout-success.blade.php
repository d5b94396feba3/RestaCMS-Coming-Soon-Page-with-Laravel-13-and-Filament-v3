@extends('layouts.app')

@section('content')
@php
    $primaryColor = $settings['brand_primary_color'] ?? $settings['site_primary_color'] ?? '#8B0000';
@endphp

<style>
    :root {
        --global-brand-primary: {{ $primaryColor }};
    }
    
    .account-card-container {
        background-color: #0f172a !important;
        border: 1px solid #1e293b !important;  
        border-radius: 1rem !important;       
        padding: 1.5rem !important;           
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
    }

    .btn-global-primary,
    .custom-dynamic-btn {
        background-color: var(--global-brand-primary) !important;
        color: #ffffff !important;
    }
    
    .btn-global-primary:hover,
    .custom-dynamic-btn:hover {
        opacity: 0.9 !important;
    }

    .text-global-primary {
        color: var(--global-brand-primary) !important;
    }
</style>

<div class="py-12 bg-slate-950 min-h-screen text-slate-100" x-data x-init="localStorage.removeItem('fh_cart')">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Success Status Card -->
        <div class="account-card-container text-center mb-8">
            <div class="w-16 h-16 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                ✓
            </div>
            <h1 class="text-3xl font-serif font-bold text-white mb-2">Order Received!</h1>
            <p class="text-slate-400 text-xs">
                Your order reference number is <span class="font-mono font-bold text-global-primary">{{ $order->order_number }}</span>.
            </p>
        </div>

        <!-- Email Confirmation Notice -->
        @if(!empty($order->customer_email))
            <div class="account-card-container mb-8">
                <span class="text-xs uppercase font-bold tracking-wider text-global-primary block mb-1">Check Your Email Confirmation</span>
                <span class="text-xs text-slate-300 block">We sent your order receipt and tracking updates to <strong class="text-white">{{ $order->customer_email }}</strong>.</span>
            </div>
        @endif

        <!-- Order Summary Details Card -->
        <div class="account-card-container mb-8">
            <div class="flex items-center justify-between mb-6 border-b border-slate-800 pb-4">
                <h3 class="text-lg font-serif font-bold text-white">Order Details</h3>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                    Confirmed
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Customer Name</span>
                    <span class="text-sm font-semibold text-white block truncate">{{ $order->customer_name }}</span>
                </div>

                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Fulfillment Type</span>
                    <span class="text-sm font-bold uppercase block text-global-primary">
                        @if($order->order_type === 'takeout')
                            Takeout / Pickup
                        @elseif($order->order_type === 'dine_in')
                            Dine-In
                        @else
                            Delivery
                        @endif
                    </span>
                </div>

                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Total Amount Paid</span>
                    <span class="text-lg font-extrabold text-white">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Order Status & Courier Tracking -->
            <div class="border-t border-slate-800 pt-4 mt-2">
                <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-2">Order Status</span>
                
                @if(!empty($order->tracking_url))
                    <div class="flex items-center justify-between bg-slate-950/60 p-4 rounded-xl border border-slate-800">
                        <span class="text-xs text-emerald-400 font-bold uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Driver En Route
                        </span>
                        <a href="{{ $order->tracking_url }}" target="_blank" class="text-xs font-semibold transition text-global-primary hover:text-white">
                            Track Courier &rarr;
                        </a>
                    </div>
                @else
                    <div class="bg-slate-950/60 p-4 rounded-xl border border-slate-800 text-xs font-semibold text-slate-300">
                        @if($order->order_type === 'takeout')
                            Order Sent to Kitchen (Preparing for Pickup)
                        @elseif($order->order_type === 'dine_in')
                            Order Received (Preparing Table)
                        @else
                            Order Received (In Kitchen)
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="inline-block bg-slate-950 text-slate-300 border border-slate-800 hover:border-slate-700 font-bold px-8 py-3 rounded-xl text-xs transition">
                    Sign In
                </a>
            @else
                <a href="{{ route('account.orders') }}" class="inline-block bg-slate-950 text-slate-300 border border-slate-800 hover:border-slate-700 font-bold px-8 py-3 rounded-xl text-xs transition">
                    View Account Orders
                </a>
            @endguest

            <a href="/#menu" class="inline-block custom-dynamic-btn font-bold px-8 py-3 rounded-xl text-xs uppercase tracking-wider transition">
                Order More Food
            </a>
        </div>

    </div>
</div>
@endsection