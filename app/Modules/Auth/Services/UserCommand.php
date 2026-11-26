<?php

namespace App\Modules\Auth\Services;

use App\Exceptions\GeneralException;
use App\Modules\Auth\Events\UserCreated;
use App\Modules\Auth\Events\UserDeleted;
use App\Modules\Auth\Events\UserPasswordUpdated;
use App\Modules\Auth\Events\UserRestored;
use App\Modules\Auth\Events\UserUpdated;
use App\Modules\Auth\Models\User;
use App\Modules\DaiLy\Models\DaiLy;
use App\Modules\OrderTracking\Enums\ThongTinNguoiEnums;
use App\Modules\OrderTracking\Models\ThongTinNguoi;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Ladder\Models\UserRole;

class UserCommand
{
    public function store(array $data)
    {
        DB::beginTransaction();

        try {
            $user = new User();
            $user->name = $data['name'];
            $user->username = $data['username'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->save();

            if (empty($data['roles'])) {
                $data['roles'] = [config('site.default_role')];
            }

            $user->roles()->saveMany(Arr::map($data['roles'], function ($role) {
                return new UserRole(['role' => $role]);
            }));

            DB::commit();

            UserCreated::dispatch($user, collect(['attached' => $data['roles']]));

            $roles = $user->roles->pluck('role');

            if ($roles->contains('dai-ly')) {
                DaiLy::create([
                    'user_id' => $user->id,
                    'ten_dai_ly' => $user->name,
                ]);
            }

            if ($roles->contains('nhan-vien')) {
                ThongTinNguoi::create([
                    'type' => ThongTinNguoiEnums::admin,
                    'ten' => $user->name,
                    'user_id' => $user->id,
                ]);
            }

        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralException(__('admin.alert.create_general_error', ['name' => strtolower(__('Tài khoản'))]));
        }

        return $user;
    }

    public function update(User $user, array $data = [])
    {
        DB::beginTransaction();

        try {
            $user->update($data);

            $roles = $user->roles()->pluck('role')->all();

            if (empty($data['roles'])) {
                $data['roles'] = [config('site.default_role')];
            }

            $detached = array_values(array_diff($roles, $data['roles']));
            $attached = array_values(array_diff($data['roles'], $roles));

            $hasRoleChanges = count($detached) || count($attached);

            if ($hasRoleChanges) {
                $user->roles()->delete();
                $user->roles()->saveMany(Arr::map($data['roles'], function ($role) {
                    return new UserRole(['role' => $role]);
                }));
            }

            $roleChanges = $hasRoleChanges ? collect(['detached' => $detached, 'attached' => $attached]) : collect();

            DB::commit();

            UserUpdated::dispatch($user, $roleChanges);
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralException(__('admin.alert.update_general_error', ['name' => strtolower(__('Tài khoản'))]));
        }

        return $user;
    }

    public function updatePassword(User $user, $password)
    {
        try {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            UserPasswordUpdated::dispatch($user);

        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralException(__('admin.alert.update_general_error', ['name' => strtolower(__('Tài khoản'))]));
        }

        return $user;
    }

    public function delete(User $user)
    {
        throw_if($user->id === auth()->id(), new AuthenticationException(__('You can not delete yourself.')));

        $result = false;

        DB::beginTransaction();
        try {
            if ($user->trashed()) {
                $result = $user->forceDelete();
            } else {
                $result = $user->delete();
            }
            DB::commit();

            if ($result) {
                UserDeleted::dispatch($user);
            }

        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error($ex);
            throw new GeneralException(__('admin.alert.delete_general_error', ['name' => strtolower(__('Tài khoản'))]));
        }

        return $result;
    }

    public function restore(User $user)
    {
        try {
            if ($user && $user->restore()) {
                UserRestored::dispatch($user);
            }
        } catch (\Throwable $ex) {
            Log::error($ex);
            throw new GeneralException(__('admin.alert.restore_general_error', ['name' => strtolower(__('Tài khoản'))]));
        }

        return $user;
    }
}
