<?php
namespace App\Modules\Auth\Events;

use App\Modules\Auth\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class UserStatusUpdated
{
    use Dispatchable;

    public function __construct(
        public User $user,
        public string $action,
    ) {}
}