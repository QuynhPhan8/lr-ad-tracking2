<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\LichSuDonHang;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Request;

class LichSuDonHangService
{

    public function addTinhTrang(DonHang $donHang, array $data)
    {
        $existed = $donHang->tinhTrangs()
            ->where('tinh_trang_id', $data['tinh_trang_id'])
            ->exists();

        if (empty($data['thoi_gian_van_chuyen'])) {
            $data['thoi_gian_van_chuyen'] = Carbon::now();
        }

        if ($existed) {
            throw new GeneralException(__('Đơn hàng đã có tình trạng này'));
        }

        try {
            $donHang->tinhTrangs()->attach($data['tinh_trang_id'], [
                'thoi_gian_van_chuyen' => $data['thoi_gian_van_chuyen'],
                'local' => $data['local'],
                'ghi_chu' => $data['ghi_chu'],
            ]);
        } catch (\Exception $e) {
            throw new GeneralException(__('Có lỗi xảy ra khi thêm tình trạng'), $e);
        }
    }

    public function updateTinhTrang(DonHang $donHang, array $data)
    {
        $data['thoi_gian_van_chuyen'] = Carbon::parse($data['thoi_gian_van_chuyen'])->format('Y-m-d H:i:s');

        try {
            $donHang->tinhTrangs()->updateExistingPivot($data['tinh_trang_id'], [
                'thoi_gian_van_chuyen' => $data['thoi_gian_van_chuyen'],
                'local' => $data['local'],
                'ghi_chu' => $data['ghi_chu'],
            ]);
        } catch (\Exception $e) {
            throw new GeneralException(__('Có lỗi xảy ra khi cập nhật tình trạng'), $e);
        }
    }

    public function removeTinhTrang(DonHang $donHang, int $tinhTrangId)
    {
        try {
            $donHang->tinhTrangs()->detach($tinhTrangId);
        } catch (\Exception $e) {
            throw new GeneralException(__('Có lỗi xảy ra khi xoá tình trạng'), $e);
        }
    }
}
