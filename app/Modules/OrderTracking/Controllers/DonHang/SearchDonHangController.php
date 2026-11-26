<?php

namespace App\Modules\OrderTracking\Controllers\DonHang;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Services\DonHang\DonHangQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Number;

class SearchDonHangController extends Controller
{
    public function __construct(
        private DonHangQuery $donHangQuery,
    ) {}

    public function index(Request $request)
    {
        $don_hang_id = $request->input('so_van_don_noi_bo');
        $don_hang = DonHang::where('so_van_don_noi_bo', $don_hang_id)->first();

        if (! $don_hang) {
            return response()->json([
                'don_hang' => null,
                'tinh_trangs' => [],
            ]);
        }

        $tinh_trang_hien_tai = $don_hang->tinhTrangHienTai()?->ten;
        $dia_diem_den = $don_hang->diaDiemDen->ten;
        $dich_vu = $don_hang->dichVus->ten;
        $nguoiNhan = $don_hang->nguoiNhan->ten;
        $diaChiNguoiNhan = $don_hang->nguoiNhan->dia_chi;
        $tinhTrangs = $don_hang->listTinhTrangNow();
        $ngayTao = Carbon::parse($don_hang->ngay_tao)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y');

        $goiHangs = $this->donHangQuery->getGoiHang($don_hang->id)->toArray();

        foreach ($goiHangs as $key => $gh) {
            $goiHangs[$key]['length'] = Number::format($gh['length']);
            $goiHangs[$key]['width'] = Number::format($gh['width']);
            $goiHangs[$key]['height'] = Number::format($gh['height']);
            $goiHangs[$key]['weight'] = Number::format($gh['weight']);
        }

        $soKiens = count($goiHangs);

        return response()->json([
            'don_hang' => [
                'ma_don_noi_bo' => $don_hang->so_van_don_noi_bo,
                'tinh_trang_hien_tai' => $tinh_trang_hien_tai,
                'dia_diem_den' => $dia_diem_den,
                'dia_diem_di' => 'HO CHI MINH, VN',
                'ma_noi_dia' => $don_hang->ma_noi_dia,
                'ten_nguoi_nhan' => $nguoiNhan,
                'dc_nguoi_nhan' => $diaChiNguoiNhan,
                'thoi_gian_giao_du_kien' => $don_hang->thoi_gian_giao_du_kien,
                'dich_vu' => $dich_vu,
                'tong_so_kien' => $soKiens,
                'goiHangs' => $goiHangs,
                'ngay_tao' => $ngayTao,
            ],
            'tinh_trangs' => $tinhTrangs,
        ]);
    }

    public function qrIndex(int $don_hang_id)
    {
        $don_hang = DonHang::find($don_hang_id);

        if (! $don_hang) {
            return response()->json([
                'don_hang' => null,
                'tinh_trangs' => [],
            ]);
        }
        $tinh_trang_hien_tai = $don_hang->tinhTrangHienTai()?->ten;
        $dia_diem_den = $don_hang->diaDiemDen->ten;
        $dich_vu = $don_hang->dichVus->ten;
        $nguoiNhan = $don_hang->nguoiNhan->ten;
        $diaChiNguoiNhan = $don_hang->nguoiNhan->dia_chi;
        $tinhTrangs = $don_hang->listTinhTrangNow();
        $ngayTao = Carbon::parse($don_hang->ngay_tao)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y');

        $goiHangs = $this->donHangQuery->getGoiHang($don_hang->id)->toArray();

        foreach ($goiHangs as $key => $gh) {
            $goiHangs[$key]['length'] = Number::format($gh['length']);
            $goiHangs[$key]['width'] = Number::format($gh['width']);
            $goiHangs[$key]['height'] = Number::format($gh['height']);
            $goiHangs[$key]['weight'] = Number::format($gh['weight']);
        }

        $soKiens = count($goiHangs);

        $data = [
            'don_hang' => [
                'ma_don_noi_bo' => $don_hang->so_van_don_noi_bo,
                'tinh_trang_hien_tai' => $tinh_trang_hien_tai,
                'dia_diem_den' => $dia_diem_den,
                'dia_diem_di' => 'HO CHI MINH, VN',
                'ma_noi_dia' => $don_hang->ma_noi_dia,
                'ten_nguoi_nhan' => $nguoiNhan,
                'dc_nguoi_nhan' => $diaChiNguoiNhan,
                'thoi_gian_giao_du_kien' => $don_hang->thoi_gian_giao_du_kien,
                'dich_vu' => $dich_vu,
                'tong_so_kien' => $soKiens,
                'goiHangs' => $goiHangs,
                'ngay_tao' => $ngayTao,
            ],
            'tinh_trangs' => $tinhTrangs,
        ];
        return view('QRViewTraCuu', $data);
    }

    public function xemHanhTrinh(int $don_hang_id)
    {
        $don_hang = DonHang::find($don_hang_id);
        if (! $don_hang) {
            return response()->json([
                'don_hang' => null,
                'tinh_trangs' => [],
            ]);
        }
        $tinh_trang_hien_tai = $don_hang->tinhTrangHienTai()?->ten;
        $dia_diem_den = $don_hang->diaDiemDen->ten;
        $dich_vu = $don_hang->dichVus->ten;
        $nguoiNhan = $don_hang->nguoiNhan->ten;
        $diaChiNguoiNhan = $don_hang->nguoiNhan->dia_chi;
        $tinhTrangs = $don_hang->listTinhTrangNow();
        $ngayTao = Carbon::parse($don_hang->ngay_tao)->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y');

        $goiHangs = $this->donHangQuery->getGoiHang($don_hang->id)->toArray();

        foreach ($goiHangs as $key => $gh) {
            $goiHangs[$key]['length'] = Number::format($gh['length']);
            $goiHangs[$key]['width'] = Number::format($gh['width']);
            $goiHangs[$key]['height'] = Number::format($gh['height']);
            $goiHangs[$key]['weight'] = Number::format($gh['weight']);
        }

        $soKiens = count($goiHangs);

        $data = [
            'don_hang' => [
                'ma_don_noi_bo' => $don_hang->so_van_don_noi_bo,
                'tinh_trang_hien_tai' => $tinh_trang_hien_tai,
                'dia_diem_den' => $dia_diem_den,
                'dia_diem_di' => 'HO CHI MINH, VN',
                'ma_noi_dia' => $don_hang->ma_noi_dia,
                'ten_nguoi_nhan' => $nguoiNhan,
                'dc_nguoi_nhan' => $diaChiNguoiNhan,
                'thoi_gian_giao_du_kien' => $don_hang->thoi_gian_giao_du_kien,
                'dich_vu' => $dich_vu,
                'tong_so_kien' => $soKiens,
                'goiHangs' => $goiHangs,
                'ngay_tao' => $ngayTao,
            ],
            'tinh_trangs' => $tinhTrangs,
        ];
        return view('QRViewTraCuu', $data);
    }
}
