<?php

namespace App\Providers;

use App\Modules\Auth\Models\User;
use App\Roles\RoleAdmin;
use App\Roles\RoleDaiLy;
use App\Roles\RoleGuest;
use App\Roles\RoleKeToan;
use App\Roles\RoleMarketing;
use App\Roles\RoleNhanVien;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Arr;
use Ladder\Ladder;

class LadderServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePermissions();

        Gate::before(function (User $user, string $ability) {
            if (method_exists($user, 'hasPermission')) {
                return $user->hasPermission($ability) ?: null;
            }
        });
    }

    protected function configurePermissions(): void
    {
        $roles = [
            new RoleAdmin(),
            new RoleNhanVien(),
            new RoleMarketing(),
            new RoleGuest(),
            new RoleKeToan(),
            new RoleDaiLy(),
        ];

        foreach ($roles as $role) {
            Ladder::role($role->getKey(), $role->getName(), $role->getPermissions())->description('');
        }
    }
}
