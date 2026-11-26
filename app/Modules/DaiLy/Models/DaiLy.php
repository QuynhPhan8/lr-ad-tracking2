<?php

namespace App\Modules\DaiLy\Models;

use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DaiLy extends Model
{
    use HasFactory;
    use HasUserstamps;

    protected $table = 'dai_ly_user';

    protected $fillable = [
        'user_id',
        'nguoi_gioi_thieu_id',
        'phone',
        'ten_dai_ly',
        'ten_nguoi_dai_dien',
        'dia_chi',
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

    public function nguoiGioiThieu(): BelongsTo
    {
        return $this->belongsTo(ThongTinNguoi::class, 'nguoi_gioi_thieu_id', 'id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/

    public function toFromData(){
        return [
            'user_id'=>$this->user_id,
            'ten_nguoi_dai_dien' => $this->ten_nguoi_dai_dien,
            'phone' =>$this->phone,
            'dia_chi'=>$this->dia_chi,
        ];
    }
}