<?php

namespace App\Modules\OrderTracking\Services;

use App\Exceptions\GeneralCrudException;
use App\Exceptions\IntegrityConstraintViolationOnDeleteException;
use App\Modules\Core\Const\TimeIntervals;
use App\Modules\Core\Models\Scopes\DistinctMonths;
use App\Modules\Core\Models\Scopes\FilterInMonth;
use App\Modules\Core\Models\Scopes\FilterWhereHas;
use App\Modules\Core\Models\Transforms\AsMonthOption;
use App\Modules\Core\Models\ValueObjects\SelectOption;
use App\Modules\OrderTracking\Const\BangLuongCacheKey;
use App\Modules\OrderTracking\Const\DonHangCacheKey;
use App\Modules\OrderTracking\Models\BangLuong;
use App\Modules\OrderTracking\Models\DonHang;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Cache;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;

class BangLuongService
{
    private $resourceName = 'thông tin lương';

    public function getList(array $request)
    {
        $query = BangLuong::query()
            ->with(['nhanViens'])
            ->filterBy(
                new FilterWhereHas('nhanViens', Arr::get($request, 'filter.nhanvien')),
                new FilterInMonth('ngay_ket_thuc', Arr::get($request, 'filter.month')),
            )
            ->orderBy('created_at', 'desc');

        $user = Auth::user();
        $role = $user->getRolesKey();

        if ($role === 'nhan-vien') {
            $nhanVien = ThongTinNguoi::where('user_id', '=', $user->id)->first();
            $query->where('nhan_vien_id', '=', $nhanVien->id);
        }
        $total = $query->clone()
            ->select([
                DB::raw('sum(luong_thuc_lanh) as sum_luong_thuc_lanh'),
                DB::raw('sum(tong_thu_nhap) as sum_tong_thu_nhap'),
                DB::raw('sum(tong_khau_tru) as sum_tong_khau_tru'),
                DB::raw('sum(tong_thuong) as sum_tong_thuong'),
                DB::raw('sum(doanh_thu) + sum(doanh_thu_don_loi) + sum(doanh_thu_don_giam_gia) as sum_tong_doanh_thu'),
            ])
            ->reorder()
            ->first();

        $list = $query->paginate(15);
        $list =  $list->through(function ($item) {
            $tongDon = $item->so_don_giam + $item->so_don_loi + $item->so_don_thuong;
            $tongDoanhThu = $item->doanh_thu + $item->doanh_thu_don_loi + $item->doanh_thu_don_giam_gia;
            return [
                'id' => $item->id,
                'ten_bang_luong' => $item->ten_bang_luong,
                'ngay_cong_chuan' => $item->ngay_cong_chuan,
                'ngay_di_lam' => Number::format($item->ngay_di_lam),
                'tong_don' => $tongDon,
                'luong_thuc_lanh' => Number::format($item->luong_thuc_lanh),
                'doanh_thu' => Number::format($tongDoanhThu),
                'tong_thu_nhap' => Number::format($item->tong_thu_nhap),
                'tong_khau_tru' => Number::format($item->tong_khau_tru),
                'tong_thuong' => Number::format($item->tong_thuong),
                'ten_nhan_vien' => $item->nhanViens->ten,
            ];
        });

        return [
            'list' => $list,
            'footer' => [
                'sum' => [
                    'luong_thuc_lanh' => Number::format($total->sum_luong_thuc_lanh),
                    'doanh_thu' => Number::format($total->sum_tong_doanh_thu),
                    'tong_thu_nhap' => Number::format($total->sum_tong_thu_nhap),
                    'tong_khau_tru' => Number::format($total->sum_tong_khau_tru),
                    'tong_thuong' => Number::format($total->sum_tong_thuong),
                ],
            ],
        ];
    }

    public function findById(int $id)
    {
        return BangLuong::find($id);
    }

