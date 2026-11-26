<?php

namespace App\Http\Controllers;

use App\Modules\Auth\Events\UserUpdated;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class ProfilePhotoFrontendController extends Controller
{
    public function store(Request $request)
    {
        Validator::make($request->all(), [
            'photo' => ['required', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');

        $request->user()->updateProfilePhoto($request->file('photo'));

        UserUpdated::dispatch($request->user());

        return back(303)->with(['status' => 'profile-photo-updated']);
    }

    public function destroy(Request $request)
    {
        $request->user()->deleteProfilePhoto();

        UserUpdated::dispatch($request->user());

        return back(303)->with(['status' => 'profile-photo-updated']);
    }
}
