@extends('layouts.app')

@section('content')
@php
    $primaryColor = $settings['brand_primary_color'] ?? $settings['site_primary_color'] ?? '#8B0000';
@endphp

<style>
    :root {
        --global-brand-primary: {{ $primaryColor }};
    }

    /* Standardized Card Container Style */
    .account-card-container {
        background-color: #0f172a !important; /* bg-slate-900 */
        border: 1px solid #1e293b !important;   /* border-slate-800 */
        border-radius: 1rem !important;        /* rounded-2xl */
        padding: 1.5rem !important;             /* p-6 */
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
    }

    /* Standardized Buttons & Navigation Highlights */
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
    .order-detail{
        padding-top:10px !important;
    }
</style>

<div class="py-12 bg-slate-950 min-h-screen text-slate-100">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6 flex items-center justify-between order-detail">
            <a href="{{ route('account.orders') }}" class="text-xs text-amber-400 hover:underline font-semibold">&larr; Back to Orders</a>
            <span class="text-xs text-slate-500">Order Placed: {{ $order->created_at->format('F d, Y @ g:i A') }}</span>
        </div>

        <div class="account-card-container space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-800 pb-6">
                <div>
                    <h2 class="text-2xl font-serif font-bold text-amber-400">Order #{{ $order->order_number }}</h2>
                    <p class="text-xs text-slate-400 mt-1 capitalize">Fulfillment: {{ str_replace('_', ' ', $order->order_type) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $order->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30' }}">
                        Status: {{ $order->status }}
                    </span>
                </div>
            </div>

            @if($order->tracking_url || $order->live_tracking_url)
                <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-bold text-amber-300 uppercase tracking-wider">Live Delivery Tracking Available</span>
                        <p class="text-xs text-slate-300">Track your courier live in real-time.</p>
                    </div>
                    <a href="{{ $order->tracking_url ?? $order->live_tracking_url }}" target="_blank" rel="noopener noreferrer" class="custom-dynamic-btn font-bold px-4 py-2 rounded-xl text-xs uppercase tracking-wider shadow-lg">
                        Track Order &rarr;
                    </a>
                </div>
            @endif

            <!-- Order Items List -->
            <div>
                <h4 class="text-xs uppercase tracking-wider font-bold text-slate-400 mb-3">Order Selection Items</h4>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl flex justify-between items-start text-xs">
                            <div>
                                <h5 class="font-bold text-white text-sm">{{ $item->quantity }}x {{ $item->item_name }}</h5>
                                @if(!empty($item->customizations))
                                    @php
                                        $cust = is_string($item->customizations) ? json_decode($item->customizations, true) : $item->customizations;
                                    @endphp
                                    @if(is_array($cust))
                                        <div class="text-[11px] text-slate-400 mt-1 space-y-0.5">
                                            @if(!empty($cust['selectedSize'])) 
                                                <div>Portion Size: <span class="text-amber-400">{{ $cust['selectedSize'] }}</span></div> 
                                            @endif

                                            @if(!empty($cust['includedIngredients']) && is_array($cust['includedIngredients']))
                                                <div>Ingredients: <span class="text-amber-400">{{ implode(', ', $cust['includedIngredients']) }}</span></div>
                                            @endif

                                            @if(!empty($cust['side'])) 
                                                <div>Side Option: <span class="text-amber-400">{{ $cust['side'] }}</span></div> 
                                            @endif

                                            @if(!empty($cust['substitutions']) && is_array($cust['substitutions']))
                                                @foreach($cust['substitutions'] as $groupKey => $subVal)
                                                    @if(!empty($subVal))
                                                        <div>{{ ucfirst($groupKey) }}: <span class="text-amber-400">{{ $subVal }}</span></div>
                                                    @endif
                                                @endforeach
                                            @endif

                                            @if(!empty($cust['addons']) && is_array($cust['addons'])) 
                                                <div>Item Add-ons: <span class="text-amber-400">{{ implode(', ', $cust['addons']) }}</span></div> 
                                            @endif

                                            @if(!empty($cust['toppings'])) 
                                                <div>Toppings & Extras: <span class="text-amber-400">{{ implode(', ', $cust['toppings']) }}</span></div> 
                                            @endif

                                            @if(!empty($cust['instructions'])) 
                                                <div class="italic text-slate-300">Kitchen Notes: {{ $cust['instructions'] }}</div> 
                                            @endif
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <span class="font-extrabold text-amber-400 text-sm">${{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Total Breakdown -->
            <div class="pt-4 border-t border-slate-800 space-y-2 text-xs">
                <div class="flex justify-between text-slate-400">
                    <span>Delivery Fee:</span>
                    <span>${{ number_format($order->delivery_fee, 2) }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-white pt-2 border-t border-slate-800">
                    <span>Total Charged:</span>
                    <span class="text-amber-400">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection