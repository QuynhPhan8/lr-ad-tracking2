<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\OrderTracking\Enums\DiaChiTuVan;
use App\Modules\OrderTracking\Enums\NguonThongTin;
use App\Modules\OrderTracking\Enums\TinhTrangTuVan;
use Auth;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhachHangTuVan extends Model
{
    use HasFactory;
    use HasUserstamps;

    protected $table = 'khach_hang_tu_van';
    protected $fillable = [
        'ngay_tiep_nhan',
        'ten',
        'link_fb',
        'so_dien_thoai',
        'nguon_lien_lac',
        'dia_chi',
        'phuong_thuc_van_chuyen',
        'tinh_trang',
        'quoc_gia_id',
        'ghi_chu',
    ];

    protected function casts(): array
    {
        return [
            'ngay_tiep_nhan' => 'datetime',
            'nguon_lien_lac' => NguonThongTin::class,
            'tinh_trang' => TinhTrangTuVan::class,
            'dia_chi' => DiaChiTuVan::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/

    /*=============================================
    =            Relationships
    =============================================*/
    public function quocGia(): BelongsTo
    {
        return $this->belongsTo(QuocGia::class, 'quoc_gia_id', 'id');
    }

    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
    public function toFormData()
    {
        //dd($this->creator);
        return [
            'id' => $this->id,
            'ngay_tiep_nhan' => $this->ngay_tiep_nhan,
            'ten' => $this->ten,
            'link_fb' => $this->link_fb,
            'so_dien_thoai' => $this->so_dien_thoai,
            'nguon_lien_lac' => $this->nguon_lien_lac,
            'dia_chi' => $this->dia_chi,
            'phuong_thuc_van_chuyen' => $this->phuong_thuc_van_chuyen,
            'tinh_trang' => $this->tinh_trang,
            'ghi_chu' => $this->ghi_chu,
            'quoc_gia_id' => $this->quoc_gia_id,
            'creator_name' => $this->creator?->name ?? Auth::user()->name,
            'updated_at' => $this->updated_at?->formatDateTime() ?? now()->formatDateTime(),
        ];
    }
}
