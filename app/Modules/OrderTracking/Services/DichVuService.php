<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\GeneralException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\OrderTracking\Models\DichVu;
use App\Modules\OrderTracking\Models\DonHang;
use Illuminate\Database\QueryException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DichVuService
{
    private $resourceName = 'Dịch vụ';

    public function getList()
    {
        $query = DichVu::query();

        $list = $query->paginate();

        /** @var LengthAwarePaginator $list */
        $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'chi_nhanh' => $item->chi_nhanh,
                'gia_tri_tinh' => $item->gia_tri_tinh,
                'phuong_thuc_van_chuyen' => $item->phuong_thuc_van_chuyen?->getLabel(),
            ];
        });
        return $list;
    }

    public function getDichVu(int $id)
    {
        $query = DichVu::with('phanTrams')->find($id);
        if (! $query) {
            return null;
        }

        return [
            'ten_dich_vu' => $query->ten,
            'dich_vu_id' => $query->id,
            'chi_nhanh' => $query->chi_nhanh,
            'gia_tri_tinh' => $query->gia_tri_tinh,
            'phan_trams' => $query->phanTrams,
        ];
    }

    public function findById(int $id)
    {
        return DichVu::with('phanTrams')->find($id);
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        try {
            $item = DB::transaction(function () use ($data) {

                $phanTrams = $data['phanTrams'] ?? [];
                unset($data['phanTrams']);

                $item = DichVu::create($data);

                foreach ($phanTrams as $phanTram) {
                    $item->phanTrams()->create([
                        'loai' => $phanTram['loai'],
                        'min' => $phanTram['loai'] === 'can_nang'
                            ? ($phanTram['min'] ?? 0)
                            : null,
                        'max' => $phanTram['loai'] === 'can_nang'
                            ? ($phanTram['max'] ?? null)
                            : null,
                        'ma_dieu_kien' => $phanTram['ma_dieu_kien'] ?? null,
                        'phan_tram' => $phanTram['phan_tram'] ?? 0,
                    ]);
                }

                return $item;
            });

        } catch (\Throwable $e) {
            throw new GeneralCrudException(
                'create',
                __($this->resourceName),
                $e
            );
        }

        return $item->load('phanTrams');
    }

    public function update(DichVu $dichVu, array $data)
    {
        if (blank($data)) {
            return $dichVu;
        }

        try {
            DB::transaction(function () use ($dichVu, $data) {
                $phanTrams = $data['phanTrams'] ?? [];
                unset($data['phanTrams']);

                $dichVu->update($data);
                $ids = [];

                foreach ($phanTrams as $item) {
                    $values
                    = [
                        'loai' => $item['loai'],
                        'min' => $item['loai'] === 'can_nang' ? ($item['min'] ?? 0) : null,
                        'max' => $item['loai'] === 'can_nang' ? ($item['max'] ?? null) : null,
                        'ma_dieu_kien' => $item['ma_dieu_kien'] ?? null,
                        'phan_tram' => $item['phan_tram'] ?? 0,
                    ];

                    if (! empty($item['id'])) {
                        $phanTram = $dichVu->phanTrams()->whereKey($item['id'])->firstOrFail();
                        $phanTram->update($values);
                    } else {
                        $phanTram = $dichVu->phanTrams()->create($values);
                    }

                    $ids[] = $phanTram->id;
                }

                $dichVu->phanTrams()
                    ->whereNotIn('id', $ids)
                    ->delete();
            });

        } catch (\Throwable $e) {
            throw new GeneralCrudException(
                'update',
                __($this->resourceName),
                $e
            );
        }

        return $dichVu->fresh('phanTrams');
    }

    public function delete(DichVu $dichVu): bool
    {
        $dich_vu_id = $dichVu->id;
        $existed = DonHang::query()
            ->where('dich_vu_id', $dich_vu_id)
            ->exists();

        if ($existed) {
            throw new GeneralException(__('Dịch vụ này hiện đang có trong đơn hàng. Không thể xóa'));
        }

        DB::beginTransaction();

        try {

            $dichVu->delete();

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

    public function getAsOptions(bool $hasPlaceholder = false, int $exclude = null): Collection
    {
        $query = DichVu::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('ten');

        return $query->get()
            ->map(function ($item) {
                return [
                    'label' => $item->ten,
                    'value' => $item->id,
                ];
            });
    }
}
