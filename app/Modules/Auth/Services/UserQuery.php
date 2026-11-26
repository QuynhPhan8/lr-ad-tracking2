<?php
namespace App\Modules\Auth\Services;

use App\Modules\Auth\Models\User;
use App\Modules\Core\Models\Scopes\FilterSearch;
use App\Modules\Core\Models\Scopes\FilterTrashWhen;
use App\Modules\Core\Models\Scopes\FilterWhereHas;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class UserQuery
{
    public function userList(Request $request)
    {
        $query = User::query()
            ->with(['roles'])
            ->when(! Auth::user()->isMasterAdmin(), function ($query) {
                $query->excludeMasterAdmins();
            })
            ->when($request->has('filter.active'), function ($query) use ($request) {
                $query->when($request->boolean('filter.active'),
                    fn ($query) => $query->active(),
                    fn ($query) => $query->inactive()
                );
            })
            ->filterBy(
                new FilterSearch(['name', 'email', 'username'], $request->input('search')),
                new FilterWhereHas('roles', $request->input('filter.role'), 'role'),
                new FilterTrashWhen($request->boolean('trash'))
            )
            ->tap(function ($query) use ($request) {
                match($request->input('sort')) {
                    'id' => $query->orderBy('id', 'asc'),
                    '-id' => $query->orderBy('id', 'desc'),
                    'name' => $query->orderBy('name', 'asc'),
                    '-name' => $query->orderBy('name', 'desc'),
                    'created_at' => $query->orderBy('created_at', 'asc'),
                    '-created_at' => $query->orderBy('created_at', 'desc'),
                    'email' => $query->orderBy('email', 'asc'),
                    '-email' => $query->orderBy('email', 'desc'),
                    default => $query->orderBy('name', 'asc'),
                };
            });

        return $query->paginate()->through(function (User $item) {
            return [
                'id' => $item->id,
                'username' => $item->username,
                'name' => $item->name,
                'email' => $item->email,
                'verified' => $item->isVerified(),
                'active' => $item->active,
                'created_at' => $item->created_at->formatDate(),
                'roleNames' => $item->getRolesDescription(),
                'last_login_at' => $item->last_login_at?->diffForHumans(),
                'is_master_admin' => $item->isMasterAdmin(),
                'trashed' => $item->trashed(),
                'profile_photo_url' => $item->profile_photo_url
            ];
        });
    }

    public function getAsOptions(bool $hasPlaceholder = false): Collection
    {
        $query = User::query()
            ->select('id', 'name', 'username')
            ->excludeMasterAdmins()
            ->orderByName('asc');

        $list = $query->get()->map(fn ($item) => [
            'label' => $item->name,
            'value' => $item->id,
            'username' => $item->username
        ]);

        if ($hasPlaceholder) {
            $list->addSelectPlaceholder(__('tài khoản'));
        }

        return $list;
    }
}