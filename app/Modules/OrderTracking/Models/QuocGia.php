<?php
namespace App\Modules\OrderTracking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuocGia extends Model
{
    protected $table ='quoc_gia';

    protected $fillable = [
        'ten',
        'thu_tu',
    ];

    // protected static function newFactory(): Factory
    // {
    //     return DiaDiemFactory::new();
    // }

    protected function casts(): array
    {
        return [
            'created_at' =>'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function khachHangTuVan(): HasMany
    {
        return $this->hasMany(KhachHangTuVan::class, 'quoc_gia_id', 'id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}