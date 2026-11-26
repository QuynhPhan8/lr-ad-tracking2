<?php

namespace App\Modules\DaiLy\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\DaiLy\Models\DaiLy;
use Illuminate\Auth\Access\Response;

class DaiLyPolicy
{
    public function viewAny(User $user): bool
    {
        //
    }

    public function view(User $user, DaiLy $model): bool
    {
        //
    }

    public function create(User $user): bool
    {
        //
    }

    public function update(User $user, DaiLy $model): bool
    {
        //
    }

    public function delete(User $user, DaiLy $model): bool
    {
        //
    }

    public function restore(User $user, DaiLy $model): bool
    {
        //
    }

    public function forceDelete(User $user, DaiLy $model): bool
    {
        //
    }
}
