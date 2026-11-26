<?php

namespace App\Modules\Taxonomy\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Modules\Taxonomy\Models\Term;
use App\Modules\Taxonomy\Services\TermService;
use App\Modules\Taxonomy\Taxonomy;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class TermController extends Controller
{
    private $routes = [
        'index' => 'backend.term.index',
        'find' => 'backend.term.find',
        'store' => 'backend.term.store',
        'update' => 'backend.term.update',
        'delete' => 'backend.term.destroy',
    ];

    public function __construct(
        private TermService $resourceService,
    ) { }

    public function index(Request $request, string $type)
    {
        $taxonomy = Taxonomy::getTaxonomyOrFail($type);

        if ($taxonomy->permission) {
            Gate::authorize($taxonomy->permission);
        }

        $list = $this->resourceService->getList($type, $request->all());

        $tableData = TableData::make();
        $hasSearch = false;

        if ($taxonomy->hierarchical) {
            $tableData->setRows($list);
        } else {
            $tableData
                ->setSearch($request->input('search'))
                ->setList($list);
            $hasSearch = true;
        }

        $columns = collect([
            Column::make('id', 'ID'),
            Column::make('name', __('Tên'))->mobile(),
        ])
        ->when($taxonomy->hasSlug, function ($columns) {
            return $columns->push(Column::make('slug', __('Slug')));
        })
        ->when($taxonomy->hasDisplayOrder, function ($columns) {
            return $columns->push(Column::make('display_order', __('Thứ tự')));
        })->all();

        $parentOptions = $taxonomy->hierarchical ?
            $this->resourceService->getAsOptions($type, true) :
            [];

        return Inertia::render('Backend/Taxonomy/TermIndex', [
            'taxonomy' => $taxonomy,
            'tableData' => $tableData,
            'tableOptions' => function () use ($columns, $hasSearch) {
                return TableOptions::make()
                    ->setColumns($columns)
                    ->when($hasSearch, fn ($opt) => $opt->hasSearch());
            },
            'parentOptions' => $parentOptions,
            'pageTitle' => __('Quản lý :name', [ "name" => $taxonomy->plural_label ]),
            'tableTitle' => __('Danh sách :name', [ "name" => $taxonomy->plural_label ]),
            'createTitle' => __('Thêm mới :name', [ "name" => $taxonomy->singular_label ]),
            'editTitle' => __('Chỉnh sửa :name', [ "name" => $taxonomy->singular_label ]),
            'resourceName' => $taxonomy->singular_label,
            'routes' => $this->routes,
        ]);
    }

    public function find(int $id): JsonResponse
    {
        $item = $this->resourceService->findById($id);
        $taxonomy = Taxonomy::getTaxonomy($item->type);
        $parentOptions = $taxonomy->hierarchical ?
            $this->resourceService->getAsOptions($item->type, true, $id) :
            [];

        return $this->respondWithSuccess([
            'item' => $item,
            'parentOptions' => $parentOptions,
        ]);
    }

    public function store(Request $request)
    {
        $taxonomy = Taxonomy::getTaxonomyOrFail($request->input('type'));

        if ($taxonomy->permission) {
            Gate::authorize($taxonomy->permission);
        }

        $validated = $request->validate([
            'type' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'numeric'],
            'slug' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'numeric'],
            'color' => ['nullable'],
        ]);

        $this->resourceService->store($validated);

        return redirect()->route($this->routes['index'], $taxonomy->name)
            ->flashStoreSuccess($taxonomy->singular_label);
    }

    public function update(Request $request, Term $item)
    {
        $taxonomy = Taxonomy::getTaxonomyOrFail($item->type);

        if ($taxonomy->permission) {
            Gate::authorize($taxonomy->permission);
        }

        $validated = $request->validate([
            'type' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'numeric'],
            'slug' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'numeric'],
            'color' => ['nullable'],
        ]);

        $this->resourceService->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess($taxonomy->singular_label);
    }

    public function destroy(Request $request, Term $item)
    {
        $taxonomy = Taxonomy::getTaxonomyOrFail($item->type);

        if ($taxonomy->permission) {
            Gate::authorize($taxonomy->permission);
        }

        $this->resourceService->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess($taxonomy->singular_label);
    }

    public function autocomplete(Request $request, string $type): JsonResponse
    {
        $search = $request->input('search');

        $result = $this->resourceService->searchAsOptions($type, $search);

        return response()->json([
            'data' => $result->all(),
        ]);
    }

}