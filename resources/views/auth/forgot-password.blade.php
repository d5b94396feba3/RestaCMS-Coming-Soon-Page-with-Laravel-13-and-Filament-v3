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
        padding: 2rem !important;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
    }

    .btn-global-primary {
        background-color: var(--global-brand-primary) !important;
        color: #ffffff !important;
    }

    .account-input-field {
        width: 100% !important;
        background-color: #020617 !important;
        border: 1px solid #1e293b !important;
        border-radius: 0.75rem !important;
        padding: 0.75rem !important;
        font-size: 0.875rem !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .account-input-field:focus {
        border-color: var(--global-brand-primary) !important;
    }
</style>

<div class="py-16 bg-slate-950 min-h-screen text-slate-100 flex flex-col items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <div class="account-card-container space-y-6">
            <div class="text-center">
                <h2 class="text-2xl font-serif font-bold text-white">Reset Password</h2>
                <p class="text-xs text-slate-400 mt-1">Enter your registered email to receive a password reset link</p>
            </div>

            @if (session('status'))
                <div class="p-3 bg-emerald-950/60 border border-emerald-500/40 text-emerald-400 rounded-xl text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 bg-rose-950/60 border border-rose-500/40 text-rose-400 rounded-xl text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <p>&bull; {{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="account-input-field" placeholder="yourname@domain.com">
                </div>

                <button type="submit" class="w-full btn-global-primary font-bold py-3.5 px-6 rounded-full text-xs uppercase tracking-wider transition shadow-lg mt-2">
                    Send Password Reset Link
                </button>
            </form>

            <div class="pt-4 border-t border-slate-800 text-center text-xs text-slate-400">
                Remembered your password? 
                <a href="{{ route('login') }}" class="text-amber-400 font-bold hover:underline">Back to Sign In</a>
            </div>
        </div>

    </div>
</div>
@endsection