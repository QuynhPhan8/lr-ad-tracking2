<?php
namespace App\Roles;

use Illuminate\Support\Arr;

abstract class RoleBase
{
    abstract public function getKey();
    abstract public function getName();
    abstract public function permissions();

    public function getPermissions()
    {
        return collect($this->permissions())->map(function ($value, $key) {
            return Arr::map($value, fn ($item) => $key.'.'.$item);
        })->collapse()->all();
    }
}