<?php

namespace App\Providers;

use App\Modules\Auth\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /// Implicitly grant "Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user) {
            return $user->isMasterAdmin() ? true : null;
        });

        Gate::define('access_backend', function (User $user) {
            return $user->hasPermission('system.access_backend');
        });
    }
}
