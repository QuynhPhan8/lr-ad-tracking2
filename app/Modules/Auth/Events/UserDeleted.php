<?php
namespace App\Modules\Auth\Events;

use App\Modules\Auth\Models\User;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

class UserDeleted implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public User $user,
    ) {}
}