<?php

namespace Roxoe\Sdenizhan\FilamentMenuManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class MenuItem extends Model implements Sortable
{
    use HasFactory, SoftDeletes, SortableTrait;

    public $sortable = [
        'order_column_name' => 'order',
        'group_column_name' => 'menu_id',
    ];

    protected $table = 'roxoe_menu_items';

    protected $fillable = [
        'menu_id',
        'text',
        'link',
        'is_blank',
        'alt',
        'data',
        'class',
        'order',
    ];

    protected $casts = [
        'is_blank' => 'boolean',
        'data' => 'array',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
