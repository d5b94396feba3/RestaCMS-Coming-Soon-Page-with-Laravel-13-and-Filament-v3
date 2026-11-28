<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckComingSoonMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Schema::hasTable('settings')) {
            return $next($request);
        }

        // Always allow admin panel, Livewire requests, login/auth routes, system setup, and API webhooks
        if (
            $request->is('admin') ||
            $request->is('admin/*') ||
            $request->is('livewire/*') ||
            $request->is('livewire-*') ||
            $request->is('login') ||
            $request->is('logout') ||
            $request->is('system-setup-run') ||
            $request->is('api/*')
        ) {
            return $next($request);
        }

        $isComingSoonEnabled = filter_var(
            Setting::where('key', 'coming_soon_enabled')->value('value') ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        if (!$isComingSoonEnabled) {
            return $next($request);
        }

        // Allow logged-in users / admins to view the live site normally
        if (Auth::check()) {
            return $next($request);
        }

        // Allow preview mode from Admin Panel header link (?preview=1 persists in session)
        if ($request->boolean('preview')) {
            $request->session()->put('site_preview_bypass', true);
        }

        if ($request->session()->get('site_preview_bypass', false)) {
            return $next($request);
        }

        // Render the dedicated Coming Soon page with HTTP 503 (or 200 if preferred)
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return response()->view('coming-soon', [
            'settings' => $settings,
        ], 503);
    }
}