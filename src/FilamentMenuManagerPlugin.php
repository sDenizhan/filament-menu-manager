<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Roxoe\Sdenizhan\FilamentMenuManager\Filament\Resources;

class FilamentMenuManagerPlugin implements Plugin
{
    public function getId(): string
    {
        return 'sdenizhan-filament-menu-manager';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                Resources\MenuResource::class,
                Resources\MenuItemResource::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
