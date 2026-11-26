<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Requests\UserUpdatePasswordRequest;
use App\Modules\Auth\Services\UserCommand;

class AdminUserPasswordController extends Controller
{
    public function __construct(
        private UserCommand $userCommand
    ) {}

    public function update(UserUpdatePasswordRequest $request, User $user)
    {
        $this->userCommand->updatePassword($user, $request->input('password'));

        return back()->flashUpdateSuccess(__('Tài khoản'));
    }
}
