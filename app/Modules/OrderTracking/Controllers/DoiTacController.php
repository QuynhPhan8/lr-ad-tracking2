<?php

namespace App\Modules\OrderTracking\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\OrderTracking\Models\DoiTac;
use App\Modules\OrderTracking\Services\DoiTacService;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DoiTacController extends Controller
{
    private $resourceName = 'đối tác';
    private $routes = [
        'index' => 'backend.doitac.index',
        'find' => 'backend.doitac.find',
        'store' => 'backend.doitac.store',
        'update' => 'backend.doitac.update',
        'delete' => 'backend.doitac.delete',
    ];

    public function __construct(
       private DoiTacService $doiTacService,
    ) { }

    public function index()
    {
        $list = $this->doiTacService->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên'))->sortable(),
            Column::make('thu_tu', __('Thứ tự')),
        ];

        return Inertia::render('Backend/Order/DoiTacIndex', [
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
        $item = $this->doiTacService->findById($id);
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        $this->doiTacService->store($validated);

        return redirect()->route($this->routes['index'])
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id)
    {
        $item =DoiTac::find($id);

        $validated = $request->validate([
            'ten'=>['required', 'string'],
            'thu_tu'=>['nullable', 'numeric'],
        ]);
        $this->doiTacService->update($item,$validated);

        return redirect()->back()
            ->flashUpdateSuccess(__($this->resourceName));
    }

    public function delete(string $id)
    {
        $item =DoiTac::find($id);

        $this->doiTacService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__($this->resourceName));
    }
}