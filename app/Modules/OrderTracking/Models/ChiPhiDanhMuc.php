<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\ChiPhiDanhMucFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChiPhiDanhMuc extends Model
{
    use HasFactory;

    protected $table ='chi_phi_danh_muc';

    protected $fillable = [
        'ten',
    ];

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
    public function phieuThu(): HasMany
    {
        return $this->hasMany(ChiPhiPhieu::class, 'danh_muc_chi_phi_id');
    }

    public function hangMuc(): HasMany
    {
        return $this->hasMany(ChiPhiHangMuc::class, 'danh_muc_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}