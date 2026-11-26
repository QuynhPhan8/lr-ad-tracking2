<?php

namespace App\Modules\OrderTracking\Models;

use App\Modules\OrderTracking\Policies\BangLuongPolicy;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class BangLuong extends Model
{
    use HasFactory;

    protected $table = 'bang_luongs';

    protected $fillable = [
        'ten_bang_luong',
        'nhan_vien_id',
        'chuc_vu',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'tam_ung',
        'luong_can_ban',
        'phu_cap',
        'chuyen_can',
        'tang_ca',
        'tien_thu_thieu',
        'thuong_don_thuong',
        'thuong_don_giam_gia',
        'thuong_gioi_thieu',
        'phan_tram_thuong',
        'doanh_thu',
        'doanh_thu_don_giam_gia',
        'doanh_thu_don_loi',
        'doanh_thu_gioi_thieu',
        'luong_thuc_lanh',
        'so_don_thuong',
        'so_don_giam',
        'so_don_loi',
        'so_don_gioi_thieu',
        'ngay_cong_chuan',
        'ngay_di_lam',
        'ngay_nghi_phep',
        'ngay_khong_tinh_luong',
        'tong_ngay_tinh_luong',
        'phu_cap_xang_xe',
        'phu_cap_dien_thoai',
        'trach_nhiem',
        'bhxh',
        'bhyt',
        'bhtn',
        'thue_tncn',
        'ghi_chu',
        'muc_luong',
        'tong_thu_nhap',
        'tong_khau_tru',
        'tong_thuong',
        'phep_nam',
    ];

    protected function casts(): array
    {
        return [
            'mgay_bat_dau' => 'datetime',
            'mgay_ket_thuc' => 'datetime',
        ];
    }

    /*=============================================
    =            Attributes
    =============================================*/
    /*=============================================
    =            Relationships
    =============================================*/
    public function nhanViens(): BelongsTo
    {
        return $this->belongsTo(ThongTinNguoi::class, 'nhan_vien_id', 'id');
    }
    /*=============================================
    =            Scopes
    =============================================*/

    /*=============================================
    =            Methods
    =============================================*/
    public function toFormData()
    {
        $role = BangLuongPolicy::checkUser(Auth::user());
        if ($role === 'nhan-vien') {
            $ten_nhan_vien = $this->nhanViens->ten;
            $ngay_bat_dau = Carbon::parse($this->ngay_bat_dau)->formatDateTime();
            $ngay_ket_thuc = Carbon::parse($this->ngay_ket_thuc)->formatDateTime();
        } else {
            $ten_nhan_vien = $this->nhan_vien_id;
            $ngay_bat_dau = $this->ngay_bat_dau;
            $ngay_ket_thuc = $this->ngay_ket_thuc;
        }
        return [
            'id' => $this->id,
            'ten_bang_luong' => $this->ten_bang_luong,
            'ngay_bat_dau' => $ngay_bat_dau,
            'ngay_ket_thuc' => $ngay_ket_thuc,
            'nhan_vien_id' => $ten_nhan_vien,
            'chuc_vu' => $this->chuc_vu,
            'tam_ung' => $this->tam_ung ?? 0,
            'luong_can_ban' => $this->luong_can_ban ?? 0,
            'chuyen_can' => $this->chuyen_can ?? 0,
            'tien_thu_thieu' => $this->tien_thu_thieu ?? 0,
            'phu_cap' => $this->phu_cap ?? 0,
            'phu_cap_xang_xe' => $this->phu_cap_xang_xe ?? 0,
            'phu_cap_dien_thoai' => $this->phu_cap_dien_thoai ?? 0,
            'tang_ca' => $this->tang_ca ?? 0,
            'thuong_don_thuong' => $this->thuong_don_thuong ?? 0,
            'thuong_don_giam_gia' => $this->thuong_don_giam_gia ?? 0,
            'thuong_gioi_thieu' => $this->thuong_gioi_thieu ?? 0,
            'phan_tram_thuong' => $this->phan_tram_thuong ?? 0,
            'doanh_thu' => $this->doanh_thu ?? 0,
            'doanh_thu_don_giam_gia' => $this->doanh_thu_don_giam_gia ?? 0,
            'doanh_thu_don_loi' => $this->doanh_thu_don_loi ?? 0,
            'doanh_thu_gioi_thieu' => $this->doanh_thu_gioi_thieu ?? 0,
            'luong_thuc_lanh' => $this->luong_thuc_lanh ?? 0,
            'so_don_thuong' => $this->so_don_thuong ?? 0,
            'so_don_giam' => $this->so_don_giam ?? 0,
            'so_don_loi' => $this->so_don_loi ?? 0,
            'so_don_gioi_thieu' => $this->so_don_gioi_thieu ?? 0,
            'ngay_cong_chuan' => $this->ngay_cong_chuan ?? 0,
            'ngay_di_lam' => $this->ngay_di_lam ?? 0,
            'ngay_nghi_phep' => $this->ngay_nghi_phep ?? 0,
            'ngay_khong_tinh_luong' => $this->ngay_khong_tinh_luong ?? 0,
            'tong_ngay_tinh_luong' => $this->tong_ngay_tinh_luong ?? 0,
            'trach_nhiem' => $this->trach_nhiem ?? 0,
            'bhxh' => $this->bhxh ?? 0,
            'bhyt' => $this->bhyt ?? 0,
            'bhtn' => $this->bhtn ?? 0,
            'thue_tncn' => $this->thue_tncn ?? 0,
            'ghi_chu' => $this->ghi_chu,
            'muc_luong' => $this->muc_luong ?? 0,
            'tong_thu_nhap' => $this->tong_thu_nhap ?? 0,
            'tong_khau_tru' => $this->tong_khau_tru ?? 0,
            'tong_thuong' => $this->tong_thuong ?? 0,
            'phep_nam' => $this->phep_nam ?? 0,
        ];
    }
}
