<?php

namespace App\Modules\OrderTracking\Controllers\DonHang;

use App\ViewModels\TableComponent\Column;

class CreateColumnsInDonHang
{
    public function createColumns($role)
    {
        if ($role === 'admin') {
            return [
                Column::make('so_van_don_noi_bo', __('Mã đơn nội bộ'))->width('230px')->sticky(),
                Column::make('so_van_don_chuyen_tiep', __('Mã đơn chuyển tiếp'))->sticky()->headerClass('whitespace-nowrap'),
                Column::make('ma_noi_dia', __('Mã giao hàng nội địa')),
                Column::make('ngay_tao', __('Ngày tạo')),
                Column::make('ten_nguoi_ban', __('Tên người bán')),
                Column::make('diem_den', __('Điểm đến')),
                Column::make('ten_mat_hang', __('Mặt hàng')),
                Column::make('ghi_chu', __('Ghi chú')),
                Column::make('loai_dich_vu', __('Loại dịch vụ')),
                Column::make('dich_vu', __('Tên dịch vụ')),
                Column::make('gross_weight', __('G.W')),
                Column::make('chargeable_weight', __('V.W')),
                Column::make('doi_tac', __('Đối tác')),
                Column::make('ten_dai_ly', __('Tên đại lý (gửi)')),
                Column::make('ten_nguoi_gui', __('Tên người gửi')),
                Column::make('loai_khach_hang', __('Loại KH')),
                Column::make('ten_nguoi_nhan', __('Tên người nhận')),
                Column::make('tinh_trang_hien_tai', __('Tình trạng hiện tại')),
                Column::make('cuoc_ban', __('Cước (đơn giá)')),
                Column::make('cuoc_ban_le', __('Cước bán lẻ')),
                Column::make('phu_thu', __('Phụ thu')),
                Column::make('giam_gia', __('Giảm giá')),
                Column::make('vat', __('VAT')),
                Column::make('tong_cuoc_ban', __('Tổng cước bán')),
                Column::make('cuoc_lalamove', __('Chi phí khác')),
                Column::make('cuoc_dai_ly', __('Cước đại lý')),
                Column::make('tien_thu_thieu', __('Tiền thu thiếu')),
                Column::make('cuoc_den_bu', __('Cước đền bù')),
                Column::make('hoa_hong', __('Hoa hồng (%)')),
                Column::make('thuong_hoa_hong', __('Thưởng')),
                Column::make('loi_nhuan', __('LN gộp trừ HH')),
                Column::make('loi_nhuan_gop_tong', __('Lợi nhuận gộp')),
                Column::make('ty_suat_loi_nhuan', __('Tỷ suất LN')),
                Column::make('khach_da_thanh_toan', __('KHTT'))->type('boolean')->width('80px'),
                Column::make('da_thanh_toan_dai_ly', __('TTĐT'))->type('boolean')->width('80px'),
                Column::make('khach_da_nhan_hang', __('Đã Giao'))->type('boolean')->width('80px'),
                Column::make('can_xuat_don', __('VAT'))->type('boolean')->width('80px'),
            ];
        }
        if ($role === 'nhan-vien') {
            return [
                Column::make('so_van_don_noi_bo', __('Mã đơn nội bộ'))->width('230px')->sticky(),
                Column::make('so_van_don_chuyen_tiep', __('Mã đơn chuyển tiếp'))->sticky()->headerClass('whitespace-nowrap'),
                Column::make('ma_noi_dia', __('Mã giao hàng nội địa')),
                Column::make('ngay_tao', __('Ngày tạo')),
                Column::make('ten_nguoi_ban', __('Tên người bán')),
                Column::make('diem_den', __('Điểm đến')),
                Column::make('ten_mat_hang', __('Mặt hàng')),
                Column::make('ghi_chu', __('Ghi chú')),
                Column::make('loai_dich_vu', __('Loại dịch vụ')),
                Column::make('dich_vu', __('Tên dịch vụ')),
                Column::make('gross_weight', __('G.W')),
                Column::make('chargeable_weight', __('V.W')),
                Column::make('doi_tac', __('Đối tác')),
                Column::make('ten_nguoi_gui', __('Tên người gửi')),
                Column::make('loai_khach_hang', __('Loại KH')),
                Column::make('ten_nguoi_nhan', __('Tên người nhận')),
                Column::make('tinh_trang_hien_tai', __('Tình trạng hiện tại')),
                Column::make('cuoc_ban', __('Cước (đơn giá)')),
                Column::make('cuoc_ban_le', __('Cước bán lẻ')),
                Column::make('phu_thu', __('Phụ thu')),
                Column::make('giam_gia', __('Giảm giá')),
                Column::make('vat', __('VAT')),
                Column::make('tong_cuoc_ban', __('Tổng cước bán')),
                Column::make('cuoc_lalamove', __('Chi phí khác')),
                Column::make('hoa_hong', __('Hoa hồng (%)')),
                Column::make('thuong_hoa_hong', __('Thưởng')),
                Column::make('khach_da_thanh_toan', __('KHTT'))->type('boolean'),
                Column::make('da_thanh_toan_dai_ly', __('TTĐT'))->type('boolean'),
                Column::make('khach_da_nhan_hang', __('Đã Giao'))->type('boolean'),
                Column::make('can_xuat_don', __('VAT'))->type('boolean'),
            ];
        }

        if ($role === 'dai-ly') {
            return [
                Column::make('so_van_don_noi_bo', __('Mã đơn nội bộ'))->width('230px')->sticky(),
                Column::make('ma_noi_dia', __('Mã giao hàng nội địa')),
                Column::make('ngay_tao', __('Ngày tạo')),
                Column::make('ten_nguoi_nhan', __('Tên người nhận')),
                Column::make('diem_den', __('Điểm đến')),
                Column::make('ten_mat_hang', __('Mặt hàng')),
                Column::make('loai_dich_vu', __('Loại dịch vụ')),
                Column::make('dich_vu', __('Tên dịch vụ')),
                Column::make('gross_weight', __('G.W')),
                Column::make('chargeable_weight', __('V.W')),
                Column::make('ghi_chu', __('Ghi chú')),
                Column::make('phu_thu', __('Phụ thu')),
                Column::make('tong_cuoc_ban', __('Tổng cước bán')),
                Column::make('khach_da_thanh_toan', __('KHTT'))->type('boolean')->width('80px'),
            ];
        }
    }

