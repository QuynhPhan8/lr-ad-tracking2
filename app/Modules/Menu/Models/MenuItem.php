<?php

namespace App\Modules\Menu\Models;

use App\Modules\Menu\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'type',
        'link',
        'order',
        'link_disabled',
        'css_class',
        'target_blank',
    ];

    protected $casts = [
        'target_blank' => 'boolean',
    ];

    protected static function newFactory(): Factory
    {
        return MenuItemFactory::new();
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/
    public function scopeOfMenu($query, Menu $menu): void
    {
        $query->where('menu_id', $menu->id);
    }

    /*=============================================
    =            Methods
    =============================================*/
}