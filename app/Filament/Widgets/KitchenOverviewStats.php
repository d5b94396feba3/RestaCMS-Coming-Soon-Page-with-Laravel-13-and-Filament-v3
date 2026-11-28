<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KitchenOverviewStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Active Categories', Category::where('is_active', true)->count())
                ->description('Published menu categories')
                ->descriptionIcon('heroicon-m-rectangle-group')
                ->color('success'),

            Stat::make('Available Dishes', MenuItem::where('is_available', true)->count())
                ->description('Items currently live for ordering')
                ->descriptionIcon('heroicon-m-cake')
                ->color('amber'),

            Stat::make('Kitchen Staff Users', User::count())
                ->description('Authorized admin accounts')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}