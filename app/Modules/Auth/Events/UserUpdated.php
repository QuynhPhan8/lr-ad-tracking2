<?php
namespace App\Modules\Auth\Events;

use App\Modules\Auth\Models\User;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Collection;

class UserUpdated implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public User $user,
        public ?Collection $roles = null,
    ) {}
}