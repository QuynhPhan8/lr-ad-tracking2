<?php
namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminActiveUserController extends Controller
{
    public function store(Request $request)
    {
        $user = User::findOrFail($request->input('id'));
        Gate::authorize('update', $user);
        $user->activate();

        return $this->respondWithSuccess([
            'message' => __('admin.alert.update_successfully', ['name' => __('Tài khoản')]),
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('update', $user);
        $user->deactivate();

        return $this->respondWithSuccess([
            'message' => __('admin.alert.update_successfully', ['name' => __('Tài khoản')]),
        ]);
    }
}