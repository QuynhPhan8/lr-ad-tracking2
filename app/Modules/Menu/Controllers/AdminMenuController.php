<?php

namespace App\Modules\Menu\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Menu\Models\Menu;
use App\Modules\Menu\Services\MenuCommand;
use App\Modules\Menu\Services\MenuQuery;
use App\ViewModels\TableComponent\Column;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminMenuController extends Controller
{
    public function __construct(
        public MenuQuery $menuQuery,
        public MenuCommand $menuCommand
    ) { }

    public function index(Request $request)
    {
        $list = $this->menuQuery->getList($request);
        $menuPositions = $this->menuQuery->getMenuPositionsAsOptions();

        $columns = [
            Column::make('id', 'ID'),
            Column::make('name', __('Tên')),
            Column::make('position', __('Vị trí')),
        ];

        return Inertia::render('Admin/Menu/MenuIndex', [
            'rows' => $list,
            'columns' => $columns,
            'menuPositions' => $menuPositions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable','string','max:255'],
        ]);

        $this->menuCommand->store($validated);

        return redirect()->back()
            ->flashStoreSuccess(__('Menu'));
    }

    public function edit(int $id): JsonResponse
    {
        $item = $this->menuQuery->find($id);

        return $this->respondWithSuccess([
            'data' => $item,
        ]);
    }

    public function update(Request $request, Menu $item)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable','string','max:255'],
        ]);

        $this->menuCommand->update($item, $validated);

        return redirect()->back()
            ->flashUpdateSuccess(__('Menu'));
    }

    public function destroy(Menu $item)
    {
        $this->menuCommand->delete($item);

        return redirect()->back()
            ->flashDeleteSuccess(__('Menu'));
    }

}