    public function createColumnsShow($role)
    {
        if ($role === 'admin') {
            return [
                Column::make('so_van_don_noi_bo', __('Mã đơn nội bộ')),
                Column::make('so_van_don_chuyen_tiep', __('Mã đơn chuyển tiếp')),
                Column::make('ngay_tao', __('Ngày tạo')),
                Column::make('ten_nguoi_ban', __('Tên người bán')),
                Column::make('cuoc_ban', __('Cước (đơn giá)')),
                Column::make('cuoc_ban_le', __('Cước bán lẻ')),
                Column::make('phu_thu', __('Phụ thu')),
                Column::make('giam_gia', __('Giảm giá')),
                Column::make('vat', __('VAT (%)')),
                Column::make('tong_cuoc_ban', __('Tổng cước bán')),
                Column::make('cuoc_lalamove', __('Chi phí khác')),
                Column::make('cuoc_dai_ly', __('Cước đại lý')),
                Column::make('tien_thu_thieu', __('Tiền thu thiếu')),
                Column::make('cuoc_den_bu', __('Cước đền bù')),
            ];
        }
        if ($role === 'nhan-vien') {
            return [
                Column::make('so_van_don_noi_bo', __('Mã đơn nội bộ')),
                Column::make('so_van_don_chuyen_tiep', __('Mã đơn chuyển tiếp')),
                Column::make('ngay_tao', __('Ngày tạo')),
                Column::make('ten_nguoi_ban', __('Tên người bán')),
                Column::make('cuoc_ban', __('Cước (đơn giá)')),
                Column::make('cuoc_ban_le', __('Cước bán lẻ')),
                Column::make('cuoc_lalamove', __('Chi phí khác')),
                Column::make('phu_thu', __('Phụ thu')),
                Column::make('giam_gia', __('Giảm giá')),
            ];
        }
    }
}
