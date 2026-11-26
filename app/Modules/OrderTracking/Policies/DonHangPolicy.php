<?php

namespace App\Modules\OrderTracking\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Support\RoleHelper;
use App\Modules\OrderTracking\Models\DonHang;
use Carbon\Carbon;
use Illuminate\Auth\Access\Response;

class DonHangPolicy
{

    public function view(User $user): bool
    {
        return $user->hasPermission('donhang.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('donhang.create');
    }

    public function createDHDL(User $user): bool
    {
        return $user->hasPermission('donhang.createDHDL');
    }

    public function update(User $user, DonHang $model): bool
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

        return $user->hasPermission('donhang.update');
    }

    public function delete(User $user, DonHang $model): bool
    {
        $role = $user->getRolesKey();

        if ($role === 'admin') {
            return true;
        }

        if ($role === 'nhan-vien') {
            if ($model->created_by === $user->id) {
                return $model->checkOrderTime($model->created_at); // Trả về true hoặc false
            }
            return false;
        }

        return $user->hasPermission('donhang.delete');
    }
}
