@extends('layouts.app')

@section('content')
<div class="py-12 bg-slate-950 min-h-screen text-slate-100">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @include('account.partials.nav')

        <div class="account-card-container">
            <h3 class="text-lg font-serif font-bold text-white mb-6">Complete Order History</h3>

            @if($orders->isEmpty())
                <div class="text-center py-16 text-slate-500">
                    <p class="text-sm font-medium">No order history recorded for your account.</p>
                </div>
            @else
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-400 uppercase tracking-wider border-b border-slate-800 bg-slate-950/50">
                            <tr>
                                <th class="py-3 px-4">Order #</th>
                                <th class="py-3 px-4">Type / Courier</th>
                                <th class="py-3 px-4">Total</th>
                                <th class="py-3 px-4">Order Status</th>
                                <th class="py-3 px-4">Delivery Status</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4 text-right">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($orders as $ord)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="py-4 px-4 font-bold text-amber-400">{{ $ord->order_number }}</td>
                                    <td class="py-4 px-4 text-slate-300">
                                        <span class="capitalize">{{ str_replace('_', ' ', $ord->order_type) }}</span>
                                        @if($ord->delivery_courier)
                                            <span class="text-[10px] text-slate-500 block uppercase">({{ $ord->delivery_courier }})</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 font-bold text-white">${{ number_format($ord->total_amount, 2) }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $ord->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/10 text-amber-400 border border-amber-500/30' }}">
                                            {{ $ord->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-300 capitalize">
                                        {{ $ord->delivery_status ? str_replace('_', ' ', $ord->delivery_status) : 'N/A' }}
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

                <div class="pt-4 border-t border-slate-800">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection