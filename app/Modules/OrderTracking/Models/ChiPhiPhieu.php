<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\OrderTracking\Controllers\ChiPhiPhieuController;
use App\Modules\OrderTracking\Factories\ChiPhiPhieuFactory;
use App\Modules\OrderTracking\Services\ChiPhiPhieuService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChiPhiPhieu extends Model
{
    use HasFactory;
    use HasUserstamps;

    protected $table ='chi_phi_phieu';

    protected $fillable = [
        'ten',
        'ngay_tao',
        'ngay_su_dung',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'danh_muc_chi_phi_id',
        'tong_tien',
    ];

    // protected static function newFactory(): Factory
    // {
    //     return ChiPhiPhieuFactory::new();
    // }

    protected function casts(): array
    {
        return [
            'created_at' =>'datetime',
            'ngay_tao' =>'datetime',
            'ngay_su_dung' =>'datetime',
            'ngay_bat_dau' =>'datetime',
            'ngay_ket_thuc' =>'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function chiPhis(): BelongsToMany
    {
        return $this->belongsToMany(ChiPhiHangMuc::class, 'chi_phi_phieu_chi_tiet', 'phieu_chi_phi_id', 'chi_phi_id')
            ->withPivot(['so_tien']);
    }

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(ChiPhiDanhMuc::class, 'danh_muc_chi_phi_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}