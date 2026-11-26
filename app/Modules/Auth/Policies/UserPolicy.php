<?php
namespace App\Modules\Auth\Policies;

use App\Modules\Auth\Models\User;

class UserPolicy
{
    public function view(User $causer)
    {
        return $causer->hasPermission('auth.users.view');
    }

    public function create(User $causer)
    {
        return $causer->hasPermission('auth.users.create');
    }

    public function update(User $causer, User $user)
    {
        return $causer->hasPermission('auth.users.update') && (! $user->isMasterAdmin() || $causer->isMasterAdmin());
    }

    public function delete(User $causer, User $user)
    {
        return $causer->hasPermission('auth.users.delete') && ! $user->isMasterAdmin();
    }

    public function restore(User $causer, User $user)
    {
        return $causer->hasPermission('auth.users.restore');
    }

    public function lock(User $causer, User $user)
    {
        return $causer->hasPermission('auth.users.lock') && (! $user->isMasterAdmin() || $causer->isMasterAdmin());
    }

    public function update_password(User $causer, User $user)
    {
        return $causer->hasPermission('auth.users.update_password') && (! $user->isMasterAdmin() || $causer->isMasterAdmin());
    }
}