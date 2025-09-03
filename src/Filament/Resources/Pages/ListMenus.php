<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\MenuResource;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
