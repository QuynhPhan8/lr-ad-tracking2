<?php

namespace App\Modules\Menu\Models;

use App\Modules\Menu\Factories\MenuFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
    ];

    protected static function newFactory(): Factory
    {
        return MenuFactory::new();
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class,'menu_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}