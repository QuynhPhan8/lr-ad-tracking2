<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\BangLuong;
use App\Modules\OrderTracking\Requests\BangLuong\BangLuongStoreRequest;
use App\Modules\OrderTracking\Requests\BangLuong\BangLuongUpdateRequest;
use App\Modules\OrderTracking\Services\BangLuongService;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiQuery;
use App\Rules\TimePeriod;
use App\ViewModels\Components\BreadcrumbItem;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\Footer;
use App\ViewModels\TableComponent\FooterRow;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BangLuongController extends Controller
{
    private $resourceName = 'bảng lương';

    private $routes = [
        'index' => 'backend.bangluong.index',
        'find' => 'backend.bangluong.find',
        'create' => 'backend.bangluong.create',
        'edit' => 'backend.bangluong.edit',
        'store' => 'backend.bangluong.store',
        'update' => 'backend.bangluong.update',
        'delete' => 'backend.bangluong.delete',
    ];

    public function __construct(
        private BangLuongService $bangLuongService,
        private ThongTinNguoiQuery $thongTinNguoiQuery,
    ) {}

    public function index(Request $request)
    {
        $validated = $request->validate([
            'filter.nhanvien' => ['numeric'],
            'filter.month' => [new TimePeriod()],
        ]);

        $list = $this->bangLuongService->getList($validated);

        $tableData = TableData::make()
            ->setList($list['list'])
            ->setFilter(Arr::get($request, 'filter'))
            ->setFooterData($list['footer']);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten_bang_luong', __('Tên Bảng Lương')),
            Column::make('ten_nhan_vien', __('Tên Nhân Viên')),
            Column::make('ngay_cong_chuan', __('Ngày công chuẩn')),
            Column::make('ngay_di_lam', __('Ngày đi làm')),
            Column::make('tong_don', __('Tổng số đơn')),
            Column::make('doanh_thu', __('Tổng doanh thu')),
            Column::make('tong_thuong', __('Tổng hoa hồng')),
            Column::make('tong_thu_nhap', __('Tổng thu nhập')),
            Column::make('tong_khau_tru', __('Tổng khấu trừ')),
            Column::make('luong_thuc_lanh', __('Lương Thực Lãnh')),
        ];

        $role = Auth::user()->getRolesKey();

        return Inertia::render('Backend/Order/BangLuong/BangLuongIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setFilterForm($this->makeFilterForm())
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']))
                    ->setStickyHeader()
                    ->footer($this->footer());
            },
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'resourceName' => __($this->resourceName),
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'role' => $role,
        ]);
    }

    private function makeFilterForm()
    {
        $nhanViens = $this->thongTinNguoiQuery->getAsOptions('admin');
        $publishedMonths = $this->bangLuongService->getPublishedMonths();

        return collect()
            ->concat([
                FilterItem::make('select', 'month')->label(__('Tháng'))
                    ->options($publishedMonths)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'nhanvien')->label(__('Nhân viên'))
                    ->options($nhanViens)
                    ->placeholderAsLabel(),
            ])
            ->all();
    }

    public function find(int $id)
    {
        $item = $this->bangLuongService->findById($id);
        return response()->json($item);
    }

    public function totalDoanhThuDonHangChoNhanVien(Request $request)
    {
        $item = $this->bangLuongService->totalDoanhThuDonHang($request->all());
        return response()->json($item);
    }

    public function create()
    {
        Gate::authorize('create', BangLuong::class);
        return $this->renderFormPage(new BangLuong());
    }

    public function edit(BangLuong $item)
    {
        Gate::authorize('update', $item);
        return $this->renderFormPage($item);
    }

    private function renderFormPage(BangLuong $item)
    {
        $nhanVienIds = $this->thongTinNguoiQuery->getAsOptions('admin');
        $role = Auth::user()->getRolesKey();
        $pageTitle = $item->id
        ? $item->ten_bang_luong
        : __('Thêm mới :name', ['name' => __($this->resourceName)]);

        return Inertia::render('Backend/Order/BangLuong/BangLuongForm', [
            'bangLuong' => $item->toFormData(),
            'nhanVienIds' => $nhanVienIds,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Thông tin bảng lương'),
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
            'role' => $role,
        ]);


    }

    public function store(BangLuongStoreRequest $request)
    {
        $item = $this->bangLuongService->store($request->validated());

        return redirect()->route($this->routes['edit'], $item->id)
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(BangLuongUpdateRequest $request, BangLuong $item)
    {
        $this->bangLuongService->update($item, $request->validated());

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = BangLuong::find($id);

        $this->bangLuongService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    private function makeBreadcrumb(?BangLuong $item = null)
    {
        return collect([new BreadcrumbItem(__('Bảng Lương'), route('backend.bangluong.index'))])
            ->when(
                $item?->id,
                fn ($collection) => $collection->push(new BreadcrumbItem($item->ten_bang_luong))
            );
    }

    private function footer()
    {
        return Footer::make()
            ->labelColspan(4)
            ->labelClass('font-bold')
            ->cellClass('font-bold text-red-500')
            ->rows([
                FooterRow::make('sum', __('Tổng cộng')),
            ]);
    }
}
