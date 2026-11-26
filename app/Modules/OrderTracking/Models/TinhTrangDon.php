<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\TinhTrangDonFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TinhTrangDon extends Model
{
    use HasFactory;

    protected $table ='tinh_trang_dons';

    protected $fillable = [
        'ten',
        'thu_tu',
    ];

    protected static function newFactory(): Factory
    {
        return TinhTrangDonFactory::new();
    }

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
    public function donHangs(): BelongsToMany
    {
        return $this->belongsToMany(DonHang::class, 'lich_su_don_hangs', 'tinh_trang_id', 'don_hang_id')
            ->withPivot(['ghi_chu','local','thoi_gian_van_chuyen']);
    }
    public function lichSu(): HasMany
    {
        return $this->hasMany(LichSuDonHang::class, 'tinh_trang_id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}