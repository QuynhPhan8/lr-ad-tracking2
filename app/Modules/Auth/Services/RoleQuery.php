<?php
namespace App\Modules\Auth\Services;

use App\Modules\Auth\Support\RoleHelper;

class RoleQuery
{
    public function getRolesAsOptions()
    {
        return RoleHelper::getRolesAsOptions();
    }
}