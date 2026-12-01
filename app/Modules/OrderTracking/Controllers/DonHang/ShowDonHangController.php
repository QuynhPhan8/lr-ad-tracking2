<?php

namespace App\Modules\OrderTracking\Controllers\DonHang;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Services\DonHang\DonHangQuery;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ShowDonHangController extends Controller
{

    public function __construct(
        private DonHangQuery $donHangQuery,
    ) {}

    public function index(Request $request)
    {
        $date = $request->input('date');

        if (empty($date) || $date === 'current') {
            $month = now();
        } else {
            $month = Carbon::createFromFormat('Ym', $date);
        }

        $role = Auth::user()->getRolesKey();

        if($role === 'dai-ly'){
            $list = $this->donHangQuery->getQueryShowByDL($month);
            $listTotal = $this->donHangQuery->getListTotalDonHangByDaiLy($month);
        } else {
            $list = $this->donHangQuery->getQueryShow($month);
            $listTotal = $this->donHangQuery->getListTotalDonHang($month);
        }


        $khachHangTableData = TableData::make()
            ->setRows($list['khachHangTableData']);

        $nhanVienTableData = TableData::make()
            ->setRows($list['nhanVienTableData']);

        $columnsNV = [
            Column::make('ten', 'Tên'),
            Column::make('so_don_hang', __('Số đơn')),
            Column::make('tong_cuoc_ban', __('Doanh thu')),
        ];
        $columnsKH = [
            Column::make('ten', 'Tên'),
            Column::make('so_don_hang', __('Số đơn')),
            Column::make('tong_cuoc_ban', __('Doanh thu')),
        ];

        $publishedMonths = $this->donHangQuery->getPublishedMonths();


        return Inertia::render('Backend/Order/ShowDonHang', [
            'listThongTin' => $list['donHang'],
            'topDiaDiem' => $list['topDiaDiem'],
            'topDiaDiemDenKG' => $list['topDiaDiemDenKG'],
            'listTotal' => $listTotal,
            'count_NewKH' => $list['countNewKH'],
            'totalDonHangHomNay' => $list['totalDonHangHomNay'],
            'khachHangTableData' => $khachHangTableData,
            'nhanVienTableData' => $nhanVienTableData,
            'publishedMonths' => $publishedMonths,
            'NVtableOptions' => function () use ($columnsNV) {
                return TableOptions::make()
                    ->setColumns($columnsNV);
            },
            'KHtableOptions' => function () use ($columnsKH) {
                return TableOptions::make()
                    ->setColumns($columnsKH);
            },
            'filters' => [
                'date' => $date,
            ],
            'year' => $month->year,
            'role' => $role,
        ]);
    }
}
