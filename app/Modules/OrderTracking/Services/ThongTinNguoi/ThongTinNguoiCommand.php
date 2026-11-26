<?php

namespace App\Modules\OrderTracking\Services\ThongTinNguoi;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class ThongTinNguoiCommand
{
    private $resourceName = 'thông tin';

    public function store(array $data)
    {
        // dd($data);
        if (blank($data)) {
            return null;
        }
        // if($data['so_dien_thoai']){
        //     $soDienThoai = str_replace(' ', '', $data['so_dien_thoai']);
        //     //dd($soDienThoai);
        //     $query = ThongTinNguoi::query()
        //         ->whereRaw('REPLACE(so_dien_thoai, " ", "") = ?', [$soDienThoai]);
        //     $existed = $query->exists();
        //     if ($existed) {
        //         throw new GeneralException(__('Đã có khách hàng này'));
        //     }
        // }

        $item = null;

        try {
            $item = ThongTinNguoi::create($data);
        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(ThongTinNguoi $thongTinNguoi, array $data)
    {
        if (blank($data)) {
            return $thongTinNguoi;
        }

        try {
            $nguonChanged = array_key_exists('nguon_khach_hang', $data)
                && $thongTinNguoi->nguon_khach_hang != $data['nguon_khach_hang'];

            $thongTinNguoi->update($data);

            if ($nguonChanged) {
                DonHang::where(function ($query) use ($thongTinNguoi) {
                    $query->where('nguoi_gui_id', $thongTinNguoi->id)
                        ->orWhere('nguoi_nhan_id', $thongTinNguoi->id);
                })->update([
                    'nguon_khach_hang' => $thongTinNguoi->nguon_khach_hang,
                ]);
            }
        } catch (\Throwable $e) {
            throw new GeneralCrudException(
                'update',
                __($this->resourceName),
                $e
            );
        }

        return $thongTinNguoi;
    }

    public function delete(ThongTinNguoi $thongTinNguoi): bool
    {
        $id = $thongTinNguoi->id;
        $existed = DonHang::query()
            ->where('nguoi_ban_hang_id', $id)
            ->orWhere('nguoi_gui_id', $id)
            ->orWhere('nguoi_nhan_id', $id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Người này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        DB::beginTransaction();
        try {

            $thongTinNguoi->delete();

            DB::commit();
        } catch (QueryException $ex) {
            DB::rollBack();
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GeneralCrudException('delete', __($this->resourceName), $e);
        }

        return false;
    }
}
