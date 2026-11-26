<?php
namespace App\Modules\Auth\Support;

use Ladder\Ladder;

class RoleHelper
{
    public static function getRoles()
    {
        return collect(Ladder::$roles)->values();
    }

    public static function getRolesAsOptions()
    {
        return collect(Ladder::$roles)->values()->map(function ($role) {
            return ['value' => $role->key, 'label' => $role->name];
        });
    }
}