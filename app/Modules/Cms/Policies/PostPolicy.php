<?php

namespace App\Modules\Cms\Policies;

use App\Modules\Auth\Models\User;
use App\Modules\Cms\Models\Post;

class PostPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermission('post.view');
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('post.viewAny');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('post.create');
    }

    public function update(User $user, Post $model): bool
    {
        return $user->hasPermission('post.updateAny') ||
            ($user->hasPermission('post.update') && $user->id === $model->created_by);
    }

    public function updateAny(User $user): bool
    {
        return $user->hasPermission('post.updateAny');
    }

    public function delete(User $user, Post $model): bool
    {
        return $user->hasPermission('post.deleteAny') ||
            ($user->hasPermission('post.delete') && $user->id === $model->created_by);
    }

    public function bulk_delete(User $user): bool
    {
        return $user->hasPermission('post.bulk_delete');
    }

    public function bulk_restore(User $user): bool
    {
        return $user->hasPermission('post.bulk_restore');
    }
}
