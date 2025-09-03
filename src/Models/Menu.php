<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roxoe_menus';

    protected $fillable = [
        'title',
        'location',
        'slug',
    ];

    public function items()
    {
        return $this->hasMany(MenuItem::class, 'menu_id')->orderBy('order', 'asc');
    }
}
