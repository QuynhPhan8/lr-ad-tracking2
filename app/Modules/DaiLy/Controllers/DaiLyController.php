<?php

namespace App\Modules\DaiLy\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\DaiLy\Services\DaiLyCommand;
use App\Modules\DaiLy\Services\DaiLyQuery;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DaiLyController extends Controller
{
    private $resourceName = 'đại lý';

    private $routes = [
        'index' => 'backend.daily.index',
        'find' => 'backend.daily.find',
        'store' => 'backend.daily.store',
        'update' => 'backend.daily.update',
        'delete' => 'backend.daily.delete',
    ];

    public function __construct(
        private DaiLyCommand $daiLyCommand,
        private DaiLyQuery $daiLyQuery,
    ) {}

    public function index()
    {
        $list = $this->daiLyQuery->getList();

        $tableData = TableData::make()
            ->setList($list);

        $columns = [
            Column::make('id', 'ID')->sortable(),
            Column::make('ten', __('Tên'))->sortable(),
            Column::make('phone', __('Số điện thoại')),
        ];

        return Inertia::render('Backend/Order/AdminIndex', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->setPageUrl(route($this->routes['index']));
            },
        ]);
    }

    public function store(Request $request)
    {
        $this->daiLyCommand->store($request->all());

        return redirect()->back()
            ->flashStoreSuccess(__($this->resourceName));
    }

    public function update(Request $request, string $id) {}

    public function destroy(string $id) {}
}
