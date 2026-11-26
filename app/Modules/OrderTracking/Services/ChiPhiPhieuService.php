<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Core\Const\TimeIntervals;
use App\Modules\Core\Models\Scopes\DistinctMonths;
use App\Modules\Core\Models\Scopes\FilterInMonth;
use App\Modules\Core\Models\Scopes\FilterSearch;
use App\Modules\Core\Models\Scopes\FilterWhereHas;
use App\Modules\Core\Models\Transforms\AsMonthOption;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use App\Modules\OrderTracking\Const\ChiPhiCacheKey;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use Cache;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;

class ChiPhiPhieuService
{
    private $resourceName = 'phiếu chi phí';

    public function getList(array $request)
    {
        $query = ChiPhiPhieu::query()
            ->with('danhMuc', 'chiPhis')
            ->when(Arr::get($request, 'filter.hangmuc'), function ($query, $chiPhiId) {
                $query->whereHas('chiPhis', function ($q) use ($chiPhiId) {
                    $q->where('chi_phi_hang_muc.id', $chiPhiId);
                });
            })
            ->when(
                blank(Arr::get($request, 'filter.month')),
                fn ($q) => $q->whereYear('ngay_tao', now()->year)
                    ->whereMonth('ngay_tao', now()->month)
            )
            ->filterBy(
                new FilterSearch('ten', Arr::get($request, 'search')),
                new FilterWhereHas('danhMuc', Arr::get($request, 'filter.danhmuc')),
                new FilterInMonth('ngay_tao', Arr::get($request, 'filter.month')),
            )
            ->tap(function ($query) use ($request) {
                match (Arr::get($request, 'sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    default => $query->latest('id'),
                };
            })
            ->orderBy('id', 'desc');
        $total_tong_tien = $query->clone()->sum('tong_tien');

        $list = $query->paginate(20);
        /** @var LengthAwarePaginator $list */
        $listData = $list->through(function ($item) {
            return [
                'id' => $item->id,
                'ten' => $item->ten,
                'danh_muc' => $item->danhMuc?->ten,
                'ngay_tao' => $item->ngay_tao->formatDateTime(),
                'ngay_su_dung' => $item->ngay_su_dung?->formatDateTime(),
                // 'ngay_bat_dau' => $item->ngay_bat_dau?->formatDateTime(),
                // 'ngay_ket_thuc' => $item->ngay_ket_thuc?->formatDateTime(),
                'tong_tien' => Number::format($item->tong_tien),
            ];
        });

        return [
            'listData' => $listData,
            'footer' => [
                'sum' => [
                    'tong_tien' => Number::format($total_tong_tien),
                ],
            ],
        ];
    }

    public function findById(int $id)
    {
        return ChiPhiPhieu::find($id);
    }

    public function getListChiPhi(int $phieu_id)
    {
        $query = DB::table('chi_phi_hang_muc as cp')
            ->join('chi_phi_phieu_chi_tiet as ct', 'cp.id', '=', 'ct.chi_phi_id')
            ->where('ct.phieu_chi_phi_id', '=', $phieu_id)
            ->get();

        return $query->map(function ($item) {
            return [
                'id' => $item->id,
                'chi_phi_id' => $item->chi_phi_id,
                'ten_chi_phi' => $item->ten,
                'so_tien' => $item->so_tien,
            ];
        });
    }

    public function getPublishedMonths()
    {
        $monthKey = now()->format('Ym');

        /** @var array */
        return Cache::rememberWithGroup(
            ChiPhiCacheKey::Group,
            ChiPhiCacheKey::PublishedMonths . ':' . $monthKey,
            TimeIntervals::Month,
            function () {
                return ChiPhiPhieu::query()
                    ->tap(new DistinctMonths('ngay_tao'))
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
        );
    }

    public function store(array $data)
    {
        $dataChiPhi = $data['chiPhis'];
        if (blank($data)) {
            return null;
        }

        $data['ngay_tao'] = Carbon::parse($data['ngay_tao'])->setTimezone('Asia/Ho_Chi_Minh')->format('Y-m-d H:i:s');

        $item = null;

        try {
            $item = ChiPhiPhieu::create($data);

            foreach ($dataChiPhi as $chiPhi) {
                $item->chiPhis()->attach($chiPhi['chi_phi_id'], [
                    'so_tien' => $chiPhi['so_tien'],
                ]);
            }


        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(ChiPhiPhieu $chiPhiPhieu, array $data)
    {
        $dataChiPhi = $data['chiPhis'];
        if (blank($data)) {
            return $chiPhiPhieu;
        }

        try {
            $chiPhiPhieu->update($data);

            $pivot = [];
            foreach ($dataChiPhi as $chiPhi) {
                $pivot[$chiPhi['chi_phi_id']]
                    = [
                        'so_tien' => $chiPhi['so_tien'],
                    ];
            }
            $chiPhiPhieu->chiPhis()->sync($pivot);

        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $chiPhiPhieu;
    }

    public function delete(ChiPhiPhieu $chiPhiPhieu): bool
    {
        DB::beginTransaction();

        try {
            $chiPhiPhieu->delete();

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
        $query = ChiPhiPhieu::query()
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
