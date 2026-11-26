<?php

namespace App\Modules\OrderTracking\Requests\BangLuong;

use App\Modules\OrderTracking\Models\BangLuong;
use Illuminate\Foundation\Http\FormRequest;

class BangLuongStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', BangLuong::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ten_bang_luong' => ['required', 'string'],
            'ngay_bat_dau' => ['required', 'date'],
            'ngay_ket_thuc' => ['required', 'date'],
            'nhan_vien_id' => ['required', 'numeric'],
            'tam_ung' => ['nullable', 'numeric'],
            'luong_can_ban' => ['nullable', 'numeric'],
            'chuyen_can' => ['nullable', 'numeric'],
            'tien_thu_thieu' => ['nullable', 'numeric'],
            'phu_cap' => ['nullable', 'numeric'],
            'phu_cap_dien_thoai' => ['nullable', 'numeric'],
            'phu_cap_xang_xe' => ['nullable', 'numeric'],
            'tang_ca' => ['nullable', 'numeric'],
            'thuong_don_thuong' => ['nullable', 'numeric'],
            'thuong_don_giam_gia' => ['nullable', 'numeric'],
            'thuong_gioi_thieu' => ['nullable', 'numeric'],
            'phan_tram_thuong' => ['nullable', 'numeric'],
            'so_don_thuong' => ['nullable', 'numeric'],
            'so_don_giam' => ['nullable', 'numeric'],
            'so_don_loi' => ['nullable', 'numeric'],
            'so_don_gioi_thieu' => ['nullable', 'numeric'],
            'doanh_thu' => ['nullable', 'numeric'],
            'doanh_thu_don_loi' => ['nullable', 'numeric'],
            'doanh_thu_don_giam_gia' => ['nullable', 'numeric'],
            'doanh_thu_gioi_thieu' => ['nullable', 'numeric'],
            'luong_thuc_lanh' => ['nullable', 'numeric'],
            'ngay_cong_chuan' => ['nullable', 'numeric'],
            'ngay_di_lam' => ['nullable', 'numeric'],
            'ngay_nghi_phep' => ['nullable', 'numeric'],
            'ngay_khong_tinh_luong' => ['nullable', 'numeric'],
            'tong_ngay_tinh_luong' => ['nullable', 'numeric'],
            'trach_nhiem' => ['nullable', 'numeric'],
            'bhxh' => ['nullable', 'numeric'],
            'bhyt' => ['nullable', 'numeric'],
            'bhtn' => ['nullable', 'numeric'],
            'thue_tncn' => ['nullable', 'numeric'],
            'ghi_chu' => ['nullable', 'string'],
            'muc_luong' => ['nullable', 'numeric'],
            'tong_thu_nhap' => ['nullable', 'numeric'],
            'tong_khau_tru' => ['nullable', 'numeric'],
            'tong_thuong' => ['nullable', 'numeric'],
            'phep_nam' => ['nullable', 'numeric'],
            'chuc_vu' => ['nullable', 'string'],
        ];
    }
}
