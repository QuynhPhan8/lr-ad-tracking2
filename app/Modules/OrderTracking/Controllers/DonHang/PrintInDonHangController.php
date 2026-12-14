<?php

namespace App\Modules\OrderTracking\Controllers\DonHang;

use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\OrderTracking\Models\DiaDiem;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;

class PrintInDonHangController
{
    public function printSPM(Request $request)
    {
        $nguoiNhan = $request->input('nguoiNhan') ?? [];
        $dichVu = $request->input('dichVu') ?? [];
        $soLuong = $request->input('goiHangs');

        if ($request->input('locked_at')) {
            $ngayTao = $request->input('ngay_tao');
        } else {
            $ngayTao = $request->input('ngay_tao')
                ? Carbon::parse($request->input('ngay_tao'))->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i')
                : '';
        }

        if (! $soLuong) {
            return redirect()->route('backend.donhang.edit', $request->input('id'))
                ->flashError('Số kiện hàng không có dữ liệu.Cần nhập thêm thông tin gói hàng.');
        }

        $user = Auth::user();
        $isDaiLy = $user && $user->hasRole('dai-ly');

        if ($isDaiLy) {
            $daiLy = DaiLy::where('user_id', $user->id)->first();
            $logoUrl = filled($user->profile_photo_path) ? $user->profile_photo_url : null;
            $logoText = $daiLy?->ten_dai_ly ?: ($user->name ?? '');
            $companyName = $daiLy?->ten_dai_ly ?: ($user->name ?? '');
            $companyAddress = implode(' - ', array_filter([
                $daiLy?->dia_chi,
                $daiLy?->phone,
                'Việt Nam',
            ], fn ($value) => filled($value)));
        } else {
            $appLogo = settings()->get('site_logo');
            if (empty($appLogo)) {
                $appLogo = config('site.logo');
            }

            $logoUrl = filled($appLogo) ? asset($appLogo) : null;
            $logoText = 'AD EXPRESS';
            $companyName = 'AD EXPRESS LOGISTICS';
            $companyAddress = '17C Đoàn Kết, Phường Tân Sơn Nhì, Thành Phố Hồ Chí Minh - 0368.027.668 - Việt Nam';
        }

        $data = [
            'ngay_tao' => $ngayTao,
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'ma_chuyen_tiep' => $request->input('so_van_don_chuyen_tiep'),
            'dich_vu' => $dichVu['ten_dich_vu'] ?? '',
            'nguoiNhan' => $nguoiNhan,
            'soLuong' => count($soLuong),
            'isDaiLy' => $isDaiLy,
            'logoUrl' => $logoUrl,
            'logoText' => $logoText,
            'companyName' => $companyName,
            'companyAddress' => $companyAddress,
        ];

        return view('print_spm', $data);
    }

    public function printCongVan(Request $request)
    {
        $matHangs = $request->input('matHangs');
        $tenMatHangs = collect(is_array($matHangs) ? $matHangs : [])
            ->map(fn ($item) => is_array($item) ? ($item['ten_mat_hang'] ?? $item['ten'] ?? null) : null)
            ->filter(fn ($name) => filled($name))
            ->implode(', ');

        $data = [
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'ma_chuyen_tiep' => $request->input('so_van_don_chuyen_tiep'),
            'matHang' => $tenMatHangs,
        ];

        return view('print_cong-van', $data);
    }

    public function printLabel(Request $request)
    {
        $nguoiNhan = $request->input('nguoiNhan');
        $dichVu = $request->input('dichVu');
        $qrId = $request->input('id');
        $soLuong = $request->input('goiHangs');
        if ($request->input('locked_at')) {
            $ngayTao = $request->input('ngay_tao');
        } else {
            $ngayTao = Carbon::parse($request->input('ngay_tao'))->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
        }

        if (! $soLuong) {
            return redirect()->route('backend.donhang.edit', $request->input('id'))
                ->flashError('Số kiện hàng không có dữ liệu.Cần nhập thêm thông tin gói hàng.');
        }

        $data = [
            'ngay_tao' => $ngayTao,
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'ma_chuyen_tiep' => $request->input('so_van_don_chuyen_tiep'),
            'dich_vu' => $dichVu['ten_dich_vu'],
            'nguoiNhan' => $nguoiNhan,
            'qrId' => $qrId,
            'soLuong' => count($soLuong),
        ];
        // dd($data);
        return view('print_label', $data);
    }

    public function printBill(Request $request)
    {
        $nguoiNhan = $request->input('nguoiNhan');
        $nguoiBan = $request->input('nguoiBan');
        $nguoiGui = $request->input('nguoiGui');
        $dichVu = $request->input('dichVu');
        $goiHang = $request->input('goiHangs');
        $matHang = $request->input('matHangs');
        $daiLy = DaiLy::where('id', $request->input('dai_ly_id'))
            ->first([
                'id',
                'ten_dai_ly as ten',
                'phone as so_dien_thoai',
                'dia_chi',
            ])
            ?->toArray();

        $total = 0;
        foreach ($matHang as $mh) {
            $total += (float) $mh['tong_cong'];
        }

        if (! $goiHang) {
            return redirect()->route('backend.donhang.edit', $request->input('id'))
                ->flashError('Số kiện hàng không có dữ liệu.Cần nhập thêm thông tin gói hàng.');
        }

        if ($request->input('locked_at')) {
            $ngayTao = $request->input('ngay_tao');
        } else {
            $ngayTao = Carbon::parse($request->input('ngay_tao'))->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
        }

        $data = [
            'ten_mat_hang' => $request->input('ten_mat_hang'),
            'ngay_tao' => $ngayTao,
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'dichVu' => $dichVu,
            'nguoiNhan' => $nguoiNhan,
            'nguoiGui' => $nguoiGui ? $nguoiGui : $daiLy,
            'nguoiBan' => $nguoiBan['ten'],
            'soLuong' => count($goiHang),
            'chargeableWeight' => $request->input('chargeable_weight'),
            'grossWeight' => $request->input('gross_weight'),
            'goiHangs' => $this->splitArrayIntoGroups($goiHang),
            'tongTienMH' => $total,
            'ngayNow' => now()->formatDateTime(),
        ];
        return view('print_bill', $data);
    }

