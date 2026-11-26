<?php
namespace App\Modules\Auth\Events;

use App\Modules\Auth\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class UserRestored
{
    use Dispatchable;

    public function __construct(
        public User $user,
    ) {}
}