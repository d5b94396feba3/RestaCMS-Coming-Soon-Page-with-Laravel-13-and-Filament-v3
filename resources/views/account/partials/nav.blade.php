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

    .account-avatar-circle {
        width: 3.5rem !important;
        height: 3.5rem !important;
        min-width: 3.5rem !important;
        min-height: 3.5rem !important;
        flex-shrink: 0 !important;
        border-radius: 9999px !important;
        background-color: #020617 !important;
        border: 1px solid #1e293b !important;
        font-family: ui-serif, Georgia, Cambria, serif !important;
        font-weight: 800 !important;
        font-size: 1.25rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #ffffff !important;
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.6) !important;
    }

    .account-user-meta {
        font-size: 0.75rem !important;
        color: #94a3b8 !important;
        margin-top: 0.25rem !important;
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

    .account-input-field {
        width: 100% !important;
        background-color: #020617 !important;
        border: 1px solid #1e293b !important;   
        border-radius: 0.75rem !important;     
        padding: 0.75rem !important;           
        font-size: 0.75rem !important;         
        color: #ffffff !important;
        outline: none !important;
    }
    
    .account-input-field:focus {
        border-color: var(--global-brand-primary) !important;
    }
    
    .account-contaier {
        padding-top: 50px;
    }
</style>

<div class="account-card-container mb-8 flex flex-col md:flex-row items-center justify-between gap-4 max-w-6xl mx-auto w-full">
    <div class="flex items-center gap-4 order-detail">
        <div class="account-avatar-circle">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="text-center md:text-left">
            <h1 class="text-xl font-serif font-bold text-white leading-tight">{{ $user->name }}</h1>
            <p class="account-user-meta">@<span>{{ $user->username }}</span> &bull; <span>{{ $user->email }}</span></p>
        </div>
    </div>

    <div class="flex items-center gap-2 flex-wrap justify-center md:justify-end">
        <a href="{{ route('account.dashboard') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition border {{ Route::is('account.dashboard') ? 'btn-global-primary border-transparent' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700' }}">
            Overview
        </a>
        <a href="{{ route('account.orders') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition border {{ Route::is('account.orders*') ? 'btn-global-primary border-transparent' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700' }}">
            My Orders
        </a>
        <a href="{{ route('account.profile') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition border {{ Route::is('account.profile') ? 'btn-global-primary border-transparent' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700' }}">
            Profile Settings
        </a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-500/10 border border-rose-500/30 text-rose-400 hover:bg-rose-500/20 transition">
                Sign Out
            </button>
        </form>
    </div>
</div>