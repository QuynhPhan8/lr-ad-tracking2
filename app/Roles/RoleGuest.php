<?php
namespace App\Roles;

class RoleGuest extends RoleBase
{
    public function getKey()
    {
        return 'guest';
    }

    public function getName()
    {
        return __('Khách');
    }

    public function permissions()
    {
        return [];
    }
}