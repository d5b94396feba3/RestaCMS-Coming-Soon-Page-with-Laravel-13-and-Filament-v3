<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class EditProfile extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    // Prevents Filament from auto-registering a duplicate "My Profile" menu item
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Account Management';
    protected static ?string $navigationLabel = 'My Profile & Password';
    protected static ?string $title = 'My Profile & Account Settings';

    protected static string $view = 'filament.pages.edit-profile';

    public ?array $data = [];

    public function getBreadcrumbs(): array
    {
        return [
            url('/admin') => 'Dashboard',
            '#' => 'My Profile',
        ];
    }

    public function mount(): void
    {
        $user = Auth::user();

        $this->form->fill([
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Account Credentials')
                    ->description('Update your primary contact details, username, and login credentials.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Full Name')
                            ->placeholder('e.g. John Doe')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('username')
                            ->label('Username')
                            ->placeholder('e.g. johndoe')
                            ->required()
                            ->unique(table: 'users', column: 'username', ignorable: Auth::user())
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->placeholder('e.g. john@example.com')
                            ->email()
                            ->required()
                            ->unique(table: 'users', column: 'email', ignorable: Auth::user())
                            ->maxLength(255),

                        Forms\Components\TextInput::make('password')
                            ->label('New Password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->helperText('Leave blank if you do not wish to change your password.'),
                    ])->columns(2),

                Forms\Components\Section::make('Contact & Address Details')
                    ->description('Update your phone number and default delivery address.')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(20)
                            ->placeholder('(555) 000-0000'),

                        Forms\Components\Textarea::make('address')
                            ->label('Default Delivery Address')
                            ->rows(3)
                            ->placeholder('Street, City, State, Zip Code')
                            ->columnSpanFull(),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $user = Auth::user();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        Notification::make()
            ->title('Profile updated successfully!')
            ->success()
            ->send();
    }
}