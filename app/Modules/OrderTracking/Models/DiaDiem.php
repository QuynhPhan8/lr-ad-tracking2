<?php
namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Factories\DiaDiemFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiaDiem extends Model
{
    use HasFactory;

    protected $table ='dia_diems';

    protected $fillable = [
        'ten',
        'thu_tu',
    ];

    protected static function newFactory(): Factory
    {
        return DiaDiemFactory::new();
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
    public function donHangDen(): HasMany
    {
        return $this->hasMany(DonHang::class, 'dia_diem_den_id', 'id');
    }

    public function donHangDi(): HasMany
    {
        return $this->hasMany(DonHang::class, 'dia_diem_di_id', 'id');
    }
    public function kienHangs(): HasMany
    {
        return $this->hasMany(ThongTinKienHang::class, 'dia_diem_id', 'id');
    }
    public function khachHang(): HasMany
    {
        return $this->hasMany(ThongTinNguoi::class, 'dia_diem_id', 'id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}