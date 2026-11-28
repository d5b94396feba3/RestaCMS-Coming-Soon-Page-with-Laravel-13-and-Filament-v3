<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\PageResource; 
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->login(Login::class)
        ->userMenuItems([
            'profile' => MenuItem::make()
                ->label('My Profile & Password')
                ->url(fn (): string => \App\Filament\Pages\EditProfile::getUrl()),
        ])
        ->brandName(function () {
            if (Schema::hasTable('settings')) {
                return \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'Restaurant';
            }
            return 'Restaurant';
        })
        ->brandLogo(function () {
            $siteName = 'Restaurant';$logoUrl = asset('images/default-logo.svg');

            if (Schema::hasTable('settings')) {
                $settingName = \App\Models\Setting::where('key', 'site_name')->value('value');
                if (!empty($settingName)) {
                    $siteName =$settingName;
                }

                $settingLogo = \App\Models\Setting::where('key', 'logo_image')->value('value');
                if (!empty($settingLogo)) {
                    $logoUrl = Str::startsWith($settingLogo, 'http')
                        ? $settingLogo
                        : asset('storage/' . $settingLogo);
                }
            }

            return new HtmlString('
                <div style="display: flex; align-items: center; gap: 12px;">
                    <img src="' . e($logoUrl) . '" alt="Logo" style="height: 40px; width: auto; object-fit: contain;">
                    <div style="display: flex; flex-direction: column; text-align: left; line-height: 1.2;">
                        <span style="font-weight: 700; font-size: 16px; letter-spacing: -0.01em; color: currentColor;">' . e($siteName) . '</span>
                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                            <span style="font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; color: #f59e0b;">Admin Panel</span>
                            <span style="font-size: 9px; font-weight: 700; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; padding: 1px 5px; border-radius: 4px; background-color: #f59e0b; color: #000000; border: 1px solid #d97706; line-height: 1;">v1.2.5</span>
                        </div>
                    </div>
                </div>
            ');
        })
        ->brandLogoHeight('3.25rem')
        ->favicon(function () {
            if (Schema::hasTable('settings')) {
                $settingFavicon = \App\Models\Setting::where('key', 'favicon')->value('value');
                if (!empty($settingFavicon)) {
                    return Str::startsWith($settingFavicon, 'http')
                        ? $settingFavicon
                        : asset('storage/' . $settingFavicon);
                }
            }
            return asset('favicon.ico');
        })
        ->sidebarCollapsibleOnDesktop()
        ->renderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            fn (): string => Blade::render('
                <div class="flex items-center gap-x-2 mr-3">
                    <x-filament::button
                        type="button"
                        color="gray"
                        outlined
                        size="sm"
                        icon="heroicon-m-arrow-path"
                        id="header-run-system-setup-btn"
                        onclick="runHeaderSystemSetup(this)"
                    >
                        Clear Cache & Sync
                    </x-filament::button>

                    <x-filament::button
                        tag="a"
                        :href="url(\'/?preview=1\')"
                        target="_blank"
                        rel="noopener noreferrer"
                        color="gray"
                        outlined
                        size="sm"
                        icon="heroicon-m-arrow-top-right-on-square"
                    >
                        Launch Website
                    </x-filament::button>
                </div>

                <script>
                    function runHeaderSystemSetup(btn) {
                        if (btn.dataset.running === "1") return;
                        btn.dataset.running = "1";
                        btn.disabled = true;

                        const labelEl = btn.querySelector(".fi-btn-label");
                        const originalText = labelEl ? labelEl.textContent : "Clear Cache & Sync";
                        if (labelEl) labelEl.textContent = "Syncing...";

                        fetch(@js(url(\'/system-setup-run\')), {
                            method: "GET",
                            credentials: "same-origin",
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json"
                            }
                        })
                        .then(async (response) => {
                            const data = await response.json().catch(() => ({}));
                            if (!response.ok) {
                                throw new Error(data.message || "System sync failed.");
                            }

                            btn.dataset.running = "0";
                            btn.disabled = false;
                            if (labelEl) labelEl.textContent = originalText;

                            window.dispatchEvent(new CustomEvent("notificationSent", {
                                detail: {
                                    notification: {
                                        id: "setup-" + Date.now(),
                                        title: "System Repaired & Cache Cleared!",
                                        body: "Application cache, config, routes, views, migrations, and storage symlinks were safely refreshed.",
                                        status: "success",
                                        duration: 5000
                                    }
                                }
                            }));
                        })
                        .catch((error) => {
                            btn.dataset.running = "0";
                            btn.disabled = false;
                            if (labelEl) labelEl.textContent = originalText;

                            window.dispatchEvent(new CustomEvent("notificationSent", {
                                detail: {
                                    notification: {
                                        id: "setup-err-" + Date.now(),
                                        title: "System Sync Error",
                                        body: error.message,
                                        status: "danger",
                                        duration: 6000
                                    }
                                }
                            }));
                        });
                    }
                </script>
            ')
        )
            ->navigationGroups([
                NavigationGroup::make('Order Fulfillment')->icon('heroicon-o-clipboard-document-list'),
                NavigationGroup::make('Menu Management')->icon('heroicon-o-book-open'),
                NavigationGroup::make('Pages')->icon('heroicon-o-document-text'),
                NavigationGroup::make('Appearance')->icon('heroicon-o-paint-brush'),
                NavigationGroup::make('Feedback & Reviews')->icon('heroicon-o-chat-bubble-bottom-center-text'),
                NavigationGroup::make('Settings')->icon('heroicon-o-cog-6-tooth'),
                NavigationGroup::make('Account Management')->icon('heroicon-o-user-group'),
            ])
            ->navigationItems([
                NavigationItem::make('All Pages')
                    ->group('Pages')
                    ->sort(2)
                    ->url(fn (): string => PageResource::getUrl('index'))
                    ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.pages.index') || request()->routeIs('filament.admin.resources.pages.edit')),
    
                NavigationItem::make('Add Page')
                    ->group('Pages')
                    ->sort(3)
                    ->url(fn (): string => PageResource::getUrl('create'))
                    ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.resources.pages.create')),
    
                NavigationItem::make('My Profile & Password')
                    ->url(fn (): string => \App\Filament\Pages\EditProfile::getUrl())
                    ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.pages.edit-profile'))
                    ->icon('heroicon-o-user-circle')
                    ->group('Account Management')
                    ->sort(10),
    
                NavigationItem::make('Sign Out')
                    ->url('javascript:document.querySelector("form[action*=\'logout\']").submit()')
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->group('Account Management')
                    ->sort(99),
            ])
            ->colors([
                'primary' => Color::Amber,
                'gray'    => Color::Stone,
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\DashboardWelcomeWidget::class,
                \App\Filament\Widgets\RestaurantStatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}