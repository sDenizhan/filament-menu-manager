<?php

use Roxoe\Sdenizhan\FilamentMenuManager\Models\Menu;

if (! function_exists('RoxoeGetMenu')) {
    function RoxoeGetMenu(string $location): ?Menu
    {
        return Menu::with('items')->where('location', $location)->first();
    }
}
