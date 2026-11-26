<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\ChiPhiHangMucFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChiPhiHangMuc extends Model
{
    use HasFactory;

    protected $table ='chi_phi_hang_muc';

    protected $fillable = [
        'ten',
        'danh_muc_id',
    ];

    // protected static function newFactory(): Factory
    // {
    //     return ChiPhiHangMucFactory::new();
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
    public function phieuThuChiPhi(): BelongsToMany
    {
        return $this->belongsToMany(ChiPhiPhieu::class, 'chi_phi_phieu_chi_tiet', 'chi_phi_id', 'phieu_chi_phi_id')
            ->withPivot(['so_tien']);
    }

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(ChiPhiDanhMuc::class, 'danh_muc_id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}