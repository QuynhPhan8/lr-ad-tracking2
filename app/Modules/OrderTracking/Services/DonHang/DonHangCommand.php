<?php

namespace App\Modules\OrderTracking\Services\DonHang;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DonHang;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DonHangCommand
{
    private $resourceName = 'đơn hàng';

    public function store(array $data)
    {
        $dataTinhTrang = Arr::get($data, 'tinhTrangs', []);
        $dataMatHang = Arr::get($data, 'matHangs', []);
        $goiHangs = Arr::get($data, 'goiHangs', []);

        $existed = DonHang::query()
            ->where('so_van_don_noi_bo', $data['so_van_don_noi_bo']);
        if (! is_null($data['so_van_don_chuyen_tiep'])) {
            $existed = $existed->orWhere('so_van_don_chuyen_tiep', $data['so_van_don_chuyen_tiep']);
        }

        if ($existed->exists()) {
            throw new GeneralException(__('Đã có đơn hàng này'));
        }

        $data['ngay_tao'] = Carbon::parse($data['ngay_tao'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');

        $weight = 0;
        foreach ($goiHangs as $goi) {
            $weight += (float) $goi['weight'];
        }
        $data['gross_weight'] = $weight;

        DB::beginTransaction();
        try {
            if (($data['cuoc_dai_ly'] ?? 0) == 0) {
                $data['loi_nhuan'] = 0;
            } else {
                unset($data['loi_nhuan']);
            }

            $item = DonHang::create($data);

            foreach ($goiHangs as $goi) {
                $pendingPhotos = Arr::get($goi, 'pending_photos', []);

                $data = Arr::except($goi, [
                    'id',
                    'pending_photos',
                    'removed_photos',
                    'photo_urls',
                ]);

                $goiHang = $item->goiHangs()->create($data);

                foreach ($pendingPhotos as $photo) {
                    if ($photo instanceof UploadedFile) {
                        $goiHang->addMedia(
                            'photos',
                            $photo,
                            "don-hangs/{$item->id}/goi-hangs/{$goiHang->id}"
                        );
                    }
                }
            }

            for ($i = 0; $i < count($dataTinhTrang); $i++) {
                if ($i === 0) {
                    $dataTinhTrang[$i]['thoi_gian_van_chuyen'] = Carbon::parse($dataTinhTrang[$i]['thoi_gian_van_chuyen'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');
                }
                $item->tinhTrangs()->attach($dataTinhTrang[$i]['tinh_trang_id'], [
                    'thoi_gian_van_chuyen' => $dataTinhTrang[$i]['thoi_gian_van_chuyen'],
                    'local' => $dataTinhTrang[$i]['local'],
                    'ghi_chu' => $dataTinhTrang[$i]['ghi_chu'],
                ]);
            }

            foreach ($dataMatHang as $matHang) {
                $item->matHangs()->attach($matHang['mat_hang_id'], [
                    'so_luong' => $matHang['so_luong'],
                    'dia_diem_id' => $matHang['dia_diem_id'],
                    'don_vi' => $matHang['don_vi'],
                    'don_gia' => $matHang['don_gia'],
                    'tong_cong' => $matHang['tong_cong'],
                    'ghi_chu' => $matHang['ghi_chu'],
                ]);
            }

            $item->tinh_trang_hien_tai = $item->tinhTrangHienTai()->ten;
            $item->save();

            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('create', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function update(DonHang $item, array $data): DonHang
    {
        $dataTinhTrang = Arr::get($data, 'tinhTrangs', []);
        $dataMatHang = Arr::get($data, 'matHangs', []);
        $goiHangs = Arr::get($data, 'goiHangs', []);

        $existed = false;
        if ($item['id']) {
            $query = DonHang::query()
                ->where('id', '!=', $item['id'])
                ->where(function ($query) use ($data) {
                    $query->where('so_van_don_noi_bo', $data['so_van_don_noi_bo']);
                    if (! is_null($data['so_van_don_chuyen_tiep'])) {
                        $query->orWhere('so_van_don_chuyen_tiep', $data['so_van_don_chuyen_tiep']);
                    }
                });
            $existed = $query->exists();
        }
        if ($existed) {
            throw new GeneralException(__('Đã có đơn hàng này'));
        }

        $weight = 0;
        foreach ($goiHangs as $goi) {
            $weight += (float) $goi['weight'];
        }
        $data['gross_weight'] = $weight;

        $data['ngay_tao'] = Carbon::parse($data['ngay_tao'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');


        DB::beginTransaction();
        try {
            if (($data['cuoc_dai_ly'] ?? 0) == 0) {
                $data['loi_nhuan'] = 0;
            }

            $item->update($data);

            foreach ($goiHangs as $goi) {
                $id = Arr::get($goi, 'id');

                $pendingPhotos = Arr::get($goi, 'pending_photos', []);
                $removedPhotos = Arr::get($goi, 'removed_photos', []);

                $data = Arr::except($goi, [
                    'pending_photos',
                    'removed_photos',
                    'photo_urls',
                ]);

                $goiHang = $id
                    ? $item->goiHangs()->updateOrCreate(
                        ['id' => $id],
                        $data
                    )
                    : $item->goiHangs()->create($data);

                foreach ($removedPhotos as $path) {
                    if (in_array($path, $goiHang->photos ?? [], true)) {
                        $goiHang->removeMedia('photos', $path);
                    }
                }

                foreach ($pendingPhotos as $photo) {
                    if ($photo instanceof \Illuminate\Http\UploadedFile) {
                        $goiHang->addMedia(
                            'photos',
                            $photo,
                            "don-hangs/{$item->id}/goi-hangs/{$goiHang->id}"
                        );
                    }
                }
            }

            foreach ($dataTinhTrang as $tinhtrang) {
                if (isset($tinhtrang['id'])) {

                    $item->tinhTrangs()->updateExistingPivot($tinhtrang['tinh_trang_id'], [
                        'thoi_gian_van_chuyen' => $tinhtrang['thoi_gian_van_chuyen_form'],
                        'local' => $tinhtrang['local'],
                        'ghi_chu' => $tinhtrang['ghi_chu'],
                    ]);
                } else {
                    $item->tinhTrangs()->attach($tinhtrang['tinh_trang_id'], [
                        'thoi_gian_van_chuyen' => $tinhtrang['thoi_gian_van_chuyen_form'],
                        'local' => $tinhtrang['local'],
                        'ghi_chu' => $tinhtrang['ghi_chu'],
                    ]);
                }
            }

            $pivot = [];
            foreach ($dataMatHang as $matHang) {
                $pivot[$matHang['mat_hang_id']]
                    = [
                        'so_luong' => $matHang['so_luong'],
                        'dia_diem_id' => $matHang['dia_diem_id'],
                        'don_vi' => $matHang['don_vi'],
                        'don_gia' => $matHang['don_gia'],
                        'tong_cong' => $matHang['tong_cong'],
                        'ghi_chu' => $matHang['ghi_chu'],
                    ];
            }
            $item->matHangs()->sync($pivot);
            // dd($item->tinhTrangHienTai());
            $item->tinh_trang_hien_tai = $item->tinhTrangHienTai()?->ten;
            $item->save();

            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('update', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function delete(DonHang $item)
    {
        try {
            if ($item->trashed()) {
                $item->forceDelete();
            } else {
                $item->delete();
            }
        } catch (QueryException $ex) {
            if ($ex->getCode() == '23000') {
                throw new IntegrityConstraintViolationOnDeleteException($ex);
            }
        } catch (\Exception $e) {
            throw new GeneralCrudException('delete', __($this->resourceName), $e);
        }

        return $item;
    }

    public function restore(DonHang $item)
    {
        try {
            if ($item->restore()) {
                // log activity
            }
        } catch (\Exception $ex) {
            throw new GeneralCrudException('restore', __($this->resourceName), $ex);
        }

        return $item;
    }

    public function updateGrossWeight(DonHang $donHang)
    {
        $goiHangs = $donHang->goiHangs()->select('id', 'weight')->get()->toArray();

        $weight = 0;
        foreach ($goiHangs as $goi) {
            $weight += (float) $goi['weight'];
        }

        $donHang->gross_weight = $weight;
        $donHang->save();
    }

    public function quickUpdated(DonHang $item, array $data)
    {
        $dataTinhTrang = Arr::get($data, 'tinhTrangs', []);
        $data['ngay_tao'] = Carbon::parse($data['ngay_tao'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');
        $existed = false;
        if ($item['id']) {
            $query = DonHang::query()
                ->where('id', '!=', $item['id'])
                ->where(function ($query) use ($data) {
                    $query->where('id', $data['id']);
                    if (! is_null($data['so_van_don_chuyen_tiep'])) {
                        $query->orWhere('so_van_don_chuyen_tiep', $data['so_van_don_chuyen_tiep']);
                    }
                });
            $existed = $query->exists();
        }
        if ($existed) {
            throw new GeneralException(__('Đã có đơn hàng này'));
        }

        $existed2 = false;
        $tinhTrangIds = $item->tinhTrangs->pluck('id');
        foreach ($tinhTrangIds as $id) {
            if ($dataTinhTrang['tinh_trang_id'] === $id) {
                $existed2 = true;
                break;
            }
        }
        if ($existed2) {
            throw new GeneralException(__('Đã có lịch sử này'));
        }

        DB::beginTransaction();
        try {

            $item->update($data);

            $pivot1 = [];
            if (! is_null($dataTinhTrang['tinh_trang_id'])) {
                $dataTinhTrang['thoi_gian_van_chuyen'] = Carbon::parse($dataTinhTrang['thoi_gian_van_chuyen'])->format('Y-m-d H:i:s');
                $pivot1[$dataTinhTrang['tinh_trang_id']]
                    = [
                        'thoi_gian_van_chuyen' => $dataTinhTrang['thoi_gian_van_chuyen'],
                    ];
            }
            $item->tinhTrangs()->attach($pivot1);

            $item->tinh_trang_hien_tai = $item->tinhTrangHienTai()->ten;

            if ($item->cuoc_dai_ly > 0) {
                $tongCuocBan = $item->cuoc_ban
                    + $item->cuoc_ban_le
                    + $item->phu_thu
                    - $item->giam_gia;

                $tongCuocBanVAT = $tongCuocBan * (1 + ($item->vat ?? 0) / 100);

                $item->loi_nhuan_gop_tong = $tongCuocBanVAT
                    - $item->cuoc_lalamove
                    - $item->cuoc_dai_ly
                    - $item->cuoc_den_bu;
                $item->loi_nhuan = $item->loi_nhuan_gop_tong - $item->thuong_hoa_hong;

                $item->ty_suat_loi_nhuan = $tongCuocBanVAT > 0
                    ? round(($item->loi_nhuan_gop_tong / $tongCuocBanVAT) * 100, 2)
                    : 0;
            } else {
                $item->loi_nhuan_gop_tong = 0;
                $item->loi_nhuan = 0;
                $item->ty_suat_loi_nhuan = 0;
            }

            $item->save();
            DB::commit();
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralCrudException('update', __($this->resourceName), $ex);
        }

        return $item;
    }
}
