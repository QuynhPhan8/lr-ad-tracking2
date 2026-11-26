<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Events\UserUpdated;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Requests\UserUpdatePasswordRequest;
use App\Modules\Auth\Services\UserCommand;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminVerifyEmailController extends Controller
{
    public function __construct(
        private UserCommand $userCommand
    ) {}

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(Request $request, User $user): JsonResponse
    {
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));

            UserUpdated::dispatch($user);
        }

        return $this->respondWithSuccess([
            'message' => __('admin.alert.update_successfully', ['name' => __('Tài khoản')]),
        ]);;
    }
}
