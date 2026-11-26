<?php

namespace App\Modules\OrderTracking\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Support\RoleHelper;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Carbon\Carbon;
use Illuminate\Auth\Access\Response;

class ThongTinNguoiPolicy
{

    public function viewNhanVien(User $user): bool
    {
        return $user->hasPermission('thongtinnguoi.view_nhan-vien');
    }
    public function viewKhachHang(User $user): bool
    {
        return $user->hasPermission('thongtinnguoi.view_khach-hang');
    }
    public function viewKhachHangDaiLy(User $user): bool
    {
        return $user->hasPermission('thongtinnguoi.view_khach-hang-dai-ly');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('thongtinnguoi.create');
    }

    public function update(User $user, ThongTinNguoi $model): bool
    {
        // $role = $this->checkUser($user);

        // if ($role === 'admin') {
        //     return true;
        // }

        // if ($role === 'nhan-vien') {
        //     if ($model->created_by === $user->id) {
        //         return $this->checkOrderTime($model->created_at); // Trả về true hoặc false
        //     }
        //     return false;
        // }

        return $user->hasPermission('thongtinnguoi.update');
    }

    public function delete(User $user, ThongTinNguoi $model): bool
    {
        $role = $user->getRolesKey();

        if ($role === 'admin') {
            return true;
        }

        if ($role === 'nhan-vien') {
            if ($model->created_by === $user->id) {
                return $model->checkOrderTime(); // Trả về true hoặc false
            }
            return false;
        }

        return $user->hasPermission('thongtinnguoi.delete');
    }
}
