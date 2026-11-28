<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;

class ManageSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Website Settings';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-settings';

    protected static ?string $title = 'Website Settings';
    
    protected static ?string $slug = 'website-settings';

    public function getSubheading(): ?string
    {
        return 'Manage restaurant branding, theme colors, payment gateways, delivery logistics, and system maintenance.';
    }

    public ?array $data = [];
    public ?string $activeTab = 'branding';

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // Default Branding Color Fallbacks
        $settings['brand_primary_color'] = $settings['brand_primary_color'] ?? '#ea580c';
        $settings['announcement_bg_color'] = $settings['announcement_bg_color'] ?? '#7f1d1d';
        $settings['global_font'] = $settings['global_font'] ?? 'Inter';
        $settings['enable_auto_account_creation'] = filter_var($settings['enable_auto_account_creation'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['enable_customer_registration'] = filter_var($settings['enable_customer_registration'] ?? true, FILTER_VALIDATE_BOOLEAN);
        
        // Notification & Alert Defaults
        $settings['enable_admin_order_alerts'] = filter_var($settings['enable_admin_order_alerts'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['enable_customer_order_confirmation_email'] = filter_var($settings['enable_customer_order_confirmation_email'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $settings['enable_customer_delivery_tracking_email'] = filter_var($settings['enable_customer_delivery_tracking_email'] ?? true, FILTER_VALIDATE_BOOLEAN);

        $settings['coming_soon_enabled'] = filter_var($settings['coming_soon_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);

        // FIX: Decode JSON string into array for TagsInput component
        if (isset($settings['admin_alert_emails'])) {
            if (is_string($settings['admin_alert_emails'])) {
                $decoded = json_decode($settings['admin_alert_emails'], true);
                $settings['admin_alert_emails'] = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $settings['admin_alert_emails'])));
            }
        } else {
            $settings['admin_alert_emails'] = [];
        }

        // Logo Sizing Defaults
        $settings['logo_height_desktop'] = $settings['logo_height_desktop'] ?? '4.5';
        $settings['logo_height_mobile'] = $settings['logo_height_mobile'] ?? '3.5';

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->activeTab(fn () => match ($this->activeTab) {
                        'gateways'      => 2,
                        'delivery'      => 3,
                        'notifications' => 4,
                        'system'        => 5,
                        default         => 1,
                    })
                    ->tabs([
                        // TAB 1: GENERAL & BRANDING
                        Forms\Components\Tabs\Tab::make('General & Branding')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\Section::make('Site Identity & Logos')
                                    ->description('Configure restaurant names, header/footer logos, and browser favicons.')
                                    ->icon('heroicon-o-sparkles')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\TextInput::make('site_name')
                                            ->label('Restaurant Name')
                                            ->placeholder('FLAVOR HARBOR')
                                            ->helperText('Renders in header logo fallback, footer copyright, and browser title bar.')
                                            ->required(),

                                        Forms\Components\TextInput::make('site_tagline')
                                            ->label('Header Tagline / Subtext')
                                            ->placeholder('Fine Dining & Kitchen')
                                            ->helperText('Displayed alongside or directly under the main restaurant logo in the header.'),

                                        Forms\Components\FileUpload::make('logo_image')
                                            ->label('Website Header & Footer Logo')
                                            ->image()
                                            ->directory('settings')
                                            ->helperText('Recommended: PNG or SVG with transparent background, 250×80 px to 500×160 px (max 1MB).'),

                                        Forms\Components\FileUpload::make('favicon')
                                            ->label('Browser Favicon (.ico / .png)')
                                            ->image()
                                            ->directory('settings')
                                            ->helperText('Recommended: 32 x 32 px or 64 x 64 px (PNG or ICO, max 100KB).'),
                                            
                                        Forms\Components\Fieldset::make('Logo Sizing Controls')
                                            ->schema([
                                                Forms\Components\TextInput::make('logo_height_desktop')
                                                    ->label('Desktop Logo Height (rem)')
                                                    ->numeric()
                                                    ->step('0.1')
                                                    ->default('4.5')
                                                    ->placeholder('4.5')
                                                    ->helperText('Adjust how big the logo appears on computers. (Default: 4.5. Increase to make it larger)'),
                                                    
                                                Forms\Components\TextInput::make('logo_height_mobile')
                                                    ->label('Mobile Logo Height (rem)')
                                                    ->numeric()
                                                    ->step('0.1')
                                                    ->default('3.5')
                                                    ->placeholder('3.5')
                                                    ->helperText('Adjust how big the logo appears on phones. (Default: 3.5. Increase to make it larger)'),
                                            ])->columns(2),
                                    ])->columns(2),

                                Forms\Components\Section::make('Customer Account & Access Controls')
                                    ->description('Manage public user registration behavior and automated account creation during guest checkout.')
                                    ->icon('heroicon-o-user-group')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Toggle::make('enable_customer_registration')
                                            ->label('Enable Public Customer Registration')
                                            ->default(true)
                                            ->helperText('When disabled, hides registration links across the website and blocks access to the registration route.'),

                                        Forms\Components\Toggle::make('enable_auto_account_creation')
                                            ->label('Enable Customer Account Creation on Checkout')
                                            ->default(true)
                                            ->helperText('When enabled, automatically creates an express customer account for guest emails during checkout and sends login credentials.'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Global Theme Colors & Typography')
                                    ->description('Customize global website typography, colors, button accents, and announcement bar tones.')
                                    ->icon('heroicon-o-swatch')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Select::make('global_font')
                                            ->label('Global Website Font')
                                            ->options([
                                                'Standard Sans-Serif (Web-Safe)' => [
                                                    'Arial' => 'Arial (Universal Standard)',
                                                    'Helvetica' => 'Helvetica (Clean Modern)',
                                                    'Verdana' => 'Verdana (High Screen Readability)',
                                                    'Trebuchet MS' => 'Trebuchet MS (Humanist Sans)',
                                                    'Tahoma' => 'Tahoma (Compact Sans)',
                                                    'Gill Sans' => 'Gill Sans (Classic Humanist)',
                                                ],
                                                'Standard Serif (Web-Safe)' => [
                                                    'Georgia' => 'Georgia (Elegant Digital Serif)',
                                                    'Times New Roman' => 'Times New Roman (Traditional Serif)',
                                                    'Garamond' => 'Garamond (Classic Literary Serif)',
                                                    'Palatino' => 'Palatino (Humanist Serif)',
                                                    'Didot' => 'Didot (Luxury Fashion Serif)',
                                                ],
                                                'Monospace & Display (Web-Safe)' => [
                                                    'Courier New' => 'Courier New (Standard Monospace)',
                                                    'Impact' => 'Impact (Bold Headline)',
                                                ],
                                                'Google Fonts (Popular & Modern)' => [
                                                    'Inter' => 'Inter (Modern UI Sans)',
                                                    'Poppins' => 'Poppins (Geometric Friendly)',
                                                    'Playfair Display' => 'Playfair Display (Luxury Serif)',
                                                    'Plus Jakarta Sans' => 'Plus Jakarta Sans (Clean Modern)',
                                                    'Roboto' => 'Roboto (Versatile Sans)',
                                                    'Open Sans' => 'Open Sans (Neutral Sans)',
                                                    'Lato' => 'Lato (Warm Corporate)',
                                                    'Montserrat' => 'Montserrat (Geometric Display)',
                                                    'Merriweather' => 'Merriweather (Readability Serif)',
                                                    'Cinzel' => 'Cinzel (Fine Dining Serif)',
                                                    'Outfit' => 'Outfit (Contemporary Minimal)',
                                                ],
                                            ])
                                            ->searchable()
                                            ->default('Inter')
                                            ->required()
                                            ->helperText('Applies font family globally across all front-end pages.')
                                            ->columnSpanFull(),

                                        Forms\Components\ColorPicker::make('brand_primary_color')
                                            ->label('Primary Button & Accent Color')
                                            ->helperText('Used for primary buttons, active tabs, and accent highlights.')
                                            ->required(),

                                        Forms\Components\ColorPicker::make('announcement_bg_color')
                                            ->label('Top Announcement Bar Background')
                                            ->helperText('Match this to the primary brand accent tone of your restaurant.')
                                            ->required(),
                                    ])->columns(2),
                            ]),

                        // TAB 2: PAYMENT GATEWAYS
                        Forms\Components\Tabs\Tab::make('Payment Gateways')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Forms\Components\Select::make('selected_payment_gateway')
                                    ->label('Select Payment Gateway to Configure')
                                    ->options([
                                        'stripe'       => 'Stripe Payment Gateway',
                                        'square'       => 'Square Payment Gateway',
                                        'clover'       => 'Clover Payment Gateway',
                                        'authorizenet' => 'Authorize.Net Payment Gateway',
                                        'paypal'       => 'PayPal Payment Gateway',
                                        'cod'          => 'Pay on Delivery / Cash',
                                    ])
                                    ->default('stripe')
                                    ->live()
                                    ->hint(new HtmlString('<span wire:loading wire:target="data.selected_payment_gateway" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Loading gateway configuration...</span>')),

                                // STRIPE PAYMENT SETTINGS
                                Forms\Components\Section::make('Stripe Payment Gateway')
                                    ->description('Configure Stripe Elements credit card processing and environment keys.')
                                    ->icon('heroicon-o-currency-dollar')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'stripe')
                                    ->schema([
                                        Forms\Components\Toggle::make('stripe_enabled')
                                            ->label('Enable Stripe Gateway')
                                            ->default(false)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.stripe_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('stripe_environment')
                                            ->label('Stripe Operating Mode')
                                            ->options([
                                                'test' => 'Sandbox / Test Mode',
                                                'live' => 'Live Production Mode',
                                            ])
                                            ->default('test')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Test Mode Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('stripe_test_publishable_key')
                                                    ->label('Test Publishable Key (pk_test_...)')
                                                    ->placeholder('pk_test_51...'),

                                                Forms\Components\TextInput::make('stripe_test_secret_key')
                                                    ->label('Test Secret Key (sk_test_...)')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('sk_test_51...'),
                                            ])->columns(2),

                                        Forms\Components\Fieldset::make('Live Production Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('stripe_live_publishable_key')
                                                    ->label('Live Publishable Key (pk_live_...)')
                                                    ->placeholder('pk_live_51...'),

                                                Forms\Components\TextInput::make('stripe_live_secret_key')
                                                    ->label('Live Secret Key (sk_live_...)')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('sk_live_51...'),
                                            ])->columns(2),
                                    ]),

                                // SQUARE PAYMENT SETTINGS
                                Forms\Components\Section::make('Square Payment Gateway')
                                    ->description('Configure Square Web Payments SDK credentials and environment keys.')
                                    ->icon('heroicon-o-building-storefront')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'square')
                                    ->schema([
                                        Forms\Components\Toggle::make('square_enabled')
                                            ->label('Enable Square Gateway')
                                            ->default(false)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.square_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('square_environment')
                                            ->label('Square Operating Mode')
                                            ->options([
                                                'sandbox' => 'Sandbox / Test Mode',
                                                'production' => 'Live Production Mode',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Square API Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('square_application_id')
                                                    ->label('Square Application ID')
                                                    ->placeholder('sq0idp-...'),

                                                Forms\Components\TextInput::make('square_location_id')
                                                    ->label('Square Location ID')
                                                    ->placeholder('L...'),

                                                Forms\Components\TextInput::make('square_access_token')
                                                    ->label('Square Access Token')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('EAAA...'),
                                            ])->columns(3),
                                    ]),

                                // CLOVER PAYMENT SETTINGS
                                Forms\Components\Section::make('Clover Payment Gateway')
                                    ->description('Configure Clover Hosted iframe SDK credentials and API keys.')
                                    ->icon('heroicon-o-shopping-bag')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'clover')
                                    ->schema([
                                        Forms\Components\Toggle::make('clover_enabled')
                                            ->label('Enable Clover Gateway')
                                            ->default(false)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.clover_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('clover_environment')
                                            ->label('Clover Operating Mode')
                                            ->options([
                                                'sandbox' => 'Sandbox / Test Mode',
                                                'production' => 'Live Production Mode',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Clover API Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('clover_merchant_id')
                                                    ->label('Clover Merchant ID (mId)')
                                                    ->placeholder('12A3B456789C1'),

                                                Forms\Components\TextInput::make('clover_pakms_api_key')
                                                    ->label('Public API Key (PAKMS Token)')
                                                    ->placeholder('12a3b456789c12345d67891234e56f78'),

                                                Forms\Components\TextInput::make('clover_private_api_token')
                                                    ->label('Private API Token (OAuth Bearer)')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('0e1a2b3c-4d5e-6f7a...'),
                                            ])->columns(3),
                                    ]),

                                // AUTHORIZE.NET PAYMENT SETTINGS
                                Forms\Components\Section::make('Authorize.Net Payment Gateway')
                                    ->description('Configure Authorize.Net Accept.js credit card processing credentials.')
                                    ->icon('heroicon-o-shield-check')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'authorizenet')
                                    ->schema([
                                        Forms\Components\Toggle::make('authorizenet_enabled')
                                            ->label('Enable Authorize.Net Gateway')
                                            ->default(false)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.authorizenet_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('authorizenet_environment')
                                            ->label('Authorize.Net Operating Mode')
                                            ->options([
                                                'sandbox' => 'Sandbox / Test Mode',
                                                'production' => 'Live Production Mode',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Authorize.Net Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('authorizenet_api_login_id')
                                                    ->label('API Login ID')
                                                    ->placeholder('5KP9u...'),

                                                Forms\Components\TextInput::make('authorizenet_transaction_key')
                                                    ->label('Transaction Key')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('4875...'),

                                                Forms\Components\TextInput::make('authorizenet_public_client_key')
                                                    ->label('Public Client Key (Accept.js)')
                                                    ->placeholder('5FC...'),
                                            ])->columns(3),
                                    ]),

                                // PAYPAL PAYMENT SETTINGS
                                Forms\Components\Section::make('PayPal Payment Gateway')
                                    ->description('Configure PayPal Orders v2 REST API credentials.')
                                    ->icon('heroicon-o-wallet')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'paypal')
                                    ->schema([
                                        Forms\Components\Toggle::make('paypal_enabled')
                                            ->label('Enable PayPal Gateway')
                                            ->default(false)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.paypal_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('paypal_environment')
                                            ->label('PayPal Operating Mode')
                                            ->options([
                                                'sandbox' => 'Sandbox / Test Mode',
                                                'production' => 'Live Production Mode',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('PayPal API Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('paypal_client_id')
                                                    ->label('PayPal Client ID')
                                                    ->placeholder('A...'),

                                                Forms\Components\TextInput::make('paypal_client_secret')
                                                    ->label('PayPal Client Secret')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('E...'),
                                            ])->columns(2),
                                    ]),

                                // CASH / PAY AT RESTAURANT
                                Forms\Components\Section::make('Pay on Delivery / Cash')
                                    ->description('Allow customers to pay in person upon delivery or pickup.')
                                    ->icon('heroicon-o-banknotes')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_payment_gateway') === 'cod')
                                    ->schema([
                                        Forms\Components\Toggle::make('cod_enabled')
                                            ->label('Enable Cash / Pay on Delivery Option')
                                            ->default(true)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.cod_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),
                                    ]),
                            ]),

                        // TAB 3: DELIVERY & LOGISTICS
                        Forms\Components\Tabs\Tab::make('Delivery & Logistics')
                            ->icon('heroicon-o-truck')
                            ->schema([
                                Forms\Components\Section::make('Store Pickup Location Details')
                                    ->description('Physical store address and phone number sent to DoorDash / Uber API for courier pickups.')
                                    ->icon('heroicon-o-map-pin')
                                    ->schema([
                                        Forms\Components\TextInput::make('store_pickup_street')
                                            ->label('Pickup Street Address')
                                            ->placeholder('901 Market St')
                                            ->required(),

                                        Forms\Components\TextInput::make('store_pickup_city')
                                            ->label('City')
                                            ->placeholder('San Francisco')
                                            ->required(),

                                        Forms\Components\TextInput::make('store_pickup_state')
                                            ->label('State / Province')
                                            ->placeholder('CA')
                                            ->required(),

                                        Forms\Components\TextInput::make('store_pickup_zip')
                                            ->label('Zip / Postal Code')
                                            ->placeholder('94103')
                                            ->required(),

                                        Forms\Components\TextInput::make('store_pickup_country')
                                            ->label('Country Code (ISO)')
                                            ->placeholder('US')
                                            ->default('US')
                                            ->maxLength(2)
                                            ->required(),

                                        Forms\Components\TextInput::make('store_pickup_phone')
                                            ->label('Store Phone Number (E.164 Format)')
                                            ->placeholder('+16505555555')
                                            ->tel()
                                            ->default('+16505555555')
                                            ->helperText('Used by Uber/DoorDash couriers during pickup dispatch.')
                                            ->required()
                                            ->columnSpan(2),
                                    ])->columns(5),

                                Forms\Components\Select::make('selected_delivery_courier')
                                    ->label('Select Courier Service / Dispatch API')
                                    ->options([
                                        'doordash' => 'DoorDash Drive API (On-Demand Dasher Dispatch)',
                                        'uber'     => 'Uber Direct Courier API',
                                        'self'     => 'In-House Delivery Drivers (Self Fulfillment)',
                                    ])
                                    ->default('doordash')
                                    ->live()
                                    ->hint(new HtmlString('<span wire:loading wire:target="data.selected_delivery_courier" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Loading courier options...</span>')),

                                // DOORDASH DRIVE DISPATCH SETTINGS
                                Forms\Components\Section::make('DoorDash Drive API Dispatch')
                                    ->description('Configure white-label DoorDash Drive API for automated driver pickup and tracking.')
                                    ->icon('heroicon-o-paper-airplane')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_delivery_courier') === 'doordash')
                                    ->schema([
                                        Forms\Components\Toggle::make('doordash_enabled')
                                            ->label('Enable DoorDash Drive Service')
                                            ->default(true)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.doordash_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('doordash_drive_environment')
                                            ->label('DoorDash Operating Mode')
                                            ->options([
                                                'sandbox' => 'Sandbox / Test Mode (Developer API)',
                                                'production' => 'Live Production Mode (Real Dashers)',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Sandbox / Test Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('doordash_test_developer_id')
                                                    ->label('Test Developer ID (UUID)')
                                                    ->placeholder('0e1a2b3c-4d5e-6f7a...'),

                                                Forms\Components\TextInput::make('doordash_test_key_id')
                                                    ->label('Test Key ID (UUID)')
                                                    ->placeholder('9a8b7c6d-5e4f-3a2b...'),

                                                Forms\Components\TextInput::make('doordash_test_signing_secret')
                                                    ->label('Test Signing Secret')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('1a2b3c4d5e6f...'),
                                            ])->columns(3),

                                        Forms\Components\Fieldset::make('Live Production Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('doordash_live_developer_id')
                                                    ->label('Live Developer ID (UUID)')
                                                    ->placeholder('0e1a2b3c-4d5e-6f7a...'),

                                                Forms\Components\TextInput::make('doordash_live_key_id')
                                                    ->label('Live Key ID (UUID)')
                                                    ->placeholder('9a8b7c6d-5e4f-3a2b...'),

                                                Forms\Components\TextInput::make('doordash_live_signing_secret')
                                                    ->label('Live Signing Secret')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('1a2b3c4d5e6f...'),
                                            ])->columns(3),

                                        Forms\Components\Toggle::make('doordash_webhook_enabled')
                                            ->label('Enable Webhook Status Verification')
                                            ->default(true)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.doordash_webhook_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating webhook view...</span>'))
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('doordash_webhook_url')
                                            ->label('Your Webhook Callback URL')
                                            ->formatStateUsing(fn () => url('/api/webhooks/doordash'))
                                            ->readOnly()
                                            ->suffixAction(
                                                Forms\Components\Actions\Action::make('copyDoordashUrl')
                                                    ->icon('heroicon-m-clipboard')
                                                    ->tooltip('Copy URL')
                                                    ->action(function ($state, $livewire) {
                                                        $livewire->js("window.navigator.clipboard.writeText('{$state}');");
                                                        Notification::make()
                                                            ->title('Copied to clipboard')
                                                            ->success()
                                                            ->send();
                                                    })
                                            )
                                            ->helperText('Paste this URL into your DoorDash Developer Portal under Webhooks.')
                                            ->visible(fn (Forms\Get $get): bool => (bool) $get('doordash_webhook_enabled'))
                                            ->columnSpanFull(),

                                        Forms\Components\Fieldset::make('Fulfillment & Fee Rules')
                                            ->schema([
                                                Forms\Components\Select::make('doordash_fee_charging_mode')
                                                    ->label('Delivery Fee Calculation Strategy')
                                                    ->options([
                                                        'exact_api_quote' => 'Pass Exact Real-Time DoorDash API Fee to Customer',
                                                        'flat_rate'       => 'Charge Customer Fixed Flat Rate Fee',
                                                        'subsidized'      => 'Subsidize Portion & Charge Customer Balance',
                                                    ])
                                                    ->default('exact_api_quote')
                                                    ->live()
                                                    ->hint(new HtmlString('<span wire:loading wire:target="data.doordash_fee_charging_mode" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating strategy rules...</span>'))
                                                    ->required(),

                                                Forms\Components\TextInput::make('doordash_flat_rate_amount')
                                                    ->label('Fixed Delivery Fee ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('4.99')
                                                    ->default('4.99')
                                                    ->visible(fn (Forms\Get $get): bool => $get('doordash_fee_charging_mode') === 'flat_rate'),

                                                Forms\Components\TextInput::make('doordash_subsidized_amount')
                                                    ->label('Restaurant Subsidy Amount ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('2.00')
                                                    ->default('2.00')
                                                    ->helperText('Amount deducted from the API quote absorbed by store.')
                                                    ->visible(fn (Forms\Get $get): bool => $get('doordash_fee_charging_mode') === 'subsidized'),

                                                Forms\Components\TextInput::make('doordash_prep_time_minutes')
                                                    ->label('Kitchen Prep Buffer (Minutes)')
                                                    ->numeric()
                                                    ->suffix('mins')
                                                    ->placeholder('20')
                                                    ->default('20')
                                                    ->helperText('Delay sent so Dasher arrives when order is ready.'),
                                            ])->columns(3),
                                    ]),

                                // UBER DIRECT COURIER SETTINGS
                                Forms\Components\Section::make('Uber Direct Courier API')
                                    ->description('Configure white-label Uber Direct delivery dispatch settings and fee rules.')
                                    ->icon('heroicon-o-paper-airplane')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_delivery_courier') === 'uber')
                                    ->schema([
                                        Forms\Components\Toggle::make('uber_enabled')
                                            ->label('Enable Uber Direct Service')
                                            ->default(true)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.uber_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Select::make('uber_environment')
                                            ->label('Uber Operating Mode')
                                            ->options([
                                                'sandbox'    => 'Sandbox / Test Mode',
                                                'production' => 'Live Production Mode',
                                            ])
                                            ->default('sandbox')
                                            ->required(),

                                        Forms\Components\Fieldset::make('Uber Direct Credentials')
                                            ->schema([
                                                Forms\Components\TextInput::make('uber_customer_id')
                                                    ->label('Customer ID')
                                                    ->placeholder('cust_...'),

                                                Forms\Components\TextInput::make('uber_client_id')
                                                    ->label('Client ID')
                                                    ->placeholder('client_...'),

                                                Forms\Components\TextInput::make('uber_client_secret')
                                                    ->label('Client Secret')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('secret_...'),
                                            ])->columns(3),

                                        Forms\Components\Fieldset::make('Webhook Integration')
                                            ->schema([
                                                Forms\Components\TextInput::make('uber_webhook_url')
                                                    ->label('Webhook Endpoint URL')
                                                    ->formatStateUsing(fn () => url('/api/webhooks/uber'))
                                                    ->readOnly()
                                                    ->suffixAction(
                                                        Forms\Components\Actions\Action::make('copyUberUrl')
                                                            ->icon('heroicon-m-clipboard')
                                                            ->tooltip('Copy URL')
                                                            ->action(function ($state, $livewire) {
                                                                $livewire->js("window.navigator.clipboard.writeText('{$state}');");
                                                                Notification::make()
                                                                    ->title('Copied to clipboard')
                                                                    ->success()
                                                                    ->send();
                                                            })
                                                    )
                                                    ->helperText('Paste this URL into your Uber Developer Portal under Webhook Settings.'),

                                                Forms\Components\TextInput::make('uber_webhook_signing_secret')
                                                    ->label('Signing Secret / Token')
                                                    ->password()
                                                    ->revealable()
                                                    ->placeholder('whsec_...')
                                                    ->helperText('Used to verify payload signatures received from Uber Direct.'),
                                            ])->columns(2),

                                        Forms\Components\Fieldset::make('Fulfillment & Fee Rules')
                                            ->schema([
                                                Forms\Components\Select::make('uber_fee_charging_mode')
                                                    ->label('Delivery Fee Calculation Strategy')
                                                    ->options([
                                                        'exact_api_quote' => 'Pass Exact Real-Time Uber API Fee to Customer',
                                                        'flat_rate'       => 'Charge Customer Fixed Flat Rate Fee',
                                                        'subsidized'      => 'Subsidize Portion & Charge Customer Balance',
                                                    ])
                                                    ->default('exact_api_quote')
                                                    ->live()
                                                    ->hint(new HtmlString('<span wire:loading wire:target="data.uber_fee_charging_mode" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating strategy rules...</span>'))
                                                    ->required(),

                                                Forms\Components\TextInput::make('uber_flat_rate_amount')
                                                    ->label('Fixed Delivery Fee ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('4.99')
                                                    ->default('4.99')
                                                    ->visible(fn (Forms\Get $get): bool => $get('uber_fee_charging_mode') === 'flat_rate'),

                                                Forms\Components\TextInput::make('uber_subsidized_amount')
                                                    ->label('Restaurant Subsidy Amount ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('2.00')
                                                    ->default('2.00')
                                                    ->helperText('Amount deducted from the Uber API quote absorbed by store.')
                                                    ->visible(fn (Forms\Get $get): bool => $get('uber_fee_charging_mode') === 'subsidized'),
                                            ])->columns(3),
                                    ]),

                                // IN-HOUSE DELIVERY DRIVERS
                                Forms\Components\Section::make('In-House Delivery Drivers')
                                    ->description('Configure delivery fees and minimum order thresholds for self-managed delivery drivers.')
                                    ->icon('heroicon-o-home')
                                    ->visible(fn (Forms\Get $get): bool => $get('selected_delivery_courier') === 'self')
                                    ->schema([
                                        Forms\Components\Toggle::make('self_delivery_enabled')
                                            ->label('Enable In-House Delivery Options')
                                            ->default(true)
                                            ->live()
                                            ->hint(new HtmlString('<span wire:loading wire:target="data.self_delivery_enabled" class="inline-flex items-center text-xs text-amber-500 font-medium"><svg class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Updating...</span>')),

                                        Forms\Components\Fieldset::make('Self-Delivery Rules')
                                            ->schema([
                                                Forms\Components\TextInput::make('self_delivery_flat_fee')
                                                    ->label('Base Delivery Fee ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('3.99')
                                                    ->default('3.99'),

                                                Forms\Components\TextInput::make('self_delivery_min_order')
                                                    ->label('Minimum Order Subtotal ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('15.00')
                                                    ->default('15.00'),

                                                Forms\Components\TextInput::make('self_delivery_free_threshold')
                                                    ->label('Free Delivery Threshold ($)')
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->placeholder('50.00')
                                                    ->default('50.00'),
                                            ])->columns(3),
                                    ]),
                            ]),

                        // TAB 4: NOTIFICATIONS & ALERTS
                        Forms\Components\Tabs\Tab::make('Notifications & Alerts')
                            ->icon('heroicon-o-bell')
                            ->schema([
                                Forms\Components\Section::make('Admin Kitchen & Order Alerts')
                                    ->description('Configure email addresses that receive instant notification alerts when a new order is placed.')
                                    ->icon('heroicon-o-envelope')
                                    ->schema([
                                        Forms\Components\Toggle::make('enable_admin_order_alerts')
                                            ->label('Enable Admin Instant Order Email Alerts')
                                            ->default(true)
                                            ->columnSpanFull(),
                
                                        Forms\Components\TagsInput::make('admin_alert_emails')
                                            ->label('Alert Recipient Email Addresses')
                                            ->placeholder('Add email (e.g., kitchen@restaurant.com)')
                                            ->helperText('Type an email address and press Enter or comma. Multiple recipients can be added.')
                                            ->columnSpanFull(),
                
                                        Forms\Components\TextInput::make('admin_email_sender_name')
                                            ->label('Notification Sender Name')
                                            ->placeholder('e.g., Marie\'s Kitchen Order System')
                                            ->default('Marie\'s Kitchen Alerts'),
                
                                        Forms\Components\TextInput::make('admin_email_subject_prefix')
                                            ->label('Email Subject Line Prefix')
                                            ->placeholder('e.g., [NEW ORDER]')
                                            ->default('[NEW ORDER]'),
                                    ])->columns(2),
                
                                Forms\Components\Section::make('Customer Email Notifications')
                                    ->description('Control automated transactional emails sent to customers upon checkout.')
                                    ->icon('heroicon-o-user')
                                    ->schema([
                                        Forms\Components\Toggle::make('enable_customer_order_confirmation_email')
                                            ->label('Send Confirmation Email to Customer')
                                            ->default(true),
                
                                        Forms\Components\Toggle::make('enable_customer_delivery_tracking_email')
                                            ->label('Send Delivery Tracking Updates to Customer')
                                            ->default(true),
                                    ])->columns(2),
                            ]),

                        // TAB 5: SYSTEM & MAINTENANCE
                        Forms\Components\Tabs\Tab::make('System & Maintenance')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Forms\Components\Section::make('Coming Soon & Site Launch Control')
                                    ->description('Take the public website offline behind a Coming Soon countdown page while keeping full live preview access for logged-in admins.')
                                    ->icon('heroicon-o-clock')
                                    ->schema([
                                        Forms\Components\Toggle::make('coming_soon_enabled')
                                            ->label('Enable Coming Soon Mode (Public Visitors)')
                                            ->helperText('When enabled, public visitors see the Coming Soon page. Logged-in admins and the header "Launch Website" button continue to view the live site.')
                                            ->default(false)
                                            ->live()
                                            ->columnSpanFull(),

                                        Forms\Components\DateTimePicker::make('coming_soon_launch_date')
                                            ->label('Launch Date & Time (Countdown Target)')
                                            ->seconds(false)
                                            ->native(false)
                                            ->helperText('Sets the live countdown timer displayed on the Coming Soon page.')
                                            ->visible(fn (Forms\Get $get): bool => (bool) $get('coming_soon_enabled')),

                                        Forms\Components\TextInput::make('coming_soon_title')
                                            ->label('Coming Soon Headline')
                                            ->placeholder('Something Delicious is Coming Soon')
                                            ->visible(fn (Forms\Get $get): bool => (bool) $get('coming_soon_enabled')),

                                        Forms\Components\Textarea::make('coming_soon_message')
                                            ->label('Coming Soon Message')
                                            ->rows(3)
                                            ->placeholder('We are putting the finishing touches on our new online dining experience. Stay tuned for our grand launch!')
                                            ->columnSpanFull()
                                            ->visible(fn (Forms\Get $get): bool => (bool) $get('coming_soon_enabled')),

                                        Forms\Components\Actions::make([
                                            Forms\Components\Actions\Action::make('previewComingSoon')
                                                ->label('Preview Coming Soon Page')
                                                ->icon('heroicon-m-eye')
                                                ->color('gray')
                                                ->url(route('coming-soon'))
                                                ->openUrlInNewTab(),
                                        ])->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('System Initialization & Cache Management')
                                    ->description('Executes system maintenance, repairs storage symlinks, clears application cache, and optimizes database settings.')
                                    ->icon('heroicon-o-wrench-screwdriver')
                                    ->schema([
                                        Forms\Components\Actions::make([
                                            Forms\Components\Actions\Action::make('runSetup')
                                                ->label('Clear Cache & Sync')
                                                ->color('warning')
                                                ->action(function ($livewire) {
                                                    $this->activeTab = 'system';
                                                    $setupUrl = url('/system-setup-run');
                                                    $livewire->js("
                                                        fetch('{$setupUrl}', {
                                                            method: 'GET',
                                                            credentials: 'same-origin',
                                                            headers: {
                                                                'X-Requested-With': 'XMLHttpRequest',
                                                                'Accept': 'application/json'
                                                            }
                                                        })
                                                        .then(async (response) => {
                                                            const data = await response.json().catch(() => ({}));
                                                            if (!response.ok) {
                                                                throw new Error(data.message || 'System sync failed.');
                                                            }
                                                            window.dispatchEvent(new CustomEvent('notificationSent', {
                                                                detail: {
                                                                    notification: {
                                                                        id: 'setup-' + Date.now(),
                                                                        title: 'System Repaired & Cache Cleared!',
                                                                        body: 'Application cache, config, routes, views, migrations, and storage symlinks were safely refreshed.',
                                                                        status: 'success',
                                                                        duration: 5000
                                                                    }
                                                                }
                                                            }));
                                                        })
                                                        .catch((error) => {
                                                            window.dispatchEvent(new CustomEvent('notificationSent', {
                                                                detail: {
                                                                    notification: {
                                                                        id: 'setup-err-' + Date.now(),
                                                                        title: 'System Sync Error',
                                                                        body: error.message,
                                                                        status: 'danger',
                                                                        duration: 6000
                                                                    }
                                                                }
                                                            }));
                                                        });
                                                    ");
                                                }),
                                        ]),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Changes')
                ->submit('submit')
                ->keyBindings(['mod+s']),
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function submit(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            $stringValue = is_array($value) ? json_encode($value) : ($value ?? '');
            Setting::updateOrCreate(['key' => $key], ['value' => $stringValue]);
        }

        Notification::make()
            ->title('Website Settings updated successfully!')
            ->success()
            ->send();
    }
}