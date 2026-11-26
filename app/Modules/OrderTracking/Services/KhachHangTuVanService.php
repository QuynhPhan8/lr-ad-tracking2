<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Core\Models\Scopes\DistinctMonths;
use App\Modules\Core\Models\Scopes\FilterInMonth;
use App\Modules\Core\Models\Scopes\FilterWhere;
use App\Modules\Core\Models\Transforms\AsMonthOption;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use App\Modules\OrderTracking\Models\KhachHangTuVan;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KhachHangTuVanService
{
    private $resourceName = 'Khách hàng tư vấn';

    public function getList(array $request)
    {
        $query = KhachHangTuVan::query()
            ->with('quocGia')
            ->select([
                'khach_hang_tu_van.*',
                'creators.name as creator_name',
            ])
            ->join('users as creators', 'khach_hang_tu_van.created_by', '=', 'creators.id')
            ->filterBy(
                new FilterWhere('khach_hang_tu_van.created_by', Arr::get($request, 'filter.user')),
                new FilterWhere('khach_hang_tu_van.tinh_trang', Arr::get($request, 'filter.status')),
                new FilterWhere('khach_hang_tu_van.nguon_lien_lac', Arr::get($request, 'filter.nguon')),
                new FilterInMonth('ngay_tiep_nhan', Arr::get($request, 'filter.month')),
            )
            ->orderBy('ngay_tiep_nhan', 'desc');

        $list = $query->paginate(20);

        /** @var LengthAwarePaginator $list */
        return $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ngay_tiep_nhan' => $item->ngay_tiep_nhan?->formatDateTime(),
                'ten' => $item->ten,
                'so_dien_thoai' => $item->so_dien_thoai,
                'nguon_lien_lac' => $item->nguon_lien_lac?->getLabel(),
                'dia_chi' => $item->dia_chi,
                'phuong_thuc_van_chuyen' => $item->phuong_thuc_van_chuyen,
                'tinh_trang' => $item->tinh_trang?->getLabel(),
                'quoc_gia' => $item->quocGia->ten ?? null,
                'ghi_chu' => $item->ghi_chu,
                'creator_name' => $item->creator_name,
                'updated_at' => $item->updated_at?->formatDateTime(),
            ];
        });
    }

    public function findById(int $id)
    {
        return KhachHangTuVan::find($id);
    }

    public function getPublishedMonths()
    {
        return KhachHangTuVan::query()
            ->tap(new DistinctMonths('ngay_tiep_nhan'))
            ->get()
            ->transform(new AsMonthOption())
            ->tap(function (Collection $collection) {
                if ($collection->doesntContain('value', 'current')) {
                    $collection->prepend(SelectOption::make(__('Tháng này'), 'current'));
                }
            })
            ->prepend(SelectOption::make(__('Tất cả các ngày')))
            ->all();
    }

    public function store(array $data)
    {
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = KhachHangTuVan::create($data);
        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(KhachHangTuVan $khachHangTuVan, array $data)
    {
        if (blank($data)) {
            return $khachHangTuVan;
        }
        $data['ngay_tiep_nhan'] = Carbon::parse($data['ngay_tiep_nhan'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');

        try {
            $khachHangTuVan->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $khachHangTuVan;
    }

    public function quickUpdated(KhachHangTuVan $khachHangTuVan, array $data)
    {

        if (blank($data)) {
            return $khachHangTuVan;
        }

        try {
            $data['ngay_tiep_nhan'] = Carbon::parse($data['ngay_tiep_nhan'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');
            $khachHangTuVan->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $khachHangTuVan;
    }

    public function delete(KhachHangTuVan $khachHangTuVan): bool
    {
        DB::beginTransaction();

        try {

            $khachHangTuVan->delete();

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
