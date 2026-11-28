<?php

namespace App\Filament\Pages;

use App\Helpers\NavigationHelper;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;

class ManageHeader extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    protected static ?string $navigationGroup = 'Appearance';
    protected static ?string $navigationLabel = 'Header & Navigation';
    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.manage-header';

    protected static ?string $slug = 'header-navigation';
    protected static ?string $title = 'Header & Navigation Builder';

    public function getSubheading(): ?string
    {
        return 'Drag and drop header menu items to reorder them, or select existing pages from the dropdown.';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        $settings['announcement_enabled'] = filter_var($settings['announcement_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (!empty($settings['header_menu_json'])) {
            $settings['header_menu_json'] = json_decode($settings['header_menu_json'], true) ?? [];
        } else {
            $settings['header_menu_json'] = [
                ['label' => 'Home', 'link_type' => '/'],
                ['label' => 'Menu', 'link_type' => '/#menu'],
                ['label' => 'Our Story', 'link_type' => '/our-story'],
                ['label' => 'Order Online', 'link_type' => '/#order'],
            ];
        }

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Top Announcement Bar')
                    ->schema([
                        Forms\Components\Toggle::make('announcement_enabled')
                            ->label('Enable Announcement Bar')
                            ->default(true)
                            ->live(),

                        Forms\Components\TextInput::make('announcement_text')
                            ->label('Announcement Text')
                            ->placeholder('e.g., Free delivery on orders over $50!')
                            ->visible(fn (Forms\Get $get) => (bool) $get('announcement_enabled'))
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Drag-and-Drop Header Navigation Menu')
                    ->description('Click and drag items up or down to change their order on the website.')
                    ->schema([
                        Forms\Components\Repeater::make('header_menu_json')
                            ->label('Navigation Links')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Menu Item Label')
                                    ->placeholder('e.g., Our Story')
                                    ->required()
                                    ->live(onBlur: true),

                                Forms\Components\Select::make('link_type')
                                    ->label('Select Page / Link Target')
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
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'New Navigation Link')
                            ->addActionLabel('Add New Navigation Link')
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            if (!empty($data['header_menu_json'])) {
                foreach ($data['header_menu_json'] as &$item) {
                    $item['url'] = ($item['link_type'] === 'custom') 
                        ? ($item['custom_url'] ?? '/') 
                        : $item['link_type'];
                }
            }

            foreach ($data as $key => $value) {
                $stringValue = is_array($value) ? json_encode($value) : ($value ?? '');
                Setting::updateOrCreate(['key' => $key], ['value' => $stringValue]);
            }

            Notification::make()
                ->title('Header navigation saved successfully.')
                ->success()
                ->send();
        } catch (Halt $exception) {
            return;
        }
    }
}