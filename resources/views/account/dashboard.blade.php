@extends('layouts.app')

@section('content')
<div class="py-12 bg-slate-950 min-h-screen text-slate-100">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (session('status'))
            <div style="background-color: #15803d; color: #ffffff; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                {{ session('status') }}
            </div>
        @endif
        @include('account.partials.nav')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="account-card-container text-center md:text-left">
                <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Total Orders</span>
                <span class="text-3xl font-extrabold text-amber-400">{{ $totalOrders }}</span>
            </div>

            <div class="account-card-container text-center md:text-left">
                <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Account Contact</span>
                <span class="text-sm font-semibold text-white block truncate">{{ $user->phone ?? 'No phone added' }}</span>
            </div>

            <div class="account-card-container text-center md:text-left">
                <span class="text-xs uppercase font-bold tracking-wider text-slate-400 block mb-1">Default Address</span>
                <span class="text-xs text-slate-300 block truncate">{{ $user->address ?? 'No address saved' }}</span>
            </div>
        </div>

        <div class="account-card-container">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-serif font-bold text-white">Recent Orders</h3>
                <a href="{{ route('account.orders') }}" class="text-xs text-amber-400 hover:underline font-semibold">View All &rarr;</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="text-center py-12 text-slate-500">
                    <p class="text-sm font-medium">You haven't placed any culinary orders yet.</p>
                    <a href="/#menu" class="inline-block mt-4 custom-dynamic-btn font-bold px-6 py-2.5 rounded-full text-xs uppercase tracking-wider transition">
                        Explore Menu
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-400 uppercase tracking-wider border-b border-slate-800 bg-slate-950/50">
                            <tr>
                                <th class="py-3 px-4">Order #</th>
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($recentOrders as $ord)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-4 px-4 font-bold text-amber-400">{{ $ord->order_number }}</td>
                                    <td class="py-4 px-4 capitalize text-slate-300">{{ str_replace('_', ' ', $ord->order_type) }}</td>
                                    <td class="py-4 px-4 font-bold text-white">${{ number_format($ord->total_amount, 2) }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $ord->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30' }}">
                                            {{ $ord->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-400">{{ $ord->created_at->format('M d, Y g:i A') }}</td>
                                    <td class="py-4 px-4 text-right">
                                        <a href="{{ route('account.orders.detail', $ord->order_number) }}" class="text-amber-400 hover:text-white font-semibold transition">
                                            View &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection