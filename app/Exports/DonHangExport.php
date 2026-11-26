<?php

namespace App\Exports;

use App\Modules\OrderTracking\Models\DonHang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DonHangExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $donhang;

    public function __construct($donhang)
    {
        $this->donhang = $donhang;
    }

    public function collection()
    {
        return DonHang::with(['nguoiBanHang', 'diaDiemDen', 'nguoiGui', 'nguoiNhan', 'dichVus', 'doiTacs'])->get();
    }

    public function headings(): array
    {
        return [
            'Ngày tạo',
            'Người bán hàng',
            'Điểm đến',
            'Mặt hàng',
            'Ghi chú',
            'Loại dịch vụ',
            'Gross Weight',
            'Chargeable Weight',
            'Đối tác',
            'Mã đơn nội bộ',
            'Mã đơn chuyển tiếp',
            'Người gửi',
            'Loại khách hàng',
            'Người nhận',
            'Cước bán',
            'Phụ thu',
            'Cước lalamove',
            'Tổng cước đại lý',
            'Lợi nhuận',
            'Khách đã thanh toán',
            'Thanh toán đại lý',
            'Đã nhận hàng',

        ];
    }

    public function map($donhang): array
    {
        return [
            $donhang->ngay_tao,
            $donhang->nguoiBanHang->ten,
            $donhang->diaDiemDen->ten,
            $donhang->ten_mat_hang,
            $donhang->ghi_chu,
            $donhang->dichVus->ten,
            $donhang->gross_weight,
            $donhang->chargeable_weight,
            $donhang->doiTacs->ten,
            $donhang->so_van_don_noi_bo,
            $donhang->so_van_don_chuyen_tiep,
            $donhang->nguoiGui->ten,
            $donhang->nguoiGui->loai_khach_hang->getLabel(),
            $donhang->nguoiNhan->ten,
            $donhang->cuoc_lalamove,
            $donhang->cuoc_ban,
            $donhang->cuoc_dai_ly,
            $donhang->phu_thu,
            $donhang->loi_nhuan,
            $donhang->da_thanh_toan ? 'OK' : '',
            $donhang->da_nhan_hang ? 'OK' : '',
        ];
    }
}
