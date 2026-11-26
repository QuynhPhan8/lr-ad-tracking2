<?php
namespace App\Modules\System\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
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

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $list = Activity::query()
            ->with(['causer'])
            ->when($request->input('filter.type'), function (Builder $query, string $type) {
                $query->where('subject_type', $type);
            })
            ->when($request->input('filter.subject'), function ($query, $subjectId) {
                $query->where('subject_id', $subjectId);
            })
            ->when($request->input('filter.causer'), function ($query, $causerId) {
                $query->where('causer_id', $causerId);
            })
            ->latest('id')
            ->paginate();

        $rows = $list->through(function($item) {
            return $this->transformLogItemForTable($item);
        })->items();

        $subjectTypes = Activity::select('subject_type')->distinct()->get()
            ->transform(fn ($item) => ['label' => $item->subject_type, 'value' => $item->subject_type,])
            ->values()->all();
        $userOptions = User::getAsOptions();

        $filtersForm = [
            FilterItem::make('select', 'type')
                ->label(__('Đối tượng'))
                ->options($subjectTypes),
            FilterItem::make('number', 'subject')
                ->label(__('ID đối tượng')),
            FilterItem::make('select', 'causer')
                ->label(__('Người tạo'))
                ->options($userOptions),
        ];

        $tableData = TableData::make()
            ->setRows($rows)
            ->setPagination($list)
            ->setSort($request->input('sort'))
            ->setFilter($request->input('filter'));

        return Inertia::render('Admin/Logging/ActivityLog', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($filtersForm) {
                return TableOptions::make()
                    ->setColumns($this->buildLogColumns())
                    ->setFilterForm($filtersForm)
                    ->setPageUrl(route('admin.activity-log.index'));
            },
            'isIndex' => true,
        ]);
    }

    public function detail(Request $request, Activity $item): JsonResponse
    {
        $activity = [
            'id' => $item->id,
            'description' => $item->description,
            'causer' => $item->causer->name,
            'created_at' => $item->created_at->formatDateTime(),
            'event' => $item->event,
            'subject_type' => $item->subject_type,
            'properties' => $item->properties,
        ];

        return response()->json($activity);
    }

    private function buildLogColumns()
    {
        return [
            Column::make('id', 'ID')->class('font-semibold'),
            Column::make('causer_name', __('Người tạo')),
            Column::make('event', 'Event'),
            Column::make('subject_type', __('Đối tượng')),
            Column::make('description', __('Hoạt động')),
            Column::make('created_at', __('Ngày log')),
        ];
    }

    public function history(Request $request, Activity $item)
    {
        $list = Activity::query()
            ->with(['causer', 'subject'])
            ->where('subject_id', $item->subject_id)
            ->where('subject_type', $item->subject_type)
            ->orderBy('id', 'desc')
            ->paginate()
            ->withQueryString();

        $item->load('subject');

        $rows = $list->through(function ($item) {
            return $this->transformLogItemForTable($item);
        })->items();

        $tableData = TableData::make()
            ->setRows($rows)
            ->setPagination($list)
            ->setSort($request->input('sort'))
            ->setFilter($request->input('filter'));

        return Inertia::render('Admin/Logging/ActivityLog', [
            'tableData' => $tableData,
            'tableOptions' => function () use ($item) {
                return TableOptions::make()
                    ->setColumns($this->buildLogColumns())
                    ->setPageUrl(route('admin.activity-log.history', $item->id));
            },
            'isIndex' => false,
            'activityName' => "{$item->subject_type} {$item->subject?->name} ({$item->subject_id})",
        ]);
    }

    private function transformLogItemForTable($item)
    {
        return [
            'id' => $item->id,
            'subject_type' => $item->subject_type,
            'subject_id' => $item->subject_id,
            'event' => $item->event,
            'description' => $item->description,
            'created_at' => $item->created_at->formatDateTime(),
            'updated_at' => $item->updated_at->formatDateTime(),
            'causer' => $item->causer,
            'causer_name' => $item->causer->name,
        ];
    }
}