<?php

namespace App\Http\Controllers;

use App\Modules\Auth\Events\UserUpdated;
use App\Modules\Auth\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class ProfilePhotoController extends Controller
{
    public function store(Request $request, ?User $user = null): JsonResponse
    {

        Validator::make($request->all(), [
            'photo' => ['required', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');
        
        $user = $user ?? $request->user();
        $user->updateProfilePhoto($request->file('photo'));

        UserUpdated::dispatch($user);

        return response()->json([
            'status' => 'success',
            'photo_path' => $user->profile_photo_path,
            'photo_url' => $user->profile_photo_url,
        ]);
    }

    public function destroy(Request $request, ?User $user = null)
    {
        $user = $user ?? $request->user();
        $user->deleteProfilePhoto();

        UserUpdated::dispatch($user);

        return response()->json([
            'status' => 'success',
            'photo_path' => null,
            'photo_url' => $user->profile_photo_url,
        ]);
    }
}
