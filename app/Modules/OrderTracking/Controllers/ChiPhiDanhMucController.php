<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\ChiPhiDanhMuc;
use App\Modules\OrderTracking\Models\ChiPhiPhieu;
use App\Modules\OrderTracking\Services\ChiPhiDanhMucService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChiPhiDanhMucController extends Controller
{
    private $resourceName = 'danh mục chi phí';

    private $routes = [
        'index' => 'backend.danhmucchiphi.index',
        'find' => 'backend.danhmucchiphi.find',
        'store' => 'backend.danhmucchiphi.store',
        'update' => 'backend.danhmucchiphi.update',
        'delete' => 'backend.danhmucchiphi.delete',
    ];

    public function __construct(
        private ChiPhiDanhMucService $chiPhiDanhMucService,
    ) {}

    public function index()
    {

        $list = $this->chiPhiDanhMucService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên')),
        ];


        return Inertia::render('Backend/Order/ChiPhi/ChiPhiDanhMucIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']));
            },
            'pageTitle' => __('Quản lý :name', ['name' => __($this->resourceName)]),
            'tableTitle' => __('Danh sách :name', ['name' => __($this->resourceName)]),
            'createTitle' => __('Thêm mới :name', ['name' => __($this->resourceName)]),
            'editTitle' => __('Chỉnh sửa :name', ['name' => __($this->resourceName)]),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
        ]);
    }

    public function find(int $id)
    {
        $item = $this->chiPhiDanhMucService->findById($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => ['required', 'string'],
        ]);
        $this->chiPhiDanhMucService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = ChiPhiDanhMuc::find($id);

        $validated = $request->validate([
            'ten' => ['required', 'string'],
        ]);

        $this->chiPhiDanhMucService->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = ChiPhiDanhMuc::find($id);

        $this->chiPhiDanhMucService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }
}
