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
        background-color: #0f172a !important; /* bg-slate-900 */
        border: 1px solid #1e293b !important;   /* border-slate-800 */
        border-radius: 1rem !important;        /* rounded-2xl */
        padding: 2rem !important;               /* p-8 */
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

    .account-input-field {
        width: 100% !important;
        background-color: #020617 !important; /* bg-slate-950 */
        border: 1px solid #1e293b !important;   /* border-slate-800 */
        border-radius: 0.75rem !important;     /* rounded-xl */
        padding: 0.75rem !important;            /* p-3 */
        padding-right: 2.75rem !important;
        font-size: 0.875rem !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .account-input-field:focus {
        border-color: var(--global-brand-primary) !important;
    }

    /* Suppress browser native password reveal icons */
    input::-ms-reveal,
    input::-ms-clear,
    input::-webkit-contacts-auto-fill-button,
    input::-webkit-credentials-auto-fill-button {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }
</style>

<div class="py-16 bg-slate-950 min-h-screen text-slate-100 flex flex-col items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <div class="account-card-container space-y-6">
            <div class="text-center">
                <h2 class="text-2xl font-serif font-bold text-white">Create Account</h2>
                <p class="text-xs text-slate-400 mt-1">Sign up to manage your orders & profile</p>
            </div>

            @if($errors->any())
                <div class="p-3 bg-rose-950/60 border border-rose-500/40 text-rose-400 rounded-xl text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <p>&bull; {{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe" class="account-input-field">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@domain.com" class="account-input-field">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="(555) 000-0000" class="account-input-field">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Password *</label>
                    <div class="relative flex items-center" x-data="{ showPassword: false }">
                        <input :type="showPassword ? 'text' : 'password'" name="password" required class="account-input-field">
                        
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                            <!-- Eye Open Icon (Visible when password is hidden) -->
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>

                            <!-- Eye Closed / Slash Icon (Visible when password is shown) -->
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Confirm Password *</label>
                    <div class="relative flex items-center" x-data="{ showConfirmPassword: false }">
                        <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required class="account-input-field">
                        
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                            <!-- Eye Open Icon (Visible when password is hidden) -->
                            <svg x-show="!showConfirmPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>

                            <!-- Eye Closed / Slash Icon (Visible when password is shown) -->
                            <svg x-show="showConfirmPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full btn-global-primary font-bold py-3.5 px-6 rounded-full text-xs uppercase tracking-wider transition shadow-lg mt-2">
                    Register Account
                </button>
            </form>

            <div class="pt-4 border-t border-slate-800 text-center text-xs text-slate-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-amber-400 font-bold hover:underline">Sign In</a>
            </div>
        </div>

    </div>
</div>
@endsection