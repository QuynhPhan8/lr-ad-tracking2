<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\TinhTrangDon;
use App\Modules\OrderTracking\Services\TinhTrangDonService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TinhTrangDonController extends Controller
{
    private $resourceName = 'tình trạng đơn hàng';
    private $routes = [
        'index' => 'backend.tinhtrang.index',
        'find' => 'backend.tinhtrang.find',
        'store' => 'backend.tinhtrang.store',
        'update' => 'backend.tinhtrang.update',
        'delete' => 'backend.tinhtrang.delete',
    ];

    public function __construct(
       private TinhTrangDonService $tinhTrangDonService,
    ) { }

    public function index()
    {
        $list = $this->tinhTrangDonService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên'))->sortable(),
            Column::make('thu_tu', __('Thứ tự')),
        ];


        return Inertia::render('Backend/Order/TinhTrangIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']));
            },
            'pageTitle' => __('Quản lý :name', [ "name" => __($this->resourceName) ]),
            'tableTitle' => __('Danh sách :name', [ "name" => __($this->resourceName) ]),
            'createTitle' => __('Thêm mới :name', [ "name" => __($this->resourceName) ]),
            'editTitle' => __('Chỉnh sửa :name', [ "name" => __($this->resourceName) ]),
            'resourceName' => __($this->resourceName),
            'routes' => $this->routes,
        ]);
    }

    public function find(int $id)
    {
        $item = $this->tinhTrangDonService->findById($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        $this->tinhTrangDonService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item = TinhTrangDon::find($id);

        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        
        $this->tinhTrangDonService->update($item,$validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item = TinhTrangDon::find($id);
        
        $this->tinhTrangDonService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }
}