<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Enums\UnitGood;
use App\Modules\OrderTracking\Factories\ThongTinKienHangFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThongTinKienHang extends Model
{
    use HasFactory;
    protected $table = 'thong_tin_kien_hangs';

    protected $fillable = [
        'don_hang_id',
        'mat_hang_id',
        'so_luong',
        'dia_diem_id',
        'don_vi',
        'don_gia',
        'tong_cong',
        'ghi_chu',
    ];

    protected static function newFactory(): Factory
    {
        return ThongTinKienHangFactory::new();
    }

    protected function casts(): array
    {
        return [
            'don_vi'=>UnitGood::class,
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function nguois(): BelongsTo
    {
        return $this->belongsTo(DonHang::class, 'don_hang_id');
    }
    public function matHangs(): BelongsTo
    {
        return $this->belongsTo(MatHang::class, 'mat_hang_id');
    }
    public function doiTacs(): BelongsTo
    {
        return $this->belongsTo(DiaDiem::class, 'dia_diem_id', 'id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}