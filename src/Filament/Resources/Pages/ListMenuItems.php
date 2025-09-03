<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\MenuItemResource;

class ListMenuItems extends ListRecords
{
    protected static string $resource = MenuItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
