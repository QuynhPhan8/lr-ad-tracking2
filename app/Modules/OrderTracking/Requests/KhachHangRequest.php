<?php

namespace App\Modules\OrderTracking\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KhachHangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['nullable', 'string'],
            'ten' => ['required', 'string'],
            'so_dien_thoai' => ['nullable', 'string'],
            'loai_khach_hang' => ['required', 'string'],
            'nguoi_gui' => ['nullable', 'boolean'],
            'nguoi_nhan' => ['nullable', 'boolean'],
            'dia_chi' => ['required', 'string'],
            'post_code' => ['nullable', 'string'],
            'state' => ['nullable', 'string'],
            'nguon_khach_hang' => ['nullable', 'string'],
            'dia_diem_id' => ['required', 'numeric'],
        ];
    }

    public function attributes()
    {
        return trans_attributes('thongtinnguoi');
    }
}
