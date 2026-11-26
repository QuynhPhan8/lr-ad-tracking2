<?php

namespace App\Exports;

use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KhachHangExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $khachhang;
    public function __construct($khachhang)
    {
        $this->khachhang = $khachhang;
    }

    public function collection()
    {
        return $this->khachhang;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tên Khách Hàng',
            'Số điện thoại',
            'Địa chỉ',

        ];
    }

    public function map($khachhang): array
    {
        return [
            $khachhang->id,
            $khachhang->ten,
            $khachhang->so_dien_thoai,
            $khachhang->dia_chi, 
        ];
    }
}
