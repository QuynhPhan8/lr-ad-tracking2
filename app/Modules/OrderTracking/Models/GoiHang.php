<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Enums\TypePackage;
use App\Modules\OrderTracking\Factories\GoiHangFactory;
use App\Modules\OrderTracking\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PHPStan\PhpDocParser\Parser\TypeParser;

class GoiHang extends Model
{
    use HasFactory;
    use HasMedia;

    protected $fillable = [
        'don_hang_id',
        'so_kien',
        'type',
        'length',
        'width',
        'height',
        'weight',
        'convert_weight',
        'ma_giao_noi_dia',
        'photos'
    ];

    protected static function newFactory(): Factory
    {
        return GoiHangFactory::new();
    }

    protected function casts(): array
    {
        return [
            'type'=>TypePackage::class,
            'photos' => 'array',
        ];
    }

    protected $appends = [
        'photo_urls',
    ];



    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function donHangs(): BelongsTo
    {
        return $this->belongsTo(DonHang::class, 'don_hang_id', 'id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
    public function getPhotoUrlsAttribute(): array
    {
        return $this->getPhotoUrls($this->photos);
    }
}
