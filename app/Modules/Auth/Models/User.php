<?php

namespace App\Modules\Auth\Models;

use App\Modules\Auth\Events\UserStatusUpdated;
use App\Modules\Auth\Factories\UserFactory;
use App\Modules\Auth\Support\RoleHelper;
use App\Modules\Core\Models\Traits\CanLogAction;
use App\Modules\Core\Models\Traits\HasProfilePhoto;
use App\Modules\Core\Models\Traits\HasUserstamps;
use App\Modules\DaiLy\Models\DaiLy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Ladder\HasRoles;
use Ladder\Models\UserRole;

/** @mixin \Illuminate\Database\Query\Builder */
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use SoftDeletes;
    use HasRoles;
    use HasProfilePhoto;
    use HasUserstamps;
    use CanLogAction;

    protected $fillable = [
        'username',
        'name',
        'email',
        'email_verified_at',
        'deactived_at',
        'profile_photo_path',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'profile_photo_url',
        'short_name',
        'active',
    ];

    public $doNotLog = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'deactived_at' => 'datetime',
            'to_be_logged_out' => 'boolean',
            'active' => 'boolean',
        ];
    }

    protected static function newFactory(): Factory
    {
        return UserFactory::new();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function (User $user) {
            if ($user->password === '' || empty($user->password)) {
                $user->password = Hash::make('password');
            }
        });

        // static::created(function (User $user) {
        //     DaiLy::create([
        //         'user_id' => $user->id,
        //     ]);
        // });

    }

    /*=============================================
    =            Attributes           =
    =============================================*/

    protected function shortName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = collect(explode(' ', $this->name));
                $ten = $parts->pop();
                $ho = $parts->map(function ($segment) {
                    return mb_substr($segment, 0, 1);
                })->join('.');

                return $ho . '. ' . $ten;
            },
        );
    }

    protected function active(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->deactived_at === null,
        );
    }

    /*=============================================
    =            Relationships
    =============================================*/



    /*=============================================
    =            Scopes           =
    =============================================*/

    public function scopeExcludeMasterAdmins(Builder $query)
    {
        $query->whereNotIn('id', config('site.master_admin_ids', []));
    }

    public function scopeActive(Builder $query)
    {
        $query->whereNull('deactived_at');
    }

    public function scopeInactive(Builder $query)
    {
        $query->whereNotNull('deactived_at');
    }

    public function scopeOrderByName(Builder $query, string $order = 'asc')
    {
        $query->orderBy('name', $order);
    }

    /*=============================================
    =            Methods           =
    =============================================*/

    public function isVerified(): bool
    {
        return $this->email_verified_at != null;
    }

    public function isMasterAdmin(): bool
    {
        return in_array($this->id, config('site.master_admin_ids', [1]));
    }

    public function canAccessAdmin(): bool
    {
        return $this->hasPermission('system.access_admin');
    }

    public function canAccessBackend(): bool
    {
        return $this->hasPermission('system.access_backend');
    }

    public function getRolesDescription()
    {
        if ($this->isMasterAdmin()) {
            return __('Tất cả');
        }

        if (! $this->roles->count()) {
            return __('');
        }

        $userRoles = $this->roles->pluck('role');
        $roles = RoleHelper::getRoles()->filter(function ($role) use ($userRoles) {
            return $userRoles->contains($role->key);
        })->implode('name', ', ');

        return $roles;
    }

    public function getRolesKey()
    {
        if ($this->isMasterAdmin()) {
            return __('Tất cả');
        }

        if (! $this->roles->count()) {
            return __('');
        }

        $userRoles = $this->roles->pluck('role');
        $roles = RoleHelper::getRoles()->filter(function ($role) use ($userRoles) {
            return $userRoles->contains($role->key);
        })->implode('key', ', ');

        return $roles;
    }

    public function activate()
    {
        $this->update(['deactived_at' => null]);
        UserStatusUpdated::dispatch($this, 'activate');
    }

    public function deactivate()
    {
        $this->update(['deactived_at' => $this->freshTimestamp()]);
        UserStatusUpdated::dispatch($this, 'deactivate');
    }

    public function assignRole(string $role)
    {
        $this->roles()->updateOrCreate(['role' => $role]);
    }

    public function assignRoles(array $roles)
    {
        $this->roles()->delete();
        $this->roles()->saveMany(Arr::map($roles, function ($role) {
            return new UserRole(['role' => $role]);
        }));
    }

    /*=============================================
    =            Transformer           =
    =============================================*/

    public static function getAsOptions()
    {
        return User::query()
            ->excludeMasterAdmins()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->transform(function ($item) {
                return [
                    'label' => $item->name,
                    'value' => $item->id,
                ];
            })
            ->values()
            ->all();
    }

    public function toEditView()
    {
        $this->loadMissing('roles');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'created_at' => $this->created_at->formatDate(),
            'deleted_at' => $this->deleted_at,
            'is_deleted' => $this->trashed(),
            'verified' => $this->isVerified(),
            'last_login_at' => $this->last_login_at?->diffForHumans(),
            'last_login_ip' => $this->last_login_ip,
            'active' => $this->active,
            'profile_photo_url' => $this->profile_photo_url,
            'roles' => $this->roles->pluck('role'),
            'role_names' => $this->getRolesDescription(),
        ];
    }

    public function loadLoggedRelatedModels($ids)
    {
        return $ids;
    }
}