    public function getPublishedMonths()
    {
        /** @var array */
        return Cache::rememberWithGroup(
            BangLuongCacheKey::Group,
            BangLuongCacheKey::PublishedMonths,
            TimeIntervals::Month,
            function () {
                return BangLuong::query()
                    ->tap(new DistinctMonths('ngay_ket_thuc'))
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
        if (blank($data)) {
            return null;
        }

        $item = null;

        try {
            $item = BangLuong::create($data);

        } catch (\Exception $e) {
            throw new GeneralCrudException('create', __($this->resourceName), $e);
        }

        return $item;
    }

    public function update(BangLuong $bangLuong, array $data)
    {
        if (blank($data)) {
            return $bangLuong;
        }

        try {
            $bangLuong->update($data);
        } catch (\Throwable $e) {
            throw new GeneralCrudException('update', __($this->resourceName), $e);
        }

        return $bangLuong;
    }

    public function delete(BangLuong $bangLuong): bool
    {
        DB::beginTransaction();

        try {

            $bangLuong->delete();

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
        $query = BangLuong::query()
            ->when($exclude, function ($query, $exclude) {
                $query->where('id', '!=', $exclude);
            })
            ->orderBy('thu_tu')
            ->orderBy('ten');

        return $query->get()
            ->map(function ($item) {
                return [
                    'label' => $item->ten,
                    'value' => $item->id,
                ];
            });
    }

    public function totalDoanhThuDonHang(array $data)
    {
        $startDate = Carbon::parse($data['startDate'])->startOfDay();
        $endDate = Carbon::parse($data['endDate'])->endOfDay();
        $query = DonHang::query()
            ->where('nguoi_ban_hang_id', '=', $data['id'])
            ->whereBetween('ngay_tao', [$startDate, $endDate]);

        $listTienThuThieu = (clone $query)->where('tien_thu_thieu', '>', 0)->get();
        $listGiamGia = (clone $query)->where('don_giam_gia', '=', 1)->get();
        $listLoi = (clone $query)->where('don_hang_loi', '=', 1)->get();
        $listGioiThieu = (clone $query)->where('don_gioi_thieu', '=', 1)->get();

        $listDonHang = (clone $query)
            ->where(function ($query) {
                $query->where('don_giam_gia', '=', 0)
                    ->orWhereNull('don_giam_gia');
            })
            ->where(function ($query) {
                $query->where('don_hang_loi', '=', 0)
                    ->orWhereNull('don_hang_loi');
            })
            ->where(function ($query) {
                $query->where('don_gioi_thieu', '=', 0)
                    ->orWhereNull('don_hang_loi');
            })
            ->get();

        $doanhthu1 = 0;
        $thuong1 = 0;
        foreach ($listDonHang as $item) {
            $doanhthu1 += (float) $item->cuoc_ban + $item->cuoc_ban_le;
            $thuong1 += (float) $item->thuong_hoa_hong;
        }

        $doanhthu2 = 0;
        $thuong2 = 0;
        foreach ($listGiamGia as $item) {
            $doanhthu2 += (float) $item->cuoc_ban + $item->cuoc_ban_le;
            $thuong2 += (float) $item->thuong_hoa_hong;
        }

        $doanhthu3 = 0;
        foreach ($listLoi as $item) {
            $doanhthu3 += (float) $item->cuoc_ban + $item->cuoc_ban_le;
        }

        $doanhthu4 = 0;
        $thuong4 = 0;
        foreach ($listGioiThieu as $item) {
            $doanhthu4 += (float) $item->cuoc_ban + $item->cuoc_ban_le;
            $thuong4 += (float) $item->thuong_hoa_hong;
        }

        $tienThieu = 0;
        foreach ($listTienThuThieu as $item) {
            $tienThieu += (float) $item->tien_thu_thieu;
        }

        return [
            'soDonTong' => count($query->get()),
            'soDonThuong' => count($listDonHang),
            'soDonGT' => count($listGioiThieu),
            'doanhThuThuong' => $doanhthu1,
            'thuongDonThuong' => $thuong1,
            'soLoi' => count($listLoi),
            'doanhThuLoi' => $doanhthu3,
            'soDonGiam' => count($listGiamGia),
            'doanhThuGiam' => $doanhthu2,
            'thuongDonGiam' => $thuong2,
            'doanhThuGT' => $doanhthu4,
            'thuongGT' => $thuong4,
            'tienThuThieu' => $tienThieu,
        ];
    }
}
