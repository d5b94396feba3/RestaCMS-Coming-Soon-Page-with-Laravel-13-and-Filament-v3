@extends('layouts.app')

@section('content')
<style>
    .account-input-field {
        padding-right: 2.75rem !important;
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

<div class="py-12 bg-slate-950 min-h-screen text-slate-100">

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @include('account.partials.nav')

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-950/60 border border-emerald-500/40 text-emerald-400 rounded-xl text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('status'))
            <div class="mb-6 p-4 bg-amber-950/60 border border-amber-500/40 text-amber-400 rounded-xl text-xs font-semibold">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('account.profile.update') }}" method="POST" class="account-card-container space-y-6">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-serif font-bold text-white pb-4 border-b border-slate-800">Update Profile Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="account-input-field">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Username *</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="account-input-field">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300">Email Address *</label>
                        @if($user->hasVerifiedEmail())
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-400 bg-emerald-950/60 px-2 py-0.5 rounded-full border border-emerald-500/30">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                Verified
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-400 bg-amber-950/60 px-2 py-0.5 rounded-full border border-amber-500/30">
                                Unverified
                            </span>
                        @endif
                    </div>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="account-input-field">
                    
                    @if(!$user->hasVerifiedEmail())
                        <div class="mt-2 p-3 bg-amber-950/30 border border-amber-500/20 rounded-lg flex items-center justify-between gap-2">
                            <span class="text-xs text-amber-200/80">Your email is not verified yet.</span>
                            <button type="submit" form="resend-verification-form" class="text-xs font-bold text-amber-400 hover:text-amber-300 underline whitespace-nowrap bg-transparent border-none p-0 cursor-pointer">
                                Resend Email
                            </button>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. (555) 019-2834" class="account-input-field">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Default Delivery Address</label>
                <textarea name="address" rows="2" placeholder="Street, Apt/Suite, City, State, Zip" class="account-input-field">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="pt-6 border-t border-slate-800 space-y-4">
                <h4 class="text-xs uppercase tracking-wider font-bold text-amber-400">Change Password (Optional)</h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Current Password</label>
                        <div class="relative flex items-center" x-data="{ showCurrentPassword: false }">
                            <input :type="showCurrentPassword ? 'text' : 'password'" name="current_password" class="account-input-field">
                            
                            <button type="button" @click="showCurrentPassword = !showCurrentPassword" class="absolute right-3 text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                                <svg x-show="!showCurrentPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg x-show="showCurrentPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">New Password</label>
                        <div class="relative flex items-center" x-data="{ showNewPassword: false }">
                            <input :type="showNewPassword ? 'text' : 'password'" name="new_password" class="account-input-field">
                            
                            <button type="button" @click="showNewPassword = !showNewPassword" class="absolute right-3 text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                                <svg x-show="!showNewPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg x-show="showNewPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-300 mb-1">Confirm New Password</label>
                        <div class="relative flex items-center" x-data="{ showConfirmPassword: false }">
                            <input :type="showConfirmPassword ? 'text' : 'password'" name="new_password_confirmation" class="account-input-field">
                            
                            <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 text-slate-400 hover:text-slate-200 transition-colors focus:outline-none">
                                <svg x-show="!showConfirmPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg x-show="showConfirmPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" x-cloak>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.243 4.243L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-global-primary font-bold py-3.5 px-8 rounded-full text-xs uppercase tracking-wider transition shadow-lg">
                Save Profile Changes
            </button>
        </form>

        {{-- Separate hidden form for resending verification link --}}
        <form id="resend-verification-form" action="{{ route('verification.send') }}" method="POST" class="hidden">
            @csrf
        </form>

    </div>
</div>
@endsection