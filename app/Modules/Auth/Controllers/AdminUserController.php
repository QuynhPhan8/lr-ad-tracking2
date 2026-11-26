<?php
namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Requests\UserDeleteRequest;
use App\Modules\Auth\Requests\UserRestoreRequest;
use App\Modules\Auth\Requests\UserStoreRequest;
use App\Modules\Auth\Requests\UserUpdateRequest;
use App\Modules\Auth\Services\RoleQuery;
use App\Modules\Auth\Services\UserCommand;
use App\Modules\Auth\Services\UserQuery;
use App\Modules\TableView\Models\TableView;
use App\ViewModels\TableComponent\Column;
use App\ViewModels\TableComponent\FilterItem;
use App\ViewModels\TableComponent\TableData;
use App\ViewModels\TableComponent\TableOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class AdminUserController extends Controller
{
    public function __construct(
        private UserQuery $userQuery,
        private UserCommand $userCommand,
        private RoleQuery $roleQuery,
    ) { }

    public function index(Request $request)
    {
        Gate::authorize('view', User::class);

        return $this->table($request);
    }

    private function table(Request $request, $args = [])
    {
        $request->merge($args);

        $list = $this->userQuery->userList($request);

        $tableData = TableData::make()
            ->setList($list)
            ->setSearch($request->input('search'))
            ->setSort($request->input('sort'))
            ->setFilter($request->input('filter'));

        $columns = [
            Column::make('id', 'ID')->sortable()->width('80px'),
            Column::make('name', __('Tên'))->nowrap()->sortable(),
            Column::make('email', 'Email')->sortable(),
            Column::make('created_at', __('Đăng ký'))->sortable(),
            Column::make('roleNames', __('Nhóm tài khoản'))->html(),
            Column::make('active', __('Hoạt động'))->type('boolean'),
        ];

        return Inertia::render('Admin/Auth/UserIndex', [
            'tableData' => $tableData,
            'tableOptions' => fn () => TableOptions::make()
                ->setColumns($columns)
                ->setFilterForm($this->makeFilterForm())
                ->hasSearch()
                ->views($this->makeViews())
                ->searchPlaceholder(__('Tìm theo tên đăng nhập, email, tên')),
        ]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', User::class);

        $roles = $this->roleQuery->getRolesAsOptions();

        return Inertia::render('Admin/Auth/UserCreate', [
            'roles' => $roles,
        ]);
    }

    public function edit(Request $request, User $user)
    {
        Gate::authorize('view', User::class);

        $roles = $this->roleQuery->getRolesAsOptions();

        $userViewData = $user->toEditView();

        return Inertia::render('Admin/Auth/UserEdit', [
            'userData' => $userViewData,
            'roles' => $roles,
            'can' => [
                'update_password' => $request->user()->can('update_password', $user),
                'delete' => $request->user()->can('delete', $user),
                'restore' => $request->user()->can('restore', $user),
                'lock' => $request->user()->can('lock', $user),
                'update' => $request->user()->can('update', $user),
            ],
        ]);
    }

    public function store(UserStoreRequest $request)
    {
        $this->userCommand->store($request->validated());

        return redirect()->route('admin.users.index')
            ->flashStoreSuccess(__('Tài khoản'));
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $this->userCommand->update($user, $request->validated());

        return redirect()->back()
            ->flashUpdateSuccess(__('Tài khoản'));
    }

    public function destroy(UserDeleteRequest $request, User $user)
    {
        $this->userCommand->delete($user);

        return redirect()->route('admin.users.index')
            ->flashDeleteSuccess(__('Tài khoản'));
    }

    public function restoreUser(UserRestoreRequest $request, User $user)
    {
        $this->userCommand->restore($user);

        return redirect()->back()
            ->flashSuccess(__('admin.alert.restore_successfully', ['name' => __('Tài khoản')]));
    }

    private function makeFilterForm()
    {
        $roles = $this->roleQuery->getRolesAsOptions();

        return [
            FilterItem::make('select', 'active')
                ->label(__('Tình trạng hoạt động'))
                ->placeholderAsLabel()
                ->options([
                    [
                        'label' => __('Đang hoạt động'),
                        'value' => 'true',
                    ],
                    [
                        'label' => __('Không hoạt động'),
                        'value' => 'false',
                    ],
                ]),
            FilterItem::make('select', 'role')->label(__('Nhóm tài khoản'))
                ->placeholderAsLabel()
                ->options($roles),
        ];
    }

    private function makeViews()
    {
        $roles = $this->roleQuery->getRolesAsOptions()->all();

        return [
            TableView::makeViewAll()->url(route('admin.users.index')),

            TableView::makeViewTrash()->url(route('admin.users.view', ['name' => 'trash', 'trash' => true])),

            ...Arr::map($roles, fn ($item) =>
                TableView::make($item['value'], $item['label'])
                    ->url(route('admin.users.view', [
                        'name' => $item['value'],
                        'filter' => ['role' => $item['value']]
                    ]))
            ),

            TableView::make('active', __('Đang hoạt động'))
                ->url(route('admin.users.view', [
                    'name' => 'active',
                    'filter' => ['active' => 'true']
                ])),

            TableView::make('deactive', __('Không hoạt động'))
                ->url(route('admin.users.view', [
                    'name' => 'deactive',
                    'filter' => ['active' => 'false']
                ])),

            TableView::make('recently', __('Mới đăng ký'))
                ->url(route('admin.users.view', [
                    'name' => 'recently',
                    'sort' => '-created_at'
                ])),
        ];
    }

}