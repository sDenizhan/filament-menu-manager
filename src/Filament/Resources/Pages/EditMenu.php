<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\MenuResource;

class EditMenu extends EditRecord
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
