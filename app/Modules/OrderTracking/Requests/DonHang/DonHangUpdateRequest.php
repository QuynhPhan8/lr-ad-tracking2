<?php
namespace App\Modules\OrderTracking\Requests\DonHang;

use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Foundation\Http\FormRequest;

class DonHangUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->item);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ten_mat_hang' => ['required', 'string'],
            'ghi_chu' => ['nullable', 'string'],
            'so_van_don_noi_bo' => ['required', 'string'],
            'so_van_don_chuyen_tiep' => ['nullable', 'string'],
            'ma_noi_dia' => ['nullable', 'string'],
            'nguon_khach_hang' => ['nullable', 'string'],
            'da_thanh_toan_dai_ly' => ['nullable', 'boolean'],
            'da_thanh_toan' => ['nullable', 'boolean'],
            'da_nhan_hang' => ['nullable', 'boolean'],
            'can_xuat_don'=> ['nullable', 'boolean'],
            'don_hang_loi'=> ['nullable', 'boolean'],
            'don_giam_gia'=> ['nullable', 'boolean'],
            'don_gioi_thieu'=> ['nullable', 'boolean'],
            'ngay_tao' => ['nullable', 'date'],
            'thoi_gian_giao_du_kien' => ['nullable', 'string'],
            'dia_diem_den_id' => ['required', 'numeric'],
            'doi_tac_id' => ['nullable', 'numeric'],
            'chargeable_weight' => ['nullable', 'numeric'],
            'don_gia' => ['nullable', 'numeric'],
            'hoa_hong' => ['nullable', 'numeric'],
            'thuong_hoa_hong' => ['nullable', 'numeric'],
            'vat' => ['nullable', 'numeric'],
            'cuoc_lalamove' => ['nullable', 'numeric'],
            'cuoc_ban' => ['nullable', 'numeric'],
            'cuoc_ban_le' => ['nullable', 'numeric'],
            'cuoc_dai_ly' => ['nullable', 'numeric'],
            'phu_thu' => ['nullable', 'numeric'],
            'giam_gia' => ['nullable', 'numeric'],
            'loi_nhuan' => ['nullable', 'numeric'],
            'ty_suat_loi_nhuan' => ['nullable', 'numeric'],
            'loi_nhuan_gop_tong' => ['nullable', 'numeric'],
            'cuoc_den_bu' => ['nullable', 'numeric'],
            'tien_thu_thieu' => ['nullable', 'numeric'],
            'tinh_trang_hien_tai' =>  ['nullable', 'string'],
            'tinhTrangs' => ['nullable', 'array'],
            'matHangs' => ['nullable', 'array'],
            'goiHangs' => ['nullable', 'array'],
            'dich_vu_id' => ['required', 'numeric'],
            'nguoi_gui_id' => ['nullable', 'numeric'],
            'dai_ly_id' => ['nullable', 'numeric'],
            'nguoi_ban_hang_id' => ['required', 'numeric'],
            'nguoi_nhan_id' => ['required', 'numeric'],
            'nguoiNhan' => ['nullable', 'array'],
            'nguoiGui' => ['nullable', 'array'],
            'nguoiBan' => ['nullable', 'array'],
            'daiLy' => ['nullable', 'array'],
            'dichVu' => ['nullable', 'array'],
        ];
    }
    public function attributes()
    {
        return trans_attributes('don_hangs');
    }
}
