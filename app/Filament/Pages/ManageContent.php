<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\HtmlString;

class ManageContent extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-swatch';
    protected static ?string $navigationGroup = 'Appearance';
    protected static ?string $navigationLabel = 'Global UI Settings';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-content';

    protected static ?string $slug = 'global-ui-settings';

    protected static ?string $title = 'Global UI Settings';

    public function getSubheading(): ?string
    {
        return 'Customize and update Global UI Settings, sections, banners, navigation menus, and global branding assets.';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        foreach ($days as $day) {
            $enabledKey = "hours_{$day}_enabled";
            if (!array_key_exists($enabledKey, $settings)) {
                $dayVal = strtolower(trim((string) ($settings["hours_{$day}"] ?? '')));
                $settings[$enabledKey] = ($dayVal !== 'closed');
            } else {
                $settings[$enabledKey] = filter_var($settings[$enabledKey], FILTER_VALIDATE_BOOLEAN);
            }
        }

        if (!empty($settings['holiday_exceptions']) && is_string($settings['holiday_exceptions'])) {
            $decoded = json_decode($settings['holiday_exceptions'], true);
            $settings['holiday_exceptions'] = is_array($decoded) ? $decoded : [];
        } else {
            $settings['holiday_exceptions'] = [];
        }

        // Fill form state with all saved database settings
        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // 2. HERO BANNER & HIGHLIGHTS
                Forms\Components\Section::make('Hero Banner & Highlights Bar')
                ->description('Configure hero section titles, promotional buttons, background photo, slider autoplay speed, and the four highlight callouts.')
                ->icon('heroicon-o-sparkles')
                ->iconColor('warning')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Forms\Components\TextInput::make('hero_badge')
                        ->label('Hero Badge Subtitle')
                        ->placeholder('Chef Specials & Fine Dining'),
            
                    Forms\Components\TextInput::make('hero_title')
                        ->label('Main Title')
                        ->placeholder('Handcrafted Pastas & Coastal Flavors'),
            
                    Forms\Components\Textarea::make('hero_subtitle')
                        ->label('Subtitle / Description')
                        ->placeholder('Immerse yourself in artisanal recipes crafted daily.')
                        ->rows(2)
                        ->columnSpanFull(),
            
                    Forms\Components\FileUpload::make('hero_image')
                        ->label('Default Hero Background Image')
                        ->image()
                        ->directory('settings')
                        ->helperText('Recommended: 1920 x 1080 px (16:9 Landscape, max 2MB). High resolution image used for hero background.')
                        ->columnSpanFull(),
            
                    Forms\Components\TextInput::make('hero_autoplay_speed')
                        ->label('Hero Slider Autoplay Speed (ms)')
                        ->numeric()
                        ->default(6000)
                        ->suffix('ms')
                        ->helperText('Default is 6000ms (6 seconds). Set to 0 to disable autoplay.')
                        ->required(),
            
                    Forms\Components\TextInput::make('hero_primary_button_text')
                        ->label('Primary Button Label')
                        ->placeholder('Order Online'),
            
                    Forms\Components\TextInput::make('hero_primary_button_url')
                        ->label('Primary Button Link URL')
                        ->placeholder('/#menu'),
            
                    Forms\Components\TextInput::make('hero_secondary_button_text')
                        ->label('Secondary Button Label')
                        ->placeholder('Explore Full Menu'),
            
                    Forms\Components\TextInput::make('hero_secondary_button_url')
                        ->label('Secondary Button Link URL')
                        ->placeholder('/#menu'),
            
                    Forms\Components\Fieldset::make('Highlights Bar Callouts')
                        ->schema([
                            Forms\Components\TextInput::make('highlight_1')->label('Highlight 1')->placeholder('Artisanal Ingredients'),
                            Forms\Components\TextInput::make('highlight_2')->label('Highlight 2')->placeholder('Handcrafted Daily'),
                            Forms\Components\TextInput::make('highlight_3')->label('Highlight 3')->placeholder('Authentic Recipes'),
                            Forms\Components\TextInput::make('highlight_4')->label('Highlight 4')->placeholder('Warm Hospitality'),
                        ])->columns(2),
                ])->columns(2),

                // 3. CHEF & HERITAGE STORY
                Forms\Components\Section::make('Chef & Culinary Heritage Banner')
                    ->description('Customize the executive chef feature block and story link.')
                    ->icon('heroicon-o-book-open')
                    ->iconColor('warning')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('story_role')
                            ->label('Role / Subtitle')
                            ->placeholder('Our Heritage'),

                        Forms\Components\TextInput::make('story_title')
                            ->label('Story Heading')
                            ->placeholder('Rooted in Tradition, Crafted with Passion'),

                        Forms\Components\Textarea::make('story_description')
                            ->label('Short Story Summary')
                            ->placeholder('Every dish tells a story of heritage, blending time-honored techniques with fresh, local ingredients.')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('story_link_label')
                            ->label('Link Button Label')
                            ->placeholder('Read Our Full Story'),

                        Forms\Components\TextInput::make('story_link_url')
                            ->label('Link Target URL / Anchor')
                            ->placeholder('/our-story'),

                        Forms\Components\FileUpload::make('story_image')
                            ->label('Chef / Heritage Photo')
                            ->image()
                            ->directory('settings')
                            ->helperText('Recommended: 800 x 600 px (4:3 Aspect Ratio, max 2MB). Portrait or landscape photo of chef/kitchen.')
                            ->columnSpanFull(),
                    ])->columns(2),

                // 4. FEATURED MENU & CATEGORIES GRID
                Forms\Components\Section::make('Featured Menu & Category Grid')
                    ->description('Customize the menu section headings and specify maximum displayed items per category.')
                    ->icon('heroicon-o-rectangle-group')
                    ->iconColor('primary')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('menu_badge')
                            ->label('Badge Text / Category Tagline')
                            ->placeholder('Chef Specials'),

                        Forms\Components\TextInput::make('menu_heading')
                            ->label('Main Section Heading')
                            ->placeholder('Featured Culinary Creations'),

                        Forms\Components\Select::make('items_limit')
                            ->label('Max Items Per Category')
                            ->options([
                                '4' => '4 Items',
                                '8' => '8 Items',
                                '12' => '12 Items',
                                '16' => '16 Items',
                                '0' => 'Show All Items',
                            ])
                            ->default('8')
                            ->required(),

                        Forms\Components\Textarea::make('menu_subheading')
                            ->label('Subheading / Description')
                            ->rows(2)
                            ->placeholder('Made fresh daily using traditional methods passed down through generations.')
                            ->columnSpanFull(),
                    ])->columns(3),

                // 5. DELIVERY & ORDERING
                Forms\Components\Section::make('Off-Premise Delivery & Partner Links')
                    ->description('Configure the online delivery callout section and third-party delivery platform URLs.')
                    ->icon('heroicon-o-truck')
                    ->iconColor('success')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('delivery_badge')
                            ->label('Badge Text')
                            ->placeholder('Convenient Dining'),

                        Forms\Components\TextInput::make('delivery_heading')
                            ->label('Main Heading')
                            ->placeholder('Enjoy Our Flavors at Home'),

                        Forms\Components\Textarea::make('delivery_desc')
                            ->label('Description Paragraph')
                            ->placeholder('Order directly online for pickup or delivery and experience restaurant quality in your home.')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('delivery_button_text')
                            ->label('Order Button Text')
                            ->placeholder('Order Direct Online'),

                        Forms\Components\TextInput::make('delivery_button_url')
                            ->label('Order Button Link URL')
                            ->placeholder('/#menu'),

                        Forms\Components\TextInput::make('delivery_partners_label')
                            ->label('Partner Platforms Label Text')
                            ->placeholder('Also available via partner platforms:')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('delivery_image')
                            ->label('Delivery Section Image')
                            ->image()
                            ->directory('settings')
                            ->helperText('Recommended: 800 x 600 px (4:3 Aspect Ratio, max 2MB). Highlighting packaging or home dining.')
                            ->columnSpanFull(),

                        Forms\Components\Fieldset::make('Third-Party Partner Links')
                            ->schema([
                                Forms\Components\TextInput::make('ubereats_label')->label('Partner 1 Name')->placeholder('UberEats'),
                                Forms\Components\TextInput::make('ubereats_url')->label('Partner 1 URL')->url()->placeholder('https://ubereats.com/...'),
                                Forms\Components\TextInput::make('doordash_label')->label('Partner 2 Name')->placeholder('DoorDash'),
                                Forms\Components\TextInput::make('doordash_url')->label('Partner 2 URL')->url()->placeholder('https://doordash.com/...'),
                                Forms\Components\TextInput::make('grubhub_label')->label('Partner 3 Name')->placeholder('GRUBHUB'),
                                Forms\Components\TextInput::make('grubhub_url')->label('Partner 3 URL')->url()->placeholder('https://grubhub.com/...'),
                            ])->columns(2),
                    ])->columns(2),

                // 6. OUR HERITAGE DETAILS
                Forms\Components\Section::make('Our Heritage & Stat Counters')
                    ->description('Manage about story paragraphs, atmosphere photos, and legacy counter metrics.')
                    ->icon('heroicon-o-academic-cap')
                    ->iconColor('warning')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('about_badge')
                            ->label('Section Badge Tagline')
                            ->placeholder('Our Story'),

                        Forms\Components\TextInput::make('about_heading')
                            ->label('Main Section Heading')
                            ->placeholder('A Legacy of Culinary Excellence'),

                        Forms\Components\Textarea::make('about_paragraph_1')
                            ->label('First Paragraph')
                            ->placeholder('Founded with a deep appreciation for authentic coastal flavors, our kitchen has been serving unforgettable meals for years.')
                            ->rows(2),

                        Forms\Components\Textarea::make('about_paragraph_2')
                            ->label('Second Paragraph')
                            ->placeholder('We source the finest ingredients locally and import special items directly to preserve original tastes.')
                            ->rows(2),

                        Forms\Components\FileUpload::make('about_image_1')
                            ->label('About Image 1')
                            ->image()
                            ->directory('pages/about')
                            ->helperText('Recommended: 800 x 600 px (4:3 Aspect Ratio, max 2MB). Primary interior photo.'),

                        Forms\Components\FileUpload::make('about_image_2')
                            ->label('About Image 2')
                            ->image()
                            ->directory('pages/about')
                            ->helperText('Recommended: 800 x 600 px (4:3 Aspect Ratio, max 2MB). Secondary atmosphere photo.'),

                        Forms\Components\Fieldset::make('Statistics Counters')
                            ->schema([
                                Forms\Components\TextInput::make('stat_1_val')->label('Stat 1 Value')->placeholder('25+'),
                                Forms\Components\TextInput::make('stat_1_lbl')->label('Stat 1 Label')->placeholder('Years Legacy'),
                                Forms\Components\TextInput::make('stat_2_val')->label('Stat 2 Value')->placeholder('100%'),
                                Forms\Components\TextInput::make('stat_2_lbl')->label('Stat 2 Label')->placeholder('Fresh Pasta'),
                                Forms\Components\TextInput::make('stat_3_val')->label('Stat 3 Value')->placeholder('50k+'),
                                Forms\Components\TextInput::make('stat_3_lbl')->label('Stat 3 Label')->placeholder('Happy Guests'),
                            ])->columns(2),
                    ])->columns(2),

                // 7. TESTIMONIALS
                Forms\Components\Section::make('Guest Testimonials Section')
                    ->description('Customize section headers for customer reviews.')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->iconColor('info')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('testimonial_badge')
                            ->label('Badge Text')
                            ->placeholder('Testimonials')
                            ->default('Testimonials'),

                        Forms\Components\TextInput::make('testimonial_heading')
                            ->label('Main Section Heading')
                            ->placeholder('Loved by Our Guests')
                            ->default('Loved by Our Guests')
                            ->helperText(new HtmlString('Manage & add individual reviews in <a href="/admin/testimonials" class="text-amber-600 underline font-medium" target="_blank">Guest Testimonials</a>.')),
                    ])->columns(2),

                // 8. HOURS & LOCATION
                Forms\Components\Section::make('Operating Hours & Location Map')
                    ->description('Manage weekly dining hours, enable/disable online ordering per day, add holiday closure/shortened hour exceptions, contact info, and Google Maps embed code.')
                    ->icon('heroicon-o-clock')
                    ->iconColor('success')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('hours_location_badge')
                            ->label('Badge / Subtitle')
                            ->placeholder('Visit Us')
                            ->default('Visit Us'),

                        Forms\Components\TextInput::make('hours_location_heading')
                            ->label('Main Heading')
                            ->placeholder('Hours & Location')
                            ->default('Hours & Location'),

                        Forms\Components\Fieldset::make('Daily Operating Hours & Day Availability')
                            ->schema([
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_monday_enabled')
                                        ->label('Monday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_monday')
                                        ->label('Monday Hours')
                                        ->placeholder('11:30 AM – 10:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_monday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_tuesday_enabled')
                                        ->label('Tuesday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_tuesday')
                                        ->label('Tuesday Hours')
                                        ->placeholder('11:30 AM – 10:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_tuesday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_wednesday_enabled')
                                        ->label('Wednesday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_wednesday')
                                        ->label('Wednesday Hours')
                                        ->placeholder('11:30 AM – 10:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_wednesday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_thursday_enabled')
                                        ->label('Thursday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_thursday')
                                        ->label('Thursday Hours')
                                        ->placeholder('11:30 AM – 10:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_thursday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_friday_enabled')
                                        ->label('Friday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_friday')
                                        ->label('Friday Hours')
                                        ->placeholder('11:30 AM – 11:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_friday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_saturday_enabled')
                                        ->label('Saturday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_saturday')
                                        ->label('Saturday Hours')
                                        ->placeholder('11:30 AM – 11:00 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_saturday_enabled')),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\Toggle::make('hours_sunday_enabled')
                                        ->label('Sunday Open / Online Ordering Enabled')
                                        ->default(true)
                                        ->live(),
                                    Forms\Components\TextInput::make('hours_sunday')
                                        ->label('Sunday Hours')
                                        ->placeholder('12:00 PM – 9:30 PM')
                                        ->disabled(fn (Forms\Get $get) => !$get('hours_sunday_enabled')),
                                ]),
                            ])->columns(2),

                        Forms\Components\Repeater::make('holiday_exceptions')
                            ->label('Holiday & Special Date Exceptions (Closures or Shortened Hours)')
                            ->helperText('Override regular weekly hours for single-day or multi-day holidays (e.g., closed for 2 days or shortened holiday hours). Blocks online ordering automatically on closed dates.')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Holiday / Event Name')
                                    ->placeholder('e.g., Thanksgiving Holiday Closure')
                                    ->required(),

                                Forms\Components\Select::make('status')
                                    ->label('Holiday Schedule Type')
                                    ->options([
                                        'closed'       => 'Closed (Disable Online Ordering)',
                                        'custom_hours' => 'Shortened / Modified Hours',
                                    ])
                                    ->default('closed')
                                    ->required()
                                    ->live(),

                                Forms\Components\DatePicker::make('start_date')
                                    ->label('Start Date')
                                    ->native(false)
                                    ->displayFormat('M d, Y')
                                    ->required(),

                                Forms\Components\DatePicker::make('end_date')
                                    ->label('End Date (Inclusive — same as Start Date for 1 day)')
                                    ->native(false)
                                    ->displayFormat('M d, Y')
                                    ->afterOrEqual('start_date')
                                    ->required(),

                                Forms\Components\TextInput::make('custom_hours')
                                    ->label('Modified Operating Hours')
                                    ->placeholder('12:00 PM – 5:00 PM')
                                    ->visible(fn (Forms\Get $get) => $get('status') === 'custom_hours')
                                    ->required(fn (Forms\Get $get) => $get('status') === 'custom_hours')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Add Holiday / Exception')
                            ->collapsible()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('contact_phone')->label('Phone Number')->placeholder('(555) 123-4567'),
                        Forms\Components\TextInput::make('contact_email')->label('Email Address')->placeholder('info@flavorharbor.com'),
                        Forms\Components\TextInput::make('address_line_1')->label('Address Line 1')->placeholder('123 Culinary Avenue'),
                        Forms\Components\TextInput::make('address_line_2')->label('Address Line 2')->placeholder('Downtown District'),
                        Forms\Components\Textarea::make('maps_embed_url')
                            ->label('Google Maps Embed iframe URL')
                            ->placeholder('https://www.google.com/maps/embed?pb=...')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            foreach ($data as $key => $value) {
                if (is_bool($value)) {
                    $stringValue = $value ? '1' : '0';
                } elseif (is_array($value)) {
                    $stringValue = json_encode(array_values($value));
                } else {
                    $stringValue = $value ?? '';
                }

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $stringValue]
                );
            }

            Notification::make()
                ->title('Content settings saved successfully.')
                ->success()
                ->send();
        } catch (Halt $exception) {
            return;
        }
    }
}