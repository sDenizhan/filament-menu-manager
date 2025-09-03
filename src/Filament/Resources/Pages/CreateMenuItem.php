<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources\MenuItemResource;

class CreateMenuItem extends CreateRecord
{
    protected static string $resource = MenuItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['page_id']);
        $data['order'] = 1;
        return $data;
    }
}
