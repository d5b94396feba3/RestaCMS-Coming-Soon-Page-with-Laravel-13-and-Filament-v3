<?php

namespace App\Filament\Pages;

use App\Helpers\NavigationHelper;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;

class ManageFooter extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Appearance';
    protected static ?string $navigationLabel = 'Footer & Socials';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.manage-footer';

    protected static ?string $slug = 'footer-settings';
    protected static ?string $title = 'Footer Branding, Links & Social Media';

    public function getSubheading(): ?string
    {
        return 'Manage footer branding, bio blurb, navigation menus, newsletter subscriptions, and social media links.';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // Convert boolean setting for toggle field
        $settings['footer_newsletter_enabled'] = filter_var($settings['footer_newsletter_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

        // Decode JSON navigation menus
        if (!empty($settings['footer_menu_json'])) {
            $settings['footer_menu_json'] = json_decode($settings['footer_menu_json'], true) ?? [];
        }

        if (!empty($settings['footer_bottom_menu_json'])) {
            $settings['footer_bottom_menu_json'] = json_decode($settings['footer_bottom_menu_json'], true) ?? [];
        }

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. FOOTER BRANDING & DESCRIPTION
                Forms\Components\Section::make('Footer Branding & Bio')
                    ->description('Customize the footer logo and introductory description text.')
                    ->icon('heroicon-o-building-storefront')
                    ->collapsible()
                    ->schema([
                        Forms\Components\FileUpload::make('footer_logo_image')
                            ->label('Footer Logo (Optional)')
                            ->image()
                            ->directory('settings')
                            ->helperText('Recommended: 250 x 80 px (PNG or SVG with transparent background, max 1MB). Leave empty to fallback to header logo.')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('site_description')
                            ->label('Footer Site Description')
                            ->rows(3)
                            ->placeholder('Experience chef-crafted artisanal pastas and Mediterranean fine dining.')
                            ->helperText('Renders directly below the restaurant logo in the site footer section.')
                            ->columnSpanFull(),
                    ]),

                // 2. FOOTER NEWSLETTER CALLOUT
                Forms\Components\Section::make('Footer Newsletter Sign-Up Section')
                    ->description('Enable and configure the newsletter subscription callout in the footer.')
                    ->icon('heroicon-o-envelope')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Toggle::make('footer_newsletter_enabled')
                            ->label('Enable Footer Newsletter Section')
                            ->default(true)
                            ->live()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('footer_newsletter_text')
                            ->label('Newsletter Section Text')
                            ->rows(2)
                            ->placeholder('Subscribe to receive exclusive dining invites, seasonal menu updates, and promotional discounts.')
                            ->helperText('Subtext displayed directly above the email signup field in the footer.')
                            ->visible(fn (Forms\Get $get) => (bool) $get('footer_newsletter_enabled'))
                            ->columnSpanFull(),
                    ]),

                // 3. FOOTER NAVIGATION LINKS
                Forms\Components\Section::make('Footer Navigation Links (Column Menu)')
                    ->description('Drag and drop footer menu items to reorder them or choose target pages.')
                    ->icon('heroicon-o-bars-3-bottom-left')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Repeater::make('footer_menu_json')
                            ->label('Column Links')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Link Title')
                                    ->required()
                                    ->live(onBlur: true),

                                Forms\Components\Select::make('link_type')
                                    ->label('Page / Link Target')
                                    ->options(NavigationHelper::getLinkOptions())
                                    ->searchable()
                                    ->required()
                                    ->live(),

                                Forms\Components\TextInput::make('custom_url')
                                    ->label('Custom Target URL')
                                    ->placeholder('https://example.com or /custom-path')
                                    ->required()
                                    ->visible(fn (Forms\Get $get) => $get('link_type') === 'custom')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->cloneable()
                            ->collapseAllAction(fn () => null)
                            ->expandAllAction(fn () => null)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Footer Link')
                            ->addActionLabel('Add Footer Link'),
                    ]),

                // 4. BOTTOM COPYRIGHT POLICY LINKS
                Forms\Components\Section::make('Footer Bottom Copyright Links')
                    ->description('Configure privacy policy, terms, and legal menu links in the bottom bar.')
                    ->icon('heroicon-o-shield-check')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Repeater::make('footer_bottom_menu_json')
                            ->label('Bottom Policy Links')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Link Title')
                                    ->required()
                                    ->live(onBlur: true),

                                Forms\Components\Select::make('link_type')
                                    ->label('Page / Link Target')
                                    ->options(NavigationHelper::getLinkOptions())
                                    ->searchable()
                                    ->required()
                                    ->live(),

                                Forms\Components\TextInput::make('custom_url')
                                    ->label('Custom Target URL')
                                    ->placeholder('https://example.com or /custom-path')
                                    ->required()
                                    ->visible(fn (Forms\Get $get) => $get('link_type') === 'custom')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->reorderableWithButtons()
                            ->cloneable()
                            ->collapseAllAction(fn () => null)
                            ->expandAllAction(fn () => null)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Bottom Link')
                            ->addActionLabel('Add Bottom Link'),
                    ]),

                // 5. SOCIAL MEDIA PROFILES
                Forms\Components\Section::make('Social Media Profiles')
                    ->description('Add links to social profiles displayed in the footer.')
                    ->icon('heroicon-o-share')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Fieldset::make('Social Profile Links')
                            ->schema([
                                Forms\Components\TextInput::make('social_facebook')
                                    ->label('Facebook Profile URL')
                                    ->placeholder('https://facebook.com/your-restaurant')
                                    ->prefix('https://'),

                                Forms\Components\TextInput::make('social_instagram')
                                    ->label('Instagram Profile URL')
                                    ->placeholder('https://instagram.com/your-restaurant')
                                    ->prefix('https://'),

                                Forms\Components\TextInput::make('social_twitter')
                                    ->label('Twitter / X Profile URL')
                                    ->placeholder('https://twitter.com/your-restaurant')
                                    ->prefix('https://'),

                                Forms\Components\TextInput::make('social_youtube')
                                    ->label('YouTube Channel URL')
                                    ->placeholder('https://youtube.com/c/your-restaurant')
                                    ->prefix('https://'),
                            ])->columns(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            // Format custom URLs for navigation repeaters
            foreach (['footer_menu_json', 'footer_bottom_menu_json'] as $groupKey) {
                if (!empty($data[$groupKey])) {
                    foreach ($data[$groupKey] as &$item) {
                        $item['url'] = ($item['link_type'] === 'custom') 
                            ? ($item['custom_url'] ?? '/') 
                            : $item['link_type'];
                    }
                }
            }

            // Save all settings as database string/JSON entries
            foreach ($data as $key => $value) {
                $stringValue = is_array($value) ? json_encode($value) : ($value ?? '');
                Setting::updateOrCreate(['key' => $key], ['value' => $stringValue]);
            }

            Notification::make()->title('Footer settings & navigation saved.')->success()->send();
        } catch (Halt $e) {
            return;
        }
    }
}