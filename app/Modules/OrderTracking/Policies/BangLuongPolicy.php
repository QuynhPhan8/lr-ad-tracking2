<?php

namespace App\Modules\OrderTracking\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Auth\Support\RoleHelper;
use App\Modules\OrderTracking\Models\BangLuong;
use Carbon\Carbon;
use Illuminate\Auth\Access\Response;

class BangLuongPolicy
{

    public function view(User $user): bool
    {
        return $user->hasPermission('bangluong.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('bangluong.create');
    }

    public function update(User $user, BangLuong $model): bool
    {
        return $user->hasPermission('bangluong.update');
    }

    public function delete(User $user, BangLuong $model): bool
    {
    
        return $user->hasPermission('bangluong.delete');
    }
    public static function checkOrderTime($created_at)
    {
        $now = Carbon::now();
        return Carbon::parse($created_at)->diffInHours($now) <= 24;
    }
    public static function checkUser($user)
    {
        return $user->getRolesKey();
    }
}
