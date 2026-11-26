<?php
namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Support\RoleHelper;
use Inertia\Inertia;

class RoleController extends Controller
{
    public function index()
    {
        $roles = RoleHelper::getRoles();
        $permissions = collect();
        $roles->each(function ($role) use (&$permissions) {
            $permissions = $permissions->merge($role->permissions);
        });

        return Inertia::render('Admin/Auth/RoleList', [
            'roles' => $roles,
            'permissions' => $permissions->unique()->values(),
        ]);
    }
}