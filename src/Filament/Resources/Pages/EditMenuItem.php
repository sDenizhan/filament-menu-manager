<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\MenuItemResource;

class EditMenuItem extends EditRecord
{
    protected static string $resource = MenuItemResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['page_id']);
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
