<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\LichSuDonHangFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuDonHang extends Model
{
    use HasFactory;

    protected $table = 'lich_su_don_hangs';
    public $timestamps = false;

    protected $fillable = [
        'don_hang_id',
        'tinh_trang_id',
        'ghi_chu',
        'local',
        'thoi_gian_van_chuyen',
    ];

    protected function casts(): array
    {
        return [
            'thoi_gian_van_chuyen' =>'datetime',
        ];
    }

    protected static function newFactory(): Factory
    {
        return LichSuDonHangFactory::new();
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function donHangs(): BelongsTo
    {
        return $this->belongsTo(DonHang::class, 'don_hang_id');
    }

    public function tinhTrangs(): BelongsTo
    {
        return $this->belongsTo(TinhTrangDon::class, 'tinh_trang_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}