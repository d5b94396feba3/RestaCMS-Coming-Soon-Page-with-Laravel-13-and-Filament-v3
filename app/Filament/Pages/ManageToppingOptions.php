<?php

namespace App\Filament\Resources\ToppingOptionResource\Pages;

use App\Filament\Resources\ToppingOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageToppingOptions extends ManageRecords
{
    protected static string $resource = ToppingOptionResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            url('/admin') => 'Dashboard',
            '#' => 'Toppings & Extras',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}