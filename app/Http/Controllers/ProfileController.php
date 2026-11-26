<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\DaiLy\Services\DaiLyCommand;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiCommand;
use App\Modules\OrderTracking\Services\ThongTinNguoi\ThongTinNguoiQuery;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(
        private ThongTinNguoiCommand $thongTinNguoiCommand,
        private DaiLyCommand $daiLyCommand,
        private ThongTinNguoiQuery $thongTinNguoiQuery,
    ) {}

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        $user = Auth::user();
        $user_id = $user->id;
        $roles = $user->roles->pluck('role');

        $thongTinCaNhan = ThongTinNguoi::where('user_id', $user_id)->first() ?? [];
        $thongTinDaiLy = DaiLy::where('user_id', $user_id)->first() ?? [];

        if ($roles->contains('dai-ly') && $thongTinDaiLy) {
            $adminIds = $this->thongTinNguoiQuery->getAsOptions('admin');
           
            return Inertia::render('Profile/Edit', [
                'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
                'status' => session('status'),
                'isDaiLy' => $roles->contains('dai-ly') ? true : false,
                'adminIds' => $adminIds,
                'thongTinDaiLy' => [
                    'id' => $thongTinDaiLy->id,
                    'phone' => $thongTinDaiLy->phone,
                    'dia_chi' => $thongTinDaiLy->dia_chi,
                    'ten_nguoi_dai_dien' => $thongTinDaiLy->ten_nguoi_dai_dien,
                    'nguoi_gioi_thieu_id' => $thongTinDaiLy->nguoi_gioi_thieu_id,
                ],

            ]);
        }

        if ($roles->contains('nhan-vien') && $thongTinCaNhan) {
            return Inertia::render('Profile/Edit', [
                'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
                'status' => session('status'),
                'isDaiLy' => $roles->contains('dai-ly') ? true : false,
                'thongTinCaNhan' => [
                    'id' => $thongTinCaNhan->id,
                    'so_dien_thoai' => $thongTinCaNhan->so_dien_thoai,
                    'dia_chi' => $thongTinCaNhan->dia_chi,
                ],
            ]);
        }

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        if ($request->is_dai_ly) {
            $thongTinDaiLy = [
                'id' => $request->id_thong_tin,
                'ten_dai_ly' => $request->name,
                'phone' => $request->phone,
                'dia_chi' => $request->dia_chi,
                'ten_nguoi_dai_dien' => $request->ten_nguoi_dai_dien,
                'nguoi_gioi_thieu_id' => $request->nguoi_gioi_thieu_id,
            ];

            $item = DaiLy::find($thongTinDaiLy['id']);

            $this->daiLyCommand->update($item, $thongTinDaiLy);

            unset($request['phone'], $request['dia_chi'],$request['id_thong_tin'],$request['ten_nguoi_dai_dien'],$request['id_thong_tin'],$request['nguoi_gioi_thieu_id'],$request['is_dai_ly']);
        } elseif ($request->is_nhan_vien) {
            $thongTinCaNhan = [
                'id' => $request->id_thong_tin,
                'ten' => $request->name,
                'so_dien_thoai' => $request->so_dien_thoai,
                'dia_chi' => $request->dia_chi,
            ];

            $item = ThongTinNguoi::find($thongTinCaNhan['id']);

            $this->thongTinNguoiCommand->update($item, $thongTinCaNhan);

            unset($request['so_dien_thoai'], $request['dia_chi'],$request['id_thong_tin']);
        }

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
