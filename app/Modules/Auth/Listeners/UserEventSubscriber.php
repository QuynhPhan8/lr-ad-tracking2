<?php
namespace App\Modules\Auth\Listeners;

use App\Modules\ActionLog\Models\ActionLog;
use App\Modules\Auth\Events\UserCreated;
use App\Modules\Auth\Events\UserDeleted;
use App\Modules\Auth\Events\UserPasswordUpdated;
use App\Modules\Auth\Events\UserRestored;
use App\Modules\Auth\Events\UserStatusUpdated;
use App\Modules\Auth\Events\UserUpdated;
use App\Modules\Auth\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Events\Dispatcher;

class UserEventSubscriber
{
    public function handleUserLogin(Login $event): void {
        /** @var User */
        $user = $event->user;

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => request()->getClientIp(),
        ])->save();
    }

    public function handleUserStatusUpdated(UserStatusUpdated $event): void {
        ActionLog::logAction([
            'model_id' => $event->user->id,
            'model_type' => 'user',
            'model_name' => $event->user->name,
            'action' => 'change-status',
            'properties' => [
                'active' => $event->user->active,
                'changes' => $event->user->changesToBeLogged(),
            ]
        ]);
    }

    public function handleUserPasswordUpdated(UserPasswordUpdated $event): void {
        ActionLog::logAction([
            'model_id' => $event->user->id,
            'model_type' => 'user',
            'model_name' => $event->user->name,
            'action' => 'change-password',
        ]);
    }

    public function handleUserCreated(UserCreated $event)
    {
        $user = $event->user;
        $user->loadMissing('roles');

        ActionLog::logAction([
            'model_id' => $user->id,
            'model_type' => 'user',
            'model_name' => $user->name,
            'action' => 'create',
            'properties' => [
                'changes' => $user->attributesToBeLogged(),
                'relations' => [
                    'roles' => $user->roles->pluck('role')
                ]
            ]
        ]);
    }

    public function handleUserUpdated(UserUpdated $event)
    {
        $relations = collect();

        if ($event->roles && $event->roles->count()) {
            $relations->put('roles', $event->roles);
        }

        $changes = $event->user->changesToBeLogged();

        if (! $relations->count() && ! $changes->count()) return;

        ActionLog::logAction([
            'model_id' => $event->user->id,
            'model_type' => 'user',
            'model_name' => $event->user->name,
            'action' => 'update',
            'properties' => [
                'changes' => $changes,
                'relations' => $relations
            ]
        ]);
    }

    public function handleUserDeleted(UserDeleted $event)
    {
        $user = $event->user;
        ActionLog::logAction([
            'model_id' => $user->id,
            'model_type' => 'user',
            'model_name' => $user->name,
            'action' => 'delete',
            'properties' => [
                'changes' => $user->attributesToBeLogged(),
            ]
        ]);
    }

    public function handleUserRestored(UserRestored $event)
    {
        $user = $event->user;
        ActionLog::logAction([
            'model_id' => $user->id,
            'model_type' => 'user',
            'model_name' => $user->name,
            'action' => 'restore',
            'properties' => [
                'changes' => $user->attributesToBeLogged(),
            ]
        ]);
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'handleUserLogin',
            UserStatusUpdated::class => 'handleUserStatusUpdated',
            UserPasswordUpdated::class => 'handleUserPasswordUpdated',
            UserCreated::class => 'handleUserCreated',
            UserUpdated::class => 'handleUserUpdated',
            UserDeleted::class => 'handleUserDeleted',
            UserRestored::class => 'handleUserRestored',
        ];
    }
}