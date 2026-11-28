<?php

namespace App\Filament\Resources\SideOptionResource\Pages;

use App\Filament\Resources\SideOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSideOptions extends ManageRecords
{
    protected static string $resource = SideOptionResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            url('/admin') => 'Dashboard',
            '#' => 'Side Options',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}