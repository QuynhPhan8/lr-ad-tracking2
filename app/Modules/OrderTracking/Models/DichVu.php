<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Enums\PhuongThucVanChuyen;
use App\Modules\OrderTracking\Factories\DichVuFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DichVu extends Model
{
    use HasFactory;
    protected $table ='dich_vus';

    protected $fillable = [
        'ten',
        'chi_nhanh',
        'phuong_thuc_van_chuyen',
        'gia_tri_tinh',
    ];

    protected static function newFactory(): Factory
    {
        return DichVuFactory::new();
    }

    protected function casts(): array
    {
        return [
            'phuong_thuc_van_chuyen' => PhuongThucVanChuyen::class,
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function donHangs(): HasMany
    {
        return $this->hasMany(DonHang::class, 'dich_vu_id', 'id');
    }
    public function phanTrams()
{
    return $this->hasMany(DichVuPhanTram::class, 'dich_vu_id');
}
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
    public function toFormData()
    {
        return [
            'ten',
            'chi_nhanh',
            'phuong_thuc_van_chuyen',
            'gia_tri_tinh',
            'phanTrams' => $this->phanTrams,
        ];
    }
}