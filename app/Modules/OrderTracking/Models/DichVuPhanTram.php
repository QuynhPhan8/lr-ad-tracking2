<?php

namespace App\Modules\OrderTracking\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DichVuPhanTram extends Model
{
    use HasFactory;

    protected $table = 'dich_vu_phan_tram';

    protected $fillable = [
        'dich_vu_id',
        'loai',
        'min',
        'max',
        'ma_dieu_kien',
        'phan_tram',
    ];

    protected function casts(): array
    {
        return [

        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function dichVu()
    {
        return $this->belongsTo(DichVu::class, 'dich_vu_id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
}
