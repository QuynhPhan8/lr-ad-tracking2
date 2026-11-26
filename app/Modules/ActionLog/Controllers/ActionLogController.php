<?php
namespace App\Modules\ActionLog\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\ActionLog\ModelLogMap;
use App\Modules\ActionLog\Models\ActionLog;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Services\UserQuery;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActionLogController extends Controller
{
    public function __construct(
        private UserQuery $userQuery,
    ) { }

    public function index(Request $request, ?string $type = null)
    {
        $modelLogs = ModelLogMap::toOptions();
        $modelLogClass = ModelLogMap::getModel($type);

        $request->merge(['type' => $type]);

        $list = $type ? $modelLogClass::getLogs($request->all()) : null;

        $tableData = TableData::make()
            ->setList($list)
            ->setFilter($request->input('filter'));

        $pageTitle = __('Log hoạt động');
        $breadcrumb = [
            [
                'url' => route('admin.activity-log.index'),
                'title' => __('Log hoạt động')
            ]
        ];

        return Inertia::render('Admin/Logging/ActionLog', [
            'tableData' => $tableData,
            'tableOptions' => function () {
                return TableOptions::make()
                    ->setFilterForm($this->makeFilterForm())
                    ->setColumns($this->buildLogColumns());
            },
            'isIndex' => true,
            'pageTitle' => $pageTitle,
            'breadcrumb' => $breadcrumb,
            'modelLogs' => $modelLogs,
            'modelType' => $type,
        ]);
    }

    public function history(Request $request, string $type, int $id)
    {
        $modelLogClass = ModelLogMap::getModel($type);

        $item = $modelLogClass::findOrFail($id);

        $request->merge(['type' => $type, 'model_id' => $item->model_id]);

        $list = $type ? $modelLogClass::getLogs($request->all()) : null;

        $tableData = TableData::make()
            ->setList($list)
            ->setFilter($request->input('filter'));

        $actionName = "[{$item->model_type}] {$item->model_name} (#{$item->model_id})";
        $pageTitle = __('Lịch sử').' '.$actionName;
        $breadcrumb = [
            [
                'url' => route('admin.activity-log.index'),
                'title' => __('Log hoạt động')
            ],
            [
                'title' => $actionName,
            ]
        ];

        return Inertia::render('Admin/Logging/ActionLog', [
            'tableData' => $tableData,
            'tableOptions' => function () {
                return TableOptions::make()
                    ->setColumns($this->buildLogColumns());
            },
            'isIndex' => false,
            'pageTitle' => $pageTitle,
            'breadcrumb' => $breadcrumb,
        ]);
    }

    private function buildLogColumns()
    {
        return [
            Column::make('id', 'ID'),
            Column::make('user_name', __('Người thực hiện')),
            Column::make('action', 'Event'),
            Column::make('model_type', __('Đối tượng')),
            Column::make('description', __('Hoạt động')),
            Column::make('created_at', __('Ngày log')),
        ];
    }

    private function makeFilterForm()
    {
        $users = $this->userQuery->getAsOptions();

        return [
            FilterItem::make('select', 'user')->label(__('Người thực hiện'))
                ->placeholderAsLabel()
                ->options($users),
        ];
    }
}