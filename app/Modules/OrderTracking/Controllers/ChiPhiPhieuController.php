<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use App\Modules\OrderTracking\Services\ChiPhiDanhMucService;
use App\Modules\OrderTracking\Services\ChiPhiHangMucService;
use App\Modules\OrderTracking\Services\ChiPhiPhieuService;
use App\Rules\TimePeriod;
use App\ViewModels\Components\BreadcrumbItem;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\Footer;
use App\ViewModels\TableComponent\FooterRow;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;

class ChiPhiPhieuController extends Controller
{
    private $resourceName = 'phiếu chi phí';

    private $routes = [
        'index' => 'backend.phieuchiphi.index',
        'find' => 'backend.phieuchiphi.find',
        'create' => 'backend.phieuchiphi.create',
        'store' => 'backend.phieuchiphi.store',
        'edit' => 'backend.phieuchiphi.edit',
        'update' => 'backend.phieuchiphi.update',
        'delete' => 'backend.phieuchiphi.delete',
    ];

    public function __construct(
        private ChiPhiPhieuService $chiPhiPhieuService,
        private ChiPhiHangMucService $chiPhiHangMucService,
        private ChiPhiDanhMucService $chiPhiDanhMucService,
    ) {}

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['string'],
            'filter.ngay' => ['date'],
            'filter.danhmuc' => ['numeric'],
            'filter.hangmuc' => ['numeric'],
            'filter.month' => [new TimePeriod()],
        ]);
        $list = $this->chiPhiPhieuService->getList($validated);

        $tableData = TableData::make()
            ->setList($list['listData'])
            ->setFilter(Arr::get($request, 'filter'))
            ->setFooterData($list['footer']);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên phiếu')),
            Column::make('danh_muc', __('Danh mục chi phí')),
            Column::make('ngay_tao', __('Ngày tạo')),
            // Column::make('ngay_bat_dau', __('Ngày bắt đầu')),
            // Column::make('ngay_ket_thuc', __('Ngày kết thúc')),
            Column::make('tong_tien', __('Tổng tiền')),
        ];

        return Inertia::render('Backend/Order/ChiPhi/ChiPhiPhieuIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->hasSearch()
                    ->searchPlaceholder(__('Tìm theo tên'))
                    ->setFilterForm($this->makeFilterForm())
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']))
                    ->setStickyHeader()
                    ->footer($this->footer());
            },
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'createTitle' => __('Thêm mới :name', ['name' => __($this->resourceName)]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __($this->resourceName)]),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
        ]);
    }

    private function makeFilterForm()
    {
        $danhMucs = $this->chiPhiDanhMucService->getAsOptions();
        $hangMucs = $this->chiPhiHangMucService->getAsOptions();
        $publishedMonths = $this->chiPhiPhieuService->getPublishedMonths();

        return collect()
            ->concat([
                FilterItem::make('select', 'month')->label(__('Tháng'))
                    ->options($publishedMonths)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'danhmuc')->label(__('Danh mục'))
                    ->options($danhMucs)
                    ->placeholderAsLabel(),
                FilterItem::make('select', 'hangmuc')->label(__('Loại chi phí'))
                    ->options($hangMucs)
                    ->placeholderAsLabel(),
            ])
            ->all();
    }

    public function find(int $id)
    {
        $item = $this->chiPhiPhieuService->findById($id);
        return response()->json($item);
    }

    public function create()
    {
        return $this->renderFormPage(new ChiPhiPhieu());
    }

    public function edit(ChiPhiPhieu $item)
    {
        return $this->renderFormPage($item);
    }

    private function renderFormPage(ChiPhiPhieu $item)
    {
        $chiPhiIds = $item->id ? $this->chiPhiHangMucService->getHangMuc($item->danh_muc_chi_phi_id) : [];
        $danhMucIds = $this->chiPhiDanhMucService->getAsOptions();

        $pageTitle = $item->id
        ? $item->ten
        : __('Thêm mới :name', ['name' => __($this->resourceName)]);

        return Inertia::render('Backend/Order/ChiPhi/ChiPhiPhieuForm', [
            'phieu' => $this->makeFormData($item),
            'chiPhiIds' => $chiPhiIds,
            'danhMucIds' => $danhMucIds,
            'pageTitle' => $pageTitle,
            'formTitle' => __('Phiếu chi phí'),
            'breadcrumb' => $this->makeBreadcrumb(),
            'routes' => $this->routes,
            'resourceName' => __($this->resourceName),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ngay_tao' => ['required', 'date'],
            // 'ngay_bat_dau' => ['nullable', 'date'],
            // 'ngay_ket_thuc' => ['nullable', 'date'],
            'ten' => ['required', 'string'],
            'tong_tien' => ['nullable', 'numeric'],
            'danh_muc_chi_phi_id' => ['nullable', 'numeric'],
            'chiPhis' => ['nullable', 'array'],
        ]);
        $item = $this->chiPhiPhieuService->store($validated);

        return redirect()->route($this->routes['edit'], $item->id)
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = ChiPhiPhieu::find($id);

        $validated = $request->validate([
            'ngay_tao' => ['required', 'date'],
            // 'ngay_bat_dau' => ['required', 'date'],
            // 'ngay_ket_thuc' => ['required', 'date'],
            'ten' => ['required', 'string'],
            'tong_tien' => ['nullable', 'numeric'],
            'danh_muc_chi_phi_id' => ['nullable', 'numeric'],
            'chiPhis' => ['nullable', 'array'],
        ]);

        $this->chiPhiPhieuService->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = ChiPhiPhieu::find($id);

        $this->chiPhiPhieuService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }

    private function makeBreadcrumb(?ChiPhiPhieu $item = null)
    {
        return collect([new BreadcrumbItem(__('Phiếu chi phí'), route('backend.phieuchiphi.index'))])
            ->when(
                $item?->id,
                fn ($collection) => $collection->push(new BreadcrumbItem($item->ten))
            );
    }

    private function makeFormData(ChiPhiPhieu $item)
    {
        $chiPhis = $item->id ? $this->chiPhiPhieuService->getListChiPhi($item->id) : [];

        return [
            'id' => $item->id,
            'ten' => $item->ten,
            'ngay_tao' => $item->ngay_tao ?? now(),
            'ngay_bat_dau' => $item->ngay_bat_dau,
            'ngay_ket_thuc' => $item->ngay_ket_thuc,
            'tong_tien' => $item->tong_tien,
            'danh_muc_chi_phi_id' => $item->danh_muc_chi_phi_id,
            'chiPhis' => $chiPhis,
        ];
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