    public function printDebit(Request $request)
    {
        $qrId = $request->input('id');
        $nguoiNhan = $request->input('nguoiNhan');
        $nguoiGui = $request->input('nguoiGui');
        $nguoiBan = $request->input('nguoiBan');
        $dichVu = $request->input('dichVu');
        $goiHang = $request->input('goiHangs');
        $vat = $request->input('vat') ?? 0;
        $donGia = $request->input('don_gia') ?? 0;
        $tongCuocBan = DonHang::find($request->input('id'))->total_cuoc_ban_phu_thu;

        if ($request->input('locked_at')) {
            $ngayTao = $request->input('ngay_tao');
            $diaDiem = $request->input('dia_diem_den');
        } else {
            $ngayTao = Carbon::parse($request->input('ngay_tao'))->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
            $diemDenId = $request->input('dia_diem_den_id');
            $diaDiem = DiaDiem::find($diemDenId)->ten;
        }

        $soKiens = count($goiHang);
        $totalPrice = (float) ((100 + $vat) * $tongCuocBan) / 100;

        $data = [
            'ten_mat_hang' => $request->input('ten_mat_hang'),
            'ngay_tao' => $ngayTao,
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'ghi_chu' => $request->input('ghi_chu'),
            'vat' => $request->input('vat'),
            'diem_den' => $diaDiem,
            'dichVu' => $dichVu,
            'nguoiGui' => $nguoiGui,
            'nguoiNhan' => $nguoiNhan,
            'nguoiBanName' => $nguoiBan['ten'],
            'soLuong' => count($goiHang),
            'chargeableWeight' => Number::format($request->input('chargeable_weight') ?? 0),
            'soKiens' => $soKiens,
            'cuocBan' => Number::format($request->input('cuoc_ban')),
            'cuocBanLe' => Number::format($request->input('cuoc_ban_le')),
            'phuThu' => Number::format($request->input('phu_thu')),
            'VAT' => $vat,
            'donGia' => Number::format($donGia),
            'totalPrice' => Number::format($totalPrice),
            'ngayNow' => now()->formatDateTime(),
            'qrId' => $qrId,
        ];
        return view('print_debit', $data);
    }

    public function printInvoice(Request $request)
    {
        $nguoiNhan = $request->input('nguoiNhan');
        $dichVu = $request->input('dichVu');
        $goiHang = $request->input('goiHangs');
        $matHang = $request->input('matHangs');

        $total = 0;
        foreach ($matHang as $mh) {
            $total += (float) $mh['tong_cong'];
        }

        foreach ($goiHang as $key => $gh) {
            $goiHang[$key]['length'] = Number::format($gh['length']);
            $goiHang[$key]['width'] = Number::format($gh['width']);
            $goiHang[$key]['height'] = Number::format($gh['height']);
        }

        if (! $goiHang) {
            return redirect()->route('backend.donhang.edit', $request->input('id'))
                ->flashError('Số kiện hàng không có dữ liệu. Cần nhập thêm thông tin gói hàng.');
        }

        if ($request->input('locked_at')) {
            $ngayTao = $request->input('ngay_tao');
        } else {
            $ngayTao = Carbon::parse($request->input('ngay_tao'))->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i');
        }

        $data = [
            // 'ngay_now'=>Carbon::parse(now())->format('d/m/Y'),
            'ten_mat_hang' => $request->input('ten_mat_hang'),
            'ngay_tao' => $ngayTao,
            'ma_noi_bo' => $request->input('so_van_don_noi_bo'),
            'dichVu' => $dichVu['ten_dich_vu'],
            'nguoiNhan' => $nguoiNhan,
            'soLuong' => count($goiHang),
            'grossWeight' => Number::format($request->input('gross_weight')),
            'goiHangs' => $goiHang,
            'matHangs' => $matHang,
            'tongTienMH' => $total,
        ];
        return view('print_invoice', $data);
    }

    public function splitArrayIntoGroups($arr)
    {
        $result = [];
        $n = count($arr);
        for ($i = 0; $i < $n; $i += 5) {
            $group = array_slice($arr, $i, 5);
            $result[] = $group;
        }
        return $result;
    }

    public function printBangLuong(Request $request)
    {
        $data = $request->all();
        $data['bhyt'] = (float) ($data['bhyt'] * $data['luong_can_ban'] / 100);
        $data['bhxh'] = (float) ($data['bhxh'] * $data['luong_can_ban'] / 100);
        $data['bhtn'] = (float) ($data['bhtn'] * $data['luong_can_ban'] / 100);
        $nhan_vien_id = $data['nhan_vien_id'];
        $nv = ThongTinNguoi::find($nhan_vien_id)->ten;
        $data['nhan_vien'] = $nv;
        $data['ngay_bat_dau'] = Carbon::parse($data['ngay_bat_dau'])->format('d/m/Y');
        $data['ngay_ket_thuc'] = Carbon::parse($data['ngay_ket_thuc'])->format('d/m/Y');

        foreach ($data as $key => $value) {
            if (is_numeric($value)) {
                $data[$key] = Number::format($value);
            } else {
                continue;
            }
        }
        return view('print_bang_luong', $data);
    }
}
